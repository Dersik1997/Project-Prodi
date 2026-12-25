@extends('frontend.layouts.app')

@section('title', $post->title . ' — ' . $prodi->short_name)
@section('meta_type', 'article')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 160))
@section('meta_image', $post->image_url)

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => 'Detail Berita',
        'parentTitle' => 'Berita',
        'parentUrl' => route('posts.index'),
        'subtitle' => \Illuminate\Support\Str::limit($post->title, 36),
    ])

    <section class="th-blog-wrapper blog-details space-top space-extra2-bottom">
        <div class="container">
            <div class="row gx-xl-5 gy-5">
                <div class="col-xl-8 col-lg-7">
                    <div class="th-blog blog-single">
                        <div class="blog-img">
                            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-100">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a href="#"><i class="fa-solid fa-user"></i> {{ $post->author_name }}</a>
                                <a href="#"><i class="fa-solid fa-clock"></i> {{ optional($post->published_at)->format('d F Y') }}</a>
                                @if ($post->category)
                                    <a href="{{ route('posts.index', ['kategori' => $post->category->slug]) }}"><i class="fa-solid fa-folder-open"></i> {{ $post->category->name }}</a>
                                @endif
                                <a href="#"><i class="fa-solid fa-eye"></i> {{ number_format($post->views_count) }} pembaca</a>
                            </div>

                            <h2 class="blog-title">{{ $post->title }}</h2>

                            @if ($post->excerpt)
                                <blockquote class="my-4">{{ $post->excerpt }}</blockquote>
                            @endif

                            <div class="prodi-richtext">{!! \App\Support\RichText::render($post->content) !!}</div>

                            @if (count($post->tag_list) > 0)
                                <div class="share-links clearfix mt-40">
                                    <div class="row justify-content-between">
                                        <div class="col-md-auto">
                                            <span class="share-links-title">Topik:</span>
                                            <div class="tagcloud">
                                                @foreach ($post->tag_list as $tag)
                                                    <a href="{{ route('posts.index', ['tag' => $tag]) }}">{{ $tag }}</a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @include('frontend.partials.share-buttons', [
                                'shareTitle' => $post->title,
                                'shareUrl' => request()->fullUrl(),
                            ])
                        </div>
                    </div>

                    <!-- Daftar Komentar -->
                    <div class="th-comments-wrap mt-40">
                        <h2 class="blog-inner-title h4"><i class="far fa-comments me-2"></i>Komentar ({{ $post->approvedComments->count() }})</h2>
                        <ul class="comment-list">
                            @forelse ($post->approvedComments as $cm)
                                <li class="th-comment-item">
                                    <div class="th-post-comment">
                                        <div class="comment-avater">
                                            <img src="{{ asset('assets/img/blog/author.png') }}" alt="Comment Author">
                                        </div>
                                        <div class="comment-content">
                                            <h3 class="name">{{ $cm->name }}</h3>
                                            <span class="commented-on"><i class="far fa-calendar"></i>{{ $cm->created_at->format('d M Y, H:i') }}</span>
                                            <p class="text">{{ $cm->comment }}</p>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="text-muted">Belum ada komentar. Jadilah yang pertama memberikan tanggapan.</li>
                            @endforelse
                        </ul>
                    </div>

                    <!-- Form Komentar -->
                    <div class="th-comment-form mt-40">
                        <div class="form-title">
                            <h3 class="blog-inner-title h4 mb-2">Tinggalkan Tanggapan</h3>
                            <p class="form-text">Alamat email Anda tidak akan dipublikasikan.</p>
                        </div>
                        <form action="{{ route('posts.comments.store', $post) }}" method="POST">
                            @csrf
                            <input type="text" name="hp_field" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;" aria-hidden="true">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <input type="text" name="name" placeholder="Nama Lengkap*" class="form-control" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input type="email" name="email" placeholder="Alamat Email*" class="form-control" required>
                                </div>
                                <div class="col-12 form-group">
                                    <textarea name="comment" placeholder="Tulis komentar atau pertanyaan Anda*" class="form-control" rows="4" required></textarea>
                                </div>
                                <div class="col-12 form-group mb-0">
                                    <button type="submit" class="th-btn">Kirim Komentar</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-5">
                    <aside class="sidebar-area sidebar-sticky">
                        <div class="widget widget_categories">
                            <h3 class="widget_title">Kategori Berita</h3>
                            <ul>
                                @foreach ($categories as $cat)
                                    <li>
                                        <a href="{{ route('posts.index', ['kategori' => $cat->slug]) }}">{{ $cat->name }}</a>
                                        <span>({{ $cat->posts_count }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="widget">
                            <h3 class="widget_title">Berita Lainnya</h3>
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
