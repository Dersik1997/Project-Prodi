@extends('dashboard.layouts.app')

@section('title', $post->exists ? 'Edit Berita' : 'Tulis Berita Baru')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.posts.index') }}">Berita &amp; Artikel</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $post->exists ? 'Edit Artikel' : 'Tulis Baru' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">REDAKSI PRODI TI UMMI</div>
            <h1 class="adm-page-title">{{ $post->exists ? 'Edit Berita / Artikel' : 'Tulis Berita / Pengumuman Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.posts.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $post->exists ? route('dashboard.posts.update', $post) : route('dashboard.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Naskah Artikel</h2></div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Judul Berita / Pengumuman <span class="req">*</span></label>
                            <input type="text" name="title" class="adm-input" value="{{ old('title', $post->title) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Ringkasan (Lead Paragraf)</label>
                            <textarea name="excerpt" rows="3" class="adm-textarea">{{ old('excerpt', $post->excerpt) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Isi Artikel Lengkap <span class="req">*</span></label>
                            <textarea name="content" rows="12" class="adm-textarea" data-richtext required>{{ old('content', $post->content) }}</textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="adm-label">Label Tags (Pisahkan dengan koma)</label>
                                <input type="text" name="tags" class="adm-input" value="{{ old('tags', $post->tags) }}" placeholder="Akademik, Prestasi, AI, HMIF">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">URL Video YouTube Terkait (Opsional)</label>
                                <input type="text" name="video_url" class="adm-input" value="{{ old('video_url', $post->video_url) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Pengaturan Publikasi</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $post->image_url }}" alt="" id="postPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Gambar Sampul Artikel</label>
                            <input type="file" name="image_file" class="adm-input" accept="image/*" data-preview-target="postPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Kategori Berita</label>
                            <select name="category_id" class="adm-select">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (int) old('category_id', $post->category_id) === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Nama Penulis / Redaksi <span class="req">*</span></label>
                            <input type="text" name="author_name" class="adm-input" value="{{ old('author_name', $post->author_name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Tanggal Publikasi</label>
                            <input type="date" name="published_at" class="adm-input" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Status</label>
                            <select name="status" class="adm-select">
                                <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Langsung Tayang (Published)</option>
                                <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Simpan sebagai Draf</option>
                            </select>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="postFeat" {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="postFeat">Sematkan di Beranda Utama</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-paper-plane"></i> Simpan Artikel</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
