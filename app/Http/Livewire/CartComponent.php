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
        $this->subtotal = 0;
        $cartService->updateCartSession();
        $this->cart = $cartService->getCart();
        foreach ($this->cart as $item) {
            if ($item->status == 'order') {
                $this->isOrder = true;
            }
            $this->subtotal += ($item->quantity * ($item->good->sale_price ?? $item->good->price));
        }
    }

    public function updated()
    {
        foreach ($this->cart as $item) {
            if (is_null($item->quantity) || $item->quantity < 1 || $item->quantity > 100) {
                $item->quantity = 1;
            } else {
                $item->save();
            }
        }
        $this->updateCartSession();
        $this->updateCartTotalSum();
        $this->emit('cartIconQuantity');
    }

    private function updateCartSession()
    {
        session()->forget('cart');
        for ($i = 0; $i < count($this->cart); $i++) {
            for ($j = 0; $j < $this->cart[$i]->quantity; $j++) {
                session()->push('cart.goods.' . $this->cart[$i]->good->id, $this->cart[$i]->good->id);
            }
        }
    }

    private function updateCartTotalSum()
    {
        $this->subtotal = 0;
        foreach ($this->cart as $item) {
            $this->subtotal += ($item->quantity * ($item->good->sale_price ?? $item->good->price));
        }
    }

    public function undoMove(CartService $cartService, $item)
    {
        Cart::withTrashed()->find($item['id'])->restore();
        $this->undoItem = null;
        $this->cart = $cartService->getCart();
        $this->updateCartSession();
        $this->updateCartTotalSum();
        $this->emit('cartIconQuantity');
        $this->emit('alert', ['type' => 'info', 'message' => 'Снова в корзине!']);
    }

    public function deleteItem(CartService $cartService, Cart $item)
    {
        $item_id = $item->id;
        $item->delete();
        $this->undoItem = Cart::withTrashed()->find($item_id);
        $this->cart = $cartService->getCart();
        $this->updateCartSession();
        $this->updateCartTotalSum();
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
        $this->isOrder = true;
    }
}
