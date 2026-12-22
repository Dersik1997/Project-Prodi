@extends('dashboard.layouts.app')

@section('title', 'Peminat Pendaftaran Mahasiswa Baru (PMB)')
@section('breadcrumb')
    <li class="current">Peminat PMB</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">PENERIMAAN MAHASISWA BARU</div>
            <h1 class="adm-page-title">Data Konsultasi &amp; Peminat PMB</h1>
            <p class="adm-page-desc">Daftar calon mahasiswa baru yang mengisi formulir minat studi dan konsultasi pendaftaran Prodi TI UMMI.</p>
        </div>
        <a href="{{ route('dashboard.export.admissions', request()->only(['status', 'q'])) }}" class="btn-ummi-outline">
            <i class="fa-solid fa-file-excel text-success"></i> Export Excel (CSV)
        </a>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.admissions.index') }}" method="GET" class="adm-toolbar w-100">
                <div class="adm-search-box">
                    <i class="fa-regular fa-magnifying-glass"></i>
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari nama calon mahasiswa, asal sekolah, atau minat konsentrasi...">
                </div>
                <select name="status" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="baru" {{ request('status') === 'baru' ? 'selected' : '' }}>Peminat Baru</option>
                    <option value="dihubungi" {{ request('status') === 'dihubungi' ? 'selected' : '' }}>Sudah Dihubungi</option>
                    <option value="terdaftar" {{ request('status') === 'terdaftar' ? 'selected' : '' }}>Sudah Mendaftar Resmi</option>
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
                        <th>Minat Konsentrasi &amp; Pesan</th>
                        <th>Tindak Lanjut</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inquiries as $inq)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $inq->full_name }}</div>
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
                            <td style="min-width: 210px;">
                                <form action="{{ route('dashboard.admissions.update', $inq) }}" method="POST" class="d-flex gap-1">
                                    @csrf @method('PUT')
                                    <select name="status" class="adm-select py-1 px-2" style="font-size: 12.5px;" onchange="this.form.submit()">
                                        <option value="baru" {{ $inq->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                        <option value="dihubungi" {{ $inq->status === 'dihubungi' ? 'selected' : '' }}>Dihubungi</option>
                                        <option value="terdaftar" {{ $inq->status === 'terdaftar' ? 'selected' : '' }}>Terdaftar</option>
                                        <option value="arsip" {{ $inq->status === 'arsip' ? 'selected' : '' }}>Arsip</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                @php
                                    $waNum = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $inq->phone));
                                    $minat = $inq->program_interest ?: 'S1 Teknik Informatika';
                                    $waText = rawurlencode("Assalamu'alaikum Kak {$inq->full_name}, kami dari Tim Layanan PMB Program Studi Teknik Informatika Universitas Muhammadiyah Sukabumi (UMMI) menindaklanjuti konsultasi minat studi Kakak pada konsentrasi {$minat}. Apakah ada informasi jalur masuk atau beasiswa yang ingin didiskusikan lebih lanjut?");
                                @endphp
                                <a href="https://wa.me/{{ $waNum }}?text={{ $waText }}" target="_blank" class="btn-ummi-outline btn-ummi-sm" title="Follow-up Cepat WhatsApp dengan Template">
                                    <i class="fa-brands fa-whatsapp text-success"></i> Follow-up WA
                                </a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.admissions.destroy', $inq) }}', '{{ addslashes($inq->full_name) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data peminat PMB.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($inquiries->hasPages())
            <div class="px-4 py-3 border-top">{{ $inquiries->links() }}</div>
        @endif
    </div>
@endsection
