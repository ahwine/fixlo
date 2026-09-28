<?php

namespace App\Http\Controllers\Admin;

use App\Models\Device;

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
        return view('admin.devices.create');
    }

    public function store(Request $request)
    {
        Device::create($request->all());
        return redirect()->route('admin.devices.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = Device::findOrFail($id);
        return view('admin.devices.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Device::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.devices.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        Device::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}