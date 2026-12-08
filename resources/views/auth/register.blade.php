@extends('layouts.guest')

@section('title', 'Buat Akun Pembimbing - Rayonku')

@section('content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
    <!-- Left Preview & Feature Panel -->
    <div class="lg:col-span-5 relative overflow-hidden bg-gradient-to-br from-[#3F3A96] via-[#2C286D] to-[#1B1944] text-white px-7 py-8 sm:px-9 sm:py-9 flex flex-col justify-between">
        <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 22px 22px;"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-indigo-500/20 blur-2xl"></div>

        <!-- Brand -->
        <div class="relative flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white text-[#3F3A96] flex items-center justify-center shadow-lg">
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

        <!-- Center Copy & Floating Dashboard Preview -->
        <div class="relative my-7 space-y-5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-indigo-200 text-[10px] font-semibold uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-300"></span>
                <span>Ruang Kerja Pembimbing Rayon</span>
            </div>

            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight text-white">
                    Pendampingan siswa, lebih terarah
                </h1>
                <p class="text-xs sm:text-sm text-indigo-100/75 mt-2 leading-relaxed">
                    Pantau perkembangan, kedisiplinan, dan aktivitas siswa dalam satu sistem yang rapi dan mudah ditindaklanjuti.
                </p>
            </div>

            <!-- Floating White Summary Card -->
            <div class="bg-white text-slate-800 rounded-2xl p-4 shadow-2xl space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="text-xs font-bold text-slate-900">Ringkasan rayon hari ini</div>
                        <div class="text-[11px] text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</div>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Terintegrasi
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div class="rounded-xl bg-indigo-50 px-2.5 py-2">
                        <div class="text-sm font-extrabold text-indigo-700">128</div>
                        <div class="text-[10px] text-indigo-600/80">Siswa aktif</div>
                    </div>
                    <div class="rounded-xl bg-amber-50 px-2.5 py-2">
                        <div class="text-sm font-extrabold text-amber-700">8</div>
                        <div class="text-[10px] text-amber-600/80">Perlu perhatian</div>
                    </div>
                    <div class="rounded-xl bg-emerald-50 px-2.5 py-2">
                        <div class="text-sm font-extrabold text-emerald-700">93%</div>
                        <div class="text-[10px] text-emerald-600/80">Kehadiran</div>
                    </div>
                </div>

                <div class="space-y-1.5 pt-1 text-[11px]">
                    <div class="flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-slate-50">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-[10px]">FH</span>
                            <div>
                                <div class="font-semibold text-slate-800 leading-tight">Fauzan Herhakim</div>
                                <div class="text-[10px] text-slate-400">Kedisiplinan &middot; XI PPLG 1</div>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold text-[10px]">Terpantau</span>
                    </div>
                    <div class="flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-slate-50">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-[10px]">KA</span>
                            <div>
                                <div class="font-semibold text-slate-800 leading-tight">Kayla Aurelia</div>
                                <div class="text-[10px] text-slate-400">Pramuka &middot; X PPLG 1</div>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold text-[10px]">Aktif</span>
                    </div>
                    <div class="flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-slate-50">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 font-bold flex items-center justify-center text-[10px]">KI</span>
                            <div>
                                <div class="font-semibold text-slate-800 leading-tight">Kian Iqbal</div>
                                <div class="text-[10px] text-slate-400">Tindak lanjut pembimbing</div>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-semibold text-[10px]">Ditinjau</span>
                    </div>
                </div>
            </div>

            <!-- 3 Feature Highlights -->
            <div class="space-y-3 pt-1 text-xs">
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <div class="font-semibold text-white">Pemantauan menyeluruh</div>
                        <div class="text-[11px] text-indigo-200/75">Data siswa dan perkembangan rayon selalu terhubung.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <div class="font-semibold text-white">Kedisiplinan tercatat rapi</div>
                        <div class="text-[11px] text-indigo-200/75">Setiap kejadian memiliki riwayat dan poin yang jelas.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <div>
                        <div class="font-semibold text-white">Aktivitas ikut berkembang</div>
                        <div class="text-[11px] text-indigo-200/75">Catat kehadiran ekstrakurikuler dan seni budaya.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Trust Note -->
        <div class="relative flex items-center gap-2 text-[11px] text-indigo-200/75 pt-2 border-t border-white/10">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            <span>Data sekolah tersimpan aman dan hanya diakses pengguna terverifikasi.</span>
        </div>
    </div>

    <!-- Right Registration Card Panel -->
    <div class="lg:col-span-7 bg-[#F5F7FB] flex flex-col justify-between px-5 py-6 sm:px-10 lg:px-14">
        <!-- Top Status Bar -->
        <div class="flex items-center justify-between text-xs text-slate-500">
            <div class="inline-flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>Pendaftaran akun aman</span>
            </div>
            <a href="mailto:admin@rayon.sch.id" class="font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1">
                <span>Pusat Bantuan</span>
            </a>
        </div>

        <!-- Elevated Registration Card -->
        <div class="w-full max-w-xl mx-auto my-auto py-6">
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/70 border border-slate-200/70 p-6 sm:p-8">
                <div class="text-center mb-6">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-bold uppercase tracking-wider">
                        Akun Pembimbing Rayon
                    </span>
                    <h2 class="text-2xl font-extrabold text-slate-900 mt-2.5">Buat Akun Pembimbing</h2>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                        Lengkapi data berikut untuk mulai memantau siswa dan mengelola aktivitas rayon Anda.
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs text-rose-700 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                            <input name="nama_lengkap" type="text" value="{{ old('nama_lengkap') }}" required
                                placeholder="Masukkan nama lengkap"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                            <input name="email" type="email" value="{{ old('email') }}" required
                                placeholder="nama@sekolah.sch.id"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                            <input name="username" type="text" value="{{ old('username') }}" required
                                placeholder="Contoh: trinov"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                            <input name="nomor_hp" type="text" value="{{ old('nomor_hp') }}" required
                                placeholder="081234567890"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">NIP / ID Pembimbing (Opsional)</label>
                            <input name="nip" type="text" value="{{ old('nip') }}"
                                placeholder="Masukkan NIP atau ID"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Rayon (Opsional)</label>
                            <select name="rayon_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-700 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                <option value="">Pilih rayon binaan nanti</option>
                                @foreach($rayons ?? [] as $r)
                                    <option value="{{ $r->id }}" @selected(old('rayon_id') == $r->id)>{{ $r->nama_rayon }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                            <div class="relative">
                                <input id="reg_password" name="password" type="password" required oninput="updateStrength(this.value)"
                                    placeholder="••••••••"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 pr-9 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                <button type="button" onclick="toggleRegPassword('reg_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            <div class="grid grid-cols-4 gap-1 mt-1.5">
                                <div id="str-1" class="h-1 rounded-full bg-slate-200 transition"></div>
                                <div id="str-2" class="h-1 rounded-full bg-slate-200 transition"></div>
                                <div id="str-3" class="h-1 rounded-full bg-slate-200 transition"></div>
                                <div id="str-4" class="h-1 rounded-full bg-slate-200 transition"></div>
                            </div>
                            <div class="text-[10px] text-slate-400 mt-1">Minimal 6 karakter, disarankan kombinasi huruf &amp; angka.</div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
                            <div class="relative">
                                <input id="reg_password_confirm" name="password_confirmation" type="password" required
                                    placeholder="••••••••"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 pr-9 py-2.5 text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                <button type="button" onclick="toggleRegPassword('reg_password_confirm')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer pt-1">
                        <input type="checkbox" required class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Saya menyetujui <span class="text-indigo-600 font-semibold">syarat</span> dan <span class="text-indigo-600 font-semibold">kebijakan privasi</span></span>
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-[#4E46E5] hover:bg-[#4338CA] text-white font-semibold py-3 text-sm shadow-md shadow-indigo-600/20 flex items-center justify-center gap-2 transition">
                        <span>Daftar Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <div class="text-center text-xs text-slate-500 mt-5 pt-4 border-t border-slate-100">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline ml-0.5">Masuk</a>
                </div>
            </div>

            <div class="text-center text-[11px] text-slate-400 mt-4">
                Tautan verifikasi akun siap digunakan setelah pendaftaran.
            </div>
        </div>

        <div class="text-center text-[11px] text-slate-400 pt-2">
            &copy; {{ date('Y') }} Sistem Pantau Rayon &middot; Dibuat untuk lingkungan sekolah
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleRegPassword(id) {
    const el = document.getElementById(id);
    if (el) el.type = el.type === 'password' ? 'text' : 'password';
}

function updateStrength(val) {
    let score = 0;
    if (val.length >= 6) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val) || val.length >= 10) score++;

    const colors = ['bg-rose-500', 'bg-amber-500', 'bg-indigo-500', 'bg-emerald-500'];
    for (let i = 1; i <= 4; i++) {
        const bar = document.getElementById('str-' + i);
        bar.className = 'h-1 rounded-full transition ' + (i <= score ? colors[Math.max(0, score - 1)] : 'bg-slate-200');
    }
}
</script>
@endpush
