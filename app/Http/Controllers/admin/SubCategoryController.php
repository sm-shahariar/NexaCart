<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SubCategory;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subCategories = SubCategory::all();
        return view('admins.subCategory.index', compact('subCategories'));
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sub_categories',
            'slug' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

        try{

            DB::beginTransaction();

            $subCategory = SubCategory::create([
                'name' => $request->name,
                'slug' => $request->slug,
                'description' => $request->description,
                'category_id' => $request->category_id,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Sub Category Added Successfully',
                'data' => $subCategory
            ], 201);


        }catch(\Throwable $th){

            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request, SubCategory $subCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255,' .$subCategory->id,
            'slug' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer|exists:categories,id'
        ]);

        try{

            DB::beginTransaction();

            $subCategory->update([
                'name' => $request->name,
                'slug' => $request->slug,
                'description' => $request->description,
                'category_id' => $request->category_id
            ]);

            DB::commit();

            return response()->json([
                'status' => 'Success',
                'message' => 'Sub Category Updated Successfully',
                'data' => $subCategory
            ]);

        }catch(\Throwable $th){

            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }


    public function destroy(SubCategory $subCategory)
    {
        try{

            $subCategory->delete();

            return response()->json([
                'status' => true,
                'message' => 'Sub Category Deleted Successfully',
                'data' => $subCategory
            ]);

        }catch(\Throwable $th){

            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ]);
        }
    }


}
