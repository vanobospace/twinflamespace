@extends('layouts.app')
@section('links')

    <meta name="viewport"
          content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <title>Близнецовое пламя 🔥</title>
    <meta name="description" content="Пространство осознанных отношений - Близнецовое пламя>"/>
    <meta name="keywords"
          content="twinflamespace, близнецовое пламя,  vanobospace, осознанность, силысвета, бог, пробуждение, просветление, отношения, семья, духовныйрост"/>
    <meta property="og:locale" content="ru_RU"/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="Верим в волшебство и вечную любовь Чудеса внутри и чудеса снаружи"/>
    <meta property="og:image" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}"/>
    <meta property="og:image:secure_url" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}"/>
    <meta property="og:description" content="Отношения - инструмент данный нам
Богом, для максимально эффективной и
быстрой совместной духовной трансформации,
личностного роста и пробуждения❤️"/>
    <meta property="og:url" content="{{url()->current()}}"/>
    <meta property="og:site_name" content="Близнецовое пламя"/>
    <link type="text/css" media="all"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_a989be0b72b4f3a0a23ac13a7d6f6123.css') }}"
          rel="stylesheet">
    <link type="text/css" media="only screen and (max-width: 768px)"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_dcb2de333eec7ab4ae31385ed8d6a393.css') }}"
          rel="stylesheet">



    <link href="{{ asset('front/css/slick.css') }}" rel="stylesheet" type="text/css">
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    @livewireStyles
@endsection
@section('content')

    <!-- SLIDER WITH ONE POST -->
    <div class="eskimo-carousel-container eskimo-bg-loader">
        <div id="eskimo-post-slider" class="eskimo-slider">
            <!-- SLIDE -->
            <div>
                <a class="eskimo-slider-img"></a>
                <ul class="eskimo-slider-image-meta eskimo-image-meta-post">
                </ul>
                <div class="clearfix"></div>
                <img src="{{asset('storage/photos/1/main.jpg')}}" alt="Близнецовое пламя"/>
                <div class="eskimo-slider-desc">
                    <div class="eskimo-slider-desc-inner">
                        <h3 class="card-title" >Близнецовое пламя 🔥️</h3>

                        <p class="card-title" >Пространство осознанных отношений ✨ </p>
                        <h4 class="card-title" > Расскажем как любовью стать 💚   </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- BLOG POSTS -->
    <div class="eskimo-masonry-grid">
        <div class="eskimo-two-columns" data-columns>
            <!-- POST 1 -->
            @foreach($main_posts as $post)
                <div class="card-masonry">
                    <div class="card">
                        <a href="{{ route('posts',['url'=>$post->url]) }}">
                            <img class="card-vertical-img" src="{{ asset($post->thumbnail) }}"
                                 alt="{{ $post->title }}"/>

                        </a>
                        <div class="card-border">
                            <div class="card-body">
                                <div class="card-category">
                                    <span>
                                        @foreach($post->categories as $category)
                                            <a href="{{ route('categories.blog',['url'=>$category->url]) }}">{{$category->title}} &nbsp;</a>
                                        @endforeach
                                    </span>
                                </div>
                                <h3 class="card-title">
                                    <a href="{{ route('posts',['url'=>$post->url]) }}">{{ $post->title }}</a>
                                </h3>
                                <div style="max-height: 150px; height: 140px">
                                    <p>{!! $post->description !!} </p>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="eskimo-author-meta">
                                    <a class="author-meta" href="#">{{ $post->user->name }}</a>
                                </div>
                                <div class="eskimo-date-meta">
                                    <a href="#">{{ $post->date_created }}</a>
                                </div>
{{--                                @auth--}}
{{--                                    <div class="eskimo-date-meta">--}}
{{--                                        <a href="#"> {{ $post->numberViews->show_count }}</a>--}}
{{--                                    </div>--}}
{{--                                    <div class="eskimo-date-meta">--}}
{{--                                        <a href="#">{{ $post->numberViews->show_count_ip }}</a>--}}
{{--                                    </div>--}}
{{--                                @endauth--}}
                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>
    </div>

    <!-- VIEW ALL BUTTON -->
    <div class="eskimo-view-more">
        <a class="btn btn-default" href="{{ route('posts') }}">Смотреть все посты</a>
    </div>

    <!-- DIVIDER -->
    <hr class="section-divider"/>

    <!-- CAROUSEL -->
    <div class="eskimo-widget-title">
        <h3 class="eskimo-carousel-title"><span>Популярные посты</span></h3>
    </div>

    <div class="eskimo-carousel-container">
        <div class="eskimo-carousel-view-more">
            <a href="{{ route('posts') }}">Смотреть все</a>
        </div>

        <div id="eskimo-post-carousel" class="eskimo-carousel">
{{--            <!-- CAROUSEL ITEM 1 -->--}}
{{--            @foreach($related_goods as $rel_good)--}}
{{--                <div--}}
{{--                    class="post-130 product type-product status-publish has-post-thumbnail product_cat-cosmetics product_tag-gold last instock shipping-taxable purchasable product-type-simple">--}}
{{--                    <div class="card-masonry card-small">--}}
{{--                        <div class="card"><a href="{{ route('good.show',['url'=>$rel_good->url]) }}">--}}
{{--                                @if(!is_null($rel_good->sale_price) && !$rel_good->stock)--}}
{{--                                    <span--}}
{{--                                        class="onsale">Скидка</span>--}}
{{--                                @endif--}}
{{--                                <img width="600"--}}
{{--                                     height="600"--}}
{{--                                     src="{{ asset($rel_good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg') }}"--}}
{{--                                     class="attachment-shop_single size-shop_single wp-post-image"--}}
{{--                                     alt="{{$rel_good->images->first()->alt??'alt'}}"--}}
{{--                                     srcset="{{asset($rel_good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg')}}"--}}
{{--                                     sizes="(max-width: 600px) 100vw, 600px">--}}
{{--                                @if($rel_good->stock)--}}
{{--                                    <div class="eskimo-out-of-stock"> Продано</div>--}}
{{--                                @endif--}}
{{--                            </a>--}}

