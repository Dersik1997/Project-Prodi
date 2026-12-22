@extends('frontend.layouts.app')

@section('title', ($isPengabdianPage ? 'Pengabdian Masyarakat (PkM)' : 'Agenda & Kegiatan') . ' — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => $isPengabdianPage ? 'Pengabdian Masyarakat (PkM)' : 'Agenda & Kegiatan Prodi',
    ])

    <section class="event-area-1 position-relative space" id="event-sec">
        <div class="container th-container4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-40 gap-3">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('events.index') }}" class="th-btn {{ !$activeType ? '' : 'style-border1' }}">Semua Kegiatan</a>
                    <a href="{{ route('events.index', ['type' => 'agenda']) }}" class="th-btn {{ $activeType === 'agenda' ? '' : 'style-border1' }}">Agenda Akademik</a>
                    <a href="{{ route('pengabdian.index') }}" class="th-btn {{ $activeType === 'pengabdian' ? '' : 'style-border1' }}">Pengabdian Masyarakat (PkM)</a>
                </div>
                <form action="{{ $isPengabdianPage ? route('pengabdian.index') : route('events.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kegiatan...">
                    <button type="submit" class="th-btn">Cari</button>
                </form>
            </div>

            <div class="event-card-wrap">
                @forelse ($events as $ev)
                    <div class="event-card style2 wow fadeInUp">
                        <div class="event-card-img global-img">
                            <img src="{{ $ev->image_url }}" alt="{{ $ev->title }}">
                            <p class="event-card-tag"><span class="tag-number">{{ $ev->event_date->format('d') }}</span>{{ $ev->event_date->format('M') }}</p>
                        </div>
                        <div class="event-content">
                            <div class="event-wrapp">
                                <span class="badge {{ $ev->type === 'pengabdian' ? 'bg-success' : 'bg-primary' }} mb-2">{{ $ev->category_label }}</span>
                                <h3 class="box-title"><a href="{{ route('events.show', $ev->slug) }}">{{ $ev->title }}</a></h3>
                                <p class="box-text">{{ $ev->excerpt }}</p>
                                <div class="blog-meta">
                                    <a class="location" href="{{ route('events.show', $ev->slug) }}"><i class="fa-solid fa-location-dot"></i> {{ $ev->location }}</a>
                                    <a class="date" href="{{ route('events.show', $ev->slug) }}"><i class="fa-regular fa-calendar-days"></i> {{ $ev->event_date->format('d M Y') }}</a>
                                    @if ($ev->time_range)
                                        <a class="time" href="{{ route('events.show', $ev->slug) }}"><i class="fa-solid fa-clock"></i> {{ $ev->time_range }}</a>
                                    @endif
                                </div>
                            </div>
                            <div class="btn-wrap">
                                <a class="th-btn style-border1 th-icon" href="{{ route('events.show', $ev->slug) }}">Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <h4>Belum ada kegiatan terdaftar pada kategori ini.</h4>
                    </div>
                @endforelse
            </div>

            @if ($events->hasPages())
                <div class="mt-50">{{ $events->links() }}</div>
            @endif
        </div>
    </section>
@endsection
