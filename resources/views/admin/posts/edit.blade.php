@extends('layouts.app')
@section('links')
    <script src="https://cdn.tiny.cloud/1/gipcnh8e6o78g3snufn5tcedfc7lyk0ao4lmip7vpy4awt84/tinymce/5/tinymce.min.js"
            referrerpolicy="origin"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://unpkg.com/gijgo@1.9.11/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.11/css/gijgo.min.css" rel="stylesheet" type="text/css"/>
@endsection
@section('content')
    <div class="eskimo-page-title"
         style="margin-right: -60px; padding-right: 60px; opacity: 1;">
        <h1 class="no-border">Редактировать пост</h1>
    </div>
    <div class="eskimo-page-content">
        <div class="woocommerce">
            <div class="eskimo-add-border" id="">
                <div class="eskimo-woo-login-wrapper">
                    <form action="{{ route('posts.update',['post'=>$post]) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row">

                                @csrf
                                <img id="image_admin" name="image" width="1200" height="600"
                                     src="{{asset($post->image)}}"
                                     onclick="imgPost()"/>
                                <input id="thumbnail" name="thumbnail" hidden value="{{asset($post->thumbnail)}}">
                                <input id="image" name="image" hidden value="{{asset($post->image)}}">
                            </div>
                            <hr>
                            <div class="row">
                                <div class="form-group col-lg-12">
                                    <label for="title">Название</label>
                                    <input type="text" id="title" name="title" class="form-control"
                                           value="{{ $post->title }}"
                                           placeholder="Название">
                                </div>
                                <div class="form-group col-lg-12">
                                    <label for="description">Описание</label>
                                    <input type="text" title="description" name="description" id="description"
                                           class="form-control" value="{{ $post->description }}"
                                           placeholder="Описание">
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="product_meta form-group">
                                    <label for="categories">Категории: </label>
                                    @foreach ($categories as $category)
                                        <?php $flag=true   ?>
                                        @foreach ($post->categories as $post_category)
                                            @if ($category->id == $post_category->id)
                                                <input type="checkbox" checked name="categories[]"
                                                       value="{{ $category->id }}">
                                                <span class="tagged_as">{{ $category->title }}<i class="fa fa-tag"></i> </span>
                                            <?php $flag=false   ?>
                                                @break
                                            @endif
                                        @endforeach
                                        @if($flag)
                                            <input type="checkbox" name="categories[]"
                                                   value="{{ $category->id }}">
                                            <span class="tagged_as">{{ $category->title }}<i
                                                    class="fa fa-tag"></i> </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <label for="content">Контент</label>
                                <textarea rows="20" id="content" name="content" class="form-control my-editor"
                                          style="width: 100%">{{ $post->content }}</textarea>
                            </div>
                            <hr>


                            <div class="row">
                                <div class="form-group col-lg-12">

                                    <label for="seo_title">Seo_Title</label>
                                    <input type="text" value="{{ $post->seo_title }}" id="seo_title" name="seo_title"
                                           class="form-control" placeholder="Seo_Title">

                                </div>
                                <div class="form-group col-lg-12">
                                    <label for="seo_description">Seo_Description</label>
                                    <input type="text" class="form-control" id="seo_description"
                                           value="{{ $post->seo_description }}"
                                           name="seo_description"
                                           placeholder="Seo_Description">

                                </div>
                                <div class="form-group col-lg-12">
                                    <label for="seo_keywords">Seo_Keywords</label>
                                    <input type="text" class="form-control" id="seo_keywords" name="seo_keywords"
                                           value="{{ $post->seo_keywords }}"
                                           placeholder="Seo_Keywords">
                                </div>
                            </div>
                            <hr>
                            <div class="raw" style="text-align: right">
                                <input type="submit" value="Обновить" class="btn btn-xl btn-success">
                            </div>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    {{--filemanager upload image--}}
    <script>
        function imgPost() {
            var lfm = function (options, cb) {
                var route_prefix = (options && options.prefix) ? options.prefix : '/laravel-filemanager'
                window.open(route_prefix + '?type=' + options.type || 'file')
                window.SetUrl = cb
            }
            lfm({type: 'image', prefix: '/laravel-filemanager'}, function (url) {
                document.getElementById('image_admin').src = url[0].url
                document.getElementById('image').value = url[0].url
                document.getElementById('thumbnail').value = url[0].thumb_url

                console.log(url)
            })
        }
    </script>
    <script>
        $('#input').datetimepicker({
            uiLibrary: 'bootstrap4',
            modal: true,
            footer: true
        })
    </script>
    <script>
        var editor_config = {
            path_absolute: '/',
            selector: 'textarea.my-editor',
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern'
            ],
            toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media',
            relative_urls: false,
            file_browser_callback: function (field_name, url, type, win) {
                var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth
                var y = window.innerHeight || document.documentElement.clientHeight || document.getElementsByTagName('body')[0].clientHeight

                var cmsURL = editor_config.path_absolute + 'laravel-filemanager?field_name=' + field_name
                if (type == 'image') {
                    cmsURL = cmsURL + '&type=Images'
                } else {
                    cmsURL = cmsURL + '&type=Files'
                }

                tinyMCE.activeEditor.windowManager.open({
                    file: cmsURL,
                    title: 'Filemanager',
                    width: x * 0.8,
                    height: y * 0.8,
                    resizable: 'yes',
                    close_previous: 'no'
                })
            }
        }

        tinymce.init(editor_config)
    </script>

    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/reading-position-indicator.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>
@endsection
