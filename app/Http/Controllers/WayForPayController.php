<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class WayForPayController extends Controller
{
    public function wayForPayCallback(Request $request)
    {
        return response(1,200);
    }

    public function payFormWayForPay(Request $request)
    {
//        dd((\GuzzleHttp\json_decode($request->data,true)));
        return Redirect::away('https://secure.wayforpay.com/pay')->withInput(\GuzzleHttp\json_decode($request->data, true));
    }


    public function wayForPayApprovedUrl(Request $request)
    {
        $string = $request->merchantAccount . ';' . $request->orderReference . ';' . $request->amount . ';' .
            $request->currency . ';' . $request->authCode . ';' . $request->cardPan . ';' .
            $request->transactionStatus . ';' . $request->reasonCode;
        $key = config('wayforpay.way_for_pay_key');
        $hash = hash_hmac("md5",$string,$key);
        return response()->json(['hash' => $hash,'req'=>$request->all()], 200);

    }

    public function wayForPayDeclinedUrl(Request $request)
    {
        $user = User::find(1);
        $user->update(['name' => 'Афанасий']);
        return response()->json(['req' => $request->all()], 200);
    }
}
