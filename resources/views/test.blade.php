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



    <script src="{{asset('front/js/jquery-3.3.1.min.js')}}"></script>

    <script id="widget-wfp-script" language="javascript" type="text/javascript"
            src="https://secure.wayforpay.com/server/pay-widget.js"></script>
    @livewireStyles
@endsection
@section('content')
    <!-- PAGE TITLE -->
    <div class="eskimo-page-title">
        <h1><span>Корзина</span></h1>
        <p class="eskimo-page-subtitle"> Оформление заказа </p>
    </div>
    <form method="post" action="https://secure.wayforpay.com/pay" accept-charset="utf-8">
        <input name="merchantAccount" value="test_merch_n1">
        <input name="merchantAuthType" value="SimpleSignature">
        <input name="merchantDomainName" value="www.market.ua">
        <input name="orderReference" value="DH1628710749">
        <input name="orderDate" value="1415379863">
        <input name="amount" value="1547.36">
        <input name="currency" value="UAH">
        <input name="orderTimeout" value="49000">
        <input name="productName[]" value="Процессор Intel Core i5-4670 3.4GHz">
        <input name="productName[]" value="Память Kingston DDR3-1600 4096MB PC3-12800">
        <input name="productPrice[]" value="10000">
        <input name="productPrice[]" value="547.360">
        <input name="productCount[]" value="10">
        <input name="productCount[]" value="10">
        <input name="clientFirstName" value="Вася">
        <input name="clientLastName" value="Пупкин">
        <input name="clientAddress" value="пр. Гагарина, 12">
        <input name="clientCity" value="Днепропетровск">
        <input name="clientEmail" value="some@mail.com">
        <input name="defaultPaymentSystem" value="card">
        <input name="merchantSignature" value="0d2362652a362a63a36420550bb06e25">
        <input type="submit" value="Test">
    </form>
    <button type="button" onclick="pay();">Оплатить</button>

@endsection

@section('scripts')
    @livewireScripts

    <script type="text/javascript">
        var wayforpay = new Wayforpay();
        var pay = function () {
            wayforpay.run(JSON.parse('{!!json_encode($runObject)!!}'),
                function (response) {
// on approved
                    console.log(response)
                },
                function (response) {
// on declined
                    console.log(response)
                },
                function (response) {
                    console.log(response)
// on pending or in processing
                }
            );
        }
    </script>

@endsection


