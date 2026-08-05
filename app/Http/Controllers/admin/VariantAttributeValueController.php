<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\VariantAttributeValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VariantAttributeValueController extends Controller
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
            'product_variant_id' => 'required|integer|exists:product_variants,id',
            'attribute_value_id' => 'required|integer|exists:attribute_values,id',
        ]);

        try{
            DB::beginTransaction();

            $variant_attribute_value = DB::table('variant_attribute_values')->insert([
                'product_variant_id' => $request->product_variant_id,
                'attribute_value_id' => $request->attribute_value_id,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Variant attribute value created successfully',
                'data' => $variant_attribute_value
            ], 201);

        }catch(\Throwable $th){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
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

    
    public function update(Request $request, VariantAttributeValue $variantAttributeValue)
    {
        $request->validate([
            'product_variant_id' => 'required|integer|exists:product_variant_id,id',
            'attribute_value_id' => 'required|integer|exists:attribute_values,id'
        ]);

        try{
            DB::beginTransaction();

            $variantAttributeValue->update([
                'product_variant_id' => $request->product_variant_id,
                'attribute_value_id' => $request->attribute_value_id,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Variant attribute value updated successfully',
                'data' => $variantAttributeValue
            ], 201);

        }catch(\Throwable $th){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    
    public function destroy(VariantAttributeValue $variantAttributeValue)
    {
        try{
            $variantAttributeValue->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Variant attribute value deleted successfully'
            ], 200);
        }catch(\Throwable $th){
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }
}
