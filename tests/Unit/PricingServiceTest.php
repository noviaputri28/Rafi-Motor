<?php

namespace Tests\Unit;

use App\Models\RentalPackage;
use App\Models\Vehicle;
use App\Services\PricingService;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    private PricingService $pricing;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pricing = new PricingService;
    }

    public function test_days_uses_calendar_difference_with_minimum_one_day(): void
    {
        $this->assertSame(2, $this->pricing->days('2026-02-01', '2026-02-03'));
        $this->assertSame(7, $this->pricing->days('2026-02-01', '2026-02-08'));
        $this->assertSame(1, $this->pricing->days('2026-02-01', '2026-02-01'));
    }

    public function test_days_rejects_end_date_before_start_date(): void
    {
        $this->expectException(ValidationException::class);

        $this->pricing->days('2026-02-03', '2026-02-01');
    }

    public function test_quote_multiplies_daily_rate_by_days_without_package(): void
    {
        $quote = $this->pricing->quote(
            collect([$this->vehicle(350000)]),
            '2026-02-01',
            '2026-02-03',
        );

        $this->assertSame(2, $quote['days']);
        $this->assertEquals(700000, $quote['subtotal']);
        $this->assertEquals(0, $quote['discount_total']);
        $this->assertEquals(0, $quote['addon_total']);
        $this->assertEquals(700000, $quote['total_amount']);
    }

    public function test_quote_applies_package_discount_based_on_minimum_days(): void
    {
        $weekly = new RentalPackage(['name' => 'Mingguan', 'min_days' => 7, 'discount_percent' => 10]);

        $quote = $this->pricing->quote(
            collect([$this->vehicle(350000)]),
            '2026-02-01',
            '2026-02-08',
            $weekly,
        );

        $this->assertEquals(2450000, $quote['subtotal']);
        $this->assertEquals(245000, $quote['discount_total']);
        $this->assertEquals(2205000, $quote['total_amount']);
    }

    public function test_quote_rejects_package_when_duration_is_below_minimum(): void
    {
        $monthly = new RentalPackage(['name' => 'Bulanan', 'min_days' => 30, 'discount_percent' => 15]);

        $this->expectException(ValidationException::class);

        $this->pricing->quote(
            collect([$this->vehicle(350000)]),
            '2026-02-01',
            '2026-02-11',
            $monthly,
        );
    }

    public function test_quote_sums_multiple_vehicles(): void
    {
        $quote = $this->pricing->quote(
            collect([$this->vehicle(350000), $this->vehicle(70000)]),
            '2026-02-01',
            '2026-02-03',
        );

        $this->assertEquals(840000, $quote['subtotal']);
        $this->assertCount(2, $quote['items']);
    }

    private function vehicle(float $rate): Vehicle
    {
        return new Vehicle(['daily_rate' => $rate, 'name' => 'Test', 'plate_number' => 'TEST']);
    }
}
