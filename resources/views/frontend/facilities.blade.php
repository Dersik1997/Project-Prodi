@extends('frontend.layouts.app')

@section('title', 'Fasilitas & Laboratorium — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Fasilitas & Laboratorium'])

    <section class="campus space overflow-hidden">
        <div class="container th-container4">
            <div class="row justify-content-between align-items-center mb-50">
                <div class="col-lg-5">
                    <span class="sub-title">SARANA PRASARANA</span>
                    <h2 class="sec-title mb-0">Ekosistem Laboratorium &amp; Ruang Belajar Modern</h2>
                </div>
                <div class="col-lg-6">
                    <p class="mb-0">Setiap laboratorium dirancang mendukung praktikum intensif, eksperimen riset tugas akhir, serta proyek pengembangan perangkat lunak kolaboratif mahasiswa Teknik Informatika UMMI.</p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($facilities as $fac)
                    <div class="col-xl-4 col-md-6">
                        <div class="campus-card h-100">
                            <div class="campus-img global-img position-relative">
                                <img src="{{ $fac->image_url }}" alt="{{ $fac->name }}" class="img-1">
                                <span class="d-inline-block rounded-pill px-3 py-1 fw-semibold text-white shadow-sm" style="position: absolute; top: 12px; right: 12px; z-index: 2; background: linear-gradient(135deg, #0D47A1 0%, #1976D2 100%); font-size: 12px; line-height: 1.3;">{{ $fac->category }}</span>
                            </div>
                            <div class="campus-content">
                                <h3 class="box-title">{{ $fac->name }}</h3>
                                @if ($fac->location || $fac->capacity)
                                    <p class="text-muted mb-2" style="font-size: 13.5px;">
                                        <i class="fa-solid fa-location-dot me-1"></i> {{ $fac->location }}
                                        @if ($fac->capacity) &bull; {{ $fac->capacity }} @endif
                                    </p>
                                @endif
                                <p class="box-text">{{ $fac->description }}</p>
                                @if (!empty($fac->features))
                                    <div class="checklist style6 mt-3">
                                        <ul>
                                            @foreach ($fac->features as $feat)
                                                <li style="font-size: 14px;">{{ $feat }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-area-2 bg-title pt-5 pb-5 overflow-hidden">
        <div class="container th-container4">
            <div class="row gy-4 justify-content-between align-items-center">
                <div class="col-lg-8">
                    <h2 class="sec-title text-white mb-0">Ingin menjadwalkan kunjungan sekolah atau studi banding laboratorium?</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('contact.index') }}" class="th-btn th-icon white-hover">Ajukan Kunjungan</a>
                </div>
            </div>
        </div>
    </section>
@endsection
