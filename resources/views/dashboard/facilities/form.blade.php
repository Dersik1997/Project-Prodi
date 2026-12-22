@extends('dashboard.layouts.app')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.facilities.index') }}">Fasilitas &amp; Lab</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $facility->exists ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">INFRASTRUKTUR KAMPUS</div>
            <h1 class="adm-page-title">{{ $facility->exists ? 'Edit Fasilitas / Laboratorium' : 'Tambah Fasilitas Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.facilities.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $facility->exists ? route('dashboard.facilities.update', $facility) : route('dashboard.facilities.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($facility->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Spesifikasi Fasilitas</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="adm-label">Nama Laboratorium / Fasilitas <span class="req">*</span></label>
                                <input type="text" name="name" class="adm-input" value="{{ old('name', $facility->name) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Kategori <span class="req">*</span></label>
                                <select name="category" class="adm-select" required>
                                    @foreach (['Laboratorium', 'Pusat Riset & Komunitas', 'Ruang Akademik', 'Fasilitas Kampus'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $facility->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Gedung / Lokasi</label>
                                <input type="text" name="location" class="adm-input" value="{{ old('location', $facility->location) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Kapasitas / Jumlah Unit</label>
                                <input type="text" name="capacity" class="adm-input" value="{{ old('capacity', $facility->capacity) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Deskripsi Fasilitas</label>
                                <textarea name="description" rows="4" class="adm-textarea">{{ old('description', $facility->description) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Spesifikasi Perangkat / Fitur Utama (1 poin per baris)</label>
                                <textarea name="features_text" rows="4" class="adm-textarea">{{ old('features_text', implode("\n", $facility->features ?? [])) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Foto Ruangan</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $facility->image_url }}" alt="" id="facPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Unggah Foto Fasilitas</label>
                            <input type="file" name="image_file" class="adm-input" accept="image/*" data-preview-target="facPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Urutan Tampil <span class="req">*</span></label>
                            <input type="number" name="sort_order" class="adm-input" value="{{ old('sort_order', $facility->sort_order ?? 1) }}" min="1" required>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="facActive" {{ old('is_active', $facility->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="facActive">Tampilkan di Website</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Fasilitas</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
