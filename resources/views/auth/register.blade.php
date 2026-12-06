<x-layouts::guest title="Daftar" width="max-w-2xl">
    <div class="mb-6 flex items-start justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200/60">
                Registrasi Customer
            </span>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">Daftar Akun Customer</h1>
            <p class="mt-1 text-sm text-slate-500">Lengkapi data diri dan unggah foto KTP untuk verifikasi penyewaan.</p>
        </div>
    </div>

    <x-form-errors class="mb-5" />

    <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="name" value="Nama Lengkap" />
                <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus placeholder="Budi Santoso" />
            </div>
            <div>
                <x-input-label for="username" value="Username" />
                <x-text-input id="username" name="username" type="text" :value="old('username')" required autocomplete="username" spellcheck="false" placeholder="budisantoso" />
            </div>
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" :value="old('email')" required autocomplete="email" spellcheck="false" placeholder="budi@email.com" />
            </div>
            <div>
                <x-input-label for="phone" value="No. HP / WhatsApp" />
                <x-text-input id="phone" name="phone" type="tel" :value="old('phone')" required placeholder="081234567890" />
            </div>
        </div>

        <div>
            <x-input-label for="address" value="Alamat Lengkap" />
            <textarea id="address" name="address" rows="2" class="input" required placeholder="Jl. Raya Denpasar No. 10…">{{ old('address') }}</textarea>
        </div>

        <div class="grid gap-4 rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 sm:grid-cols-2">
            <div>
                <x-input-label for="ktp_number" value="Nomor KTP" />
                <x-text-input id="ktp_number" name="ktp_number" type="text" :value="old('ktp_number')" required placeholder="16 digit NIK" />
            </div>
            <div>
                <x-input-label for="ktp_photo" value="Foto KTP (JPG/PNG, maks 2 MB)" />
                <input id="ktp_photo" name="ktp_photo" type="file" accept="image/*" required class="input py-1.5 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <div>
                <x-input-label for="password" value="Password" />
                <x-text-input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi password" />
            </div>
        </div>

        <x-primary-button class="w-full py-3">
            <span>Daftar &amp; Masuk</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 underline decoration-indigo-200 underline-offset-4 hover:text-indigo-700 hover:decoration-indigo-600">Masuk di sini</a>
    </p>
</x-layouts::guest>
