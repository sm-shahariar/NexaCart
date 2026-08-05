<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class ProductVariantController extends Controller
{
    
    public function index()
    {
        //
    }

    
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'price' => 'required|numeric:2|min:0|max:99999999.99',
            'qty' => 'required|integer|min:0',
            'discount' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try{
            DB::beginTransaction();

            $productVariant = ProductVariant::create([
                'product_id' => $request->product_id,
                'price' => $request->price,
                'qty' => $request->qty,
                'discount' => $request->discount,
                'images' => $request->images,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Product Variant created successfully',
                'data' => $productVariant,
            ], 201);

        }catch(\Throwable $th){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    
    public function show(string $id)
    {
        //
    }

    
    public function edit(string $id)
    {
        //
    }

    
    public function update(Request $request, ProductVariant $productVariant)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'price' => 'required|numeric|max:99999999.99|min:0',
            'qty' => 'required|integer|min:1',
            'discount' => 'nullable|integer|min:0',
            'images' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        try{
            DB::beginTransaction();

            $productVariant->update([
                'product_id' => $request->product_id,
                'price' => $request->price,
                'qty' => $request->qty,
                'discount' => $request->discount,
                'images' => $request->images
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Product variant updated successfully',
                'data' => $productVariant
            ]);

        }catch(\Throwable $th){
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    
    public function destroy(ProductVariant $productVariant)
    {
        try{
            $productVariant->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Product variant deleted successfully'
            ]);

        }catch(\Throwable $th){
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }
}
