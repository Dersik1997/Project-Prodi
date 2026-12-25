@extends('frontend.layouts.app')

@section('title', 'Dosen & Tenaga Pendidik — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Dosen & Tenaga Pendidik'])

    <section class="space-top space-extra-bottom team-area-1" data-bg-src="{{ asset('assets/img/bg/wave-bg2.png') }}">
        <div class="container th-container4">
            <div class="row justify-content-between align-items-center mb-50 gy-3">
                <div class="col-lg-6">
                    <span class="sub-title">SIVITAS AKADEMIKA</span>
                    <h2 class="sec-title mb-0">Direktori Dosen Teknik Informatika</h2>
                </div>
                <div class="col-lg-5">
                    <div class="faculty-search-wrap mb-0">
                        <form action="{{ route('lecturers.index') }}" method="GET">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama dosen atau bidang keahlian..." autocomplete="off">
                            <button type="submit"><i class="fal fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="row gy-4">
                @forelse ($lecturers as $lec)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="instr-card style2">
                            <div class="instr-img global-img">
                                <a href="{{ route('lecturers.show', $lec->slug) }}">
                                    <img src="{{ $lec->photo_url }}" alt="{{ $lec->name }}">
                                </a>
                                <span class="instr-role-badge {{ $lec->is_structural ? 'is-structural' : '' }}">
                                    {{ $lec->display_position }}
                                </span>
                            </div>
                            <div class="box-content">
                                <a href="{{ route('lecturers.show', $lec->slug) }}" class="card-icon"><i class="fa-light fa-angle-right"></i></a>
                                <div class="media-body">
                                    <h3 class="box-title"><a href="{{ route('lecturers.show', $lec->slug) }}">{{ $lec->name }}</a></h3>
                                    @if ($lec->nidn)
                                        <div class="instr-nidn">NIDN: {{ $lec->nidn }}</div>
                                    @endif
                                    @if ($lec->functional_position)
                                        <span class="instr-jafung-pill jafung-{{ \Illuminate\Support\Str::slug($lec->functional_position) }}">
                                            {{ $lec->functional_position }}
                                        </span>
                                    @endif
                                </div>
                                <div class="th-social style3">
                                    @if ($scholarUrl = \App\Support\SafeUrl::external($lec->scholar_url))
                                        <a target="_blank" rel="noopener noreferrer" href="{{ $scholarUrl }}" title="Google Scholar"><i class="fa-solid fa-graduation-cap"></i></a>
                                        <div class="line"></div>
                                    @endif
                                    @if ($sintaUrl = \App\Support\SafeUrl::external($lec->sinta_url))
                                        <a target="_blank" rel="noopener noreferrer" href="{{ $sintaUrl }}" title="SINTA"><i class="fa-solid fa-book"></i></a>
                                        <div class="line"></div>
                                    @endif
                                    @if ($linkedinUrl = \App\Support\SafeUrl::external($lec->linkedin_url))
                                        <a target="_blank" rel="noopener noreferrer" href="{{ $linkedinUrl }}" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>Tidak ada dosen yang sesuai pencarian "{{ request('q') }}".</h4>
                        <a href="{{ route('lecturers.index') }}" class="th-btn mt-3">Tampilkan Semua Dosen</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @include('frontend.partials.marquee')
@endsection
