@extends('dashboard.layouts.app')

@section('title', $package->exists ? 'Edit Skema Biaya' : 'Tambah Skema Biaya')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.tuitions.index') }}">Biaya &amp; Beasiswa</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $package->exists ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">BIAYA PENDIDIKAN</div>
            <h1 class="adm-page-title">{{ $package->exists ? 'Edit Skema Biaya & Beasiswa' : 'Tambah Skema Biaya Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.tuitions.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $package->exists ? route('dashboard.tuitions.update', $package) : route('dashboard.tuitions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($package->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Rincian Biaya &amp; Beasiswa</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="adm-label">Nama Skema / Jalur Masuk <span class="req">*</span></label>
                                <input type="text" name="name" class="adm-input" value="{{ old('name', $package->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Subjudul / Waktu Perkuliahan</label>
                                <input type="text" name="subtitle" class="adm-input" value="{{ old('subtitle', $package->subtitle) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Nominal / Rentang Biaya <span class="req">*</span></label>
                                <input type="text" name="fee_range" class="adm-input" value="{{ old('fee_range', $package->fee_range) }}" placeholder="Rp 4.750.000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Keterangan Periode <span class="req">*</span></label>
                                <input type="text" name="period_label" class="adm-input" value="{{ old('period_label', $package->period_label) }}" placeholder="per semester" required>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Daftar Beasiswa Tersedia (1 poin per baris)</label>
                                <textarea name="scholarships_text" rows="4" class="adm-textarea">{{ old('scholarships_text', implode("\n", $package->scholarships ?? [])) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Cakupan &amp; Ketentuan Biaya (1 poin per baris)</label>
                                <textarea name="costs_text" rows="3" class="adm-textarea">{{ old('costs_text', implode("\n", $package->additional_costs ?? [])) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Metode &amp; Opsi Pembayaran (1 poin per baris)</label>
                                <textarea name="payments_text" rows="3" class="adm-textarea">{{ old('payments_text', implode("\n", $package->payment_options ?? [])) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Visual &amp; Status</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $package->image_url }}" alt="" id="tuiPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Gambar Ilustrasi</label>
                            <input type="file" name="image_file" class="adm-input" accept="image/*" data-preview-target="tuiPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Urutan Tampil <span class="req">*</span></label>
                            <input type="number" name="sort_order" class="adm-input" value="{{ old('sort_order', $package->sort_order ?? 1) }}" min="1" required>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="tuiAct" {{ old('is_active', $package->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="tuiAct">Tampilkan di Website</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Skema</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
