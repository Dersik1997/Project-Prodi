@extends('dashboard.layouts.app')

@section('title', 'Biaya Pendidikan & Beasiswa')
@section('breadcrumb')
    <li class="current">Biaya &amp; Beasiswa</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">INFORMASI PMB &amp; KEUANGAN</div>
            <h1 class="adm-page-title">Skema Biaya Pendidikan &amp; Beasiswa</h1>
            <p class="adm-page-desc">Kelola paket UKT, jalur masuk reguler/karyawan, serta daftar beasiswa di halaman Biaya Pendidikan.</p>
        </div>
        <a href="{{ route('dashboard.tuitions.create') }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> Tambah Skema Biaya</a>
    </div>

    <div class="adm-card">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Jalur / Skema Program</th>
                        <th>Besaran Biaya</th>
                        <th>Jumlah Beasiswa</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($packages as $pkg)
                        <tr>
                            <td class="tabular-nums fw-bold">{{ $pkg->sort_order }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $pkg->name }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $pkg->subtitle }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-primary tabular-nums">{{ $pkg->fee_range }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $pkg->period_label }}</div>
                            </td>
                            <td class="tabular-nums">{{ count($pkg->scholarships ?? []) }} Program Beasiswa</td>
                            <td>
                                <span class="adm-badge {{ $pkg->is_active ? 'adm-badge-emerald' : 'adm-badge-muted' }}">
                                    {{ $pkg->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('dashboard.tuitions.edit', $pkg) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.tuitions.destroy', $pkg) }}', '{{ addslashes($pkg->name) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada skema biaya.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
