@extends('layouts.app')

@section('links')

@endsection
@section('content')
    <!-- PAGE TITLE -->
    <div class="eskimo-page-title">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6"><h1 class="no-border">Категории блога и магазина</h1></div>

            <div class="col-lg-6 col-md-6 col-sm-6" style="text-align: right">
                <a type="button" href="{{ route('categories.create') }}" class="btn btn-primary">Новая категория</a>
            </div>
        </div>

    </div>

    <div class="eskimo-page-content">
        <div class="woocommerce">
            <div class="eskimo-add-border" id="">
                <div class="eskimo-woo-login-wrapper">
                    <ul class="list-group">
                        {{--                        <li class="list-group-item d-flex justify-content-between align-items-center">--}}

                        {{--                          <span >  Название</span> | <span >Тип</span> | <span >URL</span><span >Ред.</span><span >Удалить</span>--}}

                        {{--                        </li>--}}



                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>type</th>
                                    <th>url</th>
                                    <th>Edit</th>
                                    <th>Del</th>
                                </tr>
                                </thead>
                                <tbody>  @foreach($categories as $category)


                                    <tr>
                                        <td>{{$category->title}}</td>
                                        <td>{{ $category->type }}</td>
                                        <td>{{$category->url }}</td>
                                        <td> <form action="{{ route('categories.edit',['category'=>$category]) }}"
                                                   method="get">
                                                @csrf
                                                <input type="submit" class="btn btn-primary btn-sm" value="Редактировать">
                                            </form></td>
                                        <td> <form action="{{ route('categories.destroy',['category'=>$category]) }}"
                                                   method="post">
                                                @csrf
                                                @method('DELETE')
                                                <input type="submit" class="btn btn-danger btn-sm" value="Удалить">
                                            </form></td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                    </ul>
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
