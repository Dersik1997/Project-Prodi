@extends('dashboard.layouts.app')

@section('title', 'Log Aktivitas Sistem')
@section('breadcrumb')
    <li class="current">Log Aktivitas</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">REKAM JEJAK AUDIT</div>
            <h1 class="adm-page-title">Log Aktivitas Pengelola Sistem</h1>
            <p class="adm-page-desc">Catatan transparan seluruh perubahan data, publikasi konten, dan sesi autentikasi pada portal Prodi.</p>
        </div>
    </div>

    <div class="adm-card">
        <div class="adm-card-head">
            <form action="{{ route('dashboard.activities.index') }}" method="GET" class="adm-toolbar">
                <select name="module" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Modul</option>
                    @foreach ($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
                <select name="action" class="adm-select" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Aksi</option>
                    @foreach (['create' => 'Tambah', 'update' => 'Perbarui', 'delete' => 'Hapus', 'status' => 'Status', 'login' => 'Login'] as $k => $v)
                        <option value="{{ $k }}" {{ request('action') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
                @if (request()->hasAny(['module', 'action']))
                    <a href="{{ route('dashboard.activities.index') }}" class="btn-ummi-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengelola</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Rincian Aktivitas</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="tabular-nums text-nowrap" style="font-size: 12.5px;">{{ $log->created_at->format('d M Y, H:i:s') }}</td>
                            <td class="fw-semibold">{{ $log->user?->name ?? 'Sistem' }}</td>
                            <td><span class="adm-badge adm-badge-navy">{{ $log->module }}</span></td>
                            <td>
                                @php
                                    $cls = match($log->action) {
                                        'create' => 'adm-badge-emerald',
                                        'delete' => 'adm-badge-crimson',
                                        'update', 'status' => 'adm-badge-blue',
                                        default => 'adm-badge-muted',
                                    };
                                @endphp
                                <span class="adm-badge {{ $cls }}">{{ strtoupper($log->action) }}</span>
                            </td>
                            <td>{{ $log->description }}</td>
                            <td class="tabular-nums text-muted" style="font-size: 12px;">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada log tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="px-4 py-3 border-top">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
