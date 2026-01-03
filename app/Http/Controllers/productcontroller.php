<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\products;
use App\Models\users;
use App\Models\categorymodel;
use Barryvdh\DomPDF\Facade\Pdf;


class productcontroller extends Controller
{
    
    public function index(Request $request)
    {
       // echo "test|";
        if (!$request->session()->get('login')){
            return view('authview');
        }
        $prods=products::all();
        
        if (($request->session()->get('priv'))=='us')
            return view('user')->with(['prods'=>$prods])->with(['login'=>$request->session()->get('login'), 'priv'=>$request->session()->get('priv')]);
        else
        
        //echo $request->session()->get('priv');
        return view('products.index')->with(['prods'=>$prods])->with(['login'=>$request->session()->get('login'), 'priv'=>$request->session()->get('priv')]);

    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats=categorymodel::all();
        return view('product.form')->with(['cats'=>$cats]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $prod=new products;
        $prod->name=$request->input('name');
        $prod->description=$request->input('description');
        $prod->price=$request->input('price');
        $prod->productionDate=$request->input('productionDate');
        $prod->type=$request->input('type');

        $request->validate(['picture'=>'required|image|mimes:png,gif,jpeg|max:500000']);
        $pictureName=uniqId().".".$request->picture->extension();
        $request->picture->move(public_path('pictures'),$pictureName);
        $prod->picture=$pictureName;

        //$prod->picture=$request->input('picture');
        $prod->catid=$request->input('category');
        $prod->save();
        return redirect()->Route('products');

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $prod=products::find($id);
        return view('product.show')->with(['prod'=>$prod]);
    }

    public function del($id)
    {
        $prod=products::find($id);
        $prod->delete();
        return redirect()->route('products');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $prod=products::find($id);
        $cats = categorymodel::all();
        return view('product.edit')->with(['prod'=>$prod,'cats' => $cats]);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        $id=$request->input('id');
        $prod=products::find($id);
        $prod->name=$request->input('name');
        $prod->description=$request->input('description');
        $prod->productionDate=$request->input('productionDate');
        $prod->type=$request->input('type');
        $prod->catid=$request->input('catid');
        $prod->picture=$request->input('picture');
       
        $prod->save();
        return redirect()->Route('products');
    }

   

    public function search(Request $request)
    {
        $criteria=$request->input('criteria');
        $prods=products::where('name','like',$criteria . '%')->get();
        return view('products.index')->with(['prods'=>$prods]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
