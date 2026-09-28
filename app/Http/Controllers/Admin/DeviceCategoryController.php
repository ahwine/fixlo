<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str;

use App\Models\DeviceCategory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeviceCategoryController extends Controller
{
    public function index()
    {
        $items = DeviceCategory::paginate(10);
        return view('admin.categories.index', compact('items'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($request->name ?? $request->title ?? uniqid());
        }
        DeviceCategory::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = DeviceCategory::findOrFail($id);
        return view('admin.categories.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = DeviceCategory::findOrFail($id);
        $data = $request->all();
        if (empty($data['slug']) && ($request->filled('name') || $request->filled('title'))) {
            $data['slug'] = Str::slug($request->name ?? $request->title);
        }
        $item->update($data);
        return redirect()->route('admin.categories.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        DeviceCategory::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}