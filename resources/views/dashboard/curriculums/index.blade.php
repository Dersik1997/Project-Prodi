@extends('dashboard.layouts.app')

@section('title', 'Kurikulum & Mata Kuliah')
@section('breadcrumb')
    <li class="current">Kurikulum &amp; Mata Kuliah</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">KURIKULUM OUTCOME-BASED EDUCATION (OBE)</div>
            <h1 class="adm-page-title">Struktur Kurikulum &amp; Mata Kuliah ({{ $totalSks }} SKS Terdaftar)</h1>
            <p class="adm-page-desc">Kelola daftar mata kuliah Semester 1 s/d Semester 8, bobot SKS teori/praktikum, dosen pengampu, dan RPS.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard.export.curriculums', request()->only(['semester', 'category'])) }}" class="btn-ummi-outline">
                <i class="fa-solid fa-file-excel text-success"></i> Export Kurikulum CSV
            </a>
            <a href="{{ route('dashboard.curriculums.create') }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> Tambah Mata Kuliah</a>
        </div>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.curriculums.index') }}" method="GET" class="adm-toolbar w-100">
                <div class="adm-search-box">
                    <i class="fa-regular fa-magnifying-glass"></i>
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari kode MK (TIF...) atau nama mata kuliah...">
                </div>
                <select name="semester" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Semester</option>
                    @for ($s = 1; $s <= 8; $s++)
                        <option value="{{ $s }}" {{ (string) request('semester') === (string) $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                    @endfor
                </select>
                <select name="category" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach (['Wajib Prodi', 'Wajib Universitas (AIK)', 'Peminatan RPL', 'Peminatan AI & Data', 'Peminatan Jaringan', 'Pilihan / MBKM'] as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-ummi-outline">Filter</button>
                @if (request()->hasAny(['q', 'semester', 'category']))
                    <a href="{{ route('dashboard.curriculums.index') }}" class="btn-ummi-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Sem</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Bobot SKS</th>
                        <th>Kategori</th>
                        <th>Dosen Koordinator</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $mk)
                        <tr>
                            <td><span class="adm-badge adm-badge-navy tabular-nums">Sem {{ $mk->semester }}</span></td>
                            <td class="fw-bold tabular-nums text-primary">{{ $mk->code }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $mk->name }}</div>
                                @if ($mk->program)
                                    <div class="text-muted" style="font-size: 11.5px;">Konsentrasi: {{ $mk->program->title }}</div>
                                @endif
                            </td>
                            <td class="tabular-nums text-nowrap">
                                <strong>{{ $mk->total_credits }} SKS</strong>
                                <span class="text-muted" style="font-size: 12px;">({{ $mk->credits_theory }}T / {{ $mk->credits_lab }}P)</span>
                            </td>
                            <td><span class="adm-badge adm-badge-blue">{{ $mk->category }}</span></td>
                            <td style="font-size: 13px;">{{ $mk->lecturer?->name ?: '-' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('dashboard.curriculums.edit', $mk) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.curriculums.destroy', $mk) }}', '{{ addslashes($mk->code . ' - ' . $mk->name) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada mata kuliah ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($courses->hasPages())
            <div class="px-4 py-3 border-top">{{ $courses->links() }}</div>
        @endif
    </div>
@endsection
