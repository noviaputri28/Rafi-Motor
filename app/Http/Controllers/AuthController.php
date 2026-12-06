<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly ActivityLogService $activity) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($credentials['identifier'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = User::query()->where($field, $credentials['identifier'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => 'Username/email atau password salah.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'identifier' => 'Akun Anda tidak aktif. Hubungi admin.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $this->activity->log('auth.login', $user, "{$user->name} masuk ke aplikasi.");

        $target = UserRole::tryFrom($user->role?->code ?? '')?->dashboardRoute() ?? route('dashboard');

        return redirect()->intended($target);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'ktp_number' => ['required', 'string', 'max:30'],
            'ktp_photo' => ['required', 'image', 'max:2048'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $role = Role::query()->where('code', UserRole::Customer->value)->firstOrFail();
        $ktpPath = $request->file('ktp_photo')->store('ktp', 'local');

        $user = DB::transaction(function () use ($data, $role, $ktpPath) {
            $user = User::create([
                'role_id' => $role->id,
                'name' => $data['name'],
                'username' => strtolower($data['username']),
                'email' => strtolower($data['email']),
                'phone' => $data['phone'],
                'password' => $data['password'],
                'is_active' => true,
            ]);

            Customer::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => strtolower($data['email']),
                'address' => $data['address'],
                'ktp_number' => $data['ktp_number'],
                'ktp_photo_path' => $ktpPath,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $this->activity->log('auth.registered', $user, "Customer {$user->name} mendaftar melalui portal.");

        return redirect()->route('portal.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        if ($request->user()) {
            $this->activity->log('auth.logout', $request->user(), "{$request->user()->name} keluar dari aplikasi.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