{{--                            <div class="card-border"><a--}}
{{--                                    href="{{ route('good.show',['url'=>$rel_good->url]) }}"--}}
{{--                                    class="woocommerce-LoopProduct-link woocommerce-loop-product__link">--}}
{{--                                    <div class="card-body">--}}
{{--                                        --}}{{----}}{{--                                                    <h2 class="woocommerce-loop-product__title">{{ $rel_good->title }}--}}
{{--                                        --}}{{----}}{{--                                                    </h2>--}}
{{--                                        --}}{{----}}{{--                                                    <div class="star-rating"><span style="width:100%">Rated <strong--}}
{{--                                        --}}{{----}}{{--                                                                class="rating">5.00</strong> out of 5</span>--}}
{{--                                        --}}{{----}}{{--                                                    </div>--}}
{{--                                        --}}{{----}}{{--                                                    <div style="font-size: 1.5rem; display: inline">--}}
{{--                                        --}}{{----}}{{--                                                        <livewire:favorite-shop-button :good="$good"/>--}}
{{--                                        --}}{{----}}{{--                                                    </div>--}}
{{--                                        <span class="price">--}}

{{--                                                             @if(is_null($rel_good->sale_price))--}}
{{--                                                <ins><span class="woocommerce-Price-amount amount"><span--}}
{{--                                                            class="woocommerce-Price-currencySymbol">&#8372;--}}
{{--                                                                    </span>{{$rel_good->price}}.00--}}
{{--                                                                </span></ins>--}}
{{--                                            @else--}}
{{--                                                <del><span class="woocommerce-Price-amount amount"><span--}}
{{--                                                            class="woocommerce-Price-currencySymbol">&#8372;--}}
{{--                                                                    </span>{{$rel_good->price}}.00  </span></del>--}}
{{--                                                <ins><span class="woocommerce-Price-amount amount"><span--}}
{{--                                                            class="woocommerce-Price-currencySymbol">&#8372;--}}
{{--                                                                    </span>{{$rel_good->sale_price}}.00 </span></ins>@endif--}}
{{--                                    </div>--}}
{{--                                </a>--}}
{{--                                @if($rel_good->stock)--}}
{{--                                    <div class="card-footer product-footer"><a--}}
{{--                                            href="{{route('good.show',['url'=>$rel_good->url])}}"--}}
{{--                                            data-quantity="1"--}}
{{--                                            class="button product_type_simple ajax_add_to_cart"--}}
{{--                                            data-product_id="136" data-product_sku=""--}}
{{--                                            aria-label="Read more about &ldquo;The Blushing Twin Amulet&rdquo;"--}}
{{--                                            rel="nofollow">Смотреть</a></div>--}}
{{--                                @else--}}
{{--                                    <livewire:add-to-cart-button :good="$rel_good"/>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            @endforeach--}}
            @foreach($pop_posts as $post)
                <div>
                    <div class="card-masonry card-small">
                        <div class="card">
                            <a href="{{ route('posts',['url'=>$post->url]) }}">
                                <img class="card-vertical-img" src="{{asset($post->thumbnail)}}"
                                     alt="{{ $post->title }}"/>
                            </a>
                            <div class="card-border">
                                <div class="card-body">
                                    <div class="card-category">
                                        <a href="{{ route('posts',['url'=>$post->url]) }}">{{ $post->date_created }}</a>
                                    </div>
                                    <h5 class="card-title"><a
                                            href="{{ route('posts',['url'=>$post->url]) }}">{{ $post->title }}</a>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
{{--    <div class="clearfix"></div>--}}
{{--    <section class="related products">--}}
{{--        <h2 class="eskimo-title-with-border woo-related-title"><span>Похожие изделия</span></h2>--}}
{{--        <div class="eskimo-masonry-grid small-masonry">--}}
{{--            <div class="eskimo-three-columns" data-columns="">--}}
{{--                @foreach($related_goods as $rel_good)--}}
{{--                    <div--}}
{{--                        class="post-130 product type-product status-publish has-post-thumbnail product_cat-cosmetics product_tag-gold last instock shipping-taxable purchasable product-type-simple">--}}
{{--                        <div class="card-masonry card-small">--}}
{{--                            <div class="card"><a href="{{ route('good.show',['url'=>$rel_good->url]) }}">--}}
{{--                                    @if(!is_null($rel_good->sale_price) && !$rel_good->stock)--}}
{{--                                        <span--}}
{{--                                            class="onsale">Скидка</span>--}}
{{--                                    @endif--}}
{{--                                    <img width="600"--}}
{{--                                         height="600"--}}
{{--                                         src="{{ asset($rel_good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg') }}"--}}
{{--                                         class="attachment-shop_single size-shop_single wp-post-image"--}}
{{--                                         alt="{{$rel_good->images->first()->alt??'alt'}}"--}}
{{--                                         srcset="{{asset($rel_good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg')}}"--}}
{{--                                         sizes="(max-width: 600px) 100vw, 600px">--}}
{{--                                    @if($rel_good->stock)--}}
{{--                                        <div class="eskimo-out-of-stock"> Продано</div>--}}
{{--                                    @endif--}}
{{--                                </a>--}}

{{--                                <div class="card-border"><a--}}
{{--                                        href="{{ route('good.show',['url'=>$rel_good->url]) }}"--}}
{{--                                        class="woocommerce-LoopProduct-link woocommerce-loop-product__link">--}}
{{--                                        <div class="card-body">--}}
{{--                                            --}}{{--                                                    <h2 class="woocommerce-loop-product__title">{{ $rel_good->title }}--}}
{{--                                            --}}{{--                                                    </h2>--}}
{{--                                            --}}{{--                                                    <div class="star-rating"><span style="width:100%">Rated <strong--}}
{{--                                            --}}{{--                                                                class="rating">5.00</strong> out of 5</span>--}}
{{--                                            --}}{{--                                                    </div>--}}
{{--                                            --}}{{--                                                    <div style="font-size: 1.5rem; display: inline">--}}
{{--                                            --}}{{--                                                        <livewire:favorite-shop-button :good="$good"/>--}}
{{--                                            --}}{{--                                                    </div>--}}
{{--                                            <span class="price">--}}

{{--                                                             @if(is_null($rel_good->sale_price))--}}
{{--                                                    <ins><span class="woocommerce-Price-amount amount"><span--}}
{{--                                                                class="woocommerce-Price-currencySymbol">&#8372;--}}
{{--                                                                    </span>{{$rel_good->price}}.00--}}
{{--                                                                </span></ins>--}}
{{--                                                @else--}}
{{--                                                    <del><span class="woocommerce-Price-amount amount"><span--}}
{{--                                                                class="woocommerce-Price-currencySymbol">&#8372;--}}
{{--                                                                    </span>{{$rel_good->price}}.00  </span></del>--}}
{{--                                                    <ins><span class="woocommerce-Price-amount amount"><span--}}
{{--                                                                class="woocommerce-Price-currencySymbol">&#8372;--}}
{{--                                                                    </span>{{$rel_good->sale_price}}.00 </span></ins>@endif--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                    @if($rel_good->stock)--}}
{{--                                        <div class="card-footer product-footer"><a--}}
{{--                                                href="{{route('good.show',['url'=>$rel_good->url])}}"--}}
{{--                                                data-quantity="1"--}}
{{--                                                class="button product_type_simple ajax_add_to_cart"--}}
{{--                                                data-product_id="136" data-product_sku=""--}}
{{--                                                aria-label="Read more about &ldquo;The Blushing Twin Amulet&rdquo;"--}}
{{--                                                rel="nofollow">Смотреть</a></div>--}}
{{--                                    @else--}}
{{--                                        <livewire:add-to-cart-button :good="$rel_good"/>--}}
{{--                                    @endif--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </section>--}}
@endsection
@section('scripts')
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/slick.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/reading-position-indicator.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>
    <!-- POST SLIDER -->
    @livewireScripts
    <script src='//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js'></script>
    <script>
        window.livewire.on('alert', param => {
            toastr[param['type']](param['message']);
        });
    </script>
    <script>
        (function ($) {
            'use strict'
            $(document).ready(function () {
                $('#eskimo-post-slider').slick({
                    autoplay: true,
                    autoplaySpeed: 5000,
                    slidesToScroll: 1,
                    adaptiveHeight: true,
                    slidesToShow: 1,
                    arrows: true,
                    dots: false,
                    fade: true,
                })
            })
            $(window).on('load', function () {
                $('#eskimo-post-slider').css('opacity', '1')
                $('#eskimo-post-slider').parent().removeClass('eskimo-bg-loader')
            })
        })(jQuery)

    </script>
    <!-- POST CAROUSEL -->
    <script>
        (function ($) {
            'use strict'
            $(document).ready(function () {
                $('#eskimo-post-carousel').slick({
                    infinite: false,
                    slidesToScroll: 1,
                    arrows: true,
                    dots: false,
                    slidesToShow: 3,
                    responsive: [
                        {
                            breakpoint: 992,
                            settings: {
                                slidesToShow: 2,
                            },
                        }, {
                            breakpoint: 576,
                            settings: {
                                slidesToShow: 1,
                            },
                        }],

                })
                $('#eskimo-post-carousel').css('opacity', '1')
            })
        })(jQuery)

    </script>
@endsection
