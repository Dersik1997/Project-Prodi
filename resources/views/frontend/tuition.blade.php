@extends('frontend.layouts.app')

@section('title', 'Biaya Pendidikan & Beasiswa — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Biaya Pendidikan & Beasiswa'])

    <section class="space-top overflow-hidden position-relative">
        <div class="container th-container4">
            <div class="row gx-0">
                <div class="price-item_wrapp">
                    @foreach ($packages as $pkg)
                        <div class="price-item">
                            <div class="box-img global-img">
                                <img src="{{ $pkg->image_url }}" alt="{{ $pkg->name }}">
                            </div>
                            <div class="price-content">
                                <div>
                                    <div class="price-left">
                                        <div class="icon"><img src="{{ asset('assets/img/icon/hat.svg') }}" alt=""></div>
                                        <h3 class="box-title">{{ $pkg->name }}</h3>
                                    </div>
                                    @if ($pkg->subtitle)
                                        <p class="mb-2 text-secondary">{{ $pkg->subtitle }}</p>
                                    @endif
                                    <div class="price-descrition">
                                        <span class="text">Biaya Pendidikan:</span>
                                        <p><span class="price">{{ $pkg->fee_range }}</span> {{ $pkg->period_label }}</p>
                                    </div>
                                    <div class="btn-wrap">
                                        <a href="{{ route('contact.index') }}" class="th-btn th-icon">Daftar / Konsultasi</a>
                                    </div>
                                </div>
                                <div class="divided"></div>
                                <div class="price-list_wrapp">
                                    @if (!empty($pkg->scholarships))
                                        <div class="pricce-list">
                                            <h3 class="box-title">Beasiswa Tersedia:</h3>
                                            <div class="checklist style6">
                                                <ul>
                                                    @foreach ($pkg->scholarships as $sc)<li>{{ $sc }}</li>@endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                    @if (!empty($pkg->additional_costs))
                                        <div class="pricce-list">
                                            <h3 class="box-title">Cakupan Biaya:</h3>
                                            <div class="checklist style6">
                                                <ul>
                                                    @foreach ($pkg->additional_costs as $ac)<li>{{ $ac }}</li>@endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                    @if (!empty($pkg->payment_options))
                                        <div class="pricce-list">
                                            <h3 class="box-title">Skema Pembayaran:</h3>
                                            <div class="checklist style6">
                                                <ul>
                                                    @foreach ($pkg->payment_options as $po)<li>{{ $po }}</li>@endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="space overflow-hidden">
        <div class="container th-container4">
            <div class="title-area text-center">
                <span class="sub-title">TANYA JAWAB PMB</span>
                <h2 class="sec-title">Informasi Seputar Pendaftaran &amp; Beasiswa</h2>
            </div>
            <div class="accordion" id="tuitionFaqAccordion">
                @foreach ($faqs as $idx => $faq)
                    <div class="accordion-card style2 {{ $idx === 0 ? 'active' : '' }}">
                        <div class="accordion-header">
                            <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq-{{ $faq->id }}">
                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}. {{ $faq->question }}
                            </button>
                        </div>
                        <div id="tfaq-{{ $faq->id }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#tuitionFaqAccordion">
                            <div class="accordion-body"><p class="faq-text">{{ $faq->answer }}</p></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
