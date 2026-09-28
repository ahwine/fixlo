<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str;

use App\Models\Device;
use App\Models\Brand;
use App\Models\DeviceCategory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $items = Device::paginate(10);
        return view('admin.devices.index', compact('items'));
    }

    public function create()
    {
        $brands = Brand::all();
        $categories = DeviceCategory::all();
        return view('admin.devices.create', compact('brands', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($request->name ?? $request->title ?? uniqid());
        }
        Device::create($data);
        return redirect()->route('admin.devices.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = \App\Models\Device::findOrFail($id);
        $brands = Brand::all();
        $categories = DeviceCategory::all();
        return view('admin.devices.edit', compact('item', 'brands', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $item = Device::findOrFail($id);
        $data = $request->all();
        if (empty($data['slug']) && ($request->filled('name') || $request->filled('title'))) {
            $data['slug'] = Str::slug($request->name ?? $request->title);
        }
        $item->update($data);
        return redirect()->route('admin.devices.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        Device::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}