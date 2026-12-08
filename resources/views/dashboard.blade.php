@extends('layouts.app')

@section('title', 'Dashboard Utama - Sistem Siswa Rayon')
@section('header', 'Dashboard Utama')
@section('subheader', 'Ringkasan statistik, grafik tren perkembangan, dan pemantauan siswa rayon')

@section('content')
<!-- Filter & Weight Strip -->
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:px-5 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <label for="filter-bulan" class="text-xs font-semibold text-slate-500">Periode</label>
            <input id="filter-bulan" type="month" name="bulan" value="{{ $selectedMonthStr }}"
                class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-sm text-slate-800 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
        </div>
        <div class="flex items-center gap-2">
            <label for="filter-rayon" class="text-xs font-semibold text-slate-500">Rayon</label>
            <select id="filter-rayon" name="rayon_id"
                class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-sm text-slate-800 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                <option value="">Semua Rayon yang Dikelola</option>
                @foreach($rayons as $r)
                    <option value="{{ $r->id }}" @selected($selectedRayonId === $r->id)>{{ $r->nama_rayon }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm shadow-indigo-600/20 transition">
            Terapkan
        </button>
        @if($selectedRayonId || $selectedMonthStr !== now()->format('Y-m'))
            <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                Reset
            </a>
        @endif
    </form>

    <div class="flex flex-wrap items-center gap-1.5 text-xs">
        <span class="text-slate-400 font-medium mr-1">Bobot Indeks:</span>
        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 font-semibold">Disiplin {{ $weights['disiplin'] }}%</span>
        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 font-semibold">Eskul {{ $weights['eskul'] }}%</span>
        <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-100 font-semibold">Seni {{ $weights['seni'] }}%</span>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 relative overflow-hidden">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Siswa Rayon</div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $totalSiswa }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-slate-500">Siswa aktif binaan</span>
            <span class="font-semibold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-full">{{ $rayons->count() }} Rayon</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 relative overflow-hidden">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Indeks</div>
                <div class="mt-2 text-3xl font-extrabold text-indigo-600 tabular-nums">{{ number_format($avgIndex, 1) }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-600/20 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-slate-500">{{ $selectedMonth->translatedFormat('F Y') }}</span>
            <div class="flex items-center gap-1">
                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">+{{ $countPositif }}</span>
                <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-semibold">-{{ $countNegatif }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 relative overflow-hidden">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Poin Pelanggaran</div>
                <div class="mt-2 text-3xl font-extrabold text-rose-600 tabular-nums">{{ $totalPelanggaranPoin }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-slate-500">Akumulasi penalti</span>
            <span class="font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full">{{ $selectedMonth->translatedFormat('M Y') }}</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 relative overflow-hidden">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kehadiran Kegiatan</div>
                <div class="mt-2 flex items-baseline gap-3 tabular-nums">
                    <div>
                        <span class="text-2xl font-extrabold text-emerald-600">{{ number_format($avgEskul, 0) }}%</span>
                        <span class="text-xs font-medium text-slate-500">Eskul</span>
                    </div>
                    <span class="text-slate-200">|</span>
                    <div>
                        <span class="text-2xl font-extrabold text-amber-600">{{ number_format($avgSeni, 0) }}%</span>
                        <span class="text-xs font-medium text-slate-500">Seni</span>
                    </div>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-slate-500">Rata-rata partisipasi</span>
            <a href="{{ route('kegiatan.index') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Input Presensi &rarr;</a>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Grafik Tren Perkembangan (6 Bulan Terakhir)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pergerakan rata-rata indeks gabungan, kehadiran ekstrakurikuler, dan seni budaya</p>
            </div>
            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600">Skala 0 – 100</span>
        </div>
        <div class="h-72">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 flex flex-col justify-between">
        <div>
            <h2 class="text-base font-bold text-slate-900">Distribusi Tren Siswa</h2>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Klasifikasi perkembangan periode {{ $selectedMonth->translatedFormat('F Y') }}</p>
        </div>
        <div class="relative h-52 flex items-center justify-center">
            <canvas id="trenDoughnut"></canvas>
            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                <div class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $countPositif + $countStabil + $countNegatif }}</div>
                <div class="text-[11px] font-medium text-slate-400">Siswa Terdata</div>
            </div>
        </div>
        <div class="mt-5 grid grid-cols-3 gap-2.5 text-center text-xs">
            <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800">
                <div class="font-extrabold text-lg tabular-nums">{{ $countPositif }}</div>
                <div class="font-medium text-emerald-700">Positif</div>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-800">
                <div class="font-extrabold text-lg tabular-nums">{{ $countStabil }}</div>
                <div class="font-medium text-slate-600">Stabil</div>
            </div>
            <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-100 text-rose-800">
                <div class="font-extrabold text-lg tabular-nums">{{ $countNegatif }}</div>
                <div class="font-medium text-rose-700">Negatif</div>
            </div>
        </div>
    </div>
</div>

