<!-- Desktop Sidebar -->
<div class="sidebar d-none d-lg-block" id="desktopSidebar">
    <!-- Toggle Button -->
    <button class="btn btn-sm position-absolute" id="sidebarToggle" style="top: 10px; right: 10px; background: rgba(255,255,255,0.2); color: white; border: none; border-radius: 4px;">
        <i class="bi bi-chevron-left"></i>
    </button>
    
    <div class="p-4">
        <div class="logo-container">
            <div class="logo">
                <i class="bi bi-cash-coin"></i>
            </div>
        </div>
        <div class="brand-text">
            <h4 class="text-white mb-0">SPP Baknus 666</h4>
            <small class="text-white-50">Sistem Pembayaran SPP</small>
        </div>
    </div>
            
    <nav class="nav flex-column mt-4">
        <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a>
        
        @if(session('petugas') && session('petugas')->level == 'admin')
        <a class="nav-link {{ request()->is('petugas*') ? 'active' : '' }}" href="{{ route('petugas.index') }}">
            <i class="bi bi-person-badge"></i> <span>Petugas</span>
        </a>
        <a class="nav-link {{ request()->is('kelas*') ? 'active' : '' }}" href="{{ route('kelas.index') }}">
            <i class="bi bi-door-open"></i> <span>Kelas</span>
        </a>
        <a class="nav-link {{ request()->is('spp*') ? 'active' : '' }}" href="{{ route('spp.index') }}">
            <i class="bi bi-cash-coin"></i> <span>SPP</span>
        </a>
        <a class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">
            <i class="bi bi-people"></i> <span>Siswa</span>
        </a>
        @endif
        
        @if(session('siswa'))
        <a class="nav-link {{ request()->is('siswa/bayar') ? 'active' : '' }}" href="{{ route('siswa.bayar') }}">
            <i class="bi bi-credit-card"></i> <span>Bayar SPP</span>
        </a>
        <a class="nav-link {{ request()->is('siswa/riwayat') ? 'active' : '' }}" href="{{ route('siswa.riwayat') }}">
            <i class="bi bi-clock-history"></i> <span>Riwayat Pembayaran</span>
        </a>
        @endif
        
        @if(session('petugas'))
        <a class="nav-link {{ request()->is('pembayaran*') ? 'active' : '' }}" href="{{ route('pembayaran.index') }}">
            <i class="bi bi-credit-card"></i> <span>Pembayaran</span>
        </a>
        <a class="nav-link {{ request()->is('tanggungan') && !request()->is('tanggungan/detail-siswa') ? 'active' : '' }}" href="{{ route('tanggungan.index') }}">
            <i class="bi bi-exclamation-triangle"></i> <span>Tanggungan</span>
        </a>
        <a class="nav-link {{ request()->is('tanggungan/detail-siswa') ? 'active' : '' }}" href="{{ route('tanggungan.detail-siswa') }}">
            <i class="bi bi-person-lines-fill"></i> <span>Detail Tanggungan</span>
        </a>
        <hr class="text-white-50 mx-3">
        <a class="nav-link {{ request()->is('laporan/pembayaran') ? 'active' : '' }}" href="{{ route('laporan.pembayaran') }}">
            <i class="bi bi-file-earmark-text"></i> <span>Lap. Pembayaran</span>
        </a>
        <a class="nav-link {{ request()->is('laporan/rekap-spp') ? 'active' : '' }}" href="{{ route('laporan.rekap-spp') }}">
            <i class="bi bi-file-earmark-spreadsheet"></i> <span>Rekap SPP</span>
        </a>
        @endif
        <hr class="text-white-50 mx-3">
        <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin logout?')">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent text-start w-100">
                <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
            </button>
        </form>
    </nav>
</div>

<!-- Mobile Sidebar (Offcanvas) -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header sidebar-mobile">
        <div class="w-100">
            <div class="logo-container">
                <div class="logo">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
            <div class="brand-text">
                <h5 class="text-white mb-0">SPP Baknus 666</h5>
                <small class="text-white-50">Sistem Pembayaran SPP</small>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body sidebar-mobile p-0">
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            
            @if(session('petugas') && session('petugas')->level == 'admin')
            <a class="nav-link {{ request()->is('petugas*') ? 'active' : '' }}" href="{{ route('petugas.index') }}">
                <i class="bi bi-person-badge"></i> Petugas
            </a>
            <a class="nav-link {{ request()->is('kelas*') ? 'active' : '' }}" href="{{ route('kelas.index') }}">
                <i class="bi bi-door-open"></i> Kelas
            </a>
            <a class="nav-link {{ request()->is('spp*') ? 'active' : '' }}" href="{{ route('spp.index') }}">
                <i class="bi bi-cash-coin"></i> SPP
            </a>
            <a class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">
                <i class="bi bi-people"></i> Siswa
            </a>
            @endif
            
            @if(session('siswa'))
            <a class="nav-link {{ request()->is('siswa/bayar') ? 'active' : '' }}" href="{{ route('siswa.bayar') }}">
                <i class="bi bi-credit-card"></i> Bayar SPP
            </a>
            <a class="nav-link {{ request()->is('siswa/riwayat') ? 'active' : '' }}" href="{{ route('siswa.riwayat') }}">
                <i class="bi bi-clock-history"></i> Riwayat Pembayaran
            </a>
            @endif
            
            @if(session('petugas'))
            <a class="nav-link {{ request()->is('pembayaran*') ? 'active' : '' }}" href="{{ route('pembayaran.index') }}">
                <i class="bi bi-credit-card"></i> Pembayaran
            </a>
            <a class="nav-link {{ request()->is('tanggungan') && !request()->is('tanggungan/detail-siswa') ? 'active' : '' }}" href="{{ route('tanggungan.index') }}">
                <i class="bi bi-exclamation-triangle"></i> Tanggungan
            </a>
            <a class="nav-link {{ request()->is('tanggungan/detail-siswa') ? 'active' : '' }}" href="{{ route('tanggungan.detail-siswa') }}">
                <i class="bi bi-person-lines-fill"></i> Detail Tanggungan
            </a>
            <hr class="text-white-50 mx-3">
            <div class="px-3 py-2">
                <small class="text-white-50 text-uppercase">Laporan</small>
            </div>
            <a class="nav-link {{ request()->is('laporan/pembayaran') ? 'active' : '' }}" href="{{ route('laporan.pembayaran') }}">
                <i class="bi bi-file-earmark-text"></i> Lap. Pembayaran
            </a>
            <a class="nav-link {{ request()->is('laporan/rekap-spp') ? 'active' : '' }}" href="{{ route('laporan.rekap-spp') }}">
                <i class="bi bi-file-earmark-spreadsheet"></i> Rekap SPP
            </a>
            @endif
            <hr class="text-white-50 mx-3">
            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin logout?')">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent text-start w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </nav>
    </div>
</div>