@extends('dashboard.layouts.app')

@section('title', 'Tanya Jawab (FAQ)')
@section('breadcrumb')
    <li class="current">Tanya Jawab (FAQ)</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">PUSAT BANTUAN AKADEMIK</div>
            <h1 class="adm-page-title">Pertanyaan yang Sering Diajukan (FAQ)</h1>
            <p class="adm-page-desc">Kelola daftar tanya-jawab seputar pendaftaran, akreditasi, perkuliahan, dan layanan Prodi.</p>
        </div>
        <a href="{{ route('dashboard.faqs.create') }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> Tambah FAQ</a>
    </div>

    <div class="adm-card">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pertanyaan &amp; Jawaban</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faqs as $faq)
                        <tr>
                            <td class="tabular-nums fw-bold">{{ $faq->sort_order }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $faq->question }}</div>
                                <div class="text-secondary mt-1" style="font-size: 12.5px;">{{ \Illuminate\Support\Str::limit($faq->answer, 110) }}</div>
                            </td>
                            <td><span class="adm-badge adm-badge-blue">{{ $faq->category }}</span></td>
                            <td>
                                <span class="adm-badge {{ $faq->is_active ? 'adm-badge-emerald' : 'adm-badge-muted' }}">
                                    {{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('dashboard.faqs.edit', $faq) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.faqs.destroy', $faq) }}', '{{ addslashes($faq->question) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data FAQ.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