<!-- 3-Column Monitoring Panels -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Perlu Perhatian -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 flex flex-col">
        <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Siswa Perlu Perhatian</h2>
                <p class="text-[11px] text-slate-500">Indeks terendah {{ $selectedMonth->translatedFormat('M Y') }}</p>
            </div>
            <a href="{{ route('siswa.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Semua &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100 flex-1">
            @forelse($perluPerhatian as $row)
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <a href="{{ route('siswa.show', $row->siswa_id) }}" class="font-semibold text-sm text-slate-900 hover:text-indigo-600 truncate block transition">
                            {{ $row->siswa->nama }}
                        </a>
                        <div class="text-xs text-slate-500 truncate">{{ $row->siswa->kelas }} &middot; {{ $row->siswa->rayon->nama_rayon ?? '-' }}</div>
                    </div>
                    <div class="flex items-center gap-2.5 shrink-0">
                        <div class="text-right">
                            <div class="text-sm font-bold text-slate-900 tabular-nums">{{ number_format($row->total_index, 1) }}</div>
                            <div class="text-[11px] text-rose-600 font-medium tabular-nums">{{ $row->total_poin_pelanggaran }} poin</div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $row->tren === 'Positif' ? 'bg-emerald-50 text-emerald-700' : ($row->tren === 'Negatif' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700') }}">
                            {{ $row->tren }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-xs text-slate-400">Belum ada data siswa pada periode ini.</div>
            @endforelse
        </div>
    </div>

    <!-- Siswa Berprestasi / Indeks Tertinggi -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 flex flex-col">
        <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Indeks Perkembangan Terbaik</h2>
                <p class="text-[11px] text-slate-500">Peringkat tertinggi {{ $selectedMonth->translatedFormat('M Y') }}</p>
            </div>
            <a href="{{ route('laporan.index', ['bulan' => $selectedMonthStr, 'rayon_id' => $selectedRayonId]) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Rapor &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100 flex-1">
            @forelse($siswaBerprestasi as $idx => $row)
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-6 h-6 rounded-lg text-[11px] font-bold flex items-center justify-center shrink-0 {{ $idx === 0 ? 'bg-indigo-600 text-white' : 'bg-indigo-50 text-indigo-700' }}">
                            {{ $idx + 1 }}
                        </span>
                        <div class="min-w-0">
                            <a href="{{ route('siswa.show', $row->siswa_id) }}" class="font-semibold text-sm text-slate-900 hover:text-indigo-600 truncate block transition">
                                {{ $row->siswa->nama }}
                            </a>
                            <div class="text-xs text-slate-500 truncate">{{ $row->siswa->kelas }} &middot; Eskul {{ number_format($row->persentase_kehadiran_eskul, 0) }}%</div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-extrabold text-indigo-600 tabular-nums">{{ number_format($row->total_index, 1) }}</div>
                        <div class="text-[11px] text-emerald-600 font-medium">Seni {{ number_format($row->persentase_kehadiran_seni, 0) }}%</div>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-xs text-slate-400">Belum ada peringkat siswa pada periode ini.</div>
            @endforelse
        </div>
    </div>

    <!-- Pelanggaran Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 flex flex-col">
        <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Pelanggaran Terbaru</h2>
                <p class="text-[11px] text-slate-500">Catatan kedisiplinan terkini</p>
            </div>
            <a href="{{ route('pelanggaran.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Catat &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100 flex-1">
            @forelse($pelanggaranTerbaru as $log)
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <a href="{{ route('siswa.show', $log->student_id) }}" class="font-semibold text-sm text-slate-900 hover:text-indigo-600 truncate block transition">{{ $log->siswa->nama }}</a>
                        <div class="text-xs text-slate-500 truncate">{{ $log->jenis->nama_pelanggaran }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5 tabular-nums">{{ $log->tanggal_waktu->format('d/m/Y H:i') }}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 border border-rose-100 text-rose-700 shrink-0 tabular-nums">
                        +{{ $log->poin }} Poin
                    </span>
                </div>
            @empty
                <div class="py-10 text-center text-xs text-slate-400">Tidak ada catatan pelanggaran terbaru.</div>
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

    const trendCtx = document.getElementById('trendChart');
    if (trendCtx) {
        const ctx2d = trendCtx.getContext('2d');
        const gradient = ctx2d.createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.18)');
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($trendLabels),
                datasets: [
                    {
                        label: 'Indeks Gabungan',
                        data: @json($trendIndexes),
                        borderColor: '#4F46E5',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#4F46E5',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'Kehadiran Eskul (%)',
                        data: @json($trendEskul),
                        borderColor: '#10b981',
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        tension: 0.35
                    },
                    {
                        label: 'Kehadiran Seni (%)',
                        data: @json($trendSeni),
                        borderColor: '#f59e0b',
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        tension: 0.35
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
                        labels: { usePointStyle: true, boxWidth: 8, padding: 16, font: { size: 12, weight: '600' } }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' }, ticks: { stepSize: 20 } }
                }
            }
        });
    }

    const doughnutCtx = document.getElementById('trenDoughnut');
    if (doughnutCtx) {
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Positif', 'Stabil', 'Negatif'],
                datasets: [{
                    data: [{{ $countPositif }}, {{ $countStabil }}, {{ $countNegatif }}],
                    backgroundColor: ['#10b981', '#94a3b8', '#f43f5e'],
                    hoverOffset: 4,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>
@endpush
