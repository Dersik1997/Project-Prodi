<!doctype html>
<html lang="id" data-bs-theme="light" data-bs-theme-radius="1.5">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Panel Kontrol {{ $prodi->short_name }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tabler v1.6.1 Core, Themes & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.6.1/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.6.1/dist/css/tabler-themes.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <!-- FontAwesome (compatibility for inner views) & Dashboard Layer -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}?v={{ filemtime(public_path('assets/css/dashboard.css')) }}">
    @stack('styles')

    <!-- Zero-FOUC Tabler Theme Initialization -->
    <script>
        (function () {
            var scheme = localStorage.getItem('tiUmmiTablerScheme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', scheme === 'dark' ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme-radius', '1.5');
            document.documentElement.style.setProperty('--tblr-primary', '#1976D2');
            document.documentElement.style.setProperty('--tblr-primary-rgb', '25, 118, 210');
        })();
    </script>
</head>
<body class="adm-body layout-fluid">
    @php $authUser = auth()->user(); @endphp

    <div class="page">
        <!-- Top Horizontal Header (Tabler Style) -->
        <header class="navbar navbar-expand-md d-print-none adm-tabler-top">
            <div class="container-xl">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                        aria-controls="navbar-menu" aria-expanded="false" aria-label="Buka navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3 m-0">
                    <a href="{{ route('dashboard.index') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                        <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="TI UMMI" style="width: 38px; height: 38px; object-fit: contain;">
                        <div class="d-flex flex-column lh-1 text-start">
                            <span class="fw-bold text-primary" style="font-family: 'Outfit', sans-serif; font-size: 16px; letter-spacing: 0.01em;">
                                TEKNIK <span class="text-body">INFORMATIKA</span>
                            </span>
                            <span class="text-secondary mt-1" style="font-size: 11px; font-weight: 500;">
                                Panel Admin Website Prodi TI UMMI
                            </span>
                        </div>
                    </a>
                </h1>

                <div class="navbar-nav flex-row order-md-last align-items-center gap-2">
                    <div class="nav-item dropdown d-none d-md-block">
                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="ti ti-plus me-1"></i> Buat Cepat
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 13px; min-width: 210px;">
                            <li><a class="dropdown-item py-2" href="{{ route('dashboard.posts.create') }}"><i class="ti ti-news me-2 text-primary"></i>Berita &amp; Pengumuman</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('dashboard.events.create') }}"><i class="ti ti-calendar-plus me-2 text-primary"></i>Agenda / Kegiatan PkM</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('dashboard.researches.create') }}"><i class="ti ti-microscope me-2 text-primary"></i>Publikasi Penelitian</a></li>
                            @if ($authUser->canManageSecretariat())
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard.lecturers.create') }}"><i class="ti ti-user-plus me-2 text-primary"></i>Data Dosen Baru</a></li>
                            @endif
                            <li><a class="dropdown-item py-2" href="{{ route('dashboard.documents.create') }}"><i class="ti ti-file-upload me-2 text-primary"></i>Unggah Berkas / SK</a></li>
                        </ul>
                    </div>

                    <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost-secondary btn-sm d-none d-sm-inline-flex align-items-center gap-1" title="Buka halaman depan website">
                        <i class="ti ti-external-link"></i>
                        <span>Lihat Website</span>
                    </a>

                    <button type="button" class="nav-link px-2 text-reset" id="btnQuickThemeToggle" title="Beralih Mode Gelap/Terang" aria-label="Beralih Mode Gelap/Terang">
                        <i class="ti ti-moon fs-2" id="quickThemeIcon"></i>
                    </button>

                    <div class="nav-item dropdown">
                        <button class="nav-link px-2 position-relative border-0 bg-transparent" type="button" id="admNotifToggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" title="Riwayat Notifikasi Sesi" aria-label="Notifikasi">
                            <i class="ti ti-bell fs-2"></i>
                            <span class="badge bg-warning badge-pill adm-notif-dot" id="admNotifDot"></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end adm-notif-menu">
                            <div class="adm-notif-head">
                                <span class="fw-bold" style="font-size: 12.5px;">Aktivitas &amp; Notifikasi</span>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size: 11.5px;" onclick="clearNotifHistory()">Bersihkan</button>
                            </div>
                            <div class="adm-notif-list" id="admNotifList">
                                <div class="p-3 text-center text-muted" style="font-size: 12.5px;">Belum ada notifikasi pada sesi ini.</div>
                            </div>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0 ps-1" data-bs-toggle="dropdown" aria-label="Menu Pengguna">
                            <span class="avatar avatar-sm rounded-circle text-white fw-bold" style="background: linear-gradient(135deg, #0D47A1, #2196f3);">
                                {{ auth()->user()->initials }}
                            </span>
                            <div class="d-none d-xl-block ps-2 text-start">
                                <div class="fw-semibold" style="font-size: 13px;">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 22) }}</div>
                                <div class="mt-1 small text-secondary" style="font-size: 11px;">{{ auth()->user()->role_label }}</div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow shadow-sm" style="font-size: 13px; min-width: 225px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold">{{ auth()->user()->name }}</div>
                                <div class="text-muted" style="font-size: 11.5px;">{{ auth()->user()->email }}</div>
                            </li>
                            <li><a class="dropdown-item py-2" href="{{ route('dashboard.account.edit') }}"><i class="ti ti-user-cog me-2 text-primary"></i>Pengaturan Akun Saya</a></li>
                            @if ($authUser->canManageGovernance())
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard.profile.edit') }}"><i class="ti ti-building me-2 text-primary"></i>Pengaturan Profil Prodi</a></li>
                            @endif
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger fw-semibold">
                                        <i class="ti ti-logout me-2"></i>Keluar Sesi
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <!-- Second Horizontal Navigation Bar (Tabler Style) -->
        <header class="navbar-expand-md adm-tabler-nav">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar">
                    <div class="container-xl">
                        <ul class="navbar-nav">
                            <li class="nav-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('dashboard.index') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-layout-dashboard"></i></span>
                                    <span class="nav-link-title">Dashboard</span>
                                </a>
                            </li>

                            @if ($authUser->canManageSecretariat())
                                <li class="nav-item dropdown {{ request()->routeIs('dashboard.profile.*', 'dashboard.sliders.*', 'dashboard.facilities.*') ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#nav-profil" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-building"></i></span>
                                        <span class="nav-link-title">Profil &amp; Kampus</span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @if ($authUser->canManageGovernance())
                                            <a class="dropdown-item {{ request()->routeIs('dashboard.profile.*') ? 'active' : '' }}" href="{{ route('dashboard.profile.edit') }}">
                                                <i class="ti ti-id me-2"></i>Identitas &amp; Visi Misi
                                            </a>
                                        @endif
                                        <a class="dropdown-item {{ request()->routeIs('dashboard.sliders.*') ? 'active' : '' }}" href="{{ route('dashboard.sliders.index') }}">
                                            <i class="ti ti-slideshow me-2"></i>Hero Slider Beranda
                                        </a>
                                        <a class="dropdown-item {{ request()->routeIs('dashboard.facilities.*') ? 'active' : '' }}" href="{{ route('dashboard.facilities.index') }}">
                                            <i class="ti ti-device-desktop me-2"></i>Fasilitas &amp; Lab
                                        </a>
                                    </div>
                                </li>
                            @endif

                            <li class="nav-item dropdown {{ request()->routeIs('dashboard.lecturers.*', 'dashboard.programs.*', 'dashboard.curriculums.*', 'dashboard.tuitions.*', 'dashboard.alumni.*') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#nav-akademik" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-school"></i></span>
                                    <span class="nav-link-title">Akademik &amp; SDM</span>
                                </a>
                                <div class="dropdown-menu">
                                    @if ($authUser->canManageSecretariat())
                                        <a class="dropdown-item {{ request()->routeIs('dashboard.lecturers.*') ? 'active' : '' }}" href="{{ route('dashboard.lecturers.index') }}">
                                            <i class="ti ti-users me-2"></i>Dosen &amp; Struktural
                                        </a>
                                        <a class="dropdown-item {{ request()->routeIs('dashboard.programs.*') ? 'active' : '' }}" href="{{ route('dashboard.programs.index') }}">
                                            <i class="ti ti-certificate me-2"></i>Konsentrasi &amp; Program
                                        </a>
                                    @endif
                                    <a class="dropdown-item {{ request()->routeIs('dashboard.curriculums.*') ? 'active' : '' }}" href="{{ route('dashboard.curriculums.index') }}">
                                        <i class="ti ti-books me-2"></i>Kurikulum &amp; MK
                                    </a>
                                    @if ($authUser->canManageSecretariat())
                                        <a class="dropdown-item {{ request()->routeIs('dashboard.tuitions.*') ? 'active' : '' }}" href="{{ route('dashboard.tuitions.index') }}">
                                            <i class="ti ti-award me-2"></i>Biaya &amp; Beasiswa
                                        </a>
                                        <a class="dropdown-item {{ request()->routeIs('dashboard.alumni.*') ? 'active' : '' }}" href="{{ route('dashboard.alumni.index') }}">
                                            <i class="ti ti-user-check me-2"></i>Alumni &amp; Testimoni
                                        </a>
                                    @endif
                                </div>
                            </li>

                            <li class="nav-item dropdown {{ request()->routeIs('dashboard.researches.*', 'dashboard.events.*', 'dashboard.posts.*') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#nav-tridharma" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-microscope"></i></span>
                                    <span class="nav-link-title">Tridharma &amp; Berita</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item {{ request()->routeIs('dashboard.researches.*') ? 'active' : '' }}" href="{{ route('dashboard.researches.index') }}">
                                        <i class="ti ti-flask me-2"></i>Penelitian &amp; Jurnal
                                    </a>
                                    <a class="dropdown-item {{ request()->routeIs('dashboard.events.*') ? 'active' : '' }}" href="{{ route('dashboard.events.index') }}">
                                        <i class="ti ti-calendar-event me-2"></i>Pengabdian &amp; Agenda
                                    </a>
                                    <a class="dropdown-item {{ request()->routeIs('dashboard.posts.*') ? 'active' : '' }}" href="{{ route('dashboard.posts.index') }}">
                                        <i class="ti ti-news me-2"></i>Berita &amp; Artikel
                                    </a>
                                </div>
                            </li>

                            <li class="nav-item dropdown {{ request()->routeIs('dashboard.documents.*', 'dashboard.faqs.*', 'dashboard.messages.*', 'dashboard.admissions.*') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#nav-layanan" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-folder"></i></span>
                                    <span class="nav-link-title">Berkas &amp; Layanan</span>
                                    @if (($unreadMessagesCount + $newAdmissionsCount) > 0)
                                        <span class="badge bg-primary text-white ms-2">{{ $unreadMessagesCount + $newAdmissionsCount }}</span>
                                    @endif
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item {{ request()->routeIs('dashboard.documents.*') ? 'active' : '' }}" href="{{ route('dashboard.documents.index') }}">
                                        <i class="ti ti-file-certificate me-2"></i>Berkas &amp; Akreditasi
                                    </a>
                                    @if ($authUser->canManageSecretariat())
                                        <a class="dropdown-item {{ request()->routeIs('dashboard.faqs.*') ? 'active' : '' }}" href="{{ route('dashboard.faqs.index') }}">
                                            <i class="ti ti-help-circle me-2"></i>Tanya Jawab (FAQ)
                                        </a>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center {{ request()->routeIs('dashboard.messages.*') ? 'active' : '' }}" href="{{ route('dashboard.messages.index') }}">
                                            <span><i class="ti ti-inbox me-2"></i>Kotak Masuk Kontak</span>
                                            @if ($unreadMessagesCount > 0)
                                                <span class="badge bg-primary text-white ms-2">{{ $unreadMessagesCount }}</span>
                                            @endif
                                        </a>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center {{ request()->routeIs('dashboard.admissions.*') ? 'active' : '' }}" href="{{ route('dashboard.admissions.index') }}">
                                            <span><i class="ti ti-message-question me-2"></i>Pertanyaan Calon Mahasiswa</span>
                                            @if ($newAdmissionsCount > 0)
                                                <span class="badge bg-warning text-dark ms-2">{{ $newAdmissionsCount }}</span>
                                            @endif
                                        </a>
                                    @endif
                                </div>
                            </li>

                            @if ($authUser->canManageGovernance())
                                <li class="nav-item dropdown {{ request()->routeIs('dashboard.users.*', 'dashboard.activities.*') ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#nav-sistem" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-settings"></i></span>
                                        <span class="nav-link-title">Sistem</span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @if ($authUser->isSuperAdmin())
                                            <a class="dropdown-item {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}" href="{{ route('dashboard.users.index') }}">
                                                <i class="ti ti-users-group me-2"></i>Pengguna &amp; Akses
                                            </a>
                                        @endif
                                        <a class="dropdown-item {{ request()->routeIs('dashboard.activities.*') ? 'active' : '' }}" href="{{ route('dashboard.activities.index') }}">
                                            <i class="ti ti-history me-2"></i>Log Aktivitas
                                        </a>
                                    </div>
                                </li>
                            @endif
                        </ul>

                        <div class="my-2 my-md-0 flex-grow-1 flex-md-grow-0 order-first order-md-last d-none d-lg-flex align-items-center gap-2 ms-md-auto">
                            <span class="badge bg-warning-lt text-warning-emphasis px-2 py-1">
                                <i class="ti ti-award me-1"></i>Akreditasi {{ $prodi->accreditation }}
                            </span>
                            <span class="text-secondary small">Kode {{ $prodi->code }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <div class="page-body">
                <div class="container-xl">
                    <ol class="adm-breadcrumb mb-3">
                        <li><a href="{{ route('dashboard.index') }}"><i class="ti ti-home me-1"></i>Panel Prodi</a></li>
                        @hasSection('breadcrumb')
                            <li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
                            @yield('breadcrumb')
                        @endif
                    </ol>

                    <noscript>
                        @if (session('success'))
                            <div class="adm-alert adm-alert-success">
                                <span><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</span>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="adm-alert adm-alert-error">
                                <span><i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}</span>
                            </div>
                        @endif
                    </noscript>

                    @if ($errors->any())
                        <div class="adm-alert adm-alert-error">
                            <div>
                                <strong><i class="fa-solid fa-triangle-exclamation me-1"></i> Periksa kembali isian formulir:</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close btn-sm align-self-start" onclick="this.parentElement.remove()" aria-label="Tutup"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0 small text-secondary">
                                <li class="list-inline-item"><a href="{{ route('home') }}" target="_blank" class="link-secondary">Beranda Publik</a></li>
                                <li class="list-inline-item"><a href="{{ route('dashboard.account.edit') }}" class="link-secondary">Akun Saya</a></li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0 small text-secondary">
                                <li class="list-inline-item">&copy; {{ date('Y') }} {{ $prodi->name }} — {{ $prodi->university }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Floating Toast Notification Stack -->
    <div class="adm-toast-stack" id="admToastStack" aria-live="polite" aria-atomic="false"></div>

    <!-- Modal Konfirmasi Hapus Bersih -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                <div class="modal-body p-4 text-center">
                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: #FDECEE; color: #C52233; font-size: 20px;">
                        <i class="ti ti-trash"></i>
                    </div>
                    <h5 class="fw-bold mb-1" style="font-size: 16px;">Hapus Data Ini?</h5>
                    <p class="text-secondary mb-3" style="font-size: 13px;" id="deleteItemLabel">Tindakan ini akan menghapus data secara permanen dari sistem.</p>
                    <form id="confirmDeleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger btn-sm flex-fill justify-content-center" id="confirmDeleteSubmitBtn">
                                <i class="ti ti-trash me-1"></i> Ya, Hapus
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.6.1/dist/js/tabler.min.js"></script>
    <script>
        if (typeof window.bootstrap === 'undefined' && typeof window.tabler !== 'undefined' && window.tabler.bootstrap) {
            window.bootstrap = window.tabler.bootstrap;
        }

        // Quick Dark / Light Theme Toggle
        (function () {
            var btn = document.getElementById('btnQuickThemeToggle');
            var icon = document.getElementById('quickThemeIcon');
            function syncIcon() {
                if (!icon) return;
                var isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                icon.className = isDark ? 'ti ti-sun fs-2 text-white' : 'ti ti-moon fs-2';
            }
            syncIcon();
            if (btn) {
                btn.addEventListener('click', function () {
                    var current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
                    var next = current === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-bs-theme', next);
                    localStorage.setItem('tiUmmiTablerScheme', next);
                    syncIcon();
                });
            }
        })();

        function confirmDelete(actionUrl, label) {
            const form = document.getElementById('confirmDeleteForm');
            const submitBtn = document.getElementById('confirmDeleteSubmitBtn');
            form.action = actionUrl;
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('is-submitting');
                submitBtn.innerHTML = '<i class="ti ti-trash me-1"></i> Ya, Hapus';
            }
            document.getElementById('deleteItemLabel').textContent = label
                ? 'Anda akan menghapus "' + label + '" secara permanen dari sistem.'
                : 'Tindakan ini akan menghapus data secara permanen dan tidak dapat dibatalkan.';
            const bsModal = (window.bootstrap && window.bootstrap.Modal) ? window.bootstrap.Modal : null;
            if (bsModal) {
                bsModal.getOrCreateInstance(document.getElementById('confirmDeleteModal')).show();
            }
        }

        /* ======================================================================
           SIM-PRODI Action Feedback: Toast System, Session History & File Chips
           ====================================================================== */
        const NOTIF_STORAGE_KEY = 'ti_ummi_adm_notifs_v1';

        function getFileIconClass(ext) {
            const clean = String(ext || '').toUpperCase();
            if (clean === 'PDF') return 'fa-regular fa-file-pdf';
            if (clean === 'DOC' || clean === 'DOCX') return 'fa-regular fa-file-word';
            if (clean === 'XLS' || clean === 'XLSX') return 'fa-regular fa-file-excel';
            if (clean === 'ZIP' || clean === 'RAR') return 'fa-regular fa-file-zipper';
            if (['JPG', 'JPEG', 'PNG', 'WEBP', 'GIF', 'SVG'].indexOf(clean) !== -1) return 'fa-regular fa-image';
            return 'fa-regular fa-file-lines';
        }

        function formatFileSize(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(2).replace(/\.00$/, '') + ' MB';
            if (bytes >= 1024) return Math.round(bytes / 1024) + ' KB';
            return Math.max(bytes, 1) + ' B';
        }

        function resolveToastPreset(action, message, hasFiles) {
            const msg = String(message || '').toLowerCase();
            let kind = action || '';

            if (!kind) {
                if (hasFiles || /diunggah|unggah/.test(msg)) kind = 'upload';
                else if (/dihapus/.test(msg)) kind = 'delete';
                else if (/diperbarui|disimpan/.test(msg)) kind = 'update';
                else if (/ditambahkan/.test(msg)) kind = 'create';
                else if (/selamat datang/.test(msg)) kind = 'login';
                else kind = 'create';
            } else if (hasFiles && (kind === 'create' || kind === 'update')) {
                kind = 'upload';
            }

            const presets = {
                upload: { cls: 'toast-upload', icon: 'fa-solid fa-cloud-arrow-up', title: 'Berkas & Data Tersimpan', dot: 'dot-upload' },
                create: { cls: 'toast-create', icon: 'fa-solid fa-circle-check', title: 'Data Baru Tersimpan', dot: '' },
                update: { cls: 'toast-update', icon: 'fa-regular fa-pen-to-square', title: 'Perubahan Disimpan', dot: '' },
                delete: { cls: 'toast-delete', icon: 'fa-regular fa-trash-can', title: 'Data Berhasil Dihapus', dot: 'dot-delete' },
                login:  { cls: 'toast-login',  icon: 'fa-solid fa-circle-check', title: 'Sesi Portal Aktif', dot: '' },
                error:  { cls: 'toast-error',  icon: 'fa-solid fa-triangle-exclamation', title: 'Tindakan Tidak Dapat Diproses', dot: 'dot-error' }
            };

            return presets[kind] || presets.create;
        }

        function loadNotifHistory() {
            try {
                const raw = sessionStorage.getItem(NOTIF_STORAGE_KEY);
                return raw ? JSON.parse(raw) : [];
            } catch (e) {
                return [];
            }
        }

        function renderNotifHistory(markUnread) {
            const listEl = document.getElementById('admNotifList');
            const dotEl = document.getElementById('admNotifDot');
            if (!listEl) return;

            const items = loadNotifHistory();
            if (dotEl && markUnread && items.length > 0) {
                dotEl.classList.add('active');
            }

            listEl.innerHTML = '';
            if (items.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'p-3 text-center text-muted';
                empty.style.fontSize = '12.5px';
                empty.textContent = 'Belum ada notifikasi pada sesi ini.';
                listEl.appendChild(empty);
                if (dotEl) dotEl.classList.remove('active');
                return;
            }

            items.forEach(function (item) {
                const row = document.createElement('div');
                row.className = 'adm-notif-item';

                const dot = document.createElement('span');
                dot.className = 'adm-notif-item-dot ' + (item.dot || '');

                const body = document.createElement('div');
                body.className = 'flex-grow-1 min-w-0';

                const head = document.createElement('div');
                head.className = 'd-flex align-items-center justify-content-between gap-2';

                const title = document.createElement('span');
                title.className = 'fw-bold';
                title.style.color = 'var(--adm-navy)';
                title.textContent = item.title;

                const time = document.createElement('span');
                time.className = 'text-muted tabular-nums';
                time.style.fontSize = '11px';
                time.textContent = item.time;

                head.appendChild(title);
                head.appendChild(time);

                const msg = document.createElement('div');
                msg.className = 'text-secondary mt-1';
                msg.style.lineHeight = '1.4';
                msg.textContent = (item.module ? '[' + item.module + '] ' : '') + item.message;

                body.appendChild(head);
                body.appendChild(msg);
                row.appendChild(dot);
                row.appendChild(body);
                listEl.appendChild(row);
            });
        }

        function pushNotifHistory(entry) {
            try {
                const items = loadNotifHistory();
                const now = new Date();
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                items.unshift({
                    title: entry.title,
                    module: entry.module || '',
                    message: entry.message,
                    dot: entry.dot || '',
                    time: hh + ':' + mm
                });
                sessionStorage.setItem(NOTIF_STORAGE_KEY, JSON.stringify(items.slice(0, 12)));
                renderNotifHistory(true);
            } catch (e) {
                // ignore storage quota errors
            }
        }

        function clearNotifHistory() {
            try {
                sessionStorage.removeItem(NOTIF_STORAGE_KEY);
            } catch (e) {}
            renderNotifHistory(false);
        }

        const notifToggle = document.getElementById('admNotifToggle');
        if (notifToggle) {
            notifToggle.addEventListener('click', function () {
                const dotEl = document.getElementById('admNotifDot');
                if (dotEl) dotEl.classList.remove('active');
            });
        }

        window.admToast = function (opts) {
            const stack = document.getElementById('admToastStack');
            if (!stack || !opts || !opts.message) return;

            const files = Array.isArray(opts.files) ? opts.files : [];
            const preset = resolveToastPreset(opts.action, opts.message, files.length > 0);
            const duration = typeof opts.duration === 'number' ? opts.duration : 5600;
            const titleText = opts.title || preset.title;

            const toast = document.createElement('div');
            toast.className = 'adm-toast ' + preset.cls;
            toast.setAttribute('role', 'status');
            toast.style.setProperty('--toast-duration', duration + 'ms');

            const body = document.createElement('div');
            body.className = 'adm-toast-body';

            const iconWrap = document.createElement('div');
            iconWrap.className = 'adm-toast-icon';
            iconWrap.innerHTML = '<i class="' + preset.icon + '"></i>';

            const main = document.createElement('div');
            main.className = 'adm-toast-main';

            const head = document.createElement('div');
            head.className = 'adm-toast-head';

            const titleEl = document.createElement('span');
            titleEl.className = 'adm-toast-title';
            titleEl.textContent = titleText;
            head.appendChild(titleEl);

            if (opts.module) {
                const modEl = document.createElement('span');
                modEl.className = 'adm-toast-module';
                modEl.textContent = opts.module;
                head.appendChild(modEl);
            }

            const msgEl = document.createElement('p');
            msgEl.className = 'adm-toast-msg';
            msgEl.textContent = opts.message;

            main.appendChild(head);
            main.appendChild(msgEl);

            if (files.length > 0) {
                const filesWrap = document.createElement('div');
                filesWrap.className = 'adm-toast-files';
                files.forEach(function (f) {
                    const chip = document.createElement('div');
                    chip.className = 'adm-toast-file';
                    const ic = document.createElement('i');
                    ic.className = getFileIconClass(f.extension);
                    const fn = document.createElement('span');
                    fn.className = 'adm-toast-file-name';
                    fn.textContent = f.name;
                    const fm = document.createElement('span');
                    fm.className = 'adm-toast-file-meta';
                    fm.textContent = '• ' + (f.extension || 'FILE') + (f.size ? ' (' + f.size + ')' : '');
                    chip.appendChild(ic);
                    chip.appendChild(fn);
                    chip.appendChild(fm);
                    filesWrap.appendChild(chip);
                });
                main.appendChild(filesWrap);
            }

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'adm-toast-close';
            closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
            closeBtn.innerHTML = '<i class="fa-solid fa-xmark"></i>';

            body.appendChild(iconWrap);
            body.appendChild(main);
            body.appendChild(closeBtn);
            toast.appendChild(body);

            if (duration > 0) {
                const prog = document.createElement('div');
                prog.className = 'adm-toast-progress';
                const bar = document.createElement('div');
                bar.className = 'adm-toast-progress-bar';
                prog.appendChild(bar);
                toast.appendChild(prog);
            }

            stack.appendChild(toast);

            let dismissed = false;
            let remaining = duration;
            let timerId = null;
            let startedAt = performance.now();

            function dismissToast() {
                if (dismissed) return;
                dismissed = true;
                if (timerId) clearTimeout(timerId);
                toast.classList.add('is-leaving');
                setTimeout(function () {
                    if (toast.parentNode) toast.parentNode.removeChild(toast);
                }, 220);
            }

            closeBtn.addEventListener('click', dismissToast);

            if (duration > 0) {
                timerId = setTimeout(dismissToast, remaining);
                toast.addEventListener('mouseenter', function () {
                    if (timerId) {
                        clearTimeout(timerId);
                        remaining -= (performance.now() - startedAt);
                    }
                });
                toast.addEventListener('mouseleave', function () {
                    startedAt = performance.now();
                    timerId = setTimeout(dismissToast, Math.max(remaining, 1200));
                });
            }

            if (opts.recordHistory !== false) {
                const fileNote = files.length > 0 ? ' (' + files.map(function (f) { return f.name; }).join(', ') + ')' : '';
                pushNotifHistory({
                    title: titleText,
                    module: opts.module || '',
                    message: opts.message + fileNote,
                    dot: preset.dot
                });
            }
        };

        renderNotifHistory(false);

        // Trigger Server Flash Notifications (Create, Edit, Delete, Upload, Error, Validation)
        (function () {
            const flashSuccess = @json(session('success'));
            const flashError = @json(session('error'));
            const activityMeta = @json(session('activity_feedback'));
            const uploadedFiles = @json(session('uploaded_files', []));
            const validationErrorCount = {{ $errors->count() }};

            if (flashSuccess) {
                window.admToast({
                    action: activityMeta && activityMeta.action ? activityMeta.action : '',
                    module: activityMeta && activityMeta.module ? activityMeta.module : '',
                    message: flashSuccess,
                    files: uploadedFiles,
                    duration: uploadedFiles && uploadedFiles.length > 0 ? 6500 : 5400
                });
            }

            if (flashError) {
                window.admToast({
                    action: 'error',
                    title: 'Tindakan Ditolak',
                    message: flashError,
                    duration: 6500
                });
            }

            if (validationErrorCount > 0) {
                window.admToast({
                    action: 'error',
                    title: 'Validasi Formulir Gagal',
                    message: 'Terdapat ' + validationErrorCount + ' isian yang perlu diperbaiki sebelum data dapat disimpan.',
                    duration: 6500,
                    recordHistory: false
                });
            }
        })();

        // Drag-and-Drop Upload Zone + Instant File Selection Chip + Max-Size Validation
        document.querySelectorAll('input[type="file"]').forEach(function (input) {
            const previewTargetId = input.dataset.previewTarget;
            const previewImg = previewTargetId ? document.getElementById(previewTargetId) : null;
            const originalPreviewSrc = previewImg ? previewImg.getAttribute('src') : null;
            const originalPreviewDisplay = previewImg ? previewImg.style.display : '';

            function getMaxBytesForInput(el) {
                const name = el.name || '';
                if (name === 'document_file') return 10 * 1024 * 1024;
                if (name === 'rps_upload') return 5 * 1024 * 1024;
                if (name === 'avatar' || name === 'avatar_file') return 2 * 1024 * 1024;
                if (name === 'image_file' && window.location.pathname.indexOf('/sliders') !== -1) return 4 * 1024 * 1024;
                return 3 * 1024 * 1024;
            }

            // Automatically wrap file input inside a Drag-and-Drop Dropzone
            const maxLabelForHint = formatFileSize(getMaxBytesForInput(input));
            const acceptAttr = (input.getAttribute('accept') || '').toLowerCase();
            const formatHint = acceptAttr.indexOf('image') !== -1
                ? 'JPG, PNG, WEBP (Maks ' + maxLabelForHint + ')'
                : (acceptAttr ? acceptAttr.replace(/\./g, '').toUpperCase().replace(/,/g, ', ') + ' (Maks ' + maxLabelForHint + ')' : 'Maks ' + maxLabelForHint);

            const dropzone = document.createElement('div');
            dropzone.className = 'adm-dropzone';
            dropzone.innerHTML =
                '<div class="adm-dropzone-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>' +
                '<div class="adm-dropzone-title">Seret &amp; lepas berkas ke sini, atau <span>pilih dari perangkat</span></div>' +
                '<div class="adm-dropzone-hint">' + formatHint + '</div>';

            input.parentNode.insertBefore(dropzone, input);
            dropzone.appendChild(input);

            ['dragenter', 'dragover'].forEach(function (evtName) {
                dropzone.addEventListener(evtName, function (ev) {
                    ev.preventDefault();
                    dropzone.classList.add('is-dragover');
                });
            });
            ['dragleave', 'drop'].forEach(function (evtName) {
                dropzone.addEventListener(evtName, function (ev) {
                    ev.preventDefault();
                    dropzone.classList.remove('is-dragover');
                });
            });
            dropzone.addEventListener('drop', function (ev) {
                if (ev.dataTransfer && ev.dataTransfer.files && ev.dataTransfer.files.length > 0) {
                    try {
                        input.files = ev.dataTransfer.files;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    } catch (err) {}
                }
            });

            function clearPreviewBadge() {
                if (!previewImg) return;
                const box = previewImg.closest('.adm-preview-box');
                if (!box) return;
                const oldBadge = box.querySelector('.adm-preview-badge');
                if (oldBadge) oldBadge.remove();
            }

            input.addEventListener('change', function (e) {
                const existingChip = dropzone.parentElement.querySelector('.adm-upload-chip');
                if (existingChip) existingChip.remove();
                clearPreviewBadge();

                const file = e.target.files && e.target.files[0];
                if (!file) {
                    if (previewImg && originalPreviewSrc !== null) {
                        previewImg.src = originalPreviewSrc;
                        previewImg.style.display = originalPreviewDisplay;
                    }
                    return;
                }

                const maxBytes = getMaxBytesForInput(input);
                const ext = (file.name.split('.').pop() || 'FILE').toUpperCase();
                const sizeLabel = formatFileSize(file.size);

                const chip = document.createElement('div');
                chip.className = 'adm-upload-chip';

                if (file.size > maxBytes) {
                    const maxLabel = formatFileSize(maxBytes);
                    chip.classList.add('is-invalid-file');
                    chip.innerHTML =
                        '<div class="adm-upload-chip-info">' +
                            '<span class="adm-upload-chip-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>' +
                            '<div class="adm-upload-chip-text">' +
                                '<span class="adm-upload-chip-name"></span>' +
                                '<span class="adm-upload-chip-meta text-danger fw-semibold">Ukuran ' + sizeLabel + ' melebihi batas maksimal ' + maxLabel + '</span>' +
                            '</div>' +
                        '</div>';
                    chip.querySelector('.adm-upload-chip-name').textContent = file.name;
                    input.value = '';
                    dropzone.insertAdjacentElement('afterend', chip);

                    window.admToast({
                        action: 'error',
                        title: 'Ukuran Berkas Terlalu Besar',
                        message: 'Berkas "' + file.name + '" (' + sizeLabel + ') melebihi batas maksimal ' + maxLabel + '.',
                        duration: 5500,
                        recordHistory: false
                    });
                    return;
                }

                chip.innerHTML =
                    '<div class="adm-upload-chip-info">' +
                        '<span class="adm-upload-chip-icon"><i class="' + getFileIconClass(ext) + '"></i></span>' +
                        '<div class="adm-upload-chip-text">' +
                            '<span class="adm-upload-chip-name"></span>' +
                            '<span class="adm-upload-chip-meta">' + ext + ' &bull; ' + sizeLabel + ' &bull; <strong style="color: var(--adm-emerald);">Siap Diunggah</strong></span>' +
                        '</div>' +
                    '</div>' +
                    '<button type="button" class="adm-upload-chip-clear" title="Batalkan pilihan berkas">Batal</button>';

                chip.querySelector('.adm-upload-chip-name').textContent = file.name;
                chip.querySelector('.adm-upload-chip-clear').addEventListener('click', function () {
                    input.value = '';
                    chip.remove();
                    clearPreviewBadge();
                    if (previewImg) {
                        if (originalPreviewSrc) {
                            previewImg.src = originalPreviewSrc;
                            previewImg.style.display = originalPreviewDisplay;
                        } else {
                            previewImg.style.display = 'none';
                        }
                    }
                });

                dropzone.insertAdjacentElement('afterend', chip);

                if (previewImg && file.type.indexOf('image/') === 0) {
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        previewImg.src = ev.target.result;
                        previewImg.style.display = 'inline-block';
                        const box = previewImg.closest('.adm-preview-box');
                        if (box && !box.querySelector('.adm-preview-badge')) {
                            const badge = document.createElement('span');
                            badge.className = 'adm-preview-badge';
                            badge.textContent = 'PRATINJAU BARU';
                            box.appendChild(badge);
                        }
                    };
                    reader.readAsDataURL(file);
                }

                window.admToast({
                    action: 'upload',
                    title: 'Berkas Siap Diunggah',
                    message: 'Klik tombol Simpan pada formulir untuk mengunggah berkas ini ke server.',
                    files: [{ name: file.name, extension: ext, size: sizeLabel }],
                    duration: 4000,
                    recordHistory: false
                });
            });
        });

        // Editorial Rich Text Editor (Zero-CDN, Offline-Ready for Academic Content)
        document.querySelectorAll('textarea[data-richtext]').forEach(function (textarea) {
            const rawInitial = textarea.value || '';
            const hasHtml = /<(p|h[2-5]|ul|ol|li|strong|b|em|i|u|blockquote|a|br|table)\b/i.test(rawInitial);
            const initialHtml = rawInitial.trim() === ''
                ? '<p><br></p>'
                : (hasHtml
                    ? rawInitial
                    : rawInitial.trim().split(/\r?\n\r?\n+/).map(function (para) {
                        const escaped = para.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\r?\n/g, '<br>');
                        return '<p>' + escaped + '</p>';
                    }).join(''));

            const wrap = document.createElement('div');
            wrap.className = 'adm-rte-wrap';

            const toolbar = document.createElement('div');
            toolbar.className = 'adm-rte-toolbar';

            const buttons = [
                { cmd: 'formatBlock', val: 'H3', label: 'H3', title: 'Subjudul Bagian' },
                { cmd: 'formatBlock', val: 'P', label: 'P', title: 'Paragraf Normal' },
                { sep: true },
                { cmd: 'bold', icon: 'fa-solid fa-bold', title: 'Tebal (Bold)' },
                { cmd: 'italic', icon: 'fa-solid fa-italic', title: 'Miring (Italic)' },
                { cmd: 'underline', icon: 'fa-solid fa-underline', title: 'Garis Bawah' },
                { sep: true },
                { cmd: 'insertUnorderedList', icon: 'fa-solid fa-list-ul', title: 'Daftar Poin' },
                { cmd: 'insertOrderedList', icon: 'fa-solid fa-list-ol', title: 'Daftar Nomor' },
                { cmd: 'formatBlock', val: 'BLOCKQUOTE', icon: 'fa-solid fa-quote-left', title: 'Kutipan Sorotan' },
                { sep: true },
                { cmd: 'createLink', icon: 'fa-solid fa-link', title: 'Sisipkan Tautan' },
                { cmd: 'removeFormat', icon: 'fa-solid fa-eraser', title: 'Bersihkan Format' }
            ];

            const editor = document.createElement('div');
            editor.className = 'adm-rte-editor';
            editor.contentEditable = 'true';
            editor.innerHTML = initialHtml;

            const foot = document.createElement('div');
            foot.className = 'adm-rte-foot';
            const wordCountEl = document.createElement('span');
            wordCountEl.className = 'tabular-nums';
            const modeBtn = document.createElement('button');
            modeBtn.type = 'button';
            modeBtn.className = 'btn btn-link btn-sm p-0 text-decoration-none';
            modeBtn.style.fontSize = '11.5px';
            modeBtn.style.color = 'var(--adm-blue)';
            modeBtn.textContent = 'Mode Kode HTML';
            foot.appendChild(wordCountEl);
            foot.appendChild(modeBtn);

            let sourceMode = false;

            function syncToTextarea() {
                if (!sourceMode) {
                    const cleanText = (editor.innerText || '').trim();
                    textarea.value = cleanText === '' ? '' : editor.innerHTML.trim();
                }
                const words = ( (sourceMode ? textarea.value.replace(/<[^>]+>/g, ' ') : editor.innerText) || '' )
                    .trim().split(/\s+/).filter(Boolean).length;
                wordCountEl.textContent = words + ' kata';
            }

            buttons.forEach(function (b) {
                if (b.sep) {
                    const s = document.createElement('span');
                    s.className = 'adm-rte-sep';
                    toolbar.appendChild(s);
                    return;
                }
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'adm-rte-btn';
                btn.title = b.title;
                btn.innerHTML = b.icon ? '<i class="' + b.icon + '"></i>' : b.label;
                btn.addEventListener('mousedown', function (ev) { ev.preventDefault(); });
                btn.addEventListener('click', function () {
                    if (sourceMode) return;
                    editor.focus();
                    if (b.cmd === 'createLink') {
                        const url = window.prompt('Masukkan URL tautan (https://, http://, mailto:, atau /path):', 'https://');
                        if (url && url !== 'https://' && /^(https?:\/\/|mailto:|tel:|\/(?!\/)|#)/i.test(url.trim())) {
                            document.execCommand('createLink', false, url.trim());
                        }
                    } else {
                        document.execCommand(b.cmd, false, b.val || null);
                    }
                    syncToTextarea();
                });
                toolbar.appendChild(btn);
            });

            modeBtn.addEventListener('click', function () {
                sourceMode = !sourceMode;
                if (sourceMode) {
                    syncToTextarea();
                    editor.style.display = 'none';
                    textarea.style.display = 'block';
                    textarea.style.border = 'none';
                    textarea.style.borderRadius = '0';
                    modeBtn.textContent = 'Kembali ke Editor Visual';
                } else {
                    editor.innerHTML = textarea.value || '<p><br></p>';
                    textarea.style.display = 'none';
                    editor.style.display = 'block';
                    modeBtn.textContent = 'Mode Kode HTML';
                    syncToTextarea();
                }
            });

            editor.addEventListener('input', syncToTextarea);
            editor.addEventListener('blur', syncToTextarea);
            textarea.addEventListener('input', syncToTextarea);

            textarea.parentNode.insertBefore(wrap, textarea);
            wrap.appendChild(toolbar);
            wrap.appendChild(editor);
            wrap.appendChild(textarea);
            wrap.appendChild(foot);
            textarea.style.display = 'none';
            if (textarea.hasAttribute('required')) {
                textarea.removeAttribute('required');
                textarea.dataset.wasRequired = '1';
            }
            syncToTextarea();

            const parentForm = textarea.closest('form');
            if (parentForm) {
                parentForm.addEventListener('submit', function (ev) {
                    syncToTextarea();
                    if (textarea.dataset.wasRequired === '1' && textarea.value.trim() === '') {
                        ev.preventDefault();
                        editor.focus();
                        window.admToast({
                            action: 'error',
                            title: 'Isi Konten Wajib Diisi',
                            message: 'Mohon lengkapi bagian naskah/deskripsi utama terlebih dahulu.',
                            duration: 4500,
                            recordHistory: false
                        });
                    }
                });
            }
        });

        // Tactile Submit, Upload & Delete Progress Feedback on POST/PUT/DELETE Forms
        document.querySelectorAll('form').forEach(function (form) {
            if ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET') return;
            if (form.getAttribute('action') && form.getAttribute('action').indexOf('/logout') !== -1) return;

            form.addEventListener('submit', function () {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (!submitBtn || submitBtn.classList.contains('is-submitting')) return;

                const hasSelectedFile = Array.from(form.querySelectorAll('input[type="file"]')).some(function (inp) {
                    return inp.files && inp.files.length > 0;
                });
                const methodInput = form.querySelector('input[name="_method"]');
                const spoofing = methodInput ? methodInput.value.toUpperCase() : 'POST';

                submitBtn.classList.add('is-submitting');
                submitBtn.disabled = true;

                if (spoofing === 'DELETE') {
                    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Menghapus...';
                } else if (hasSelectedFile) {
                    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Mengunggah &amp; Menyimpan...';
                } else if (spoofing === 'PUT' || spoofing === 'PATCH') {
                    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Menyimpan Perubahan...';
                } else {
                    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Menyimpan Data...';
                }
            });
        });

        // Smooth count-up animation for KPI numbers
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('.adm-kpi-value').forEach(function (el) {
                const firstNode = el.firstChild;
                if (!firstNode || firstNode.nodeType !== Node.TEXT_NODE) return;
                const raw = firstNode.textContent.trim();
                const target = parseInt(raw.replace(/[^\d]/g, ''), 10);
                if (!target || target <= 0) return;

                const duration = 650;
                const start = performance.now();
                const hasTrailingSpace = /\s$/.test(firstNode.textContent);

                function tick(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.round(eased * target);
                    firstNode.textContent = current.toLocaleString('id-ID') + (hasTrailingSpace ? ' ' : '');
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        firstNode.textContent = raw + (hasTrailingSpace ? ' ' : '');
                    }
                }
                requestAnimationFrame(tick);
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
