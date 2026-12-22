@extends('dashboard.layouts.app')

@section('title', 'Kotak Masuk Kontak')
@section('breadcrumb')
    <li class="current">Kotak Masuk Kontak</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">LAYANAN KOMUNIKASI PUBLIK</div>
            <h1 class="adm-page-title">Kotak Masuk Pesan &amp; Kerja Sama</h1>
            <p class="adm-page-desc">Daftar pertanyaan, permohonan kunjungan sekolah, dan penawaran kemitraan yang dikirim dari halaman Kontak.</p>
        </div>
        <a href="{{ route('dashboard.export.messages', request()->only(['status'])) }}" class="btn-ummi-outline">
            <i class="fa-solid fa-file-excel text-success"></i> Export Excel (CSV)
        </a>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.messages.index') }}" method="GET" class="adm-toolbar w-100">
                <div class="adm-search-box">
                    <i class="fa-regular fa-magnifying-glass"></i>
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari nama pengirim, email, atau subjek...">
                </div>
                <select name="status" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
                    <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Sudah Dibalas</option>
                </select>
                <button type="submit" class="btn-ummi-outline">Filter</button>
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengirim</th>
                        <th>Subjek &amp; Cuplikan Pesan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $msg)
                        <tr style="{{ $msg->status === 'unread' ? 'background-color: #F6F9FE;' : '' }}">
                            <td class="tabular-nums text-nowrap" style="font-size: 12.5px;">{{ $msg->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $msg->name }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $msg->email }} {{ $msg->phone ? '• ' . $msg->phone : '' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $msg->subject ?: 'Pertanyaan Umum Website' }}</div>
                                <div class="text-secondary" style="font-size: 12.5px;">{{ \Illuminate\Support\Str::limit($msg->message, 80) }}</div>
                            </td>
                            <td>
                                @if ($msg->status === 'unread')
                                    <span class="adm-badge adm-badge-amber">Belum Dibaca</span>
                                @elseif ($msg->status === 'replied')
                                    <span class="adm-badge adm-badge-emerald">Sudah Dibalas</span>
                                @else
                                    <span class="adm-badge adm-badge-muted">Dibaca</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($msg->phone)
                                    @php
                                        $msgWa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $msg->phone));
                                        $msgSubj = $msg->subject ?: 'Layanan Informasi Prodi';
                                        $msgWaText = rawurlencode("Assalamu'alaikum Bapak/Ibu {$msg->name}, kami dari Sekretariat Program Studi Teknik Informatika UMMI menindaklanjuti pesan Anda terkait \"{$msgSubj}\".");
                                    @endphp
                                    <a href="https://wa.me/{{ $msgWa }}?text={{ $msgWaText }}" target="_blank" class="btn-ummi-outline btn-ummi-sm" title="Balas Cepat via WhatsApp">
                                        <i class="fa-brands fa-whatsapp text-success"></i> WA
                                    </a>
                                @endif
                                <a href="{{ route('dashboard.messages.show', $msg) }}" class="btn-ummi btn-ummi-sm">Buka &amp; Tindak Lanjut</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.messages.destroy', $msg) }}', 'pesan dari {{ addslashes($msg->name) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Kotak masuk kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($messages->hasPages())
            <div class="px-4 py-3 border-top">{{ $messages->links() }}</div>
        @endif
    </div>
@endsection
