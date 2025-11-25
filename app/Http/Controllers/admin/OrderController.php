<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')->get();
        return view('admin.orders.index', compact('orders'));
    }
    public function createOrder()
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        if (!$cart) {
            return redirect()->back()->with('error', 'No cart found');
        }
        try {
            DB::beginTransaction();
            $total = $cart->items->sum(fn($item) => $item->price);
            $order = Order::create([
                'user_id' => auth()->user()->id,
                'total' => $total
            ]);
            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price
                ]);
            }
            $cart->items()->delete();
            DB::commit();
            return redirect()->route('userHome')->with('success', 'Order placed successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to place order: ' . $e->getMessage());
        }
    }
}
