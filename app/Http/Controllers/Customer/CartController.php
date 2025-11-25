<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItems;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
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
        return view("customer.cart", compact("cart", "categories", "total"));
    }
    public function addToCart(Request $request, $id)
    {
        $cart = Cart::firstOrCreate(['user_id' => auth()->user()->id], ['price' => 0]);
        $product = Product::find($id);
        $item = $cart->items()->where('product_id', $product->id)->first();
        if ($item) {
            $item->update([
                'quantity' => $item->quantity + 1,
                'price' => $product->price * ($item->quantity + 1)
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price
            ]);
        }
        return back()->with('success', 'Successful Process');
    }

    public function delete($id)
    {
        $cartItem = CartItems::findOrFail($id)->delete();
        return redirect()->route('cart')->with('success', 'The CartItem deleted Successfully');
    }
}
