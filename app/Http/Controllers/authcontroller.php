<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class authcontroller extends Controller
{   

    public function verif(Request $request)
    {   
        //First function no session

        // $login=$request->input('login');
        // $password=$request->input('pass');
        // $user=User::where('login',$login)->where('password',$password)->get();
        // if (count($user)==0)
        // {
        //    return " Incorrect User or Pass";
        // }
        // else
        // {
        //     return redirect()->Route('products');
        // }

        //Second function with Session

        $nb=user::where('login','=',$request->login)->where('password','=',md5($request->pass))->first();
        
        if ($nb) {
           //dd($nb);
            $request->session()->put('login',$nb->login);
            $request->session()->put('priv',$nb->priv);
            return redirect()->route('products');
            
        }
        else{
           return view('authview')->with(['msg'=>'Error authentication']);
        }
        
    }

    public function logout(Request $request)
    {
        $request->session()->forget('login');
        return view('authview');

    }

    public function showauth()
    {
        return view('authview'); 
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
