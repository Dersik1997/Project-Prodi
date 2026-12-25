<div class="breadcumb-wrapper position-relative" data-bg-src="{{ asset('assets/img/shape/breadcrumb-shep.png') }}">
    <div class="breadcumb-banner">
        <img src="{{ asset('assets/img/breadcrumb/breadcumb-banner.png') }}" alt="bg-banner">
    </div>
    <div class="breadcumb-shape">
        <img src="{{ asset('assets/img/shape/triangle-light.svg') }}" alt="shape" class="jump">
    </div>
    <div class="container th-container4">
        <div class="row">
            <div class="col-xxl-5">
                <div class="breadcumb-content">
                    <h1 class="breadcumb-title">{{ $title }}</h1>
                    <ul class="breadcumb-menu">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        @if (!empty($parentTitle) && !empty($parentUrl))
                            <li><a href="{{ $parentUrl }}">{{ $parentTitle }}</a></li>
                        @endif
                        <li>{{ $subtitle ?? $title }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
