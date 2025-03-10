@component('mail::message')
# Привет, {{\Illuminate\Support\Facades\Auth::user()->name}}!

Ты получил(а) свой пароль от личного кабинета, в котором можешь увидеть все свои заказы.
Изделия добавленные в избранное.
Изменить свои учетные данные и  адрес доставки.

Пароль хранится в зашифрованном виде.
Его можно изменить на свой, в личном кабинете сразу после входа.<br>


Пароль:
@component('mail::panel')
{{$password}}
@endcomponent
<br>

Рады тебе ☀️<br>

{{ config('app.name') }}
<br>
@component('mail::button', ['url' => url('/cabinet/my-profile')])
    Перейти в личный кабинет
@endcomponent
@endcomponent
