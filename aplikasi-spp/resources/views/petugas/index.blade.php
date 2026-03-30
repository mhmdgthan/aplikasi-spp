@extends('layouts.main')

@section('title', 'Data Petugas')
@section('page-title', 'Data Petugas')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <h5 class="mb-0">Daftar Petugas</h5>
            <div class="d-flex flex-column flex-md-row gap-2 w-100 w-md-auto">
                <div class="input-group">
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari petugas...">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                </div>
                <a href="{{ route('petugas.create') }}" class="btn btn-primary text-nowrap">
                    <i class="bi bi-plus-circle"></i> Tambah Petugas
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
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
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Petugas</th>
                        <th>Level</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="petugasTable">
                    @forelse($petugas as $index => $p)
                    <tr class="petugas-row" 
                        data-username="{{ strtolower($p->username) }}" 
                        data-nama="{{ strtolower($p->nama_petugas) }}" 
                        data-level="{{ strtolower($p->level) }}">
                        <td class="row-number">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $p->username }}</strong>
                        </td>
                        <td>{{ $p->nama_petugas }}</td>
                        <td>
                            @if($p->level == 'admin')
                                <span class="badge bg-danger">
                                    <i class="bi bi-shield-check"></i> Admin
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="bi bi-person"></i> Petugas
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('petugas.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('petugas.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus petugas ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-2 mb-0">Tidak ada data petugas</p>
                            <small>Klik tombol "Tambah Petugas" untuk menambahkan data</small>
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
    const petugasRows = Array.from(document.querySelectorAll('.petugas-row'));
    const searchInfo = document.getElementById('searchInfo');
    const resultCount = document.getElementById('resultCount');
    const totalCount = document.getElementById('totalCount');
    const noResultRow = document.getElementById('noResultRow');
    const petugasTable = document.getElementById('petugasTable');
    const emptyRow = document.getElementById('emptyRow');
    const pagination = document.getElementById('pagination');
    const showingStart = document.getElementById('showingStart');
    const showingEnd = document.getElementById('showingEnd');
    const showingTotal = document.getElementById('showingTotal');
    
    let currentPage = 1;
    let rowsPerPage = 10;
    let filteredRows = [...petugasRows];
    
    const totalData = petugasRows.length;
    totalCount.textContent = totalData;
    
    function updateTable() {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        
        petugasRows.forEach(row => row.style.display = 'none');
        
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
        
        filteredRows = petugasRows.filter(function(row) {
            const username = row.dataset.username;
            const nama = row.dataset.nama;
            const level = row.dataset.level;
            
            return username.includes(searchTerm) || 
                   nama.includes(searchTerm) || 
                   level.includes(searchTerm);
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
            petugasTable.style.display = 'none';
            pagination.innerHTML = '';
        } else {
            noResultRow.style.display = 'none';
            petugasTable.style.display = '';
            updateTable();
        }
    });
    updateTable();
});
</script>
@endsection