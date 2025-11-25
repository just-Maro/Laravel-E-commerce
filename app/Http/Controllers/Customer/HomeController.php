<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $searchTerm = $request->search ?? null;
        $query = Product::query();
        if($request->filled('search')){
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('category', function($categoryQuery) use ($searchTerm) {
                      $categoryQuery->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        if($request->filled('category_id') && $request->category_id != ''){
            $query->where('category_id', $request->category_id);
        }
        $products = $query->get();
        $categories = Category::all();
        $total = 0;
        $carts = null;
        if (auth()->check()) {
            $carts = Cart::with('items.product')->where('user_id', auth()->user()->id)->first();
            if ($carts) {
                $total = $carts->items->sum(function ($item) {
                    return $item->price;
                });
            }
        }
        return view("customer.index", compact("products", "categories","total", "searchTerm"));
    }
}
