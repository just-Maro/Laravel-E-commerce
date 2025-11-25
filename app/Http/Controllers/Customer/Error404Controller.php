<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class Error404Controller extends Controller
{
    public function index()
    {
        return view("errors.404",);
    }
}
