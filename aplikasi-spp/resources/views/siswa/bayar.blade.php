@extends('layouts.main')

@section('title', 'Bayar SPP')
@section('page-title', 'Bayar SPP')

@section('content')
<div class="card border-0 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card-body text-white py-4">
        <h3 class="mb-1">Bayar SPP 💳</h3>
        <p class="mb-0 opacity-75">{{ $siswa->nama }} - {{ $siswa->kelas->nama_kelas }}</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-x-circle"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($tahunList->count() > 0)
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-credit-card"></i> Form Pembayaran SPP
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('siswa.proses-bayar') }}" method="POST" id="formBayar">
                    @csrf
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>Info:</strong> Pembayaran harus dilakukan berurutan mulai dari bulan pertama yang belum dibayar
                    </div>

                    <div class="mb-3">
                        <label for="tahun" class="form-label">Pilih Tahun <span class="text-danger">*</span></label>
                        <select class="form-select" id="tahun" name="tahun" required>
                            <option value="">-- Pilih Tahun --</option>
                            @foreach($tahunList as $tahun)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="formPembayaran" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Bulan Pertama yang Harus Dibayar</label>
                            <input type="text" class="form-control" id="bulanPertama" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nominal per Bulan</label>
                            <input type="text" class="form-control" id="nominalPerBulan" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_bulan" class="form-label">Jumlah Bulan yang Dibayar <span class="text-danger">*</span></label>
                            <select class="form-select" id="jumlah_bulan" name="jumlah_bulan" required>
                                <option value="">Pilih jumlah bulan</option>
                            </select>
                            <small class="text-muted" id="maxBulan"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total Pembayaran</label>
                            <input type="text" class="form-control fw-bold text-primary" id="totalBayar" value="Rp 0" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bulan yang Akan Dibayar</label>
                            <div class="card bg-light">
                                <div class="card-body" id="daftarBulan">
                                    <small class="text-muted">Pilih jumlah bulan terlebih dahulu</small>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle"></i> Bayar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-list-check"></i> Daftar Tanggungan SPP
                </h6>
            </div>
            <div class="card-body">
                <div id="tableTanggungan">
                    <p class="text-center text-muted py-4">Pilih tahun untuk melihat tanggungan</p>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="text-center py-5">
            <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
            <h5 class="mt-3">Semua SPP Sudah Lunas!</h5>
            <p class="text-muted">Tidak ada tanggungan yang perlu dibayar</p>
            <a href="{{ route('siswa.riwayat') }}" class="btn btn-primary mt-2">
                <i class="bi bi-clock-history"></i> Lihat Riwayat Pembayaran
            </a>
        </div>
    </div>
</div>
@endif

<script>
let tanggunganData = [];
let nominalPerBulan = 0;

document.getElementById('tahun').addEventListener('change', function() {
    const tahun = this.value;
    if (!tahun) {
        document.getElementById('formPembayaran').style.display = 'none';
        document.getElementById('tableTanggungan').innerHTML = '<p class="text-center text-muted py-4">Pilih tahun untuk melihat tanggungan</p>';
        return;
    }
    
    fetch(`/siswa/tanggungan/${tahun}`)
        .then(response => response.json())
        .then(data => {
            tanggunganData = data;
            
            if (data.length === 0) {
                document.getElementById('formPembayaran').style.display = 'none';
                document.getElementById('tableTanggungan').innerHTML = '<p class="text-center text-muted py-4">Semua SPP tahun ini sudah lunas</p>';
                return;
            }
            
            nominalPerBulan = data[0].spp.nominal;
            
            document.getElementById('bulanPertama').value = `${data[0].bulan} ${data[0].tahun}`;
            document.getElementById('nominalPerBulan').value = `Rp ${nominalPerBulan.toLocaleString('id-ID')}`;
            document.getElementById('maxBulan').textContent = `Maksimal ${data.length} bulan`;
            
            let optionsHtml = '<option value="">Pilih jumlah bulan</option>';
            for (let i = 1; i <= data.length; i++) {
                optionsHtml += `<option value="${i}">${i} Bulan</option>`;
            }
            document.getElementById('jumlah_bulan').innerHTML = optionsHtml;
            
            let tableHtml = `
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Bulan</th>
                                <th>Tahun</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>`;
            
            data.forEach((t, index) => {
                tableHtml += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${t.bulan}</td>
                        <td>${t.tahun}</td>
                        <td><span class="badge bg-danger">Belum Bayar</span></td>
                    </tr>`;
            });
            
            tableHtml += `</tbody></table></div>`;
            document.getElementById('tableTanggungan').innerHTML = tableHtml;
            
            document.getElementById('formPembayaran').style.display = 'block';
            document.getElementById('jumlah_bulan').value = '';
            document.getElementById('totalBayar').value = 'Rp 0';
            document.getElementById('daftarBulan').innerHTML = '<small class="text-muted">Pilih jumlah bulan terlebih dahulu</small>';
        });
});

document.getElementById('jumlah_bulan').addEventListener('change', function() {
    const jumlah = parseInt(this.value) || 0;
    const total = jumlah * nominalPerBulan;
    
    document.getElementById('totalBayar').value = 'Rp ' + total.toLocaleString('id-ID');
    
    if (jumlah > 0) {
        let daftarHtml = '<small class="text-muted">Pembayaran untuk:</small><ul class="mb-0 mt-2">';
        for (let i = 0; i < jumlah; i++) {
            daftarHtml += `<li>${tanggunganData[i].bulan} ${tanggunganData[i].tahun}</li>`;
        }
        daftarHtml += '</ul>';
        document.getElementById('daftarBulan').innerHTML = daftarHtml;
    } else {
        document.getElementById('daftarBulan').innerHTML = '<small class="text-muted">Pilih jumlah bulan terlebih dahulu</small>';
    }
});
</script>
@endsection
