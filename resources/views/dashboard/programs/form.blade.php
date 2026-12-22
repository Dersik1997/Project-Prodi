@extends('dashboard.layouts.app')

@section('title', $program->exists ? 'Edit Konsentrasi / Program' : 'Tambah Konsentrasi / Program')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.programs.index') }}">Konsentrasi &amp; Program</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $program->exists ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">AKADEMIK</div>
            <h1 class="adm-page-title">{{ $program->exists ? 'Edit Program / Konsentrasi' : 'Tambah Program / Konsentrasi' }}</h1>
        </div>
        <a href="{{ route('dashboard.programs.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $program->exists ? route('dashboard.programs.update', $program) : route('dashboard.programs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($program->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Rincian Akademik</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="adm-label">Nama Konsentrasi / Program <span class="req">*</span></label>
                                <input type="text" name="title" class="adm-input" value="{{ old('title', $program->title) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Kategori <span class="req">*</span></label>
                                <input type="text" name="category" class="adm-input" value="{{ old('category', $program->category) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Jenjang &amp; Gelar <span class="req">*</span></label>
                                <input type="text" name="degree_level" class="adm-input" value="{{ old('degree_level', $program->degree_level) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Durasi Studi <span class="req">*</span></label>
                                <input type="text" name="duration" class="adm-input" value="{{ old('duration', $program->duration) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Bahasa Pengantar <span class="req">*</span></label>
                                <input type="text" name="language" class="adm-input" value="{{ old('language', $program->language) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Total Beban SKS <span class="req">*</span></label>
                                <input type="number" name="credits" class="adm-input" value="{{ old('credits', $program->credits) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Kuota Mahasiswa <span class="req">*</span></label>
                                <input type="number" name="quota" class="adm-input" value="{{ old('quota', $program->quota) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Estimasi UKT / Biaya</label>
                                <input type="text" name="tuition_info" class="adm-input" value="{{ old('tuition_info', $program->tuition_info) }}" placeholder="Rp 4.750.000 / Semester">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Ringkasan Singkat (Tampil di Kartu)</label>
                                <textarea name="excerpt" rows="2" class="adm-textarea">{{ old('excerpt', $program->excerpt) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Deskripsi Lengkap Konsentrasi</label>
                                <textarea name="description" rows="7" class="adm-textarea" data-richtext>{{ old('description', $program->description) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Prospek Karir Lulusan (1 baris per profesi)</label>
                                <textarea name="career_text" rows="5" class="adm-textarea">{{ old('career_text', implode("\n", $program->career_prospects ?? [])) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Capaian Pembelajaran / CPL (1 baris per poin)</label>
                                <textarea name="outcomes_text" rows="5" class="adm-textarea">{{ old('outcomes_text', implode("\n", $program->learning_outcomes ?? [])) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Visual &amp; Publikasi</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $program->image_url }}" alt="" id="progPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Unggah Gambar Sampul</label>
                            <input type="file" name="image_file" class="adm-input" accept="image/*" data-preview-target="progPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Urutan Tampil <span class="req">*</span></label>
                            <input type="number" name="sort_order" class="adm-input" value="{{ old('sort_order', $program->sort_order ?? 1) }}" min="1" required>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="progFeat" {{ old('is_featured', $program->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="progFeat">Tampilkan di Slider Beranda</label>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="progActive" {{ old('is_active', $program->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="progActive">Status Aktif</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Program</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
