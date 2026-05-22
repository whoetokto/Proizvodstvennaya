<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MerchController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->get();

        return view('merch.index', compact('products'));
    }
}