<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FavoriteShopButton extends Component
{
    public $good;
    public $favorite;

    public function mount()
    {
        $this->favorite = $this->good->favorites()->where('user_id', Auth::id())->first();
    }

    public function favoriteToggle()
    {
        if (Auth::guest()) {
            $this->emit('alert', ['type' => 'warning', 'message' => 'Для добавления в избранное, авторизуйся!']);
        }
        else{
            if ($this->favorite){
                $this->favorite = !$this->favorite->delete();
                $this->emit('alert', ['type' => 'info', 'message' => 'Товар не в избранном!']);
            }
            else{

                $this->favorite = $this->good->favorites()->create(['user_id' => Auth::id()]);
                $this->emit('alert', ['type' => 'success', 'message' => 'Товар в избранном!']);
            }


        }


    }

    public function render()
    {
        return view('livewire.favorite-shop-button');
    }
}
