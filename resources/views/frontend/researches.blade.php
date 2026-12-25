@extends('frontend.layouts.app')

@section('title', 'Penelitian & Publikasi Jurnal — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Penelitian & Publikasi'])

    <section class="overflow-hidden space-top" id="service-sec">
        <div class="container th-container4">
            <div class="row gy-4 justify-content-center align-items-stretch">
                <div class="col-xl-4 col-md-6 d-flex">
                    <div class="service-card h-100 w-100">
                        <div class="box-content d-flex flex-column h-100">
                            <h3 class="box-title"><a href="{{ route('researches.index', ['category' => 'Hibah Kemdiktisaintek']) }}">Hibah Riset Kompetitif</a></h3>
                            <p class="box-text">Pendanaan riset nasional DRTPM Kemdiktisaintek dan kolaborasi daerah.</p>
                            <a href="{{ route('researches.index', ['category' => 'Hibah Kemdiktisaintek']) }}" class="icon-btn mt-auto"><i class="fa-light fa-arrow-right"></i></a>
                        </div>
                        <div class="box-wrapp">
                            <div class="box-icon"><img src="{{ asset('assets/img/icon/service_card_1_1.svg') }}" alt="Icon"></div>
                            <p class="box-number">01</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 d-flex">
                    <div class="service-card h-100 w-100">
                        <div class="box-content d-flex flex-column h-100">
                            <h3 class="box-title"><a href="{{ route('researches.index', ['category' => 'Publikasi Jurnal Internasional']) }}">Jurnal SINTA &amp; Scopus</a></h3>
                            <p class="box-text">Publikasi hasil riset pada jurnal nasional terakreditasi dan internasional bereputasi.</p>
                            <a href="{{ route('researches.index', ['category' => 'Publikasi Jurnal Internasional']) }}" class="icon-btn mt-auto"><i class="fa-light fa-arrow-right"></i></a>
                        </div>
                        <div class="box-wrapp">
                            <div class="box-icon"><img src="{{ asset('assets/img/icon/service_card_1_2.svg') }}" alt="Icon"></div>
                            <p class="box-number">02</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 d-flex">
                    <div class="service-card h-100 w-100">
                        <div class="box-content d-flex flex-column h-100">
                            <h3 class="box-title"><a href="{{ route('researches.index', ['category' => 'Inovasi Mahasiswa & Dosen']) }}">Inovasi Dosen &amp; Mahasiswa</a></h3>
                            <p class="box-text">Hilirisasi purwarupa perangkat lunak, AI, dan IoT bersama mitra pengguna.</p>
                            <a href="{{ route('researches.index', ['category' => 'Inovasi Mahasiswa & Dosen']) }}" class="icon-btn mt-auto"><i class="fa-light fa-arrow-right"></i></a>
                        </div>
                        <div class="box-wrapp">
                            <div class="box-icon"><img src="{{ asset('assets/img/icon/service_card_1_3.svg') }}" alt="Icon"></div>
                            <p class="box-number">03</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="resources-sec2 space overflow-hidden">
        <div class="container th-container4">
            <div class="row justify-content-between align-items-end mb-40 gy-3">
                <div class="col-lg-6">
                    <span class="sub-title">PUSAT RISET INFORMATIKA</span>
                    <h2 class="sec-title mb-0">Karya Penelitian &amp; Publikasi</h2>
                </div>
                <div class="col-lg-5">
                    <form action="{{ route('researches.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul riset atau peneliti...">
                        <button type="submit" class="th-btn">Cari</button>
                    </form>
                </div>
            </div>

            <div class="row gy-4 justify-content-center">
                @forelse ($researches as $res)
                    <div class="col-xl-4 col-md-6">
                        <div class="research-card h-100">
                            <div class="box-img global-img">
                                <img src="{{ $res->image_url }}" alt="{{ $res->title }}">
                            </div>
                            <div class="box-content">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">{{ $res->category }}</span>
                                    <span class="fw-bold text-muted" style="font-size: 13px;">{{ $res->year }}</span>
                                </div>
                                <h3 class="box-title"><a href="{{ route('researches.show', $res->slug) }}">{{ \Illuminate\Support\Str::limit($res->title, 76) }}</a></h3>
                                <p class="mb-2 text-dark fw-semibold" style="font-size: 13.5px;"><i class="fa-regular fa-user-tie me-1"></i> {{ $res->lead_researcher }}</p>
                                <p class="box-text">{{ \Illuminate\Support\Str::limit($res->abstract, 130) }}</p>
                                <a href="{{ route('researches.show', $res->slug) }}" class="th-btn style-border2 th-icon">Baca Detail Riset</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>Belum ada publikasi penelitian pada kategori ini.</h4>
                        <a href="{{ route('researches.index') }}" class="th-btn mt-3">Lihat Semua Penelitian</a>
                    </div>
                @endforelse
            </div>

            @if ($researches->hasPages())
                <div class="mt-50">{{ $researches->links() }}</div>
            @endif
        </div>
    </section>
@endsection
