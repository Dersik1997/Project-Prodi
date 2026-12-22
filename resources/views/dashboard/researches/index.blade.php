@extends('dashboard.layouts.app')

@section('title', 'Penelitian & Publikasi Jurnal')
@section('breadcrumb')
    <li class="current">Penelitian &amp; Jurnal</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">TRIDHARMA PERGURUAN TINGGI</div>
            <h1 class="adm-page-title">Penelitian, Hibah Riset &amp; Publikasi Jurnal</h1>
            <p class="adm-page-desc">Kelola rekam jejak penelitian dosen dan mahasiswa, publikasi jurnal SINTA/Scopus, serta hibah kompetitif.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard.export.researches', request()->only(['category'])) }}" class="btn-ummi-outline">
                <i class="fa-solid fa-file-excel text-success"></i> Export Borang CSV
            </a>
            <a href="{{ route('dashboard.researches.create') }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> Tambah Penelitian</a>
        </div>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.researches.index') }}" method="GET" class="adm-toolbar w-100">
                <div class="adm-search-box">
                    <i class="fa-regular fa-magnifying-glass"></i>
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari judul penelitian, peneliti, atau nama jurnal...">
                </div>
                <select name="category" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Skema</option>
                    @foreach (['Hibah Kemdiktisaintek', 'Publikasi Jurnal Internasional', 'Publikasi SINTA 1-2', 'Riset Internal UMMI', 'Inovasi Mahasiswa & Dosen'] as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-ummi-outline">Cari</button>
                @if (request()->hasAny(['q', 'category']))
                    <a href="{{ route('dashboard.researches.index') }}" class="btn-ummi-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Judul Penelitian &amp; Jurnal</th>
                        <th>Ketua Peneliti</th>
                        <th>Skema</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($researches as $res)
                        <tr>
                            <td class="tabular-nums fw-bold">{{ $res->year }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $res->image_url }}" alt="" class="adm-thumb">
                                    <div>
                                        <div class="fw-bold text-dark">{{ \Illuminate\Support\Str::limit($res->title, 78) }}</div>
                                        <div class="text-muted" style="font-size: 12px;">{{ $res->journal_name ?: $res->funding_source }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $res->lead_researcher }}</td>
                            <td><span class="adm-badge adm-badge-blue">{{ $res->category }}</span></td>
                            <td>
                                @if ($res->status === 'published')
                                    <span class="adm-badge adm-badge-emerald">Terpublikasi</span>
                                @elseif ($res->status === 'ongoing')
                                    <span class="adm-badge adm-badge-amber">Berjalan</span>
                                @else
                                    <span class="adm-badge adm-badge-muted">Draf</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('researches.show', $res->slug) }}" target="_blank" class="btn-ummi-outline btn-ummi-sm"><i class="fa-regular fa-eye"></i></a>
                                <a href="{{ route('dashboard.researches.edit', $res) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.researches.destroy', $res) }}', '{{ addslashes(\Illuminate\Support\Str::limit($res->title, 50)) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data penelitian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($researches->hasPages())
            <div class="px-4 py-3 border-top">{{ $researches->links() }}</div>
        @endif
    </div>
@endsection
