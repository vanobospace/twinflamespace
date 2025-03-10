@extends('layouts.app')
@section('links')
    <title>Мои заказы</title>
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
    <link type="text/css" media="all"
          href="{{ asset('front\shop\content\cache\autoptimize\css\autoptimize_single_26139ee1e6faedd8529284c2d9c17100.css') }}"
          rel="stylesheet">
    <link type="text/css" media="all"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_f080b0200a5a8fa84750c6794d39079e.css') }}"
          rel="stylesheet">
    <link type="text/css" media="only screen and (max-width: 768px)"
          href="{{ asset('front/shop/content/cache/autoptimize/css/autoptimize_dcb2de333eec7ab4ae31385ed8d6a393.css') }}"
          rel="stylesheet">
    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>
@endsection
@section('content')
    <!-- PAGE TITLE -->
    <div class="eskimo-page-title">
        <h1><span>Мои заказы</span></h1>
        <p class="eskimo-page-subtitle"> Статистика &amp; Статус</p>
    </div>
 <livewire:customer.orders/>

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


