@component('mail::message')
# Привет, {{\Illuminate\Support\Facades\Auth::user()->name}}!

@if($order->payment_method == 2)
Оплата получена. Мы подтверждаем твой заказ.
После отправки товара, ты получишь письмо об этом.
И в своем личном кабинете можно будет увидеть номер ТТН и отследить статус заказа.
@else
Мы подтверждаем твой заказ.
После отправки товара, ты получишь письмо об этом.
И в своем личном кабинете можно будет увидеть номер ТТН и отследить статус заказа.
@endif


<br>
@component('mail::panel')
  Заказ № 124
@endcomponent
Рады тебе ☀️<br>

{{ config('app.name') }}<br>

@component('mail::button', ['url' => url('/cabinet/orders')])
    Перейти в личный кабинет
@endcomponent
@endcomponent
