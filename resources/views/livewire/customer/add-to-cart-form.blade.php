<div>
    @if($toCart)
        <form wire:submit.prevent="addToCart" class="cart">
            <div class="quantity"><label class="screen-reader-text "
                                         for="quantity_5c4127d8bcf0f">Количество</label>
                <input type="number" wire:model.lazy="quantity" class="input-text qty text"
                       step="1"
                       min="1"
                       max="20"
                       name="quantity"
                       value="1"
                       title="Количество">

            </div>
            <button type="submit" class="single_add_to_cart_button button alt">Купить
            </button>
        </form>
    @else


            <button  class="single_add_to_cart_button button  added" style="background-color:#6bd098 ">В
                корзине
            </button>

            <a href="{{ route('cart') }}" class="added_to_cart wc-forward single_add_to_cart_button button alt"
               title="View cart">Перейти
            </a>

    @endif
</div>
