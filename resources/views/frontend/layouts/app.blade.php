<!doctype html>
<html class="no-js" lang="id" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', $prodi->name) — {{ $prodi->university }}</title>
    <meta name="author" content="{{ $prodi->short_name }}">
    <meta name="description" content="@yield('meta_description', $prodi->short_description)">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- OpenGraph & WhatsApp / Social Preview -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('meta_type', 'website')">
    <meta property="og:site_name" content="{{ $prodi->name }} — {{ $prodi->university }}">
    <meta property="og:title" content="@yield('title', $prodi->name)">
    <meta property="og:description" content="@yield('meta_description', $prodi->short_description)">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('meta_image', asset('assets/img/hero/ummi-campus.jpg'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $prodi->name)">
    <meta name="twitter:description" content="@yield('meta_description', $prodi->short_description)">
    <meta name="twitter:image" content="@yield('meta_image', asset('assets/img/hero/ummi-campus.jpg'))">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/prodi-layout.css') }}?v={{ filemtime(public_path('assets/css/prodi-layout.css')) }}">
    @stack('styles')
</head>

<body>
    <!-- Techie Cursor Follower -->
    <div class="cursor-follower" aria-hidden="true"></div>

    <!-- Preloader -->
    <div class="preloader">
        <button class="th-btn preloaderCls">Lewati Preloader</button>
        <div class="preloader-inner">
            <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="Teknik Informatika — Universitas Muhammadiyah Sukabumi" style="max-width: 96px; height: auto;">
            <span class="loader">
                TEKNIK INFORMATIKA
                <span class="loading-text">TEKNIK INFORMATIKA</span>
            </span>
            <span class="preloader-subtext">Universitas Muhammadiyah Sukabumi</span>
        </div>
    </div>

    <!-- Sidemenu -->
    <div class="sidemenu-wrapper">
        <div class="sidemenu-content">
            <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
            <div class="widget footer-widget">
                <div class="th-widget-about">
                    <div class="about-logo">
                        <a href="{{ route('home') }}" class="prodi-brand-lockup is-compact">
                            <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="Teknik Informatika UMMI" class="prodi-brand-img">
                            <span class="prodi-brand-text">
                                <span class="prodi-brand-title">TEKNIK INFORMATIKA</span>
                                <span class="prodi-brand-subtitle">Universitas Muhammadiyah Sukabumi</span>
                            </span>
                        </a>
                    </div>
                    <p class="about-text">{{ $prodi->short_description }}</p>
                    <div class="footer-info">
                        <a href="{{ route('contact.index') }}">
                            <span class="footer-info-icon"><i class="fa-solid fa-location-dot"></i></span> {{ $prodi->address }}, {{ $prodi->city }}
                        </a>
                        <a href="mailto:{{ $prodi->email }}">
                            <span class="footer-info-icon"><i class="fa-solid fa-envelope"></i></span> {{ $prodi->email }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="widget footer-widget">
                <h3 class="widget_title">Berita Terbaru</h3>
                <div class="recent-post-wrap">
                    @foreach ($sidemenuPosts as $sPost)
                        <div class="recent-post">
                            <div class="media-img">
                                <a href="{{ route('posts.show', $sPost->slug) }}"><img src="{{ $sPost->image_url }}" alt="{{ $sPost->title }}"></a>
                            </div>
                            <div class="media-body">
                                <h4 class="post-title">
                                    <a class="text-inherit" href="{{ route('posts.show', $sPost->slug) }}">{{ \Illuminate\Support\Str::limit($sPost->title, 48) }}</a>
                                </h4>
                                <div class="recent-post-meta">
                                    <a href="{{ route('posts.show', $sPost->slug) }}"><i class="far fa-calendar"></i>{{ optional($sPost->published_at)->format('d/m/Y') }}</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="widget footer-widget">
                <h3 class="widget_title">Jejaring Sosial</h3>
                <div class="th-social">
                    @if ($prodi->facebook_url)<a href="{{ $prodi->facebook_url }}" target="_blank"><i class="fab fa-facebook-f"></i></a>@endif
                    @if ($prodi->instagram_url)<a href="{{ $prodi->instagram_url }}" target="_blank"><i class="fab fa-instagram"></i></a>@endif
                    @if ($prodi->youtube_url)<a href="{{ $prodi->youtube_url }}" target="_blank"><i class="fab fa-youtube"></i></a>@endif
                    @if ($prodi->linkedin_url)<a href="{{ $prodi->linkedin_url }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>@endif
                </div>
            </div>
        </div>
    </div>

    <!-- Popup Search -->
    <div class="popup-search-box">
        <button class="searchClose"><i class="far fa-times"></i></button>
        <form action="{{ route('search') }}" method="GET">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari dosen, mata kuliah, berita, penelitian, atau berkas...">
            <button type="submit"><i class="fal fa-search"></i></button>
        </form>
    </div>

    <!-- Mobile Menu -->
    <div class="th-menu-wrapper">
        <div class="th-menu-area text-center">
            <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
            <div class="mobile-logo">
                <a href="{{ route('home') }}" class="prodi-brand-lockup is-compact">
                    <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="Teknik Informatika UMMI" class="prodi-brand-img">
                    <span class="prodi-brand-text">
                        <span class="prodi-brand-title">TEKNIK INFORMATIKA</span>
                        <span class="prodi-brand-subtitle">Universitas Muhammadiyah Sukabumi</span>
                    </span>
                </a>
            </div>
            <div class="th-mobile-menu">
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="menu-item-has-children">
                        <a href="{{ route('about') }}">Profil</a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('about') }}">Tentang &amp; Visi Misi</a></li>
                            <li><a href="{{ route('lecturers.index') }}">Dosen &amp; Tenaga Pendidik</a></li>
                            <li><a href="{{ route('organization') }}">Struktur Organisasi</a></li>
                            <li><a href="{{ route('facilities.index') }}">Fasilitas &amp; Laboratorium</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="{{ route('programs.index') }}">Akademik</a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('programs.index') }}">Konsentrasi &amp; Program</a></li>
                            <li><a href="{{ route('curriculum') }}">Kurikulum &amp; Mata Kuliah</a></li>
                            <li><a href="{{ route('alumni.index') }}">Alumni &amp; Testimoni</a></li>
                            <li><a href="{{ route('tuition.index') }}">Biaya &amp; Beasiswa</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('researches.index') }}">Penelitian</a></li>
                    <li><a href="{{ route('pengabdian.index') }}">Pengabdian</a></li>
                    <li class="menu-item-has-children">
                        <a href="{{ route('posts.index') }}">Informasi</a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('posts.index') }}">Berita &amp; Pengumuman</a></li>
                            <li><a href="{{ route('events.index') }}">Agenda Acara</a></li>
                            <li><a href="{{ route('faq.index') }}">FAQ</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('documents.index') }}">Berkas</a></li>
                    <li><a href="{{ route('contact.index') }}">Kontak</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Header Area -->
    <header class="th-header header-layout1">
        <div class="header-top">
            <div class="container th-container4">
                <div class="row justify-content-center justify-content-lg-between align-items-center gy-2">
                    <div class="col-auto d-none d-lg-block">
                        <div class="header-links">
                            <ul class="header-left-wrap">
                                <li><a href="{{ route('curriculum') }}">Kurikulum OBE</a></li>
                                <li><a href="{{ route('lecturers.index') }}">Dosen</a></li>
                                <li><a href="{{ route('alumni.index') }}">Alumni</a></li>
                                <li><a href="{{ route('documents.index', ['kategori' => 'akreditasi']) }}">Akreditasi: {{ $prodi->accreditation }}</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="header-links">
                            <ul class="header-right-wrap">
                                @auth
                                    <li>
                                        <i class="fa-solid fa-gauge-high"></i>
                                        <a href="{{ route('dashboard.index') }}">Dashboard Prodi</a>
                                    </li>
                                @else
                                    <li>
                                        <i class="fa-solid fa-user"></i>
                                        <a href="#login-form" class="popup-content">Login Portal</a>
                                    </li>
                                @endauth
                                <li><i class="fas fa-comments"></i><a href="{{ route('faq.index') }}">FAQ</a></li>
                                <li>
                                    <span class="d-inline-flex align-items-center gap-1 text-white" style="font-size: 13px;">
                                        <svg class="flag-icon" width="18" height="12" viewBox="0 0 3 2" xmlns="http://www.w3.org/2000/svg" aria-label="Indonesia">
                                            <rect width="3" height="1" fill="#E70011"/>
                                            <rect y="1" width="3" height="1" fill="#FFFFFF"/>
                                        </svg> ID
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-info d-none d-sm-block">
            <div class="container th-container2">
                <div class="row justify-content-between align-items-center">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="{{ route('home') }}" class="prodi-brand-lockup">
                                <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="Teknik Informatika UMMI" class="prodi-brand-img" />
                                <span class="prodi-brand-text">
                                    <span class="prodi-brand-title">TEKNIK INFORMATIKA</span>
                                    <span class="prodi-brand-subtitle">Universitas Muhammadiyah Sukabumi</span>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="header-info-right">
                            <div class="header-info-item">
                                <div class="header-info-icon"><i class="fa-solid fa-location-dot"></i></div>
                                <div class="header-info-content">
                                    <span class="header-info-text">Alamat Kampus</span>
                                    <h3 class="header-info-title"><a href="{{ route('contact.index') }}">{{ $prodi->address }}</a></h3>
                                </div>
                            </div>
                            <div class="header-info-item">
                                <div class="header-info-icon"><i class="fa-solid fa-envelope"></i></div>
                                <div class="header-info-content">
                                    <span class="header-info-text">Email Resmi</span>
                                    <h3 class="header-info-title"><a href="mailto:{{ $prodi->email }}">{{ $prodi->email }}</a></h3>
                                </div>
                            </div>
                            <div class="header-info-item">
                                <div class="header-info-icon"><i class="fa-solid fa-phone"></i></div>
                                <div class="header-info-content">
                                    <span class="header-info-text">Layanan Prodi</span>
                                    <h3 class="header-info-title"><a href="tel:{{ $prodi->phone }}">{{ $prodi->phone }}</a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sticky-wrapper">
            <!-- Main Menu Area -->
            <div class="menu-area">
                <div class="container th-container2">
                    <div class="menu-wrapp">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto">
                                <div class="header-left d-flex align-items-center">
                                    <div class="header-logo d-block d-sm-none">
                                        <a href="{{ route('home') }}" class="prodi-brand-lockup is-compact">
                                            <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="Teknik Informatika UMMI" class="prodi-brand-img" />
                                            <span class="prodi-brand-text">
                                                <span class="prodi-brand-title">TEKNIK INFORMATIKA</span>
                                                <span class="prodi-brand-subtitle">Universitas Muhammadiyah Sukabumi</span>
                                            </span>
                                        </a>
                                    </div>
                                    <div class="header-button d-none d-sm-block">
                                        <a href="http://pmb.ummi.ac.id/" target="_blank" rel="noopener" class="th-btn">
                                            Daftar PMB
                                            <img src="{{ asset('assets/img/icon/right-icon.svg') }}" class="th-arrow" alt="icon">
                                        </a>
                                    </div>
                                    <nav class="main-menu d-none d-xl-block">
                                        <ul>
                                            <li class="{{ request()->routeIs('home') ? 'active-nav' : '' }}">
                                                <a href="{{ route('home') }}">Beranda</a>
                                            </li>
                                            <li class="menu-item-has-children {{ request()->routeIs('about', 'lecturers.*', 'organization', 'facilities.*') ? 'active-nav' : '' }}">
                                                <a href="{{ route('about') }}">Profil</a>
                                                <ul class="sub-menu">
                                                    <li><a href="{{ route('about') }}">Tentang &amp; Visi Misi</a></li>
                                                    <li><a href="{{ route('lecturers.index') }}">Dosen &amp; Tenaga Pendidik</a></li>
                                                    <li><a href="{{ route('organization') }}">Struktur Organisasi</a></li>
                                                    <li><a href="{{ route('facilities.index') }}">Fasilitas &amp; Laboratorium</a></li>
                                                </ul>
                                            </li>
                                            <li class="menu-item-has-children {{ request()->routeIs('programs.*', 'curriculum', 'alumni.*', 'tuition.*') ? 'active-nav' : '' }}">
                                                <a href="{{ route('programs.index') }}">Akademik</a>
                                                <ul class="sub-menu">
                                                    <li><a href="{{ route('programs.index') }}">Konsentrasi &amp; Program</a></li>
                                                    <li><a href="{{ route('curriculum') }}">Kurikulum &amp; Silabus</a></li>
                                                    <li><a href="{{ route('lecturers.index') }}">Daftar Dosen</a></li>
                                                    <li><a href="{{ route('alumni.index') }}">Alumni &amp; Testimoni</a></li>
                                                    <li><a href="{{ route('tuition.index') }}">Biaya &amp; Beasiswa</a></li>
                                                </ul>
                                            </li>
                                            <li class="menu-item-has-children {{ request()->routeIs('researches.*') ? 'active-nav' : '' }}">
                                                <a href="{{ route('researches.index') }}">Penelitian</a>
                                                <ul class="sub-menu">
                                                    <li><a href="{{ route('researches.index') }}">Daftar Penelitian</a></li>
                                                    <li><a href="{{ route('researches.index', ['category' => 'Publikasi Jurnal Internasional']) }}">Publikasi &amp; Jurnal</a></li>
                                                </ul>
                                            </li>
                                            <li class="menu-item-has-children {{ request()->routeIs('pengabdian.*') ? 'active-nav' : '' }}">
                                                <a href="{{ route('pengabdian.index') }}">Pengabdian</a>
                                                <ul class="sub-menu">
                                                    <li><a href="{{ route('pengabdian.index') }}">Pengabdian Masyarakat (PkM)</a></li>
                                                    <li><a href="{{ route('events.index') }}">Semua Kegiatan</a></li>
                                                </ul>
                                            </li>
                                            <li class="menu-item-has-children {{ request()->routeIs('posts.*', 'events.*', 'faq.*') ? 'active-nav' : '' }}">
                                                <a href="{{ route('posts.index') }}">Informasi</a>
                                                <ul class="sub-menu">
                                                    <li><a href="{{ route('posts.index') }}">Berita &amp; Artikel</a></li>
                                                    <li><a href="{{ route('events.index', ['type' => 'agenda']) }}">Agenda Acara</a></li>
                                                    <li><a href="{{ route('faq.index') }}">Tanya Jawab (FAQ)</a></li>
                                                </ul>
                                            </li>
                                            <li class="menu-item-has-children {{ request()->routeIs('documents.*') ? 'active-nav' : '' }}">
                                                <a href="{{ route('documents.index') }}">Berkas</a>
                                                <ul class="sub-menu">
                                                    <li><a href="{{ route('documents.index', ['kategori' => 'pedoman']) }}">Pedoman Akademik</a></li>
                                                    <li><a href="{{ route('documents.index', ['kategori' => 'formulir']) }}">Formulir &amp; Dokumen</a></li>
                                                    <li><a href="{{ route('documents.index', ['kategori' => 'akreditasi']) }}">Dokumen SK &amp; Akreditasi</a></li>
                                                </ul>
                                            </li>
                                            <li class="{{ request()->routeIs('contact.*') ? 'active-nav' : '' }}">
                                                <a href="{{ route('contact.index') }}">Kontak</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

                            <div class="col-auto ms-lg-auto">
                                <div class="header-button">
                                    <form class="search-form" action="{{ route('search') }}" method="GET">
                                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari...">
                                        <button type="submit" aria-label="Cari"><i class="fa-light fa-magnifying-glass"></i></button>
                                    </form>
                                    <a href="#" class="icon-btn sideMenuToggler d-none d-xl-block" aria-label="Panel Informasi">
                                        <img src="{{ asset('assets/img/icon/grid2.svg') }}" alt="">
                                    </a>
                                    <button type="button" class="th-menu-toggle d-inline-block d-xl-none" aria-label="Menu Mobile">
                                        <i class="far fa-bars"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @if (session('success') || session('error') || $errors->any())
        <div class="container mt-4">
            @if (session('success'))
                <div class="alert alert-success d-flex align-items-center justify-content-between shadow-sm mb-0" role="alert">
                    <span><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error') || $errors->any())
                <div class="alert alert-danger d-flex align-items-center justify-content-between shadow-sm mb-0" role="alert">
                    <span><i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') ?: $errors->first() }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    @yield('content')

    <!-- Footer Area -->
    <footer class="footer-wrapper footer-default footer-overlay">
        <div class="footer-top">
            <div class="container">
                <div class="row gy-40 align-items-center justify-content-between">
                    <div class="col-xl-auto">
                        <div class="footer-logo z-index-common">
                            <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-3 text-decoration-none">
                                <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="Teknik Informatika UMMI" style="max-height: 52px; width: auto;">
                                <div class="text-white">
                                    <div class="fw-bold" style="font-size: 18px; line-height: 1.25;">{{ $prodi->name }}</div>
                                    <div style="font-size: 13px; opacity: 0.82;">{{ $prodi->faculty }} — {{ $prodi->university }}</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-auto">
                        <div class="client-group-wrap z-index-common">
                            <img src="{{ asset('assets/img/normal/client-group1.png') }}" alt="Sivitas">
                            <h4 class="title">Butuh informasi pendaftaran?
                                <a href="{{ route('contact.index') }}"><img src="{{ asset('assets/img/icon/chat2.svg') }}" alt=""> <span class="text-theme">Hubungi</span></a> kami
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="widget-area">
                <div class="row justify-content-between">
                    <div class="col-md-6 col-xl-auto">
                        <div class="widget footer-widget">
                            <div class="th-widget-about">
                                <h3 class="widget_title">Tentang {{ $prodi->short_name }}</h3>
                                <p class="about-text">{{ $prodi->short_description }}</p>
                                <div class="footer-info">
                                    <a href="{{ route('contact.index') }}">
                                        <span class="footer-info-icon"><i class="fa-solid fa-location-dot"></i></span> {{ $prodi->address }}, {{ $prodi->city }}
                                    </a>
                                    <a href="mailto:{{ $prodi->email }}">
                                        <span class="footer-info-icon"><i class="fa-solid fa-envelope"></i></span> {{ $prodi->email }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-auto">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Navigasi</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">
                                    <li><a href="{{ route('about') }}">Profil &amp; Visi Misi</a></li>
                                    <li><a href="{{ route('lecturers.index') }}">Dosen &amp; Struktural</a></li>
                                    <li><a href="{{ route('curriculum') }}">Kurikulum OBE</a></li>
                                    <li><a href="{{ route('researches.index') }}">Penelitian &amp; Jurnal</a></li>
                                    <li><a href="{{ route('pengabdian.index') }}">Pengabdian (PkM)</a></li>
                                    <li><a href="{{ route('documents.index') }}">Unduh Berkas &amp; SK</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-auto">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Konsentrasi Studi</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">
                                    @foreach ($navPrograms as $np)
                                        <li><a href="{{ route('programs.show', $np->slug) }}">{{ \Illuminate\Support\Str::limit($np->title, 28) }}</a></li>
                                    @endforeach
                                    <li><a href="{{ route('tuition.index') }}">Biaya &amp; Beasiswa</a></li>
                                    <li><a href="{{ route('login') }}">Portal Pengelola Prodi</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-auto">
                        <div class="widget th-widget-instagram footer-widget">
                            <h3 class="widget_title">Galeri Kampus</h3>
                            <div class="instagram-feeds">
                                @for ($i = 1; $i <= 9; $i++)
                                    <div class="insta-thumb">
                                        <img src="{{ asset("assets/img/widget/insta-feed-1-{$i}.jpg") }}" alt="Galeri {{ $i }}">
                                        <a href="{{ asset("assets/img/widget/insta-feed-1-{$i}.jpg") }}" class="insta-btn popup-image"><i class="fab fa-instagram"></i></a>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-wrap z-index-common">
            <div class="container">
                <div class="row justify-content-center gy-3 align-items-center">
                    <div class="col-lg-6">
                        <p class="copyright-text">
                            <i class="fal fa-copyright"></i> {{ date('Y') }} <a href="{{ route('home') }}">{{ $prodi->name }} — {{ $prodi->university }}</a>. Hak Cipta Dilindungi.
                        </p>
                    </div>
                    <div class="col-lg-6 text-lg-end text-center">
                        <div class="footer-links">
                            <ul>
                                <li><a href="{{ route('documents.index', ['kategori' => 'akreditasi']) }}">Akreditasi</a></li>
                                <li><a href="{{ route('faq.index') }}">FAQ</a></li>
                                <li><a href="{{ route('login') }}">Portal Admin</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll To Top -->
    <div class="scroll-top">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
        </svg>
    </div>

    <!-- Modal Login Portal Pengelola -->
    <div id="login-form" class="popup-login-register mfp-hide">
        <div class="p-2">
            <div class="text-center mb-4">
                <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="Teknik Informatika UMMI" style="max-height: 54px; width: auto;" class="mb-3">
                <h3 class="box-title mb-1">Portal Kontrol Prodi</h3>
                <p class="mb-0 text-secondary" style="font-size: 14px;">Masuk untuk mengelola data akademik, riset, berita, dan layanan Prodi TI UMMI.</p>
            </div>
            <div class="th-login-form">
                <form action="{{ route('login.attempt') }}" method="POST" class="login-form">
                    @csrf
                    <div class="row">
                        <div class="form-group col-12">
                            <label>Email Institusi</label>
                            <input type="email" class="form-control" name="email" placeholder="informatika@ummi.ac.id" required>
                        </div>
                        <div class="form-group col-12">
                            <label>Kata Sandi</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan kata sandi" required>
                        </div>
                        <div class="form-btn mb-20 col-12">
                            <button type="submit" class="th-btn btn-fw th-radius2">Masuk ke Dashboard</button>
                        </div>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('login') }}" style="font-size: 13.5px;">Buka Halaman Login Penuh &rarr;</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/vendor/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/SplitText.min.js') }}"></script>
    <script src="{{ asset('assets/js/lenis.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>
