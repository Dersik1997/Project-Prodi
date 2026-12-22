@extends('dashboard.layouts.app')

@section('title', $course->exists ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.curriculums.index') }}">Kurikulum &amp; MK</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $course->exists ? 'Edit MK' : 'Tambah MK' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">STRUKTUR KURIKULUM OBE</div>
            <h1 class="adm-page-title">{{ $course->exists ? 'Edit Mata Kuliah ' . $course->code : 'Tambah Mata Kuliah Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.curriculums.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $course->exists ? route('dashboard.curriculums.update', $course) : route('dashboard.curriculums.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($course->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Detail Mata Kuliah</h2></div>
                    <div class="adm-card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="adm-label">Kode Mata Kuliah <span class="req">*</span></label>
                                <input type="text" name="code" class="adm-input text-uppercase" value="{{ old('code', $course->code) }}" placeholder="TIF101" required>
                            </div>
                            <div class="col-md-8">
                                <label class="adm-label">Nama Mata Kuliah <span class="req">*</span></label>
                                <input type="text" name="name" class="adm-input" value="{{ old('name', $course->name) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">Semester <span class="req">*</span></label>
                                <select name="semester" class="adm-select" required>
                                    @for ($s = 1; $s <= 8; $s++)
                                        <option value="{{ $s }}" {{ (int) old('semester', $course->semester) === $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">SKS Teori <span class="req">*</span></label>
                                <input type="number" name="credits_theory" class="adm-input" value="{{ old('credits_theory', $course->credits_theory) }}" min="0" max="8" required>
                            </div>
                            <div class="col-md-4">
                                <label class="adm-label">SKS Praktikum <span class="req">*</span></label>
                                <input type="number" name="credits_lab" class="adm-input" value="{{ old('credits_lab', $course->credits_lab) }}" min="0" max="6" required>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Kelompok / Kategori MK <span class="req">*</span></label>
                                <select name="category" class="adm-select" required>
                                    @foreach (['Wajib Prodi', 'Wajib Universitas (AIK)', 'Peminatan RPL', 'Peminatan AI & Data', 'Peminatan Jaringan', 'Pilihan / MBKM'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $course->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="adm-label">Dosen Pengampu / Koordinator</label>
                                <select name="lecturer_id" class="adm-select">
                                    <option value="">-- Pilih Dosen Pengampu --</option>
                                    @foreach ($lecturers as $lec)
                                        <option value="{{ $lec->id }}" {{ (int) old('lecturer_id', $course->lecturer_id) === $lec->id ? 'selected' : '' }}>{{ $lec->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Terkait Bidang Konsentrasi (Opsional)</label>
                                <select name="program_id" class="adm-select">
                                    <option value="">-- Mata Kuliah Umum Semua Konsentrasi --</option>
                                    @foreach ($programs as $prog)
                                        <option value="{{ $prog->id }}" {{ (int) old('program_id', $course->program_id) === $prog->id ? 'selected' : '' }}>{{ $prog->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="adm-label">Deskripsi Silabus Ringkas / Capaian MK</label>
                                <textarea name="description" rows="4" class="adm-textarea">{{ old('description', $course->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Dokumen RPS &amp; Status</h2></div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Unggah Berkas RPS (PDF/DOCX)</label>
                            <input type="file" name="rps_upload" class="adm-input" accept=".pdf,.doc,.docx">
                            @if ($course->rps_file)
                                <div class="adm-help mt-2">
                                    <i class="fa-solid fa-file-pdf text-danger"></i>
                                    <a href="{{ asset($course->rps_file) }}" target="_blank">Lihat RPS Tersimpan</a>
                                </div>
                            @endif
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="mkActive" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="mkActive">Mata Kuliah Aktif Ditawarkan</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan Mata Kuliah</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
