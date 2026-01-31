@extends('layouts.app')
@section('links')

    <meta itemprop="image" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}">
    <title>{{ $post->title }}</title>
    <meta name="description" content="{{ $post->description }}" />
    <meta name="keywords"
        content="twinflamespace, близнецовое пламя,  vanobospace, осознанность, силысвета, бог, пробуждение, просветление, отношения, семья, духовныйрост" />

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $post->title }}" />
    <meta property="og:type" content="article" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:description" content="{{ $post->description }}" />
    <meta property="og:site_name" content="Близнецовое пламя" />
    <meta property="og:image" content="{{asset($post->thumbnail)}}" />
    <meta property="fb:app_id" content="471633576575196" />


    <link href="{{asset('front/css/featherlight.css')}}" rel="stylesheet" type="text/css">
    <link href="{{asset('front/css/rrssb.css')}}" rel="stylesheet" type="text/css">
@endsection

@section('comments')
@endsection
@section('content')

    <!-- PAGE TITLE -->
    <div class="eskimo-page-title">
        <h1><span>{{ $post->title }}</span>
        </h1>


        <div class="eskimo-page-title-meta">
            <div class="eskimo-author-meta">
                <a class="author-meta" href="#">{{ $post->user->name }}</a>


            </div>
            <div class="eskimo-cat-meta">
                @foreach($post->categories as $category)
                    <a href="{{ route('categories.blog', ['url' => $category->url]) }}">{{$category->title}}&nbsp;
                    </a>
                @endforeach
            </div>
            <div class="eskimo-date-meta">{{ $post->date_created }}</div>
            @auth
                @if(Auth::user()->isVanobospace())
                    <div class="eskimo-date-meta">{{ $post->numberViews->show_count }}</div>
                    <div class="eskimo-date-meta">{{ $post->numberViews->show_count_ip }}</div>
                    <a href="{{ route('posts.edit', ['post' => $post]) }}" class="badge badge-primary">Изменить</a> &nbsp;
                    <a href="" data-toggle="modal" data-target="#postDeleteModal" class="badge badge-danger">Удалить</a>
                @endif
            @endauth
        </div>
    </div>

    <!-- FEATURED IMAGE -->
    <div class="eskimo-featured-img">
        <img src="{{asset($post->image)}}" alt="{{ $post->title }}" />
    </div>
    <!-- POST CONTENT -->
    <div class="eskimo-page-content">
        {!! $post->content !!}


        <div class="clearfix"></div>
        <!-- TAGS -->
        <div class="eskimo-meta-tags">
            @foreach($categories as $category)
                <span class="badge badge-default">#<a
                        href="{{ route('categories.blog', ['url' => $category->url]) }}">{{ $category->title }}</a></span>
            @endforeach
        </div>
        <!-- Responsive Social Sharing Buttons -- https://github.com/kni-labs/rrssb -->
        <div id="eskimo-share-buttons" class="eskimo-share-buttons" style="width: 50%">
            <ul class="rrssb-buttons">
                <!-- FACEBOOK -->
                <li class="rrssb-facebook">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" class="popup">
                        <span class="rrssb-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 29 29">
                                <path
                                    d="M26.4 0H2.6C1.714 0 0 1.715 0 2.6v23.8c0 .884 1.715 2.6 2.6 2.6h12.393V17.988h-3.996v-3.98h3.997v-3.062c0-3.746 2.835-5.97 6.177-5.97 1.6 0 2.444.173 2.845.226v3.792H21.18c-1.817 0-2.156.9-2.156 2.168v2.847h5.045l-.66 3.978h-4.386V29H26.4c.884 0 2.6-1.716 2.6-2.6V2.6c0-.885-1.716-2.6-2.6-2.6z" />
                            </svg>
                        </span>
                        <span class="rrssb-text">Facebook</span>
                    </a>
                </li>
                <!-- TWITTER -->
                <li class="rrssb-twitter">
                    <a href="https://twitter.com/intent/tweet?text={{ url()->current() }}" class="popup">
                        <span class="rrssb-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28 28">
                                <path
                                    d="M24.253 8.756C24.69 17.08 18.297 24.182 9.97 24.62a15.093 15.093 0 0 1-8.86-2.32c2.702.18 5.375-.648 7.507-2.32a5.417 5.417 0 0 1-4.49-3.64c.802.13 1.62.077 2.4-.154a5.416 5.416 0 0 1-4.412-5.11 5.43 5.43 0 0 0 2.168.387A5.416 5.416 0 0 1 2.89 4.498a15.09 15.09 0 0 0 10.913 5.573 5.185 5.185 0 0 1 3.434-6.48 5.18 5.18 0 0 1 5.546 1.682 9.076 9.076 0 0 0 3.33-1.317 5.038 5.038 0 0 1-2.4 2.942 9.068 9.068 0 0 0 3.02-.85 5.05 5.05 0 0 1-2.48 2.71z" />
                            </svg>
                        </span>
                        <span class="rrssb-text">Twitter</span>
                    </a>
                </li>

                <!-- VK -->
                <li class="rrssb-vk">
                    <a href="http://vk.com/share.php?url={{ url()->current() }}" class="popup">
                        <span class="rrssb-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="70 70 378.7 378.7">
                                <path
                                    d="M254.998 363.106h21.217s6.408-.706 9.684-4.23c3.01-3.24 2.914-9.32 2.914-9.32s-.415-28.47 12.796-32.663c13.03-4.133 29.755 27.515 47.482 39.685 13.407 9.206 23.594 7.19 23.594 7.19l47.407-.662s24.797-1.53 13.038-21.027c-.96-1.594-6.85-14.424-35.247-40.784-29.728-27.59-25.743-23.126 10.063-70.85 21.807-29.063 30.523-46.806 27.8-54.405-2.596-7.24-18.636-5.326-18.636-5.326l-53.375.33s-3.96-.54-6.892 1.216c-2.87 1.716-4.71 5.726-4.71 5.726s-8.452 22.49-19.714 41.618c-23.77 40.357-33.274 42.494-37.16 39.984-9.037-5.842-6.78-23.462-6.78-35.983 0-39.112 5.934-55.42-11.55-59.64-5.802-1.4-10.076-2.327-24.915-2.48-19.046-.192-35.162.06-44.29 4.53-6.072 2.975-10.757 9.6-7.902 9.98 3.528.47 11.516 2.158 15.75 7.92 5.472 7.444 5.28 24.154 5.28 24.154s3.145 46.04-7.34 51.758c-7.193 3.922-17.063-4.085-38.253-40.7-10.855-18.755-19.054-39.49-19.054-39.49s-1.578-3.873-4.398-5.947c-3.42-2.51-8.2-3.307-8.2-3.307l-50.722.33s-7.612.213-10.41 3.525c-2.488 2.947-.198 9.036-.198 9.036s39.707 92.902 84.672 139.72c41.234 42.93 88.048 40.112 88.048 40.112" />
                            </svg>
                        </span>
                        <span class="rrssb-text">Вконтакте</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- POST NAVIGATION -->
        <div class="eskimo-post-nav-wrapper">
            <!-- PREVIOUS POST -->
            <div class="eskimo-post-nav-left-row">
                <div class="eskimo-post-nav-table">
                    <a class="eskimo-post-nav" href="{{ route('posts', ['url' => $prev_post->url]) }}">
                        <i class="fa fa-chevron-left"></i>
                    </a>
                    <div class="eskimo-post-nav-link">
                        <a class="eskimo-post-nav"
                            href="{{ route('posts', ['url' => $prev_post->url]) }}">{{ $prev_post->title }}</a>
                    </div>
                </div>
            </div>
            <!-- NEXT POST -->
            <div class="eskimo-post-nav-right-row">
                <div class="eskimo-post-nav-table">
                    <div class="eskimo-post-nav-link">
                        <a class="eskimo-post-nav"
                            href="{{ route('posts', ['url' => $next_post->url]) }}">{{ $next_post->title }}</a>
                    </div>
                    <a class="eskimo-post-nav" href="{{ route('posts', ['url' => $next_post->url]) }}">
                        <i class="fa fa-chevron-right"></i></a>
                </div>
            </div>
        </div>

    </div>
    <div class="clearfix"></div>
    <hr>
    <!-- COMMENTS -->
    <div id="eskimo-comments-wrapper">
        <div id="eskimo_comments_block" class="eskimo_comments_block">
            <h3 class="eskimo-title-with-border">
                <span>Коментарии</span>
            </h3>
            <div class="eskimo_commentlist">
                <div id="disqus_thread"></div>
                <script>
                    var disqus_config = function () {
                        this.page.url = '{{ url()->current() }}';
                        this.page.identifier = 'post-{{ $post->id }}';
                    };
                    (function () {
                        var d = document, s = d.createElement('script');
                        s.src = 'https://2withlove.disqus.com/embed.js';
                        s.setAttribute('data-timestamp', +new Date());
                        (d.head || d.body).appendChild(s);
                    })();
                </script>
                <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments powered
                        by Disqus.</a></noscript>
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div class="col-12 col-lg-6">
        <!-- Button trigger modal -->

        <!-- Modal -->
        <div class="modal fade" id="postDeleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <form action="{{ route('posts.destroy', ['post' => $post]) }}" method="post">
                    @csrf
                    @method('delete')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Точно удалить?</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Удалить пост</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/reading-position-indicator.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>
    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/rrssb.min.js')}}"></script>
    <script src="{{asset('front/js/featherlight.js')}}"></script>

@endsection