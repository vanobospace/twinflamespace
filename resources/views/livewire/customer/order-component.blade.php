<div id="customer_login">
    @if(!$order)
        <form wire:submit.prevent="setOrder" name="checkout" class="checkout woocommerce-checkout"
        >
            <h3 id="order_review_heading">Данные для доставки</h3>
            <div id="customer_details">
                <div class="woocommerce-billing-fields">
                    {{--                <h3>Оформление заказа</h3>--}}


                    <p class="woocommerce-billing-fields__field-wrapper">


                    <p class="form-row form-row-wide validate-required validate-email" id="billing_email_field"
                       data-priority="110"><label for="billing_email" class="">Email<abbr
                                class="required"
                                title="required">*</abbr>

                            @error('email')
                            <span class="alert-warning small">{{ $message }}</span>
                            @enderror
                        </label><span
                            class="woocommerce-input-wrapper">

                            <input type="email" wire:model="email" class="input-text "
                                   placeholder="" value=""
                                   autocomplete="email username">

                       </span>
                    </p>
                    <p class="form-row form-row-wide validate-required validate-phone" id="billing_phone_field"
                       data-priority="100">
                        <label for="billing_phone" class="">Телефон&nbsp;<abbr class="required"
                                                                               title="required">*</abbr>
                            @error('phone')
                            <span class="alert-warning small">{{ $message }}</span>
                            @enderror
                        </label><span
                            class="woocommerce-input-wrapper"><input wire:model="phone" type="tel" class="input-text "

                                                                     placeholder="" value=""
                                                                     autocomplete="tel">

                    </span></p>

                    <p
                        class="form-row form-row-first validate-required" id="billing_first_name_field"
                        data-priority="10"><label for="billing_first_name" class="">Имя&nbsp;<abbr
                                class="required" title="required">*</abbr>
                            @error('firstName')
                            <span class="alert-warning small">{{ $message }}</span>
                            @enderror</label><span
                            class="woocommerce-input-wrapper"><input wire:model="firstName" type="text"
                                                                     class="input-text "

                                                                     placeholder="" value=""
                                                                     autocomplete="given-name">

                    </span>
                    </p>
                    <p class="form-row form-row-last validate-required" id="billing_last_name_field"
                       data-priority="20">
                        <label for="billing_last_name" class="">Фамилия&nbsp;
                            <abbr class="required"
                                  title="required">*</abbr>
                            @error('lastName')
                            <span class="alert-warning small">{{ $message }}</span>
                            @enderror
                        </label><span
                            class="woocommerce-input-wrapper">
                        <input wire:model="lastName" type="text" class="input-text "
                               name="lastName"
                               id="lastName"
                               placeholder="" value="" autocomplete="family-name"
                        >

                        </span>
                    </p>
                    @error('area')
                    <span class="alert-warning small">{{ $message }}</span>
                    @enderror
                    <p wire:ignore class="form-row form-row-wide" data-priority="30">
                        <label
                            for="billing_company" class="">Ваша область<abbr
                                class="required" title="required">*</abbr></label>
                        <select class="form-control" id="select2-dropdown-areas">
                            <option value="">Введите название области</option>
                            @foreach($areas as  $item)
                                <option value="{{ $item['Ref'] }}">{{ $item['DescriptionRu'] }}</option>
                            @endforeach
                        </select>

                        <script type="text/javascript">
                            $(document).ready(function () {
                                $('#select2-dropdown-areas').select2();
                                $('#select2-dropdown-areas').on('change', function (e, i) {
                                    var data = $('#select2-dropdown-areas').select2("val");
                                    $('#select2-select2-dropdown-areas-container').on('click', function (event) {
                                    @this.resetCities();
                                    @this.resetWarehouses();
                                        $('#select2-dropdown-cities').find('option').remove();
                                        $('#select2-dropdown-warehouses').find('option').remove();
                                    });
                                @this.set('area', data);
                                });
                            });
                        </script>

                    </p>
                    @error('city')
                    <span class="alert-warning small">{{ $message }}</span>
                    @enderror
                    @if($cities)
                        <p wire:ignore class="form-row form-row-wide" data-priority="30">
                            <label
                                for="billing_company" class="">Ваш город<abbr
                                    class="required" title="required">*</abbr></label>
                            <select class="form-control" id="select2-dropdown-cities">
                                <option value="">Введите название города</option>
                                @foreach($cities as  $item)
                                    <option value="{{ $item['Description'] }}">{{ $item['DescriptionRu'] }}</option>
                                @endforeach
                            </select>
                            <script>
                                $(document).ready(function () {
                                    $('#select2-dropdown-cities').select2();
                                    $('#select2-dropdown-cities').on('change', function (e) {
                                        var data = $('#select2-dropdown-cities').select2("val");
                                        $('#select2-select2-dropdown-cities-container').on('click', function (event) {
                                        @this.resetWarehouses();
                                            $('#select2-dropdown-warehouses').find('option').remove();
                                        });
                                    @this.set('city', data);

                                    });
                                });

                            </script>
                        </p>
                    @endif
                    @error('warehouse')
                    <span class="alert-warning small">{{ $message }}</span>
                    @enderror
                    @if($warehouses)
                        <p wire:ignore class="form-row form-row-wide" data-priority="30">
                            <label
                                for="billing_company" class="">Ваше отделение<abbr
                                    class="required" title="required">*</abbr></label>
                            <select class="form-control" id="select2-dropdown-warehouses">
                                <option value="">Введите название отделения</option>
                                @foreach($warehouses as  $item)
                                    <option value="{{ $item['DescriptionRu'] }}">{{ $item['DescriptionRu']}}
                                    </option>
                                @endforeach
                            </select>
                            <script>
                                $('#select2-dropdown-warehouses').select2();
                                $('#select2-dropdown-warehouses').on('change', function (e) {
                                    var data = $('#select2-dropdown-warehouses').select2("val");
                                @this.set('warehouse', data);
                                });


                            </script>
                        </p>
                    @endif
                    <h3 id="ship-to-different-address"><label
                            class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"> <input
                                wire:model="shipToAddress"
                                class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox"
                                type="checkbox" value="1">
                            <span> &nbsp;НУЖНА АДРЕСНАЯ ДОСТАВКА</span>
                        </label>
                    </h3>
                    @if($shipToAddress)
                        <p class="form-row form-row-first validate-required">
                            <label for="billing_to_address" class="">Введите адрес&nbsp;<abbr
                                    class="required" title="required">*</abbr></label><span
                                class="woocommerce-input-wrapper">
                            <input wire:model="toAddress" type="text" class="input-text " id="billing_to_address"
                                   placeholder="Введите адрес для доставки курьером" value=""
                                   autocomplete="address-line1"
                            >
                            @error('toAddress')
                            <span class="alert-warning small">{{ $message }}</span>
                            @enderror
                        </span>
                        </p>

                    @endif
                    <p class="form-row notes"
                       id="order_comments_field"
                       data-priority="">
                        <label for="order_comments" class="">Примечание к заказу<span
                                class="optional"> (необязательно)</span></label><span
                            class="woocommerce-input-wrapper">
                        <textarea wire:model="note" class="input-text "

                                  placeholder="Например особое пожелание или уточняющие детали"
                                  rows="2" cols="5"></textarea>
                       @error('note')
                            <span class="alert-warning small">{{ $message }}</span>
                            @enderror
                    </span></p>
                </div>
            </div>

            <h3 id="order_review_heading">Ваш заказ</h3>
            <div id="order_review" class="woocommerce-checkout-review-order">
                <table class="shop_table woocommerce-checkout-review-order-table">
                    <thead>
                    <tr>
                        <th class="product-name">Товары</th>
                        <th class="product-total">Подитог</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cart as $item)
                        <tr class="cart_item">
                            <td class="product-name">
                                {{ $item->good->title }}&nbsp; <strong
                                    class="product-quantity">×&nbsp; {{ $item->quantity }}</strong></td>
                            <td class="product-total">
                        <span class="woocommerce-Price-amount amount"><bdi><span
                                    class="woocommerce-Price-currencySymbol">&#8372;</span> {{ (integer) $item->quantity *($item->good->sale_price ?? $item->good->price)  }}.00</bdi></span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>

                    <tr class="cart-subtotal">
                        <th>Подитог</th>
                        <td><span class="woocommerce-Price-amount amount"><bdi><span
                                        class="woocommerce-Price-currencySymbol"> &#8372; </span>{{$subtotal}}.00</bdi></span>
                        </td>
                    </tr>


                    <tr class="woocommerce-shipping-totals shipping">
                        <th style="background-color: rgba(0,0,0,.05)">Стоимость доставки</th>
                        <td data-title="Shipping" style="background-color: rgba(0,0,0,.05)">
                            <ul id="shipping_method" class="woocommerce-shipping-methods">
                                <li>
                                    <label for="shipping_method_0_free_shipping2">Тариф
                                        почты</label></li>
                            </ul>


                        </td>
                    </tr>


                    <tr class="order-total">
                        <th>Всего</th>
                        <td><strong><span class="woocommerce-Price-amount amount"><bdi><span
                                            class="woocommerce-Price-currencySymbol"> &#8372; </span>{{$subtotal}}.00</bdi></span></strong>
                        </td>
                    </tr>


                    </tfoot>
                </table>
                <div id="payment" class="woocommerce-checkout-payment">
                    <ul class="wc_payment_methods payment_methods methods">
                        <li class="wc_payment_method payment_method_bacs">
                            @if($delivery)
                                <input wire:click="delivery" type="radio" class="input-radio"

                                       value="delivery" checked data-order_button_text="">

                            @else
                                <input wire:click="delivery" id="payment_method_poshta" type="radio" class="input-radio"
                                       name="payment_method"
                                       value="delivery" data-order_button_text="">
                            @endif
                            <label for="payment_method_poshta">
                                Наложенным платежом </label>
                            @if(!$delivery)
                                <div class="payment_box payment_method_poshta" style="display:none;">
                                    <p>Оплата наложенным платежом при получении на почте</p>
                                </div>
                            @else
                                <div class="payment_box payment_method_poshta">
                                    <p>Оплата наложенным платежом при получении на почте</p>
                                </div>
                            @endif
                        </li>
                        <li class="wc_payment_method payment_method_cod">
                            @if($card)
                                <input wire:click="card" id="payment_method_card" type="radio" class="input-radio"
                                       name="payment_method" checked
                                       value="cod" data-order_button_text="">
                            @else
                                <input wire:click="card" id="payment_method_card" type="radio" class="input-radio"
                                       name="payment_method"
                                       value="cod" data-order_button_text="">
                            @endif
                            <label for="payment_method_card">
                                Перевод на карту </label>
                            @if(!$card)
                                <div class="payment_box payment_method_card" style="display:none;">
                                    <p>Оплата переводом на карту, стоимость доставки может быть оплачена отдельно при
                                        получении</p>
                                </div>
                            @else
                                <div class="payment_box payment_method_card">
                                    <p>Оплата переводом на карту, стоимость доставки может быть оплачена отдельно при
                                        получении</p>
                                </div>
                            @endif
                        </li>
                        <li class="wc_payment_method payment_method_paypal">
                            @if($online)
                                <input wire:click="online" id="payment_method_visa" type="radio" class="input-radio"
                                       name="payment_method" checked
                                       value="paypal" data-order_button_text="Proceed to PayPal">

                            @else
                                <input wire:click="online" id="payment_method_visa" type="radio" class="input-radio"
                                       name="payment_method"
                                       value="paypal" data-order_button_text="Proceed to PayPal">
                            @endif
                            <label for="payment_method_visa">
                                Оплата на сайте <img
                                    src="https://www.paypalobjects.com/webstatic/mktg/logo/AM_mc_vs_dc_ae.jpg"
                                    alt="PayPal acceptance mark"><a
                                    href="https://www.paypal.com/us/webapps/mpp/paypal-popup" class="about_paypal"
                                    onclick="window.open('https://www.paypal.com/us/webapps/mpp/paypal-popup','WIPaypal','toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, width=1060, height=700'); return false;">What
                                    is PayPal?</a> </label>

                            @if(!$online)
                                <div class="payment_box payment_method_visa" style="display:none;">
                                    <p>Оплата любым удобным способом , стоимость доставки может быть оплачена отдельно
                                        при
                                        получении</p>
                                </div>
                            @else
                                <div class="payment_box payment_method_visa">
                                    <p>Оплата любым удобным способом , стоимость доставки может быть оплачена отдельно
                                        при
                                        получении</p>
                                </div>
                            @endif
                        </li>
                    </ul>
                    <div class="form-row place-order">

                        <div class="woocommerce-terms-and-conditions-wrapper">
                            <div class="woocommerce-privacy-policy-text"></div>
                        </div>

                        <div class="col-lg-3">
                            <div class="input-group-append">
                                <button type="submit" class="btn  btn-primary" name="woocommerce_checkout_place_order"
                                        id="place_order" style="width: 100%"
                                        data-value="Place order">Заказ подтверждаю
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-3">
                        </div>
                        <div class="col-lg-3">
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group-append">
                                <a wire:click="backToCart" class="btn btn-warning" style="width: 100%"
                                   id="place_order"
                                   data-value="Place order">Обратно в корзину
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    @else
        <div class="woocommerce">
            <div class="woocommerce-order eskimo-add-border">
                <div class="alert alert-success">Спасибо. Ваш заказ был получен.</div>
                <ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details">
                    @foreach($order->items as $item)
                        <li class="woocommerce-order-overview__order order"> Номер заказа: <strong>{{ $item->id }}</strong></li>
                        <li class="woocommerce-order-overview__date date"> Дата: <strong>{{ $item->created_at }}</strong></li>
                        <li class="woocommerce-order-overview__total total"> Всего: <strong><span
                                    class="woocommerce-Price-amount amount"><span
                                        class="woocommerce-Price-currencySymbol"> &#8372; </span>{{$subtotal}}.00</span></strong></li>
                        <li class="woocommerce-order-overview__payment-method method"> Оплата: <strong>{{ $item->payment_method}}</strong>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    @if($this->currentCustomer)
        <style>
            .modal-backdrop.show {
                z-index: -10 !important;
            }

            #eskimo-gototop {
                z-index: -10 !important;
            }

            #myModal {
                z-index: 1000000 !important;
            }
        </style>
        <div class="modal fade" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <form method="POST" action="{{ route('login') }}">
                        <!-- Modal Header -->
                        <div class="modal-header">
                            <div class="mt-4">


                            </div>
                            <div class=" mt-4">

                                <a class="underline text-sm text-gray-600 hover:text-gray-900"
                                   href="{{ route('register') }}">
                                    {{ __('Регистрация') }}
                                </a>
                            </div>
                            <a href="{{route('cart')}}" class="close">&times;</a>
                        </div>
                        <!-- Modal body -->
                        <div class="modal-body">
                            @csrf
                            <p> Рады тебе снова!
                                Учетная запись с такой почтой уже существует.
                                Авторизуся для продолжения!</p>
                            <!-- Email Address -->
                            <div>
                                <x-label for="email" :value="__('Email')"/>

                                <x-input id="email" class="block mt-1 w-full" type="email" name="email"
                                         :value="$this->email" required
                                         autofocus/>
                            </div>
                            <!-- Password -->
                            <div class="mt-4">
                                <x-label for="password" :value="__('Пароль')"/>

                                <x-input id="password" class="block mt-1 w-full"
                                         type="password"
                                         name="password"
                                         required autocomplete="current-password"/>
                            </div>
                            <!-- Remember Me -->
                            <div class="block mt-4">
                                <label for="remember_me" class="inline-flex items-center">
                                    <input id="remember_me" type="checkbox"
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                           name="remember">
                                    <span class="ml-2 text-sm text-gray-600">{{ __('Запомнить меня') }}</span>
                                </label>

                            </div>
                            <div class="flex items-center justify-end mt-4">
                                <a href="{{route('cart')}}" class="btn btn-warning">Назад</a>
                                <button type="submit" class="btn btn-primary">Войти</button>
                            </div>
                        </div>
                        <!-- Modal footer -->
                        <div class="modal-footer">

                            @if (Route::has('password.request'))
                                <a class="underline text-sm text-gray-600 hover:text-gray-900"
                                   href="{{ route('password.request') }}">
                                    {{ __('Забыли пароль?') }}
                                </a>
                            @endif


                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>

            $('#myModal').modal('show');

        </script>
    @endif

</div>
