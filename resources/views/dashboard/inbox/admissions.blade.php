@extends('dashboard.layouts.app')

@section('title', 'Pertanyaan & Konsultasi Calon Mahasiswa')
@section('breadcrumb')
    <li class="current">Pertanyaan Calon Mahasiswa</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">LAYANAN INFORMASI &amp; KONSULTASI PRODI</div>
            <h1 class="adm-page-title">Pertanyaan &amp; Konsultasi Calon Mahasiswa</h1>
            <p class="adm-page-desc">
                Daftar pertanyaan masuk dan konsultasi minat studi dari calon mahasiswa sebelum diarahkan ke portal resmi UPT PMB UMMI
                (<a href="http://pmb.ummi.ac.id/" target="_blank" rel="noopener" class="fw-semibold text-primary">pmb.ummi.ac.id</a>).
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="http://pmb.ummi.ac.id/" target="_blank" rel="noopener" class="btn-ummi-outline">
                <i class="ti ti-external-link text-primary"></i> Portal UPT PMB UMMI
            </a>
            <a href="{{ route('dashboard.export.admissions', request()->only(['status', 'q'])) }}" class="btn-ummi-outline">
                <i class="fa-solid fa-file-excel text-success"></i> Export Excel (CSV)
            </a>
        </div>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.admissions.index') }}" method="GET" class="adm-toolbar w-100">
                <div class="adm-search-box">
                    <i class="fa-regular fa-magnifying-glass"></i>
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari nama calon mahasiswa, asal sekolah, atau topik pertanyaan...">
                </div>
                <select name="status" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="baru" {{ request('status') === 'baru' ? 'selected' : '' }}>Pertanyaan Baru</option>
                    <option value="dihubungi" {{ request('status') === 'dihubungi' ? 'selected' : '' }}>Sudah Dihubungi</option>
                    <option value="terdaftar" {{ request('status') === 'terdaftar' ? 'selected' : '' }}>Diarahkan ke UPT PMB</option>
                    <option value="arsip" {{ request('status') === 'arsip' ? 'selected' : '' }}>Arsip</option>
                </select>
                <button type="submit" class="btn-ummi-outline">Filter</button>
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Calon Mahasiswa</th>
                        <th>Asal Sekolah / Kota</th>
                        <th>Minat Studi &amp; Pertanyaan</th>
                        <th>Tindak Lanjut</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inquiries as $inq)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $inq->full_name }}</div>
                                <div class="text-muted tabular-nums" style="font-size: 12px;">{{ $inq->phone }} &bull; {{ $inq->email }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $inq->origin_school ?: '-' }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $inq->city }}</div>
                            </td>
                            <td>
                                <span class="adm-badge adm-badge-blue mb-1">{{ $inq->program_interest ?: 'S1 Teknik Informatika' }}</span>
                                <div class="text-secondary" style="font-size: 12.5px;">{{ \Illuminate\Support\Str::limit($inq->message, 85) }}</div>
                            </td>
                            <td style="min-width: 220px;">
                                <form action="{{ route('dashboard.admissions.update', $inq) }}" method="POST" class="d-flex gap-1">
                                    @csrf @method('PUT')
                                    <select name="status" class="adm-select py-1 px-2" style="font-size: 12.5px;" onchange="this.form.submit()">
                                        <option value="baru" {{ $inq->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                        <option value="dihubungi" {{ $inq->status === 'dihubungi' ? 'selected' : '' }}>Sudah Dihubungi</option>
                                        <option value="terdaftar" {{ $inq->status === 'terdaftar' ? 'selected' : '' }}>Diarahkan ke PMB</option>
                                        <option value="arsip" {{ $inq->status === 'arsip' ? 'selected' : '' }}>Arsip</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                @php
                                    $waNum = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $inq->phone));
                                    $minat = $inq->program_interest ?: 'S1 Teknik Informatika';
                                    $waText = rawurlencode("Assalamu'alaikum Kak {$inq->full_name}, kami dari Program Studi Teknik Informatika Universitas Muhammadiyah Sukabumi (UMMI) menindaklanjuti pertanyaan/konsultasi Kakak terkait {$minat}. Untuk pendaftaran resmi mahasiswa baru silakan melalui portal UPT PMB UMMI di http://pmb.ummi.ac.id/ . Apakah ada informasi kurikulum atau prodi yang ingin didiskusikan lebih lanjut?");
                                @endphp
                                <a href="https://wa.me/{{ $waNum }}?text={{ $waText }}" target="_blank" class="btn-ummi-outline btn-ummi-sm" title="Jawab Konsultasi via WhatsApp">
                                    <i class="fa-brands fa-whatsapp text-success"></i> Jawab WA
                                </a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.admissions.destroy', $inq) }}', '{{ addslashes($inq->full_name) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pertanyaan atau konsultasi calon mahasiswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($inquiries->hasPages())
            <div class="px-4 py-3 border-top">{{ $inquiries->links() }}</div>
        @endif
    </div>
@endsection
