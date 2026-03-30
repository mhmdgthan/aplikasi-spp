@extends('layouts.main')

@section('title', 'Dashboard - SPP Laravel')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="card border-0 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card-body text-white py-4">
        <h3 class="mb-1">Selamat Datang di Sistem Pembayaran SPP! 👋</h3>
        <p class="mb-0 opacity-75">Kelola pembayaran SPP siswa dengan mudah dan efisien</p>
    </div>
</div>

<div class="row">
     <!-- Card Total Petugas -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase mb-1" style="font-size: 0.75rem; font-weight: 600;">
                            Total Petugas
                        </div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800">{{ $totalPetugas }}</div>
                        <small class="text-success"><i class="bi bi-arrow-up"></i> Petugas aktif</small>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem; opacity: 0.3;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('petugas.index') }}" class="text-success text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Total Siswa -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase mb-1" style="font-size: 0.75rem; font-weight: 600;">
                            Total Siswa
                        </div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800">{{ $totalSiswa }}</div>
                        <small class="text-success"><i class="bi bi-arrow-up"></i> Siswa aktif</small>
                    </div>
                    <div class="text-primary" style="font-size: 2.5rem; opacity: 0.3;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('siswa.index') }}" class="text-primary text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Total Kelas -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase mb-1" style="font-size: 0.75rem; font-weight: 600;">
                            Total Kelas
                        </div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800">{{ $totalKelas }}</div>
                        <small class="text-success"><i class="bi bi-check-circle"></i> Kelas aktif</small>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem; opacity: 0.3;">
                        <i class="bi bi-door-open-fill"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('kelas.index') }}" class="text-success text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Pembayaran Hari Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase mb-1" style="font-size: 0.75rem; font-weight: 600;">
                            Pembayaran Hari Ini
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($pembayaranHariIni, 0, ',', '.') }}</div>
                        <small class="text-info"><i class="bi bi-calendar-check"></i> {{ date('d M Y') }}</small>
                    </div>
                    <div class="text-info" style="font-size: 2.5rem; opacity: 0.3;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('pembayaran.index') }}" class="text-info text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

<!-- Charts & Tables Row -->
<div class="row">
    <!-- Pembayaran Terbaru -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-clock-history"></i> Pembayaran Terbaru
                </h6>
                <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Bulan</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pembayaranTerbaru as $p)
                            <tr>
                                <td><small>{{ date('d/m/Y', strtotime($p->tgl_bayar)) }}</small></td>
                                <td><strong>{{ $p->siswa->nama }}</strong></td>
                                <td><span class="badge bg-info">{{ $p->siswa->kelas->nama_kelas }}</span></td>
                                <td>{{ $p->bulan_dibayar }}</td>
                                <td class="text-end"><strong class="text-success">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</strong></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mb-0">Belum ada pembayaran hari ini</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-graph-up"></i> Statistik Bulan Ini
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <div>
                        <small class="text-muted">Total Transaksi</small>
                        <h5 class="mb-0">{{ $totalTransaksiBulanIni }}</h5>
                    </div>
                    <i class="bi bi-receipt text-primary" style="font-size: 1.5rem;"></i>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <div>
                        <small class="text-muted">Total Pemasukan</small>
                        <h5 class="mb-0 text-success">Rp {{ number_format($totalPemasukanBulanIni / 1000000, 1) }}jt</h5>
                    </div>
                    <i class="bi bi-wallet2 text-success" style="font-size: 1.5rem;"></i>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Rata-rata/Hari</small>
                        <h5 class="mb-0 text-info">Rp {{ number_format($rataRataPerHari / 1000, 0) }}rb</h5>
                    </div>
                    <i class="bi bi-graph-up-arrow text-info" style="font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-lightning-fill"></i> Aksi Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Input Pembayaran
                    </a>
                    <a href="{{ route('siswa.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-person-plus"></i> Tambah Siswa
                    </a>
                    <a href="{{ route('laporan.pembayaran') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-file-earmark-text"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tanggungan Alert -->
@if($siswaBelumLunas > 0)
<div class="row">
    <div class="col-12">
        <div class="alert alert-warning border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 2rem;"></i>
                <div>
                    <h6 class="alert-heading mb-1">Perhatian!</h6>
                    <p class="mb-0">Ada <strong>{{ $siswaBelumLunas }} siswa</strong> yang masih memiliki tanggungan SPP. 
                    <a href="{{ route('tanggungan.index') }}" class="alert-link">Lihat detail tanggungan →</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection