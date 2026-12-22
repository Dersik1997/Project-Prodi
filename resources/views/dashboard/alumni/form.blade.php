@extends('dashboard.layouts.app')

@section('title', $item->exists ? 'Edit Alumni / Testimoni' : 'Tambah Alumni / Testimoni')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.alumni.index') }}">Alumni &amp; Testimoni</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $item->exists ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">JEJARING LULUSAN</div>
            <h1 class="adm-page-title">{{ $item->exists ? 'Edit Profil Alumni / Mahasiswa' : 'Tambah Profil Alumni / Testimoni' }}</h1>
        </div>
        <a href="{{ route('dashboard.alumni.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $item->exists ? route('dashboard.alumni.update', $item) : route('dashboard.alumni.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Profil Karir &amp; Kisah</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="adm-label">Nama Lengkap &amp; Gelar <span class="req">*</span></label>
                                <input type="text" name="name" class="adm-input" value="{{ old('name', $item->name) }}" required>
                            </div>
                            <div class="col-md-5">
                                <label class="adm-label">Status Profil <span class="req">*</span></label>
                                <select name="category" class="adm-select" required>
                                    <option value="alumni" {{ old('category', $item->category) === 'alumni' ? 'selected' : '' }}>Alumni Lulusan</option>
                                    <option value="mahasiswa" {{ old('category', $item->category) === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa Aktif Berprestasi</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">NIM</label>
                                <input type="text" name="nim" class="adm-input" value="{{ old('nim', $item->nim) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Tahun Lulus / Angkatan</label>
                                <input type="number" name="graduation_year" class="adm-input" value="{{ old('graduation_year', $item->graduation_year) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Rating Penilaian (1-5)</label>
                                <input type="number" step="0.1" min="1" max="5" name="rating" class="adm-input" value="{{ old('rating', $item->rating ?? 5.0) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Posisi / Jabatan Pekerjaan</label>
                                <input type="text" name="job_title" class="adm-input" value="{{ old('job_title', $item->job_title) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Perusahaan / Instansi</label>
                                <input type="text" name="company" class="adm-input" value="{{ old('company', $item->company) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">URL LinkedIn (Opsional)</label>
                                <input type="text" name="linkedin_url" class="adm-input" value="{{ old('linkedin_url', $item->linkedin_url) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Kutipan Testimoni / Pengalaman Kuliah <span class="req">*</span></label>
                                <textarea name="testimonial" rows="4" class="adm-textarea" required>{{ old('testimonial', $item->testimonial) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Foto &amp; Penayangan</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $item->photo_url }}" alt="" id="alPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Unggah Foto</label>
                            <input type="file" name="photo_file" class="adm-input" accept="image/*" data-preview-target="alPreview">
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="alFeat" {{ old('is_featured', $item->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="alFeat">Tampilkan di Beranda Utama</label>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="alAct" {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="alAct">Status Aktif</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Profil</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
