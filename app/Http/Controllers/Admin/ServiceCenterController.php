<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin.service-centers.create');
    }

    public function store(Request $request)
    {
        // Simple logic for testing
        ServiceCenter::create($request->all());
        return redirect()->route('admin.service-centers.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = ServiceCenter::findOrFail($id);
        return view('admin.service-centers.edit', compact('item'));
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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.service-centers.create');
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
    public function show(ServiceCenter $serviceCenter)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin.service-centers.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceCenter $serviceCenter)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        ServiceCenter::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}
