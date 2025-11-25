<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\wishList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistsController extends Controller
{
    public function index()
    {
        $wishlistItems = Auth::user()->wishlists()->with('product')->get();
        $categories = Category::all();
        $total = 0;
        if (auth()->check()) {
            $carts = Cart::with('items.product')->where('user_id', auth()->user()->id)->first();
            if ($carts) {
                $total = $carts->items->sum(function ($item) {
                    return $item->price;
                });
            }
        }
        return view('customer.wishlist', compact('categories', 'total', 'wishlistItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:product,id'
        ]);

        $wishlistItem = wishList::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id
        ]);
        return back()->with('success', 'Product added successfully');
    }

    public function delete($productId)
    {
        $wishlistItem = wishList::where('user_id', Auth::id())->where('product_id', $productId)->first();
        if ($wishlistItem) {
            $wishlistItem->delete();
        }
        return back()->with('success', 'Product deleted successfully');
    }

    public function toggle(Request $request)
    {
        $wishlistItem = wishList::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($wishlistItem) {
            $wishlistItem->delete();
            $added = false;
        } else {
            wishList::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id
            ]);
            $added = true;
        }
        return back()->with('success', 'Product deleted successfully');
    }
}
