@extends('layouts.main')

@section('title', 'Edit Pembayaran')
@section('page-title', 'Edit Pembayaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Edit Pembayaran</h5>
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

        <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_petugas" class="form-label">Petugas <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_petugas') is-invalid @enderror" 
                                id="id_petugas" name="id_petugas" required>
                            <option value="">-- Pilih Petugas --</option>
                            @foreach($petugas as $pt)
                                <option value="{{ $pt->id }}" 
                                    {{ old('id_petugas', $pembayaran->id_petugas) == $pt->id ? 'selected' : '' }}>
                                    {{ $pt->nama_petugas }} ({{ $pt->level }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_petugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tgl_bayar" class="form-label">Tanggal Bayar <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tgl_bayar') is-invalid @enderror" 
                               id="tgl_bayar" name="tgl_bayar" value="{{ old('tgl_bayar', $pembayaran->tgl_bayar->format('Y-m-d')) }}" required>
                        @error('tgl_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="nisn" class="form-label">Siswa (NISN) <span class="text-danger">*</span></label>
                <select class="form-select @error('nisn') is-invalid @enderror" 
                        id="nisn" name="nisn" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->nisn }}" 
                            {{ old('nisn', $pembayaran->nisn) == $s->nisn ? 'selected' : '' }}>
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
                        <label for="bulan_dibayar" class="form-label">Bulan Dibayar <span class="text-danger">*</span></label>
                        <select class="form-select @error('bulan_dibayar') is-invalid @enderror" 
                                id="bulan_dibayar" name="bulan_dibayar" required>
                            <option value="">-- Pilih Bulan --</option>
                            @php
                                $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            @endphp
                            @foreach($bulanList as $bulan)
                                <option value="{{ $bulan }}" 
                                    {{ old('bulan_dibayar', $pembayaran->bulan_dibayar) == $bulan ? 'selected' : '' }}>
                                    {{ $bulan }}
                                </option>
                            @endforeach
                        </select>
                        @error('bulan_dibayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tahun_dibayar" class="form-label">Tahun Dibayar <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('tahun_dibayar') is-invalid @enderror" 
                               id="tahun_dibayar" name="tahun_dibayar" value="{{ old('tahun_dibayar', $pembayaran->tahun_dibayar) }}" 
                               min="2020" max="2050" required>
                        @error('tahun_dibayar')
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
                                <option value="{{ $sp->id }}" data-nominal="{{ $sp->nominal }}" 
                                    {{ old('id_spp', $pembayaran->id_spp) == $sp->id ? 'selected' : '' }}>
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
                        <label for="jumlah_bayar" class="form-label">Jumlah Bayar <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah_bayar') is-invalid @enderror" 
                               id="jumlah_bayar" name="jumlah_bayar" value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}" 
                               placeholder="Nominal pembayaran" min="0" step="1000" required>
                        <small class="text-muted">Akan otomatis terisi saat memilih SPP</small>
                        @error('jumlah_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Info:</strong> Jumlah bayar akan otomatis terisi sesuai nominal SPP yang dipilih
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('id_spp').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const nominal = selectedOption.getAttribute('data-nominal');
        if (nominal) {
            document.getElementById('jumlah_bayar').value = nominal;
        }
    });
</script>
@endpush
@endsection