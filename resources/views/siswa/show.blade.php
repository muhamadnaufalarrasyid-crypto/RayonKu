@extends('layouts.app')

@section('title', 'Detail Perkembangan Siswa - '.$siswa->nama)
@section('header', $siswa->nama)
@section('subheader', "NIS {$siswa->nis} · {$siswa->kelas} · ".($siswa->rayon->nama_rayon ?? '-'))

@php
    $latest = $history->last();
    $siswaInitials = collect(explode(' ', trim($siswa->nama)))
        ->filter()->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('') ?: 'S';
    $waDigits = preg_replace('/\D+/', '', (string) $siswa->ortu_wa);
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62'.substr($waDigits, 1);
    }
@endphp

@section('content')
<!-- Top Navigation & Actions -->
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('siswa.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-sm transition">
        <span>&larr;</span>
        <span>Kembali ke Data Siswa</span>
    </a>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('pelanggaran.index') }}" class="px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50/70 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
            Catat Pelanggaran
        </a>
        <a href="{{ route('laporan.index', ['bulan' => now()->format('Y-m'), 'rayon_id' => $siswa->rayon_id]) }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 shadow-sm shadow-indigo-600/20 transition">
            Lihat di Rekap Laporan Ortu
        </a>
    </div>
</div>

<!-- Profile Header + Latest Index Summary -->
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#4F46E5] to-[#3730A3] text-white font-extrabold text-lg flex items-center justify-center shadow-md shadow-indigo-600/20 shrink-0">
                {{ $siswaInitials }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $siswa->nama }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">{{ $siswa->kelas }}</span>
                </div>
                <div class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>NIS: <strong class="text-slate-700 tabular-nums">{{ $siswa->nis }}</strong></span>
                    <span>&middot;</span>
                    <span>Rayon: <strong class="text-slate-700">{{ $siswa->rayon->nama_rayon ?? '-' }}</strong></span>
                    <span>&middot;</span>
                    <span>Pembimbing: <strong class="text-slate-700">{{ $siswa->rayon->pembimbing->nama_lengkap ?? '-' }}</strong></span>
                </div>
            </div>
        </div>

        @if($latest)
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 shrink-0">
                <div class="px-4 py-3 rounded-xl bg-indigo-50/80 border border-indigo-100 text-center">
                    <div class="text-[11px] font-semibold text-indigo-700">Indeks Terkini</div>
                    <div class="text-2xl font-extrabold text-indigo-700 tabular-nums mt-0.5">{{ number_format($latest->total_index, 1) }}</div>
                    <div class="text-[10px] font-semibold text-indigo-600">{{ $latest->tren }}</div>
                </div>
                <div class="px-4 py-3 rounded-xl bg-rose-50/80 border border-rose-100 text-center">
                    <div class="text-[11px] font-semibold text-rose-700">Pelanggaran</div>
                    <div class="text-2xl font-extrabold text-rose-700 tabular-nums mt-0.5">{{ $latest->total_poin_pelanggaran }}</div>
                    <div class="text-[10px] text-rose-600">Poin</div>
                </div>
                <div class="px-4 py-3 rounded-xl bg-emerald-50/80 border border-emerald-100 text-center">
                    <div class="text-[11px] font-semibold text-emerald-700">Eskul</div>
                    <div class="text-2xl font-extrabold text-emerald-700 tabular-nums mt-0.5">{{ number_format($latest->persentase_kehadiran_eskul, 0) }}%</div>
                    <div class="text-[10px] text-emerald-600">Kehadiran</div>
                </div>
                <div class="px-4 py-3 rounded-xl bg-amber-50/80 border border-amber-100 text-center">
                    <div class="text-[11px] font-semibold text-amber-700">Seni Budaya</div>
                    <div class="text-2xl font-extrabold text-amber-700 tabular-nums mt-0.5">{{ number_format($latest->persentase_kehadiran_seni, 0) }}%</div>
                    <div class="text-[10px] text-amber-600">Kehadiran</div>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Biodata & Ortu -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 space-y-4 h-fit">
        <div class="pb-3 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Informasi Siswa &amp; Orang Tua</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kontak resmi wali untuk penyampaian rapor</p>
        </div>
        <dl class="text-sm space-y-3">
            <div class="flex justify-between gap-2"><dt class="text-slate-500">NIS</dt><dd class="font-semibold text-slate-900 tabular-nums">{{ $siswa->nis }}</dd></div>
            <div class="flex justify-between gap-2"><dt class="text-slate-500">Kelas</dt><dd class="font-semibold text-slate-900">{{ $siswa->kelas }}</dd></div>
            <div class="flex justify-between gap-2"><dt class="text-slate-500">Rayon</dt><dd class="font-semibold text-slate-900 text-right">{{ $siswa->rayon->nama_rayon ?? '-' }}</dd></div>
            <div class="flex justify-between gap-2"><dt class="text-slate-500">Pembimbing</dt><dd class="font-semibold text-slate-900 text-right">{{ $siswa->rayon->pembimbing->nama_lengkap ?? '-' }}</dd></div>
            <hr class="border-slate-100">
            <div class="flex justify-between gap-2"><dt class="text-slate-500">Orang Tua / Wali</dt><dd class="font-semibold text-slate-900 text-right">{{ $siswa->ortu_nama }}</dd></div>
            <div class="flex justify-between gap-2 items-center">
                <dt class="text-slate-500">WhatsApp</dt>
                <dd>
                    @if($waDigits)
                        <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="font-semibold text-emerald-700 hover:underline tabular-nums">
                            {{ $siswa->ortu_wa }} &nearr;
                        </a>
                    @else
                        <span class="font-semibold text-slate-500">{{ $siswa->ortu_wa }}</span>
                    @endif
                </dd>
            </div>
            <div class="flex justify-between gap-2"><dt class="text-slate-500">Email</dt><dd class="font-semibold text-slate-700 text-right break-all">{{ $siswa->ortu_email ?: '-' }}</dd></div>
        </dl>
    </div>

    <!-- Grafik Tren Individu -->
    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Grafik Tren Perkembangan Siswa</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perkembangan indeks bulanan beserta kehadiran eskul dan seni budaya</p>
            </div>
            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600">{{ $history->count() }} Periode</span>
        </div>
        <div class="h-64">
            <canvas id="studentTrendChart"></canvas>
        </div>
    </div>
</div>

<!-- Riwayat Rekap Bulanan -->
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200/90 flex items-center justify-between">
        <div>
            <h2 class="text-base font-bold text-slate-900">Rekapitulasi Indeks Bulanan</h2>
            <p class="text-xs text-slate-500">Ringkasan skor komposit perkembangan per bulan</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/90 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Periode</th>
                    <th class="px-4 py-3 text-center">Poin Pelanggaran</th>
                    <th class="px-4 py-3 text-center">Kehadiran Eskul</th>
                    <th class="px-4 py-3 text-center">Kehadiran Seni</th>
                    <th class="px-4 py-3 text-center">Total Indeks</th>
                    <th class="px-5 py-3 text-center">Tren</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($history->sortByDesc('bulan_tahun') as $row)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $row->bulan_tahun->translatedFormat('F Y') }}</td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold tabular-nums {{ $row->total_poin_pelanggaran > 0 ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                                {{ $row->total_poin_pelanggaran }} poin
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-center tabular-nums text-slate-700 font-medium">{{ number_format($row->persentase_kehadiran_eskul, 1) }}%</td>
                        <td class="px-4 py-3.5 text-center tabular-nums text-slate-700 font-medium">{{ number_format($row->persentase_kehadiran_seni, 1) }}%</td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="font-extrabold text-indigo-600 tabular-nums">{{ number_format($row->total_index, 1) }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $row->tren === 'Positif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : ($row->tren === 'Negatif' ? 'bg-rose-50 text-rose-700 border border-rose-200/70' : 'bg-slate-100 text-slate-700 border border-slate-200/70') }}">
                                {{ $row->tren }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada rekap bulanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 3 Riwayat Detail -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5">
        <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-slate-100">
            <h3 class="font-bold text-slate-900 text-sm">Riwayat Pelanggaran</h3>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700">{{ $pelanggarans->count() }}</span>
        </div>
        <div class="space-y-2.5 text-xs">
            @forelse($pelanggarans as $p)
                <div class="p-3 rounded-xl bg-slate-50/80 border border-slate-200/60">
                    <div class="flex justify-between gap-2 font-semibold text-slate-800">
                        <span>{{ $p->jenis->nama_pelanggaran }}</span>
                        <span class="text-rose-600 font-bold shrink-0 tabular-nums">+{{ $p->poin }}</span>
                    </div>
                    <div class="text-slate-500 mt-0.5 flex items-center justify-between">
                        <span class="tabular-nums">{{ $p->tanggal_waktu->format('d/m/Y H:i') }}</span>
                        @if($p->bukti_foto)
                            <a href="{{ route('pelanggaran.bukti', $p) }}" target="_blank" class="text-indigo-600 font-semibold hover:underline">Lihat Bukti</a>
                        @endif
                    </div>
                    @if($p->deskripsi)<div class="text-slate-600 mt-1.5 pt-1.5 border-t border-slate-200/60">{{ $p->deskripsi }}</div>@endif
                </div>
            @empty
                <div class="py-6 text-center text-slate-400">Tidak ada pelanggaran tercatat.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5">
        <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-slate-100">
            <h3 class="font-bold text-slate-900 text-sm">Riwayat Ekstrakurikuler</h3>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">{{ $eskulPresensis->count() }}</span>
        </div>
        <div class="space-y-2.5 text-xs">
            @forelse($eskulPresensis as $e)
                <div class="p-3 rounded-xl bg-slate-50/80 border border-slate-200/60 flex justify-between items-center gap-2">
                    <div>
                        <div class="font-semibold text-slate-800">{{ $e->eskul->nama_eskul }}</div>
                        <div class="text-slate-500 mt-0.5 tabular-nums">{{ $e->sesi_tanggal->format('d/m/Y') }} &middot; Keaktifan: {{ $e->poin_keaktifan }}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full font-semibold shrink-0 {{ $e->status === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : ($e->status === 'Alpa' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ $e->status }}</span>
                </div>
            @empty
                <div class="py-6 text-center text-slate-400">Belum ada catatan eskul.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5">
        <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-slate-100">
            <h3 class="font-bold text-slate-900 text-sm">Riwayat Seni Budaya</h3>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700">{{ $seniPresensis->count() }}</span>
        </div>
        <div class="space-y-2.5 text-xs">
            @forelse($seniPresensis as $s)
                <div class="p-3 rounded-xl bg-slate-50/80 border border-slate-200/60 flex justify-between items-center gap-2">
                    <div>
                        <div class="font-semibold text-slate-800">{{ $s->seni->nama_seni }}</div>
                        <div class="text-slate-500 mt-0.5 tabular-nums">{{ $s->sesi_tanggal->format('d/m/Y') }} &middot; Skor: {{ $s->skor_aktivitas }}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full font-semibold shrink-0 {{ $s->status === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : ($s->status === 'Alpa' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ $s->status }}</span>
                </div>
            @empty
                <div class="py-6 text-center text-slate-400">Belum ada catatan seni budaya.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;
    Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, sans-serif';
    Chart.defaults.color = '#64748b';

    new Chart(document.getElementById('studentTrendChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Indeks Gabungan',
                    data: @json($chartIndexes),
                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#4F46E5',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Eskul (%)',
                    data: @json($chartEskul),
                    borderColor: '#10b981',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3
                },
                {
                    label: 'Seni Budaya (%)',
                    data: @json($chartSeni),
                    borderColor: '#f59e0b',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, boxWidth: 8, padding: 14, font: { size: 11, weight: '600' } }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' } }
            }
        }
    });
});
</script>
@endpush
