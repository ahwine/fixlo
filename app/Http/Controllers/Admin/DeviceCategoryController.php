<?php

namespace App\Http\Controllers\Admin;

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
        // Simple logic for testing
        DeviceCategory::create($request->all());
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
        $item->update($request->all());
        return redirect()->route('admin.categories.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        DeviceCategory::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin.categories.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DeviceCategory::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}
