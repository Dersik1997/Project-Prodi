@extends('dashboard.layouts.app')

@section('title', 'Pengabdian Masyarakat & Agenda')
@section('breadcrumb')
    <li class="current">Pengabdian &amp; Agenda</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">KEGIATAN SIVITAS &amp; PENGABDIAN</div>
            <h1 class="adm-page-title">Pengabdian Masyarakat (PkM) &amp; Agenda Acara</h1>
            <p class="adm-page-desc">Kelola jadwal seminar, workshop, kuliah tamu, serta program pengabdian masyarakat dosen dan mahasiswa.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.events.create', ['type' => 'pengabdian']) }}" class="btn-ummi-outline"><i class="fa-solid fa-hand-holding-heart"></i> + Kegiatan PkM</a>
            <a href="{{ route('dashboard.events.create', ['type' => 'agenda']) }}" class="btn-ummi"><i class="fa-solid fa-plus"></i> + Agenda Acara</a>
        </div>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.events.index') }}" method="GET" class="adm-toolbar w-100">
                <div class="adm-search-box">
                    <i class="fa-regular fa-magnifying-glass"></i>
                    <input type="text" name="q" class="adm-input" value="{{ request('q') }}" placeholder="Cari nama kegiatan atau lokasi...">
                </div>
                <select name="type" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Jenis Kegiatan</option>
                    <option value="agenda" {{ request('type') === 'agenda' ? 'selected' : '' }}>Agenda Akademik</option>
                    <option value="pengabdian" {{ request('type') === 'pengabdian' ? 'selected' : '' }}>Pengabdian Masyarakat (PkM)</option>
                </select>
                <button type="submit" class="btn-ummi-outline">Filter</button>
                @if (request()->hasAny(['q', 'type']))
                    <a href="{{ route('dashboard.events.index') }}" class="btn-ummi-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kegiatan &amp; Lokasi</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $ev)
                        <tr>
                            <td class="tabular-nums text-nowrap">
                                <div class="fw-bold text-dark">{{ $ev->event_date->format('d M Y') }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $ev->time_range }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $ev->image_url }}" alt="" class="adm-thumb">
                                    <div>
                                        <div class="fw-bold text-dark">{{ \Illuminate\Support\Str::limit($ev->title, 72) }}</div>
                                        <div class="text-muted" style="font-size: 12px;"><i class="fa-regular fa-location-dot me-1"></i>{{ $ev->location }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="adm-badge {{ $ev->type === 'pengabdian' ? 'adm-badge-emerald' : 'adm-badge-navy' }}">
                                    {{ $ev->type === 'pengabdian' ? 'Pengabdian (PkM)' : $ev->category_label }}
                                </span>
                            </td>
                            <td>
                                @if ($ev->status === 'upcoming')
                                    <span class="adm-badge adm-badge-blue">Akan Datang</span>
                                @elseif ($ev->status === 'completed')
                                    <span class="adm-badge adm-badge-emerald">Terlaksana</span>
                                @else
                                    <span class="adm-badge adm-badge-muted">Draf</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('events.show', $ev->slug) }}" target="_blank" class="btn-ummi-outline btn-ummi-sm"><i class="fa-regular fa-eye"></i></a>
                                <a href="{{ route('dashboard.events.edit', $ev) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.events.destroy', $ev) }}', '{{ addslashes(\Illuminate\Support\Str::limit($ev->title, 48)) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kegiatan terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($events->hasPages())
            <div class="px-4 py-3 border-top">{{ $events->links() }}</div>
        @endif
    </div>
@endsection
