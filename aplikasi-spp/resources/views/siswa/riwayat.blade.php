@extends('layouts.main')

@section('title', 'Riwayat Pembayaran')
@section('page-title', 'Riwayat Pembayaran')

@section('content')
<div class="card border-0 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card-body text-white py-4">
        <h3 class="mb-1">Riwayat Pembayaran 📋</h3>
        <p class="mb-0 opacity-75">{{ $siswa->nama }} - {{ $siswa->kelas->nama_kelas }}</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-clock-history"></i> Daftar Riwayat Pembayaran SPP
        </h6>
    </div>
    <div class="card-body">
        @if($pembayaran->count() > 0)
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
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Bayar</th>
                        <th>Bulan Dibayar</th>
                        <th>Tahun</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="riwayatTable">
                    @foreach($pembayaran as $index => $p)
                    <tr class="riwayat-row">
                        <td class="row-number">{{ $index + 1 }}</td>
                        <td>{{ date('d/m/Y', strtotime($p->tgl_bayar)) }}</td>
                        <td>{{ $p->bulan_dibayar }}</td>
                        <td>{{ $p->tahun_dibayar }}</td>
                        <td>Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                        <td><span class="badge bg-success">Lunas</span></td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="4" class="text-end">Total Pembayaran:</th>
                        <th colspan="2">Rp {{ number_format($pembayaran->sum('jumlah_bayar'), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <small class="text-muted">
                    Showing <strong id="showingStart">0</strong> to <strong id="showingEnd">0</strong> of <strong id="showingTotal">0</strong> entries
                </small>
            </div>
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
            </nav>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <h5 class="mt-3">Belum Ada Riwayat Pembayaran</h5>
            <p class="text-muted">Anda belum melakukan pembayaran SPP</p>
            <a href="{{ route('siswa.bayar') }}" class="btn btn-primary mt-2">
                <i class="bi bi-credit-card"></i> Bayar SPP Sekarang
            </a>
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const entriesPerPage = document.getElementById('entriesPerPage');
    const riwayatRows = Array.from(document.querySelectorAll('.riwayat-row'));
    const pagination = document.getElementById('pagination');
    const showingStart = document.getElementById('showingStart');
    const showingEnd = document.getElementById('showingEnd');
    const showingTotal = document.getElementById('showingTotal');
    
    let currentPage = 1;
    let rowsPerPage = 10;
    
    function updateTable() {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        
        riwayatRows.forEach(row => row.style.display = 'none');
        
        riwayatRows.forEach((row, index) => {
            if (index >= start && index < end) {
                row.style.display = '';
                const rowNumber = row.querySelector('.row-number');
                rowNumber.textContent = index + 1;
            }
        });
        
        showingStart.textContent = riwayatRows.length > 0 ? start + 1 : 0;
        showingEnd.textContent = Math.min(end, riwayatRows.length);
        showingTotal.textContent = riwayatRows.length;
        
        updatePagination();
    }
    
    function updatePagination() {
        const totalPages = Math.ceil(riwayatRows.length / rowsPerPage);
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
            const totalPages = Math.ceil(riwayatRows.length / rowsPerPage);
            if (page >= 1 && page <= totalPages) {
                currentPage = page;
                updateTable();
            }
        }
    });
    
    if (entriesPerPage) {
        entriesPerPage.addEventListener('change', function() {
            rowsPerPage = parseInt(this.value);
            currentPage = 1;
            updateTable();
        });
    }
    
    if (riwayatRows.length > 0) {
        updateTable();
    }
});
</script>
@endsection
