<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-126654515-3"></script>
    <script>
        window.dataLayer = window.dataLayer || []

        function gtag() {
            dataLayer.push(arguments)
        }

        gtag('js', new Date())

        gtag('config', 'UA-126654515-3')
    </script>
    <meta charset="utf-8">


    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="viewport"
          content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <meta name="robots" content="index, follow"/>
    <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="bingbot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <link rel="canonical" href="{{ url()->current() }}"/>
    <meta property="og:locale" content="ru_RU"/>
    <link rel="icon" href="{{ asset('front/images/logo-icon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('front/images/logo-icon.ico') }}" type="image/x-icon">


    <link href="{{ asset('front/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('front/css/fontawesome.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('front/css/featherlight.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('front/css/style.css') }}" rel="stylesheet" type="text/css">

    @yield('links')

</head>

<body
    class="archive post-type-archive post-type-archive-product wp-custom-logo woocommerce woocommerce-page woocommerce-no-js eskimo">
@yield('comments')
<!-- READING POSITION INDICATOR -->
<progress value="0" id="eskimo-progress-bar">
        <span class="eskimo-progress-container">
            <span class="eskimo-progress-bar"></span>
        </span>
</progress>
<!-- SITE WRAPPER -->
<div id="eskimo-site-wrapper">
    <!-- MAIN CONTAINER -->

    <main id="eskimo-main-container">

        <div class="container">

            <!-- SIDEBAR -->
        @include('layouts.left-navbar')
        <!-- TOP ICONS -->
            <ul class="eskimo-top-icons">

                <li id="eskimo-panel-icon">
                    <a href="#eskimo-panel" class="eskimo-panel-open"><i class="fa fa-bars" data-toggle="tooltip"
                                                                         title="О нас"></i></a>
                </li>
                <li id="eskimo-search-icon">
                    <a id="eskimo-open-search" href="#"><i class="fa fa-search" data-toggle="tooltip"
                                                           title="Поиск по статьям"></i></a>
                </li>

                <livewire:show-cart-icon/>

                @auth

                    @if(Auth::user()->isVanobospace())
                        @if(str_contains(Request::path(),'shop'))
                            <li>
                                <a href="{{ route('goods.create') }}">
                                    <i class="fa fa-cart-plus" data-toggle="tooltip" title="Добавить товар"></i>
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('posts.create') }}">
                                    <i class="fa fa-pencil" data-toggle="tooltip" title="Новый пост"></i>
                                </a>
                            </li>
                        @endif

                    @else
                        <li id="eskimo-account-icon">
                            <a href="{{ route('customer.orders') }}">
                                <i class="fa  fa-shopping-bag" data-toggle="tooltip"
                                   title="Мои заказы"></i>
                            </a>
                        </li>
                        <li id="eskimo-account-icon">
                            <a href="{{ route('customer.favorites') }}">
                                <i class="fa fa-heart" data-toggle="tooltip"
                                   title="Избранное"></i>
                            </a>
                        </li>
                    @endif
                    <li id="eskimo-account-icon">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                              style="display: none;">
                            @csrf
                        </form>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                           document.getElementById('logout-form').submit();"
                        >
                            <i class="fa fa-sign-out" data-toggle="tooltip" title="Выйти">
                            </i>
                        </a>
                    </li>

                @else
                    {{--                    <li><a href="https://t.me/twinflamespace" title="Telegram канал" target="_blank"><i--}}
                    {{--                                class="fa fa-telegram"></i></a></li>--}}
                    {{--                    <li><a href="https://www.instagram.com/vanobospace/" title="Страница Instagram Ваня"--}}
                    {{--                           target="_blank"><i class="fa fa-instagram"></i></a></li>--}}
                    {{--                    <li><a href="https://www.instagram.com/juls_space/" title="Страница Instagram Юля"--}}
                    {{--                           target="_blank"><i class="fa fa-instagram"></i></a></li>--}}
                    <li id="eskimo-account-icon">
                        <a href="{{ route('login') }}">
                            <i class="fa fa-sign-in" data-toggle="tooltip" title="Вход"></i>
                        </a>
                    </li>

                @endauth

                {{--                <li id="eskimo-cart-icon">--}}
                {{--                <a href="http://eskimo.egemenerd.com/cart/"> <i class="fa fa-shopping-bag"></i>--}}
                {{--                <span class="icon-count">2</span>--}}
                {{--                </a>--}}
                {{--                </li>--}}


            </ul>
            <div class="clearfix"></div>

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>


    <!-- FOOTER -->
    @include('layouts.footer ')
</div>
<!-- GO TO TOP BUTTON -->
<a id="eskimo-gototop" href="#"><i class="fa fa-chevron-up"></i></a>
{{--slidepanel--}}
@include('layouts.right-slidepanel')


@yield('scripts')
<!-- JS FILES -->

</body>

</html>
