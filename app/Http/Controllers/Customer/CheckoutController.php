<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.product')->where('user_id', auth()->user()->id)->first();
        $categories = Category::all();
        $total = 0;
        if ($cart) {
            $total = $cart->items->sum(function ($item) {
                return $item->price;
            });
        }
        return view("customer.checkout", compact("cart", "categories", "total"));
    }
}
