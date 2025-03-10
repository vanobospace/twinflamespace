@extends('layouts.app')

@section('links')
    <link type="text/css" media="all"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_a989be0b72b4f3a0a23ac13a7d6f6123.css') }}"
          rel="stylesheet">
    <link type="text/css" media="only screen and (max-width: 768px)"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_dcb2de333eec7ab4ae31385ed8d6a393.css') }}"
          rel="stylesheet">
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>

    <script src="https://cdn.tiny.cloud/1/gipcnh8e6o78g3snufn5tcedfc7lyk0ao4lmip7vpy4awt84/tinymce/5/tinymce.min.js"
            referrerpolicy="origin"></script>
    <script src="https://unpkg.com/gijgo@1.9.11/js/gijgo.min.js" type="text/javascript"></script>

    <link href="https://unpkg.com/gijgo@1.9.11/css/gijgo.min.css" rel="stylesheet" type="text/css"/>
@endsection
@section('content')
    <div class="eskimo-page-title"
         style="margin-right: -60px; padding-right: 60px; opacity: 1;">
        <h1 class="no-border">Редактировать товар</h1>
    </div>
    <div class="eskimo-page-content">

        <form action="{{ route('goods.update',['good'=>$good->id]) }}" method="post">
            @csrf
            @method('put')
            <div class="eskimo-single-product-container">

                <div class="eskimo-single-product-left">
                    <a href="#">
                        <span class="onsale" onclick="imageReload('{{$good->id}}')">Заменить фото</span>
                    </a>
                    <div class="eskimo-post-format-gallery eskimo-bg-loader">
                        <div id="eskimo-gallery-slider" class="hide-on-load">
                            @if(count($good->images)==0)
                                <div class="woo-lightbox"
                                     data-featherlight="https://twinflame.space/front/shop/content/uploads/2018/05/product6.jpeg"
                                     data-thumbnail="https://twinflame.space/front/shop/content/uploads/2018/05/product6-100x100.jpeg">
                                    <div class="eskimo-zoom-icon"><i class="fa fa-expand"></i></div>
                                    <img
                                        src="https://twinflame.space/front/shop/content/uploads/2018/05/product6.jpeg"
                                        alt="The Anonymous Devotion">
                                </div>
                                <div class="woo-lightbox"
                                     data-featherlight="https://twinflame.space/front/shop/content/uploads/2018/05/product2.jpeg"
                                     data-thumbnail="https://twinflame.space/front/shop/content/uploads/2018/05/product2-150x150.jpeg">
                                    <div class="eskimo-zoom-icon"><i class="fa fa-expand"></i></div>
                                    <img
                                        src="https://twinflame.space/front/shop/content/uploads/2018/05/product2.jpeg"
                                        alt="The Anonymous Devotion">
                                </div>
                                <div class="woo-lightbox"
                                     data-featherlight="https://twinflame.space/front/shop/content/uploads/2018/05/product5.jpeg"
                                     data-thumbnail="https://twinflame.space/front/shop/content/uploads/2018/05/product5-150x150.jpeg">
                                    <div class="eskimo-zoom-icon"><i class="fa fa-expand"></i></div>
                                    <img
                                        src="https://twinflame.space/front/shop/content/uploads/2018/05/product5.jpeg"
                                        alt="The Anonymous Devotion">
                                </div>
                            @else
                                @foreach($good->images as $image)
                                    <div class="woo-lightbox"
                                         data-featherlight="{{$image->image}}"
                                         data-thumbnail="{{$image->thumbnail}}">
                                        <div class="eskimo-zoom-icon"><i class="fa fa-expand"></i></div>
                                        <img src="{{$image->image}}" alt="The Anonymous Devotion">
                                    </div>
                                @endforeach
                            @endif

                        </div>
                        <div id="eskimo-gallery-dots-container" class="eskimo-post-slider-thumbnails"></div>
                        <div class="clearfix"></div>

                    </div>
                </div>
                <div class="eskimo-single-product-right">
                    <div class="summary entry-summary">

                        <label for="title">Название</label>
                        <input type="text" id="title" name="title" class="form-control"
                               placeholder="Название" value="{{ $good->title }}">

                        <p class="price">

                            {{--                            <del>--}}
                            <label for="price">Основная цена</label>
                            <input type="number" id="price" name="price" class="form-control"
                                   placeholder="Основная цена" value="{{ $good->price }}">
                            {{--                            </del>--}}
                            <ins><label for="sale_price">Цена со скидкой</label>
                                <input type="number" id="sale_price" name="sale_price" class="form-control"
                                       placeholder="Цена со скидкой если есть" value="{{ $good->sale_price }}"></ins>
                            {{--                            <label for="count">Количество товара</label>--}}
                            {{--                            <input type="number" id="count" name="count" class="form-control"--}}
                            {{--                                   placeholder="Количество товара" value="{{ $good->count }}">--}}


                        </p>

                        <div class="woocommerce-product-details__short-description">
                            <label for="short_description">Короткое описание</label>
                            <textarea rows="5" id="short_description" name="short_description"
                                      class="form-control my-editor"
                                      style="width: 100%">{{ $good->short_description }}</textarea>
                        </div>


                        <div class="product_meta">
                            @if($good->stock)
                                <input type="checkbox" checked name="stock" id="stock" class="form-group"
                                       value='1'>
                            @else
                                <input type="checkbox" name="stock" id="stock" class="form-group"
                                       value='1'>
                            @endif
                            <label for="stock" class="badge-danger"> &nbsp; Stock (Товар продан) </label>
                        </div>
                        <div class="product_meta">
                            <label for="categories">Категории: &nbsp; </label>
                            @foreach($categories as $category)
                                <?php $flag = true   ?>
                                @foreach($good->categories as $good_category)
                                    @if($category->id == $good_category->id)
                                        <input type="checkbox" checked name="categories[]" value="{{ $category->id }}">
                                        <span
                                            class="tagged_as">  {{ $category->title }}
                                    </span>
                                        <?php $flag = false   ?>
                                        @break
                                    @endif
                                @endforeach
                                @if($flag)
                                    <input type="checkbox" name="categories[]" value="{{ $category->id }}">
                                    <span
                                        class="tagged_as">  {{ $category->title }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
            <div class="eskimo-woo-tabs">
                <ul class="nav nav-tabs">
                    <li class="nav-item" id="tab-title-description"><a href="#tab-description"
                                                                       class="nav-link active" aria-expanded="true"
                                                                       data-toggle="tab">Описание</a></li>
                    <li class="nav-item" id="tab-title-reviews"><a href="#tab-reviews" class="nav-link "
                                                                   aria-expanded="false" data-toggle="tab">CEO</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="tab-description" aria-expanded="true">

                        <label for="content">Описание</label>
                        <textarea rows="20" id="description" name="description"
                                  class="form-control my-editor"
                                  style="width: 100%">{{ $good->description }}</textarea>
                    </div>
                    <div class="tab-pane fade " id="tab-reviews" aria-expanded="false">
                        <div id="reviews" class="woocommerce-Reviews">
                            <div class="input-group col-lg-12">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-default " type="button">Seo_Title</button>
                                </div>
                                <input type="text" value="{{ $good->seo_title }}" name="seo_title"
                                       class="form-control" placeholder="Seo_Title">

                            </div>
                            <div class="input-group col-lg-12">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-default " type="button">Seo_Description</button>
                                </div>
                                <input type="text" class="form-control" value="{{ $good->seo_description}}"
                                       name="seo_description"
                                       placeholder="Seo_Description">

                            </div>
                            <div class="input-group col-lg-12">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-default " type="button">Seo_Keywords</button>
                                </div>
                                <input type="text" class="form-control" name="seo_keywords"
                                       value="{{ $good->seo_keywords }}"
                                       placeholder="Seo_Keywords">
                            </div>


                        </div>
                    </div>
                </div>

            </div>
            <div class="col-lg-12">
                <div style="text-align: right">
                    <input type="submit" value="Обновить" class="btn btn-xl btn-success">
                </div>
            </div>

        </form>
    </div>
@endsection
@section('scripts')

    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>
    <script src='{{ asset('front/shop/content/plugins/eskimo-features/js/rrssb.min.js') }}'></script>
    <script src='{{ asset('front/shop/content/themes/eskimo/js/slick/slick.min.js') }}'></script>
    <script src='{{ asset('front/shop/content/themes/eskimo/js/featherlight.js') }}'></script>
    <script src='{{ asset('front/shop/content/themes/eskimo/js/slick/format-gallery.js') }}'></script>
    {{--filemanager upload image--}}
    <script>
        function imageReload(good_id) {
            // console.log('sssss',id)
            var lfm = function (options, cb, good_id) {
                var route_prefix = (options && options.prefix) ? options.prefix : '/laravel-filemanager'
                window.open(route_prefix + '?type=' + (options.type || 'file') + '&key=goods')
                window.SetUrl = cb
            }

            lfm({type: 'image', prefix: '/laravel-filemanager', good_id}, function (url) {
                let endpoint = '/ajax/image-reload/' + good_id;
                $.ajax({
                    url: endpoint,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        url
                    },
                    success: function (data) {
                        console.log(data)
                        console.log('ok')
                        location.reload();
                    },
                    error: function (data) {
                        console.log('error')
                    }
                });

            })
        }

    </script>
    <script>
        var editor_config = {
            selector: 'textarea',
            plugins: 'a11ychecker advcode casechange export formatpainter linkchecker autolink lists checklist media mediaembed pageembed permanentpen powerpaste table advtable tinycomments tinymcespellchecker',
            toolbar: 'a11ycheck addcomment showcomments casechange checklist code export formatpainter pageembed permanentpen table',
            toolbar_mode: 'floating',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',
        }
        tinymce.init(editor_config)
    </script>

@endsection
