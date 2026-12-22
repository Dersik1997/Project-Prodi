@extends('dashboard.layouts.app')

@section('title', $faq->exists ? 'Edit FAQ' : 'Tambah FAQ')
@section('breadcrumb')
    <li><a href="{{ route('dashboard.faqs.index') }}">FAQ</a></li>
    <li><i class="fa-regular fa-angle-right" style="font-size: 11px;"></i></li>
    <li class="current">{{ $faq->exists ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">TANYA JAWAB (FAQ)</div>
            <h1 class="adm-page-title">{{ $faq->exists ? 'Edit Pertanyaan FAQ' : 'Tambah Pertanyaan FAQ Baru' }}</h1>
        </div>
        <a href="{{ route('dashboard.faqs.index') }}" class="btn-ummi-outline"><i class="fa-regular fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ $faq->exists ? route('dashboard.faqs.update', $faq) : route('dashboard.faqs.store') }}" method="POST">
        @csrf
        @if ($faq->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Isi Tanya Jawab</h2></div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Pertanyaan <span class="req">*</span></label>
                            <input type="text" name="question" class="adm-input" value="{{ old('question', $faq->question) }}" required>
                        </div>
                        <div>
                            <label class="adm-label">Jawaban Lengkap <span class="req">*</span></label>
                            <textarea name="answer" rows="5" class="adm-textarea" required>{{ old('answer', $faq->answer) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="adm-card">
                    <div class="adm-card-head"><h2 class="adm-card-title">Pengelompokan</h2></div>
                    <div class="adm-card-body">
                        <div class="mb-3">
                            <label class="adm-label">Kategori <span class="req">*</span></label>
                            <input type="text" name="category" class="adm-input" value="{{ old('category', $faq->category) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="adm-label">Urutan Tampil <span class="req">*</span></label>
                            <input type="number" name="sort_order" class="adm-input" value="{{ old('sort_order', $faq->sort_order ?? 1) }}" min="1" required>
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="faqAct" {{ old('is_active', $faq->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="faqAct">Tampilkan di Publik</label>
                        </div>
                        <button type="submit" class="btn-ummi w-100"><i class="fa-solid fa-floppy-disk"></i> Simpan FAQ</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
