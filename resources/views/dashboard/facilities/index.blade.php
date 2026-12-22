@extends('dashboard.layouts.app')

@section('title', 'Fasilitas & Laboratorium')
@section('breadcrumb')
    <li class="current">Fasilitas &amp; Lab</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">INFRASTRUKTUR KAMPUS</div>
            <h1 class="adm-page-title">Fasilitas Kampus &amp; Laboratorium Komputasi</h1>
            <p class="adm-page-desc">Kelola sarana laboratorium praktikum, ruang riset, co-working mahasiswa, dan fasilitas penunjang.</p>
        </div>
        <a href="{{ route('dashboard.facilities.create') }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> Tambah Fasilitas</a>
    </div>

    <div class="adm-card">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Fasilitas / Laboratorium</th>
                        <th>Kategori</th>
                        <th>Lokasi &amp; Kapasitas</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facilities as $fac)
                        <tr>
                            <td class="tabular-nums fw-bold">{{ $fac->sort_order }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $fac->image_url }}" alt="" class="adm-thumb-wide">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $fac->name }}</div>
                                        <div class="text-muted" style="font-size: 12px;">{{ \Illuminate\Support\Str::limit($fac->description, 68) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="adm-badge adm-badge-blue">{{ $fac->category }}</span></td>
                            <td>
                                <div>{{ $fac->location ?: '-' }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $fac->capacity }}</div>
                            </td>
                            <td>
                                <span class="adm-badge {{ $fac->is_active ? 'adm-badge-emerald' : 'adm-badge-muted' }}">
                                    {{ $fac->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('dashboard.facilities.edit', $fac) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.facilities.destroy', $fac) }}', '{{ addslashes($fac->name) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada fasilitas terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
