@extends('layouts.main')

@section('title', 'Data Tanggungan')
@section('page-title', 'Data Tanggungan')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filter</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('tanggungan.index') }}" method="GET">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_kelas" class="form-label">Kelas</label>
                        <select class="form-select" id="id_kelas" name="id_kelas">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}" {{ request('id_kelas') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun</label>
                        <select class="form-select" id="tahun" name="tahun">
                            @for($y = 2023; $y <= 2028; $y++)
                                <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Tampilkan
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
    const kelasId = document.getElementById('id_kelas').value;
    const selectTahun = document.getElementById('tahun');
    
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

document.getElementById('id_kelas').addEventListener('change', updateTahunDropdown);
</script>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> <strong>Informasi:</strong> Tanggungan dihitung otomatis dari pembayaran. Siswa yang belum membayar SPP bulan tertentu akan muncul sebagai tanggungan.
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Siswa dengan Tanggungan Tahun {{ $tahun }}</h5>
        <span class="badge bg-danger">{{ count($tanggungan) }} siswa memiliki tanggungan</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>SPP/Bulan</th>
                        <th>Bulan Belum Bayar</th>
                        <th>Total Tanggungan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tanggungan as $index => $t)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $t['siswa']->nisn }}</td>
                        <td><strong>{{ $t['siswa']->nama }}</strong></td>
                        <td>
                            <span class="badge bg-info">{{ $t['siswa']->kelas->nama_kelas }}</span>
                        </td>
                        <td>Rp {{ number_format($t['siswa']->spp->nominal, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-danger">{{ $t['jumlah_belum_bayar'] }} bulan</span>
                            <br>
                            <small class="text-muted">
                                {{ implode(', ', array_slice($t['bulan_belum_bayar'], 0, 3)) }}
                                @if(count($t['bulan_belum_bayar']) > 3)
                                    ...
                                @endif
                            </small>
                        </td>
                        <td>
                            <strong class="text-danger">Rp {{ number_format($t['total_tanggungan'], 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            <a href="{{ route('tanggungan.detail-siswa', ['nisn' => $t['siswa']->nisn, 'tahun' => $tahun]) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-success">
                            <i class="bi bi-check-circle"></i> Tidak ada siswa dengan tanggungan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if(count($tanggungan) > 0)
                <tfoot class="table-danger">
                    <tr>
                        <td colspan="6" class="text-end"><strong>TOTAL TANGGUNGAN SEMUA SISWA:</strong></td>
                        <td colspan="2">
                            <strong>Rp {{ number_format(array_sum(array_column($tanggungan, 'total_tanggungan')), 0, ',', '.') }}</strong>
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- Statistik Tanggungan -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h5 class="card-title text-danger">
                    <i class="bi bi-exclamation-triangle"></i> Siswa Punya Tanggungan
                </h5>
                <h2 class="text-danger">{{ count($tanggungan) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h5 class="card-title text-warning">
                    <i class="bi bi-calendar-x"></i> Total Bulan Belum Bayar
                </h5>
                <h2 class="text-warning">{{ array_sum(array_column($tanggungan, 'jumlah_belum_bayar')) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-info">
            <div class="card-body text-center">
                <h5 class="card-title text-info">
                    <i class="bi bi-cash-stack"></i> Total Nominal
                </h5>
                <h2 class="text-info">Rp {{ number_format(array_sum(array_column($tanggungan, 'total_tanggungan')) / 1000000, 1) }}jt</h2>
            </div>
        </div>
    </div>
</div>
@endsection