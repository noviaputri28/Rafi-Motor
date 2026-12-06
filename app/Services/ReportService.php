<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Enums\ReservationStatus;
use App\Enums\VehicleStatus;
use App\Models\Invoice;
use App\Models\Maintenance;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Vehicle;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class ReportService
{
    public function __construct(private readonly AvailabilityService $availability) {}

    public function vehicleStatusCounts(): array
    {
        $counts = Vehicle::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect(VehicleStatus::cases())
            ->mapWithKeys(fn (VehicleStatus $status) => [$status->value => (int) ($counts[$status->value] ?? 0)])
            ->all();
    }

    public function reservationStatusCounts(): array
    {
        $counts = Reservation::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect(ReservationStatus::cases())
            ->mapWithKeys(fn (ReservationStatus $status) => [$status->value => (int) ($counts[$status->value] ?? 0)])
            ->all();
    }

    public function revenueSummary(CarbonInterface|string $from, CarbonInterface|string $to): array
    {
        $fromDate = Carbon::parse($from)->toDateString();
        $toDate = Carbon::parse($to)->toDateString();

        $payments = Payment::posted()
            ->whereBetween('payment_date', [$fromDate, $toDate]);

        $total = (float) (clone $payments)->sum('amount');
        $count = (clone $payments)->count();

        $monthly = Payment::posted()
            ->whereBetween('payment_date', [$fromDate, $toDate])
            ->get(['payment_date', 'amount'])
            ->groupBy(fn (Payment $payment) => $payment->payment_date->format('Y-m'))
            ->sortKeys()
            ->map(fn ($payments, string $period) => (object) [
                'period' => $period,
                'total' => $payments->sum('amount'),
                'transactions' => $payments->count(),
            ])
            ->values();

        return [
            'total' => $total,
            'count' => $count,
            'monthly' => $monthly,
        ];
    }

    public function availabilityReport(CarbonInterface|string $start, CarbonInterface|string $end, ?int $categoryId = null): Collection
    {
        return Vehicle::query()
            ->with(['category', 'galleries'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('category_id')
            ->orderBy('name')
            ->get()
            ->map(function (Vehicle $vehicle) use ($start, $end) {
                $conflicts = $this->availability->conflicts($vehicle, $start, $end);

                return [
                    'vehicle' => $vehicle,
                    'reservations' => $conflicts['reservations'],
                    'maintenances' => $conflicts['maintenances'],
                    'available' => $vehicle->status !== VehicleStatus::NeedsMaintenance
                        && $conflicts['reservations']->isEmpty()
                        && $conflicts['maintenances']->isEmpty(),
                ];
            });
    }

    public function maintenanceReport(CarbonInterface|string $from, CarbonInterface|string $to, ?string $status = null): Collection
    {
        return Maintenance::query()
            ->with(['vehicle', 'items', 'vehicleReady'])
            ->whereBetween('start_date', [
                Carbon::parse($from)->toDateString(),
                Carbon::parse($to)->toDateString(),
            ])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('start_date')
            ->get();
    }

    public function dashboardStats(): array
    {
        $vehicleCounts = $this->vehicleStatusCounts();
        $reservationCounts = $this->reservationStatusCounts();

        $monthlyRevenue = Payment::posted()
            ->whereBetween('payment_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');

        return [
            'vehicles_total' => array_sum($vehicleCounts),
            'vehicles_available' => $vehicleCounts[VehicleStatus::Available->value] ?? 0,
            'vehicles_rented' => $vehicleCounts[VehicleStatus::Rented->value] ?? 0,
            'vehicles_needs_maintenance' => $vehicleCounts[VehicleStatus::NeedsMaintenance->value] ?? 0,
            'vehicles_unavailable' => $vehicleCounts[VehicleStatus::Unavailable->value] ?? 0,
            'reservations_draft' => $reservationCounts[ReservationStatus::Draft->value] ?? 0,
            'reservations_confirmed' => $reservationCounts[ReservationStatus::Confirmed->value] ?? 0,
            'reservations_on_rent' => $reservationCounts[ReservationStatus::OnRent->value] ?? 0,
            'maintenances_active' => Maintenance::active()->count(),
            'invoices_draft' => Invoice::where('status', InvoiceStatus::Draft->value)->count(),
            'invoices_unpaid' => Invoice::whereIn('status', [InvoiceStatus::Posted->value])->count(),
            'monthly_revenue' => (float) $monthlyRevenue,
        ];
    }

    public function pendingPayments(): Collection
    {
        return Invoice::query()
            ->with(['customer', 'reservation'])
            ->whereIn('status', [InvoiceStatus::Posted->value])
            ->orderBy('created_at')
            ->limit(10)
            ->get();
    }
}
