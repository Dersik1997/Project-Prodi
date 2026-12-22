@extends('dashboard.layouts.app')

@section('title', 'Dosen & Pejabat Struktural')
@section('breadcrumb')
    <li class="current">Dosen &amp; Struktural</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">SUMBER DAYA MANUSIA</div>
            <h1 class="adm-page-title">Dosen, Tenaga Pendidik &amp; Pejabat Struktural</h1>
            <p class="adm-page-desc">Kelola direktori dosen tetap, bidang keahlian, jabatan struktural organisasi, serta profil publikasi ilmiah.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard.export.lecturers') }}" class="btn-ummi-outline">
                <i class="fa-solid fa-file-excel text-success"></i> Export Borang CSV
            </a>
            <a href="{{ route('dashboard.lecturers.create') }}" class="btn-ummi">
                <i class="fa-solid fa-plus"></i> Tambah Dosen Baru
            </a>
        </div>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.lecturers.index') }}" method="GET" class="adm-toolbar w-100">
                <div class="adm-search-box">
                    <i class="fa-regular fa-magnifying-glass"></i>
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari nama dosen, NIDN, atau keahlian...">
                </div>
                <select name="role" class="adm-select" style="width: auto; min-width: 190px;" onchange="this.form.submit()">
                    <option value="">Semua Kategori Dosen</option>
                    <option value="structural" {{ request('role') === 'structural' ? 'selected' : '' }}>Pejabat Struktural Prodi</option>
                    <option value="regular" {{ request('role') === 'regular' ? 'selected' : '' }}>Dosen Pengajar</option>
                </select>
                <button type="submit" class="btn-ummi-outline">Filter</button>
                @if (request()->hasAny(['q', 'role']))
                    <a href="{{ route('dashboard.lecturers.index') }}" class="btn-ummi-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Dosen</th>
                        <th>NIDN</th>
                        <th>Jabatan &amp; Fungsional</th>
                        <th>Bidang Keahlian</th>
                        <th>Tridharma</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lecturers as $lec)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $lec->photo_url }}" alt="{{ $lec->name }}" class="adm-thumb">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $lec->name }}</div>
                                        <div class="text-muted" style="font-size: 12px;">{{ $lec->email ?: '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="tabular-nums">{{ $lec->nidn ?: '-' }}</td>
                            <td>
                                @if ($lec->structural_position)
                                    <div><span class="adm-badge adm-badge-blue">{{ $lec->structural_position }}</span></div>
                                @endif
                                <span class="text-secondary" style="font-size: 12.5px;">{{ $lec->functional_position ?: 'Dosen Tetap' }}</span>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($lec->expertise, 42) }}</td>
                            <td class="tabular-nums text-nowrap" style="font-size: 12.5px;">
                                {{ $lec->publications_count }} Pub &bull; {{ $lec->research_count }} Riset
                            </td>
                            <td>
                                <span class="adm-badge {{ $lec->is_active ? 'adm-badge-emerald' : 'adm-badge-muted' }}">
                                    {{ $lec->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('lecturers.show', $lec->slug) }}" target="_blank" class="btn-ummi-outline btn-ummi-sm" title="Lihat Profil Publik"><i class="fa-regular fa-eye"></i></a>
                                <a href="{{ route('dashboard.lecturers.edit', $lec) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.lecturers.destroy', $lec) }}', '{{ addslashes($lec->name) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data dosen yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($lecturers->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $lecturers->links() }}
            </div>
        @endif
    </div>
@endsection
