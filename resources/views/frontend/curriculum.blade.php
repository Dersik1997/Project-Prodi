@extends('frontend.layouts.app')

@section('title', 'Kurikulum & Silabus OBE — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Kurikulum & Mata Kuliah'])

    <section class="space">
        <div class="container th-container4">
            <div class="row justify-content-between align-items-end mb-40 gy-3">
                <div class="col-lg-7">
                    <span class="sub-title">KURIKULUM OUTCOME-BASED EDUCATION (OBE)</span>
                    <h2 class="sec-title mb-2">Sebaran Mata Kuliah Semester 1 – 8</h2>
                    <p class="mb-0">Total {{ $courses->count() }} mata kuliah aktif ({{ $courses->sum('total_credits') }} SKS terdaftar) dirancang memadukan penguasaan teori ilmu komputer dan praktikum laboratorium.</p>
                </div>
                <div class="col-lg-5">
                    <form action="{{ route('curriculum') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode atau mata kuliah...">
                        <button type="submit" class="th-btn">Cari</button>
                    </form>
                </div>
            </div>

            <div class="accordion" id="curriculumAccordion">
                @for ($sem = 1; $sem <= 8; $sem++)
                    @php
                        $semCourses = $groupedBySemester->get($sem, collect());
                        $semSks = $semCourses->sum('total_credits');
                    @endphp
                    @if ($semCourses->count() > 0)
                        <div class="accordion-card style2 mb-3 {{ $sem <= 2 ? 'active' : '' }}">
                            <div class="accordion-header" id="sem-head-{{ $sem }}">
                                <button class="accordion-button {{ $sem <= 2 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#sem-body-{{ $sem }}">
                                    Semester {{ $sem }} &mdash; {{ $semCourses->count() }} Mata Kuliah (Total {{ $semSks }} SKS)
                                </button>
                            </div>
                            <div id="sem-body-{{ $sem }}" class="accordion-collapse collapse {{ $sem <= 2 ? 'show' : '' }}">
                                <div class="accordion-body pt-3">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Kode MK</th>
                                                    <th>Mata Kuliah &amp; Silabus Ringkas</th>
                                                    <th>SKS (T/P)</th>
                                                    <th>Kelompok</th>
                                                    <th>Dosen Koordinator</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($semCourses as $mk)
                                                    <tr>
                                                        <td class="fw-bold text-primary">{{ $mk->code }}</td>
                                                        <td>
                                                            <div class="fw-bold text-dark">{{ $mk->name }}</div>
                                                            @if ($mk->description)
                                                                <div class="text-muted" style="font-size: 13px;">{{ $mk->description }}</div>
                                                            @endif
                                                        </td>
                                                        <td class="text-nowrap"><strong>{{ $mk->total_credits }} SKS</strong> ({{ $mk->credits_theory }}/{{ $mk->credits_lab }})</td>
                                                        <td><span class="badge bg-light text-dark border">{{ $mk->category }}</span></td>
                                                        <td>
                                                            @if ($mk->lecturer)
                                                                <a href="{{ route('lecturers.show', $mk->lecturer->slug) }}" class="text-decoration-none">{{ $mk->lecturer->name }}</a>
                                                            @else
                                                                Tim Dosen TI
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endfor
            </div>

            <div class="mt-40 text-center">
                <a href="{{ route('documents.index', ['kategori' => 'kurikulum']) }}" class="th-btn th-icon">Unduh Dokumen Kurikulum Lengkap (PDF)</a>
            </div>
        </div>
    </section>
@endsection
