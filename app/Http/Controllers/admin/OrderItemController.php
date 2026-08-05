<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderItemController extends Controller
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
            'order_id' => 'required|integer|exists:orders,id',
            'product_id' => 'required|integer|exists:products,id',
            'product_variant_id' => 'nullable|integer|exists:product_variants,id',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'subtotal' => 'required|numeric|min:0|max:99999999.99',
        ]);

        try{
            DB::beginTransaction();

            $order = DB::table('order_items')->insert([
                'order_id' => $request->order_id,
                'product_id' => $request->product_id,
                'product_variant_id' => $request->product_variant_id,
                'qty' => $request->qty,
                'price' => $request->price,
                'subtotal' => $request->subtotal,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Order item created successfully',
                'data' => $order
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

    
    public function update(Request $request, OrderItem $orderItem)
    {
         $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'product_id' => 'required|integer|exists:products,id',
            'product_variant_id' => 'nullable|integer|exists:product_variant, id',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'subtotal' => 'required|numeric|min:0|max:99999999.99',
        ]);

        try {
            DB::beginTransaction();

            $orderItem->update([
                'order_id' => $request->order_id,
                'product_id' => $request->product_id,
                'product_variant_id' => $request->product_variant_id,
                'qty' => $request->qty,
                'price' => $request->price,
                'subtotal' => $request->subtotal,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Order item updated successfully',
                'data' => $orderItem
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    
    public function destroy(OrderItem $orderItem)
    {
        try {
            DB::beginTransaction();

            $orderItem->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Order item deleted successfully',
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
