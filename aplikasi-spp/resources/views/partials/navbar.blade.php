 <!-- Navbar -->
                <nav class="navbar navbar-custom navbar-expand-lg px-4 py-3">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h4" style="padding-left: 2.5rem;" id="pageTitle">@yield('page-title', 'Dashboard')</span>
                        <div class="ms-auto d-flex align-items-center">
                            @if(session('petugas'))
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle me-2"></i>
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-1">
                                    <strong>{{ session('petugas')->nama_petugas }}</strong>
                                    @if(session('petugas')->level == 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @else
                                        <span class="badge bg-success">Petugas</span>
                                    @endif
                                </div>
                            </div>
                            @elseif(session('siswa'))
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle me-2"></i>
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-1">
                                    <strong>{{ session('siswa')->nama }}</strong>
                                    <span class="badge bg-primary">Siswa</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </nav>