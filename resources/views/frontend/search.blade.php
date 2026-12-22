@extends('frontend.layouts.app')

@section('title', ($query ? 'Pencarian: ' . $query : 'Pencarian Terpadu') . ' — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => 'Pencarian Terpadu',
        'subtitle' => $query ? 'Kata kunci: "' . \Illuminate\Support\Str::limit($query, 32) . '"' : 'Cari Informasi Prodi',
    ])

    <section class="space">
        <div class="container">
            <!-- Kotak Pencarian Utama -->
            <div class="p-4 p-lg-5 rounded-4 border mb-45" style="background-color: #F7F9FC; border-color: #DCE4EE !important;">
                <div class="row justify-content-center">
                    <div class="col-xl-9">
                        <form action="{{ route('search') }}" method="GET" class="mb-3">
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <input type="text" name="q" value="{{ $query }}" class="form-control" placeholder="Ketik nama dosen, mata kuliah, berita, judul penelitian, atau dokumen SK..." style="height: 52px; border-radius: 10px; background: #FFFFFF; border: 1px solid #CBD5E1; font-size: 15.5px;" autofocus>
                                <button type="submit" class="th-btn px-4" style="height: 52px; border-radius: 10px; white-space: nowrap;">
                                    <i class="fa-regular fa-magnifying-glass me-1"></i> Cari Sekarang
                                </button>
                            </div>
                        </form>

                        <div class="d-flex flex-wrap align-items-center gap-2" style="font-size: 13px;">
                            <span class="text-secondary fw-semibold">Topik Populer:</span>
                            @foreach (['Kecerdasan Buatan', 'Rekayasa Perangkat Lunak', 'Akreditasi', 'Skripsi', 'SINTA', 'Kurikulum', 'Beasiswa'] as $kw)
                                <a href="{{ route('search', ['q' => $kw]) }}" class="px-3 py-1 rounded-pill border bg-white text-dark text-decoration-none fw-medium" style="font-size: 12.5px;">
                                    {{ $kw }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            @if ($query === '')
                <div class="text-center py-5">
                    <div class="mb-3" style="font-size: 42px; color: #1E4FA3;"><i class="fa-regular fa-compass"></i></div>
                    <h3 class="h4">Jelajahi Seluruh Informasi Program Studi dalam Satu Pencarian</h3>
                    <p class="text-secondary mx-auto" style="max-width: 560px;">
                        Masukkan kata kunci di atas untuk mencari profil dosen, mata kuliah kurikulum OBE, konsentrasi studi, publikasi penelitian, agenda kegiatan, berita, hingga dokumen resmi yang dapat diunduh.
                    </p>
                </div>
            @elseif ($totalResults === 0)
                <div class="text-center py-5 px-3 rounded-4 border bg-white">
                    <div class="mb-3" style="font-size: 40px; color: #64748B;"><i class="fa-regular fa-file-magnifying-glass"></i></div>
                    <h3 class="h4">Tidak ditemukan hasil untuk "{{ $query }}"</h3>
                    <p class="text-secondary mx-auto mb-4" style="max-width: 520px;">
                        Coba gunakan kata kunci yang lebih umum (misalnya <strong>AI</strong>, <strong>Cloud</strong>, <strong>Pedoman</strong>, atau nama belakang dosen).
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('curriculum') }}" class="th-btn style-border1">Lihat Kurikulum</a>
                        <a href="{{ route('lecturers.index') }}" class="th-btn style-border1">Direktori Dosen</a>
                        <a href="{{ route('documents.index') }}" class="th-btn style-border1">Pusat Berkas</a>
                    </div>
                </div>
            @else
                <!-- Ringkasan Jumlah Hasil per Modul -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
                    <div>
                        <h2 class="h4 mb-1">Ditemukan <span style="color: #1E4FA3;">{{ $totalResults }}</span> hasil untuk "{{ $query }}"</h2>
                        <p class="text-secondary mb-0" style="font-size: 14px;">Menampilkan hasil relevan lintas modul akademik, SDM, Tridharma, dan dokumen resmi.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2" style="font-size: 13px;">
                        @if ($lecturers->count()) <a href="#sec-dosen" class="px-3 py-1 rounded-pill border bg-light text-dark fw-semibold text-decoration-none">Dosen ({{ $lecturers->count() }})</a> @endif
                        @if ($programs->count()) <a href="#sec-program" class="px-3 py-1 rounded-pill border bg-light text-dark fw-semibold text-decoration-none">Program ({{ $programs->count() }})</a> @endif
                        @if ($courses->count()) <a href="#sec-mk" class="px-3 py-1 rounded-pill border bg-light text-dark fw-semibold text-decoration-none">Mata Kuliah ({{ $courses->count() }})</a> @endif
                        @if ($documents->count()) <a href="#sec-berkas" class="px-3 py-1 rounded-pill border bg-light text-dark fw-semibold text-decoration-none">Berkas ({{ $documents->count() }})</a> @endif
                        @if ($researches->count()) <a href="#sec-riset" class="px-3 py-1 rounded-pill border bg-light text-dark fw-semibold text-decoration-none">Penelitian ({{ $researches->count() }})</a> @endif
                        @if ($posts->count()) <a href="#sec-berita" class="px-3 py-1 rounded-pill border bg-light text-dark fw-semibold text-decoration-none">Berita ({{ $posts->count() }})</a> @endif
                        @if ($events->count()) <a href="#sec-agenda" class="px-3 py-1 rounded-pill border bg-light text-dark fw-semibold text-decoration-none">Agenda &amp; PkM ({{ $events->count() }})</a> @endif
                    </div>
                </div>

                @if ($lecturers->count() > 0)
                    <div class="mb-5" id="sec-dosen">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-chalkboard-user text-primary me-2"></i>Dosen &amp; Tenaga Pendidik ({{ $lecturers->count() }})</h3>
                        <div class="row g-3">
                            @foreach ($lecturers as $lec)
                                <div class="col-lg-4 col-md-6">
                                    <a href="{{ route('lecturers.show', $lec->slug) }}" class="d-flex align-items-center gap-3 p-3 rounded-3 border bg-white text-decoration-none h-100">
                                        <img src="{{ $lec->photo_url }}" alt="{{ $lec->name }}" style="width: 60px; height: 60px; border-radius: 10px; object-fit: cover; object-position: top; flex-shrink: 0;">
                                        <div class="min-w-0">
                                            <div class="fw-bold text-dark">{{ $lec->name }}</div>
                                            <div class="text-primary fw-semibold" style="font-size: 13px;">{{ $lec->display_position }}</div>
                                            <div class="text-muted text-truncate" style="font-size: 12.5px;">{{ $lec->expertise }}</div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($programs->count() > 0)
                    <div class="mb-5" id="sec-program">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-graduation-cap text-primary me-2"></i>Konsentrasi &amp; Program Akademik ({{ $programs->count() }})</h3>
                        <div class="row g-3">
                            @foreach ($programs as $prog)
                                <div class="col-md-6">
                                    <div class="p-4 rounded-3 border bg-white h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <span class="badge bg-primary mb-2">{{ $prog->category }}</span>
                                            <h4 class="h5 mb-2"><a href="{{ route('programs.show', $prog->slug) }}" class="text-dark text-decoration-none">{{ $prog->title }}</a></h4>
                                            <p class="text-secondary mb-3" style="font-size: 14.5px;">{{ \Illuminate\Support\Str::limit($prog->excerpt, 140) }}</p>
                                        </div>
                                        <a href="{{ route('programs.show', $prog->slug) }}" class="fw-semibold text-primary text-decoration-none" style="font-size: 14px;">Lihat Detail Konsentrasi <i class="fa-regular fa-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($courses->count() > 0)
                    <div class="mb-5" id="sec-mk">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-book-open text-primary me-2"></i>Mata Kuliah Kurikulum OBE ({{ $courses->count() }})</h3>
                        <div class="table-responsive rounded-3 border bg-white">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th>Semester</th>
                                        <th>SKS</th>
                                        <th>Kategori</th>
                                        <th>Dosen Pengampu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($courses as $mk)
                                        <tr>
                                            <td class="fw-bold text-primary">{{ $mk->code }}</td>
                                            <td class="fw-semibold">{{ $mk->name }}</td>
                                            <td>Semester {{ $mk->semester }}</td>
                                            <td>{{ $mk->total_credits }} SKS</td>
                                            <td><span class="badge bg-light text-dark border">{{ $mk->category }}</span></td>
                                            <td>{{ $mk->lecturer?->name ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if ($documents->count() > 0)
                    <div class="mb-5" id="sec-berkas">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-file-arrow-down text-primary me-2"></i>Dokumen, Formulir &amp; SK Akreditasi ({{ $documents->count() }})</h3>
                        <div class="row g-3">
                            @foreach ($documents as $doc)
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border bg-white d-flex align-items-center justify-content-between gap-3 h-100">
                                        <div>
                                            <span class="badge bg-light text-primary border mb-1">{{ strtoupper($doc->category) }} &bull; {{ $doc->file_type ?: 'PDF' }}</span>
                                            <div class="fw-bold text-dark">{{ $doc->title }}</div>
                                            @if ($doc->document_number)
                                                <div class="text-muted" style="font-size: 12.5px;">No: {{ $doc->document_number }}</div>
                                            @endif
                                        </div>
                                        <a href="{{ route('documents.download', $doc) }}" class="th-btn style-border1 px-3 py-2" style="font-size: 13.5px; white-space: nowrap;">
                                            <i class="fa-solid fa-download me-1"></i> Unduh
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($researches->count() > 0)
                    <div class="mb-5" id="sec-riset">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-microscope text-primary me-2"></i>Penelitian &amp; Publikasi Ilmiah ({{ $researches->count() }})</h3>
                        <div class="row g-3">
                            @foreach ($researches as $res)
                                <div class="col-md-6">
                                    <div class="p-4 rounded-3 border bg-white h-100">
                                        <span class="badge bg-light text-dark border mb-2">{{ $res->category }} &bull; {{ $res->year }}</span>
                                        <h4 class="h6 fw-bold mb-2"><a href="{{ route('researches.show', $res->slug) }}" class="text-dark text-decoration-none">{{ $res->title }}</a></h4>
                                        <div class="text-secondary mb-2" style="font-size: 13.5px;"><i class="fa-regular fa-user me-1"></i> {{ $res->lead_researcher }}</div>
                                        <a href="{{ route('researches.show', $res->slug) }}" class="fw-semibold text-primary text-decoration-none" style="font-size: 13.5px;">Baca Abstrak &amp; Publikasi <i class="fa-regular fa-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($posts->count() > 0)
                    <div class="mb-5" id="sec-berita">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-regular fa-newspaper text-primary me-2"></i>Berita &amp; Pengumuman ({{ $posts->count() }})</h3>
                        <div class="row g-3">
                            @foreach ($posts as $post)
                                <div class="col-lg-4 col-md-6">
                                    <div class="p-3 rounded-3 border bg-white h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="text-muted mb-1" style="font-size: 12.5px;">{{ optional($post->published_at)->format('d M Y') }} &bull; {{ $post->category?->name ?: 'Pengumuman' }}</div>
                                            <h4 class="h6 fw-bold mb-2"><a href="{{ route('posts.show', $post->slug) }}" class="text-dark text-decoration-none">{{ $post->title }}</a></h4>
                                            <p class="text-secondary mb-3" style="font-size: 13.5px;">{{ \Illuminate\Support\Str::limit($post->excerpt, 105) }}</p>
                                        </div>
                                        <a href="{{ route('posts.show', $post->slug) }}" class="fw-semibold text-primary text-decoration-none" style="font-size: 13.5px;">Baca Artikel <i class="fa-regular fa-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($events->count() > 0)
                    <div class="mb-2" id="sec-agenda">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-regular fa-calendar-star text-primary me-2"></i>Agenda &amp; Pengabdian Masyarakat ({{ $events->count() }})</h3>
                        <div class="row g-3">
                            @foreach ($events as $ev)
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border bg-white h-100 d-flex align-items-center justify-content-between gap-3">
                                        <div>
                                            <span class="badge {{ $ev->type === 'pengabdian' ? 'bg-success' : 'bg-primary' }} mb-1">{{ $ev->category_label }}</span>
                                            <div class="fw-bold"><a href="{{ route('events.show', $ev->slug) }}" class="text-dark text-decoration-none">{{ $ev->title }}</a></div>
                                            <div class="text-muted" style="font-size: 12.5px;">{{ $ev->event_date->format('d M Y') }} &bull; {{ $ev->location }}</div>
                                        </div>
                                        <a href="{{ route('events.show', $ev->slug) }}" class="th-btn style-border1 px-3 py-2" style="font-size: 13px; white-space: nowrap;">Rincian</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
