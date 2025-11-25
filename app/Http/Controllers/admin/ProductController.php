<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view("admin.products.index", compact("products"));
    }

    public function create()
    {
        $categories = Category::all();
        return view("admin.products.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|unique:Products',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:2048'
        ]);
        if ($request->hasFile('image')) {
            $validate['image'] = $request->file('image')->store('products', 'public');
        }
        Product::create($validate);
        return redirect()->route('product')->with('success', 'Product Created');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $total = 0;
        if (auth()->check()) {
            $carts = Cart::with('items.product')->where('user_id', auth()->user()->id)->first();
            if ($carts) {
                $total = $carts->items->sum(function ($item) {
                    return $item->price;
                });
            }
        }
        $categories = Category::all();
        return view('customer.showProduct', compact('product', 'categories','total'));
    }

    public function edit($id)
    {
        $categories = Category::all();
        $product = Product::find($id);
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $request->validate([
            'name' => 'required|unique:Products,name,' . $product->id,
            'description' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);
        $data = $request->only('name', 'description', 'price', 'quantity', 'category_id');

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return redirect()->route('product')->with('success', 'Product Updated');
    }

    public function delete($id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect()->route('product')->with('success', 'Product Deleted');
    }
}
