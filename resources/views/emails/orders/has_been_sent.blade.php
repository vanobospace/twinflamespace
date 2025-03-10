@component('mail::message')
# Привет, {{\Illuminate\Support\Facades\Auth::user()->name}}!

Отлично! Мы отправили твой заказ. <br>
Носи в радость и во благо!

<br>
@component('mail::panel')
    Номер накладной (ТТН): 879546345654654645
@endcomponent
Рады тебе ☀️<br>

{{ config('app.name') }}<br>

@component('mail::button', ['url' => url('/cabinet/orders')])
    Перейти в личный кабинет
@endcomponent
@endcomponent
