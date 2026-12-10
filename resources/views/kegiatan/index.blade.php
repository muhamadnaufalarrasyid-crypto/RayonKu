@extends('layouts.app')

@section('title', 'Eskul & Seni Budaya - Sistem Siswa Rayon')
@section('header', 'Input Eskul & Seni Budaya')
@section('subheader', 'Pencatatan presensi kehadiran dan poin keaktifan siswa secara massal')

@section('content')
<!-- Tabs & Filter Rayon -->
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:px-5 flex flex-wrap items-center justify-between gap-4">
    <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200/70 gap-1">
        <a href="{{ route('kegiatan.index', ['tab' => 'eskul', 'rayon_id' => $selectedRayonId]) }}"
            class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition {{ $tab === 'eskul' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            Ekstrakurikuler ({{ $weights['eskul'] ?? 30 }}%)
        </a>
        <a href="{{ route('kegiatan.index', ['tab' => 'seni', 'rayon_id' => $selectedRayonId]) }}"
            class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition {{ $tab === 'seni' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            Seni Budaya ({{ $weights['seni'] ?? 30 }}%)
        </a>
    </div>

    <form method="GET" action="{{ route('kegiatan.index') }}" class="flex items-center gap-2.5">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <label class="text-xs font-semibold text-slate-500">Rayon Presensi:</label>
        @if($rayons->isEmpty())
            <span class="text-xs text-amber-700 font-semibold">Belum ada rayon</span>
        @else
            <select name="rayon_id" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-sm text-slate-800 focus:bg-white focus:border-indigo-500 outline-none">
                @foreach($rayons as $r)
                    <option value="{{ $r->id }}" @selected($selectedRayonId === $r->id)>{{ $r->nama_rayon }}</option>
                @endforeach
            </select>
        @endif
    </form>
</div>

@if($tab === 'eskul')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Presensi Massal Eskul -->
        <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Konfirmasi Tidak Hadir Ekstrakurikuler</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Catat siswa yang tidak hadir beserta alasannya untuk dicetak sebagai bukti PDF ke instruktur</p>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="markAllStatus('eskul-status', 'Hadir', 15)" class="px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-xs font-semibold hover:bg-emerald-100 transition">
                        Semua Hadir
                    </button>
                    <button type="button" onclick="markAllStatus('eskul-status', 'Izin', 0)" class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200/80 text-amber-700 text-xs font-semibold hover:bg-amber-100 transition">
                        Semua Izin
                    </button>
                </div>
            </div>

            @if($eskuls->isEmpty())
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                    Belum ada master ekstrakurikuler. Tambahkan ekstrakurikuler terlebih dahulu di panel sebelah kanan.
                </div>
            @else
                <form method="POST" action="{{ route('kegiatan.eskul.presensi') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Ekstrakurikuler</label>
                            <select name="eskul_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                                @foreach($eskuls as $e)
                                    <option value="{{ $e->id }}">{{ $e->nama_eskul }} ({{ $e->pembimbing_guru }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Sesi</label>
                            <input name="sesi_tanggal" type="date" required value="{{ now()->format('Y-m-d') }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                        </div>
                    </div>

                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <tr>
                                    <th class="px-4 py-2.5">Siswa</th>
                                    <th class="px-3 py-2.5">Status</th>
                                    <th class="px-3 py-2.5">Alasan Tidak Hadir</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($siswas as $idx => $s)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-4 py-2.5">
                                            <input type="hidden" name="entries[{{ $idx }}][siswa_id]" value="{{ $s->id }}">
                                            <div class="font-semibold text-slate-900">{{ $s->nama }}</div>
                                            <div class="text-xs text-slate-500 tabular-nums">{{ $s->nis }} &middot; {{ $s->kelas }}</div>
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <select name="entries[{{ $idx }}][status]" onchange="syncRowScore(this, 'eskul-score-{{ $idx }}', 15)"
                                                class="eskul-status w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium focus:border-indigo-500 outline-none">
                                                <option value="Hadir">Hadir</option>
                                                <option value="Izin">Izin</option>
                                                <option value="Sakit">Sakit</option>
                                                <option value="Alpa">Alpa</option>
                                            </select>
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <input type="text" name="entries[{{ $idx }}][alasan]" placeholder="Alasan jika tidak hadir..."
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs focus:border-indigo-500 outline-none">
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-4 py-8 text-center text-slate-400">Belum ada siswa di rayon ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($siswas->isNotEmpty())
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-xs text-slate-500">Total {{ $siswas->count() }} siswa akan dicatat pada sesi ini</span>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-sm shadow-indigo-600/20 transition">
                                Simpan Konfirmasi Tidak Hadir
                            </button>
                        </div>
                    @endif
                </form>
            @endif
        </div>

        <!-- Master Eskul -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 h-fit space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Daftar Ekstrakurikuler</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelola daftar kegiatan ekstrakurikuler</p>
            </div>
            <form method="POST" action="{{ route('kegiatan.eskul.master') }}" class="space-y-2.5">
                @csrf
                <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
                <input name="nama_eskul" type="text" required placeholder="Nama ekstrakurikuler" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                <input name="pembimbing_guru" type="text" required placeholder="Guru pembina" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                <button type="submit" class="w-full rounded-xl border border-slate-200 hover:bg-slate-50 py-2 text-xs font-semibold text-slate-700 transition">+ Tambah Eskul</button>
            </form>

            <div class="divide-y divide-slate-100 text-sm pt-2">
                @forelse($eskuls as $e)
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-semibold text-slate-800">{{ $e->nama_eskul }}</div>
                            <div class="text-xs text-slate-500">Pembina: {{ $e->pembimbing_guru }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-4 text-center text-xs text-slate-400">Belum ada data eskul.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Rekap Jumlah Ketidakhadiran Ekstrakurikuler -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-slate-200/90 bg-slate-50/50 flex flex-wrap items-center justify-between gap-2">
            <div>
                <div class="font-bold text-slate-900">Rekap Jumlah Ketidakhadiran Ekstrakurikuler</div>
                <div class="text-xs text-slate-500 mt-0.5">Akumulasi ketidakhadiran siswa (Izin, Sakit, Alpa) pada rayon terpilih</div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3 text-center">Izin</th>
                        <th class="px-4 py-3 text-center">Sakit</th>
                        <th class="px-4 py-3 text-center">Alpa</th>
                        <th class="px-4 py-3 text-center">Total Tidak Hadir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rekapKetidakhadiranEskul as $rekap)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $rekap->siswa->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-500 tabular-nums">{{ $rekap->siswa->nis ?? '-' }} &middot; {{ $rekap->siswa->kelas ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-center tabular-nums text-amber-700 font-semibold">{{ $rekap->total_izin }}</td>
                            <td class="px-4 py-3 text-center tabular-nums text-sky-700 font-semibold">{{ $rekap->total_sakit }}</td>
                            <td class="px-4 py-3 text-center tabular-nums text-rose-700 font-semibold">{{ $rekap->total_alpa }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 tabular-nums">
                                    {{ $rekap->total_tidak_hadir }}x
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada data ketidakhadiran eskul.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Riwayat Eskul -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200/90 bg-slate-50/50 font-bold text-slate-900">Riwayat Konfirmasi Tidak Hadir &amp; Presensi Ekstrakurikuler</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Ekstrakurikuler</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($riwayatEskul as $row)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 text-xs text-slate-500 tabular-nums">{{ $row->sesi_tanggal->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-800">{{ $row->siswa->nama }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $row->eskul->nama_eskul }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $row->status === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : ($row->status === 'Alpa' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ $row->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600 max-w-xs">{{ $row->alasan ?: '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-3">
                                    @if($row->status !== 'Hadir')
                                        <a href="{{ route('kegiatan.eskul.pdf', $row) }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                                            Cetak PDF
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('kegiatan.eskul.destroy', ['presensi' => $row, 'rayon_id' => $selectedRayonId]) }}" data-confirm="Hapus presensi eskul {{ $row->siswa->nama }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada presensi eskul.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($riwayatEskul->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/40">{{ $riwayatEskul->links() }}</div>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Presensi Massal Seni Budaya -->
        <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Presensi Massal Seni Budaya</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Catat partisipasi, skor aktivitas, dan catatan kegiatan seni budaya siswa</p>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="markAllStatus('seni-status', 'Hadir', 85)" class="px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-xs font-semibold hover:bg-emerald-100 transition">
                        Semua Hadir
                    </button>
                    <button type="button" onclick="markAllStatus('seni-status', 'Izin', 0)" class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200/80 text-amber-700 text-xs font-semibold hover:bg-amber-100 transition">
                        Semua Izin
                    </button>
                </div>
            </div>

            @if($senis->isEmpty())
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                    Belum ada master seni budaya. Tambahkan kegiatan seni budaya terlebih dahulu di panel sebelah kanan.
                </div>
            @else
                <form method="POST" action="{{ route('kegiatan.seni.presensi') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Seni Budaya</label>
                            <select name="seni_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                                @foreach($senis as $sn)
                                    <option value="{{ $sn->id }}">{{ $sn->nama_seni }} ({{ $sn->pembimbing_guru }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Sesi</label>
                            <input name="sesi_tanggal" type="date" required value="{{ now()->format('Y-m-d') }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                        </div>
                    </div>

                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <tr>
                                    <th class="px-4 py-2.5">Siswa</th>
                                    <th class="px-3 py-2.5">Status</th>
                                    <th class="px-3 py-2.5 w-24">Skor</th>
                                    <th class="px-4 py-2.5">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($siswas as $idx => $s)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-4 py-2.5">
                                            <input type="hidden" name="entries[{{ $idx }}][siswa_id]" value="{{ $s->id }}">
                                            <div class="font-semibold text-slate-900">{{ $s->nama }}</div>
                                            <div class="text-xs text-slate-500">{{ $s->kelas }}</div>
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <select name="entries[{{ $idx }}][status]" onchange="syncRowScore(this, 'seni-score-{{ $idx }}', 85)"
                                                class="seni-status w-full rounded-xl border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium focus:border-indigo-500 outline-none">
                                                <option value="Hadir">Hadir</option>
                                                <option value="Izin">Izin</option>
                                                <option value="Sakit">Sakit</option>
                                                <option value="Alpa">Alpa</option>
                                            </select>
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <input id="seni-score-{{ $idx }}" type="number" name="entries[{{ $idx }}][skor_aktivitas]" value="85" min="0" max="100"
                                                class="seni-score w-full rounded-xl border border-slate-200 bg-white px-2 py-1.5 text-xs tabular-nums focus:border-indigo-500 outline-none">
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <input type="text" name="entries[{{ $idx }}][deskripsi]" placeholder="Opsional..."
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs focus:border-indigo-500 outline-none">
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada siswa di rayon ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($siswas->isNotEmpty())
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-xs text-slate-500">Total {{ $siswas->count() }} siswa akan dicatat pada sesi ini</span>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-sm shadow-indigo-600/20 transition">
                                Simpan Presensi Massal Seni Budaya
                            </button>
                        </div>
                    @endif
                </form>
            @endif
        </div>

        <!-- Master Seni Budaya -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 h-fit space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Daftar Seni Budaya</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelola daftar kegiatan seni budaya</p>
            </div>
            <form method="POST" action="{{ route('kegiatan.seni.master') }}" class="space-y-2.5">
                @csrf
                <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
                <input name="nama_seni" type="text" required placeholder="Nama seni budaya" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                <input name="pembimbing_guru" type="text" required placeholder="Guru pembina" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                <button type="submit" class="w-full rounded-xl border border-slate-200 hover:bg-slate-50 py-2 text-xs font-semibold text-slate-700 transition">+ Tambah Seni Budaya</button>
            </form>

            <div class="divide-y divide-slate-100 text-sm pt-2">
                @forelse($senis as $sn)
                    <div class="py-2.5">
                        <div class="font-semibold text-slate-800">{{ $sn->nama_seni }}</div>
                        <div class="text-xs text-slate-500">Pembina: {{ $sn->pembimbing_guru }}</div>
                    </div>
                @empty
                    <div class="py-4 text-center text-xs text-slate-400">Belum ada data seni budaya.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Riwayat Seni Budaya -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200/90 bg-slate-50/50 font-bold text-slate-900">Riwayat Presensi Seni Budaya</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Seni Budaya</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Skor</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($riwayatSeni as $row)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 text-xs text-slate-500 tabular-nums">{{ $row->sesi_tanggal->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-800">{{ $row->siswa->nama }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $row->seni->nama_seni }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $row->status === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : ($row->status === 'Alpa' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ $row->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-center font-semibold tabular-nums">{{ $row->skor_aktivitas }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('kegiatan.seni.destroy', ['presensi' => $row, 'rayon_id' => $selectedRayonId]) }}" data-confirm="Hapus presensi seni budaya {{ $row->siswa->nama }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada presensi seni budaya.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($riwayatSeni->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/40">{{ $riwayatSeni->links() }}</div>
        @endif
    </div>
@endif

<script>
function syncRowScore(selectEl, inputId, defaultVal) {
    const scoreInput = document.getElementById(inputId);
    if (!scoreInput) return;
    if (selectEl.value === 'Hadir') {
        if (Number(scoreInput.value) === 0) {
            scoreInput.value = defaultVal;
        }
    } else {
        scoreInput.value = 0;
    }
}

function markAllStatus(cls, value, defaultScore) {
    const scoreCls = cls === 'eskul-status' ? '.eskul-score' : '.seni-score';
    document.querySelectorAll('.' + cls).forEach((el, idx) => {
        el.value = value;
        const scores = document.querySelectorAll(scoreCls);
        if (scores[idx]) {
            scores[idx].value = value === 'Hadir' ? defaultScore : 0;
        }
    });
}
</script>
@endsection
