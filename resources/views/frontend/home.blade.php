@extends('frontend.layouts.app')

@section('title', 'Beranda — ' . $prodi->name)

@section('content')
    <!-- Hero Slider Dinamis -->
    <div class="th-hero-wrapper hero-1" id="hero">
        <div class="swiper th-slider" id="heroSlide" data-slider-options='{"effect":"fade"}'>
            <div class="swiper-wrapper">
                @forelse ($slides as $slide)
                    <div class="swiper-slide">
                        <div class="hero-inner">
                            <div class="th-hero-bg" data-bg-src="{{ $slide->background_url }}"></div>
                            <div class="container th-container2">
                                <div class="row gy-60 align-items-center">
                                    <div class="col-xxl-6 col-xl-8 col-lg-9">
                                        <div class="hero-style1">
                                            <div class="hero-text-wrap">
                                                <h1 class="hero-title text-white" data-ani="slideinup" data-ani-delay="0.3s">
                                                    {{ $slide->title }}
                                                </h1>
                                                <p class="hero-text text-white" data-ani="slideinup" data-ani-delay="0.5s">
                                                    {{ $slide->description }}
                                                </p>
                                                <div class="btn-wrap justify-content-center justify-content-lg-start" data-ani="slideinup" data-ani-delay="0.8s">
                                                    @if ($slide->primary_button_text)
                                                        <a href="{{ url($slide->primary_button_url ?: '/profil') }}" class="th-btn white-hover th-icon">{{ $slide->primary_button_text }}</a>
                                                    @endif
                                                    @if ($slide->secondary_button_text)
                                                        <a href="{{ url($slide->secondary_button_url ?: '/berita') }}" class="th-btn style-border1 th-icon white-hover">{{ $slide->secondary_button_text }}</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @if ($slide->video_url)
                                        <div class="col-xxl-6 col-xl-4 col-lg-3">
                                            <div class="hero-video text-center ms-xl-5 ps-xl-5" data-ani="fadeinright" data-ani-delay="0.9s">
                                                <a href="{{ $slide->video_url }}" class="video-play-btn popup-video">
                                                    <i class="fa-sharp fa-solid fa-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide">
                        <div class="hero-inner">
                            <div class="th-hero-bg" data-bg-src="{{ asset('assets/img/hero/ummi-campus.jpg') }}"></div>
                            <div class="container th-container2">
                                <div class="row gy-60 align-items-center">
                                    <div class="col-xxl-6 col-xl-8 col-lg-9">
                                        <div class="hero-style1">
                                            <div class="hero-text-wrap">
                                                <h1 class="hero-title text-white" data-ani="slideinup" data-ani-delay="0.3s">
                                                    Selamat Datang di {{ $prodi->name }}
                                                </h1>
                                                <p class="hero-text text-white" data-ani="slideinup" data-ani-delay="0.5s">
                                                    {{ $prodi->tagline }}
                                                </p>
                                                <div class="btn-wrap justify-content-center justify-content-lg-start" data-ani="slideinup" data-ani-delay="0.8s">
                                                    <a href="{{ route('about') }}" class="th-btn white-hover th-icon">Profil Prodi</a>
                                                    <a href="{{ route('programs.index') }}" class="th-btn style-border1 th-icon white-hover">Program Studi</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-xl-4 col-lg-3">
                                        <div class="hero-video text-center ms-xl-5 ps-xl-5" data-ani="fadeinright" data-ani-delay="0.9s">
                                            <a href="{{ $prodi->youtube_profile_url ?: 'https://www.youtube.com/watch?v=EZfLOSQ8hW8' }}" class="video-play-btn popup-video">
                                                <i class="fa-sharp fa-solid fa-play"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="slider-pagination"></div>
        </div>
    </div>

    <!-- 4 Pilar Keunggulan Prodi -->
    <div class="feature-sec-1 position-relative overflow-hidden space-bottom">
        <div class="about-shep-2 shape-mockup d-none d-xxl-block" data-top="19%" data-left="0%">
            <img src="{{ asset('assets/img/shape/feature-shep-home-1.png') }}" alt="shape">
        </div>
        <div class="container th-container2">
            <div class="row gx-10 gy-10">
                <div class="col-xl-3 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".2s">
                        <div class="box-icon"><img src="{{ asset('assets/img/icon/feature-icon1-1.svg') }}" alt="icon"></div>
                        <h3 class="box-title">Kurikulum OBE</h3>
                        <p class="box-text style2">Kurikulum Outcome-Based Education selaras standar industri &amp; sertifikasi BNSP.</p>
                        <a href="{{ route('curriculum') }}" class="th-btn style-border2 th-icon">Lihat Kurikulum</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".4s">
                        <div class="box-icon"><img src="{{ asset('assets/img/icon/feature-icon1-2.svg') }}" alt="icon"></div>
                        <h3 class="box-title">Riset &amp; Inovasi</h3>
                        <p class="box-text style2">Kolaborasi penelitian aktif dosen &amp; mahasiswa pada jurnal SINTA serta Scopus.</p>
                        <a href="{{ route('researches.index') }}" class="th-btn style-border2 th-icon">Jelajahi Riset</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".6s">
                        <div class="box-icon"><img src="{{ asset('assets/img/icon/feature-icon1-3.svg') }}" alt="icon"></div>
                        <h3 class="box-title">Lab Komputasi</h3>
                        <p class="box-text style2">Fasilitas laboratorium RPL, AI &amp; Data Science, serta Jaringan &amp; IoT modern.</p>
                        <a href="{{ route('facilities.index') }}" class="th-btn style-border2 th-icon">Fasilitas Lab</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".8s">
                        <div class="box-icon"><img src="{{ asset('assets/img/icon/feature-icon1-4.svg') }}" alt="icon"></div>
                        <h3 class="box-title">Tekno-Religi</h3>
                        <p class="box-text style2">Pembentukan engineer kompeten, beretika profesi, dan berakhlak Islami.</p>
                        <a href="{{ route('about') }}" class="th-btn style-border2 th-icon">Profil Prodi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tentang Prodi -->
    <div class="about1-area position-relative overflow-hidden space-bottom" id="about-sec">
        <div class="about-shep-2 shape-mockup d-none d-xxl-block" data-bottom="0%" data-right="0%">
            <img src="{{ asset('assets/img/shape/feature-shep-2-home-1.png') }}" alt="shape">
        </div>
        <span class="about-shape-right shape-mockup jump-reverse" data-right="3%" data-top="2%"><img src="{{ asset('assets/img/shape/ab-shape1-2.png') }}" alt=""></span>
        <div class="container">
            <div class="about-wrap1 position-relative z-index-2">
                <div class="row gy-60 align-items-center justify-content-center">
                    <div class="col-xl-6">
                        <div class="img-box1">
                            <div class="img1 text-center text-sm-start wow fadeInLeft" data-wow-delay=".2s">
                                <img src="{{ asset('assets/img/about/home-1-about-thumb1-1.jpg') }}" alt="About">
                            </div>
                            <div class="img2 wow fadeInUp" data-wow-delay=".3s">
                                <div class="position-relative">
                                    <img class="mb-25" src="{{ asset('assets/img/about/home-1-about-thumb1-2.jpg') }}" alt="About">
                                </div>
                                <div class="position-relative wow fadeInUp" data-wow-delay=".3s">
                                    <img src="{{ asset('assets/img/about/home-1-about-thumb1-3.jpg') }}" alt="About">
                                </div>
                            </div>
                            <div class="about-wrapp">
                                <div class="discount-wrapp">
                                    <div class="logo"><img src="{{ asset('assets/img/logo-ummi-sm.png') }}" alt="UMMI" style="max-width: 56px;"></div>
                                    <div class="discount-tag">
                                        <span class="discount-anime">* EST {{ $prodi->established_year }} * AKREDITASI {{ strtoupper($prodi->accreditation) }} *</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about-content ms-xxl-4 ps-xxl-2 ms-xl-2">
                            <div class="title-area">
                                <span class="sub-title text-anim">PROFIL PROGRAM STUDI</span>
                                <h2 class="sec-title text-anim2">{{ $prodi->about_title }}</h2>
                                <p class="sec-text mt-25 mb-0 wow fadeInUp" data-wow-delay=".2s">
                                    {{ \Illuminate\Support\Str::limit($prodi->about_description, 320) }}
                                </p>
                            </div>
                            <div class="about-feature-box">
                                <div class="about-feature wow fadeInUp" data-wow-delay=".3s">
                                    <span class="box-icon"><img src="{{ asset('assets/img/icon/ab-users.svg') }}" alt="icon"></span>
                                    <div class="box-content">
                                        <h3 class="box-title">Akreditasi {{ $prodi->accreditation }}</h3>
                                        <p class="box-text">{{ $prodi->accreditation_number ?: 'Terakreditasi resmi LAM INFOKOM dengan penjaminan mutu berkelanjutan.' }}</p>
                                    </div>
                                </div>
                                <div class="about-feature wow fadeInUp" data-wow-delay=".4s">
                                    <span class="box-icon"><img src="{{ asset('assets/img/icon/ab-message.svg') }}" alt="icon"></span>
                                    <div class="box-content">
                                        <h3 class="box-title">Visi Keilmuan Unggul</h3>
                                        <p class="box-text">{{ \Illuminate\Support\Str::limit($prodi->vision, 145) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="btn-wrap wow fadeInUp" data-wow-delay=".5s">
                                <a href="{{ route('about') }}" class="th-btn th-icon">Selengkapnya Tentang Prodi</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <span class="about-shape-left shape-mockup movingX d-none d-xxl-block" data-bottom="0%" data-left="2%"><img src="{{ asset('assets/img/shape/ab-shape1-1.png') }}" alt=""></span>
    </div>

    <!-- Counter Statistik Nyata -->
    <div class="counter-area1 overflow-hidden">
        <div class="container th-container2">
            <div class="counter-wrap1">
                <div class="counter-card wow fadeInUp" data-wow-delay=".2s">
                    <div class="box-icon"><img src="{{ asset('assets/img/icon/counter-icon1-4.svg') }}" alt="icon"></div>
                    <div class="media-body">
                        <h3 class="box-number"><span class="counter-number">{{ $prodi->stat_students }}</span>+</h3>
                        <p class="box-text">Mahasiswa Aktif</p>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="counter-card wow fadeInUp" data-wow-delay=".4s">
                    <div class="box-icon"><img src="{{ asset('assets/img/icon/counter-icon1-2.svg') }}" alt="icon"></div>
                    <div class="media-body">
                        <h3 class="box-number"><span class="counter-number">{{ max($prodi->stat_lecturers, $lecturersCount) }}</span></h3>
                        <p class="box-text">Dosen &amp; Tenaga Pendidik</p>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="counter-card wow fadeInUp" data-wow-delay=".6s">
                    <div class="box-icon"><img src="{{ asset('assets/img/icon/counter-icon1-3.svg') }}" alt="icon"></div>
                    <div class="media-body">
                        <h3 class="box-number"><span class="counter-number">{{ $prodi->stat_alumni }}</span>+</h3>
                        <p class="box-text">Jejaring Alumni</p>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="counter-card wow fadeInUp" data-wow-delay=".7s">
                    <div class="box-icon"><img src="{{ asset('assets/img/icon/counter-icon1-1.svg') }}" alt="icon"></div>
                    <div class="media-body">
                        <h3 class="box-number"><span class="counter-number">{{ $prodi->stat_partners }}</span>+</h3>
                        <p class="box-text">Mitra Industri &amp; Riset</p>
                    </div>
                </div>
                <div class="divider"></div>
            </div>
        </div>
    </div>

    <!-- Bidang Konsentrasi & Program Akademik -->
    <section class="academic1-area space overflow-hidden" id="program-sec">
        <div class="container">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-9 col-12">
                    <div class="title-area text-center text-lg-start mb-75">
                        <span class="sub-title text-anim">AKADEMIK &amp; PEMINATAN</span>
                        <h2 class="sec-title text-anim2">Bidang Konsentrasi Unggulan Teknik Informatika</h2>
                    </div>
                </div>
                <div class="col-auto align-self-end">
                    <div class="sec-btn wow fadeInUp" data-wow-delay=".3s">
                        <a href="{{ route('programs.index') }}" class="th-btn style-border1 th-icon">Semua Program</a>
                    </div>
                </div>
            </div>
            <div class="academic-wrapp">
                <div class="slider-area">
                    <div class="swiper th-slider has-shadow" id="academicSlider2" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"1"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"},"1400":{"slidesPerView":"3", "spaceBetween": "24"}},"autoHeight": "true", "autoplay" : "false"}'>
                        <div class="swiper-wrapper">
                            @foreach ($programs as $prog)
                                <div class="swiper-slide">
                                    <div class="academic-card">
                                        <div class="academic-img">
                                            <a href="{{ route('programs.show', $prog->slug) }}">
                                                <img src="{{ $prog->image_url }}" alt="{{ $prog->title }}">
                                            </a>
                                            <div class="academic-tag">
                                                <span><i class="fa-solid fa-tags"></i> {{ $prog->category }}</span>
                                            </div>
                                        </div>
                                        <div class="academic-content">
                                            <h3 class="box-title">
                                                <a href="{{ route('programs.show', $prog->slug) }}">{{ $prog->title }}</a>
                                            </h3>
                                            <div class="academic-review">
                                                @for ($i = 0; $i < 5; $i++)<span><i class="fa-solid fa-star"></i></span>@endfor
                                                <p class="review-text">({{ $prog->credits }} SKS)</p>
                                            </div>
                                            <p class="box-text style2">{{ \Illuminate\Support\Str::limit($prog->excerpt, 120) }}</p>
                                        </div>
                                        <div class="academic-meta-wrap">
                                            <div class="academic-meta">
                                                <a href="{{ route('programs.show', $prog->slug) }}" class="subject">
                                                    <i class="fa-solid fa-graduation-cap"></i> S1
                                                </a>
                                                <a href="{{ route('programs.show', $prog->slug) }}" class="duration"><i class="fa-solid fa-clock"></i> {{ $prog->duration }}</a>
                                            </div>
                                            <a href="{{ route('programs.show', $prog->slug) }}" class="th-btn style-border1 th-icon">Detail</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mengapa Memilih TI UMMI -->
    <section class="why-area why-bg position-relative space overflow-hidden">
        <div class="why-shape jump shape-mockup" data-left="0%" data-bottom="10%">
            <img src="{{ asset('assets/img/shape/why-1-1.png') }}" alt="">
        </div>
        <div class="container">
            <div class="row gy-4">
                <div class="col-xl-8">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">KEUNGGULAN STUDI</span>
                        <h2 class="sec-title text-anim2">Mengapa Memilih Teknik Informatika <span class="d-block">UMMI Sukabumi?</span></h2>
                    </div>
                    <div class="row gy-60">
                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".2s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">1</span>
                                        <h3 class="box-title"><a href="{{ route('curriculum') }}">Kurikulum Berbasis Proyek Industri</a></h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Pembelajaran praktis membangun produk perangkat lunak nyata, cloud microservices, dan model AI siap pakai.</p>
                                    </div>
                                </div>
                                <a href="{{ route('curriculum') }}" class="th-btn style-border1 th-icon mt-40">Lihat Mata Kuliah</a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".4s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">2</span>
                                        <h3 class="box-title"><a href="{{ route('about') }}">Ekosistem Kampus Tekno-Religi</a></h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Menumbuhkan kecakapan rekayasa teknologi yang diimbangi integritas moral, kepemimpinan, dan nilai-nilai Islami.</p>
                                    </div>
                                </div>
                                <a href="{{ route('about') }}" class="th-btn style-border1 th-icon mt-40">Visi &amp; Misi</a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".6s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">3</span>
                                        <h3 class="box-title"><a href="{{ route('researches.index') }}">Jalur Lulus via Publikasi Jurnal</a></h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Kesempatan terlibat langsung dalam riset hibah dosen dengan rekognisi kelulusan melalui publikasi jurnal SINTA/Scopus.</p>
                                    </div>
                                </div>
                                <a href="{{ route('researches.index') }}" class="th-btn style-border1 th-icon mt-40">Karya Riset</a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".8s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">4</span>
                                        <h3 class="box-title"><a href="{{ route('tuition.index') }}">Biaya Terjangkau &amp; Ragam Beasiswa</a></h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Tersedia kuota KIP-Kuliah, Beasiswa Prestasi, Beasiswa Persyarikatan, serta cicilan UKT yang fleksibel.</p>
                                    </div>
                                </div>
                                <a href="{{ route('tuition.index') }}" class="th-btn style-border1 th-icon mt-40">Info Beasiswa</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="why-video">
                        <div class="why-video-bg overflow-hidden gsap-parallax">
                            <img src="{{ asset('assets/img/why/why-video1-1.jpg') }}" alt="image">
                            <div class="why-video-btn">
                                <a href="{{ $prodi->youtube_profile_url ?: 'https://www.youtube.com/watch?v=EZfLOSQ8hW8' }}" class="play-btn popup-video">
                                    <i class="fa-sharp fa-solid fa-play"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas & Laboratorium -->
    <section class="campus overflow-hidden space">
        <div class="campus-shape jump shape-mockup d-none d-xxl-block" data-bottom="22%" data-right="5%">
            <img src="{{ asset('assets/img/shape/campus-1-1.png') }}" alt="shape">
        </div>
        <div class="container">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-8 col-12">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">SARANA &amp; LABORATORIUM</span>
                        <h2 class="sec-title text-anim2">Fasilitas Pembelajaran &amp; Riset</h2>
                    </div>
                </div>
                <div class="col-auto align-self-end">
                    <div class="sec-btn">
                        <a href="{{ route('facilities.index') }}" class="th-btn style-border1 th-icon wow fadeInUp" data-wow-delay=".2s">Semua Fasilitas</a>
                    </div>
                </div>
            </div>
            <div class="row gy-5 justify-content-center">
                @foreach ($facilities as $fac)
                    <div class="col-xl-4 col-lg-6">
                        <div class="campus-card wow fadeInLeft" data-wow-delay=".2s">
                            <div class="campus-img global-img">
                                <a href="{{ route('facilities.index') }}" class="d-block position-relative">
                                    <img src="{{ $fac->image_url }}" alt="{{ $fac->name }}" class="img-1">
                                </a>
                            </div>
                            <div class="campus-content">
                                <h3 class="box-title"><a href="{{ route('facilities.index') }}">{{ $fac->name }}</a></h3>
                                <p class="box-text">{{ \Illuminate\Support\Str::limit($fac->description, 155) }}</p>
                            </div>
                            <a href="{{ route('facilities.index') }}" class="th-btn style-border1 th-icon">Lihat Detail Lab</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Kisah Alumni & Mahasiswa -->
    <div class="story-area-1 overflow-hidden">
        <div class="container">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-8 col-12">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">JEJARING ALUMNI &amp; MAHASISWA</span>
                        <h2 class="sec-title text-anim2">Kisah Sukses Sivitas TI UMMI</h2>
                    </div>
                </div>
                <div class="col-auto align-self-end">
                    <div class="sec-btn wow fadeInUp" data-wow-delay=".3s">
                        <a href="{{ route('alumni.index') }}" class="th-btn style-border1 th-icon">Halaman Alumni</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="swiper th-slider story-slider1" id="storySlider1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"1400":{"slidesPerView":"5"},"1200":{"slidesPerView":"4"},"992":{"slidesPerView":"4"},"768":{"slidesPerView":"3"},"576":{"slidesPerView":"2"}},"spaceBetween":"0"}'>
                <div class="swiper-wrapper">
                    @foreach ($stories as $story)
                        <div class="swiper-slide">
                            <div class="story-card">
                                <div class="box-img"><img src="{{ $story->photo_url }}" alt="{{ $story->name }}"></div>
                                <div class="story-content">
                                    <h3 class="box-title"><a href="{{ route('alumni.index') }}">{{ $story->name }}</a></h3>
                                </div>
                                <div class="story-content hover-style">
                                    <div class="quote-icon"><img src="{{ asset('assets/img/icon/quote.svg') }}" alt=""></div>
                                    <p class="box-text">"{{ \Illuminate\Support\Str::limit($story->testimonial, 145) }}"</p>
                                    <h3 class="box-title"><a href="{{ route('alumni.index') }}">{{ $story->name }}</a></h3>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Agenda & Pengabdian Masyarakat -->
    <section class="event-area-1 position-relative overflow-hidden space" id="event-sec">
        <div class="event-shape shape-mockup d-none d-xxl-block" data-top="0%" data-left="0%">
            <img src="{{ asset('assets/img/shape/shape-2.png') }}" alt="">
        </div>
        <div class="event-shape jump shape-mockup d-none d-xxl-block" data-bottom="0%" data-left="3%">
            <img src="{{ asset('assets/img/shape/event-1-1.png') }}" alt="">
        </div>
        <div class="container">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-8 col-12">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">AGENDA &amp; PENGABDIAN MASYARAKAT</span>
                        <h2 class="sec-title text-anim2">Kegiatan Akademik &amp; PkM</h2>
                    </div>
                </div>
                <div class="col-auto align-self-end">
                    <div class="sec-btn wow fadeInUp" data-wow-delay=".3s">
                        <a href="{{ route('events.index') }}" class="th-btn style-border1 th-icon">Semua Kegiatan</a>
                    </div>
                </div>
            </div>
            <div class="event-card-wrap">
                @foreach ($events as $ev)
                    <div class="event-card wow fadeInUp" data-wow-delay=".2s">
                        <div class="event-card-img global-img">
                            <img src="{{ $ev->image_url }}" alt="{{ $ev->title }}">
                            <p class="event-card-tag"><span class="tag-number">{{ $ev->event_date->format('d') }}</span>{{ $ev->event_date->format('M') }}</p>
                        </div>
                        <div class="event-content">
                            <div class="event-wrapp">
                                <h3 class="box-title text-anim2"><a href="{{ route('events.show', $ev->slug) }}">{{ $ev->title }}</a></h3>
                                <p class="box-text">{{ \Illuminate\Support\Str::limit($ev->excerpt, 150) }}</p>
                                <div class="blog-meta">
                                    <a class="location" href="{{ route('events.show', $ev->slug) }}"><i class="fa-solid fa-location-dot"></i> {{ $ev->location }}</a>
                                    <a class="date" href="{{ route('events.show', $ev->slug) }}"><i class="fa-regular fa-calendar-days"></i> {{ $ev->event_date->format('d.m.Y') }}</a>
                                    @if ($ev->time_range)
                                        <a class="time" href="{{ route('events.show', $ev->slug) }}"><i class="fa-solid fa-clock"></i> {{ $ev->time_range }}</a>
                                    @endif
                                </div>
                            </div>
                            <div class="btn-wrap">
                                <a class="th-btn style-border1 th-icon" href="{{ route('events.show', $ev->slug) }}">Rincian</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Jalur Pendaftaran & Layanan Akademik (Apply Section sesuai desain download-version) -->
    <section class="apply-stadum-area bg-title position-relative space overflow-hidden">
        <div class="container">
            <div class="row gy-4 align-items-center justify-content-between">
                <div class="col-xl-6 order-1 order-xl-0">
                    <div class="apply-stadum-titlebox title-area">
                        <div class="sec-title-wrap">
                            <span class="sub-title text-anim">PENDAFTARAN {{ strtoupper($prodi->short_name) }}</span>
                            <h2 class="sec-title text-white text-anim2">Bangun Karir Teknologi Anda di {{ $prodi->university }}</h2>
                        </div>
                        <div class="box-text-wrap">
                            <p class="box-text text-white mt-25 wow fadeInUp" data-wow-delay=".2s">
                                {{ $prodi->name }} membuka beragam jalur pendaftaran fleksibel dengan dukungan beasiswa, fasilitas laboratorium modern, serta kurikulum OBE berstandar industri.
                            </p>
                        </div>
                    </div>
                    <div class="apply-stadum-wrapp">
                        <div class="apply-stadum-box">
                            <div class="checklist">
                                <ul class="list-unstyled">
                                    <li class="wow fadeInUp" data-wow-delay=".2s">Pendaftaran Mahasiswa Reguler</li>
                                    <li class="wow fadeInUp" data-wow-delay=".3s">Kelas Karyawan &amp; Jalur RPL</li>
                                    <li class="wow fadeInUp" data-wow-delay=".4s">Program KIP-Kuliah</li>
                                    <li class="wow fadeInUp" data-wow-delay=".5s">Beasiswa Prestasi &amp; Persyarikatan</li>
                                </ul>
                            </div>
                            <div class="checklist">
                                <ul class="list-unstyled">
                                    <li class="wow fadeInUp" data-wow-delay=".6s">Konversi &amp; Transfer SKS</li>
                                    <li class="wow fadeInUp" data-wow-delay=".7s">Sertifikasi Kompetensi BNSP</li>
                                    <li class="wow fadeInUp" data-wow-delay=".8s">Magang &amp; Riset Industri</li>
                                    <li class="wow fadeInUp" data-wow-delay=".9s">Konsultasi &amp; Kunjungan Kampus</li>
                                </ul>
                            </div>
                        </div>
                        <div class="apply-stadum-action th-btn-wrap wow fadeInUp" data-wow-delay=".10s">
                            <a href="{{ route('contact.index') }}" class="th-btn th-icon white-hover">
                                Informasi Pendaftaran
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 order-0 order-xl-1">
                    <div class="apply-stadum-thumb reveal">
                        <img src="{{ asset('assets/img/apply-stadum/apply-stadum-home-1.jpg') }}" alt="{{ $prodi->name }}">
                    </div>
                </div>
            </div>
        </div>
        <span class="apply-stadum-shape wow fadeInRight" data-wow-delay=".3s"></span>
    </section>

    <!-- Sambutan Ketua Program Studi -->
    <section class="chancellor-area position-relative space">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-6">
                    <div class="chancellor-thumb">
                        <img src="{{ $prodi->kaprodi_photo_url }}" alt="{{ $prodi->kaprodi_name }}">
                        <div class="ripple-shape style2">
                            <span class="ripple-1"></span><span class="ripple-2"></span><span class="ripple-3"></span><span class="ripple-4"></span><span class="ripple-5"></span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="chancellor-wrapp">
                        <div class="chancellor-titlebox title-area">
                            <span class="sub-title text-anim">SAMBUTAN PIMPINAN PRODI</span>
                            <h2 class="sec-title text-anim2">{{ $prodi->kaprodi_title ?: 'Ketua Program Studi' }}</h2>
                            <p class="box-text mt-25 wow fadeInUp" data-wow-delay=".4s">{{ $prodi->kaprodi_message }}</p>
                        </div>
                        <div class="chancellor-content">
                            <div class="skill-feature wow fadeInUp" data-wow-delay=".2s">
                                <h3 class="skill-feature-title">Rekayasa Perangkat Lunak &amp; Cloud</h3>
                                <div class="progress"><div class="progress-bar" style="width: 96%;"><div class="progress-value">96%</div></div></div>
                            </div>
                            <div class="skill-feature wow fadeInUp" data-wow-delay=".4s">
                                <h3 class="skill-feature-title">Kecerdasan Buatan &amp; Sains Data</h3>
                                <div class="progress"><div class="progress-bar" style="width: 94%;"><div class="progress-value">94%</div></div></div>
                            </div>
                            <div class="skill-feature wow fadeInUp" data-wow-delay=".6s">
                                <h3 class="skill-feature-title">Serapan Lulusan &amp; Sertifikasi Kompetensi</h3>
                                <div class="progress"><div class="progress-bar" style="width: 92%;"><div class="progress-value">92%</div></div></div>
                            </div>
                            <div class="chancellor-bottom">
                                <div class="chancellor-action">
                                    <a href="{{ route('lecturers.index') }}" class="th-btn th-icon">Lihat Seluruh Dosen</a>
                                </div>
                                <div class="chancellor-signature-box text-sm-center">
                                    <p class="box-text fw-bold">{{ $prodi->kaprodi_name }}</p>
                                    <img src="{{ asset('assets/img/icon/signature.png') }}" class="chancellor-signature" alt="signature">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.partials.marquee')

    <!-- CTA Pendaftaran -->
    <div class="community-area space" data-bg-src="{{ asset('assets/img/bg/community-home-1.png') }}">
        <div class="container">
            <div class="row">
                <div class="col-xxl-7">
                    <div class="community-wrap">
                        <div class="title-area">
                            <span class="sub-title text-anim">PENERIMAAN MAHASISWA BARU</span>
                            <h2 class="sec-title text-anim2 mb-55">Siap Bergabung Bersama Keluarga Besar Teknik Informatika UMMI?</h2>
                            <div class="box-text-wrap mt-30 wow fadeInUp" data-wow-delay=".3s">
                                <p class="box-text">Konsultasikan pilihan jalur masuk, konversi SKS kelas karyawan/RPL, serta peluang beasiswa langsung bersama tim layanan akademik kami.</p>
                            </div>
                        </div>
                        <div class="btn-wrap wow fadeInUp" data-wow-delay=".4s">
                            <a href="{{ route('contact.index') }}" class="th-btn th-icon">Hubungi &amp; Daftar Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ -->
    <section class="faq-area-1 position-relative space overflow-hidden">
        <div class="faq-shape1 shape-mockup" data-top="0%" data-left="0%"><img src="{{ asset('assets/img/shape/feature-shep-home-1.png') }}" alt="shape"></div>
        <div class="faq-shape2 shape-mockup" data-bottom="0%" data-right="0%"><img src="{{ asset('assets/img/shape/feature-shep-2-home-1.png') }}" alt="shape"></div>
        <div class="faq-shape3 movingX shape-mockup" data-bottom="0%" data-right="2%"><img src="{{ asset('assets/img/shape/faq-1-1.png') }}" alt="shape"></div>
        <div class="ripple-shape d-none d-xl-block">
            <span class="ripple-1"></span>
            <span class="ripple-2"></span>
            <span class="ripple-3"></span>
            <span class="ripple-4"></span>
            <span class="ripple-5"></span>
        </div>
        <div class="container">
            <div class="row gy-30 gx-30 align-items-center justify-content-center">
                <div class="col-xxl-4">
                    <div class="faq-imgbox wow fadeInLeft" data-wow-delay=".3s">
                        <div class="img1">
                            <img src="{{ asset('assets/img/faq/faq-1-2.jpg') }}" alt="image">
                            <img src="{{ asset('assets/img/faq/faq-1-1.jpg') }}" alt="image">
                        </div>
                        <div class="img2"><img src="{{ asset('assets/img/faq/faq-1-3.jpg') }}" alt="image"></div>
                    </div>
                </div>
                <div class="col-xxl-8">
                    <div class="faq-content">
                        <div class="faq-wrap">
                            <div class="title-area">
                                <span class="sub-title text-anim">TANYA JAWAB (FAQ)</span>
                                <h2 class="sec-title text-anim2">Pertanyaan yang Sering Diajukan</h2>
                            </div>
                        </div>
                        <div class="faq-box">
                            <div class="faq-wrap1">
                                <div class="accordion" id="faqAccordion">
                                    @foreach ($faqs as $idx => $faq)
                                        <div class="accordion-card wow fadeInUp">
                                            <div class="accordion-header" id="collapse-item-{{ $faq->id }}">
                                                <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $faq->id }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}. {{ $faq->question }}
                                                </button>
                                            </div>
                                            <div id="collapse-{{ $faq->id }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                                                <div class="accordion-body">
                                                    <p class="faq-text">{{ $faq->answer }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman Terbaru -->
    <section class="blog-area-1 overflow-hidden space" id="blog-sec">
        <div class="container">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-8 col-12">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">BERITA &amp; PENGUMUMAN</span>
                        <h2 class="sec-title text-anim2">Kabar Terbaru Prodi TI UMMI</h2>
                    </div>
                </div>
                <div class="col-auto align-self-end">
                    <div class="sec-btn wow fadeInUp" data-wow-delay=".3s">
                        <a href="{{ route('posts.index') }}" class="th-btn style-border1 th-icon">Semua Berita</a>
                    </div>
                </div>
            </div>
            <div class="row gy-4">
                @foreach ($posts as $post)
                    <div class="col-lg-4">
                        <div class="blog-card wow fadeInUp">
                            <div class="blog-img position-relative">
                                <a href="{{ route('posts.show', $post->slug) }}">
                                    <div class="blog-img-box position-relative overflow-hidden">
                                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}">
                                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}">
                                    </div>
                                </a>
                                <div class="blog-date">
                                    <h5 class="blog-date-title">{{ optional($post->published_at)->format('d') }}</h5>
                                    <p class="blog-date-text">{{ strtoupper(optional($post->published_at)->format('M, Y')) }}</p>
                                </div>
                            </div>
                            <div class="blog-content">
                                <div class="blog-meta">
                                    <a class="author" href="{{ route('posts.show', $post->slug) }}">
                                        <span class="author-icon"><img src="{{ asset('assets/img/blog/author.png') }}" alt="author"></span>{{ $post->author_name }}
                                    </a>
                                    <a href="{{ route('posts.show', $post->slug) }}">
                                        <span class="comment-icon"><i class="fa-solid fa-comments"></i></span> {{ $post->approved_comments_count }} Komentar
                                    </a>
                                </div>
                                <h3 class="box-title"><a href="{{ route('posts.show', $post->slug) }}">{{ \Illuminate\Support\Str::limit($post->title, 64) }}</a></h3>
                                <p class="box-text">{{ \Illuminate\Support\Str::limit($post->excerpt, 115) }}</p>
                                <div class="btn-wrap">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="th-btn style-border1 th-icon">Baca Artikel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
