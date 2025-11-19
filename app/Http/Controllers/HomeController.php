<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stores = Store::with(['products'])->latest()->take(6)->get();
        $featuredProducts = Product::with(['store', 'category'])->latest()->take(8)->get();
        
        return view('home', compact('stores', 'featuredProducts'));
    }
}