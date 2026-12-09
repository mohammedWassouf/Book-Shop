<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories=Category::all();
        return response()->json($categories,200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validated = $request->validate(['name' => 'required|string|min:2|max:255|unique:categories,name']);
        $category = Category::create($validated);
        return response()->json(['message'=>'Category created Successfully'],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string']);
        $category=Category::where('name',$validated['name'])->first();
        if(!$category){
            return response()->json(['Category Not Found'],404);
        }
        $category->delete();
        return response()->json(['message'=>'Category Deleted Successfully'],200);
    }
    // To Show The Books By Category 
    public function books_by_category(Request$request)
    {
    $validated=$request->validate(['name'=>['required','string','min:2','max:255']]);
    $category=Category::where('name',$validated['name'])->with('books')->first();
    if(!$category){
        return response()->json(['message'=>'Category Not Found'],404);
    }
    return response()->json(['category'=>$category->name,'books'=>$category->books],200);
    }
}
