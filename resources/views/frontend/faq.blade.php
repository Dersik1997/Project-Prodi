@extends('frontend.layouts.app')

@section('title', 'Tanya Jawab (FAQ) — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Tanya Jawab (FAQ)'])

    <section class="space">
        <div class="container th-container4">
            <div class="row justify-content-center">
                <div class="col-xl-9">
                    <div class="title-area text-center mb-50">
                        <span class="sub-title">PUSAT INFORMASI</span>
                        <h2 class="sec-title">Pertanyaan yang Sering Diajukan</h2>
                    </div>

                    <div class="accordion" id="pageFaqAccordion">
                        @foreach ($faqs as $idx => $faq)
                            <div class="accordion-card style2 {{ $idx === 0 ? 'active' : '' }}">
                                <div class="accordion-header">
                                    <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#pfaq-{{ $faq->id }}">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}. {{ $faq->question }}
                                    </button>
                                </div>
                                <div id="pfaq-{{ $faq->id }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#pageFaqAccordion">
                                    <div class="accordion-body">
                                        <span class="badge bg-light text-primary border mb-2">{{ $faq->category }}</span>
                                        <p class="faq-text">{{ $faq->answer }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
