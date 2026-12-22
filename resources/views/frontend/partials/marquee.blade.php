<div class="marquee-area space-bottom overflow-hidden">
    <div class="container-fluid p-0">
        <div class="swiper th-slider marquee-slider1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":"auto"}},"autoplay":{"delay":0,"disableOnInteraction":false},"noSwiping":"true","speed":10000,"spaceBetween":40}'>
            <div class="swiper-wrapper">
                @foreach (['REKAYASA PERANGKAT LUNAK', 'KECERDASAN BUATAN', 'TEKNO-RELIGI', 'SAINS DATA', 'CYBER SECURITY & IOT', 'KURIKULUM OBE', 'INOVASI DIGITAL', 'UMMI SUKABUMI'] as $idx => $word)
                    <div class="swiper-slide">
                        <div class="marquee-card">
                            <div class="color-masking">
                                <img src="{{ asset($idx % 2 === 0 ? 'assets/img/icon/open-book.svg' : 'assets/img/icon/scollarship.svg') }}" alt="icon">
                            </div>
                            <a href="{{ route('programs.index') }}">{{ $word }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
