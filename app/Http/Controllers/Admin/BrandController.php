<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str;

use App\Models\Brand;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $items = Brand::paginate(10);
        return view('admin.brands.index', compact('items'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($request->name ?? $request->title ?? uniqid());
        }
        Brand::create($data);
        return redirect()->route('admin.brands.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = Brand::findOrFail($id);
        return view('admin.brands.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Brand::findOrFail($id);
        $data = $request->all();
        if (empty($data['slug']) && ($request->filled('name') || $request->filled('title'))) {
            $data['slug'] = Str::slug($request->name ?? $request->title);
        }
        $item->update($data);
        return redirect()->route('admin.brands.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        Brand::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}