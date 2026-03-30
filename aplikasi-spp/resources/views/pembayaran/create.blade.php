@extends('layouts.main')

@section('title', 'Tambah Pembayaran')
@section('page-title', 'Tambah Pembayaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Tambah Pembayaran</h5>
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

        <form action="{{ route('pembayaran.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_petugas" class="form-label">Petugas <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_petugas') is-invalid @enderror" 
                                id="id_petugas" name="id_petugas" required>
                            <option value="">-- Pilih Petugas --</option>
                            @foreach($petugas as $pt)
                                <option value="{{ $pt->id }}" {{ old('id_petugas') == $pt->id ? 'selected' : '' }}>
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
                               id="tgl_bayar" name="tgl_bayar" value="{{ old('tgl_bayar', date('Y-m-d')) }}" required>
                        @error('tgl_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="nisn" class="form-label">Siswa (NISN) <span class="text-danger">*</span></label>
                <select class="form-select @error('nisn') is-invalid @enderror" 
                        id="nisn" name="nisn" required onchange="pilihSiswa(this.value)">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->nisn }}" 
                                data-kelas="{{ $s->kelas->nama_kelas }}"
                                data-spp="{{ $s->id_spp }}"
                                data-nominal="{{ $s->spp->nominal }}"
                                {{ old('nisn') == $s->nisn ? 'selected' : '' }}>
                            {{ $s->nisn }} - {{ $s->nama }} ({{ $s->kelas->nama_kelas }})
                        </option>
                    @endforeach
                </select>
                @error('nisn')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div id="infoSiswa" class="mt-2"></div>
                <div id="infoPembayaran" class="mt-2"></div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="bulan_dibayar" class="form-label">Bulan Dibayar <span class="text-danger">*</span></label>
                        <select class="form-select @error('bulan_dibayar') is-invalid @enderror" 
                                id="bulan_dibayar" name="bulan_dibayar" required>
                            <option value="">-- Pilih Bulan --</option>
                            <option value="Januari" {{ old('bulan_dibayar') == 'Januari' ? 'selected' : '' }}>Januari</option>
                            <option value="Februari" {{ old('bulan_dibayar') == 'Februari' ? 'selected' : '' }}>Februari</option>
                            <option value="Maret" {{ old('bulan_dibayar') == 'Maret' ? 'selected' : '' }}>Maret</option>
                            <option value="April" {{ old('bulan_dibayar') == 'April' ? 'selected' : '' }}>April</option>
                            <option value="Mei" {{ old('bulan_dibayar') == 'Mei' ? 'selected' : '' }}>Mei</option>
                            <option value="Juni" {{ old('bulan_dibayar') == 'Juni' ? 'selected' : '' }}>Juni</option>
                            <option value="Juli" {{ old('bulan_dibayar') == 'Juli' ? 'selected' : '' }}>Juli</option>
                            <option value="Agustus" {{ old('bulan_dibayar') == 'Agustus' ? 'selected' : '' }}>Agustus</option>
                            <option value="September" {{ old('bulan_dibayar') == 'September' ? 'selected' : '' }}>September</option>
                            <option value="Oktober" {{ old('bulan_dibayar') == 'Oktober' ? 'selected' : '' }}>Oktober</option>
                            <option value="November" {{ old('bulan_dibayar') == 'November' ? 'selected' : '' }}>November</option>
                            <option value="Desember" {{ old('bulan_dibayar') == 'Desember' ? 'selected' : '' }}>Desember</option>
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
                               id="tahun_dibayar" name="tahun_dibayar" value="{{ old('tahun_dibayar', date('Y')) }}" 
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
                                <option value="{{ $sp->id }}" data-nominal="{{ $sp->nominal }}" {{ old('id_spp') == $sp->id ? 'selected' : '' }}>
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
                               id="jumlah_bayar" name="jumlah_bayar" value="{{ old('jumlah_bayar') }}" 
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
                    <i class="bi bi-save"></i> Simpan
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
    function pilihSiswa(nisn) {
        const select = document.getElementById('nisn');
        const selectedOption = select.options[select.selectedIndex];
        const infoDiv = document.getElementById('infoSiswa');
        const sppSelect = document.getElementById('id_spp');
        const jumlahBayarInput = document.getElementById('jumlah_bayar');
        
        if (!nisn) {
            infoDiv.innerHTML = '';
            return;
        }
        
        const kelas = selectedOption.getAttribute('data-kelas');
        const idSpp = selectedOption.getAttribute('data-spp');
        const nominal = selectedOption.getAttribute('data-nominal');
        
        infoDiv.innerHTML = `
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Kelas:</strong> ${kelas} | 
                <strong>SPP:</strong> Rp ${parseInt(nominal).toLocaleString('id-ID')}
            </div>
        `;
        
        sppSelect.value = idSpp;
        jumlahBayarInput.value = nominal;
        cekPembayaranTerakhir(nisn);
    }
    
    document.getElementById('id_spp').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const nominal = selectedOption.getAttribute('data-nominal');
        if (nominal) {
            document.getElementById('jumlah_bayar').value = nominal;
        }
    });

    function cekPembayaranTerakhir(nisn) {
        const infoDiv = document.getElementById('infoPembayaran');
        const tahun = document.getElementById('tahun_dibayar').value || new Date().getFullYear();
        
        if (!nisn) {
            infoDiv.innerHTML = '';
            return;
        }

        infoDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle"></i> Memuat info pembayaran...</div>';
        
        fetch(`/api/pembayaran/cek-terakhir?nisn=${nisn}&tahun=${tahun}`)
            .then(response => response.json())
            .then(data => {
                if (data.bulan_terakhir) {
                    infoDiv.innerHTML = `
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> 
                            <strong>Pembayaran terakhir:</strong> ${data.bulan_terakhir} ${data.tahun}
                            <br><small>Bulan yang harus dibayar selanjutnya: <strong>${data.bulan_berikutnya}</strong></small>
                        </div>
                    `;
                } else {
                    infoDiv.innerHTML = `
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> 
                            <strong>Belum ada pembayaran.</strong> Harus mulai dari bulan <strong>Januari</strong>
                        </div>
                    `;
                }
            })
            .catch(() => {
                infoDiv.innerHTML = '';
            });
    }
</script>
@endpush
@endsection