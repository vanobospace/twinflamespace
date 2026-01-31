<?php

namespace App\Services;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    /**
     * Получить корзину текущего пользователя или гостя
     */
    public function getCart(): Collection
    {
        return Cart::with(['good', 'user'])
            ->where('status', 1)
            ->where(function ($query) {
                $query->where('user_id', Auth::id())
                    ->orWhere('session_id', session()->getId());
            })
            ->get();
    }

    /**
     * Синхронизировать корзину сессии с БД
     */
    public function updateCartSession(): void
    {
        $sessionCart = session()->get('cart.goods');
        
        if (!is_null($sessionCart)) {
            foreach ($sessionCart as $goodId => $items) {
                Cart::updateOrCreate(
                    ['good_id' => $goodId, 'status' => 1, 'order_id' => null],
                    [
                        'user_id' => Auth::id(),
                        'good_id' => $goodId,
                        'quantity' => count($items),
                        'session_id' => session()->getId(),
                    ]
                );
            }
        }

        // Синхронизируем сессию с БД
        $this->syncSessionFromDatabase();
    }

    /**
     * Синхронизировать сессию из БД
     */
    public function syncSessionFromDatabase(): void
    {
        $cart = $this->getCart();
        
        session()->forget('cart');
        
        foreach ($cart as $item) {
            for ($i = 0; $i < $item->quantity; $i++) {
                session()->push('cart.goods.' . $item->good->id, $item->good->id);
            }
        }
    }

    /**
     * Получить общее количество товаров в корзине
     */
    public function getQuantity(): int
    {
        $quantity = 0;
        $goods = session()->get('cart.goods');
        
        if (!is_null($goods)) {
            foreach ($goods as $items) {
                $quantity += count($items);
            }
        }
        
        return $quantity;
    }

    /**
     * Посчитать сумму корзины
     */
    public function getTotal(): float
    {
        $total = 0;
        
        foreach ($this->getCart() as $item) {
            $price = $item->good->sale_price ?? $item->good->price;
            $total += $item->quantity * $price;
        }
        
        return $total;
    }
}

