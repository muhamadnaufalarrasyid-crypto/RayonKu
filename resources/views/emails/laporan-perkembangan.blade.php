<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perkembangan Siswa</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6;">
    <h2>Laporan Perkembangan Siswa Rayon</h2>
    <p>Yth. Bapak/Ibu <strong>{{ $laporan->siswa->ortu_nama }}</strong>,</p>
    <p>Berikut adalah ringkasan perkembangan putra/putri Anda untuk periode <strong>{{ $laporan->bulan_tahun->translatedFormat('F Y') }}</strong>:</p>
    <ul>
        <li><strong>Nama Siswa:</strong> {{ $laporan->siswa->nama }} ({{ $laporan->siswa->kelas }})</li>
        <li><strong>Rayon:</strong> {{ $laporan->siswa->rayon->nama_rayon ?? '-' }}</li>
        @if(!empty($summaryData['rekap']))
            <li><strong>Total Poin Pelanggaran:</strong> {{ $summaryData['rekap']->total_poin_pelanggaran }}</li>
            <li><strong>Kehadiran Ekstrakurikuler:</strong> {{ number_format($summaryData['rekap']->persentase_kehadiran_eskul, 1) }}%</li>
            <li><strong>Kehadiran Seni Budaya:</strong> {{ number_format($summaryData['rekap']->persentase_kehadiran_seni, 1) }}%</li>
            <li><strong>Indeks Perkembangan:</strong> {{ number_format($summaryData['rekap']->total_index, 1) }} (Tren: {{ $summaryData['rekap']->tren }})</li>
        @endif
    </ul>

    @if($laporan->catatan_pembimbing)
        <p><strong>Catatan Pembimbing:</strong><br>{{ $laporan->catatan_pembimbing }}</p>
    @endif

    <p>
        Lihat ringkasan online melalui tautan berikut:<br>
        <a href="{{ route('laporan.publik', $laporan->public_token) }}">{{ route('laporan.publik', $laporan->public_token) }}</a>
    </p>
    <p>Berkas PDF rapor juga telah kami lampirkan pada email ini.</p>
    <p>Hormat kami,<br>Pembimbing Rayon</p>
</body>
</html>
