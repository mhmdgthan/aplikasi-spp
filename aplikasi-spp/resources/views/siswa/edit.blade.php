@extends('layouts.main')

@section('title', 'Edit Siswa')
@section('page-title', 'Edit Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Edit Siswa</h5>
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

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nisn" class="form-label">NISN <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nisn') is-invalid @enderror" 
                               id="nisn" name="nisn" value="{{ old('nisn', $siswa->nisn) }}" 
                               placeholder="Maksimal 12 digit" maxlength="12" 
                               pattern="[0-9]*" inputmode="numeric"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        <small class="text-muted">Hanya angka, maksimal 12 digit</small>
                        @error('nisn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nis') is-invalid @enderror" 
                               id="nis" name="nis" value="{{ old('nis', $siswa->nis) }}" 
                               placeholder="Maksimal 12 digit" maxlength="12" 
                               pattern="[0-9]*" inputmode="numeric"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        <small class="text-muted">Hanya angka, maksimal 12 digit</small>
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                       id="nama" name="nama" value="{{ old('nama', $siswa->nama) }}" 
                       placeholder="Nama lengkap siswa" required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_kelas') is-invalid @enderror" 
                                id="id_kelas" name="id_kelas" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" 
                                    data-tingkat="{{ strpos($k->nama_kelas, '12') !== false || strpos($k->nama_kelas, 'XII') !== false ? '12' : (strpos($k->nama_kelas, '11') !== false || strpos($k->nama_kelas, 'XI') !== false ? '11' : '10') }}"
                                    {{ old('id_kelas', $siswa->id_kelas) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} - {{ $k->kompetensi_keahlian }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_spp" class="form-label">SPP (Otomatis) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="spp_display" readonly placeholder="Pilih kelas terlebih dahulu">
                        <input type="hidden" name="id_spp" id="id_spp" value="{{ old('id_spp', $siswa->id_spp) }}">
                        @error('id_spp')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            {{-- TAMBAH INI: Field Password (Optional saat Edit) --}}
<div class="form-group mb-3">
    <label for="password">Password Baru</label>
    <div class="input-group">
        <input type="password" 
               name="password" 
               id="password"
               class="form-control @error('password') is-invalid @enderror" 
               placeholder="Kosongkan jika tidak ingin mengubah password">
        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
            <i class="bi bi-eye" id="eyeIcon"></i>
        </button>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <small class="text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter jika diisi.</small>
</div>

<div class="form-group mb-3">
    <label for="password_confirmation">Konfirmasi Password Baru</label>
    <input type="password" 
           name="password_confirmation" 
           id="password_confirmation"
           class="form-control" 
           placeholder="Ulangi password baru">
</div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                          id="alamat" name="alamat" rows="3" 
                          placeholder="Alamat lengkap siswa" required>{{ old('alamat', $siswa->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_telp" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('no_telp') is-invalid @enderror" 
                       id="no_telp" name="no_telp" value="{{ old('no_telp', $siswa->no_telp) }}" 
                       placeholder="08xxxxxxxxxx" maxlength="13" required>
                @error('no_telp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
{{-- Script untuk show/hide password --}}
<script>
const sppData = @json($spp->keyBy('tahun'));

document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordField = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        eyeIcon.classList.remove('bi-eye');
        eyeIcon.classList.add('bi-eye-slash');
    } else {
        passwordField.type = 'password';
        eyeIcon.classList.remove('bi-eye-slash');
        eyeIcon.classList.add('bi-eye');
    }
});

// Auto set SPP berdasarkan kelas
const kelasSelect = document.getElementById('id_kelas');
const sppDisplay = document.getElementById('spp_display');
const sppHidden = document.getElementById('id_spp');

function updateSppDisplay() {
    const tingkat = kelasSelect.options[kelasSelect.selectedIndex]?.dataset.tingkat;
    
    if (!tingkat) {
        sppDisplay.value = '';
        return;
    }
    
    const tahunMap = {
        '12': '2023',
        '11': '2024',
        '10': '2025'
    };
    
    const tahunMulai = tahunMap[tingkat];
    const spp = sppData[tahunMulai];
    
    if (spp) {
        const tahunSelesai = parseInt(tahunMulai) + 3;
        sppDisplay.value = `${tahunMulai}-${tahunSelesai} (3 Tahun Ajaran) - Rp ${new Intl.NumberFormat('id-ID').format(spp.nominal)}/bulan`;
        sppHidden.value = spp.id;
    } else {
        sppDisplay.value = 'SPP tidak tersedia';
        sppHidden.value = '';
    }
}

// Set initial value on page load
updateSppDisplay();

kelasSelect.addEventListener('change', updateSppDisplay);
</script>
@endsection