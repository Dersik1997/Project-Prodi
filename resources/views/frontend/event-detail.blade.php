@extends('frontend.layouts.app')

@section('title', $event->title . ' — ' . $prodi->short_name)
@section('meta_type', 'article')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($event->excerpt ?: $event->content), 160))
@section('meta_image', $event->image_url)

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => $event->type_label,
        'parentTitle' => 'Kegiatan',
        'parentUrl' => route('events.index'),
        'subtitle' => \Illuminate\Support\Str::limit($event->title, 36),
    ])

    <section class="space">
        <div class="container">
            <div class="row gy-5 gx-xl-5">
                <div class="col-xl-8">
                    <span class="badge {{ $event->type === 'pengabdian' ? 'bg-success' : 'bg-primary' }} mb-2">{{ $event->category_label }}</span>
                    <h2 class="sec-title mb-3">{{ $event->title }}</h2>

                    <div class="global-img mb-35">
                        <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-100 rounded-3">
                    </div>

                    @if ($event->excerpt)
                        <p class="fw-semibold fs-5 text-dark mb-3">{{ $event->excerpt }}</p>
                    @endif

                    <div class="prodi-richtext mb-4">{!! \App\Support\RichText::render($event->content) !!}</div>

                    @include('frontend.partials.share-buttons', [
                        'shareTitle' => $event->title,
                        'shareUrl' => request()->fullUrl(),
                    ])
                </div>

                <div class="col-xl-4">
                    <aside class="sidebar-area">
                        <div class="widget widget_info">
                            <h3 class="widget_title">Informasi Pelaksanaan</h3>
                            <div class="info-list">
                                <ul>
                                    <li><strong>Tanggal</strong><span>{{ $event->event_date->format('d F Y') }}</span></li>
                                    @if ($event->time_range)
                                        <li><strong>Waktu</strong><span>{{ $event->time_range }}</span></li>
                                    @endif
                                    @if ($event->location)
                                        <li><strong>Lokasi</strong><span>{{ $event->location }}</span></li>
                                    @endif
                                    @if ($event->organizer)
                                        <li><strong>Penyelenggara</strong><span>{{ $event->organizer }}</span></li>
                                    @endif
                                    @if ($event->speaker)
                                        <li><strong>Narasumber / Tim</strong><span>{{ $event->speaker }}</span></li>
                                    @endif
                                </ul>
                            </div>
                            @if ($event->registration_url)
                                @php $regHref = \App\Support\SafeUrl::href($event->registration_url, route('contact.index')); @endphp
                                <div class="mt-4">
                                    <a href="{{ str_starts_with($regHref, 'http') ? $regHref : url($regHref) }}" @if (str_starts_with($regHref, 'http')) target="_blank" rel="noopener noreferrer" @endif class="th-btn w-100">Daftar / Konfirmasi Kehadiran</a>
                                </div>
                            @endif
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection
