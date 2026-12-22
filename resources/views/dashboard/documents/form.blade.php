@extends('dashboard.layouts.app')

@section('title', $document->exists ? 'Edit Dokumen' : 'Unggah Dokumen')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.documents.index') }}">Berkas &amp; Akreditasi</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $document->exists ? 'Edit' : 'Unggah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">PUSAT DOKUMEN RESMI</div>
            <h1 class="adm-page-title">{{ $document->exists ? 'Edit Metadata / Berkas Dokumen' : 'Unggah Dokumen Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.documents.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $document->exists ? route('dashboard.documents.update', $document) : route('dashboard.documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($document->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Informasi Dokumen</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="adm-label">Judul Dokumen <span class="req">*</span></label>
                                <input type="text" name="title" class="adm-input" value="{{ old('title', $document->title) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Nomor Surat Keputusan / Kode Berkas</label>
                                <input type="text" name="document_number" class="adm-input" value="{{ old('document_number', $document->document_number) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="adm-label">Kategori <span class="req">*</span></label>
                                <select name="category" class="adm-select" required>
                                    <option value="pedoman" {{ old('category', $document->category) === 'pedoman' ? 'selected' : '' }}>Pedoman Akademik</option>
                                    <option value="formulir" {{ old('category', $document->category) === 'formulir' ? 'selected' : '' }}>Formulir &amp; Layanan</option>
                                    <option value="akreditasi" {{ old('category', $document->category) === 'akreditasi' ? 'selected' : '' }}>SK &amp; Akreditasi</option>
                                    <option value="kurikulum" {{ old('category', $document->category) === 'kurikulum' ? 'selected' : '' }}>Kurikulum &amp; RPS</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="adm-label">Tahun Terbit <span class="req">*</span></label>
                                <input type="number" name="published_year" class="adm-input" value="{{ old('published_year', $document->published_year) }}" required>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Keterangan / Kegunaan Dokumen</label>
                                <textarea name="description" rows="3" class="adm-textarea">{{ old('description', $document->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Berkas Fisik / Tautan</h2></div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Pilih File (PDF, DOCX, XLSX, ZIP maks 10MB)</label>
                            <input type="file" name="document_file" class="adm-input" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip">
                            @if ($document->file_path)
                                <div class="adm-help mt-2">
                                    Berkas saat ini: <strong>{{ $document->file_type }} ({{ $document->file_size }})</strong>
                                </div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Atau URL Google Drive Eksternal</label>
                            <input type="text" name="external_url" class="adm-input" value="{{ old('external_url', $document->external_url) }}" placeholder="https://drive.google.com/...">
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="docAct" {{ old('is_active', $document->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="docAct">Dapat Diunduh Publik</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Dokumen</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
