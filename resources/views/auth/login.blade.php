<x-layouts::guest title="Masuk" width="max-w-4xl" :padded="false">
    <div class="grid lg:grid-cols-12" x-data="{ identifier: @js(old('identifier', '')), password: '', showPassword: false }">
        {{-- Left Showcase Panel --}}
        <div class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 p-8 text-white lg:col-span-5 lg:flex">
            <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-indigo-500/20 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 h-48 w-48 rounded-full bg-blue-500/20 blur-2xl" aria-hidden="true"></div>

            <div class="relative">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-200 ring-1 ring-white/15">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Fleet & Rental Management
                </span>
                <h2 class="mt-5 text-2xl font-extrabold leading-snug tracking-tight text-white">
                    Operasional Rental Rafi Motor Lebih Cepat & Terkontrol.
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-300">
                    Satu platform terpadu untuk reservasi, serah terima digital, pemeliharaan armada, hingga penagihan.
                </p>
            </div>

            <div class="relative mt-8 space-y-3.5">
                <div class="flex items-start gap-3 rounded-2xl bg-white/[0.06] p-3 ring-1 ring-white/10">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500/25 text-indigo-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-white">Cek Ketersediaan Real-time</p>
                        <p class="text-[11px] text-slate-300/80">Deteksi bentrok jadwal & estimasi paket sewa otomatis.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl bg-white/[0.06] p-3 ring-1 ring-white/10">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/25 text-emerald-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" /></svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-white">Check-Out & TTD Digital</p>
                        <p class="text-[11px] text-slate-300/80">Checklist kondisi unit lengkap dengan tanda tangan langsung.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl bg-white/[0.06] p-3 ring-1 ring-white/10">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-500/25 text-sky-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75" /></svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-white">Invoice & Deposit Otomatis</p>
                        <p class="text-[11px] text-slate-300/80">Kalkulasi denda, pembayaran, dan rekonsiliasi deposit.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Form Panel --}}
        <div class="p-6 sm:p-8 lg:col-span-7 lg:p-10">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Masuk ke Axima ERP</h1>
                <p class="mt-1 text-sm text-slate-500">Gunakan akun internal atau akun customer Anda.</p>
            </div>

            <x-form-errors class="mb-4" />

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="identifier" value="Username atau Email" />
                    <x-text-input id="identifier" name="identifier" type="text" x-model="identifier" :value="old('identifier')" required autofocus autocomplete="username" spellcheck="false" placeholder="admin atau admin@axima.test" />
                </div>

                <div>
                    <x-input-label for="password" value="Password" />
                    <div class="relative">
                        <input id="password" name="password" :type="showPassword ? 'text' : 'password'" x-model="password" required autocomplete="current-password" placeholder="••••••••" class="input pr-11" />
                        <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-slate-600 focus-visible:outline-none focus-visible:text-indigo-600">
                            <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-slate-600 select-none">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <x-primary-button class="w-full py-3">
                    <span>Masuk</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </x-primary-button>
            </form>

            <div class="mt-6 rounded-2xl border border-slate-200/80 bg-slate-50/80 p-4 text-xs text-slate-600">
                <div class="mb-2.5 flex items-center justify-between gap-2">
                    <p class="font-semibold text-slate-700">Akun Demo (klik untuk isi cepat)</p>
                    <span class="rounded-md bg-white px-2 py-0.5 font-mono text-[11px] text-slate-500 ring-1 ring-slate-200">pass: password</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['admin', 'rental', 'fleet', 'maintenance', 'finance', 'customer'] as $demo)
                        <button type="button"
                                @click="identifier = '{{ $demo }}'; password = 'password'"
                                class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-center font-mono text-[11px] font-semibold text-slate-700 shadow-2xs transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                            {{ $demo }}
                        </button>
                    @endforeach
                </div>
            </div>

            <p class="mt-6 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 underline decoration-indigo-200 underline-offset-4 hover:text-indigo-700 hover:decoration-indigo-600">Daftar sebagai customer</a>
            </p>
        </div>
    </div>
</x-layouts::guest>
