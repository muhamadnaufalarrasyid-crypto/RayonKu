@extends('layouts.guest')

@section('title', 'Masuk - Rayonku | Sistem Pembimbing Siswa')

@section('content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
    <!-- Left Hero Panel -->
    <div class="lg:col-span-5 relative overflow-hidden bg-gradient-to-br from-[#524CB6] via-[#3F3A96] to-[#272462] text-white px-7 py-8 sm:px-10 sm:py-10 flex flex-col justify-between">
        <!-- Subtle institutional pattern & decorative glow -->
        <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 22px 22px;"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-indigo-400/20 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-20 w-72 h-72 rounded-full bg-indigo-300/10 blur-3xl"></div>

        <!-- Brand -->
        <div class="relative flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white text-[#4640AD] flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div>
                <div class="font-bold text-base leading-tight text-white">Rayonku</div>
                <div class="text-[10px] font-semibold tracking-[0.14em] uppercase text-indigo-200">{{ $appSchoolName ?? 'Sistem Pembimbing Siswa' }}</div>
            </div>
        </div>

        <!-- Center Copy & Stats -->
        <div class="relative my-10 space-y-6">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-indigo-100 text-xs font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Mendampingi siswa, setiap hari</span>
            </div>

            <h1 class="text-3xl sm:text-[34px] font-extrabold leading-[1.18] tracking-tight text-white">
                Data yang rapi untuk pendampingan yang lebih berarti.
            </h1>

            <p class="text-sm text-indigo-100/80 leading-relaxed max-w-md">
                Pantau perkembangan akademik, kedisiplinan, dan aktivitas siswa rayon dalam satu ruang kerja yang terhubung.
            </p>

            <div class="grid grid-cols-3 gap-3 max-w-md pt-1">
                <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-3 backdrop-blur-sm">
                    <div class="w-6 h-6 rounded-lg bg-white/15 flex items-center justify-center mb-2">
                        <svg class="w-3.5 h-3.5 text-indigo-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="text-sm font-bold text-white">36+</div>
                    <div class="text-[11px] text-indigo-200/90">Siswa binaan</div>
                </div>

                <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-3 backdrop-blur-sm">
                    <div class="w-6 h-6 rounded-lg bg-white/15 flex items-center justify-center mb-2">
                        <svg class="w-3.5 h-3.5 text-indigo-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="text-sm font-bold text-white">Aman</div>
                    <div class="text-[11px] text-indigo-200/90">Data terlindungi</div>
                </div>

                <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-3 backdrop-blur-sm">
                    <div class="w-6 h-6 rounded-lg bg-white/15 flex items-center justify-center mb-2">
                        <svg class="w-3.5 h-3.5 text-indigo-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div class="text-sm font-bold text-white">Cepat</div>
                    <div class="text-[11px] text-indigo-200/90">Laporan orang tua</div>
                </div>
            </div>
        </div>

        <!-- Bottom Quote -->
        <div class="relative rounded-xl bg-white/10 border border-white/15 px-4 py-3 flex items-center gap-3 text-xs text-indigo-100/90">
            <span class="w-7 h-7 rounded-full bg-white/15 flex items-center justify-center font-bold shrink-0">“</span>
            <p class="leading-relaxed">
                "Setiap catatan kecil membantu kami hadir lebih tepat untuk siswa." <span class="text-indigo-200 font-semibold">— Tim Kurikulum</span>
            </p>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="lg:col-span-7 bg-white flex flex-col justify-between px-6 py-6 sm:px-12 lg:px-16">
        <!-- Top Utility Link -->
        <div class="flex items-center justify-between text-xs text-slate-500">
            <span class="lg:hidden font-bold text-indigo-700">Rayonku</span>
            <div class="ml-auto">
                Mengalami kendala?
                <a href="mailto:admin@rayon.sch.id" class="font-semibold text-indigo-600 hover:text-indigo-700 ml-1">Hubungi Admin</a>
            </div>
        </div>

        <!-- Main Login Form -->
        <div class="w-full max-w-md mx-auto my-auto py-8">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>

            <h2 class="text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">Selamat datang kembali</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1.5 mb-6 leading-relaxed">
                Masuk ke akun pembimbing siswa atau admin untuk melanjutkan pendampingan rayon Anda.
            </p>

            @if(session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-medium text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="login" class="block text-xs font-semibold text-slate-700 mb-1.5">Email atau username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                            placeholder="nama@sekolah.sch.id atau username"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-10 pr-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input id="password" name="password" type="password" required
                            placeholder="••••••••••••"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-10 pr-10 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Tampilkan kata sandi"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-0.5">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                    <button type="button" onclick="document.getElementById('lupa-password-note').classList.toggle('hidden')"
                        class="font-semibold text-indigo-600 hover:text-indigo-700">
                        Lupa password?
                    </button>
                </div>

                <div id="lupa-password-note" class="hidden rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-800">
                    Silakan hubungi Administrator sekolah untuk mereset kata sandi akun Anda melalui menu <strong>Manajemen User</strong>.
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#4E46E5] hover:bg-[#4338CA] text-white font-semibold py-3 text-sm shadow-md shadow-indigo-600/20 flex items-center justify-center gap-2 transition">
                    <span>Masuk sebagai Pembimbing / Admin</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </form>

            <!-- Security Info Box -->
            <div class="mt-4 rounded-xl bg-indigo-50/70 border border-indigo-100 px-4 py-3 flex items-start gap-2.5 text-xs text-slate-600">
                <svg class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span>Akses halaman ini hanya untuk pembimbing siswa dan admin yang terdaftar dan telah diverifikasi.</span>
            </div>

            <!-- Link to Register -->
            <div class="mt-4 text-center text-xs text-slate-500">
                Belum punya akun pembimbing?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:underline ml-0.5">Buat Akun Pembimbing</a>
            </div>

            <!-- Demo Quick Fill -->
            {{-- <div class="mt-5 pt-4 border-t border-slate-100">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Akun Demo (Klik untuk isi otomatis)</div>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button type="button" onclick="fillDemo('trinov', 'password123')" class="text-left p-2.5 rounded-xl bg-slate-50 hover:bg-indigo-50 border border-slate-200/80 transition">
                        <div class="font-semibold text-slate-800">Pembimbing</div>
                        <div class="text-slate-500 truncate">trinov / password123</div>
                    </button>
                    <button type="button" onclick="fillDemo('admin', 'password123')" class="text-left p-2.5 rounded-xl bg-slate-50 hover:bg-indigo-50 border border-slate-200/80 transition">
                        <div class="font-semibold text-slate-800">Admin</div>
                        <div class="text-slate-500 truncate">admin / password123</div>
                    </button>
                </div>
            </div> --}}
        </div>

        <!-- Footer -->
        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400 pt-4 border-t border-slate-100">
            <span>&copy; {{ date('Y') }} Rayonku &middot; Sistem Pemantauan Siswa Rayon</span>
            <div class="flex items-center gap-4">
                <span>Kebijakan Privasi</span>
                <span>v2.4.0</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function fillDemo(user, pass) {
    document.getElementById('login').value = user;
    document.getElementById('password').value = pass;
}

function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.classList.toggle('text-indigo-600');
}
</script>
@endpush
