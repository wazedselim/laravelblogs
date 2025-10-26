<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with('children')
                    ->whereNull('parent_id')
                    ->get();
        return view('dashboard.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::whereNull('parent_id')->get();
        return view('dashboard.categories.create', [
            'categories' => $categories,
            'edit'       => null,
            'mode'       => 'create'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=> ['required','string','max:255'],
            'slug'=> ['required','string','max:255'],
            'parent_id'=> ['nullable','exists:categories,id'],
        ]);
        Category::create($data);
        return redirect()->route('categories.index')->with('success','Inserted Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $categories = Category::whereNull('parent_id')->get();
        return view('dashboard.categories.create', [
            'categories' => $categories,
            'edit' => $category,
            'mode'=> 'edit'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name'=> ['required','string',''],
            'slug'=> ['required','string',''],
            'parent_id'=> ['nullable','exists:categories,id'],
        ]);
        Category::where('id', $id)->update($data);
        return redirect()->route('categories.index')->with('success','Inserted Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Category::destroy($id);
        return redirect()->route('categories.index')->with('success','Deleted Successfully');
    }
}
