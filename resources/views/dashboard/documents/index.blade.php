@extends('dashboard.layouts.app')

@section('title', 'Berkas Akademik & SK Akreditasi')
@section('breadcrumb')
    <li class="current">Berkas &amp; Akreditasi</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">PUSAT DOKUMEN RESMI</div>
            <h1 class="adm-page-title">Berkas Akademik, Formulir &amp; SK Akreditasi</h1>
            <p class="adm-page-desc">Kelola unduhan resmi bagi mahasiswa, dosen, dan alumni lengkap dengan statistik jumlah unduhan.</p>
        </div>
        <a href="{{ route('dashboard.documents.create') }}" class="btn-ummi"><i class="fa-solid fa-file-arrow-up"></i> Unggah Dokumen</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.documents.index') }}" method="GET" class="adm-toolbar w-100">
                <div class="adm-search-box">
                    <i class="fa-regular fa-magnifying-glass"></i>
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari judul berkas atau nomor SK...">
                </div>
                <select name="category" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Kategori Berkas</option>
                    <option value="pedoman" {{ request('category') === 'pedoman' ? 'selected' : '' }}>Pedoman Akademik</option>
                    <option value="formulir" {{ request('category') === 'formulir' ? 'selected' : '' }}>Formulir &amp; Layanan</option>
                    <option value="akreditasi" {{ request('category') === 'akreditasi' ? 'selected' : '' }}>SK &amp; Sertifikat Akreditasi</option>
                    <option value="kurikulum" {{ request('category') === 'kurikulum' ? 'selected' : '' }}>Kurikulum &amp; Silabus</option>
                </select>
                <button type="submit" class="btn-ummi-outline">Filter</button>
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Judul &amp; Nomor Dokumen</th>
                        <th>Kategori</th>
                        <th>Format &amp; Ukuran</th>
                        <th>Diunduh</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $doc)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $doc->title }}</div>
                                <div class="text-muted tabular-nums" style="font-size: 12px;">No: {{ $doc->document_number ?: '-' }} &bull; Tahun {{ $doc->published_year }}</div>
                            </td>
                            <td><span class="adm-badge adm-badge-blue">{{ $doc->category_label }}</span></td>
                            <td class="tabular-nums"><span class="adm-badge adm-badge-navy">{{ $doc->file_type }}</span> {{ $doc->file_size }}</td>
                            <td class="tabular-nums fw-semibold">{{ number_format($doc->download_count) }}x</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('documents.download', $doc) }}" class="btn-ummi-outline btn-ummi-sm" title="Unduh"><i class="fa-regular fa-download"></i></a>
                                <a href="{{ route('dashboard.documents.edit', $doc) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.documents.destroy', $doc) }}', '{{ addslashes($doc->title) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada berkas diunggah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($documents->hasPages())
            <div class="px-4 py-3 border-top">{{ $documents->links() }}</div>
        @endif
    </div>
@endsection
