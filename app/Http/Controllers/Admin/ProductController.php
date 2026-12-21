<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Flavor;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('id', 'desc')->get();
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Товары' => null,
        ];
        
        return view('admin.products.index', compact('products', 'breadcrumbs'));
    }

    public function create()
    {
        $categories = Category::all();
        $flavors = Flavor::all();
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Товары' => route('admin.categories.index'),
            'Создать' => null,
        ];
        
        return view('admin.products.create', compact('categories', 'flavors', 'breadcrumbs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'country' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'material' => 'required|string|max:100',
            'flavors' => 'nullable|array',
            'flavors.*.intensity' => 'nullable|integer|min:0|max:100',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'required|image|max:2048',
        ]);

        $filename = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('image'), $filename);

        Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'country' => $request->country,
            'type' => $request->type,
            'material' => $request->material,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'description' => $request->description,
            'image' => $filename,
        ]);

        if ($request->has('flavors')) {
            foreach ($request->flavors as $flavorId => $data) {
                if (!empty($data['enabled'])) {
                    $product->flavors()->attach($flavorId, [
                        'intensity' => $data['intensity'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Товар создан');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $flavors = Flavor::all();
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Товары' => route('admin.categories.index'),
            'Редактировать' => null,
        ];
        
        return view('admin.products.edit', compact('product', 'categories', 'flavors', 'breadcrumbs'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'country' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'material' => 'required|string|max:100',
            'flavors' => 'nullable|array',
            'flavors.*.intensity' => 'nullable|integer|min:0|max:100',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'name', 'category_id', 'country', 'type', 'material',
            'price', 'stock_quantity', 'description'
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('image'), $filename);
            $data['image'] = $filename;
        }

        $product->update($data);

        $sync = [];
        if ($request->has('flavors')) {
            foreach ($request->flavors as $flavorId => $data) {
                if (!empty($data['enabled'])) {
                    $sync[$flavorId] = ['intensity' => $data['intensity'] ?? 0];
                }
            }
        }
        $product->flavors()->sync($sync);
        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Товар удалён');
    }
}