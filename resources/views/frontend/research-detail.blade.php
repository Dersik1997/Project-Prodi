@extends('frontend.layouts.app')

@section('title', $research->title . ' — Penelitian ' . $prodi->short_name)
@section('meta_type', 'article')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($research->abstract ?: $research->content), 160))
@section('meta_image', $research->image_url)

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => 'Detail Penelitian',
        'parentTitle' => 'Penelitian',
        'parentUrl' => route('researches.index'),
        'subtitle' => \Illuminate\Support\Str::limit($research->title, 38),
    ])

    <section class="space">
        <div class="container">
            <div class="row gy-5 gx-xl-5">
                <div class="col-xl-8">
                    <span class="badge bg-primary mb-2">{{ $research->category }} &bull; Tahun {{ $research->year }}</span>
                    <h2 class="sec-title mb-3">{{ $research->title }}</h2>

                    <div class="global-img mb-35">
                        <img src="{{ $research->image_url }}" alt="{{ $research->title }}" class="w-100 rounded-3">
                    </div>

                    <h4 class="h4 mb-2">Abstrak</h4>
                    <div class="p-4 rounded-3 bg-light border mb-4">{{ $research->abstract }}</div>

                    @if ($research->content)
                        <h4 class="h4 mb-3">Uraian &amp; Temuan Penelitian</h4>
                        <div class="prodi-richtext mb-4">{!! \App\Support\RichText::render($research->content) !!}</div>
                    @endif

                    @if ($pubUrl = \App\Support\SafeUrl::external($research->publication_url))
                        <a href="{{ $pubUrl }}" target="_blank" rel="noopener noreferrer" class="th-btn th-icon">
                            Buka Publikasi Jurnal / DOI
                        </a>
                    @endif
                </div>

                <div class="col-xl-4">
                    <aside class="sidebar-area">
                        <div class="widget widget_info">
                            <h3 class="widget_title">Metadata Penelitian</h3>
                            <div class="info-list">
                                <ul>
                                    <li>
                                        <strong>Ketua Peneliti</strong>
                                        <span>
                                            @if ($research->lecturer)
                                                <a href="{{ route('lecturers.show', $research->lecturer->slug) }}">{{ $research->lead_researcher }}</a>
                                            @else
                                                {{ $research->lead_researcher }}
                                            @endif
                                        </span>
                                    </li>
                                    @if ($research->team_members)
                                        <li><strong>Tim Peneliti</strong><span>{{ $research->team_members }}</span></li>
                                    @endif
                                    <li><strong>Tahun Pelaksanaan</strong><span>{{ $research->year }}</span></li>
                                    @if ($research->funding_source)
                                        <li><strong>Sumber Pendanaan</strong><span>{{ $research->funding_source }}</span></li>
                                    @endif
                                    @if ($research->journal_name)
                                        <li><strong>Jurnal / Publikasi</strong><span>{{ $research->journal_name }}</span></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection
