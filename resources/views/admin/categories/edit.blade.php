@extends('layouts.app')

@section('links')

@endsection
@section('content')
    <div class="eskimo-page-title"
         style="margin-right: -60px; padding-right: 60px; opacity: 1;">
        <h1 class="no-border">Редактирование категории</h1>
    </div>
    <div class="eskimo-page-content">
        <div class="woocommerce">
            <div class="eskimo-add-border" id="">
                <div class="eskimo-woo-login-wrapper">
                    <form action="{{ route('categories.update',['category'=>$category]) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body col-lg-12">

                            <div class="row">
                                <div class="form-group col-lg-12">
                                    <label for="title">Название</label>
                                    <input type="text" id="title" name="title" class="form-control"
                                           placeholder="Название" value="{{ $category->title }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="  col-lg-12">
                                    <label for="type">Тип</label>
                                    <select name="type" id="type" class="form-group">
                                        @if($category->type == 'blog')
                                            <option value="1" selected>Blog</option>
                                        @else
                                            <option value="1">Blog</option>
                                        @endif
                                        @if($category->type == 'shop')
                                            <option value="2" selected>Shop</option>
                                        @else
                                            <option value="2">Shop</option>
                                        @endif

                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-lg-12">
                                    <label for="title">url</label>
                                    <input type="text" id="url" name="url" class="form-control"
                                           placeholder="url" value="{{ $category->url }}">
                                </div>
                            </div>
                            <hr>
                            <div style="text-align: right">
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
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/reading-position-indicator.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>
@endsection
