<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class   OrderController extends Controller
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
            'status' => 'required|string|in:1,2,3,4',
            'payment_method' => 'required|string|in:1,2',
        ]);

        try{
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => $request->user_id,
                'status' => $request->status,
                'payment_method' => $request->payment_method,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Order created successfully',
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
    
    public function update(Request $request, Order $order)
    {
         $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'status' => 'required|string|in:1,2,3,4',
            'payment_method' => 'required|string|in:1,2',
        ]);

        try{
            DB::beginTransaction();

            $order->update([
                'user_id' => $request->user_id,
                'status' => $request->status,
                'payment_method' => $request->payment_method,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Order updated successfully',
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

    
    public function destroy(Order $order)
    {
        try{
            $order->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Order deleted successfully'
            ], 200);
        }catch(\Throwable $th){
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
