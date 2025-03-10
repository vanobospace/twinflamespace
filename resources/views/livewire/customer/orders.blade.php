<div>
    {{--    @if(!$orders)--}}


    {{--            <p>У тебя пока нет наших товаров 😐 <a href="{{ route('shop') }}" >Давай это исправим</a></p></div>--}}


    {{--        <br>--}}

    {{--    @endif--}}
    <div id="mp-accordion-1" data-children=".mp-accordion-item" class="mp-accordion">

        @foreach($orders as $order)
            <div class="mp-accordion-item">
                <a class="mp-accordion-title collapsed" data-toggle="collapse" data-parent="#mp-accordion-1"
                   href="#mp-accordion-item-{{ $order->id }}" aria-expanded="true"
                   aria-controls="mp-accordion-item-{{ $order->id }}">
                    <div class="row">

                        @if($order->order_status =='Новый')
                            <div class="col-lg-4"><i class="fa fa-tags"> </i> Заказ номер: {{ $order->id }}</div>
                            <div class="col-lg-4"><i class="fa fa-calendar"></i> Дата: {{ $order->created_at }}</div>
                            <div class="col-lg-4" style="color: #fbc658"><i class="fa fa-truck"></i>
                                Статус: {{ $order->order_status }}</div>
                        @elseif($order->order_status =='Подтвержден' || $order->order_status =='Доставляется')
                            <div class="col-lg-4"><i class="fa fa-tags"> </i> Заказ номер: {{ $order->id }}</div>
                            <div class="col-lg-4"><i class="fa fa-calendar"></i> Дата: {{ $order->created_at }}</div>
                            <div class="col-lg-4" style="color: #51cbce"><i class="fa fa-truck"></i>
                                Статус: {{ $order->order_status }}</div>
                        @elseif($order->order_status =='Доставлен')
                            <div class="col-lg-4"><i class="fa fa-tags"> </i> Заказ номер: {{ $order->id }}</div>
                            <div class="col-lg-4"><i class="fa fa-calendar"></i> Дата: {{ $order->created_at }}</div>
                            <div class="col-lg-4" style="color: #51bcda"><i class="fa fa-truck"></i>
                                Статус: {{ $order->order_status }}</div>
                        @elseif($order->order_status =='Отменен' || $order->order_status =='Возврат')
                            <div class="col-lg-4"><i class="fa fa-tags"> </i> Заказ номер: {{ $order->id }}</div>
                            <div class="col-lg-4"><i class="fa fa-calendar"></i> Дата: {{ $order->created_at }}</div>
                            <div class="col-lg-4" style="color: #f5593d"><i class="fa fa-truck"></i>
                                Статус: {{ $order->order_status }}</div>
                        @endif


                    </div>

                </a>
                <div id="mp-accordion-item-{{ $order->id }}" class="collapse" role="tabpanel">
                    <div class="mp-accordion-content">

                        <div class="woocommerce-cart-form">
                            <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents"
                                   cellspacing="0">
                                <thead>
                                <tr>
                                    <th colspan="2" class="product-name">Товар</th>
                                    <th class="product-price">Цена</th>
                                    <th class="product-quantity">Количество</th>
                                    <th class="product-subtotal">Всего</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($order->items as  $index => $item)
                                    <tr class="woocommerce-cart-form__cart-item cart_item">
                                        <td class="product-name" colspan="2" data-title="Товар">
                                            <a
                                                href="{{ route('good.show',['url'=>$item->good->url]) }}">
                                                <img width="300"
                                                     height="300"
                                                     alt=""
                                                     srcset="{{ $item->good->images->first()->thumbnail }}">
                                            </a>
                                            <a href="{{ route('good.show',['url'=>$item->good->url]) }}">{{ $item->good->title }}</a>
                                        </td>
                                        <td class="product-price" data-title="Цена">
                                            @if($item->good->sale_price)
                                                <span
                                                    class="woocommerce-Price-amount amount">
                                        <bdi>
                                            <span
                                                class="woocommerce-Price-currencySymbol"> &#8372;</span>
                                            {{ $item->good->sale_price }}.00</bdi>
                                        </span>
                                            @else
                                                <span
                                                    class="woocommerce-Price-amount amount">
                                        <bdi>
                                            <span
                                                class="woocommerce-Price-currencySymbol"> &#8372;</span>
                                            {{ $item->good->price }}.00</bdi>
                                   </span>
                                            @endif
                                        </td>
                                        <td class="product-quantity" data-title="Кол-во">
                                            <div class="quantity">
                                                <bdi>
                                            <span
                                                class="woocommerce-Price-currencySymbol"></span>
                                                    {{ $item->quantity }}</bdi>

                                            </div>
                                        </td>
                                        <td class="product-subtotal" data-title="Всего"><span
                                                class="woocommerce-Price-amount amount"><bdi> &#8372;  {{ $item->cost }}</bdi></span>
                                        </td>
                                    </tr>

                                @endforeach

                                <tr class="eskimo-woo-table-actions">
                                    <td colspan="2" class="eskimo-woo-table-actions-left">
                                        <div class="input-group">
                                            @if($order->coupon)<input type="text" class="form-control"
                                                                      value="{{$order->coupon }}" readonly
                                                                      placeholder="Применить дисконт">
                                            <div class="input-group-append">

                                                <input type="button" name="apply_coupon"
                                                       value="Дисконт" class="btn btn-default">

                                            </div>  @endif
                                        </div>
                                    </td>
                                    <td colspan="2" class="eskimo-woo-table-actions-left">
                                        <div class="input-group"><input type="text" class="form-control"
                                                                        value="{{ $order->ttn }}" readonly
                                                                        placeholder="">
                                            <div class="input-group-append">

                                                <input type="button" name="apply_coupon"
                                                       value="TTH" class="btn btn-default">

                                            </div>
                                        </div>
                                    </td>
                                    <td colspan="1" class="eskimo-woo-table-actions-left">
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                @if($order->order_status =='Новый')
                                                    <button type="button" name="apply_coupon"
                                                            class="btn btn-warning">Статус
                                                        заказа: {{ $order->order_status }}
                                                    </button>
                                                @elseif($order->order_status =='Подтвержден' || $order->order_status =='Доставляется')

                                                    <button type="button" name="apply_coupon"
                                                            class="btn btn-primary">Статус
                                                        заказа: {{ $order->order_status }}
                                                    </button>
                                                @elseif($order->order_status =='Доставлен')

                                                    <button type="button" name="apply_coupon"
                                                            class="btn btn-info">Статус
                                                        заказа: {{ $order->order_status }}
                                                    </button>
                                                @elseif($order->order_status =='Отменен' || $order->order_status =='Возврат')

                                                    <button type="button" name="apply_coupon"
                                                            class="btn btn-danger">Статус
                                                        заказа: {{ $order->order_status }}
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                </tr>
                                <tr class="eskimo-woo-table-actions">
                                    <td colspan="3">
                                        <div class="input-group">
                                            <input type="text" class="form-control"

                                                   id="coupon_code{{$order->id}}"
                                                   value="{{ $order->payment_method }}"
                                                   readonly
                                                   placeholder="Применить дисконт">
                                            <div class="input-group-append">
                                                <input type="button"
                                                       value="Оплата" class="btn btn-default">

                                            </div>
                                        </div>
                                    </td>
                                    <th>Итого</th>

                                    <td data-title="Итого к оплате"><span class="woocommerce-Price-amount amount"><bdi><span
                                                    class="woocommerce-Price-currencySymbol">&#8372; </span>{{ $order->total_sum }}.00</bdi></span>
                                    </td>

                                </tr>
                                <tr class="eskimo-woo-table-actions">
                                    <td colspan="2" class="eskimo-woo-table-actions-left">
                                        <label for="area{{ $order->delivery?->id }}">Область</label>
                                        <input type="text" class="form-control"

                                               id="area{{ $order->delivery?->id }}"
                                               value="{{ $order->delivery?->area }}"
                                               readonly
                                               placeholder="Область">


                                        <label for="city{{ $order->delivery?->id }}">Город</label>
                                        <input type="text" class="form-control"

                                               id="city{{ $order->delivery?->id }}"
                                               value="{{ $order->delivery?->city }}"
                                               readonly
                                               placeholder="Город">

                                    </td>
                                    <td colspan="3" class="eskimo-woo-table-actions-left">
                                        <label for="postal_office{{ $order->delivery?->id }}">Отделение</label>
                                        <input type="text" class="form-control"

                                               id="postal_office{{ $order->delivery?->id }}"
                                               value="{{ $order->delivery?->postal_office }}"
                                               readonly
                                               placeholder="Отделение">

                                        <label for="courier_address{{ $order->delivery?->id }}">Курьером</label>
                                        <input type="text" class="form-control"

                                               id="courier_address{{ $order->delivery?->id }}"
                                               value="{{ $order->delivery?->courier_address }}"
                                               readonly
                                               placeholder="Курьером">

                                    </td>
                                </tr>
                                <tr class="eskimo-woo-table-actions">
                                    <td colspan="5" class="eskimo-woo-table-actions-left">
                                        <label for="note">Заметка</label>
                                        <textarea class="form-group" id="note" readonly style="width: 100%">
                                            {{ $order->note }}
                                        </textarea>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>
