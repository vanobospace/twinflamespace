<div class="card-footer product-footer">
    @if($toCart)
        <a wire:click="toCartUp"
           class="button product_type_simple add_to_cart_button ajax_add_to_cart"
        >Купить
        </a>
    @else
        <button class="button product_type_simple add_to_cart_button ajax_add_to_cart added">В корзине</button>
        <a href="{{ route('cart') }}" class="added_to_cart wc-forward" title="View cart">В корзину </a>
    @endif
</div>
