@extends('frontend.layouts.app')

@section('title', 'Alumni & Kisah Sukses — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Alumni & Kisah Sukses'])

    <section class="alumni-area position-relative space">
        <div class="container th-container4">
            <div class="row gy-4 justify-content-between align-items-center mb-50">
                <div class="col-lg-5">
                    <span class="sub-title">IKATAN ALUMNI TI UMMI</span>
                    <h2 class="sec-title mb-0">Lebih dari {{ number_format($prodi->stat_alumni) }}+ Alumni Berkarya di Industri Digital</h2>
                </div>
                <div class="col-lg-6">
                    <p class="mb-0">Lulusan {{ $prodi->name }} {{ $prodi->university }} berkiprah sebagai Software Engineer, Data Scientist, Cyber Security Specialist, ASN, hingga Founder perusahaan rintisan teknologi.</p>
                </div>
            </div>

            <div class="row gy-4">
                @foreach ($alumni as $al)
                    <div class="col-xl-4 col-md-6">
                        <div class="testi-card h-100 border">
                            <div class="box-wrapp">
                                <div class="testi-card_review">
                                    @for ($i = 0; $i < 5; $i++)<i class="fa-sharp fa-solid fa-star"></i>@endfor
                                    <span class="rating">({{ $al->graduation_year ?: 'Sivitas' }})</span>
                                </div>
                                <div class="quote-icon" data-mask-src="{{ asset('assets/img/icon/quote.svg') }}"></div>
                            </div>
                            <p class="box-text">"{{ $al->testimonial }}"</p>
                            <div class="testi-card_profile">
                                <div>
                                    <h3 class="box-title">{{ $al->name }}</h3>
                                    <p class="box-desig">{{ $al->job_title }}</p>
                                    <small class="text-primary fw-semibold">{{ $al->company }}</small>
                                </div>
                                <div class="testi-card-thumb">
                                    <img class="avatar" src="{{ $al->photo_url }}" alt="{{ $al->name }}">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($events->count() > 0)
        <section class="event-area-1 position-relative space-bottom">
            <div class="container th-container4">
                <div class="title-area">
                    <span class="sub-title">KOLABORASI ALUMNI</span>
                    <h2 class="sec-title">Agenda &amp; Kuliah Tamu Terkait</h2>
                </div>
                <div class="event-card-wrap">
                    @foreach ($events as $ev)
                        <div class="event-card style3">
                            <div class="event-card-img global-img">
                                <img src="{{ $ev->image_url }}" alt="{{ $ev->title }}">
                                <p class="event-card-tag"><span class="tag-number">{{ $ev->event_date->format('d') }}</span>{{ $ev->event_date->format('M') }}</p>
                            </div>
                            <div class="event-content">
                                <div class="event-wrapp">
                                    <h3 class="box-title"><a href="{{ route('events.show', $ev->slug) }}">{{ $ev->title }}</a></h3>
                                    <p class="box-text">{{ $ev->excerpt }}</p>
                                </div>
                                <div class="btn-wrap">
                                    <a class="th-btn style-border1 th-icon" href="{{ route('events.show', $ev->slug) }}">Detail</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
