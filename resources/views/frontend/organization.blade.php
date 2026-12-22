@extends('frontend.layouts.app')

@section('title', 'Struktur Organisasi — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Struktur Organisasi'])

    <section class="space-top space-extra-bottom">
        <div class="container th-container4">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="page-single">
                        <span class="sub-title">{{ $prodi->faculty }}</span>
                        <h2 class="page-title mt-n2">Tata Kelola &amp; Organisasi {{ $prodi->name }}</h2>
                        <p class="mb-4">
                            Tata kelola {{ $prodi->name }} dijalankan secara kolektif, akuntabel, dan terintegrasi dengan Sistem Penjaminan Mutu Internal (SPMI) {{ $prodi->university }} guna menjamin kualitas penyelenggaraan pendidikan, penelitian, dan pengabdian masyarakat.
                        </p>
                        <div class="page-img global-img mb-0">
                            <img src="{{ asset('assets/img/faculty/faculty_details.jpg') }}" alt="Organisasi Prodi">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <aside class="sidebar-area style2">
                        <div class="widget widget_info">
                            <h3 class="widget_title">Ringkasan Identitas Prodi</h3>
                            <div class="info-list style2">
                                <ul>
                                    <li><strong>Program Studi</strong><span>{{ $prodi->name }}</span></li>
                                    <li><strong>Kode PDDIKTI</strong><span>{{ $prodi->code }}</span></li>
                                    <li><strong>Jenjang &amp; Gelar</strong><span>{{ $prodi->degree }}</span></li>
                                    <li><strong>Fakultas</strong><span>{{ $prodi->faculty }}</span></li>
                                    <li><strong>Akreditasi</strong><span>{{ $prodi->accreditation }}</span></li>
                                    <li><strong>Tahun Berdiri</strong><span>{{ $prodi->established_year }}</span></li>
                                </ul>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>

            <!-- Pejabat Struktural Prodi -->
            <div class="space-top">
                <div class="title-area mb-40">
                    <span class="sub-title">PIMPINAN &amp; KOORDINATOR</span>
                    <h3 class="sec-title">Pejabat Struktural &amp; Pengelola Laboratorium</h3>
                </div>
                <div class="row gy-4">
                    @foreach ($structuralLecturers as $leader)
                        <div class="col-md-6 col-xl-4">
                            <div class="instr-card style2">
                                <div class="instr-img global-img">
                                    <img src="{{ $leader->photo_url }}" alt="{{ $leader->name }}">
                                </div>
                                <div class="box-content">
                                    <a href="{{ route('lecturers.show', $leader->slug) }}" class="card-icon"><i class="fa-light fa-angle-right"></i></a>
                                    <div class="media-body">
                                        <span class="badge bg-primary mb-1">{{ $leader->structural_position }}</span>
                                        <h3 class="box-title"><a href="{{ route('lecturers.show', $leader->slug) }}">{{ $leader->name }}</a></h3>
                                        <span class="instr-desig">{{ $leader->expertise }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Unit Laboratorium -->
            <div class="space-top">
                <div class="title-area mb-40">
                    <span class="sub-title">UNIT PENUNJANG AKADEMIK</span>
                    <h3 class="sec-title">Laboratorium Keilmuan</h3>
                </div>
                <div class="row gy-4">
                    @foreach ($labs as $lab)
                        <div class="col-xl-4 col-lg-6">
                            <div class="faculty-card style2">
                                <div class="box-img global-img">
                                    <img src="{{ $lab->image_url }}" alt="{{ $lab->name }}" class="img-1">
                                </div>
                                <div class="box-content">
                                    <h3 class="box-title"><a href="{{ route('facilities.index') }}">{{ $lab->name }}</a></h3>
                                    <p class="mb-3">{{ \Illuminate\Support\Str::limit($lab->description, 110) }}</p>
                                    <a href="{{ route('facilities.index') }}" class="th-btn style-border1 th-icon">Rincian Lab</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
