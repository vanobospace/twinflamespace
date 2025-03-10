@extends('layouts.app')
@section('links')
    <title>Dashboard</title>
    <meta name="description" content="Пространство осознанных отношений - Близнецовое пламя - О нас>"/>
    <meta name="keywords"
          content="twinflamespace, близнецовое пламя, личный опыт,  vanobospace, осознанность, силысвета, бог, пробуждение, просветление, отношения, семья, духовныйрост"/>

    <meta property="og:locale" content="ru_RU"/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="О нас"/>
    <meta property="og:image" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}"/>
    <meta property="og:image:secure_url" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}"/>
    <meta property="og:description" content="Вечная любовь"/>
    <meta property="og:url" content="https://twinflame.space/posts/"/>
    <meta property="og:site_name" content="Близнецовое пламя"/>
@endsection
@section('content')
    <!-- PAGE TITLE -->
    <div class="eskimo-page-title">
        <h1><span>Админка</span></h1>
        <p class="eskimo-page-subtitle"> Статистика &amp; Заказы</p>
    </div>
    <div id="mp-accordion-1" data-children=".mp-accordion-item" class="mp-accordion">
        <!-- ACCORDION ITEM 1 -->
        <div class="mp-accordion-item">
            <a class="mp-accordion-title " data-toggle="collapse" data-parent="#mp-accordion-1"
               href="#mp-accordion-item-1" aria-expanded="false" aria-controls="mp-accordion-item-1">
                <i class="fa fa-comments"></i> &nbsp; Коментарии
            </a>
            <div id="mp-accordion-item-1" class="collapse show" role="tabpanel">
                <div class="mp-accordion-content">
                    <h5>Коментарии со всего сайта</h5>
                    <div class="py-12">
                        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 bg-white border-b border-gray-200">
                                    <h2></h2>
                                    <br>
                                    <div id="anycomment-stream"></div>
                                    <script>
                                        AnyComment = window.AnyComment || [];
                                        AnyComment.CommentStream = [];
                                        AnyComment.CommentStream.push({
                                            root: "anycomment-stream",
                                            app_id: 2695,
                                        });
                                        var s = document.createElement("script");
                                        s.type = "text/javascript";
                                        s.async = true;
                                        s.src = "https://widget.anycomment.io/stream/embed.js";
                                        var sa = document.getElementsByTagName("script")[0];
                                        sa.parentNode.insertBefore(s, s.nextSibling);
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ACCORDION ITEM 2 -->
        <div class="mp-accordion-item">
            <a class="mp-accordion-title collapsed" data-toggle="collapse" data-parent="#mp-accordion-1"
               href="#mp-accordion-item-2" aria-expanded="false" aria-controls="mp-accordion-item-2">
                <i class="fa fa-clipboard"></i> &nbsp; Список постов
            </a>
            <div id="mp-accordion-item-2" class="collapse" role="tabpanel">
                <div class="mp-accordion-content">
                    <h5>Список постов по популярности</h5>
                    <table class="table">
                        <thead>
                        <tr>
                            <th>id</th>
                            <th>Photo</th>
                            <th>Title</th>
                            <th>Кол-во</th>
                            <th>Uniq кол-во</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($posts as $post)

                            <tr>
                                <td>{{$post->id}}</td>
                                <td><a href="{{ route('posts',['url'=>$post->url]) }}">
                                        <img src="{{ $post->thumbnail }}" alt=""
                                             style="width: 45px; height: 45px;"
                                             class="img-responsive">
                                    </a>
                                </td>
                                <td>{{$post->title}}</td>
                                <td>{{$post->numberViews->show_count}}</td>
                                <td>{{$post->numberViews->show_count_ip}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- ACCORDION ITEM 3 -->
        <div class="mp-accordion-item">
            <a class="mp-accordion-title collapsed" data-toggle="collapse" data-parent="#mp-accordion-1"
               href="#mp-accordion-item-3" aria-expanded="false" aria-controls="mp-accordion-item-3">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i> &nbsp; Список товаров
            </a>
            <div id="mp-accordion-item-3" class="collapse" role="tabpanel">
                <div class="mp-accordion-content">
                    <h5>Список товаров по популярности</h5>
                    <table class="table">
                        <thead>
                        <tr>
                            <th>id</th>
                            <th>Photo</th>
                            <th>Title</th>
                            <th>Кол-во</th>
                            <th>Uniq кол-во</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($goods as $good)
                            <tr>
                                <td>{{$good->id}}</td>
                                <td><a href="{{ route('good.show',['url'=>$good->url]) }}"><img
                                            src="{{ $good->images->first()->thumbnail }}" alt=""
                                            style="width: 45px; height: 45px;"
                                            class="img-responsive"></a></td>
                                <td>{{$good->title}}</td>
                                <td>{{$good->numberViews->show_count}}</td>
                                <td>{{$good->numberViews->show_count_ip}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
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
    <script src="{{asset('front/js/featherlight.js')}}"></script>
    <script src="{{asset('front/js/ajax-contact-form.js')}}"></script>
@endsection


