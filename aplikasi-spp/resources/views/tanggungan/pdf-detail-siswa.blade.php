<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Tanggungan Siswa</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-end { text-align: right; }
        h2, h4, h5 { text-align: center; margin: 0; }
        .info-table td { border: none; padding: 4px 8px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; color: #fff; font-size: 11px; }
        .bg-success { background-color: #28a745; }
        .bg-danger { background-color: #dc3545; }
    </style>
</head>
<body>
    <h2>Detail Tanggungan Siswa</h2>
    <h4>SMK Bakti Nusantara 666</h4>
    <hr>

    @if($siswa)
    <table class="info-table">
        <tr>
            <td><strong>NISN</strong></td>
            <td>: {{ $siswa->nisn }}</td>
            <td><strong>Nama Siswa</strong></td>
            <td>: {{ $siswa->nama }}</td>
        </tr>
        <tr>
            <td><strong>Kelas</strong></td>
            <td>: {{ $siswa->kelas->nama_kelas }}</td>
            <td><strong>Tahun</strong></td>
            <td>: {{ $tahun }}</td>
        </tr>
        <tr>
            <td><strong>Nominal SPP</strong></td>
            <td>: Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }}</td>
            <td><strong>Status</strong></td>
            <td>: 
                @if($belumBayar == 0)
                    <span class="badge bg-success">LUNAS</span>
                @else
                    <span class="badge bg-danger">BELUM LUNAS</span>
                @endif
            </td>
        </tr>
    </table>

    <h4 style="margin-top: 20px;">Rincian Pembayaran SPP Tahun {{ $tahun }}</h4>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Bulan</th>
                <th>Tanggal Bayar</th>
                <th>Petugas</th>
                <th>Status</th>
                <th class="text-end">Jumlah Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tanggunganDetail as $index => $t)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $t['bulan'] }}</td>
                <td>
                    @if($t['tgl_bayar'])
                        {{ date('d/m/Y', strtotime($t['tgl_bayar'])) }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $t['petugas'] ?? '-' }}</td>
                <td>
                    @if($t['status'] === 'lunas')
                        <span class="badge bg-success">Lunas</span>
                    @else
                        <span class="badge bg-danger">Belum Bayar</span>
                    @endif
                </td>
                <td class="text-end">
                    Rp {{ number_format($t['jumlah_bayar'] ?: 0, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="5" class="text-end"><strong>Total Dibayar</strong></td>
                <td class="text-end"><strong>Rp {{ number_format($totalDibayar, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td colspan="5" class="text-end"><strong>Total Tanggungan</strong></td>
                <td class="text-end"><strong>Rp {{ number_format($totalTanggungan, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p style="text-align:right; margin-top: 10px;">Dicetak pada: {{ now()->format('d M Y') }}</p>
    @else
        <p style="text-align:center; color:red;">Data siswa tidak ditemukan.</p>
    @endif
</body>
</html>
