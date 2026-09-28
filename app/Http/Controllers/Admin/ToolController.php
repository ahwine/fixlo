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