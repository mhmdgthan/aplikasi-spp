@extends('layouts.main')

@section('title', 'Data Pembayaran')
@section('page-title', 'Data Pembayaran')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Pembayaran</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Pembayaran
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3">
                <form action="{{ route('pembayaran.index') }}" method="GET" id="filterForm">
                    <select class="form-select" name="id_kelas" onchange="this.form.submit()">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ request('id_kelas') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="col-md-9">
                <div class="input-group">
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari pembayaran...">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <label for="entriesPerPage" class="me-2">Show</label>
                <select id="entriesPerPage" class="form-select form-select-sm d-inline-block" style="width: auto;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="ms-2">entries</span>
            </div>
            <div id="searchInfo" style="display: none;">
                <small class="text-muted">
                    Menampilkan <strong id="resultCount">0</strong> dari <strong id="totalCount">0</strong> data
                </small>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th>Siswa (NISN)</th>
                        <th>Bulan/Tahun</th>
                        <th>Nominal SPP</th>
                        <th>Jumlah Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pembayaranTable">
                    @forelse($pembayaran as $index => $p)
                    <tr class="pembayaran-row" 
                        data-tanggal="{{ date('d/m/Y', strtotime($p->tgl_bayar)) }}"
                      data-petugas="{{ $p->petugas ? strtolower($p->petugas->nama_petugas) : 'pembayaran online' }}"
                        data-siswa="{{ strtolower($p->siswa->nama) }}"
                        data-nisn="{{ strtolower($p->nisn) }}"
                        data-bulan="{{ strtolower($p->bulan_dibayar) }}"
                        data-tahun="{{ $p->tahun_dibayar }}"
                        data-nominal="{{ $p->spp->nominal }}"
                        data-jumlah="{{ $p->jumlah_bayar }}">
                        <td class="row-number">{{ $index + 1 }}</td>
                        <td>{{ date('d/m/Y', strtotime($p->tgl_bayar)) }}</td>
                     <td><small>{{ $p->petugas ? $p->petugas->nama_petugas : 'Pembayaran Online (Siswa)' }}</small></td>
                        <td>
                            <strong>{{ $p->siswa->nama }}</strong><br>
                            <small class="text-muted">{{ $p->nisn }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $p->bulan_dibayar }} {{ $p->tahun_dibayar }}</span>
                        </td>
                        <td>Rp {{ number_format($p->spp->nominal, 0, ',', '.') }}</td>
                        <td>
                            <strong class="text-success">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            <a href="{{ route('pembayaran.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('pembayaran.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pembayaran ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-2 mb-0">Tidak ada data pembayaran</p>
                            <small>Klik tombol "Tambah Pembayaran" untuk menambahkan data</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div id="noResultRow" class="text-center py-4" style="display: none;">
            <i class="bi bi-search" style="font-size: 3rem; opacity: 0.3;"></i>
            <p class="mt-2 mb-0 text-muted">Tidak ada hasil yang ditemukan</p>
            <small class="text-muted">Coba kata kunci lain</small>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <small class="text-muted">
                    Showing <strong id="showingStart">0</strong> to <strong id="showingEnd">0</strong> of <strong id="showingTotal">0</strong> entries
                </small>
            </div>
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm mb-0" id="pagination">
                </ul>
            </nav>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const entriesPerPage = document.getElementById('entriesPerPage');
    const pembayaranRows = Array.from(document.querySelectorAll('.pembayaran-row'));
    const searchInfo = document.getElementById('searchInfo');
    const resultCount = document.getElementById('resultCount');
    const totalCount = document.getElementById('totalCount');
    const noResultRow = document.getElementById('noResultRow');
    const pembayaranTable = document.getElementById('pembayaranTable');
    const emptyRow = document.getElementById('emptyRow');
    const pagination = document.getElementById('pagination');
    const showingStart = document.getElementById('showingStart');
    const showingEnd = document.getElementById('showingEnd');
    const showingTotal = document.getElementById('showingTotal');
    
    let currentPage = 1;
    let rowsPerPage = 10;
    let filteredRows = [...pembayaranRows];
    
    const totalData = pembayaranRows.length;
    totalCount.textContent = totalData;
    
    function updateTable() {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        
        pembayaranRows.forEach(row => row.style.display = 'none');
        
        filteredRows.forEach((row, index) => {
            if (index >= start && index < end) {
                row.style.display = '';
                const rowNumber = row.querySelector('.row-number');
                rowNumber.textContent = index + 1;
            }
        });
        
        if (filteredRows.length > 0) {
            showingStart.textContent = start + 1;
            showingEnd.textContent = Math.min(end, filteredRows.length);
            showingTotal.textContent = filteredRows.length;
        } else {
            showingStart.textContent = 0;
            showingEnd.textContent = 0;
            showingTotal.textContent = 0;
        }
        
        updatePagination();
    }
    
    function updatePagination() {
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        pagination.innerHTML = '';
        
        if (totalPages <= 1) return;
        
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
        prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>`;
        pagination.appendChild(prevLi);
        
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                const li = document.createElement('li');
                li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                li.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
                pagination.appendChild(li);
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                const li = document.createElement('li');
                li.className = 'page-item disabled';
                li.innerHTML = `<span class="page-link">...</span>`;
                pagination.appendChild(li);
            }
        }
        
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
        nextLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>`;
        pagination.appendChild(nextLi);
    }
    
    pagination.addEventListener('click', function(e) {
        e.preventDefault();
        if (e.target.tagName === 'A') {
            const page = parseInt(e.target.dataset.page);
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            if (page >= 1 && page <= totalPages) {
                currentPage = page;
                updateTable();
            }
        }
    });
    
    entriesPerPage.addEventListener('change', function() {
        rowsPerPage = parseInt(this.value);
        currentPage = 1;
        updateTable();
    });
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        
        filteredRows = pembayaranRows.filter(function(row) {
            const tanggal = row.dataset.tanggal.toLowerCase();
            const petugas = row.dataset.petugas;
            const siswa = row.dataset.siswa;
            const nisn = row.dataset.nisn;
            const bulan = row.dataset.bulan;
            const tahun = row.dataset.tahun;
            const nominal = row.dataset.nominal;
            const jumlah = row.dataset.jumlah;
            
            return tanggal.includes(searchTerm) || 
                   petugas.includes(searchTerm) || 
                   siswa.includes(searchTerm) ||
                   nisn.includes(searchTerm) ||
                   bulan.includes(searchTerm) ||
                   tahun.includes(searchTerm) ||
                   nominal.includes(searchTerm) ||
                   jumlah.includes(searchTerm);
        });
        
        currentPage = 1;
    
        if (searchTerm !== '') {
            searchInfo.style.display = 'block';
            resultCount.textContent = filteredRows.length;
        } else {
            searchInfo.style.display = 'none';
        }

        if (filteredRows.length === 0 && searchTerm !== '' && totalData > 0) {
            noResultRow.style.display = 'block';
            pembayaranTable.style.display = 'none';
            pagination.innerHTML = '';
        } else {
            noResultRow.style.display = 'none';
            pembayaranTable.style.display = '';
            updateTable();
        }
    });
    updateTable();
});
</script>
@endsection