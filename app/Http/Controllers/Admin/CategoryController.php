<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Категории' => null,
        ];

        return view('admin.categories.index', compact('categories', 'breadcrumbs'));
    }

    public function create()
    {
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Категории' => route('admin.categories.index'),
            'Создать' => null,
        ];
        
        return view('admin.categories.create', compact('breadcrumbs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Категория создана');
    }

    public function edit(Category $category)
    {
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Категории' => route('admin.categories.index'),
            'Редактировать' => null,
        ];
        
        return view('admin.categories.edit', compact('category', 'breadcrumbs'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Категория обновлена');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Категория удалена');
    }
}