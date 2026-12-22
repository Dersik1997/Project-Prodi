@extends('dashboard.layouts.app')

@section('title', 'Direktori Alumni & Kisah Mahasiswa')
@section('breadcrumb')
    <li class="current">Alumni &amp; Testimoni</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">JEJARING LULUSAN &amp; MAHASISWA</div>
            <h1 class="adm-page-title">Direktori Alumni &amp; Kisah Sukses Mahasiswa</h1>
            <p class="adm-page-desc">Kelola profil karir lulusan serta testimoni pengalaman belajar yang tampil di Beranda, Profil, dan halaman Alumni.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard.export.alumni') }}" class="btn-ummi-outline">
                <i class="fa-solid fa-file-excel text-success"></i> Export Tracer CSV
            </a>
            <a href="{{ route('dashboard.alumni.create') }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> Tambah Profil</a>
        </div>
    </div>

    <div class="adm-card">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Nama &amp; Angkatan</th>
                        <th>Karir / Instansi Saat Ini</th>
                        <th>Kategori</th>
                        <th>Kutipan Testimoni</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alumni as $al)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $al->photo_url }}" alt="" class="adm-thumb">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $al->name }}</div>
                                        <div class="text-muted tabular-nums" style="font-size: 12px;">Lulusan {{ $al->graduation_year ?: '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $al->job_title }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $al->company }}</div>
                            </td>
                            <td>
                                <span class="adm-badge {{ $al->category === 'alumni' ? 'adm-badge-navy' : 'adm-badge-blue' }}">
                                    {{ ucfirst($al->category) }}
                                </span>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($al->testimonial, 68) }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('dashboard.alumni.edit', $al) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.alumni.destroy', $al) }}', '{{ addslashes($al->name) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data alumni/testimoni.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
