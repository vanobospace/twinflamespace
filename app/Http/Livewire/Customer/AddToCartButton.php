<?php

namespace App\Http\Livewire\Customer;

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
    }

    public function render()
    {
        return view('livewire.customer.add-to-cart-button');
    }
}
