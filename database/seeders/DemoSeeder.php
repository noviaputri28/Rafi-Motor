<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\RentalPackage;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\CheckInService;
use App\Services\CheckOutService;
use App\Services\InvoiceService;
use App\Services\MaintenanceService;
use App\Services\PaymentService;
use App\Services\ReservationService;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    private const DEMO_SIGNATURE = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    public function run(): void
    {
        if (Reservation::exists()) {
            return;
        }

        $rental = User::where('username', 'rental')->firstOrFail();
        $fleet = User::where('username', 'fleet')->firstOrFail();
        $finance = User::where('username', 'finance')->firstOrFail();
        $maintenanceUser = User::where('username', 'maintenance')->firstOrFail();

        $siti = Customer::where('phone', '081298765432')->firstOrFail();
        $agus = Customer::where('phone', '081377788899')->firstOrFail();
        $budi = Customer::where('email', 'customer@axima.test')->firstOrFail();

        $beat = Vehicle::where('plate_number', 'DK 2001 RM')->firstOrFail();
        $avanza = Vehicle::where('plate_number', 'DK 1001 RM')->firstOrFail();
        $xpander = Vehicle::where('plate_number', 'DK 1004 RM')->firstOrFail();
        $scoopy = Vehicle::where('plate_number', 'DK 2005 RM')->firstOrFail();

        $dailyPackage = RentalPackage::where('name', 'Harian')->firstOrFail();
        $helm = Addon::where('name', 'Helm Tambahan')->firstOrFail();
        $transfer = PaymentMethod::where('type', 'transfer')->firstOrFail();

        $reservationService = app(ReservationService::class);
        $checkOutService = app(CheckOutService::class);
        $checkInService = app(CheckInService::class);
        $invoiceService = app(InvoiceService::class);
        $paymentService = app(PaymentService::class);

        $start = now()->subDays(10)->startOfDay();
        $end = now()->subDays(8)->startOfDay();

        $reservation = $reservationService->createDraft([
            'customer_id' => $siti->id,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'vehicle_ids' => [$beat->id],
            'package_id' => $dailyPackage->id,
            'addons' => [$helm->id => 2],
            'deposit_amount' => 100000,
            'notes' => 'Transaksi demo yang sudah selesai.',
        ], $rental);

        $reservation = $reservationService->confirm($reservation, $rental);

        $checkOut = $checkOutService->post($reservation, $fleet, [
            'check_out_date' => $start->toDateString(),
            'signature' => self::DEMO_SIGNATURE,
            'notes' => 'Serah terima demo.',
            'items' => [
                $reservation->items->first()->id => [
                    'checklist' => [
                        'body' => 'baik',
                        'lights' => 'baik',
                        'tires' => 'baik',
                        'brake' => 'baik',
                        'fuel_level' => 'penuh',
                    ],
                    'condition_notes' => 'Kendaraan bersih dan lengkap.',
                ],
            ],
        ]);

        $checkIn = $checkInService->post($checkOut, $fleet, [
            'return_date' => $end->toDateString(),
            'notes' => 'Pengembalian demo.',
            'items' => [
                $checkOut->items->first()->id => [
                    'checklist' => [
                        'body' => 'baik',
                        'lights' => 'baik',
                        'tires' => 'baik',
                        'brake' => 'baik',
                        'fuel_level' => 'tiga per empat',
                    ],
                    'condition_notes' => 'Tidak ada kerusakan.',
                    'result_status' => 'available',
                    'late_fee' => 0,
                    'damage_fee' => 0,
                ],
            ],
        ]);

        $invoice = $invoiceService->post($checkIn->invoice, $finance);

        $paymentService->post($invoice, $finance, [
            'payment_method_id' => $transfer->id,
            'amount' => (float) $invoice->total_amount,
            'payment_date' => $end->toDateString(),
            'reference_number' => 'DEMO-TRF-001',
            'settle_deposit' => true,
            'deposit_notes' => 'Deposit dikembalikan penuh.',
        ]);

        $futureStart = now()->addDays(2)->startOfDay();
        $futureEnd = now()->addDays(4)->startOfDay();

        $future = $reservationService->createDraft([
            'customer_id' => $budi->id,
            'start_date' => $futureStart->toDateString(),
            'end_date' => $futureEnd->toDateString(),
            'vehicle_ids' => [$avanza->id],
            'package_id' => $dailyPackage->id,
            'addons' => [],
            'deposit_amount' => 200000,
            'notes' => 'Reservasi demo yang sudah dikonfirmasi.',
        ], $rental);

        $reservationService->confirm($future, $rental);

        $reservationService->createDraft([
            'customer_id' => $agus->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'vehicle_ids' => [$xpander->id],
            'package_id' => $dailyPackage->id,
            'addons' => [],
            'deposit_amount' => 0,
            'notes' => 'Draft reservasi demo.',
        ], $rental);

        app(MaintenanceService::class)->schedule($scoopy, $maintenanceUser, [
            'type' => 'Servis Rutin',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'description' => 'Servis rutin dan pengecekan rem.',
            'items' => [
                ['description' => 'Ganti oli mesin', 'cost' => 85000],
                ['description' => 'Pengecekan rem depan dan belakang', 'cost' => 50000],
            ],
        ]);
    }
}
