<?php

namespace Tests\Feature;

use App\Models\CheckOut;
use App\Models\Invoice;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->seed(DemoSeeder::class);
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs($this->user('admin'));

        $routes = [
            'admin.dashboard',
            'admin.users',
            'admin.customers',
            'admin.categories',
            'admin.vehicles',
            'admin.payment-methods',
            'admin.pricing',
            'admin.activity-log',
            'rental.dashboard',
            'rental.search',
            'rental.reservations.index',
            'rental.reservations.create',
            'rental.customers',
            'fleet.dashboard',
            'fleet.checkouts.index',
            'fleet.checkins.index',
            'maintenance.dashboard',
            'maintenance.index',
            'finance.dashboard',
            'finance.invoices.index',
            'finance.payments.index',
            'finance.deposits.index',
            'finance.revenue',
            'reports.availability',
            'reports.maintenance',
            'reports.revenue',
            'reports.tracking',
        ];

        foreach ($routes as $name) {
            $this->get(route($name))->assertOk();
        }
    }

    public function test_rental_pages_render(): void
    {
        $this->actingAs($this->user('rental'));
        $draft = Reservation::where('status', 'draft')->firstOrFail();

        foreach (['rental.dashboard', 'rental.search', 'rental.reservations.index', 'rental.reservations.create', 'rental.customers', 'reports.availability', 'reports.tracking'] as $name) {
            $this->get(route($name))->assertOk();
        }

        $this->get(route('rental.reservations.edit', $draft))->assertOk();
        $this->get(route('reservations.show', $draft))->assertOk();
    }

    public function test_fleet_pages_render(): void
    {
        $this->actingAs($this->user('fleet'));
        $confirmed = Reservation::where('status', 'confirmed')->firstOrFail();
        $checkOut = CheckOut::firstOrFail();

        foreach (['fleet.dashboard', 'fleet.checkouts.index', 'fleet.checkins.index', 'reports.maintenance'] as $name) {
            $this->get(route($name))->assertOk();
        }

        $this->get(route('fleet.checkouts.create', $confirmed))->assertOk();

        if ($checkOut) {
            $this->get(route('fleet.checkins.create', $checkOut))->assertOk();
        }
    }

    public function test_maintenance_and_finance_pages_render(): void
    {
        $invoice = Invoice::firstOrFail();

        $this->actingAs($this->user('maintenance'));
        $this->get(route('maintenance.dashboard'))->assertOk();
        $this->get(route('maintenance.index'))->assertOk();
        $this->get(route('reports.maintenance'))->assertOk();

        $this->actingAs($this->user('finance'));
        $this->get(route('finance.dashboard'))->assertOk();
        $this->get(route('finance.invoices.index'))->assertOk();
        $this->get(route('finance.payments.index'))->assertOk();
        $this->get(route('finance.deposits.index'))->assertOk();
        $this->get(route('finance.revenue'))->assertOk();
        $this->get(route('invoices.show', $invoice))->assertOk();
        $this->get(route('reports.revenue'))->assertOk();
    }

    public function test_customer_portal_pages_render_and_respect_ownership(): void
    {
        $customer = $this->user('customer');
        $this->actingAs($customer);

        foreach (['portal.dashboard', 'portal.search', 'portal.book', 'portal.reservations'] as $name) {
            $this->get(route($name))->assertOk();
        }

        $own = Reservation::where('customer_id', $customer->customer->id)->firstOrFail();
        $other = Reservation::where('customer_id', '!=', $customer->customer->id)->firstOrFail();
        $otherInvoice = Invoice::where('customer_id', '!=', $customer->customer->id)->firstOrFail();

        $this->get(route('reservations.show', $own))->assertOk();
        $this->get(route('reservations.show', $other))->assertForbidden();
        $this->get(route('invoices.show', $otherInvoice))->assertForbidden();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }
}
