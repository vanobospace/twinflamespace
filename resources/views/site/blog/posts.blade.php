@extends('layouts.app')
@section('links')
    <title>Блог</title>
    <meta name="description" content="Пространство осознанных отношений - Близнецовое пламя - Блог>"/>
    <meta name="keywords"
          content="twinflamespace, близнецовое пламя, личный опыт,  vanobospace, осознанность, силысвета, бог, пробуждение, просветление, отношения, семья, духовныйрост"/>

    <meta property="og:locale" content="ru_RU"/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="Верим в волшебство и вечную любовь Чудеса внутри и чудеса снаружи"/>
    <meta property="og:image" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}"/>
    <meta property="og:image:secure_url" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}"/>
    <meta property="og:description" content="Отношения - инструмент данный нам Богом, для максимально эффективной и
быстрой совместной духовной трансформации, личностного роста и пробуждения❤️"/>
    <meta property="og:url" content="https://twinflame.space/posts/"/>
    <meta property="og:site_name" content="Близнецовое пламя"/>
@endsection
@section('content')

    <!-- PAGE TITLE -->
    @if(isset($search))
        <div class="eskimo-page-title">
            <h1 class="no-border">Результаты поиска</h1>
        </div>
        <!-- SEARCH FORM -->
        <div class="eskimo-search-page-form">
            <form role="search" method="get" action="{{ route('search') }}" class="eskimo-lg-form">
                @csrf
                <div class="input-group">
                    <input type="text" class="form-control form-control-lg" value="{{$search}}"
                           placeholder="Введите строку для поиска"
                           name="keywords"/>
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </form>
        </div>
    @else
        <div class="eskimo-page-title">
            <h1><span>Блог</span></h1>
            <p class="eskimo-page-subtitle">Личный опыт &amp; Глубокие переживания &amp; Открытость</p>
        </div>
    @endif
    <!-- BLOG POSTS -->
    <div class="eskimo-page-content">
        <!-- POST 1 -->
        @foreach($blog_posts as $post)
            <div class="card card-horizontal">
                <div class="card-body">
                    <div class="card-horizontal-left">
                        <div class="card-category">
                            @foreach($post->categories as $category)
                                <a href="{{ route('categories.blog',['url'=>$category->url]) }}">{{$category->title}}
                                    &nbsp;</a>
                            @endforeach
                        </div>
                        <h3 class="card-title"><a href="{{ route('posts',['url'=>$post->url]) }}">{{ $post->title }}</a>
                        </h3>
                        <div>
                            <p>{!! Str::limit($post->description,200 ) !!} </p>
                        </div>
                        <div class="card-horizontal-meta">
                            <div class="eskimo-author-meta">
                                <a class="author-meta" href="#">{{ $post->user->name }}</a>
                            </div>
                            <div class="eskimo-date-meta">
                                <a href="#">{{ $post->date_created }}</a>
                            </div>
                            {{--                            @auth--}}
                            {{--                                <div class="eskimo-date-meta">--}}
                            {{--                                    <a href="#"> {{ $post->numberViews->show_count }}</a>--}}
                            {{--                                </div>--}}
                            {{--                                <div class="eskimo-date-meta">--}}
                            {{--                                    <a href="#">{{ $post->numberViews->show_count_ip }}</a>--}}
                            {{--                                </div>--}}
                            {{--                            @endauth--}}

                        </div>
                    </div>
                    <div class="card-horizontal-right" data-img="{{asset($post->thumbnail)}}">
                        <a class="card-featured-img" href="{{ route('posts',['url'=>$post->url]) }}"></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <!-- PAGINATION -->
    <div class="eskimo-pager container">
        {{ $blog_posts->links() }}
    </div>
    <div class="clearfix"></div>
@endsection
@section('scripts')
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/reading-position-indicator.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>
@endsection
