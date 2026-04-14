<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard — LPK MITRA SAURI</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
    <link rel="icon" href="{{ asset('asset/msuri.png') }}" type="image/png">
    @vite('resources/css/dashboard.css')
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>

<body>

    <!-- ═══ SIDEBAR ═══ -->
    <nav id="sidebar">
        <div class="sidebar-brand">
            <span class="badge-lpk">LPK</span>
            <h5>MITRA SAURI</h5>
            <p>Panel Admin Pelatihan</p>
        </div>

        <div class="sidebar-nav mt-2">
            <div class="nav-section-label">Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="{{ route('categories.index') }}"
                class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i> Kategori Program
            </a>
            <a href="{{ route('galleries.index') }}"
                class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i> Gallery
            </a>
            <a href="{{ route('articles.index') }}"
                class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i> Artikel
            </a>

            <div class="nav-section-label">Manajemen</div>
            <a href="#" class="nav-link"><i class="bi bi-person-badge-fill"></i> Instruktur</a>
            <a href="#" class="nav-link"><i class="bi bi-file-earmark-text-fill"></i> Sertifikasi</a>
            <a href="#" class="nav-link"><i class="bi bi-briefcase-fill"></i> Penempatan Kerja</a>
            <a href="#" class="nav-link"><i class="bi bi-cash-stack"></i> Keuangan</a>

            <div class="nav-section-label">Sistem</div>
            <a href="#" class="nav-link"><i class="bi bi-bar-chart-fill"></i> Laporan</a>
            <a href="#" class="nav-link"><i class="bi bi-gear-fill"></i> Pengaturan</a>
        </div>

        <div class="sidebar-footer">
            <div class="user-card" style="position: relative;">

                <div class="user-avatar">A</div>

                <div class="user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                </div>

                <!-- ICON -->
                <i class="bi bi-three-dots-vertical ms-auto" id="userMenuBtn"
                    style="color:rgba(255,255,255,.3);cursor:pointer;"></i>

                <!-- DROPDOWN -->
                <div class="user-dropdown" id="userDropdown">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </nav>


    <!-- ═══ MAIN ═══ -->
    <div id="main">
        <!-- TOPBAR -->
        <div class="topbar mb-3">
            <div class="topbar-left">
                <h6>Selamat Datang</h6>
                <p>
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} · LPK MITRA SAURI Medan
                </p>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn d-lg-none"
                    onclick="document.getElementById('sidebar').classList.toggle('open')">
                    <i class="bi bi-list"></i>
                </button>

                <div class="topbar-btn">
                    <i class="bi bi-envelope"></i>
                </div>
                <div class="user-avatar"
                    style="background:var(--brand-primary);cursor:pointer;width:38px;height:38px;font-size:13px;">A
                </div>
            </div>
        </div>
        @yield('content')

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    {{-- TinyMCE CDN --}}
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const btn = document.getElementById('userMenuBtn');
            const dropdown = document.getElementById('userDropdown');

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('show');
            });

            // klik luar → close
            document.addEventListener('click', function() {
                dropdown.classList.remove('show');
            });

        });

        $(document).ready(function() {
            $('#categoryTable').DataTable({
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                }
            });
        });

        // Sidebar toggle for mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth < 992 && !sidebar.contains(e.target) && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
            }
        });
    </script>
    @yield('scripts')
</body>

</html>
