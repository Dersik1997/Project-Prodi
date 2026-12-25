@extends('frontend.layouts.app')

@section('title', 'Kurikulum & Silabus OBE — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Kurikulum & Mata Kuliah'])

    <style>
        .obe-table-wrap {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #dbeafe;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(13, 71, 161, 0.05);
        }
        .obe-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }
        .obe-table thead th {
            background: linear-gradient(135deg, #0D47A1 0%, #1976D2 100%);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            padding: 13px 16px;
            border: none;
            white-space: nowrap;
        }
        .obe-table tbody td {
            padding: 13px 16px;
            border: none;
            border-bottom: 1px solid #eff6ff;
            vertical-align: middle;
        }
        .obe-table tbody tr:last-child td {
            border-bottom: none;
        }
        .obe-table tbody tr:hover {
            background-color: rgba(33, 150, 243, 0.045);
        }
        .obe-code-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 8px;
            background: #eff6ff;
            color: #0D47A1;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.02em;
        }
        .obe-cpl-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            background: #f0f7ff;
            color: #0D47A1;
            border: 1px solid #90CAF9;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.25;
        }
    </style>

    <section class="space">
        <div class="container th-container4">
            <div class="row justify-content-between align-items-end mb-30 gy-3">
                <div class="col-lg-7">
                    <span class="sub-title">KURIKULUM OUTCOME-BASED EDUCATION (OBE)</span>
                    <h2 class="sec-title mb-2">Sebaran Mata Kuliah Semester 1 – 8</h2>
                    <p class="mb-0">Kurikulum Program Studi Teknik Informatika UMMI memadukan penguasaan teori ilmu komputer, praktikum laboratorium, proyek rekayasa perangkat lunak &amp; sistem cerdas, serta nilai Al-Islam dan Kemuhammadiyahan.</p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ route('documents.index', ['kategori' => 'kurikulum']) }}" class="th-btn th-icon">Unduh Dokumen Kurikulum (PDF)</a>
                </div>
            </div>

            @php
                $wajibCount = $courses->where('course_nature', 'Wajib')->count();
                $pilihanCount = $courses->where('course_nature', 'Pilihan')->count();
                $wajibSks = $courses->where('course_nature', 'Wajib')->sum('total_credits');
                $pilihanSks = $courses->where('course_nature', 'Pilihan')->sum('total_credits');
            @endphp

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-white shadow-sm h-100">
                        <div class="text-muted small">Total Mata Kuliah</div>
                        <div class="fs-4 fw-bold text-primary">{{ $courses->count() }} MK</div>
                        <div class="small text-muted">{{ $wajibCount }} Wajib &middot; {{ $pilihanCount }} Pilihan</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-white shadow-sm h-100">
                        <div class="text-muted small">Total Bobot SKS</div>
                        <div class="fs-4 fw-bold text-primary">{{ $courses->sum('total_credits') }} SKS</div>
                        <div class="small text-muted">{{ $wajibSks }} Wajib &middot; {{ $pilihanSks }} Pilihan</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-white shadow-sm h-100">
                        <div class="text-muted small">Rumpun Keilmuan</div>
                        <div class="fs-4 fw-bold text-primary">{{ $knowledgeAreas->count() }} Rumpun</div>
                        <div class="small text-muted">Selaras Standar ACM/IEEE</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-white shadow-sm h-100">
                        <div class="text-muted small">Capaian Lulusan</div>
                        <div class="fs-4 fw-bold text-primary">{{ count($cpls) }} CPL</div>
                        <div class="small text-muted">Berbasis Outcome-Based Education</div>
                    </div>
                </div>
            </div>

            <form action="{{ route('curriculum') }}" method="GET" class="p-3 mb-4 rounded-4 border bg-light">
                <div class="row g-2 align-items-stretch">
                    <div class="col-lg-5">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-3 h-100" placeholder="Cari kode MK, nama mata kuliah, atau rumpun...">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <select name="sifat" class="form-select rounded-3 h-100" onchange="this.form.submit()">
                            <option value="">Semua Sifat</option>
                            <option value="Wajib" {{ request('sifat') === 'Wajib' ? 'selected' : '' }}>Wajib</option>
                            <option value="Pilihan" {{ request('sifat') === 'Pilihan' ? 'selected' : '' }}>Pilihan</option>
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <select name="rumpun" class="form-select rounded-3 h-100" onchange="this.form.submit()">
                            <option value="">Semua Rumpun Keilmuan</option>
                            @foreach ($knowledgeAreas as $area)
                                <option value="{{ $area }}" {{ request('rumpun') === $area ? 'selected' : '' }}>{{ $area }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="th-btn w-100 h-100 d-flex align-items-center justify-content-center" style="min-height: 55px; padding-top: 0; padding-bottom: 0;">Filter</button>
                        @if (request()->hasAny(['q', 'sifat', 'rumpun', 'category']))
                            <a href="{{ route('curriculum') }}" class="btn btn-outline-secondary rounded-3 h-100 d-flex align-items-center justify-content-center px-3" title="Reset Filter">Reset</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="accordion" id="curriculumAccordion">
                @for ($sem = 1; $sem <= 8; $sem++)
                    @php
                        $semCourses = $groupedBySemester->get($sem, collect());
                        $semSks = $semCourses->sum('total_credits');
                        $isOpen = $sem <= 2 || request()->hasAny(['q', 'sifat', 'rumpun', 'category']);
                    @endphp
                    @if ($semCourses->count() > 0)
                        <div class="accordion-card style2 mb-3 rounded-4 overflow-hidden {{ $isOpen ? 'active' : '' }}">
                            <div class="accordion-header" id="sem-head-{{ $sem }}">
                                <button class="accordion-button {{ $isOpen ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#sem-body-{{ $sem }}">
                                    <span class="fw-bold me-1" style="color: #0D47A1;">Semester {{ $sem }}:</span> {{ $semCourses->count() }} Mata Kuliah (Total {{ $semSks }} SKS)
                                </button>
                            </div>
                            <div id="sem-body-{{ $sem }}" class="accordion-collapse collapse {{ $isOpen ? 'show' : '' }}">
                                <div class="accordion-body pt-3">
                                    <div class="obe-table-wrap">
                                        <div class="table-responsive">
                                            <table class="obe-table">
                                                <thead>
                                                    <tr>
                                                        <th>Kode MK</th>
                                                        <th>Mata Kuliah</th>
                                                        <th>SKS (T/P)</th>
                                                        <th>Sifat</th>
                                                        <th>Rumpun Keilmuan</th>
                                                        <th>Pemetaan CPL</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($semCourses as $mk)
                                                        <tr>
                                                            <td class="text-nowrap"><span class="obe-code-pill">{{ $mk->code }}</span></td>
                                                            <td>
                                                                <div class="fw-bold text-dark">{{ $mk->name }}</div>
                                                                @if ($mk->english_name)
                                                                    <div class="text-muted fst-italic" style="font-size: 12.5px;">{{ $mk->english_name }}</div>
                                                                @endif
                                                                @if ($mk->prerequisite)
                                                                    <div class="mt-1">
                                                                        <span class="d-inline-block rounded-pill px-2 py-1" style="background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; font-size: 11px; line-height: 1.3;">Prasyarat: {{ $mk->prerequisite }}</span>
                                                                    </div>
                                                                @endif
                                                            </td>
                                                            <td class="text-nowrap">
                                                                <strong style="color: #0D47A1;">{{ $mk->total_credits }} SKS</strong>
                                                                <span class="text-muted" style="font-size: 12px;">({{ $mk->credits_theory }}/{{ $mk->credits_lab }})</span>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                @if ($mk->course_nature === 'Pilihan')
                                                                    <span class="d-inline-block rounded-pill px-3 py-1 fw-semibold" style="background-color: #facc15; color: #0D47A1; font-size: 12px; line-height: 1.3;">Pilihan</span>
                                                                @else
                                                                    <span class="d-inline-block rounded-pill px-3 py-1 fw-semibold" style="background-color: #e3f2fd; color: #0D47A1; border: 1px solid #90CAF9; font-size: 12px; line-height: 1.3;">Wajib</span>
                                                                @endif
                                                            </td>
                                                            <td style="font-size: 13px; color: #334155;">{{ $mk->knowledge_area ?: $mk->category }}</td>
                                                            <td>
                                                                @if (!empty($mk->cpl_codes))
                                                                    <div class="d-flex flex-wrap gap-1">
                                                                        @foreach ($mk->cpl_codes as $cplCode)
                                                                            <span class="obe-cpl-pill">{{ $cplCode }}</span>
                                                                        @endforeach
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted small">-</span>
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
                        </div>
                    @endif
                @endfor

                @if ($courses->isEmpty())
                    <div class="text-center p-5 border rounded-4 bg-light">
                        <p class="mb-2 fw-semibold">Tidak ada mata kuliah yang sesuai dengan filter.</p>
                        <a href="{{ route('curriculum') }}" class="th-btn">Tampilkan Semua Mata Kuliah</a>
                    </div>
                @endif
            </div>

            @if (!empty($cpls))
                <div class="mt-60">
                    <div class="mb-4">
                        <span class="sub-title">CAPAIAN PEMBELAJARAN LULUSAN (CPL) &amp; CPMK</span>
                        <h3 class="sec-title mb-2">Profil Capaian Pembelajaran OBE</h3>
                        <p class="mb-0 text-muted">Setiap mata kuliah dipetakan terhadap 10 Capaian Pembelajaran Lulusan (CPL01–CPL10) beserta Capaian Pembelajaran Mata Kuliah (CPMK) terkait.</p>
                    </div>

                    <div class="accordion" id="cplAccordion">
                        @foreach ($cpls as $idx => $cpl)
                            <div class="accordion-card style2 mb-2 rounded-4 overflow-hidden {{ $idx === 0 ? 'active' : '' }}">
                                <div class="accordion-header" id="cpl-head-{{ $cpl['code'] }}">
                                    <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#cpl-body-{{ $cpl['code'] }}">
                                        <span class="d-inline-block rounded-pill px-3 py-1 me-2 fw-semibold" style="background-color: #0D47A1; color: #fff; font-size: 12px; line-height: 1.3; flex-shrink: 0;">{{ $cpl['code'] }}</span>
                                        <span class="text-start">{{ \Illuminate\Support\Str::limit($cpl['description'], 115) }}</span>
                                    </button>
                                </div>
                                <div id="cpl-body-{{ $cpl['code'] }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}">
                                    <div class="accordion-body pt-3">
                                        <p class="fw-semibold text-dark mb-3">{{ $cpl['description'] }}</p>
                                        @if (!empty($cpl['cpmks']))
                                            <div class="obe-table-wrap">
                                                <div class="table-responsive">
                                                    <table class="obe-table">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 140px;">Kode CPMK</th>
                                                                <th>Deskripsi Capaian Pembelajaran Mata Kuliah</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($cpl['cpmks'] as $cpmk)
                                                                <tr>
                                                                    <td class="text-nowrap"><span class="obe-code-pill">{{ $cpmk['code'] }}</span></td>
                                                                    <td style="color: #334155;">{{ $cpmk['description'] }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-60">
                <div class="mb-4">
                    <span class="sub-title">STANDAR PENILAIAN CAPAIAN PEMBELAJARAN (ACM / BLOOM'S FOR COMPUTING)</span>
                    <h3 class="sec-title mb-2">Panduan Taksonomi Bloom pada Pemetaan CPL</h3>
                    <p class="mb-0 text-muted">Setiap CPL &amp; CPMK Program Studi Teknik Informatika UMMI menggunakan tingkat taksonomi Bloom (Ranah Kognitif C1–C6 dan Afektif A1–A5) yang selaras dengan rujukan kurikulum ACM/IEEE serta karakter Al-Islam dan Kemuhammadiyahan.</p>
                </div>

                @php
                    $cognitiveLevels = [
                        [
                            'code' => 'C1',
                            'name' => 'Remembering',
                            'meaning' => 'Mengingat fakta, istilah, sintaks, atau spesifikasi dasar komputasi.',
                            'example' => 'Menyebutkan notasi dasar, definisi komponen arsitektur, konsep literasi digital, dan perintah CLI.',
                            'cpls' => ['CPL02', 'CPL05'],
                        ],
                        [
                            'code' => 'C2',
                            'name' => 'Understanding',
                            'meaning' => 'Menjelaskan makna konsep, alur sistem, atau desain teoritis secara akurat.',
                            'example' => 'Memahami cara kerja sistem komputer serta menguasai konsep teoritis Informatika/Ilmu Komputer untuk desain & simulasi aplikasi multi-platform.',
                            'cpls' => ['CPL03', 'CPL05'],
                        ],
                        [
                            'code' => 'C3',
                            'name' => 'Applying',
                            'meaning' => 'Menerapkan algoritma, pola desain, atau kakas komputasi pada kasus nyata.',
                            'example' => 'Menerapkan metode/algoritma pemecahan masalah, menyusun deskripsi saintifik (skripsi/artikel), membuat UI, serta mengimplementasikan solusi computing.',
                            'cpls' => ['CPL03', 'CPL07', 'CPL08', 'CPL09', 'CPL10'],
                        ],
                        [
                            'code' => 'C4',
                            'name' => 'Analyzing',
                            'meaning' => 'Mengurai sistem/masalah kompleks, menelusuri dependensi, dan mengidentifikasi akar persoalan.',
                            'example' => 'Menganalisis persoalan computing kompleks untuk solusi proyek TI transdisiplin serta menganalisis kebutuhan antarmuka pengguna.',
                            'cpls' => ['CPL04', 'CPL08', 'CPL09'],
                        ],
                        [
                            'code' => 'C5',
                            'name' => 'Evaluating',
                            'meaning' => 'Menilai kelayakan, ketepatan, usability, dan efisiensi solusi berbasis kriteria terukur.',
                            'example' => 'Mengevaluasi kebutuhan computing, mengevaluasi usability UI/aplikasi interaktif, serta mengevaluasi solusi multi-platform organisasi.',
                            'cpls' => ['CPL08', 'CPL09', 'CPL10'],
                        ],
                        [
                            'code' => 'C6',
                            'name' => 'Creating',
                            'meaning' => 'Merancang, menyusun, dan mengembangkan artefak atau sistem komputasi yang utuh dan orisinal.',
                            'example' => 'Merancang solusi inovatif, merancang antarmuka pengguna & aplikasi interaktif, serta mengembangkan solusi computing multi-platform.',
                            'cpls' => ['CPL04', 'CPL09', 'CPL10'],
                        ],
                    ];

                    $affectiveLevels = [
                        [
                            'code' => 'A1',
                            'name' => 'Receiving',
                            'meaning' => 'Terbuka terhadap code review, masukan pengguna, standar etika, dan isu sosial TI.',
                            'example' => 'Menunjukkan keterbukaan terhadap kebutuhan pengguna, wawasan transdisiplin, serta nilai-nilai keislaman dan kemuhammadiyahan.',
                            'cpls' => ['CPL01', 'CPL04', 'CPL09'],
                        ],
                        [
                            'code' => 'A2',
                            'name' => 'Responding',
                            'meaning' => 'Aktif berpartisipasi dalam diskusi teknis, presentasi desain, serta penulisan dokumentasi.',
                            'example' => 'Berkomunikasi secara efektif dan melakukan presentasi gagasan teknis dengan baik secara lisan maupun tertulis (CPMK063).',
                            'cpls' => ['CPL02', 'CPL06'],
                        ],
                        [
                            'code' => 'A3',
                            'name' => 'Valuing',
                            'meaning' => 'Menjunjung privasi data, hak cipta/lisensi, etika akademik, dan kolaborasi tim yang sehat.',
                            'example' => 'Bekerja sama dan berkolaborasi secara konstruktif dalam tim proyek TI serta mematuhi norma hukum & sosial (CPMK012, CPMK061).',
                            'cpls' => ['CPL01', 'CPL06'],
                        ],
                        [
                            'code' => 'A4',
                            'name' => 'Organization',
                            'meaning' => 'Menyelaraskan prioritas kerja, manajemen risiko, etika profesi, dan tanggung jawab tim.',
                            'example' => 'Mengelola kelompok maupun diri sendiri secara disiplin dan terstruktur dalam penyelesaian proyek TI (CPMK013, CPMK061, CPMK062).',
                            'cpls' => ['CPL01', 'CPL06'],
                        ],
                        [
                            'code' => 'A5',
                            'name' => 'Characterization',
                            'meaning' => 'Menjadikan integritas, akuntabilitas sistem, dan responsible computing sebagai karakter kerja.',
                            'example' => 'Menguasai dan menginternalisasi nilai-nilai keislaman dan kemuhammadiyahan serta ketaqwaan secara konsisten dalam kehidupan pribadi & bermasyarakat.',
                            'cpls' => ['CPL01'],
                        ],
                    ];
                @endphp

                <div class="mb-4">
                    <h4 class="h5 fw-bold mb-2" style="color: #0D47A1;">1. Ranah Kognitif (Cognitive Domain &mdash; C1 s.d. C6)</h4>
                    <p class="text-muted mb-3">Dalam rujukan kurikulum ACM (<em>Bloom's for Computing</em>), ranah kognitif menyatakan kedalaman penguasaan konsep dan pemecahan masalah komputasi yang diperkaya dengan praktik informatika (seperti <em>trace</em>, <em>debug</em>, <em>implement</em>, <em>deploy</em>, <em>evaluate</em>).</p>
                    <div class="obe-table-wrap">
                        <div class="table-responsive">
                            <table class="obe-table">
                                <thead>
                                    <tr>
                                        <th style="width: 170px;">Level</th>
                                        <th style="width: 30%;">Makna Konteks Informatika (ACM)</th>
                                        <th>Contoh Aktivitas &amp; Implementasi di Kurikulum</th>
                                        <th style="width: 190px;">Pemetaan CPL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cognitiveLevels as $item)
                                        <tr>
                                            <td class="text-nowrap">
                                                <span class="obe-code-pill me-1">{{ $item['code'] }}</span>
                                                <span class="fw-semibold text-dark">{{ $item['name'] }}</span>
                                            </td>
                                            <td style="font-size: 13.5px; color: #334155;">{{ $item['meaning'] }}</td>
                                            <td style="font-size: 13.5px; color: #334155;">{{ $item['example'] }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach ($item['cpls'] as $cplCode)
                                                        <span class="obe-cpl-pill">{{ $cplCode }}</span>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="h5 fw-bold mb-2" style="color: #0D47A1;">2. Ranah Afektif (Affective Domain &amp; Dispositions &mdash; A1 s.d. A5)</h4>
                    <p class="text-muted mb-3">Mengacu pada <em>11 dispositions</em> ACM CC2020 (<em>collaborative</em>, <em>meticulous</em>, <em>professional</em>, <em>responsible</em>, <em>self-directed</em>, dll.) serta adaptasi taksonomi afektif Krathwohl untuk mengoperasionalkan sikap profesional dan nilai tekno-religi.</p>
                    <div class="obe-table-wrap">
                        <div class="table-responsive">
                            <table class="obe-table">
                                <thead>
                                    <tr>
                                        <th style="width: 170px;">Level</th>
                                        <th style="width: 30%;">Makna Sikap &amp; Disposisi</th>
                                        <th>Contoh Implementasi pada CPL / CPMK Prodi</th>
                                        <th style="width: 190px;">Pemetaan CPL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($affectiveLevels as $item)
                                        <tr>
                                            <td class="text-nowrap">
                                                <span class="d-inline-block rounded-3 px-2 py-1 fw-bold me-1" style="background-color: #fef9c3; color: #0D47A1; border: 1px solid #facc15; font-size: 13px;">{{ $item['code'] }}</span>
                                                <span class="fw-semibold text-dark">{{ $item['name'] }}</span>
                                            </td>
                                            <td style="font-size: 13.5px; color: #334155;">{{ $item['meaning'] }}</td>
                                            <td style="font-size: 13.5px; color: #334155;">{{ $item['example'] }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach ($item['cpls'] as $cplCode)
                                                        <span class="obe-cpl-pill">{{ $cplCode }}</span>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
