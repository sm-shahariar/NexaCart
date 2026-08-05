<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductController extends Controller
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_variant' => 'required|boolean',
            'sub_category_id' => 'required|integer|exists:sub_categories,id',
        ]);

        try{
            DB::beginTransaction();

            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'is_variant' => $request->is_variant,
                'sub_category_id' => $request->sub_category_id,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Product created successfully',
                'data' => $product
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

    
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max: 255 ',
            'description' => 'required|string',
            'is_variant' => 'required|boolean',
            'sub_category_id' => 'required|integer'
        ]);

        try{
            DB::beginTransaction();

            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'is_variant' => $request->is_variant,
                'sub_category_id' => $request->sub_category_id,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Product updated successfully',
                'data' => $product
            ],201);

        }catch(\Throwable $th){
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ],500);
        }
    }

    
    public function destroy(Product $product)
    {
        try{
            $product->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Product deleted successfully',
                'data' => $product
            ], 200);
        }catch(\Throwable $th){
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
