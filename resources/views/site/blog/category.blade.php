@extends('layouts.app')
@section('links')
    <link href="{{ asset('front/css/slick.css') }}" rel="stylesheet" type="text/css">
@endsection
@section('content')

    <!-- PAGE TITLE -->
    <div class="eskimo-page-title">
        <h1 class="no-border">{{ $category->title }}</h1>
    </div>
    <!-- BLOG POSTS -->
    <div class="eskimo-masonry-grid">
        <div class="eskimo-two-columns" data-columns>

            @foreach($posts as $post)
                <div class="card-masonry">
                    <div class="card">
                        <a href="{{ route('posts',['url'=>$post->url]) }}">
                            <img class="card-vertical-img" src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}"/>

                        </a>
                        <div class="card-border">
                            <div class="card-body">
                                <div class="card-category">
                                    <span>
                                        @foreach($post->categories as $category)
                                            <a href="{{ route('categories.blog',['url'=>$category->url]) }}">{{$category->title}}</a>
                                        @endforeach
                                    </span>
                                </div>
                                <h3 class="card-title">
                                    <a href="{{ route('posts',['url'=>$post->url]) }}">{{ $post->title }}</a>
                                </h3>
                                <div style="max-height: 150px; height: 140px">
                                <p>{!! Str::limit($post->content,180 ) !!} </p></div>
                            </div>
                            <div class="card-footer">
                                <div class="eskimo-author-meta">
                                   <a class="author-meta" href="#">{{ $post->user->name }}</a>
                                </div>
                                <div class="eskimo-date-meta">
                                    <a href="#">{{ $post->date_created }}</a>
                                </div>
                                {{--<div class="eskimo-reading-meta">{{ strlen($post->content)  }} символов</div>--}}
                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>
    </div>
    <!-- PAGINATION -->
    <div class="eskimo-pager">
        {{ $posts->links() }}
    </div>
    <div class="clearfix"></div>
@endsection
@section('scripts')
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>



    <script src="{{asset('front/js/salvattore.min.js')}}"></script>

    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/reading-position-indicator.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>



@endsection
