@extends('dashboard.layouts.app')

@section('title', 'Kurikulum & Mata Kuliah')
@section('breadcrumb')
    <li class="current">Kurikulum &amp; Mata Kuliah</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">KURIKULUM OUTCOME-BASED EDUCATION (OBE)</div>
            <h1 class="adm-page-title">Struktur Kurikulum &amp; Mata Kuliah ({{ $totalSks }} SKS)</h1>
            <p class="adm-page-desc">Total {{ $wajibSks }} SKS Wajib dan {{ $pilihanSks }} SKS Pilihan across Semester 1 s/d Semester 8.</p>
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
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari kode MK, nama MK, atau rumpun...">
                </div>
                <select name="semester" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Semester</option>
                    @for ($s = 1; $s <= 8; $s++)
                        <option value="{{ $s }}" {{ (string) request('semester') === (string) $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                    @endfor
                </select>
                <select name="course_nature" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Sifat</option>
                    <option value="Wajib" {{ request('course_nature') === 'Wajib' ? 'selected' : '' }}>Wajib</option>
                    <option value="Pilihan" {{ request('course_nature') === 'Pilihan' ? 'selected' : '' }}>Pilihan</option>
                </select>
                <select name="knowledge_area" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Rumpun</option>
                    @foreach ($knowledgeAreas as $area)
                        <option value="{{ $area }}" {{ request('knowledge_area') === $area ? 'selected' : '' }}>{{ $area }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-ummi-outline">Filter</button>
                @if (request()->hasAny(['q', 'semester', 'category', 'course_nature', 'knowledge_area']))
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
                        <th>Sifat &amp; Rumpun</th>
                        <th>CPL</th>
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
                                @if ($mk->english_name)
                                    <div class="text-muted fst-italic" style="font-size: 11.5px;">{{ $mk->english_name }}</div>
                                @endif
                                @if ($mk->prerequisite)
                                    <div class="text-warning-emphasis" style="font-size: 11.5px;">Prasyarat: {{ $mk->prerequisite }}</div>
                                @endif
                            </td>
                            <td class="tabular-nums text-nowrap">
                                <strong>{{ $mk->total_credits }} SKS</strong>
                                <span class="text-muted" style="font-size: 12px;">({{ $mk->credits_theory }}T / {{ $mk->credits_lab }}P)</span>
                            </td>
                            <td>
                                <span class="adm-badge {{ $mk->course_nature === 'Pilihan' ? 'adm-badge-gold' : 'adm-badge-blue' }}">{{ $mk->course_nature ?: 'Wajib' }}</span>
                                @if ($mk->knowledge_area)
                                    <div class="text-muted mt-1" style="font-size: 11.5px;">{{ $mk->knowledge_area }}</div>
                                @endif
                            </td>
                            <td style="font-size: 11.5px; max-width: 170px;">
                                @if (!empty($mk->cpl_codes))
                                    {{ implode(', ', $mk->cpl_codes) }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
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
