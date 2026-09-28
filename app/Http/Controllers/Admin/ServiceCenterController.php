<?php

namespace App\Http\Controllers\Admin;
use App\Models\Brand;

use App\Http\Controllers\Controller;
use App\Models\ServiceCenter;
use Illuminate\Http\Request;

class ServiceCenterController extends Controller
{
    public function index()
    {
        $items = ServiceCenter::paginate(10);
        return view('admin.service-centers.index', compact('items'));
    }

    public function create()
    {
        $brands = Brand::all();
        return view('admin.service-centers.create', compact('brands'));
    }

    public function store(Request $request)
    {
        ServiceCenter::create($request->all());
        return redirect()->route('admin.service-centers.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = \App\Models\ServiceCenter::findOrFail($id);
        $brands = Brand::all();
        return view('admin.service-centers.edit', compact('item', 'brands'));
    }

    public function update(Request $request, $id)
    {
        $item = ServiceCenter::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.service-centers.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        ServiceCenter::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}