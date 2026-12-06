<x-layouts::guest title="Masuk">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Masuk ke Axima ERP</h1>
        <p class="mt-1 text-sm text-slate-500">Gunakan akun internal atau akun customer Anda.</p>
    </div>

    <x-form-errors class="mb-4" />

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="identifier" value="Username atau Email" />
            <x-text-input id="identifier" name="identifier" type="text" :value="old('identifier')" required autofocus autocomplete="username" placeholder="admin atau admin@axima.test" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••" />
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
            Ingat saya
        </label>

        <x-primary-button class="w-full">Masuk</x-primary-button>
    </form>

    <div class="mt-5 rounded-xl bg-slate-50 p-4 text-xs text-slate-600">
        <p class="mb-2 font-semibold text-slate-700">Akun demo (password: <span class="font-mono">password</span>)</p>
        <div class="grid grid-cols-2 gap-x-3 gap-y-1 font-mono">
            <span>admin</span><span>rental</span>
            <span>fleet</span><span>maintenance</span>
            <span>finance</span><span>customer</span>
        </div>
    </div>

    <p class="mt-6 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-slate-900 underline decoration-slate-300 underline-offset-4 hover:decoration-slate-900">Daftar sebagai customer</a>
    </p>
</x-layouts::guest>
