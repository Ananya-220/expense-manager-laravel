<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        $categories = Category::where('user_id',$user->id)->get();

        return view('category', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view('category');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required' , 'string' , 'max:255'] ,
            'status' => ['required' , 'boolean']
        ]);

        Category::create([
            'user_id' => Auth::id() ,
            'name' => $validated['name'] ,
            'status' => $validated['status']
        ]);

        return redirect()->route('category.index')->with('success' , 'Category Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required' , 'string' , 'max:255'] ,
            'status' => ['required' , 'boolean']
        ]);

        $category->update($validated);

        return redirect()->route('category.index')->with('success' , 'Category Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('category.index')->with('success' , 'Category Deleted Successfully!');
    }
}
