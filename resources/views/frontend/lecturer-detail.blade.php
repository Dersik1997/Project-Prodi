@extends('frontend.layouts.app')

@section('title', $lecturer->name . ' — Dosen ' . $prodi->short_name)
@section('meta_type', 'profile')
@section('meta_description', $lecturer->name . ' — ' . $lecturer->display_position . ' (' . ($lecturer->expertise ?: $prodi->name) . ')')
@section('meta_image', $lecturer->photo_url)

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => 'Profil Dosen',
        'parentTitle' => 'Daftar Dosen',
        'parentUrl' => route('lecturers.index'),
        'subtitle' => $lecturer->name,
    ])

    <section class="space-top space-extra-bottom">
        <div class="container th-container4">
            <div class="row gy-40">
                <div class="col-xl-4 col-md-5 position-relative">
                    <div class="th-team team-author">
                        <div class="box-img">
                            <img src="{{ $lecturer->photo_url }}" alt="{{ $lecturer->name }}" class="w-100">
                        </div>
                        <div class="box-content">
                            <h3 class="box-title">{{ $lecturer->name }}</h3>
                            <span class="box-desig">{{ $lecturer->display_position }}</span>
                        </div>
                        <div class="team-info-list">
                            @if ($lecturer->nidn)
                                <div class="info-box">
                                    <h3 class="box-title">NIDN:</h3>
                                    <p class="box-text">{{ $lecturer->nidn }}</p>
                                </div>
                            @endif
                            @if ($lecturer->functional_position)
                                <div class="info-box">
                                    <h3 class="box-title">Jabatan Fungsional:</h3>
                                    <p class="box-text">{{ $lecturer->functional_position }}</p>
                                </div>
                            @endif
                            @if ($lecturer->email)
                                <div class="info-box">
                                    <h3 class="box-title">Email Institusi:</h3>
                                    <p class="box-text"><a href="mailto:{{ $lecturer->email }}" class="box-link">{{ $lecturer->email }}</a></p>
                                </div>
                            @endif
                            @if ($lecturer->office_room)
                                <div class="info-box">
                                    <h3 class="box-title">Ruang Kerja:</h3>
                                    <p class="box-text">{{ $lecturer->office_room }}</p>
                                </div>
                            @endif
                            <div class="box-social">
                                <h3 class="box-title">Profil Ilmiah:</h3>
                                <div class="th-social mt-10">
                                    @if ($scholarUrl = \App\Support\SafeUrl::external($lecturer->scholar_url))<a target="_blank" rel="noopener noreferrer" href="{{ $scholarUrl }}" title="Google Scholar"><i class="fa-solid fa-graduation-cap"></i></a>@endif
                                    @if ($sintaUrl = \App\Support\SafeUrl::external($lecturer->sinta_url))<a target="_blank" rel="noopener noreferrer" href="{{ $sintaUrl }}" title="SINTA"><i class="fa-solid fa-book-bookmark"></i></a>@endif
                                    @if ($linkedinUrl = \App\Support\SafeUrl::external($lecturer->linkedin_url))<a target="_blank" rel="noopener noreferrer" href="{{ $linkedinUrl }}" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8 col-md-7">
                    <div class="about-card ps-xl-4">
                        <span class="sub-title">{{ $lecturer->expertise ?: 'DOSEN TETAP TEKNIK INFORMATIKA' }}</span>
                        <h2 class="mb-20 pb-1 sec-title">Profil &amp; Biografi Akademik</h2>
                        <p style="white-space: pre-line;">{{ $lecturer->bio }}</p>

                        @if ($lecturer->education)
                            <h4 class="mt-30 mb-15 fs-24">Pendidikan &amp; Bidang Keahlian</h4>
                            <p class="mb-2"><strong>Pendidikan:</strong> {{ $lecturer->education }}</p>
                            <p class="mb-4"><strong>Fokus Riset:</strong> {{ $lecturer->expertise }}</p>
                        @endif

                        @php
                            $taughtList = $courses->count() > 0
                                ? $courses->map(fn($c) => "{$c->code} — {$c->name} (Semester {$c->semester}, {$c->total_credits} SKS)")->all()
                                : ($lecturer->courses_taught ?? []);
                        @endphp
                        @if (count($taughtList) > 0)
                            <h4 class="mt-30 mb-20">Mata Kuliah yang Diampu</h4>
                            <div class="checklist">
                                <ul>
                                    @foreach ($taughtList as $mkLabel)
                                        <li>{{ $mkLabel }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($researches->count() > 0)
                            <h4 class="mt-35 mb-20">Penelitian &amp; Publikasi Terkait</h4>
                            <div class="list-group mb-4">
                                @foreach ($researches as $res)
                                    <a href="{{ route('researches.show', $res->slug) }}" class="list-group-item list-group-item-action py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong class="text-dark">{{ $res->title }}</strong>
                                            <span class="badge bg-primary">{{ $res->year }}</span>
                                        </div>
                                        <div class="text-muted mt-1" style="font-size: 13.5px;">{{ $res->journal_name ?: $res->category }}</div>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <h4 class="mt-30 mb-20">Rekam Jejak Tridharma</h4>
                        <div class="team-counter-wrap">
                            <div class="team-counter">
                                <h5 class="box-title"><span class="counter-number">{{ $lecturer->publications_count }}</span>+</h5>
                                <p class="box-text">Publikasi Jurnal</p>
                            </div>
                            <div class="team-counter">
                                <h5 class="box-title"><span class="counter-number">{{ $lecturer->research_count }}</span>+</h5>
                                <p class="box-text">Hibah Penelitian</p>
                            </div>
                            <div class="team-counter">
                                <h5 class="box-title"><span class="counter-number">{{ $lecturer->abdimas_count }}</span>+</h5>
                                <p class="box-text">Pengabdian (PkM)</p>
                            </div>
                            <div class="team-counter">
                                <h5 class="box-title"><span class="counter-number">{{ count($taughtList) }}</span></h5>
                                <p class="box-text">Mata Kuliah</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
