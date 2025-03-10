<?php

namespace App\Http\Livewire;

use App\Mail\CustomerPassword;
use App\Mail\OrderPlaced;
use App\Models\CustomerDeliveryAddress;
use App\Models\Order;
use App\Models\RoleUser;
use App\Models\UkrainianArea;
use App\Models\UkrainianNovaPoshtaCity;
use App\Models\User;
use App\Services\CartService;
use Carbon\Carbon;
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
    public $notUkraine;
    public $toAddress;
    public $city;
    public $cities;
    public $areas;
    public $area;
    public $note;
    public $warehouses;
    public $warehouse;
    public $cart;
    public $total;
    public $card;
    public $delivery;
    public $online;
    public $order;
    public $counter;
    public $wayForPayObject = [
        "merchantAccount" => null,
        "merchantAuthType" => "SimpleSignature",
        "merchantDomainName" => null,
        "orderReference" => "ID:",
        "orderDate" => null,
        "amount" => null,
        "currency" => "UAH",
        "orderTimeout" => "3600",
        "productName" => [],
        "productPrice" => [],
        "productCount" => [],
        "merchantSignature" => null,
//        "straightWidget" => true,
//        "paymentSystems"=>"card;googlePay;applePay;privat24"
    ];
    protected $rules = [
        'email' => 'required|email|min:2',
        'phone' => 'required|string|max:13|min:13|regex:/(38)[0-9]{10}/',
        'firstName' => 'required|string|min:2|max:255',
        'lastName' => 'required|string|min:2|max:255',
        'area' => 'required_without:notUkraine|max:255',
        'city' => 'required_without:notUkraine|max:255',
        'warehouse' => 'required_without:toAddress',
        'toAddress' => 'required_without:warehouse',
//        'note' => 'required_if:notUkraine,==,true|max:2550',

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
        $this->counter = 5;
        $this->areas = UkrainianArea::all();
        $this->cities = null;
        $this->warehouses = null;
        $this->area = null;
        $this->city = null;
        $this->warehouse = null;
        $this->shipToAddress = false;
        $this->notUkraine = null;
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
        $this->order = null;
        $this->order_place = false;
        foreach ($this->cart as $item) {
            $this->total += ($item->quantity * ($item->good->sale_price ?? $item->good->price));
            array_push($this->wayForPayObject['productName'], $item->good->title);
            array_push($this->wayForPayObject['productPrice'], $item->good->sale_price ?? $item->good->price);
            array_push($this->wayForPayObject['productCount'], $item->quantity);
        }

        $this->wayForPayObject['orderReference'] .= Carbon::now()->timestamp;
        $this->wayForPayObject['merchantAccount'] = config('wayforpay.merchantAccount');
        $this->wayForPayObject['merchantDomainName'] = config('app.url');
        $this->wayForPayObject['orderDate'] = Carbon::now()->timestamp;
        $this->wayForPayObject['amount'] = $this->total;
        $this->wayForPayObject['clientFirstName'] = $this->firstName;
        $this->wayForPayObject['clientLastName'] = $this->lastName;
        $this->wayForPayObject['clientEmail'] = $this->email;
        $this->wayForPayObject['clientPhone'] = $this->phone;


        $string = $this->wayForPayObject['merchantAccount'] . ';' .
            $this->wayForPayObject['merchantDomainName'] . ';' . $this->wayForPayObject['orderReference'] . ';' .
            $this->wayForPayObject['orderDate'] . ';' . $this->wayForPayObject['amount'] . ';' .
            $this->wayForPayObject['currency'] . ';' .
            implode(';', $this->wayForPayObject['productName']) . ';' .
            implode(';', $this->wayForPayObject['productCount']) . ';' .
            implode(';', $this->wayForPayObject['productPrice']);

        $this->wayForPayObject['merchantSignature'] = hash_hmac("md5", $string, config('wayforpay.way_for_pay_key'));
//        dd($string, $this->wayForPayObject);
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
            Auth::login($user);
            Mail::to($this->email)->send(new CustomerPassword($password));
            event(new Registered($user));

        } else {
            $user = Auth::user();
        }

        if ($user) {
            $order = Order::create([
                'order_id' => $this->wayForPayObject['orderReference'],
                'user_id' => $user->id,
                'total_sum' => $this->total,
                'order_status' => 1,
                'payment_method' => ($this->delivery ? 1 : ($this->card ? 2 : ($this->online ? 3 : 1))),
                'note' => $this->note,
            ]);

            foreach ($this->cart as $item) {
                $item['user_id'] = $user->id;
                $item['order_id'] = $order->id;
                $item['status'] = 2;
                $item['cost'] = $item['quantity'] * ($item['good']->sale_price ?? $item['good']->price);
                $item->save();
            }
            CustomerDeliveryAddress::updateOrCreate(['user_id' => $user->id, 'order_id' => $order->id], [
                'user_id' => $user->id,
                'order_id' => $order->id,
                'area' => UkrainianArea::where('Ref', $this->area)->first()?->DescriptionRu,
                'city' => $this->city,
                'postal_office' => $this->warehouse,
                'courier_address' => $this->toAddress
            ]);
            session()->forget('cart');
            Mail::to($this->email)->send(new OrderPlaced($order, $this->total));
            $cartService->updateCartSession();
            $this->emit('cartIconQuantity');
            $this->order = $order;
            $this->emit('alert', ['type' => 'success', 'message' => 'Здорово! Заказ оформлен!']);
        }
    }

    public function resetCities()
    {
        $this->cities = null;
        $this->city = null;
    }

    public function redirectToPay()
    {
        if ($this->counter)
            $this->counter--;

    }

    public function resetWarehouses()
    {
        $this->warehouses = null;
        $this->warehouse = null;
    }

    public function updated($propertyName)
    {

        if ($this->area) {
            $this->cities = UkrainianNovaPoshtaCity::where('Area', $this->area)->get();
        }
        if ($this->city) {
            $adr = new Address;
            $this->warehouses = $adr->getWarehouses($this->city)['result'];
        }
        if (Auth::guest() && $this->email) {
            if (!is_null(User::where('email', $this->email)->first())) {
                $this->currentCustomer = true;
            }
        }
        if ($this->shipToAddress) {
            $this->warehouses = null;
            $this->warehouse = null;
        } else {
            $this->toAddress = null;
        }
        if ($this->notUkraine) {
            $this->toAddress = 'Не Украина';
            $this->online = true;
            $this->card = false;
            $this->delivery = false;
        }
        $this->validateOnly($propertyName);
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
        return view('livewire.order-component');
    }
}
