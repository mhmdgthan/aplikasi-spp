@extends('layouts.main')

@section('title', 'Dashboard Siswa - SPP Laravel')
@section('page-title', 'Dashboard Siswa')

@section('content')
<div class="card border-0 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card-body text-white py-4">
        <h3 class="mb-1">Selamat Datang, {{ $siswa->nama }}! 👋</h3>
        <p class="mb-0 opacity-75">NISN: {{ $siswa->nisn }} | Kelas: {{ $siswa->kelas->nama_kelas }}</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-credit-card text-primary" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Bayar SPP</h5>
                <p class="text-muted">Lakukan pembayaran SPP bulanan</p>
                <a href="{{ route('siswa.bayar') }}" class="btn btn-primary">
                    <i class="bi bi-credit-card"></i> Bayar Sekarang
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-clock-history text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Riwayat Pembayaran</h5>
                <p class="text-muted">Lihat riwayat pembayaran SPP Anda</p>
                <a href="{{ route('siswa.riwayat') }}" class="btn btn-success">
                    <i class="bi bi-list-ul"></i> Lihat Riwayat
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-list-check"></i> Status Pembayaran SPP
                    </h6>
                    <select class="form-select form-select-sm" id="filterTahun" style="width: auto;">
                        <option value="">-- Pilih Tahun --</option>
                        @foreach($tahunList as $tahun)
                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div id="statusPembayaran">
                    <p class="text-center text-muted py-4">Pilih tahun untuk melihat status pembayaran</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-info-circle"></i> Ringkasan
                </h6>
            </div>
            <div class="card-body" id="ringkasan">
                <p class="text-center text-muted">Pilih tahun untuk melihat ringkasan</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-clock-history"></i> Pembayaran Terakhir
                </h6>
            </div>
            <div class="card-body">
                @forelse($pembayaran->take(5) as $p)
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <div>
                        <small class="text-muted">{{ date('d/m/Y', strtotime($p->tgl_bayar)) }}</small>
                        <p class="mb-0"><strong>{{ $p->bulan_dibayar }}</strong></p>
                    </div>
                    <span class="text-success"><strong>Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</strong></span>
                </div>
                @empty
                <p class="text-center text-muted">Belum ada pembayaran</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('filterTahun').addEventListener('change', function() {
    const tahun = this.value;
    if (!tahun) {
        document.getElementById('statusPembayaran').innerHTML = '<p class="text-center text-muted py-4">Pilih tahun untuk melihat status pembayaran</p>';
        document.getElementById('ringkasan').innerHTML = '<p class="text-center text-muted">Pilih tahun untuk melihat ringkasan</p>';
        return;
    }
    
    fetch(`/siswa/dashboard-tanggungan/${tahun}`)
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                document.getElementById('statusPembayaran').innerHTML = '<p class="text-center text-muted py-4">Tidak ada data untuk tahun ini</p>';
                return;
            }
            
            let tableHtml = `
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Bulan</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>`;
            
            let totalBelumBayar = 0;
            let totalLunas = 0;
            let nominalBelumBayar = 0;
            
            data.forEach(t => {
                const statusBadge = t.status === 'lunas' 
                    ? '<span class="badge bg-success">Lunas</span>' 
                    : '<span class="badge bg-danger">Belum Bayar</span>';
                
                tableHtml += `
                    <tr>
                        <td>${t.bulan}</td>
                        <td>Rp ${parseInt(t.spp.nominal).toLocaleString('id-ID')}</td>
                        <td>${statusBadge}</td>
                    </tr>`;
                
                if (t.status === 'lunas') {
                    totalLunas++;
                } else {
                    totalBelumBayar++;
                    nominalBelumBayar += parseInt(t.spp.nominal);
                }
            });
            
            tableHtml += `</tbody></table></div>`;
            document.getElementById('statusPembayaran').innerHTML = tableHtml;
            
            let ringkasanHtml = `
                <div class="d-flex justify-content-between mb-3">
                    <span>Total Tanggungan:</span>
                    <strong class="text-danger">${totalBelumBayar} bulan</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Sudah Dibayar:</span>
                    <strong class="text-success">${totalLunas} bulan</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>Total Belum Bayar:</span>
                    <strong class="text-danger">Rp ${nominalBelumBayar.toLocaleString('id-ID')}</strong>
                </div>`;
            
            document.getElementById('ringkasan').innerHTML = ringkasanHtml;
        });
});
</script>
@endsection
