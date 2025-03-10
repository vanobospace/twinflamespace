<?php

namespace App\Http\Livewire\Customer;

use App\Services\CartService;
use Livewire\Component;

class ShowCartIcon extends Component
{
    public $quantity;
    protected $listeners = [
        'cartIconQuantity' => 'incrementCart',
    ];

    public function mount(CartService $cartService)
    {
        $cartService->updateCartSession();
        $cartService->getQuantity();
        $this->quantity = $cartService->getQuantity();
    }

    public function incrementCart(CartService $cartService)
    {
        $this->quantity = $cartService->getQuantity();
    }

    public function render()
    {
        return view('livewire.customer.show-cart-icon');
    }
}
