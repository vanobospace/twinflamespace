@extends('layouts.app')
@section('links')
    <meta itemprop="image" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}">
    <title>{{ $good->title }}</title>
    <meta name="description" content="{{ $good->description }}"/>
    <meta name="keywords"
          content="{{ $good->seo_keywords }}"/>

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $good->seo_title }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:url" content="{{ url()->current() }}"/>
    <meta property="og:description" content="{{ $good->seo_description }}"/>
    <meta property="og:site_name" content="Близнецовое пламя"/>
    <meta property="og:image"
          content="{{asset($good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg')}}"/>
    {{--    <meta property="fb:app_id" content="471633576575196"/>--}}

    <link type="text/css" media="all"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_a989be0b72b4f3a0a23ac13a7d6f6123.css') }}"
          rel="stylesheet">
    <link type="text/css" media="only screen and (max-width: 768px)"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_dcb2de333eec7ab4ae31385ed8d6a393.css') }}"
          rel="stylesheet">


    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>

    @livewireStyles
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">

@endsection
@section('comments')
@endsection
@section('content')

    <div class="eskimo-page-title">
        <h1><span> {{ $good->title }} </span></h1>

        <nav class="woocommerce-breadcrumb">
            <a href="{{ route('shop') }}">Shop</a>&nbsp;&#47;&nbsp;
            @foreach($good->categories as $category)
                <a href="{{ route('categories.shop',['url'=>$category->url]) }}">{{ $category->title }}</a>&nbsp;&#47;
                &nbsp;
            @endforeach
            {{ $good->title }}
        </nav>
        <div class="eskimo-page-title-meta">
            @auth
                @if(Auth::user()->isVanobospace())
                    <a href="{{ route('goods.edit',['good'=>$good->id]) }}" class="badge badge-primary">Изменить</a>
                    &nbsp;
                    <a href="" data-toggle="modal" data-target="#postDeleteModal" class="badge badge-danger">Удалить</a>

                    <div class="eskimo-date-meta">{{ $good->numberViews->show_count }}</div>
                    <div class="eskimo-date-meta">{{ $good->numberViews->show_count_ip }}</div>
                @endif
            @endauth
        </div>

    </div>
    {{--    <div class="woocommerce-message" role="alert"><a href="..\..\cart\index.html"--}}
    {{--                                                     class="button wc-forward">View cart</a> &ldquo;The Purity Tear&rdquo;--}}
    {{--        has been added to your--}}
    {{--        cart.--}}
    {{--    </div>--}}
    <div class="eskimo-page-content">
        <div class=" product ">

            <div class="eskimo-single-product-container">
                <div class="eskimo-single-product-left">
                    @if(!is_null($good->sale_price) && !$good->stock)
                        <span class="onsale">Скидка</span>

                    @endif
                    <div class="eskimo-post-format-gallery eskimo-bg-loader">
                        <div id="eskimo-gallery-slider" class="hide-on-load">
                            @foreach($good->images as $image)
                                <div class="woo-lightbox"
                                     data-featherlight="{{$image->image}}"
                                     data-thumbnail="{{$image->thumbnail}}">
                                    <div class="eskimo-zoom-icon"><i class="fa fa-expand"></i></div>
                                    <img
                                        src="{{$image->image}}"
                                        alt="{{$image->alt}}">
                                </div>
                            @endforeach
                        </div>
                        <div id="eskimo-gallery-dots-container" class="eskimo-post-slider-thumbnails"></div>
                        <div class="clearfix"></div>
                    </div>
                </div>
                <div class="eskimo-single-product-right">
                    <div class="summary entry-summary">
                        {{--                        <h1 class="product_title entry-title">{{ $good->title }}</h1>--}}
                        {{--                        <div class="woocommerce-product-rating">--}}

                        {{--                        </div>--}}
                        <p class="price" style="font-size: 2.0rem">
                            @if(is_null($good->sale_price))
                                <ins><span class="woocommerce-Price-amount amount"><span
                                            class="woocommerce-Price-currencySymbol">&#8372; </span>{{$good->price}}.00</span>
                                </ins>
                            @else

                                <del><span class="woocommerce-Price-amount amount"><span
                                            class="woocommerce-Price-currencySymbol">&#8372; </span>{{$good->price}}.00</span>
                                </del>


                                <ins><span class="woocommerce-Price-amount amount"><span
                                            class="woocommerce-Price-currencySymbol">&#8372; </span>{{$good->sale_price}}.00</span>
                                </ins>

                            @endif

                            <livewire:favorite-shop-button :good="$good"/>

                        </p>
                        <div class="woocommerce-product-details__short-description">
                            {!! $good->short_description !!}
                        </div>


                        @if($good->stock)
                            <p class="stock out-of-stock">Продано | Нет в наличии</p>
                        @else
                            <livewire:add-to-cart-form :good="$good"/>
                        @endif


                        <div class="product_meta">

                            @foreach($good->categories as $category)
                                <span class="tagged_as"><i
                                        class="fa fa-tag"></i> <a
                                        href="{{ route('categories.shop',['url'=>$category->url]) }}"
                                        rel="tag">{{ $category->title }}</a></span>

                            @endforeach


                        </div>


                    </div>
                    <div id="eskimo-share-buttons" class="eskimo-share-buttons">
                        <ul class="rrssb-buttons">

                            <li class="rrssb-facebook"><a
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}"
                                    class="popup"> <span class="rrssb-icon"> <svg
                                            xmlns="http://www.w3.org/2000/svg" viewbox="0 0 29 29">
													<path
                                                        d="M26.4 0H2.6C1.714 0 0 1.715 0 2.6v23.8c0 .884 1.715 2.6 2.6 2.6h12.393V17.988h-3.996v-3.98h3.997v-3.062c0-3.746 2.835-5.97 6.177-5.97 1.6 0 2.444.173 2.845.226v3.792H21.18c-1.817 0-2.156.9-2.156 2.168v2.847h5.045l-.66 3.978h-4.386V29H26.4c.884 0 2.6-1.716 2.6-2.6V2.6c0-.885-1.716-2.6-2.6-2.6z">
													</path>
												</svg> </span> <span class="rrssb-text">Facebook</span> </a></li>
                            <li class="rrssb-twitter"><a
                                    href="https://twitter.com/intent/tweet?text={{ url()->current() }}"
                                    class="popup"> <span class="rrssb-icon"> <svg
                                            xmlns="http://www.w3.org/2000/svg" viewbox="0 0 28 28">
													<path
                                                        d="M24.253 8.756C24.69 17.08 18.297 24.182 9.97 24.62a15.093 15.093 0 0 1-8.86-2.32c2.702.18 5.375-.648 7.507-2.32a5.417 5.417 0 0 1-4.49-3.64c.802.13 1.62.077 2.4-.154a5.416 5.416 0 0 1-4.412-5.11 5.43 5.43 0 0 0 2.168.387A5.416 5.416 0 0 1 2.89 4.498a15.09 15.09 0 0 0 10.913 5.573 5.185 5.185 0 0 1 3.434-6.48 5.18 5.18 0 0 1 5.546 1.682 9.076 9.076 0 0 0 3.33-1.317 5.038 5.038 0 0 1-2.4 2.942 9.068 9.068 0 0 0 3.02-.85 5.05 5.05 0 0 1-2.48 2.71z">
													</path>
												</svg> </span> <span class="rrssb-text">Twitter</span> </a></li>


                            <li class="rrssb-vk"><a
                                    href="http://vk.com/share.php?url={{ url()->current() }}"
                                    class="popup"> <span class="rrssb-icon"> <svg
                                            xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                                            viewbox="70 70 378.7 378.7">
													<path
                                                        d="M254.998 363.106h21.217s6.408-.706 9.684-4.23c3.01-3.24 2.914-9.32 2.914-9.32s-.415-28.47 12.796-32.663c13.03-4.133 29.755 27.515 47.482 39.685 13.407 9.206 23.594 7.19 23.594 7.19l47.407-.662s24.797-1.53 13.038-21.027c-.96-1.594-6.85-14.424-35.247-40.784-29.728-27.59-25.743-23.126 10.063-70.85 21.807-29.063 30.523-46.806 27.8-54.405-2.596-7.24-18.636-5.326-18.636-5.326l-53.375.33s-3.96-.54-6.892 1.216c-2.87 1.716-4.71 5.726-4.71 5.726s-8.452 22.49-19.714 41.618c-23.77 40.357-33.274 42.494-37.16 39.984-9.037-5.842-6.78-23.462-6.78-35.983 0-39.112 5.934-55.42-11.55-59.64-5.802-1.4-10.076-2.327-24.915-2.48-19.046-.192-35.162.06-44.29 4.53-6.072 2.975-10.757 9.6-7.902 9.98 3.528.47 11.516 2.158 15.75 7.92 5.472 7.444 5.28 24.154 5.28 24.154s3.145 46.04-7.34 51.758c-7.193 3.922-17.063-4.085-38.253-40.7-10.855-18.755-19.054-39.49-19.054-39.49s-1.578-3.873-4.398-5.947c-3.42-2.51-8.2-3.307-8.2-3.307l-50.722.33s-7.612.213-10.41 3.525c-2.488 2.947-.198 9.036-.198 9.036s39.707 92.902 84.672 139.72c41.234 42.93 88.048 40.112 88.048 40.112">
													</path>
												</svg> </span> <span class="rrssb-text">Вконтакте</span> </a></li>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="eskimo-woo-tabs">
                <ul class="nav nav-tabs">
                    <li class="nav-item" id="tab-title-description"><a href="#tab-description"
                                                                       class="nav-link active" aria-expanded="true"
                                                                       data-toggle="tab">Описание</a></li>
                    <li class="nav-item" id="tab-title-reviews"><a href="#tab-reviews" class="nav-link "
                                                                   aria-expanded="false"
                                                                   data-toggle="tab">Обсуждение</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="tab-description" aria-expanded="true">
                        <h2>Описание</h2>
                        {!! $good->description !!}
                    </div>

                    <div class="tab-pane fade " id="tab-reviews" aria-expanded="false">

                        <div id="reviews" class="woocommerce-Reviews">
                            <h2 class="woocommerce-Reviews-title"><span>{{ $good->title }}</span></h2>
                            <div id="anycomment-app"></div>
                            <script>
                                AnyComment = window.AnyComment || [];
                                AnyComment.Comments = [];
                                AnyComment.Comments.push({
                                    "root": "anycomment-app",
                                    "app_id": 2695,
                                    "language": "ru"
                                })
                                var s = document.createElement("script");
                                s.type = "text/javascript";
                                s.async = true;
                                s.src = "https://widget.anycomment.io/comment/embed.js";
                                var sa = document.getElementsByTagName("script")[0];
                                sa.parentNode.insertBefore(s, s.nextSibling);
                            </script>
                            <div class="clear"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
            <section class="related products">
                <h2 class="eskimo-title-with-border woo-related-title"><span>Похожие изделия</span></h2>
                <div class="eskimo-masonry-grid small-masonry">
                    <div class="eskimo-three-columns" data-columns="">
                        @foreach($related_goods as $rel_good)
                            <div
                                class="post-130 product type-product status-publish has-post-thumbnail product_cat-cosmetics product_tag-gold last instock shipping-taxable purchasable product-type-simple">
                                <div class="card-masonry card-small">
                                    <div class="card"><a href="{{ route('good.show',['url'=>$rel_good->url]) }}">
                                            @if(!is_null($rel_good->sale_price) && !$rel_good->stock)
                                                <span
                                                    class="onsale">Скидка</span>
                                            @endif
                                            <img width="600"
                                                 height="600"
                                                 src="{{ asset($rel_good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg') }}"
                                                 class="attachment-shop_single size-shop_single wp-post-image"
                                                 alt="{{$rel_good->images->first()->alt??'alt'}}"
                                                 srcset="{{asset($rel_good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg')}}"
                                                 sizes="(max-width: 600px) 100vw, 600px">
                                            @if($rel_good->stock)
                                                <div class="eskimo-out-of-stock"> Продано</div>
                                            @endif
                                        </a>

                                        <div class="card-border"><a
                                                href="{{ route('good.show',['url'=>$rel_good->url]) }}"
                                                class="woocommerce-LoopProduct-link woocommerce-loop-product__link">
                                                <div class="card-body">
                                                    {{--                                                    <h2 class="woocommerce-loop-product__title">{{ $rel_good->title }}--}}
                                                    {{--                                                    </h2>--}}
                                                    {{--                                                    <div class="star-rating"><span style="width:100%">Rated <strong--}}
                                                    {{--                                                                class="rating">5.00</strong> out of 5</span>--}}
                                                    {{--                                                    </div>--}}
                                                    {{--                                                    <div style="font-size: 1.5rem; display: inline">--}}
                                                    {{--                                                        <livewire:favorite-shop-button :good="$good"/>--}}
                                                    {{--                                                    </div>--}}
                                                    <span class="price">

                                                             @if(is_null($rel_good->sale_price))
                                                            <ins><span class="woocommerce-Price-amount amount"><span
                                                                        class="woocommerce-Price-currencySymbol">&#8372;
                                                                    </span>{{$rel_good->price}}.00
                                                                </span></ins>
                                                        @else
                                                            <del><span class="woocommerce-Price-amount amount"><span
                                                                        class="woocommerce-Price-currencySymbol">&#8372;
                                                                    </span>{{$rel_good->price}}.00  </span></del>
                                                            <ins><span class="woocommerce-Price-amount amount"><span
                                                                        class="woocommerce-Price-currencySymbol">&#8372;
                                                                    </span>{{$rel_good->sale_price}}.00 </span></ins>@endif
                                                </div>
                                            </a>
                                            @if($rel_good->stock)
                                                <div class="card-footer product-footer"><a
                                                        href="{{route('good.show',['url'=>$rel_good->url])}}"
                                                        data-quantity="1"
                                                        class="button product_type_simple ajax_add_to_cart"
                                                        data-product_id="136" data-product_sku=""
                                                        aria-label="Read more about &ldquo;The Blushing Twin Amulet&rdquo;"
                                                        rel="nofollow">Смотреть</a></div>
                                            @else
                                                <livewire:add-to-cart-button :good="$rel_good"/>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
        <!-- MODAL -->
        <div class="col-12 col-lg-6">
            <!-- Button trigger modal -->

            <!-- Modal -->
            <div class="modal fade" id="postDeleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <form action="{{ route('goods.destroy',['good'=>$good->id]) }}" method="post">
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
                                <button type="submit" class="btn btn-primary">Удалить товар</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    @livewireScripts
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>
    <script src='{{ asset('front/shop/content/plugins/eskimo-features/js/rrssb.min.js') }}'></script>
    <script src='{{ asset('front/shop/content/themes/eskimo/js/slick/slick.min.js') }}'></script>
    <script src='{{ asset('front/shop/content/themes/eskimo/js/featherlight.js') }}'></script>
    <script src='{{ asset('front/shop/content/themes/eskimo/js/slick/format-gallery.js') }}'></script>
    <script src='//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js'></script>
    <script>


        window.livewire.on('alert', param => {
            toastr[param['type']](param['message']);
        });
    </script>

@endsection
