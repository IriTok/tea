<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index() 
    {
        $latestProducts = Product::orderBy('id', 'desc')->take(2)->get();
        return view('home', compact('latestProducts'));
    }

    public function faq() {
        return view('faq');
    }

    public function catalog() {
        return view('catalog');
    }

    public function show(Request $request)
    {
        return view('product');
    }
}
