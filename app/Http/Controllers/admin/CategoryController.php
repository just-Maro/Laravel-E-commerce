<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(10);
        return view("admin.categories.index", compact("categories"));
    }

    public function create()
    {
        return view("admin.categories.create");
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:Categories']);
        Category::create($request->all());
        return redirect()->route('category')->with('success', 'Category Created');
    }

    public function edit($id)
    {
        $category = Category::find($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        $request->validate(['name' => 'required|unique:Categories,name,' . $category->id]);
        $category->name = $request->name;
        $category->save();
        // or i can replace the last two steps with {$category::update($request->all());} there si two options
        return redirect()->route('category')->with('success', 'Category Updated');
    }

    public function delete($id)
    {
        $category = Category::find($id);
        $category->delete();
        return redirect()->route('category')->with('success', 'Category Deleted');
    }
}
