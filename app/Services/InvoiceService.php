<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Models\CheckIn;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvoiceService
{
    public function __construct(
        private readonly DocumentNumberService $numbers,
        private readonly ActivityLogService $activity,
    ) {}

    public function createDraftForCheckIn(CheckIn $checkIn): Invoice
    {
        $existing = Invoice::where('check_in_id', $checkIn->id)->first();

        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($checkIn) {
            $checkIn->load(['items.checkOutItem.reservationItem.vehicle', 'checkOut.reservation.addons.addon', 'checkOut.reservation.items']);

            $reservation = $checkIn->checkOut->reservation;
            $reservationSubtotal = (float) $reservation->items->sum('subtotal');
            $isFirstInvoice = ! Invoice::where('reservation_id', $reservation->id)->exists();

            $items = [];
            $subtotal = 0.0;
            $lateTotal = 0.0;
            $damageTotal = 0.0;

            foreach ($checkIn->items as $checkInItem) {
                $reservationItem = $checkInItem->checkOutItem->reservationItem;
                $vehicle = $reservationItem->vehicle;
                $base = (float) $reservationItem->subtotal;
                $discountShare = $reservationSubtotal > 0
                    ? round((float) $reservation->discount_total * ($base / $reservationSubtotal), 2)
                    : 0.0;
                $net = round($base - $discountShare, 2);

                $description = "Sewa {$vehicle->name} ({$vehicle->plate_number}) - {$reservationItem->days} hari";
                if ($reservation->package) {
                    $description .= " - paket {$reservation->package->name}";
                }

                $items[] = [
                    'vehicle_id' => $vehicle->id,
                    'description' => $description,
                    'quantity' => $reservationItem->days,
                    'unit_price' => (float) $reservationItem->daily_rate,
                    'amount' => $net,
                ];

                $subtotal += $net;

                if ((float) $checkInItem->late_fee > 0) {
                    $items[] = [
                        'vehicle_id' => $vehicle->id,
                        'description' => "Biaya keterlambatan {$vehicle->name} ({$vehicle->plate_number})",
                        'quantity' => 1,
                        'unit_price' => (float) $checkInItem->late_fee,
                        'amount' => (float) $checkInItem->late_fee,
                    ];
                    $lateTotal += (float) $checkInItem->late_fee;
                }

                if ((float) $checkInItem->damage_fee > 0) {
                    $items[] = [
                        'vehicle_id' => $vehicle->id,
                        'description' => "Biaya kerusakan {$vehicle->name} ({$vehicle->plate_number})",
                        'quantity' => 1,
                        'unit_price' => (float) $checkInItem->damage_fee,
                        'amount' => (float) $checkInItem->damage_fee,
                    ];
                    $damageTotal += (float) $checkInItem->damage_fee;
                }
            }

            if ($isFirstInvoice) {
                foreach ($reservation->addons as $addon) {
                    $items[] = [
                        'vehicle_id' => null,
                        'description' => "Add-on {$addon->addon->name} x {$addon->quantity} ({$addon->days} hari)",
                        'quantity' => $addon->quantity,
                        'unit_price' => (float) $addon->price_per_day,
                        'amount' => (float) $addon->amount,
                    ];
                    $subtotal += (float) $addon->amount;
                }
            }

            $subtotal = round($subtotal, 2);
            $lateTotal = round($lateTotal, 2);
            $damageTotal = round($damageTotal, 2);

            $invoice = Invoice::create([
                'invoice_number' => $this->numbers->generate('INV', 'invoices', 'invoice_number'),
                'reservation_id' => $reservation->id,
                'check_in_id' => $checkIn->id,
                'customer_id' => $reservation->customer_id,
                'status' => InvoiceStatus::Draft,
                'subtotal' => $subtotal,
                'late_fee' => $lateTotal,
                'damage_fee' => $damageTotal,
                'total_amount' => round($subtotal + $lateTotal + $damageTotal, 2),
                'paid_amount' => 0,
                'deposit_amount' => $reservation->deposit_amount,
            ]);

            foreach ($items as $item) {
                $invoice->items()->create($item);
            }

            $this->activity->log('invoice.draft_created', $invoice, "Invoice draft {$invoice->invoice_number} dibuat otomatis dari Check-In {$checkIn->check_in_number}.");

            return $invoice->load('items');
        });
    }

    public function post(Invoice $invoice, User $actor): Invoice
    {
        if ($invoice->status !== InvoiceStatus::Draft) {
            throw ValidationException::withMessages(['invoice' => 'Hanya invoice Draft yang dapat diposting.']);
        }

        if (! $invoice->reservation_id || ! $invoice->check_in_id) {
            throw ValidationException::withMessages(['invoice' => 'Invoice harus mengacu pada Reservasi dan Check-In.']);
        }

        $invoice->update([
            'status' => InvoiceStatus::Posted,
            'posted_at' => now(),
        ]);

        $this->activity->log('invoice.posted', $invoice, "Invoice {$invoice->invoice_number} diposting.");

        return $invoice->fresh();
    }

    public function cancelDraft(Invoice $invoice, User $actor, ?string $reason = null): Invoice
    {
        if ($invoice->status !== InvoiceStatus::Draft) {
            throw ValidationException::withMessages(['invoice' => 'Hanya invoice Draft yang dapat dibatalkan.']);
        }

        $invoice->update([
            'status' => InvoiceStatus::Cancelled,
            'notes' => trim(($invoice->notes ? $invoice->notes."\n" : '').($reason ? "Dibatalkan: {$reason}" : '')),
        ]);

        $this->activity->log('invoice.cancelled', $invoice, "Invoice {$invoice->invoice_number} dibatalkan.", [
            'reason' => $reason,
        ]);

        return $invoice->fresh();
    }
}
