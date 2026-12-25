@php
    $rumpunItems = [
        ['label' => 'ALGORITMA DAN PEMROGRAMAN', 'filter' => 'Algoritma dan Pemrograman', 'icon' => 'fa-solid fa-code'],
        ['label' => 'REKAYASA PERANGKAT LUNAK', 'filter' => 'Rekayasa Perangkat Lunak', 'icon' => 'fa-solid fa-laptop-code'],
        ['label' => 'SISTEM CERDAS', 'filter' => 'Sistem Cerdas', 'icon' => 'fa-solid fa-brain'],
        ['label' => 'KOMPUTER ARSITEKTUR', 'filter' => 'Komputer Arsitektur', 'icon' => 'fa-solid fa-microchip'],
        ['label' => 'DISTRIBUTED SYSTEM', 'filter' => 'Distributed System', 'icon' => 'fa-solid fa-network-wired'],
        ['label' => 'MATEMATIKA DAN STATISTIKA', 'filter' => 'Matematika dan Statistika', 'icon' => 'fa-solid fa-square-root-variable'],
        ['label' => 'GRAFIK KOMPUTER DAN MULTIMEDIA', 'filter' => 'Grafik Komputer dan Multimedia', 'icon' => 'fa-solid fa-palette'],
        ['label' => 'PRAKTIK PROFESIONAL', 'filter' => 'Praktik Profesional', 'icon' => 'fa-solid fa-briefcase'],
    ];
@endphp

<div class="marquee-area space-bottom overflow-hidden" style="padding-top: 48px;">
    <div class="container-fluid p-0">
        <div class="swiper th-slider marquee-slider1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":"auto"}},"autoplay":{"delay":0,"disableOnInteraction":false},"noSwiping":"true","speed":10000,"spaceBetween":40}'>
            <div class="swiper-wrapper">
                @foreach ($rumpunItems as $item)
                    <div class="swiper-slide">
                        <div class="marquee-card">
                            <span class="d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px; color: #1976D2; font-size: 26px;">
                                <i class="{{ $item['icon'] }}"></i>
                            </span>
                            <a href="{{ route('curriculum', ['rumpun' => $item['filter']]) }}">{{ $item['label'] }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
