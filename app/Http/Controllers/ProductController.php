<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

//    public function indexss (Request $request){
//        $product = product::query();

//        if (!empty($request->from_date) && !empty($request->to_date)){
//               $product->wherebetween('created_at', [
//                     $request->from_date . ' 00:00:00',
//                     $request->to_date  . ' 23:59:59'
//               ]);
//        }

//         if()

//    }



    public function index(Request $request)
    {
        $products = product::query();

        if (!empty($request->from_date) && !empty($request->to_date)) {
        $products->whereBetween('created_at', [
            $request->from_date . ' 00:00:00',
            $request->to_date   . ' 23:59:59'
        ]);
    }

        if($request->filled('status')){
            $products->where('status', $request->status);
        }

        $products = $products->orderBy('id', 'desc')->paginate(10)->withquerystring();

        if($request->ajax()){
            return view('products.partials.table', compact('products'))->render();
        }

        return view('products.index', compact('products'));

    }

public function store(Request $request)
{
    try {
        $request->validate([
            'name'   => 'required|string|max:255',
            'price'  => 'required|numeric',
            'status' => 'required'
        ]);

        Product::create([
            'name'   => $request->name,
            'price'  => $request->price,
            'status' => $request->status
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product added successfully'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        //
    }
}
