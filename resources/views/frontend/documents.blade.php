@extends('frontend.layouts.app')

@section('title', 'Berkas Akademik, Formulir & SK Akreditasi — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Berkas & Dokumen Resmi'])

    <section class="space">
        <div class="container th-container4">
            <div class="row justify-content-between align-items-end mb-40 gy-3">
                <div class="col-lg-7">
                    <span class="sub-title">PUSAT UNDUHAN SIVITAS AKADEMIKA</span>
                    <h2 class="sec-title mb-2">Pedoman Akademik, Formulir &amp; SK Akreditasi</h2>
                    <p class="mb-0">Unduh berkas resmi Program Studi Teknik Informatika UMMI untuk keperluan perkuliahan, kerja praktik, skripsi, maupun legalitas akreditasi.</p>
                </div>
                <div class="col-lg-5">
                    <form action="{{ route('documents.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul dokumen atau nomor SK...">
                        <button type="submit" class="th-btn">Cari</button>
                    </form>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-40">
                <a href="{{ route('documents.index') }}" class="th-btn {{ !$activeCategory ? '' : 'style-border1' }}">Semua Berkas</a>
                <a href="{{ route('documents.index', ['kategori' => 'pedoman']) }}" class="th-btn {{ $activeCategory === 'pedoman' ? '' : 'style-border1' }}">Pedoman Akademik</a>
                <a href="{{ route('documents.index', ['kategori' => 'formulir']) }}" class="th-btn {{ $activeCategory === 'formulir' ? '' : 'style-border1' }}">Formulir Layanan</a>
                <a href="{{ route('documents.index', ['kategori' => 'akreditasi']) }}" class="th-btn {{ $activeCategory === 'akreditasi' ? '' : 'style-border1' }}">SK &amp; Akreditasi</a>
                <a href="{{ route('documents.index', ['kategori' => 'kurikulum']) }}" class="th-btn {{ $activeCategory === 'kurikulum' ? '' : 'style-border1' }}">Kurikulum &amp; RPS</a>
            </div>

            <div class="row gy-3">
                @forelse ($documents as $doc)
                    <div class="col-12">
                        <div class="p-4 rounded-3 border bg-white d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px; background: #EDF3FC; color: #1E4FA3; font-size: 22px;">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="badge bg-primary">{{ $doc->category_label }}</span>
                                        @if ($doc->document_number)
                                            <span class="text-muted" style="font-size: 13px;">No: {{ $doc->document_number }}</span>
                                        @endif
                                        <span class="text-muted" style="font-size: 13px;">&bull; Tahun {{ $doc->published_year }}</span>
                                    </div>
                                    <h4 class="h5 mb-1">{{ $doc->title }}</h4>
                                    <p class="mb-0 text-secondary" style="font-size: 14.5px;">{{ $doc->description }}</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                <div class="text-lg-end">
                                    <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $doc->file_type }} &bull; {{ $doc->file_size }}</div>
                                    <div class="text-muted" style="font-size: 12.5px;">{{ number_format($doc->download_count) }}x diunduh</div>
                                </div>
                                <a href="{{ route('documents.download', $doc) }}" class="th-btn">
                                    <i class="fa-solid fa-download me-2"></i>Unduh
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>Belum ada berkas pada kategori ini.</h4>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
