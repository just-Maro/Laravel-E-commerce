<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class HomeController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $totalSales = Order::sum('total');
        $dailyIncome = Order::where('status', 'delivered')->whereDate('created_at', now()->toDateString())->sum('total');
        $expenses = Order::sum('total')*.30;
        return view('admin.home',compact('totalOrders','totalSales','dailyIncome','expenses'));
    }
}
