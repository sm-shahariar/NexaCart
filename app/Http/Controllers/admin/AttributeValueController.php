<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AttributeValue;
use Illuminate\Support\Facades\DB;

class AttributeValueController extends Controller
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
            'attribute_id' => 'required|integer',
        ]);
        
        try{
            DB::beginTransaction();

            $attribute_value = AttributeValue::create([
                'name' => $request->name,
                'attribute_id' => $request->attribute_id,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Attribute value created successfully',
                'data' => $attribute_value,
            ]);

        }catch(\Throwable $th){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ]);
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

    
    public function update(Request $request, AttributeValue $attribute_value)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'attribute_id' => 'required|integer',
        ]);

        try{
            DB::beginTransaction();

            $attribute_value->update([
                'name' => $request->name,
                'attribute_id' => $request->attribute_id,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Attribute value updated successfully',
                'data' => $attribute_value,
            ]);
        }catch(\Throwable $th){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ]);
        }
    }

    
    public function destroy(AttributeValue $attribute_value)
    {
        try{
            $attribute_value->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Attribute value deleted successfully',
            ]);
        }catch(\Throwable $th){
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ]);
        }
    }
}
