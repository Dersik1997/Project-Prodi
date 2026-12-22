@extends('dashboard.layouts.app')

@section('title', 'Pengguna & Hak Akses')
@section('breadcrumb')
    <li class="current">Pengguna &amp; Akses</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">KEAMANAN &amp; OTORISASI</div>
            <h1 class="adm-page-title">Manajemen Pengguna &amp; Peran Pengelola</h1>
            <p class="adm-page-desc">Kelola akun Superadmin, Ketua Program Studi, Admin Sekretariat, dan Editor Dosen.</p>
        </div>
        <a href="{{ route('dashboard.users.create') }}" class="btn-ummi"><i class="fa-solid fa-user-plus"></i> Tambah Pengguna</a>
    </div>

    <div class="adm-card">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Peran</th>
                        <th>Jabatan &amp; NIDN</th>
                        <th>Login Terakhir</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="adm-avatar">{{ $u->initials }}</span>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $u->name }}</div>
                                        <div class="text-muted" style="font-size: 12px;">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="adm-badge adm-badge-blue">{{ $u->role_label }}</span></td>
                            <td>
                                <div>{{ $u->position ?: '-' }}</div>
                                <div class="text-muted tabular-nums" style="font-size: 12px;">{{ $u->nidn ?: '' }}</div>
                            </td>
                            <td class="tabular-nums text-muted" style="font-size: 12.5px;">
                                {{ $u->last_login_at ? $u->last_login_at->diffForHumans() : 'Belum pernah' }}
                            </td>
                            <td>
                                <span class="adm-badge {{ $u->is_active ? 'adm-badge-emerald' : 'adm-badge-crimson' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('dashboard.users.edit', $u) }}" class="btn-ummi-outline btn-ummi-sm">Edit</a>
                                @if ($u->id !== auth()->id())
                                    <button type="button" class="btn-ummi-danger" onclick="confirmDelete('{{ route('dashboard.users.destroy', $u) }}', '{{ addslashes($u->name) }}')">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
