@extends('frontend.layouts.app')

@section('title', 'Pengabdian kepada Masyarakat (PkM) — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Pengabdian kepada Masyarakat'])

    <section class="overflow-hidden space-top" id="service-sec">
        <div class="container th-container4">
            <div class="row gy-4 justify-content-center align-items-stretch">
                <div class="col-xl-4 col-md-6 d-flex">
                    <div class="service-card h-100 w-100">
                        <div class="box-content d-flex flex-column h-100">
                            <h3 class="box-title"><a href="{{ route('pengabdian.index', ['q' => 'UMKM']) }}">Pemberdayaan UMKM &amp; Mitra</a></h3>
                            <p class="box-text">Digitalisasi usaha lokal, katalog online, dan pendampingan sistem informasi mitra daerah.</p>
                            <a href="{{ route('pengabdian.index', ['q' => 'UMKM']) }}" class="icon-btn mt-auto"><i class="fa-light fa-arrow-right"></i></a>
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
                            <h3 class="box-title"><a href="{{ route('pengabdian.index', ['q' => 'Pelatihan']) }}">Literasi Digital &amp; Keamanan</a></h3>
                            <p class="box-text">Pelatihan teknologi informasi, pengelolaan jaringan sekolah, dan keamanan siber masyarakat.</p>
                            <a href="{{ route('pengabdian.index', ['q' => 'Pelatihan']) }}" class="icon-btn mt-auto"><i class="fa-light fa-arrow-right"></i></a>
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
                            <h3 class="box-title"><a href="{{ route('pengabdian.index') }}">Teknologi Tepat Guna</a></h3>
                            <p class="box-text">Penerapan perangkat lunak, kecerdasan buatan, dan IoT kolaboratif dosen bersama mahasiswa.</p>
                            <a href="{{ route('pengabdian.index') }}" class="icon-btn mt-auto"><i class="fa-light fa-arrow-right"></i></a>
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
                    <span class="sub-title">CATURDHARMA PERGURUAN TINGGI</span>
                    <h2 class="sec-title mb-0">Program Pengabdian Masyarakat (PkM)</h2>
                </div>
                <div class="col-lg-5">
                    <form action="{{ route('pengabdian.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari program atau lokasi pengabdian...">
                        <button type="submit" class="th-btn">Cari</button>
                        @if (request()->filled('q'))
                            <a href="{{ route('pengabdian.index') }}" class="btn btn-outline-secondary d-flex align-items-center px-3">Reset</a>
                        @endif
                    </form>
                </div>
            </div>

            <div class="row gy-4 justify-content-center">
                @forelse ($items as $pkm)
                    <div class="col-xl-4 col-md-6">
                        <div class="research-card h-100">
                            <div class="box-img global-img">
                                <img src="{{ $pkm->image_url }}" alt="{{ $pkm->title }}">
                            </div>
                            <div class="box-content">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">{{ $pkm->category_label ?: 'Pengabdian (PkM)' }}</span>
                                    <span class="fw-bold text-muted" style="font-size: 13px;">{{ $pkm->event_date->format('d M Y') }}</span>
                                </div>
                                <h3 class="box-title"><a href="{{ route('events.show', $pkm->slug) }}">{{ \Illuminate\Support\Str::limit($pkm->title, 76) }}</a></h3>
                                @if ($pkm->speaker || $pkm->organizer)
                                    <p class="mb-2 text-dark fw-semibold" style="font-size: 13.5px;">
                                        <i class="fa-regular fa-users me-1"></i> {{ $pkm->speaker ?: $pkm->organizer }}
                                    </p>
                                @endif
                                <p class="box-text">{{ \Illuminate\Support\Str::limit($pkm->excerpt ?: strip_tags($pkm->content), 130) }}</p>
                                <a href="{{ route('events.show', $pkm->slug) }}" class="th-btn style-border2 th-icon">Baca Detail PkM</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>Belum ada program pengabdian yang sesuai pencarian.</h4>
                        <a href="{{ route('pengabdian.index') }}" class="th-btn mt-3">Lihat Semua Pengabdian</a>
                    </div>
                @endforelse
            </div>

            @if ($items->hasPages())
                <div class="mt-50">{{ $items->links() }}</div>
            @endif
        </div>
    </section>
@endsection
