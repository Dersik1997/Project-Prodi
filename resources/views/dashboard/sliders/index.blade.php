@extends('dashboard.layouts.app')

@section('title', 'Hero Slider Beranda')
@section('breadcrumb')
    <li class="current">Hero Slider Beranda</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">TAMPILAN UTAMA BERANDA</div>
            <h1 class="adm-page-title">Hero Slider Beranda</h1>
            <p class="adm-page-desc">Kelola banner utama, pesan sambutan, tautan aksi (CTA), dan video profil pada halaman depan website.</p>
        </div>
        <a href="{{ route('dashboard.sliders.create') }}" class="btn-ummi">
            <i class="fa-solid fa-plus"></i> Tambah Slide Baru
        </a>
    </div>

    <div class="adm-card">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Visual &amp; Judul Banner</th>
                        <th>Tombol CTA</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($slides as $slide)
                        <tr>
                            <td class="tabular-nums fw-bold">#{{ $slide->sort_order }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $slide->background_url }}" alt="" class="adm-thumb-wide">
                                    <div>
                                        @if ($slide->subtitle)
                                            <div class="text-primary fw-bold" style="font-size: 11px;">{{ $slide->subtitle }}</div>
                                        @endif
                                        <div class="fw-bold text-dark">{{ $slide->title }}</div>
                                        <div class="text-muted" style="font-size: 12px;">{{ \Illuminate\Support\Str::limit($slide->description, 75) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($slide->primary_button_text)
                                    <span class="adm-badge adm-badge-navy">{{ $slide->primary_button_text }}</span>
                                @endif
                                @if ($slide->secondary_button_text)
                                    <span class="adm-badge adm-badge-muted">{{ $slide->secondary_button_text }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($slide->is_active)
                                    <span class="adm-badge adm-badge-emerald">Aktif</span>
                                @else
                                    <span class="adm-badge adm-badge-muted">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('dashboard.sliders.edit', $slide) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.sliders.destroy', $slide) }}', '{{ addslashes($slide->title) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada hero slider terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
