<?php

namespace App\Http\Livewire\Customer;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Orders extends Component
{
    public $orders;

    public function mount()
    {
        $this->orders = Order::with(['user','delivery','items'])->where('user_id', Auth::id())->get()->sortByDesc('id');
    }


    public function render()
    {
        return view('livewire.customer.orders');
    }
}
