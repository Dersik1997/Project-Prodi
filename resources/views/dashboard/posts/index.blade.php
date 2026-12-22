@extends('dashboard.layouts.app')

@section('title', 'Berita, Artikel & Pengumuman')
@section('breadcrumb')
    <li class="current">Berita &amp; Artikel</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">PUBLIKASI INFORMASI</div>
            <h1 class="adm-page-title">Berita, Artikel &amp; Pengumuman Prodi</h1>
            <p class="adm-page-desc">Kelola kabar akademik, prestasi mahasiswa, kategori artikel, dan moderasi komentar pembaca.</p>
        </div>
        <a href="{{ route('dashboard.posts.create') }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> Tulis Berita Baru</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="adm-card mb-4">
                <div class="adm-card-head">
                    <form action="{{ route('dashboard.posts.index') }}" method="GET" class="adm-toolbar w-100">
                        <div class="adm-search-box">
                            <i class="fa-regular fa-magnifying-glass"></i>
                            <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari judul berita atau tag...">
                        </div>
                        <select name="category_id" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-ummi-outline">Cari</button>
                    </form>
                </div>

                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Artikel</th>
                                <th>Kategori</th>
                                <th>Dibaca</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($posts as $post)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $post->image_url }}" alt="" class="adm-thumb">
                                            <div>
                                                <div class="fw-bold text-dark">{{ \Illuminate\Support\Str::limit($post->title, 58) }}</div>
                                                <div class="text-muted" style="font-size: 12px;">
                                                    {{ $post->author_name }} &bull; {{ optional($post->published_at)->format('d M Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="adm-badge adm-badge-blue">{{ $post->category?->name ?: 'Umum' }}</span></td>
                                    <td class="tabular-nums">{{ number_format($post->views_count) }}x</td>
                                    <td>
                                        <span class="adm-badge {{ $post->status === 'published' ? 'adm-badge-emerald' : 'adm-badge-amber' }}">
                                            {{ $post->status === 'published' ? 'Tayang' : 'Draf' }}
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('posts.show', $post->slug) }}" target="_blank" class="btn-ummi-outline btn-ummi-sm"><i class="fa-regular fa-eye"></i></a>
                                        <a href="{{ route('dashboard.posts.edit', $post) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                        <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.posts.destroy', $post) }}', '{{ addslashes(\Illuminate\Support\Str::limit($post->title, 45)) }}')">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada berita dipublikasikan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($posts->hasPages())
                    <div class="px-4 py-3 border-top">{{ $posts->links() }}</div>
                @endif
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Kategori Berita -->
            <div class="adm-card mb-4">
                <div class="adm-card-head"><h2 class="adm-card-title">Kategori Berita</h2></div>
                <div class="adm-card-body">
                    <form action="{{ route('dashboard.posts.categories.store') }}" method="POST" class="d-flex gap-2 mb-3">
                        @csrf
                        <input type="text" name="name" class="adm-input" placeholder="Nama kategori baru..." required>
                        <button type="submit" class="btn-ummi btn-ummi-sm text-nowrap">+ Tambah</button>
                    </form>
                    @foreach ($categories as $cat)
                        <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div>
                                <span class="fw-semibold text-dark">{{ $cat->name }}</span>
                                <span class="adm-badge adm-badge-muted ms-1 tabular-nums">{{ $cat->posts_count }}</span>
                            </div>
                            @if ($cat->posts_count === 0)
                                <button type="button" class="btn btn-sm text-danger p-0" onclick="confirmDelete('{{ route('dashboard.posts.categories.destroy', $cat) }}', '{{ addslashes($cat->name) }}')">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Moderasi Komentar -->
            <div class="adm-card">
                <div class="adm-card-head"><h2 class="adm-card-title">Komentar Pembaca Terbaru</h2></div>
                <div class="adm-card-body py-2">
                    @forelse ($comments as $cm)
                        <div class="py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong style="font-size: 12.5px;">{{ $cm->name }}</strong>
                                <span class="adm-badge {{ $cm->is_approved ? 'adm-badge-emerald' : 'adm-badge-amber' }}">
                                    {{ $cm->is_approved ? 'Tampil' : 'Disembunyikan' }}
                                </span>
                            </div>
                            <div class="text-secondary my-1" style="font-size: 12.5px;">"{{ \Illuminate\Support\Str::limit($cm->comment, 90) }}"</div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted" style="font-size: 11px;">Pada: {{ \Illuminate\Support\Str::limit($cm->post?->title, 28) }}</span>
                                <div class="d-flex gap-2">
                                    <form action="{{ route('dashboard.posts.comments.toggle', $cm) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size: 11.5px;">
                                            {{ $cm->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-link btn-sm p-0 text-danger text-decoration-none" style="font-size: 11.5px;" onclick="confirmDelete('{{ route('dashboard.posts.comments.destroy', $cm) }}', 'komentar dari {{ addslashes($cm->name) }}')">Hapus</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted py-2 mb-0">Belum ada komentar pembaca.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
