<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function profile()
    {
        return view('site.customer.profile', ['customer' => Auth::user()]);
    }

    public function orders()
    {
        return view('site.customer.orders');
    }

    public function favorites()
    {

        $favorites = Auth::user()->favorites()->with('item')->paginate(9);
        return view('site.customer.favorites', compact('favorites'));
    }

    public function cart()
    {

        return view('site.customer.cart');
    }
}
