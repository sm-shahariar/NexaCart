<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admins.category.index', compact('categories'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'slug' => 'required|string|max:255',
        ]);

        try{
            DB::beginTransaction();

            $category = Category::create([
                'name' => $request->name,
                'slug' => $request->slug,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'Success',
                'message' => 'Category created successfully',
                'category' => $category
            ], 201);

        }catch(\Throwable $th){
            DB::rollBack();

            return response()->json([
                'status' => 'Error',
                'message' => $th->getMessage()
            ], 500);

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


    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
            'slug' => 'required|string|max:255',
        ]);

        try{
            DB::beginTransaction();

            $category->update([
                'name' => $request->name,
                'slug' => $request->slug,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'Success',
                'message' => 'Category updated successfully',
                'category' => $category
            ], 200);
        }catch(\Throwable $th){
            DB::rollBack();

            return response()->json([
                'status' => 'Error',
                'message' => $th->getMessage()
            ], 500);
        }
    }


    public function destroy(Category $category)
    {
        try{
            DB::beginTransaction();

            $category->delete();

            DB::commit();

            return response()->json([
                'status' => 'Success',
                'message' => 'Category deleted successfully',
            ], 200);
        }catch(\Throwable $th){
            DB::rollBack();
            return response()->json([
                'status' => 'Error',
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
