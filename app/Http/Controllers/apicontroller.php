<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\products;  
use App\Http\Resources\ProdResource;


class ApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     return ['products'=>ProdResource::collection(products::all())];
    // }

    public function index()
   {
    return [
        'products' => ProdResource::collection(
            products::with('category')->get()
        )
    ];}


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
        $validator = Validator::make($request->all(), [
    'name' => 'required|string|max:255',
    'description' => 'required|string|max:100',
    'price' => 'required|integer',
    'productionDate' => 'required|date',
    'type' => 'required|string|max:2',
    // 'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
    'file' => 'required|file|image|max:5120',
    'catid' => 'required|integer|exists:categories,id'
]);

if ($validator->fails()) {
    return response()->json([
        'errors' => $validator->errors()
    ], 422);
}

$validated = $validator->validated();


        $file = $request->file('file');
        $fileInfo = [
            'original_name' => $file->getClientOriginalName(),
            'extension' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'is_valid' => $file->isValid()
        ];
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $validated['picture'] = $fileName ;
        $file->move(public_path('pictures'), $fileName);
       
        // if ($validated->fails()) {
        //    return response()->json(['success' => false,'errors' => $validated->errors()], 422);}
       
        $product = products::create($validated);
        return response()->json($product);
        // return response()->json(['success' => true,'data' => $product], 201);
       
    }
       
       
   

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = products::find($id);
        return ['product'=> ProdResource::make($product)];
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
    // public function update(Request $request, string $id)
    // {
    //     $product=products::find($id);
    //     $product->update($request->all());
    //     return response()->json($product, 200);
    // }

    public function update(Request $request, $id)
{
    $product = products::find($id);

    if (!$product) {
        return response()->json([
            'message' => 'Product not found'
        ], 404);
    }

    // Update normal fields
    $product->name = $request->name ?? $product->name;
    $product->description = $request->description ?? $product->description;
    $product->price = $request->price ?? $product->price;
    $product->productionDate = $request->productionDate ?? $product->productionDate;
    $product->type = $request->type ?? $product->type;
    $product->catid = $request->catid ?? $product->catid;

    // ✅ IF a new file is sent
    if ($request->hasFile('file')) {

        // (optional) delete old picture
        if ($product->picture && file_exists(public_path('pictures/' . $product->picture))) {
            unlink(public_path('pictures/' . $product->picture));
        }

        // save new picture
        $file = $request->file('file');
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('pictures'), $fileName);

        $product->picture = $fileName;
    }

    $product->save();

    return response()->json($product);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = products::find($id);
        $product->delete();
        return response()->json(null);
    }
}