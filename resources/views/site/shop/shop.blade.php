@extends('layouts.app')
@section('links')
    <title>Магазин</title>
    <link type="text/css" media="all"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_f080b0200a5a8fa84750c6794d39079e.css') }}"
          rel="stylesheet">
    <link type="text/css" media="only screen and (max-width: 768px)"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_dcb2de333eec7ab4ae31385ed8d6a393.css') }}"
          rel="stylesheet">
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
    @livewireStyles
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
@endsection
@section('content')

    <div class="eskimo-page-title">
        <h1><span> Магазин </span></h1>
        <nav class="woocommerce-breadcrumb">
            <a href="{{ route('main') }}">Главная</a>&nbsp;&#47;&nbsp;
            Все изделия
        </nav>
    </div>

    <p class="woocommerce-result-count">Страница {{ $goods->currentPage() }} &ndash; показано {{ $goods->perPage() }} из {{$goods->total()}} изделий</p>

    <form class="woocommerce-ordering" method="get">
        <select name="orderby" class="orderby">
            <option value="popularity" selected='selected'>Sort by popularity</option>
            <option value="rating">Sort by average rating</option>
            <option value="date">Sort by newness</option>
            <option value="price">Sort by price: low to high</option>
            <option value="price-desc">Sort by price: high to low</option>
        </select> <input type="hidden" name="paged" value="1">
    </form>

    <div class="eskimo-masonry-grid small-masonry">
        <div class="eskimo-three-columns" data-columns="">
            @foreach($goods as $good)
                <div
                    class="post-129 product type-product status-publish has-post-thumbnail product_cat-cosmetics product_tag-gold first instock sale shipping-taxable purchasable product-type-simple">
                    <div class="card-masonry card-small">
                        <div class="card"><a href="{{ route('good.show',['url'=>$good->url]) }}">
                                @if(!is_null($good->sale_price) && !$good->stock)
                                    <span
                                        class="onsale">Скидка</span>
                                @endif
                                <img width="600" height="600"
                                     src="{{asset( $good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg') }}"
                                     class="attachment-shop_single size-shop_single wp-post-image"
                                     alt=""
                                     srcset="{{ asset($good->images->first()->thumbnail??'https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg' )}}"
                                     sizes="(max-width: 600px) 100vw, 600px">
                                @if($good->stock)
                                    <div class="eskimo-out-of-stock">Продано</div>
                                @endif

                            </a>
                            <div class="card-border"><a href="{{ route('good.show',['url'=>$good->url]) }}"
                                                        class="woocommerce-LoopProduct-link woocommerce-loop-product__link">
                                    <div class="card-body">
                                        <h2 class="woocommerce-loop-product__title">{{ $good->title }}</h2>
                                        <div class="star-rating"><span style="width:100%">Rated <strong
                                                    class="rating">5.00</strong> out of 5</span>
                                        </div>
                                        <span class="price">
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
                                        </span>
                                    </div>
                                </a>
                                @if($good->stock)
                                    <div class="card-footer product-footer"><a
                                            href="{{route('good.show',['url'=>$good->url])}}"
                                            data-quantity="1"
                                            class="button product_type_simple ajax_add_to_cart"
                                            data-product_id="136" data-product_sku=""
                                            aria-label="Read more about &ldquo;The Blushing Twin Amulet&rdquo;"
                                            rel="nofollow">Смотреть</a></div>
                                @else
                                    {{--                                    @livewire('customer.add-to-cart-button', ['good' => $good])--}}
                                    <livewire:add-to-cart-button :good="$good"/>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
    <nav class="woocommerce-pagination">
        <ul class='page-numbers'>
            {{ $goods->links() }}
        </ul>
    </nav>

@endsection
@section('scripts')
    @livewireScripts
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>
    <script src='//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js'></script>
    <script>
        window.livewire.on('alert', param => {
            toastr[param['type']](param['message']);
        });
    </script>
@endsection
