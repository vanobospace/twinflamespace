<?php

namespace App\Http\Livewire;

use App\Services\CartService;
use Livewire\Component;

class AddToCartForm extends Component
{
    public $toCart;
    public $quantity;
    public $good;

    public function mount()
    {
        $this->toCart = true;
        $this->quantity = 1;
    }

    public function updated()
    {
        if (is_null($this->quantity) || $this->quantity < 1 || $this->quantity > 100) $this->quantity = 1;
    }

    public function toCart()
    {
        $this->toCart = false;
    }


    public function addToCart(CartService $cartService)
    {
        for ($i = 0; $i < $this->quantity; $i++) {
            session()->push('cart.goods.' . $this->good->id, $this->good->id);
        }
        $cartService->updateCartSession();
        $this->emit('cartIconQuantity');
        $this->toCart = false;
        $this->emit('alert', ['type' => 'success', 'message' => 'В корзине!']);
    }

    public function render()
    {
        return view('livewire.add-to-cart-form');
    }
}
