<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index(){
        $product = Product::firstOrFail();
        return view('customer.layouts.banner',compact('product','productId'));
    }
}
