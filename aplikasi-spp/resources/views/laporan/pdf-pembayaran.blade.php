<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pembayaran</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-end { text-align: right; }
        h2, h4 { text-align: center; margin: 0; }
    </style>
</head>
<body>
    <h2>Laporan Pembayaran SPP</h2>
    <h4>SMK Bakti Nusantara 666</h4>
    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Bulan/Tahun</th>
                <th>Petugas</th>
                <th>Jumlah Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayaran as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ date('d/m/Y', strtotime($p->tgl_bayar)) }}</td>
                <td>{{ $p->nisn }}</td>
                <td>{{ $p->siswa->nama }}</td>
                <td>{{ $p->siswa->kelas->nama_kelas }}</td>
                <td>{{ $p->bulan_dibayar }} {{ $p->tahun_dibayar }}</td>
                <td>{{ $p->petugas->nama_petugas }}</td>
                <td class="text-end">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="7" class="text-end"><strong>Total</strong></td>
                <td class="text-end"><strong>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p style="text-align:right;">Dicetak pada: {{ now()->format('d M Y') }}</p>
</body>
</html>
