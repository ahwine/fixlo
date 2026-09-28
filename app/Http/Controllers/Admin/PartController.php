<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index()
    {
        $items = Part::paginate(10);
        return view('admin.parts.index', compact('items'));
    }

    public function create()
    {
        return view('admin.parts.create');
    }

    public function store(Request $request)
    {
        // Simple logic for testing
        Part::create($request->all());
        return redirect()->route('admin.parts.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = Part::findOrFail($id);
        return view('admin.parts.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Part::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.parts.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        Part::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.parts.create');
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
    public function show(Part $part)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin.parts.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Part $part)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Part::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}
