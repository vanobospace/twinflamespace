@component('mail::message')
# Привет, {{\Illuminate\Support\Facades\Auth::user()->name}}!

@if($order->payment_method == 2)
Благодарим тебя! Мы получили твой заказ.
После получения оплаты на карту мы подтвердим его и
сообщим тебе об этом на почту. А сами займемся отправкой.
@else
Благодарим тебя! Мы получили твой заказ.
И после того как все проверим и подтвердим его,
сообщим тебе об этом на почту. А сами займемся отправкой.
@endif
<br>
@if($order->payment_method == 2)
@component('mail::panel')
Номер карты ПриватБанк: <br>
<b>4731 2196 1292 5234</b><br>
Номер карты Monobank: <br>
<b>4441 1144 5023 0246</b><br>
Нестеренко Иван Григорьевич<br>
@endcomponent
@endif<br>
Информация о заказе:
@component('mail::panel')
| Название         |  Цена        |   Кол-во     |  Сумма        |
| :--------------- | :----------- | :-------:    | :-----------  |
@foreach($order->items as $item)
| {{ $item->good->title }} |  &#8372;{{  $item->good->sale_price?? $item->good->price}}.00 |{{$item->quantity  }}| &#8372;{{  $item->cost }}.00 |
@endforeach
|               |       | Всего:   | &#8372;{{$total}}.00    |
@endcomponent

Рады тебе ☀️<br>

{{ config('app.name') }}<br>

@component('mail::button', ['url' => url('/cabinet/orders')])
    Перейти в личный кабинет
@endcomponent
@endcomponent
