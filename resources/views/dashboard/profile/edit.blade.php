@extends('dashboard.layouts.app')

@section('title', 'Identitas & Visi Misi Prodi')
@section('breadcrumb')
    <li class="current">Identitas &amp; Visi Misi Prodi</li>
@endsection

@section('content')
    <form action="{{ route('dashboard.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="adm-page-head">
            <div>
                <div class="adm-page-kicker">PENGATURAN INSTITUSI</div>
                <h1 class="adm-page-title">Identitas, Visi-Misi &amp; Kontak Program Studi</h1>
                <p class="adm-page-desc">Seluruh informasi di halaman ini tersinkronisasi langsung dengan header, footer, halaman Profil, dan Beranda website publik.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('about') }}" target="_blank" class="btn-ummi-outline">
                    <i class="fa-regular fa-eye"></i> Pratinjau Halaman Profil
                </a>
                <button type="submit" class="btn-ummi">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Seluruh Pengaturan
                </button>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-xl-8">
                <!-- Identitas Dasar & Akreditasi -->
                <div class="adm-card mb-4">
                    <div class="adm-card-head">
                        <h2 class="adm-card-title">1. Identitas Resmi &amp; Akreditasi</h2>
                    </div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="adm-label">Nama Lengkap Program Studi <span class="req">*</span></label>
                                <input type="text" name="name" class="adm-input" value="{{ old('name', $profile->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Nama Singkat (Header/Title) <span class="req">*</span></label>
                                <input type="text" name="short_name" class="adm-input" value="{{ old('short_name', $profile->short_name) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="adm-label">Kode Prodi PDDIKTI <span class="req">*</span></label>
                                <input type="text" name="code" class="adm-input" value="{{ old('code', $profile->code) }}" required>
                            </div>
                            <div class="col-md-5">
                                <label class="adm-label">Jenjang &amp; Gelar Lulusan <span class="req">*</span></label>
                                <input type="text" name="degree" class="adm-input" value="{{ old('degree', $profile->degree) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Tahun Berdiri <span class="req">*</span></label>
                                <input type="number" name="established_year" class="adm-input" value="{{ old('established_year', $profile->established_year) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Fakultas <span class="req">*</span></label>
                                <input type="text" name="faculty" class="adm-input" value="{{ old('faculty', $profile->faculty) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Universitas <span class="req">*</span></label>
                                <input type="text" name="university" class="adm-input" value="{{ old('university', $profile->university) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Peringkat Akreditasi <span class="req">*</span></label>
                                <input type="text" name="accreditation" class="adm-input" value="{{ old('accreditation', $profile->accreditation) }}" required>
                            </div>
                            <div class="col-md-8">
                                <label class="adm-label">Nomor SK Akreditasi LAM INFOKOM / BAN-PT</label>
                                <input type="text" name="accreditation_number" class="adm-input" value="{{ old('accreditation_number', $profile->accreditation_number) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Tagline Utama Prodi</label>
                                <input type="text" name="tagline" class="adm-input" value="{{ old('tagline', $profile->tagline) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Deskripsi Ringkas (Footer &amp; Sidemenu)</label>
                                <textarea name="short_description" rows="2" class="adm-textarea">{{ old('short_description', $profile->short_description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tentang, Visi, Misi & Tujuan -->
                <div class="adm-card mb-4">
                    <div class="adm-card-head">
                        <h2 class="adm-card-title">2. Tentang Prodi, Visi, Misi &amp; Tujuan</h2>
                    </div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Judul Seksi Tentang Prodi</label>
                            <input type="text" name="about_title" class="adm-input" value="{{ old('about_title', $profile->about_title) }}">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Narasi Profil Lengkap Program Studi</label>
                            <textarea name="about_description" rows="5" class="adm-textarea">{{ old('about_description', $profile->about_description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Visi Program Studi</label>
                            <textarea name="vision" rows="3" class="adm-textarea">{{ old('vision', $profile->vision) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Misi Program Studi (Tulis 1 poin per baris)</label>
                            <textarea name="missions_text" rows="5" class="adm-textarea">{{ old('missions_text', implode("\n", $profile->missions ?? [])) }}</textarea>
                            <div class="adm-help">Setiap baris baru akan otomatis ditampilkan sebagai butir daftar Misi.</div>
                        </div>
                        <div>
                            <label class="adm-label">Tujuan Strategis Program Studi (Tulis 1 poin per baris)</label>
                            <textarea name="goals_text" rows="4" class="adm-textarea">{{ old('goals_text', implode("\n", $profile->goals ?? [])) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Sambutan Kaprodi -->
                <div class="adm-card">
                    <div class="adm-card-head">
                        <h2 class="adm-card-title">3. Sambutan Ketua Program Studi</h2>
                    </div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="adm-label">Nama &amp; Gelar Ketua Prodi</label>
                                <input type="text" name="kaprodi_name" class="adm-input" value="{{ old('kaprodi_name', $profile->kaprodi_name) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Jabatan Pimpinan</label>
                                <input type="text" name="kaprodi_title" class="adm-input" value="{{ old('kaprodi_title', $profile->kaprodi_title) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Isi Pesan / Sambutan Kaprodi</label>
                                <textarea name="kaprodi_message" rows="4" class="adm-textarea">{{ old('kaprodi_message', $profile->kaprodi_message) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <!-- Foto Kaprodi & Simpan -->
                <div class="adm-card mb-4">
                    <div class="adm-card-head">
                        <h2 class="adm-card-title">Foto Sambutan &amp; Publikasi</h2>
                    </div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $profile->kaprodi_photo_url }}" alt="Kaprodi" id="kaprodiPreview">
                        </div>
                        <div class="mb-0">
                            <label class="adm-label">Ganti Foto Kaprodi</label>
                            <input type="file" name="kaprodi_photo_file" class="adm-input" accept="image/*" data-preview-target="kaprodiPreview">
                        </div>
                    </div>
                </div>

                <!-- Angka Statistik Counter -->
                <div class="adm-card mb-4">
                    <div class="adm-card-head">
                        <h2 class="adm-card-title">Angka Statistik Sivitas</h2>
                    </div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="adm-label">Mahasiswa Aktif</label>
                                <input type="number" name="stat_students" class="adm-input tabular-nums" value="{{ old('stat_students', $profile->stat_students) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="adm-label">Dosen &amp; Tendik</label>
                                <input type="number" class="adm-input tabular-nums" style="background: var(--adm-surface-alt);" value="{{ $activeLecturersCount }}" readonly title="Disinkronkan otomatis dari data Dosen &amp; Tendik aktif">
                                <div class="text-muted mt-1" style="font-size: 11px;">
                                    Sinkron otomatis dari <a href="{{ route('dashboard.lecturers.index') }}" class="text-primary fw-semibold">Data Dosen &amp; Tendik</a>.
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="adm-label">Total Alumni</label>
                                <input type="number" name="stat_alumni" class="adm-input tabular-nums" value="{{ old('stat_alumni', $profile->stat_alumni) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="adm-label">Mitra Industri</label>
                                <input type="number" name="stat_partners" class="adm-input tabular-nums" value="{{ old('stat_partners', $profile->stat_partners) }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alamat, Kontak & Media Sosial -->
                <div class="adm-card">
                    <div class="adm-card-head">
                        <h2 class="adm-card-title">Kontak &amp; Media Sosial</h2>
                    </div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Alamat Kampus</label>
                            <input type="text" name="address" class="adm-input" value="{{ old('address', $profile->address) }}">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-8">
                                <label class="adm-label">Kota / Provinsi</label>
                                <input type="text" name="city" class="adm-input" value="{{ old('city', $profile->city) }}">
                            </div>
                            <div class="col-4">
                                <label class="adm-label">Kode Pos</label>
                                <input type="text" name="postal_code" class="adm-input" value="{{ old('postal_code', $profile->postal_code) }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Email Resmi Prodi</label>
                            <input type="email" name="email" class="adm-input" value="{{ old('email', $profile->email) }}">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Telepon / WhatsApp</label>
                            <input type="text" name="phone" class="adm-input" value="{{ old('phone', $profile->phone ?: $profile->whatsapp) }}" placeholder="08xxxxxxxxxx">
                            <div class="adm-help">Nomor ini digunakan untuk kontak telepon sekaligus tautan WhatsApp resmi Program Studi.</div>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">URL Video Profil YouTube</label>
                            <input type="text" name="youtube_profile_url" class="adm-input" value="{{ old('youtube_profile_url', $profile->youtube_profile_url) }}">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">URL Embed Google Maps</label>
                            <input type="text" name="map_embed_url" class="adm-input" value="{{ old('map_embed_url', $profile->map_embed_url) }}">
                        </div>
                        <div class="mb-2">
                            <label class="adm-label">Instagram URL</label>
                            <input type="text" name="instagram_url" class="adm-input" value="{{ old('instagram_url', $profile->instagram_url) }}">
                        </div>
                        <div class="mb-2">
                            <label class="adm-label">YouTube Channel URL</label>
                            <input type="text" name="youtube_url" class="adm-input" value="{{ old('youtube_url', $profile->youtube_url) }}">
                        </div>
                        <div class="mb-2">
                            <label class="adm-label">LinkedIn URL</label>
                            <input type="text" name="linkedin_url" class="adm-input" value="{{ old('linkedin_url', $profile->linkedin_url) }}">
                        </div>
                        <div>
                            <label class="adm-label">Facebook URL</label>
                            <input type="text" name="facebook_url" class="adm-input" value="{{ old('facebook_url', $profile->facebook_url) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
