<?php

namespace App\Services;


use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function getCart()
    {
        return Cart::with(['good', 'user'])
            ->orWhere('user_id', Auth::id())->where('status', 1)
            ->orWhere('session_id', session()->getId())->where('status', 1)
            ->get();
    }

    public function updateCartSession()
    {
        $session_cart = session()->get('cart.goods');
        if (!is_null($session_cart)) {
            foreach ($session_cart as $id => $item) {
                Cart::updateOrCreate(['good_id' => $id, 'status' => 'shop', 'order_id' => null], [
                    'user_id' => Auth::id(),
                    'good_id' => $id,
                    'quantity' => count($item),
                    'session_id' => session()->getId(),
                ]);
            }
        }
        $cart = Cart::with(['good', 'user'])
            ->orWhere('user_id', Auth::id())->where('status', 1)
            ->orWhere('session_id', session()->getId())->where('status', 1)
            ->get();
        session()->forget('cart');
        for ($i = 0; $i < count($cart); $i++) {
            for ($j = 0; $j < $cart[$i]->quantity; $j++) {
                session()->push('cart.goods.' . $cart[$i]->good->id, $cart[$i]->good->id);
            }
        }
    }

    public function getQuantity()
    {
        $quantity = 0;
        $goods = session()->get('cart.goods');
        if (!is_null($goods)) {
            foreach ($goods as $item) {
                $quantity += count($item);
            }
        }
        return $quantity;
    }
}
