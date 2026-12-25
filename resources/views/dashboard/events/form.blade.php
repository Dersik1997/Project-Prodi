@extends('dashboard.layouts.app')

@section('title', $event->exists ? 'Edit Kegiatan' : 'Tambah Kegiatan')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.events.index') }}">Pengabdian &amp; Agenda</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $event->exists ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">PENGABDIAN &amp; AGENDA ACARA</div>
            <h1 class="adm-page-title">{{ $event->exists ? 'Edit Kegiatan' : 'Tambah Kegiatan / Agenda Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.events.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $event->exists ? route('dashboard.events.update', $event) : route('dashboard.events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($event->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Detail Pelaksanaan Kegiatan</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="adm-label">Judul Kegiatan <span class="req">*</span></label>
                                <input type="text" name="title" class="adm-input" value="{{ old('title', $event->title) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Jenis Kegiatan <span class="req">*</span></label>
                                <select name="type" class="adm-select" required>
                                    <option value="agenda" {{ old('type', $event->type) === 'agenda' ? 'selected' : '' }}>Agenda Akademik (Seminar/Workshop/Kuliah Tamu)</option>
                                    <option value="pengabdian" {{ old('type', $event->type) === 'pengabdian' ? 'selected' : '' }}>Pengabdian kepada Masyarakat (PkM)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Label Kategori <span class="req">*</span></label>
                                @php
                                    $agendaOpts = ['Kuliah Umum', 'Kuliah Tamu', 'Seminar', 'Workshop', 'Bootcamp'];
                                    $pkmOpts = ['Pengabdian Masyarakat (PkM)', 'Pemberdayaan UMKM', 'Pelatihan & Literasi TI', 'Teknologi Tepat Guna'];
                                    $currentCat = old('category_label', $event->category_label);
                                @endphp
                                <select name="category_label" class="adm-select" required>
                                    <optgroup label="Kategori Agenda Akademik">
                                        @foreach ($agendaOpts as $opt)
                                            <option value="{{ $opt }}" {{ $currentCat === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Kategori Pengabdian (PkM)">
                                        @foreach ($pkmOpts as $opt)
                                            <option value="{{ $opt }}" {{ $currentCat === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </optgroup>
                                    @if ($currentCat && !in_array($currentCat, array_merge($agendaOpts, $pkmOpts), true))
                                        <option value="{{ $currentCat }}" selected>{{ $currentCat }}</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Tanggal Mulai <span class="req">*</span></label>
                                <input type="date" name="event_date" class="adm-input" value="{{ old('event_date', optional($event->event_date)->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Tanggal Selesai</label>
                                <input type="date" name="end_date" class="adm-input" value="{{ old('end_date', optional($event->end_date)->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Rentang Waktu</label>
                                <input type="text" name="time_range" class="adm-input" value="{{ old('time_range', $event->time_range) }}" placeholder="08:30 - 15:00 WIB">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Lokasi Pelaksanaan</label>
                                <input type="text" name="location" class="adm-input" value="{{ old('location', $event->location) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Penyelenggara</label>
                                <input type="text" name="organizer" class="adm-input" value="{{ old('organizer', $event->organizer) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Narasumber / Ketua Pelaksana</label>
                                <input type="text" name="speaker" class="adm-input" value="{{ old('speaker', $event->speaker) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Link Pendaftaran (Opsional)</label>
                                <input type="text" name="registration_url" class="adm-input" value="{{ old('registration_url', $event->registration_url) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Ringkasan Kegiatan</label>
                                <textarea name="excerpt" rows="3" class="adm-textarea">{{ old('excerpt', $event->excerpt) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Laporan / Deskripsi Lengkap</label>
                                <textarea name="content" rows="7" class="adm-textarea" data-richtext>{{ old('content', $event->content) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Poster &amp; Status</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $event->image_url }}" alt="" id="evPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Unggah Foto / Poster Kegiatan</label>
                            <input type="file" name="image_file" class="adm-input" accept="image/*" data-preview-target="evPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Status Kegiatan</label>
                            <select name="status" class="adm-select">
                                <option value="upcoming" {{ old('status', $event->status) === 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
                                <option value="completed" {{ old('status', $event->status) === 'completed' ? 'selected' : '' }}>Telah Terlaksana</option>
                                <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draf</option>
                            </select>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="evFeat" {{ old('is_featured', $event->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="evFeat">Tampilkan di Beranda Utama</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Kegiatan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
