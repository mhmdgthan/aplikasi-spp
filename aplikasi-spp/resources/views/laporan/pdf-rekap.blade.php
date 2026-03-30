<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap SPP {{ $selectedTahun }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: center; }
        th { background: #f8f9fc; }
        h2, h4 { text-align: center; margin: 0; }
    </style>
</head>
<body>
    <h2>Rekap Pembayaran SPP</h2>
     <h4>SMK Bakti Nusantara 666</h4>
    <h4>Tahun {{ $selectedTahun }}</h4>
    <hr>
    @if($selectedKelas)
        <p style="text-align:center;">Kelas: {{ $selectedKelas->nama_kelas }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>SPP/Bulan</th>
                <th>Sudah Bayar</th>
                <th>Belum Bayar</th>
                <th>Total Dibayar</th>
                <th>Total Tanggungan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekap as $index => $r)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $r['siswa']->nisn }}</td>
                <td style="text-align:left;">{{ $r['siswa']->nama }}</td>
                <td>{{ $r['siswa']->kelas->nama_kelas }}</td>
                <td>Rp {{ number_format($r['siswa']->spp->nominal, 0, ',', '.') }}</td>
                <td>{{ $r['sudah_bayar'] }} bulan</td>
                <td>{{ $r['belum_bayar'] }} bulan</td>
                <td>Rp {{ number_format($r['total_dibayar'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($r['total_tanggungan'], 0, ',', '.') }}</td>
                <td>{{ $r['status'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top:30px;text-align:right;">
        <i>Dicetak pada {{ now()->format('d M Y H:i') }}</i>
    </p>
</body>
</html>
