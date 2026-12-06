<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\ErpTestHelpers;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use ErpTestHelpers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_with_username_and_email_redirects_to_role_dashboard(): void
    {
        $this->post(route('login.store'), [
            'identifier' => 'admin',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->user('admin'));

        $this->post(route('logout'));

        $this->post(route('login.store'), [
            'identifier' => 'finance@axima.test',
            'password' => 'password',
        ])->assertRedirect(route('finance.dashboard'));
        $this->assertAuthenticatedAs($this->user('finance'));
    }

    public function test_login_rejects_wrong_password_and_inactive_user(): void
    {
        $this->post(route('login.store'), [
            'identifier' => 'admin',
            'password' => 'salah',
        ])->assertSessionHasErrors('identifier');
        $this->assertGuest();

        $this->user('rental')->update(['is_active' => false]);

        $this->post(route('login.store'), [
            'identifier' => 'rental',
            'password' => 'password',
        ])->assertSessionHasErrors('identifier');
        $this->assertGuest();
    }

    public function test_public_registration_creates_customer_with_private_ktp_file(): void
    {
        Storage::fake('local');

        $response = $this->post(route('register.store'), [
            'name' => 'Made Wijaya',
            'username' => 'made_wijaya',
            'email' => 'made@example.test',
            'phone' => '081300000001',
            'address' => 'Jl. Contoh No. 1, Denpasar',
            'ktp_number' => '5171040404040004',
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('portal.dashboard'));

        $user = User::where('username', 'made_wijaya')->firstOrFail();
        $this->assertSame('customer', $user->role->code);
        $this->assertAuthenticatedAs($user);

        $customer = Customer::where('user_id', $user->id)->firstOrFail();
        $this->assertNotNull($customer->ktp_photo_path);
        $this->assertStringStartsWith('ktp/', $customer->ktp_photo_path);
        Storage::disk('local')->assertExists($customer->ktp_photo_path);
    }

    public function test_ktp_file_access_is_restricted_to_owner_and_internal_roles(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('ktp/uji.jpg', 'file-ktp');

        $customer = $this->user('customer')->customer;
        $customer->update(['ktp_photo_path' => 'ktp/uji.jpg']);

        $this->actingAs($this->user('customer'))->get(route('files.ktp', $customer))->assertOk();
        $this->actingAs($this->user('rental'))->get(route('files.ktp', $customer))->assertOk();
        $this->actingAs($this->user('admin'))->get(route('files.ktp', $customer))->assertOk();

        $otherCustomerUser = User::create([
            'role_id' => Role::where('code', 'customer')->firstOrFail()->id,
            'name' => 'Customer Lain',
            'username' => 'customer_lain',
            'email' => 'lain@example.test',
            'password' => 'password',
            'is_active' => true,
        ]);
        Customer::create([
            'user_id' => $otherCustomerUser->id,
            'name' => 'Customer Lain',
            'phone' => '081399990000',
            'email' => 'lain@example.test',
        ]);

        $this->actingAs($otherCustomerUser)->get(route('files.ktp', $customer))->assertForbidden();
    }
}
