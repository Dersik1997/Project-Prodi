@extends('dashboard.layouts.app')

@section('title', 'Detail Pesan Kontak')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.messages.index') }}">Kotak Masuk</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">Detail Pesan</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">RINCIAN PESAN MASUK</div>
            <h1 class="adm-page-title">{{ $message->subject ?: 'Pesan Pengunjung Website' }}</h1>
        </div>
        <a href="{{ route('dashboard.messages.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali ke Kotak Masuk</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <div class="fw-bold text-dark fs-6">{{ $message->name }}</div>
                        <div class="text-muted" style="font-size: 12.5px;">
                            {{ $message->email }}
                            @if ($message->phone) &bull; Telp/WA: {{ $message->phone }} @endif
                            &bull; Diterima {{ $message->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>
                <div class="adm-card-body">
                    <div class="p-3 rounded-3 border mb-4" style="background: var(--adm-surface-alt); white-space: pre-line; font-size: 14.5px; line-height: 1.75;">{{ $message->message }}</div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . ($message->subject ?: 'Layanan Prodi Teknik Informatika UMMI')) }}" class="btn-ummi">
                            <i class="fa-regular fa-envelope"></i> Balas via Email
                        </a>
                        @if ($message->phone)
                            @php
                                $waPhone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $message->phone));
                            @endphp
                            <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="btn-ummi-outline">
                                <i class="fa-brands fa-whatsapp text-success"></i> Hubungi via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="adm-card">
                <div class="adm-card-head"><h2 class="adm-card-title">Status &amp; Catatan Tindak Lanjut</h2></div>
                <div class="adm-card-body">
                    <form action="{{ route('dashboard.messages.update', $message) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="adm-label">Status Penanganan</label>
                            <select name="status" class="adm-select">
                                <option value="unread" {{ $message->status === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                                <option value="read" {{ $message->status === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
                                <option value="replied" {{ $message->status === 'replied' ? 'selected' : '' }}>Sudah Dibalas / Selesai</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Catatan Internal Sekretariat</label>
                            <textarea name="admin_notes" rows="4" class="adm-textarea" placeholder="Tulis catatan tindak lanjut...">{{ old('admin_notes', $message->admin_notes) }}</textarea>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Tindak Lanjut</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
