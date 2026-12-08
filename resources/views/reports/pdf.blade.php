<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Perkembangan Siswa - {{ $summary['siswa']->nama }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.48; }
        .header { border-bottom: 3px solid #3F3A96; padding-bottom: 12px; margin-bottom: 16px; }
        .school { font-size: 13px; font-weight: bold; color: #4F46E5; text-transform: uppercase; letter-spacing: 0.6px; }
        .title { font-size: 17px; font-weight: bold; color: #1e1b4b; margin-top: 3px; }
        .subtitle { font-size: 11px; color: #475569; margin-top: 2px; }
        .box { background: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #4F46E5; padding: 10px 12px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #eef2ff; color: #1e1b4b; font-size: 10px; text-transform: uppercase; }
        .no-border td { border: none; padding: 2px 4px; }
        .text-center { text-align: center; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-weight: bold; font-size: 10px; }
        .pos { background: #d1fae5; color: #065f46; }
        .neg { background: #ffe4e6; color: #9f1239; }
        .neu { background: #e2e8f0; color: #334155; }
        .section-title { font-size: 12px; font-weight: bold; color: #1e1b4b; margin: 12px 0 6px; border-bottom: 1px solid #e2e8f0; padding-bottom: 3px; }
        .footer { margin-top: 26px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="school">{{ $summary['nama_sekolah'] }}</div>
        <div class="title">Laporan Perkembangan Siswa Rayon</div>
        <div class="subtitle">Periode Penilaian: {{ $summary['periode']->translatedFormat('F Y') }}</div>
    </div>

    <div class="box">
        <table class="no-border" style="margin-bottom:0;">
            <tr>
                <td width="18%">Nama Siswa</td>
                <td width="32%">: <strong>{{ $summary['siswa']->nama }}</strong></td>
                <td width="18%">Rayon</td>
                <td width="32%">: {{ $summary['siswa']->rayon->nama_rayon ?? '-' }}</td>
            </tr>
            <tr>
                <td>NIS / Kelas</td>
                <td>: {{ $summary['siswa']->nis }} / {{ $summary['siswa']->kelas }}</td>
                <td>Pembimbing</td>
                <td>: {{ $summary['siswa']->rayon->pembimbing->nama_lengkap ?? '-' }}</td>
            </tr>
            <tr>
                <td>Orang Tua/Wali</td>
                <td>: {{ $summary['siswa']->ortu_nama }}</td>
                <td>Kontak WA</td>
                <td>: {{ $summary['siswa']->ortu_wa }}</td>
            </tr>
        </table>
    </div>

    <div class="section-title">1. Ringkasan Indeks Perkembangan</div>
    <table>
        <thead>
            <tr>
                <th class="text-center">Poin Pelanggaran (Bobot {{ $summary['weights']['disiplin'] }}%)</th>
                <th class="text-center">Kehadiran Eskul (Bobot {{ $summary['weights']['eskul'] }}%)</th>
                <th class="text-center">Kehadiran Seni (Bobot {{ $summary['weights']['seni'] }}%)</th>
                <th class="text-center">Indeks Gabungan</th>
                <th class="text-center">Kategori Tren</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center"><strong>{{ $summary['rekap']->total_poin_pelanggaran }} Poin</strong></td>
                <td class="text-center"><strong>{{ number_format($summary['rekap']->persentase_kehadiran_eskul, 1) }}%</strong></td>
                <td class="text-center"><strong>{{ number_format($summary['rekap']->persentase_kehadiran_seni, 1) }}%</strong></td>
                <td class="text-center" style="font-size:13px; color:#4F46E5;"><strong>{{ number_format($summary['rekap']->total_index, 1) }}</strong></td>
                <td class="text-center">
                    <span class="badge {{ $summary['rekap']->tren === 'Positif' ? 'pos' : ($summary['rekap']->tren === 'Negatif' ? 'neg' : 'neu') }}">
                        {{ $summary['rekap']->tren }}
                    </span>
                </td>
            </tr>
        </tbody>
    </table>

    @if($laporan->catatan_pembimbing)
        <div class="box">
            <strong>Evaluasi &amp; Catatan Pembimbing Rayon:</strong><br>
            {{ $laporan->catatan_pembimbing }}
        </div>
    @endif

    <div class="section-title">2. Riwayat Pelanggaran Kedisiplinan</div>
    <table>
        <thead>
            <tr>
                <th width="20%">Tanggal</th>
                <th width="35%">Jenis Pelanggaran</th>
                <th>Keterangan</th>
                <th width="12%" class="text-center">Poin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($summary['pelanggarans'] as $p)
                <tr>
                    <td>{{ $p->tanggal_waktu->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->jenis->nama_pelanggaran }}</td>
                    <td>{{ $p->deskripsi ?: '-' }}</td>
                    <td class="text-center">+{{ $p->poin }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Tidak ada pelanggaran tercatat pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">3. Kehadiran Ekstrakurikuler &amp; Seni Budaya</div>
    <table>
        <thead>
            <tr>
                <th width="18%">Tanggal</th>
                <th width="22%">Kategori</th>
                <th>Nama Kegiatan</th>
                <th width="15%" class="text-center">Status</th>
                <th width="15%" class="text-center">Keaktifan/Skor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summary['eskuls'] as $e)
                <tr>
                    <td>{{ $e->sesi_tanggal->format('d/m/Y') }}</td>
                    <td>Ekstrakurikuler</td>
                    <td>{{ $e->eskul->nama_eskul }}</td>
                    <td class="text-center">{{ $e->status }}</td>
                    <td class="text-center">{{ $e->poin_keaktifan }}</td>
                </tr>
            @endforeach
            @foreach($summary['senis'] as $s)
                <tr>
                    <td>{{ $s->sesi_tanggal->format('d/m/Y') }}</td>
                    <td>Seni Budaya</td>
                    <td>{{ $s->seni->nama_seni }}</td>
                    <td class="text-center">{{ $s->status }}</td>
                    <td class="text-center">{{ $s->skor_aktivitas }}</td>
                </tr>
            @endforeach
            @if($summary['eskuls']->isEmpty() && $summary['senis']->isEmpty())
                <tr><td colspan="5" class="text-center">Belum ada catatan kegiatan eskul atau seni budaya pada periode ini.</td></tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <div>Dicetak pada {{ now()->translatedFormat('d F Y') }}</div>
        <div style="margin-top:40px;"><strong>{{ $summary['siswa']->rayon->pembimbing->nama_lengkap ?? 'Pembimbing Rayon' }}</strong></div>
        <div>Pembimbing {{ $summary['siswa']->rayon->nama_rayon ?? '' }}</div>
    </div>
</body>
</html>
