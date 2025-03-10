<?php

namespace App\Http\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrdersDashboard extends Component
{
    public $orders;

    public function mount()
    {
        $this->orders = Order::with(['user','delivery','items'])->get()->sortByDesc('id');
//        dd($this->orders);
    }
    public function render()
    {
        return view('livewire.orders-dashboard');
    }
}
