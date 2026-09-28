<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $items = Tool::paginate(10);
        return view('admin.tools.index', compact('items'));
    }

    public function create()
    {
        return view('admin.tools.create');
    }

    public function store(Request $request)
    {
        // Simple logic for testing
        Tool::create($request->all());
        return redirect()->route('admin.tools.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = Tool::findOrFail($id);
        return view('admin.tools.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Tool::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.tools.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        Tool::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tools.create');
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
    public function show(Tool $tool)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin.tools.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tool $tool)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Tool::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}
