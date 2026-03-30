@extends('layouts.main')

@section('title', 'Detail Tanggungan Siswa')
@section('page-title', 'Detail Tanggungan Siswa')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-search"></i> Cari Siswa</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('tanggungan.detail-siswa') }}" method="GET" id="formFilter">
            <div class="row">
                <div class="col-md-3">
                    <select class="form-select" name="id_kelas" id="filterKelas">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ request('id_kelas') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <select class="form-select" name="nisn" id="selectSiswa" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->nisn }}" data-kelas="{{ $s->id_kelas }}" {{ request('nisn') == $s->nisn ? 'selected' : '' }}>
                                {{ $s->nisn }} - {{ $s->nama }} ({{ $s->kelas->nama_kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="tahun" id="selectTahun">
                        @for($y = 2023; $y <= 2028; $y++)
                            <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const kelasData = @json($kelasData);
const selectedKelas = '{{ request('id_kelas') }}';
const selectedTahun = '{{ request('tahun', date('Y')) }}';

function updateTahunDropdown() {
    const kelasId = document.getElementById('filterKelas').value;
    const selectTahun = document.getElementById('selectTahun');
    
    if (kelasId && kelasData[kelasId]) {
        const tahunList = kelasData[kelasId].tahun;
        selectTahun.innerHTML = '';
        tahunList.forEach(tahun => {
            const opt = document.createElement('option');
            opt.value = tahun;
            opt.textContent = tahun;
            if (tahun == selectedTahun) {
                opt.selected = true;
            }
            selectTahun.appendChild(opt);
        });
    } else {
        selectTahun.innerHTML = '';
        for (let y = 2023; y <= 2028; y++) {
            const opt = document.createElement('option');
            opt.value = y;
            opt.textContent = y;
            if (y == selectedTahun) {
                opt.selected = true;
            }
            selectTahun.appendChild(opt);
        }
    }
}

if (selectedKelas) {
    updateTahunDropdown();
}

document.getElementById('filterKelas').addEventListener('change', function() {
    const kelasId = this.value;
    const selectSiswa = document.getElementById('selectSiswa');
    const options = selectSiswa.querySelectorAll('option');
    
    options.forEach(option => {
        if (option.value === '') {
            option.style.display = 'block';
            return;
        }
        
        if (kelasId === '' || option.dataset.kelas === kelasId) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
    
    updateTahunDropdown();
    selectSiswa.value = '';
});
</script>

@if($siswa)
<div class="row">
    <!-- Info Siswa -->
    <div class="col-md-12 mb-4">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-circle"></i> Informasi Siswa</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="150">NISN</th>
                                <td>: {{ $siswa->nisn }}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>: <strong>{{ $siswa->nama }}</strong></td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td>: {{ $siswa->kelas->nama_kelas }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="150">SPP/Bulan</th>
                                <td>: <strong class="text-primary">Rp {{ number_format($siswa->spp->nominal, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <th>Total per Tahun</th>
                                <td>: Rp {{ number_format($siswa->spp->nominal * 12, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="col-md-4 mb-4">
        <div class="card border-success h-100">
            <div class="card-body text-center">
                <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                <h6 class="mt-2 text-success">Sudah Bayar</h6>
                <h2 class="text-success">{{ $sudahBayar }}</h2>
                <p class="mb-0">dari {{ $sudahBayar + $belumBayar }} bulan</p>
                <hr>
                <p class="mb-0"><strong>Rp {{ number_format($totalDibayar, 0, ',', '.') }}</strong></p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-danger h-100">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                <h6 class="mt-2 text-danger">Belum Bayar</h6>
                <h2 class="text-danger">{{ $belumBayar }}</h2>
                <p class="mb-0">bulan tersisa</p>
                <hr>
                <p class="mb-0"><strong>Rp {{ number_format($totalTanggungan, 0, ',', '.') }}</strong></p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-primary h-100">
            <div class="card-body text-center">
                <i class="bi bi-percent text-primary" style="font-size: 3rem;"></i>
                <h6 class="mt-2 text-primary">Persentase Lunas</h6>
                <h2 class="text-primary">{{ $sudahBayar + $belumBayar > 0 ? number_format(($sudahBayar / ($sudahBayar + $belumBayar)) * 100, 1) : 0 }}%</h2>
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: {{ $sudahBayar + $belumBayar > 0 ? ($sudahBayar / ($sudahBayar + $belumBayar)) * 100 : 0 }}%">
                         {{ $sudahBayar }}/{{ $sudahBayar + $belumBayar }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Detail Tanggungan per Bulan -->
<div class="card">
   <div class="card-header">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <h5 class="mb-0">
            <i class="bi bi-calendar-month"></i> Detail Tanggungan Tahun {{ $tahun }}
        </h5>
        @if($siswa)
            <a href="?nisn={{ $siswa->nisn }}&tahun={{ $tahun }}&export_pdf=1" 
               class="btn btn-danger text-nowrap" 
               target="_blank">
                <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
            </a>
        @endif
    </div>
</div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Nominal SPP</th>
                        <th>Status</th>
                        <th>Tanggal Bayar</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tanggunganDetail as $index => $t)
                    <tr class="{{ $t['status'] == 'lunas' ? 'table-success' : 'table-danger' }}">
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $t['bulan'] }}</strong></td>
                        <td>{{ $t['tahun'] }}</td>
                        <td>Rp {{ number_format($t['nominal'], 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($t['status'] == 'lunas')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Lunas
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle"></i> Belum Bayar
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($t['tgl_bayar'])
                                {{ date('d/m/Y', strtotime($t['tgl_bayar'])) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($t['petugas'])
                                {{ $t['petugas'] }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <td colspan="3" class="text-end"><strong>TOTAL:</strong></td>
                        <td><strong>Rp {{ number_format(($sudahBayar + $belumBayar) * $siswa->spp->nominal, 0, ',', '.') }}</strong></td>
                        <td colspan="3"></td>
                    </tr>
                    <tr class="table-success">
                        <td colspan="3" class="text-end"><strong>Sudah Dibayar:</strong></td>
                        <td><strong>Rp {{ number_format($totalDibayar, 0, ',', '.') }}</strong></td>
                        <td colspan="3"><strong>{{ $sudahBayar }} bulan</strong></td>
                    </tr>
                    <tr class="table-danger">
                        <td colspan="3" class="text-end"><strong>Sisa Tanggungan:</strong></td>
                        <td><strong>Rp {{ number_format($totalTanggungan, 0, ',', '.') }}</strong></td>
                        <td colspan="3"><strong>{{ $belumBayar }} bulan</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@else
<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Silakan pilih siswa untuk melihat detail tanggungan
</div>
@endif

<style>
@media print {
    .sidebar, .navbar-custom, .card:first-child, button, .btn { display: none !important; }
    .card { box-shadow: none !important; }
}
</style>
@endsection