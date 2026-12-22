@extends('dashboard.layouts.app')

@section('title', $slide->exists ? 'Edit Hero Slider' : 'Tambah Hero Slider')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.sliders.index') }}">Hero Slider</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $slide->exists ? 'Edit Slide' : 'Tambah Slide' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">HERO SLIDER BERANDA</div>
            <h1 class="adm-page-title">{{ $slide->exists ? 'Edit Hero Slider' : 'Tambah Hero Slider Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.sliders.index') }}" class="btn-ummi-outline">
            <i class="fa-regular fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ $slide->exists ? route('dashboard.sliders.update', $slide) : route('dashboard.sliders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($slide->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Konten Banner</h2></div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Subjudul Atas (Kicker)</label>
                            <input type="text" name="subtitle" class="adm-input" value="{{ old('subtitle', $slide->subtitle) }}" placeholder="FAKULTAS SAINS DAN TEKNOLOGI — UMMI">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Judul Utama Banner <span class="req">*</span></label>
                            <input type="text" name="title" class="adm-input" value="{{ old('title', $slide->title) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Deskripsi Pendukung</label>
                            <textarea name="description" rows="3" class="adm-textarea">{{ old('description', $slide->description) }}</textarea>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="adm-label">Teks Tombol Utama</label>
                                <input type="text" name="primary_button_text" class="adm-input" value="{{ old('primary_button_text', $slide->primary_button_text) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">URL Tombol Utama</label>
                                <input type="text" name="primary_button_url" class="adm-input" value="{{ old('primary_button_url', $slide->primary_button_url) }}" placeholder="/profil">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Teks Tombol Kedua</label>
                                <input type="text" name="secondary_button_text" class="adm-input" value="{{ old('secondary_button_text', $slide->secondary_button_text) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">URL Tombol Kedua</label>
                                <input type="text" name="secondary_button_url" class="adm-input" value="{{ old('secondary_button_url', $slide->secondary_button_url) }}" placeholder="/program">
                            </div>
                        </div>
                        <div>
                            <label class="adm-label">URL Video Popup YouTube (Opsional)</label>
                            <input type="text" name="video_url" class="adm-input" value="{{ old('video_url', $slide->video_url) }}" placeholder="https://www.youtube.com/watch?v=...">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Gambar Latar &amp; Status</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $slide->background_url }}" alt="Preview" id="slidePreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Unggah Gambar Banner (1920x900 disarankan)</label>
                            <input type="file" name="image_file" class="adm-input" accept="image/*" data-preview-target="slidePreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Urutan Tampil <span class="req">*</span></label>
                            <input type="number" name="sort_order" class="adm-input" value="{{ old('sort_order', $slide->sort_order) }}" min="1" required>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active', $slide->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="isActive">Tampilkan Slide di Beranda</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Hero Slider
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
