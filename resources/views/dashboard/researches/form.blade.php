@extends('dashboard.layouts.app')

@section('title', $research->exists ? 'Edit Penelitian' : 'Tambah Penelitian')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.researches.index') }}">Penelitian &amp; Jurnal</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $research->exists ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">PENELITIAN &amp; PUBLIKASI ILMIAH</div>
            <h1 class="adm-page-title">{{ $research->exists ? 'Edit Data Penelitian' : 'Tambah Data Penelitian Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.researches.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $research->exists ? route('dashboard.researches.update', $research) : route('dashboard.researches.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($research->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Informasi Riset &amp; Publikasi</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="adm-label">Judul Penelitian / Artikel Jurnal <span class="req">*</span></label>
                                <input type="text" name="title" class="adm-input" value="{{ old('title', $research->title) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Relasi Dosen Prodi</label>
                                <select name="lecturer_id" class="adm-select">
                                    <option value="">-- Pilih Dosen Ketua (Opsional) --</option>
                                    @foreach ($lecturers as $lec)
                                        <option value="{{ $lec->id }}" {{ (int) old('lecturer_id', $research->lecturer_id) === $lec->id ? 'selected' : '' }}>{{ $lec->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Nama Ketua Peneliti <span class="req">*</span></label>
                                <input type="text" name="lead_researcher" class="adm-input" value="{{ old('lead_researcher', $research->lead_researcher) }}" required>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Anggota Peneliti (Dosen / Mahasiswa)</label>
                                <input type="text" name="team_members" class="adm-input" value="{{ old('team_members', $research->team_members) }}">
                            </div>
                            <div class="col-md-5">
                                <label class="adm-label">Skema / Kategori <span class="req">*</span></label>
                                <select name="category" class="adm-select" required>
                                    @foreach (['Hibah Kemdiktisaintek', 'Publikasi Jurnal Internasional', 'Publikasi SINTA 1-2', 'Riset Internal UMMI', 'Inovasi Mahasiswa & Dosen'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $research->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="adm-label">Tahun <span class="req">*</span></label>
                                <input type="number" name="year" class="adm-input" value="{{ old('year', $research->year) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Dana Hibah (Rp)</label>
                                <input type="number" name="funding_amount" class="adm-input" value="{{ old('funding_amount', $research->funding_amount) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Sumber Pendanaan</label>
                                <input type="text" name="funding_source" class="adm-input" value="{{ old('funding_source', $research->funding_source) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Nama Jurnal / Prosiding</label>
                                <input type="text" name="journal_name" class="adm-input" value="{{ old('journal_name', $research->journal_name) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Tautan DOI / URL Publikasi Jurnal</label>
                                <input type="text" name="publication_url" class="adm-input" value="{{ old('publication_url', $research->publication_url) }}" placeholder="https://doi.org/...">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Abstrak / Ringkasan Eksekutif</label>
                                <textarea name="abstract" rows="3" class="adm-textarea">{{ old('abstract', $research->abstract) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Uraian Lengkap &amp; Temuan Penelitian</label>
                                <textarea name="content" rows="7" class="adm-textarea" data-richtext>{{ old('content', $research->content) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Dokumentasi &amp; Status</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $research->image_url }}" alt="" id="resPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Unggah Gambar / Poster Riset</label>
                            <input type="file" name="image_file" class="adm-input" accept="image/*" data-preview-target="resPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Status Publikasi</label>
                            <select name="status" class="adm-select">
                                <option value="published" {{ old('status', $research->status) === 'published' ? 'selected' : '' }}>Terpublikasi</option>
                                <option value="ongoing" {{ old('status', $research->status) === 'ongoing' ? 'selected' : '' }}>Sedang Berjalan (Ongoing)</option>
                                <option value="draft" {{ old('status', $research->status) === 'draft' ? 'selected' : '' }}>Draf Internal</option>
                            </select>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="resFeat" {{ old('is_featured', $research->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="resFeat">Riset Unggulan Prodi</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Penelitian</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
