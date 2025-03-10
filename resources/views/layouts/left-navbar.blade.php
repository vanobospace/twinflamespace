<div id="eskimo-sidebar">
    <div id="eskimo-sidebar-wrapper" class="d-flex align-items-start flex-column h-100 w-100">
        <!-- LOGO -->
        <div id="eskimo-logo-cell" class="w-100">
            <a class="eskimo-logo-link" href="{{ route('main') }}">
                {{--                <img src="{{ asset('storage/photos/1/606a34e40d1ed.png') }}" style="width: 95%" class="eskimo-logo"--}}
                {{--                     alt="eskimo"/>--}}
                <img src="{{ asset('storage/photos/1/logo.png') }}" style="width: 95%" class="eskimo-logo"
                     alt="eskimo"/>
            </a>
        </div>
        <!-- MENU CONTAINER -->
        <div id="eskimo-sidebar-cell" class="w-100">
            <!-- MOBILE MENU BUTTON -->
            <div id="eskimo-menu-toggle">MENU</div>
            <!-- MENU -->
            <nav id="eskimo-main-menu" class="menu-main-menu-container">
                <ul class="eskimo-menu-ul">

                    <li><a href="{{ route('posts') }}">Блог</a></li>

                    <li><a href="{{route('about.index')}}">О нас</a></li>
                    @auth
                        <li></li>
                        <li><a href="{{route('shop')}}">Магазин</a></li>
                        @if(Auth::user()->isVanobospace())
                            <li><a href="#">Админка</a>
                                <ul class="sub-menu">
                                    <li><a href="{{route('admin.orders')}}">Заказы</a></li>

                                    <li><a href="{{route('dashboard.index')}}">Статистика</a></li>
                                    <li><a href="{{route('categories.index')}}">Категории</a></li>
                                </ul>
                            </li>
                        @endif
                        @if(Auth::user()->isCustomer())
                            <li><a href="{{route('customer.index')}}">Личный кабинет</a>
                                <ul class="sub-menu">
                                    <li><a href="{{route('customer.index')}}">Профиль</a></li>
                                    <li><a href="{{route('customer.orders')}}">Мои заказы</a></li>
                                    <li><a href="{{route('customer.favorites')}}">Избранное</a></li>
                                </ul>
                            </li>
                        @endif
                    @endauth
                </ul>
            </nav>
        </div>
        <!-- SOCIAL MEDIA ICONS -->
        <div id="eskimo-social-cell" class="mt-auto w-100">
            <div id="eskimo-social-inner">
                <ul class="eskimo-social-icons">
                    <li><a href="https://t.me/twinflamespace" title="Telegram канал" target="_blank"><i
                                class="fa fa-telegram"></i></a></li>
                    <li><a href="https://www.youtube.com/channel/UC779c4L3m4o21ALZCOjfwxw?sub_confirmation=1"
                           title="YouTube канал"
                           target="_blank"><i class="fa fa-youtube"></i></a></li>

                    <li><a href="https://www.instagram.com/vanobospace/" title="Страница Instagram Ваня"
                           target="_blank"><i class="fa fa-instagram"></i></a></li>
                    <li><a href="https://www.instagram.com/yuliiaspace/" title="Страница Instagram Юля"
                           target="_blank"><i class="fa fa-instagram"></i></a></li>

                </ul>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</div>
