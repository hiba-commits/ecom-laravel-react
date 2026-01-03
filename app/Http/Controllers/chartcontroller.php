<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\order;
use App\Models\quantity;
use App\Models\products;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\testemail;



class chartcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function invoice($id)
{
    
    $order = order::find($id);
 
    $lines = quantity::where('order_id', $id)->get();

    $total = 0;
    foreach ($lines as $line) {
        $total += $line->price * $line->qt;
    }

    return Pdf::loadView('pdf.invoice', [
        'order' => $order,
        'lines' => $lines,
        'total' => $total
    ])->download('invoice_order_'.$id.'.pdf');
}


    
    public function addtocart(Request $request)
    {  
       $id=$request->input('id');
       $quantity=$request->input('quantity');

       $cart=$request->session()->get('cart',array());
       $found = false;
       foreach ($cart as &$line) {
       if ($line[0] == $id) {
            
            $line[1] += $quantity;
            $found = true;
            break;
        }
    }


    if (!$found) {
        array_push($cart, [$id, $quantity]);
    }
    
       $request->session()->put('cart', $cart);
        return redirect('/prods');
        
    }

    public function showcart(Request $request)
    {
      $cart=$request->session()->get('cart',[]);
      return view('chart',['cart'=>$cart]);

    }

//     public function showcart(Request $request)
// {
//     $request->session()->forget('cart'); // Clear cart to remove mistakes
    
//     $cart = $request->session()->get('cart', []);
//     return view('chart', ['cart' => $cart]);
// }

    public function order(Request $request)
{
    
    $o = new order();
    $o->date = date('Y-m-d');
    // $o->user_id = $request->session()->get('login');
    $user = \App\Models\User::where('login', $request->session()->get('login'))->first();
    $o->user_id = $user->id;

    $o->save();

    
    $cart = $request->session()->get('cart');

    
    foreach ($cart as $line) {
        $q = new quantity();
        $q->order_id = $o->id;
        $q->product_id = $line[0]; 
        $q->qt = $line[1];         

        $prod = products::find($line[0]);
        $q->price = $prod->price;

        $q->save();
    }

    
    $request->session()->put('cart', []);


    $mailData = [
    'title' => 'Order Confirmation 😸🙌🏻',
    'body'  => 'Your order has been placed successfully.',
    'id'=>$o->id,
    'date'=>$o->date,
    'price'=>$q->qt,];

    Mail::to($user->email)->send(new testemail($mailData));


    
    // return redirect()->route('products');
    return redirect()->route('payment', ['orderId' => $o->id]);

}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
