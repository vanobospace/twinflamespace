<?php

namespace App\Http\Livewire;

use App\Models\Cart;
use App\Services\CartService;
use Livewire\Component;

class CartComponent extends Component
{
    public $cart;
    public $isOrder;
    public $subtotal;
    public $undoItem;
    public $guestOrder;

    protected $rules = [
        'cart.*.quantity' => 'required|integer|min:1|max:20',
    ];

    protected $listeners = [
        'noOrder' => 'backToCart'
    ];

    public function mount(CartService $cartService)
    {
        $this->undoItem = null;
        $this->isOrder = false;
        $this->guestOrder = false;
        
        $cartService->updateCartSession();
        $this->cart = $cartService->getCart();
        $this->subtotal = $cartService->getTotal();
        
        foreach ($this->cart as $item) {
            if ($item->status == 'order') {
                $this->isOrder = true;
            }
        }
    }

    public function updated(CartService $cartService)
    {
        foreach ($this->cart as $item) {
            if (is_null($item->quantity) || $item->quantity < 1 || $item->quantity > 100) {
                $item->quantity = 1;
            }
            $item->save();
        }
        
        $cartService->syncSessionFromDatabase();
        $this->subtotal = $cartService->getTotal();
        $this->emit('cartIconQuantity');
    }

    public function undoMove(CartService $cartService, $item)
    {
        Cart::withTrashed()->find($item['id'])->restore();
        $this->undoItem = null;
        $this->cart = $cartService->getCart();
        $cartService->syncSessionFromDatabase();
        $this->subtotal = $cartService->getTotal();
        $this->emit('cartIconQuantity');
        $this->emit('alert', ['type' => 'info', 'message' => 'Снова в корзине!']);
    }

    public function deleteItem(CartService $cartService, Cart $item)
    {
        $itemId = $item->id;
        $item->delete();
        $this->undoItem = Cart::withTrashed()->find($itemId);
        $this->cart = $cartService->getCart();
        $cartService->syncSessionFromDatabase();
        $this->subtotal = $cartService->getTotal();
        $this->emit('cartIconQuantity');
        $this->emit('alert', ['type' => 'info', 'message' => 'Удален из корзины!']);
    }

    public function render()
    {
        return view('livewire.cart-component');
    }

    public function setOrder()
    {
        $this->isOrder = true;
    }

    public function backToCart()
    {
        $this->isOrder = false;
    }
}

