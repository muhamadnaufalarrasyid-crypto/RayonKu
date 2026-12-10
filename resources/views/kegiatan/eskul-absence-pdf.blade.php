<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Konfirmasi Tidak Hadir Ekstrakurikuler</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            line-height: 1.5;
            margin: 28px;
        }
        .header {
            border-bottom: 2px solid #334155;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #475569;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-alpa {
            background-color: #fee2e2;
            color: #991b1b;
        }
        table.info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.info td {
            padding: 7px 10px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        table.info td.label {
            width: 32%;
            background-color: #f8fafc;
            font-weight: bold;
            color: #334155;
        }
        .reason-box {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 28px;
        }
        .reason-box .title {
            font-weight: bold;
            margin-bottom: 6px;
            color: #334155;
        }
        .footer {
            width: 100%;
            margin-top: 32px;
        }
        .signature {
            width: 45%;
            float: right;
            text-align: center;
        }
        .signature .space {
            height: 55px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Bukti Konfirmasi Tidak Hadir Ekstrakurikuler</h1>
        <p>Dokumen resmi konfirmasi ketidakhadiran siswa untuk diserahkan kepada Instruktur Ekstrakurikuler</p>
    </div>

    <table class="info">
        <tr>
            <td class="label">Nama Siswa</td>
            <td>{{ $presensi->siswa->nama }}</td>
        </tr>
        <tr>
            <td class="label">NIS / Kelas</td>
            <td>{{ $presensi->siswa->nis }} / {{ $presensi->siswa->kelas }}</td>
        </tr>
        <tr>
            <td class="label">Rayon</td>
            <td>{{ $presensi->siswa->rayon->nama_rayon ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Ekstrakurikuler</td>
            <td>{{ $presensi->eskul->nama_eskul }}</td>
        </tr>
        <tr>
            <td class="label">Instruktur / Pembimbing</td>
            <td>{{ $presensi->eskul->pembimbing_guru ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Sesi</td>
            <td>{{ $presensi->sesi_tanggal->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Status Ketidakhadiran</td>
            <td>
                <span class="badge {{ $presensi->status === 'Alpa' ? 'badge-alpa' : '' }}">
                    {{ $presensi->status }}
                </span>
            </td>
        </tr>
    </table>

    <div class="reason-box">
        <div class="title">Alasan Ketidakhadiran:</div>
        <div>{{ $presensi->alasan ?: 'Tidak ada keterangan alasan yang dicantumkan.' }}</div>
    </div>

    <div class="footer">
        <div class="signature">
            <div>Dicetak pada {{ now()->format('d/m/Y H:i') }}</div>
            <div>Pembimbing Rayon,</div>
            <div class="space"></div>
            <div><strong>( _______________________ )</strong></div>
        </div>
    </div>
</body>
</html>
