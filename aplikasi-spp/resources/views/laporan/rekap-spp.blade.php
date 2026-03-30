@extends('layouts.main')

@section('title', 'Rekap SPP')
@section('page-title', 'Rekap SPP')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filter Laporan</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('laporan.rekap-spp') }}" method="GET" id="formFilter">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_kelas" class="form-label">Kelas</label>
                        <select class="form-select" id="id_kelas" name="id_kelas">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('id_kelas') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun</label>
                        <select class="form-select" id="tahun" name="tahun">
                            @for($y = 2023; $y <= 2028; $y++)
                                <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Tampilkan
                </button>
                <a href="{{ route('laporan.rekap-spp') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
                <button type="submit" name="export_pdf" value="1" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </button>
            </div>
        </form>
    </div>
</div>

<div class="card" id="printArea">
    <div class="card-header">
        <h5 class="mb-0">Rekap Pembayaran SPP Tahun {{ $selectedTahun }}</h5>
        @if($selectedKelas)
            <small class="text-muted">Kelas: {{ $selectedKelas->nama_kelas }}</small>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="table-light">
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
                    @forelse($rekap as $index => $r)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $r['siswa']->nisn }}</td>
                        <td>{{ $r['siswa']->nama }}</td>
                        <td>{{ $r['siswa']->kelas->nama_kelas }}</td>
                        <td class="text-end">Rp {{ number_format($r['siswa']->spp->nominal, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge bg-success">{{ $r['sudah_bayar'] }} bulan</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-danger">{{ $r['belum_bayar'] }} bulan</span>
                        </td>
                        <td class="text-end">Rp {{ number_format($r['total_dibayar'], 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($r['total_tanggungan'], 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($r['status'] == 'Lunas')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Lunas</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada data siswa</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rekap->count() > 0)
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h6 class="text-success">Siswa Lunas</h6>
                        <h3>{{ $rekap->where('status', 'Lunas')->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h6 class="text-warning">Siswa Belum Lunas</h6>
                        <h3>{{ $rekap->where('status', 'Belum Lunas')->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <h6 class="text-primary">Total Siswa</h6>
                        <h3>{{ $rekap->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
@media print {
    .sidebar, .navbar-custom, .card:first-child, button, .btn { display: none !important; }
    #printArea { box-shadow: none !important; }
    .card-header { background-color: #f8f9fc !important; }
}
</style>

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
            if (tahun == selectedTahun) opt.selected = true;
            selectTahun.appendChild(opt);
        });
    } else {
        selectTahun.innerHTML = '';
        for (let y = 2023; y <= 2028; y++) {
            const opt = document.createElement('option');
            opt.value = y;
            opt.textContent = y;
            if (y == selectedTahun) opt.selected = true;
            selectTahun.appendChild(opt);
        }
    }
}

if (selectedKelas) updateTahunDropdown();

document.getElementById('id_kelas').addEventListener('change', updateTahunDropdown);
</script>
@endsection