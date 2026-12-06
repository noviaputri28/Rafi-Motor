<x-layouts::guest title="Daftar" width="max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Daftar Akun Customer</h1>
        <p class="mt-1 text-sm text-slate-500">Lengkapi data diri dan unggah foto KTP untuk verifikasi.</p>
    </div>

    <x-form-errors class="mb-4" />

    <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="name" value="Nama Lengkap" />
                <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus />
            </div>
            <div>
                <x-input-label for="username" value="Username" />
                <x-text-input id="username" name="username" type="text" :value="old('username')" required autocomplete="username" />
            </div>
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" :value="old('email')" required autocomplete="email" />
            </div>
            <div>
                <x-input-label for="phone" value="No. HP / WhatsApp" />
                <x-text-input id="phone" name="phone" type="text" :value="old('phone')" required />
            </div>
        </div>

        <div>
            <x-input-label for="address" value="Alamat" />
            <textarea id="address" name="address" rows="2" class="input" required>{{ old('address') }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="ktp_number" value="Nomor KTP" />
                <x-text-input id="ktp_number" name="ktp_number" type="text" :value="old('ktp_number')" required />
            </div>
            <div>
                <x-input-label for="ktp_photo" value="Foto KTP (JPG/PNG, maks 2 MB)" />
                <input id="ktp_photo" name="ktp_photo" type="file" accept="image/*" required class="input file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-slate-700">
            </div>
            <div>
                <x-input-label for="password" value="Password" />
                <x-text-input id="password" name="password" type="password" required autocomplete="new-password" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" />
            </div>
        </div>

        <x-primary-button class="w-full">Daftar & Masuk</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-slate-900 underline decoration-slate-300 underline-offset-4 hover:decoration-slate-900">Masuk di sini</a>
    </p>
</x-layouts::guest>
