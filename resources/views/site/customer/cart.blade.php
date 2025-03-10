@extends('layouts.app')
@section('links')
    <title>Корзина</title>
    <meta name="description" content="Пространство осознанных отношений - Близнецовое пламя - О нас>"/>
    <meta name="keywords"
          content="twinflamespace, близнецовое пламя, личный опыт,  vanobospace, осознанность, силысвета, бог, пробуждение, просветление, отношения, семья, духовныйрост"/>

    <meta property="og:locale" content="ru_RU"/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="Корзина"/>
    <meta property="og:image" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}"/>
    <meta property="og:image:secure_url" content="{{ asset('storage/photos/1/60fc665910630.jpg') }}"/>
    <meta property="og:description" content="Вечная любовь"/>
    <meta property="og:url" content="{{url()->current()}}"/>
    <meta property="og:site_name" content="Близнецовое пламя"/>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
    <script id="widget-wfp-script" language="javascript" type="text/javascript"
            src="https://secure.wayforpay.com/server/pay-widget.js"></script>
    @livewireStyles
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">


@endsection
@section('content')
    <!-- PAGE TITLE -->
    <div class="eskimo-page-title">
        <h1><span>Корзина</span></h1>
        <p class="eskimo-page-subtitle"> Оформление заказа </p>
    </div>

    <livewire:cart-component/>

@endsection

@section('scripts')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{asset('front/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/js/panel.js')}}"></script>
    <script src="{{asset('front/js/reading-position-indicator.js')}}"></script>
    <script src="{{asset('front/js/custom.js')}}"></script>

    <script src="{{asset('front/js/salvattore.min.js')}}"></script>
    <script src="{{asset('front/js/featherlight.js')}}"></script>
    <script src="{{asset('front/js/ajax-contact-form.js')}}"></script>
    @livewireScripts
    <script src='//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js'></script>
    <script>
        window.livewire.on('alert', param => {
            toastr[param['type']](param['message']);
        });
    </script>

@endsection


