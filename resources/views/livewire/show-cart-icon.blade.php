<li id="eskimo-cart-icon">
    <a href="{{ route('cart') }}"><i class="fa fa-shopping-cart" data-toggle="tooltip"
                                      title="Корзина"></i>
        @if($quantity)
        <span class="icon-count">{{ $quantity }}</span>
        @endif
    </a>
</li>
