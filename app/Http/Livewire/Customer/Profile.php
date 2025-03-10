<?php

namespace App\Http\Livewire\Customer;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Profile extends Component
{
    public $customer;
    public $email;
    public $is_edit;
    protected $rules = [
        'customer.name' => 'required|string',
        'customer.phone' => 'required|string|regex:/(38)[0-9]{10}/',
        'customer.email' => 'required|string|email',
    ];

    public function mount()
    {
        $this->customer = Auth::user();
        $this->email = $this->customer->email;
        $this->is_edit = false;
    }

    public function edit()
    {
        $this->is_edit = true;
        session()->flash('message', 'Отредактируйте данные');
    }

    public function update()
    {
        $this->validate();

        $this->customer->email_verified_at = $this->email != $this->customer->email ? null : Carbon::now()->timestamp;
        $this->customer->update(['email' => $this->email]);
        $this->is_edit = false;
        session()->flash('message', 'Профиль обновлен');
    }


    public function render()
    {
        return view('livewire.customer.profile');
    }
}
