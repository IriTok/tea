<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flavor;
use Illuminate\Http\Request;

class FlavorController extends Controller
{
    public function index()
    {
        $flavors = Flavor::all();
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Вкусы' => null,
        ];
        
        return view('admin.flavors.index', compact('flavors', 'breadcrumbs'));
    }

    public function create()
    {
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Вкусы' => route('admin.categories.index'),
            'Создать' => null,
        ];
        
        return view('admin.flavors.create', compact('breadcrumbs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        Flavor::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.flavors.index')->with('success', 'Вкус создан');
    }

    public function edit(Flavor $flavor)
    {
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Вкусы' => route('admin.categories.index'),
            'Редактировать' => null,
        ];
        
        return view('admin.flavors.edit', compact('flavor', 'breadcrumbs'));
    }

    public function update(Request $request, Flavor $flavor)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $flavor->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.flavors.index')->with('success', 'Вкус обновлён');
    }

    public function destroy(Flavor $flavor)
    {
        $flavor->delete();
        return redirect()->route('admin.flavors.index')->with('success', 'Вкус удалён');
    }
}