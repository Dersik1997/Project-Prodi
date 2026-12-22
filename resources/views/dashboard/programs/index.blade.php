@extends('dashboard.layouts.app')

@section('title', 'Konsentrasi & Program Akademik')
@section('breadcrumb')
    <li class="current">Konsentrasi &amp; Program</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">AKADEMIK</div>
            <h1 class="adm-page-title">Bidang Konsentrasi &amp; Program Akademik</h1>
            <p class="adm-page-desc">Kelola peminatan unggulan, jenjang program, beban studi, serta profil lulusan Teknik Informatika UMMI.</p>
        </div>
        <a href="{{ route('dashboard.programs.create') }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> Tambah Program</a>
    </div>

    <div class="adm-card">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th> # </th>
                        <th>Program / Konsentrasi</th>
                        <th>Kategori</th>
                        <th>Durasi &amp; SKS</th>
                        <th>MK Terkait</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programs as $prog)
                        <tr>
                            <td class="tabular-nums fw-bold">{{ $prog->sort_order }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $prog->image_url }}" alt="" class="adm-thumb-wide">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $prog->title }}</div>
                                        <div class="text-muted" style="font-size: 12px;">{{ $prog->degree_level }} &bull; Kuota {{ $prog->quota }} kursi</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="adm-badge adm-badge-blue">{{ $prog->category }}</span></td>
                            <td class="tabular-nums">{{ $prog->duration }}<br><span class="text-muted" style="font-size: 12px;">{{ $prog->credits }} SKS</span></td>
                            <td class="tabular-nums">{{ $prog->curriculums_count }} MK</td>
                            <td>
                                <span class="adm-badge {{ $prog->is_active ? 'adm-badge-emerald' : 'adm-badge-muted' }}">
                                    {{ $prog->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('programs.show', $prog->slug) }}" target="_blank" class="btn-ummi-outline btn-ummi-sm"><i class="fa-regular fa-eye"></i></a>
                                <a href="{{ route('dashboard.programs.edit', $prog) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.programs.destroy', $prog) }}', '{{ addslashes($prog->title) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data program/konsentrasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
