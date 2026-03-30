@extends('layouts.main')

@section('title', 'Tambah Tanggungan')
@section('page-title', 'Tambah Tanggungan')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Tambah Tanggungan</h5>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tanggungan.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nisn" class="form-label">Siswa (NISN) <span class="text-danger">*</span></label>
                <select class="form-select @error('nisn') is-invalid @enderror" 
                        id="nisn" name="nisn" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->nisn }}" {{ old('nisn') == $s->nisn ? 'selected' : '' }}>
                            {{ $s->nisn }} - {{ $s->nama }} ({{ $s->kelas->nama_kelas }})
                        </option>
                    @endforeach
                </select>
                @error('nisn')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="bulan" class="form-label">Bulan <span class="text-danger">*</span></label>
                        <select class="form-select @error('bulan') is-invalid @enderror" 
                                id="bulan" name="bulan" required>
                            <option value="">-- Pilih Bulan --</option>
                            <option value="Januari" {{ old('bulan') == 'Januari' ? 'selected' : '' }}>Januari</option>
                            <option value="Februari" {{ old('bulan') == 'Februari' ? 'selected' : '' }}>Februari</option>
                            <option value="Maret" {{ old('bulan') == 'Maret' ? 'selected' : '' }}>Maret</option>
                            <option value="April" {{ old('bulan') == 'April' ? 'selected' : '' }}>April</option>
                            <option value="Mei" {{ old('bulan') == 'Mei' ? 'selected' : '' }}>Mei</option>
                            <option value="Juni" {{ old('bulan') == 'Juni' ? 'selected' : '' }}>Juni</option>
                            <option value="Juli" {{ old('bulan') == 'Juli' ? 'selected' : '' }}>Juli</option>
                            <option value="Agustus" {{ old('bulan') == 'Agustus' ? 'selected' : '' }}>Agustus</option>
                            <option value="September" {{ old('bulan') == 'September' ? 'selected' : '' }}>September</option>
                            <option value="Oktober" {{ old('bulan') == 'Oktober' ? 'selected' : '' }}>Oktober</option>
                            <option value="November" {{ old('bulan') == 'November' ? 'selected' : '' }}>November</option>
                            <option value="Desember" {{ old('bulan') == 'Desember' ? 'selected' : '' }}>Desember</option>
                        </select>
                        @error('bulan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('tahun') is-invalid @enderror" 
                               id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}" 
                               min="2020" max="2050" required>
                        @error('tahun')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_spp" class="form-label">SPP <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_spp') is-invalid @enderror" 
                                id="id_spp" name="id_spp" required>
                            <option value="">-- Pilih SPP --</option>
                            @foreach($spp as $sp)
                                <option value="{{ $sp->id }}" {{ old('id_spp') == $sp->id ? 'selected' : '' }}>
                                    Tahun {{ $sp->tahun }} - Rp {{ number_format($sp->nominal, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_spp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="belum_bayar" {{ old('status', 'belum_bayar') == 'belum_bayar' ? 'selected' : '' }}>
                                Belum Bayar
                            </option>
                            <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>
                                Lunas
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Info:</strong> 
                <ul class="mb-0 mt-2">
                    <li>Tanggungan digunakan untuk mencatat bulan SPP yang belum dibayar oleh siswa</li>
                    <li>Status "Belum Bayar" menandakan siswa masih memiliki tunggakan</li>
                    <li>Status "Lunas" menandakan siswa sudah membayar tunggakan tersebut</li>
                </ul>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('tanggungan.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection