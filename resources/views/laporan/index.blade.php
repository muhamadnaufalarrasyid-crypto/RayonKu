@extends('layouts.app')

@section('title', 'Rekap Laporan Orang Tua - Sistem Siswa Rayon')
@section('header', 'Rekap Laporan Orang Tua')
@section('subheader', 'Kompilasi perkembangan bulanan, produksi rapor PDF, dan pengiriman via WhatsApp / Email')

@php
    $totalSiswa = $siswas->count();
    $generatedCount = $siswas->filter(fn ($s) => $s->laporanOrangTuas->isNotEmpty())->count();
    $sentCount = $siswas->filter(fn ($s) => ($s->laporanOrangTuas->first()?->status_dikirim ?? '') === 'Terkirim')->count();
    $pendingCount = max(0, $totalSiswa - $sentCount);
@endphp

@section('content')
<!-- Summary Strip -->
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Siswa Periode Ini</div>
        <div class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ $totalSiswa }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rapor PDF Tersedia</div>
        <div class="text-2xl font-extrabold text-indigo-600 mt-1 tabular-nums">{{ $generatedCount }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sudah Terkirim</div>
        <div class="text-2xl font-extrabold text-emerald-600 mt-1 tabular-nums">{{ $sentCount }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menunggu Pengiriman</div>
        <div class="text-2xl font-extrabold text-amber-600 mt-1 tabular-nums">{{ $pendingCount }}</div>
    </div>
</div>

<!-- Filter & Batch Generate Bar -->
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:px-5 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <label class="text-xs font-semibold text-slate-500">Periode</label>
            <input type="month" name="bulan" value="{{ $selectedMonthStr }}" class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-sm focus:bg-white focus:border-indigo-500 outline-none">
        </div>
        <div class="flex items-center gap-2">
            <label class="text-xs font-semibold text-slate-500">Rayon</label>
            <select name="rayon_id" class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-sm focus:bg-white focus:border-indigo-500 outline-none">
                <option value="">Semua Rayon</option>
                @foreach($rayons as $r)
                    <option value="{{ $r->id }}" @selected($selectedRayonId === $r->id)>{{ $r->nama_rayon }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">Tampilkan</button>
    </form>

    @if($totalSiswa > 0)
        <form method="POST" action="{{ route('laporan.generate.batch') }}" data-confirm="Generate ulang rapor PDF untuk seluruh {{ $totalSiswa }} siswa pada periode {{ $selectedMonth->translatedFormat('F Y') }}?">
            @csrf
            <input type="hidden" name="bulan" value="{{ $selectedMonthStr }}">
            <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
            <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm shadow-indigo-600/20 transition">
                Generate Semua Rapor PDF ({{ $totalSiswa }} Siswa)
            </button>
        </form>
    @endif
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Siswa &amp; Wali</th>
                    <th class="px-4 py-3 text-center">Pelanggaran</th>
                    <th class="px-4 py-3 text-center">Eskul / Seni</th>
                    <th class="px-4 py-3 text-center">Indeks &amp; Tren</th>
                    <th class="px-4 py-3">Status &amp; Catatan Pembimbing</th>
                    <th class="px-5 py-3 text-right">Aksi Rapor &amp; Kirim</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($siswas as $siswa)
                    @php
                        $rekap = $siswa->presentases->first();
                        $laporan = $siswa->laporanOrangTuas->first();
                    @endphp
                    <tr class="hover:bg-slate-50/70 align-top transition">
                        <td class="px-5 py-4">
                            <a href="{{ route('siswa.show', $siswa) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition">{{ $siswa->nama }}</a>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $siswa->kelas }} &middot; {{ $siswa->rayon->nama_rayon ?? '-' }}</div>
                            <div class="text-xs text-slate-600 mt-1.5">Wali: <span class="font-semibold">{{ $siswa->ortu_nama }}</span> <span class="text-slate-400">({{ $siswa->ortu_wa }})</span></div>
                            @if($siswa->ortu_email)
                                <div class="text-[11px] text-slate-400">{{ $siswa->ortu_email }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold tabular-nums {{ ($rekap?->total_poin_pelanggaran ?? 0) > 0 ? 'bg-rose-50 text-rose-700 border border-rose-100' : 'bg-emerald-50 text-emerald-700 border border-emerald-100' }}">
                                {{ $rekap?->total_poin_pelanggaran ?? 0 }} Poin
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center text-xs tabular-nums">
                            <div>Eskul: <span class="font-semibold text-slate-800">{{ number_format($rekap?->persentase_kehadiran_eskul ?? 0, 0) }}%</span></div>
                            <div class="mt-0.5">Seni: <span class="font-semibold text-slate-800">{{ number_format($rekap?->persentase_kehadiran_seni ?? 0, 0) }}%</span></div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="text-base font-extrabold text-indigo-600 tabular-nums">{{ number_format($rekap?->total_index ?? 0, 1) }}</div>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ ($rekap?->tren ?? '') === 'Positif' ? 'bg-emerald-50 text-emerald-700' : (($rekap?->tren ?? '') === 'Negatif' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600') }}">
                                {{ $rekap?->tren ?? 'Stabil' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 min-w-[240px]">
                            @if($laporan)
                                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $laporan->status_dikirim === 'Terkirim' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : ($laporan->status_dikirim === 'Gagal' ? 'bg-rose-50 text-rose-700 border border-rose-100' : 'bg-amber-50 text-amber-700 border border-amber-100') }}">
                                        {{ $laporan->status_dikirim }}
                                    </span>
                                    @if($laporan->dikirim_via)
                                        <span class="text-[11px] text-slate-500">via {{ $laporan->dikirim_via }}</span>
                                    @endif
                                </div>
                                @if($laporan->public_token)
                                    <div class="flex items-center gap-2 mb-2">
                                        <a href="{{ route('laporan.publik', $laporan->public_token) }}" target="_blank" class="text-[11px] font-semibold text-indigo-600 hover:underline">
                                            Tautan Ringkasan Ortu &nearr;
                                        </a>
                                        <button type="button" onclick="copyPublicLink('{{ route('laporan.publik', $laporan->public_token) }}', this)"
                                            class="text-[10px] font-semibold px-2 py-0.5 rounded-md bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-700 transition">
                                            Salin
                                        </button>
                                    </div>
                                @endif
                            @else
                                <span class="text-xs text-slate-400">PDF belum dibuat</span>
                            @endif

                            <form method="POST" action="{{ route('laporan.generate', $siswa) }}" class="mt-1.5 space-y-1.5">
                                @csrf
                                <input type="hidden" name="bulan" value="{{ $selectedMonthStr }}">
                                <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
                                <input type="text" name="catatan_pembimbing" value="{{ $laporan->catatan_pembimbing ?? '' }}"
                                    placeholder="Catatan evaluasi pembimbing..."
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-xs focus:bg-white focus:border-indigo-500 outline-none transition">
                                <button type="submit" class="px-3 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-semibold transition">
                                    {{ $laporan ? 'Perbarui Catatan & PDF' : 'Generate PDF' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-4 text-right space-y-1.5 min-w-[165px]">
                            @if($laporan)
                                <a href="{{ route('laporan.download', $laporan) }}" class="inline-block w-full text-center px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                    Unduh PDF
                                </a>
                                <form method="POST" action="{{ route('laporan.send', $laporan) }}">
                                    @csrf
                                    <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
                                    <input type="hidden" name="channel" value="both">
                                    <button type="submit" class="w-full px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                                        Kirim WA &amp; Email
                                    </button>
                                </form>
                                <div class="grid grid-cols-{{ $siswa->ortu_email ? '2' : '1' }} gap-1">
                                    <form method="POST" action="{{ route('laporan.send', $laporan) }}">
                                        @csrf
                                        <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
                                        <input type="hidden" name="channel" value="whatsapp">
                                        <button type="submit" class="w-full px-2 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-semibold transition">
                                            WA Saja
                                        </button>
                                    </form>
                                    @if($siswa->ortu_email)
                                        <form method="POST" action="{{ route('laporan.send', $laporan) }}">
                                            @csrf
                                            <input type="hidden" name="rayon_id" value="{{ $selectedRayonId }}">
                                            <input type="hidden" name="channel" value="email">
                                            <button type="submit" class="w-full px-2 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-semibold transition">
                                                Email Saja
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <span class="text-xs text-slate-400 block py-2">Generate PDF dulu</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Tidak ada siswa pada rayon/periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyPublicLink(url, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(() => {
            const orig = btn.textContent;
            btn.textContent = 'Tersalin!';
            setTimeout(() => { btn.textContent = orig; }, 1600);
        });
    }
}
</script>
@endpush
