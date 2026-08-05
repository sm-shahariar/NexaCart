<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttributeController extends Controller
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
            'name' => 'required|string|max:255|unique:attributes',
        ]);

        try{
            DB::beginTransaction();

            $attribute = Attribute::create([
                'name' => $request->name,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Attribute created successfully',
                'attribute' => $attribute,
            ], 201);

        }catch(\Throwable $th){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Attribute creation failed',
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

    public function update(Request $request, Attribute $attribute)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:attributes,name,' . $attribute->id,
        ]);

        try{
            DB::beginTransaction();

            $attribute->update([
                'name' => $request->name,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Attribute updated successfully',
                'attribute' => $attribute,
            ], 200);

        }catch(\Throwable $th){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
        ]);
        }
    }

    
    public function destroy(Attribute $attribute)
    {
        try{
            $attribute->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Attribute deleted successfully',
            ], 200);

        }catch(\Throwable $th){
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ], 500);
        }
    }
}
