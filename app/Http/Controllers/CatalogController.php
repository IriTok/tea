<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Flavor;

class CatalogController extends Controller
{
    public function index() 
    {
        $latestProducts = Product::orderBy('id', 'desc')->take(2)->get();
        $cart = session()->get('cart', []);
        return view('home', compact('latestProducts', 'cart'));
    }

    public function faq() {
        $breadcrumbs = [
            'Главная' => route('home'),
            'Оплата и доставка' => null,
        ];
        return view('faq', compact('breadcrumbs'));
    }

    public function catalog(Request $request) {
        $query = Product::query();

        if ($request->filled('country')) {
            $query->whereIn('country', (array) $request->country);
        }

        if ($request->filled('type')) {
            $query->whereIn('type', (array) $request->type);
        }

        if ($request->filled('material')) {
            $query->whereIn('material', (array) $request->material);
        }

        if ($request->filled('flavors')) {
            $query->whereHas('flavors', function ($a) use ($request) {
                $a->whereIn('flavors.id', (array) $request->flavors);
            });
        }

        $products = $query->get();
        
        $countries = Product::query()->distinct()->pluck('country');
        $types = Product::query()->distinct()->pluck('type');
        $materials = Product::query()->distinct()->pluck('material');
        $flavors = Flavor::query()->pluck('name', 'id');

        $cart = session()->get('cart', []);
        $breadcrumbs = [
            'Главная' => route('home'),
            'Каталог' => null,
        ];
        return view('catalog', compact('products', 'countries', 'types', 'materials', 'flavors', 'cart', 'breadcrumbs'));
    }

    public function show($slug)
    {

    $product = Product::with('flavors')->where('slug', $slug)->firstOrFail();
    $cart = session()->get('cart', []);
    $breadcrumbs = [
        'Главная' => route('home'),
        'Каталог' => route('catalog'),
        $product->name => null,
    ];

    return view('product', compact('product', 'cart', 'breadcrumbs'));
}
}