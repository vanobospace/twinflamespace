<?php

namespace App\Http\Livewire\Customer;

use App\Mail\CustomerPassword;
use App\Mail\OrderPlaced;
use App\Models\CustomerDeliveryAddress;
use App\Models\Order;
use App\Models\RoleUser;
use App\Models\UkrainianArea;
use App\Models\UkrainianNovaPoshtaCity;
use App\Models\User;
use App\Services\CartService;
use Daaner\NovaPoshta\Models\Address;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;

class OrderComponent extends Component
{

    public $email;
    public $phone;
    public $firstName;
    public $lastName;
    public $currentCustomer;
    public $shipToAddress;
    public $toAddress;
    public $city;
    public $cities;
    public $areas;
    public $area;
    public $note;
    public $warehouses;
    public $warehouse;
    public $cart;
    public $subtotal;
    public $card;
    public $delivery;
    public $online;
    public $order;

    protected $rules = [
        'email' => 'required|email|min:2',
        'phone' => 'required|string|max:13|min:13|regex:/(380)[0-9]{9}/',
        'firstName' => 'required|string|min:2|max:255',
        'lastName' => 'required|string|min:2|max:255',
//        'area' => 'required|string|max:255',
//        'city' => 'required|string|max:255',
//        'warehouse' => 'required_without:toAddress',
//        'toAddress' => 'required_without:warehouse',
//        'note' => 'nullable|string|max:2550',
    ];
    protected $validationAttributes = [
        'email' => '',
        'phone' => '',
        'firstName' => '',
        'lastName' => '',
        'area' => 'Область',
        'city' => 'Город',
        'warehouse' => 'Отделение',
        'toAddress' => 'Адрес для курьера',
        'note' => 'Заметки',
    ];

    public function mount(CartService $cartService)
    {
        $this->areas = UkrainianArea::all();
        $this->cities = null;
        $this->warehouses = null;
        $this->area = null;
        $this->city = null;
        $this->warehouse = null;
        $this->shipToAddress = false;
        $this->toAddress = null;
        $this->note = null;
        $this->currentCustomer = false;
        $this->card = false;
        $this->delivery = true;
        $this->online = false;
        if ($user = Auth::user()) {
            $this->email = $user->email;
            $this->phone = $user->phone;
            $this->firstName = explode(' ', $user->name)[0] ?? '';
            $this->lastName = explode(' ', $user->name)[1] ?? '';
        } else {
            $this->email = null;
            $this->phone = null;
            $this->firstName = null;
            $this->lastName = null;
        }
        $this->cart = $cartService->getCart();
        foreach ($this->cart as $item) {
            $this->subtotal += ($item->quantity * ($item->good->sale_price ?? $item->good->price));
        }
        $this->order = null;
    }

    public function setOrder(CartService $cartService, Request $request)
    {
        $this->validate();
        if (Auth::guest()) {
            $password = Str::random(15);
            $user = User::create([
                'name' => $this->firstName . ' ' . $this->lastName,
                'email' => $this->email,
                'phone' => $this->phone,
                'password' => Hash::make($password),
            ]);
            RoleUser::create([
                'user_id' => $user->id,
                'role_id' => 2,             //shop
            ]);
            Mail::to($this->email)->send(new CustomerPassword($password));
            event(new Registered($user));
        } else {
            $user = Auth::user();
        }

        if ($user) {
            $this->order = Order::create([
                'user_id' => $user->id,
                'total_sum' => $this->subtotal,
                'order_status' => 'placed',
                'delivery_payment' => 1,
                'payment_method' => ($this->delivery ? 1 : ($this->card ? 2 : ($this->online ? 3 : 1))),
                'note' => $this->note,
            ]);

            foreach ($this->cart as $item) {
                $item['user_id'] = $user->id;
                $item['order_id'] = $this->order->id;
                $item['status'] = 2;
                $item->save();
            }
            CustomerDeliveryAddress::updateOrCreate(['user_id' => $user->id, 'status' => 'last'], [
                'user_id' => $user->id,
                'order_id' => $this->order->id,
                'status' => 'last',
                'area' => UkrainianArea::where('Ref', $this->area)->first()?->DescriptionRu,
                'city' => $this->city,
                'postal_office' => $this->warehouse,
                'courier_address' => $this->toAddress
            ]);
            session()->forget('cart');
            Mail::to($this->email)->send(new OrderPlaced($this->order));
            $cartService->updateCartSession();
            $this->emit('cartIconQuantity');
        }
    }

    public function resetCities()
    {
        $this->cities = null;
    }

    public function resetWarehouses()
    {
        $this->warehouses = null;
    }

    public function updated()
    {
        if ($this->area) {
            $this->cities = UkrainianNovaPoshtaCity::where('Area', $this->area)->get();
        }
        if ($this->city) {
            $adr = new Address;
            $this->warehouses = $adr->getWarehouses($this->city)['result'];
        }
        if (Auth::guest() && $this->email) {
            if (!is_null(User::where('email', $this->email)->first()))
                $this->currentCustomer = true;
        }
        if ($this->shipToAddress) {
            $this->warehouses = null;
        }
    }

    public function card()
    {
        $this->card = true;
        $this->delivery = false;
        $this->online = false;
    }

    public function delivery()
    {
        $this->delivery = true;
        $this->card = false;
        $this->online = false;
    }

    public function online()
    {
        $this->online = true;
        $this->card = false;
        $this->delivery = false;
    }

    public function backToCart()
    {
        $this->emit('noOrder');
    }

    public function render()
    {
        return view('livewire.customer.order-component');
    }
}
