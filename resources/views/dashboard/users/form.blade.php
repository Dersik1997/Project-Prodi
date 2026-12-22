@extends('dashboard.layouts.app')

@section('title', $managedUser->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.users.index') }}">Pengguna &amp; Akses</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $managedUser->exists ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">MANAJEMEN PENGGUNA</div>
            <h1 class="adm-page-title">{{ $managedUser->exists ? 'Edit Akun Pengguna' : 'Buat Akun Pengelola Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.users.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $managedUser->exists ? route('dashboard.users.update', $managedUser) : route('dashboard.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($managedUser->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Profil &amp; Kredensial</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="adm-label">Nama Lengkap <span class="req">*</span></label>
                                <input type="text" name="name" class="adm-input" value="{{ old('name', $managedUser->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Email Login <span class="req">*</span></label>
                                <input type="email" name="email" class="adm-input" value="{{ old('email', $managedUser->email) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Peran Sistem <span class="req">*</span></label>
                                <select name="role" class="adm-select" required>
                                    <option value="superadmin" {{ old('role', $managedUser->role) === 'superadmin' ? 'selected' : '' }}>Super Administrator</option>
                                    <option value="kaprodi" {{ old('role', $managedUser->role) === 'kaprodi' ? 'selected' : '' }}>Ketua Program Studi</option>
                                    <option value="admin" {{ old('role', $managedUser->role) === 'admin' ? 'selected' : '' }}>Admin Sekretariat</option>
                                    <option value="dosen" {{ old('role', $managedUser->role) === 'dosen' ? 'selected' : '' }}>Dosen / Editor Ilmiah</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Jabatan</label>
                                <input type="text" name="position" class="adm-input" value="{{ old('position', $managedUser->position) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">NIDN / NIP</label>
                                <input type="text" name="nidn" class="adm-input" value="{{ old('nidn', $managedUser->nidn) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Kata Sandi {{ $managedUser->exists ? '(Kosongkan jika tetap)' : '*' }}</label>
                                <input type="password" name="password" class="adm-input" {{ $managedUser->exists ? '' : 'required' }}>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Konfirmasi Kata Sandi</label>
                                <input type="password" name="password_confirmation" class="adm-input" {{ $managedUser->exists ? '' : 'required' }}>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Status Akun</h2></div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Telepon / WhatsApp</label>
                            <input type="text" name="phone" class="adm-input" value="{{ old('phone', $managedUser->phone) }}">
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="usrAct" {{ old('is_active', $managedUser->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="usrAct">Izinkan Login Aktif</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Pengguna</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
