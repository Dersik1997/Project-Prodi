@extends('frontend.layouts.app')

@section('title', 'Berita & Pengumuman — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Berita & Pengumuman'])

    <section class="th-blog-wrapper space-top space-extra2-bottom">
        <div class="container">
            <div class="row gx-xl-5 gy-5">
                <div class="col-xl-8 col-lg-7">
                    @forelse ($posts as $post)
                        <div class="th-blog blog-single has-post-thumbnail">
                            <div class="blog-img">
                                <a href="{{ route('posts.show', $post->slug) }}"><img src="{{ $post->image_url }}" alt="{{ $post->title }}"></a>
                            </div>
                            <div class="blog-content">
                                <div class="blog-meta">
                                    <a href="{{ route('posts.show', $post->slug) }}"><i class="fa-solid fa-user"></i> {{ $post->author_name }}</a>
                                    <a href="{{ route('posts.show', $post->slug) }}"><i class="fa-solid fa-clock"></i> {{ optional($post->published_at)->format('d M Y') }}</a>
                                    @if ($post->category)
                                        <a href="{{ route('posts.index', ['kategori' => $post->category->slug]) }}"><i class="fa-solid fa-folder-open"></i> {{ $post->category->name }}</a>
                                    @endif
                                    <a href="{{ route('posts.show', $post->slug) }}"><i class="fa-solid fa-eye"></i> {{ $post->views_count }}x dibaca</a>
                                </div>
                                <h2 class="blog-title"><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h2>
                                <p class="blog-text">{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 180) }}</p>
                                <a href="{{ route('posts.show', $post->slug) }}" class="th-btn style-border1 th-icon">Baca Selengkapnya</a>
                            </div>
                        </div>
                    @empty
                        <div class="p-5 border rounded-3 text-center">
                            <h4>Tidak ditemukan artikel yang cocok.</h4>
                            <a href="{{ route('posts.index') }}" class="th-btn mt-3">Tampilkan Semua Berita</a>
                        </div>
                    @endforelse

                    @if ($posts->hasPages())
                        <div class="mt-4">{{ $posts->links() }}</div>
                    @endif
                </div>

                <div class="col-xl-4 col-lg-5">
                    <aside class="sidebar-area sidebar-sticky">
                        <div class="widget widget_search">
                            <form class="search-form" action="{{ route('posts.index') }}" method="GET">
                                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita atau topik...">
                                <button type="submit"><i class="far fa-search"></i></button>
                            </form>
                        </div>

                        <div class="widget widget_categories">
                            <h3 class="widget_title">Kategori Informasi</h3>
                            <ul>
                                @foreach ($categories as $cat)
                                    <li>
                                        <a href="{{ route('posts.index', ['kategori' => $cat->slug]) }}">
                                            <img src="{{ asset($cat->icon ?: 'assets/img/icon/sidebar-cat1.svg') }}" class="categories-icon" alt="icon"> {{ $cat->name }}
                                        </a>
                                        <span>({{ $cat->posts_count }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="widget">
                            <h3 class="widget_title">Artikel Terbaru</h3>
                            <div class="recent-post-wrap">
                                @foreach ($recentPosts as $rp)
                                    <div class="recent-post">
                                        <div class="media-img">
                                            <a href="{{ route('posts.show', $rp->slug) }}"><img src="{{ $rp->image_url }}" alt="{{ $rp->title }}"></a>
                                        </div>
                                        <div class="media-body">
                                            <h4 class="post-title"><a class="text-inherit" href="{{ route('posts.show', $rp->slug) }}">{{ \Illuminate\Support\Str::limit($rp->title, 52) }}</a></h4>
                                            <div class="recent-post-meta">
                                                <a href="{{ route('posts.show', $rp->slug) }}"><i class="far fa-calendar"></i>{{ optional($rp->published_at)->format('d M Y') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection
