<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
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
            'user_id' => 'required|integer|exists:users,id',
            'product_id' => 'required|integer|exists:products,id',
            'product_variant_id' => 'required|integer|exists:product_variant,id',
            'qty' => 'required|integer|min:1',
        ]);

        try{
            DB::beginTransaction();

            $cart = Cart::create([
                'user_id' => $request->user_id,
                'product_id' => $request->product_id,
                'product_variant_id' => $request->product_variant_id,
                'qty' => $request->qty,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Cart added successfully',
                'data' => $cart
            ], 201);

        }catch(\Throwable $th){
            DB::rollback();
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

    
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'product_id' => 'required|integer|exists:products,id',
            'product_variant_id' => 'required|integer|exists:product_variant,id',
            'qty' => 'required|integer|min:1',
        ]);

        try{
            DB::beginTransaction();

            $cart->update([
                'user_id' => $request->user_id,
                'product_id' => $request->product_id,
                'product_variant_id' => $request->product_variant_id,
                'qty' => $request->qty,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Cart updated successfully',
                'data' => $cart,
            ], 201);

        }catch(\Throwable $th){
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    
    public function destroy(Cart $cart)
    {
        try{
            $cart->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Cart deleted successfully',
            ], 200);

        }catch(\Throwable $th){
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ], 500);
        }
    }
}
