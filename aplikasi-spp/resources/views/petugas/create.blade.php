@extends('layouts.main')

@section('title', 'Tambah Petugas')
@section('page-title', 'Tambah Petugas')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Tambah Petugas</h5>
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

        <form action="{{ route('petugas.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" 
                               id="username" name="username" value="{{ old('username') }}" 
                               placeholder="Username untuk login" required>
                        <small class="text-muted">Username harus unik</small>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_petugas" class="form-label">Nama Petugas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_petugas') is-invalid @enderror" 
                               id="nama_petugas" name="nama_petugas" value="{{ old('nama_petugas') }}" 
                               placeholder="Nama lengkap petugas" required>
                        @error('nama_petugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" 
                               placeholder="Minimal 6 karakter" required>
                        <small class="text-muted">Password akan di-enkripsi secara otomatis</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="level" class="form-label">Level <span class="text-danger">*</span></label>
                        <select class="form-select @error('level') is-invalid @enderror" 
                                id="level" name="level" required>
                            <option value="">-- Pilih Level --</option>
                            <option value="admin" {{ old('level') == 'admin' ? 'selected' : '' }}>
                                <i class="bi bi-shield-check"></i> Admin
                            </option>
                            <option value="petugas" {{ old('level') == 'petugas' ? 'selected' : '' }}>
                                <i class="bi bi-person"></i> Petugas
                            </option>
                        </select>
                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Perbedaan Level:</strong>
                <ul class="mb-0 mt-2">
                    <li><strong>Admin:</strong> Memiliki akses penuh ke semua fitur sistem</li>
                    <li><strong>Petugas:</strong> Hanya dapat mengelola pembayaran dan melihat data</li>
                </ul>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('petugas.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection