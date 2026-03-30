@extends('layouts.main')

@section('title', 'Edit SPP')
@section('page-title', 'Edit SPP')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Edit SPP</h5>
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

        <form action="{{ route('spp.update', $spp->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('tahun') is-invalid @enderror" 
                       id="tahun" name="tahun" value="{{ old('tahun', $spp->tahun) }}" 
                       placeholder="Contoh: 2025" min="2020" max="2050" required>
                <small class="text-muted">Masukkan tahun ajaran (contoh: 2025)</small>
                @error('tahun')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nominal" class="form-label">Nominal <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('nominal') is-invalid @enderror" 
                       id="nominal" name="nominal" value="{{ old('nominal', $spp->nominal) }}" 
                       placeholder="Contoh: 300000" min="0" step="1000" required>
                <small class="text-muted">Masukkan nominal SPP per bulan (dalam Rupiah)</small>
                @error('nominal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Contoh:</strong> Tahun 2025 dengan nominal Rp 300.000 per bulan
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('spp.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection