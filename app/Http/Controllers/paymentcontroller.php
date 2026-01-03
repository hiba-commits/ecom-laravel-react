<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class paymentcontroller extends Controller
{
    public function index(Request $request)
{
    return view('payment', [
        'orderId' => $request->orderId
    ]);
}


}
