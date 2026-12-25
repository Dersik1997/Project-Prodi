@extends('dashboard.layouts.app')

@section('title', $lecturer->exists ? 'Edit Profil Dosen' : 'Tambah Dosen')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.lecturers.index') }}">Dosen &amp; Struktural</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $lecturer->exists ? 'Edit Dosen' : 'Tambah Dosen' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">DIREKTORI DOSEN &amp; STRUKTURAL</div>
            <h1 class="adm-page-title">{{ $lecturer->exists ? 'Edit Profil Dosen' : 'Tambah Dosen / Pejabat Struktural' }}</h1>
        </div>
        <a href="{{ route('dashboard.lecturers.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $lecturer->exists ? route('dashboard.lecturers.update', $lecturer) : route('dashboard.lecturers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($lecturer->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="adm-card mb-4">
                    <div class="adm-card-head"><h2 class="adm-card-title">Identitas Akademik &amp; Jabatan</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="adm-label">Nama Lengkap beserta Gelar <span class="req">*</span></label>
                                <input type="text" name="name" class="adm-input" value="{{ old('name', $lecturer->name) }}" placeholder="Dr. Nama Lengkap, S.Kom., M.Kom." required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">NIDN</label>
                                <input type="text" name="nidn" class="adm-input" value="{{ old('nidn', $lecturer->nidn) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">NIP / NBM</label>
                                <input type="text" name="nip" class="adm-input" value="{{ old('nip', $lecturer->nip) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Jabatan Fungsional (Jafung)</label>
                                <select name="functional_position" class="adm-select">
                                    <option value="">-- Pilih Jafung --</option>
                                    @foreach (['Guru Besar', 'Lektor Kepala', 'Lektor', 'Asisten Ahli', 'Tenaga Pengajar'] as $jf)
                                        <option value="{{ $jf }}" {{ old('functional_position', $lecturer->functional_position) === $jf ? 'selected' : '' }}>{{ $jf }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Status Kepegawaian <span class="req">*</span></label>
                                <select name="employment_status" class="adm-select" required>
                                    @foreach (['Dosen Tetap', 'Dosen Kontrak', 'Laboran'] as $st)
                                        <option value="{{ $st }}" {{ old('employment_status', $lecturer->employment_status ?: 'Dosen Tetap') === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Jabatan Struktural (Opsional)</label>
                                <input type="text" name="structural_position" class="adm-input" value="{{ old('structural_position', $lecturer->structural_position) }}" placeholder="Contoh: Ketua Prodi / Sekretaris Prodi">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Bidang Keahlian Utama</label>
                                <input type="text" name="expertise" class="adm-input" value="{{ old('expertise', $lecturer->expertise) }}" placeholder="Rekayasa Perangkat Lunak & Cloud">
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Riwayat Pendidikan Terakhir</label>
                                <input type="text" name="education" class="adm-input" value="{{ old('education', $lecturer->education) }}" placeholder="S2/S3 Ilmu Komputer — ITB">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Email Institusi</label>
                                <input type="email" name="email" class="adm-input" value="{{ old('email', $lecturer->email) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Telepon / WhatsApp</label>
                                <input type="text" name="phone" class="adm-input" value="{{ old('phone', $lecturer->phone) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Ruang Kerja</label>
                                <input type="text" name="office_room" class="adm-input" value="{{ old('office_room', $lecturer->office_room) }}">
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Biografi Singkat &amp; Fokus Riset</label>
                                <textarea name="bio" rows="4" class="adm-textarea">{{ old('bio', $lecturer->bio) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Mata Kuliah yang Diampu (1 mata kuliah per baris)</label>
                                <textarea name="courses_text" rows="4" class="adm-textarea">{{ old('courses_text', implode("\n", $lecturer->courses_taught ?? [])) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Profil Publikasi &amp; Tautan Akademik</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="adm-label">Jumlah Publikasi Jurnal</label>
                                <input type="number" name="publications_count" class="adm-input" value="{{ old('publications_count', $lecturer->publications_count ?? 0) }}" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Jumlah Hibah Penelitian</label>
                                <input type="number" name="research_count" class="adm-input" value="{{ old('research_count', $lecturer->research_count ?? 0) }}" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Jumlah Kegiatan PkM</label>
                                <input type="number" name="abdimas_count" class="adm-input" value="{{ old('abdimas_count', $lecturer->abdimas_count ?? 0) }}" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">URL Profil SINTA</label>
                                <input type="text" name="sinta_url" class="adm-input" value="{{ old('sinta_url', $lecturer->sinta_url) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">URL Google Scholar</label>
                                <input type="text" name="scholar_url" class="adm-input" value="{{ old('scholar_url', $lecturer->scholar_url) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">URL LinkedIn</label>
                                <input type="text" name="linkedin_url" class="adm-input" value="{{ old('linkedin_url', $lecturer->linkedin_url) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Foto Resmi &amp; Penempatan</h2></div>
                    <div class="adm-card-body">
                        <div class="adm-preview-box mb-3">
                            <img src="{{ $lecturer->photo_url }}" alt="Foto Dosen" id="lecPhotoPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Unggah Foto Dosen</label>
                            <input type="file" name="photo_file" class="adm-input" accept="image/*" data-preview-target="lecPhotoPreview">
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Urutan Tampil <span class="req">*</span></label>
                            <input type="number" name="sort_order" class="adm-input" value="{{ old('sort_order', $lecturer->sort_order ?? 1) }}" min="1" required>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_structural" value="1" id="isStructural" {{ old('is_structural', $lecturer->is_structural) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="isStructural">Tampilkan di Struktur Organisasi</label>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="lecActive" {{ old('is_active', $lecturer->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="lecActive">Status Dosen Aktif</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Data Dosen
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
