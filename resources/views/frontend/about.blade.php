@extends('frontend.layouts.app')

@section('title', 'Profil & Visi Misi — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Profil & Visi Misi'])

    <!-- Tentang Prodi -->
    <div class="about1-area position-relative overflow-hidden space" id="about-sec">
        <div class="container th-container4">
            <div class="about-wrap1 position-relative z-index-2">
                <div class="row gy-60 align-items-center justify-content-center">
                    <div class="col-xl-6">
                        <div class="about-content">
                            <div class="title-area">
                                <span class="sub-title text-anim">TENTANG PROGRAM STUDI</span>
                                <h2 class="sec-title text-anim2">{{ $prodi->about_title }}</h2>
                                <div class="sec-text mt-25 mb-0" style="white-space: pre-line;">{{ $prodi->about_description }}</div>
                            </div>
                            <div class="about-feature-wrapp mt-4">
                                <div class="about-feature">
                                    <span class="box-icon"><img src="{{ asset('assets/img/icon/hat.svg') }}" alt="Gelar Lulusan"></span>
                                    <div class="box-content">
                                        <h3 class="box-title">Gelar Lulusan: {{ $prodi->degree }}</h3>
                                        <p class="box-text">Kode PDDIKTI {{ $prodi->code }} &bull; {{ $prodi->faculty }}.</p>
                                    </div>
                                </div>
                                <div class="about-feature">
                                    <span class="box-icon"><img src="{{ asset('assets/img/icon/ab-message.svg') }}" alt="Akreditasi"></span>
                                    <div class="box-content">
                                        <h3 class="box-title">Akreditasi {{ $prodi->accreditation }}</h3>
                                        <p class="box-text">{{ $prodi->accreditation_number }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="img-content position-relative">
                            <div class="img-box4">
                                <div class="img1 reveal"><img src="{{ asset('assets/img/about/about-thumb4-1.jpg') }}" alt="TI UMMI"></div>
                                <div class="img2 reveal"><img src="{{ asset('assets/img/about/about-thumb4-2.jpg') }}" alt="TI UMMI"></div>
                                <div class="counter-card3">
                                    <h3 class="box-number text-white"><span class="counter-number">{{ $prodi->stat_alumni }}</span>+</h3>
                                    <p class="box-text text-white">Alumni Berkarya</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Visi, Misi & Tujuan -->
    <section class="space-bottom overflow-hidden">
        <div class="container th-container4">
            <div class="row gy-4">
                <div class="col-lg-12">
                    <div class="p-4 p-lg-5 rounded-4" style="background: #081933; color: #FFFFFF;">
                        <span class="sub-title text-warning fw-bold">VISI KEILMUAN</span>
                        <h3 class="text-white mt-2 mb-0" style="line-height: 1.5;">"{{ $prodi->vision }}"</h3>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 p-lg-5 rounded-4 border h-100 bg-white">
                        <span class="sub-title">MISI TRIDHARMA</span>
                        <h3 class="h4 mb-3">Misi Program Studi</h3>
                        <div class="checklist style6">
                            <ul>
                                @foreach ($prodi->missions ?? [] as $misi)
                                    <li class="mb-2">{{ $misi }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 p-lg-5 rounded-4 border h-100 bg-white">
                        <span class="sub-title">SASARAN MUTU</span>
                        <h3 class="h4 mb-3">Tujuan Strategis</h3>
                        <div class="checklist style6">
                            <ul>
                                @foreach ($prodi->goals ?? [] as $goal)
                                    <li class="mb-2">{{ $goal }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Profil -->
    <div class="video-area-1 position-relative overflow-hidden" data-overlay="title" data-opacity="3" data-bg-src="{{ asset('assets/img/video-banner/video-bg-1-1.jpg') }}">
        <div class="video-thumb1-1 video-box-center">
            <a href="{{ $prodi->youtube_profile_url ?: 'https://www.youtube.com/watch?v=7l36skZ-Au8' }}" class="video-play-btn popup-video">
                <i class="fa-sharp fa-solid fa-play"></i>
            </a>
        </div>
    </div>

    <!-- Testimoni -->
    <section class="testi-area overflow-hidden space">
        <div class="container th-container4">
            <div class="title-area text-center">
                <span class="sub-title text-anim">TESTIMONI</span>
                <h2 class="sec-title text-anim2">Kata Mahasiswa &amp; Alumni</h2>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider testi-slider1" id="testiSlide1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"768":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"}}}'>
                    <div class="swiper-wrapper">
                        @foreach ($testimonials as $testi)
                            <div class="swiper-slide">
                                <div class="testi-card">
                                    <div class="box-wrapp">
                                        <div class="testi-card_review">
                                            @for ($i = 0; $i < 5; $i++)<i class="fa-sharp fa-solid fa-star"></i>@endfor
                                            <span class="rating">({{ number_format($testi->rating, 1) }})</span>
                                        </div>
                                        <div class="quote-icon" data-mask-src="{{ asset('assets/img/icon/quote.svg') }}"></div>
                                    </div>
                                    <p class="box-text">{{ $testi->testimonial }}</p>
                                    <div class="testi-card_profile">
                                        <div>
                                            <h3 class="box-title">{{ $testi->name }}</h3>
                                            <p class="box-desig">{{ $testi->job_title }} {{ $testi->company ? '— ' . $testi->company : '' }}</p>
                                        </div>
                                        <div class="testi-card-thumb">
                                            <img class="avatar" src="{{ $testi->photo_url }}" alt="{{ $testi->name }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dosen Pimpinan -->
    <section class="team-area-1 space-bottom">
        <div class="container th-container4">
            <div class="row justify-content-between align-items-center mb-4">
                <div class="col-lg-8">
                    <span class="sub-title">SUMBER DAYA AKADEMIK</span>
                    <h2 class="sec-title">Dosen &amp; Pimpinan Prodi</h2>
                </div>
                <div class="col-auto">
                    <a href="{{ route('lecturers.index') }}" class="th-btn style-border1 th-icon">Semua Dosen</a>
                </div>
            </div>
            <div class="row gy-4">
                @foreach ($lecturers as $lec)
                    <div class="col-md-6 col-xl-3">
                        <div class="instr-card style2">
                            <div class="instr-img global-img">
                                <img src="{{ $lec->photo_url }}" alt="{{ $lec->name }}">
                            </div>
                            <div class="box-content">
                                <a href="{{ route('lecturers.show', $lec->slug) }}" class="card-icon"><i class="fa-light fa-angle-right"></i></a>
                                <div class="media-body">
                                    <h3 class="box-title"><a href="{{ route('lecturers.show', $lec->slug) }}">{{ $lec->name }}</a></h3>
                                    <span class="instr-desig">{{ $lec->display_position }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
