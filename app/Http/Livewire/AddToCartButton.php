<?php

namespace App\Http\Livewire;

use App\Services\CartService;
use Livewire\Component;

class AddToCartButton extends Component
{
    public $toCart;
    public $good;

    public function mount()
    {
        $this->toCart = true;
    }

    public function toCartUp(CartService $cartService)
    {
        session()->push('cart.goods.' . $this->good->id, $this->good->id);
        $cartService->updateCartSession();
        $this->emit('cartIconQuantity');
        $this->toCart = false;
        $this->emit('alert', ['type' => 'success', 'message' => 'В корзине!']);
    }

    public function render()
    {
        return view('livewire.add-to-cart-button');
    }
}
