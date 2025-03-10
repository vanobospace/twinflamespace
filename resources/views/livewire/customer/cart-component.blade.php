<div class="eskimo-page-content">
    @if(!$isOrder)
        @if(count($cart)==0)
            @if($undoItem)
                <div class="woocommerce-message" role="alert"> "{{$undoItem->good->title}}" удалено из корзины! &nbsp;
                    <a wire:click="undoMove({{ $undoItem }})"
                       href="#" onclick="return false;"
                       class="restore-item">Вернуть обратно?</a></div>
            @endif
            <div class="woocommerce">
                <div class="woocommerce-notices-wrapper"></div>
                <p class="cart-empty woocommerce-info">Ваша корзина пока еще пустая</p>
                <p class="return-to-shop"><a class="button wc-backward btn-warning" href="{{ url('shop') }}"> Вернуться
                        к покупкам </a></p></div>
        @else
            <div class="woocommerce">
                <div class="woocommerce-notices-wrapper"></div>
                @if($undoItem)
                    <div class="woocommerce-message" role="alert"> "{{$undoItem->good->title}}" удалено из корзины!
                        &nbsp;
                        <a wire:click="undoMove({{ $undoItem }})"
                           href="#" onclick="return false;"
                           class="restore-item">Вернуть обратно?</a></div>
                @endif
                <div class="eskimo-add-border">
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
                            @foreach($cart as  $index => $item)
                                <tr class="woocommerce-cart-form__cart-item cart_item">
                                    <td class="product-name" colspan="2" data-title="Товар"><a
                                            wire:click="deleteItem({{ $item }})"
                                            href="#" onclick="return false;"
                                            class="remove" aria-label="Remove this item"
                                        >×</a>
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

                                            <input type="number" wire:model="cart.{{ $index }}.quantity"
                                                   class="input-text qty text" step="1"
                                                   min="1" max="20"
                                                   title="Кол-во"

                                                   placeholder="">

                                        </div>
                                    </td>
                                    <td class="product-subtotal" data-title="Всего"><span
                                            class="woocommerce-Price-amount amount"><bdi> &#8372; {{(integer) $item->quantity *($item->good->sale_price ?? $item->good->price)  }}.00</bdi></span>
                                    </td>
                                </tr>

                            @endforeach

                            <tr class="eskimo-woo-table-actions">
                                <td colspan="5" class="eskimo-woo-table-actions-left">
                                    <div class="input-group"><input type="text" class="form-control" name="coupon_code"
                                                                    id="coupon_code" value=""
                                                                    placeholder="Применить дисконт">
                                        <div class="input-group-append">
                                            <input type="submit" name="apply_coupon"
                                                   value="Дисконт" class="btn btn-default">
                                        </div>
                                    </div>
                                </td>

                            </tr>
                            <tr class="eskimo-woo-table-actions">
                                <th colspan="4">Итого к оплате:</th>

                                <td data-title="Итого к оплате"><span class="woocommerce-Price-amount amount"><bdi><span
                                                class="woocommerce-Price-currencySymbol">&#8372; </span>{{ $subtotal }}.00</bdi></span>
                                </td>
                            </tr>
                            <tr class="eskimo-woo-table-actions ">
                                <td colspan="5" class="eskimo-woo-table-actions-left">

                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="input-group-append">
                                                <button wire:click="setOrder" style="width: 100%"
                                                        class="btn btn-primary">Оформить заказ
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                        </div>
                                        <div class="col-lg-3">
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="input-group-append">
                                                <a href="{{ route('shop') }}" style="width: 100%"
                                                   class="btn btn-warning">Продолжить покупки</a>
                                            </div>
                                        </div>
                                    </div>

                                </td>

                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    @else
        <livewire:customer.order-component/>
    @endif
</div>
