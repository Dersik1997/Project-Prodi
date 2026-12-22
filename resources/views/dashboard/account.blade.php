@extends('dashboard.layouts.app')

@section('title', 'Pengaturan Akun Saya')
@section('breadcrumb')
    <li class="current">Pengaturan Akun Saya</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">PROFIL PENGELOLA</div>
            <h1 class="adm-page-title">Pengaturan Akun Saya</h1>
            <p class="adm-page-desc">Perbarui identitas akun, kontak, foto profil, dan kata sandi akses portal kontrol.</p>
        </div>
    </div>

    <form action="{{ route('dashboard.account.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card mb-4">
                    <div class="adm-card-head">
                        <h2 class="adm-card-title">Informasi Identitas</h2>
                    </div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="adm-label">Nama Lengkap &amp; Gelar <span class="req">*</span></label>
                                <input type="text" name="name" class="adm-input" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Email Institusi <span class="req">*</span></label>
                                <input type="email" name="email" class="adm-input" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Jabatan / Posisi</label>
                                <input type="text" name="position" class="adm-input" value="{{ old('position', $user->position) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="adm-label">NIDN / NIP</label>
                                <input type="text" name="nidn" class="adm-input" value="{{ old('nidn', $user->nidn) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="adm-label">Telepon / WhatsApp</label>
                                <input type="text" name="phone" class="adm-input" value="{{ old('phone', $user->phone) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="adm-card">
                    <div class="adm-card-head">
                        <div>
                            <h2 class="adm-card-title">Ubah Kata Sandi</h2>
                            <p class="adm-card-sub">Kosongkan bagian ini apabila tidak ingin mengubah kata sandi.</p>
                        </div>
                    </div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="adm-label">Kata Sandi Saat Ini</label>
                                <input type="password" name="current_password" class="adm-input" autocomplete="new-password">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Kata Sandi Baru</label>
                                <input type="password" name="new_password" class="adm-input" autocomplete="new-password">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Konfirmasi Sandi Baru</label>
                                <input type="password" name="new_password_confirmation" class="adm-input" autocomplete="new-password">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head">
                        <h2 class="adm-card-title">Foto &amp; Hak Akses</h2>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" id="avatarPreview" style="width: 96px; height: 96px; border-radius: 50%; object-fit: cover;">
                            <div class="mt-2 fw-bold text-dark">{{ $user->name }}</div>
                            <span class="adm-badge adm-badge-blue mt-1">{{ $user->role_label }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Unggah Foto Baru</label>
                            <input type="file" name="avatar" class="adm-input" accept="image/*" data-preview-target="avatarPreview">
                        </div>
                        <button type="submit" class="btn-ummi w-100">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
