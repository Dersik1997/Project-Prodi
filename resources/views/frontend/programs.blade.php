@extends('frontend.layouts.app')

@section('title', 'Konsentrasi & Program Akademik — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Konsentrasi & Program'])

    <section class="space">
        <div class="container th-container4">
            <div class="title-area text-center mb-55">
                <span class="sub-title">PEMINATAN AKADEMIK</span>
                <h2 class="sec-title">Bidang Konsentrasi &amp; Jalur Studi</h2>
            </div>

            <div class="row g-4">
                @foreach ($programs as $prog)
                    <div class="col-lg-6">
                        <div class="academic-card h-100">
                            <div class="academic-img" style="height: 245px;">
                                <a href="{{ route('programs.show', $prog->slug) }}">
                                    <img src="{{ $prog->image_url }}" alt="{{ $prog->title }}">
                                </a>
                                <div class="academic-tag">
                                    <span><i class="fa-solid fa-tags"></i> {{ $prog->category }}</span>
                                </div>
                            </div>
                            <div class="academic-content">
                                <h3 class="box-title"><a href="{{ route('programs.show', $prog->slug) }}">{{ $prog->title }}</a></h3>
                                <p class="box-text style2 mt-2">{{ $prog->excerpt }}</p>
                                @if (!empty($prog->career_prospects))
                                    <div class="mt-3">
                                        <strong class="d-block mb-1" style="font-size: 13px; color: #081933;">Prospek Karir Utama:</strong>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach (array_slice($prog->career_prospects, 0, 4) as $job)
                                                <span class="badge bg-light text-dark border">{{ $job }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="academic-meta-wrap">
                                <div class="academic-meta">
                                    <span class="subject"><i class="fa-solid fa-book"></i> {{ $prog->credits }} SKS</span>
                                    <span class="duration"><i class="fa-solid fa-clock"></i> {{ $prog->duration }}</span>
                                </div>
                                <a href="{{ route('programs.show', $prog->slug) }}" class="th-btn style-border1 th-icon">Pelajari Konsentrasi</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('frontend.partials.marquee')
@endsection
