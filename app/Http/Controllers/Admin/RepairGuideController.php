<?php

namespace App\Http\Controllers\Admin;

use App\Models\RepairGuide;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RepairGuideController extends Controller
{
    public function index()
    {
        $items = RepairGuide::paginate(10);
        return view('admin.guides.index', compact('items'));
    }

    public function create()
    {
        return view('admin.guides.create');
    }

    public function store(Request $request)
    {
        RepairGuide::create($request->all());
        return redirect()->route('admin.guides.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = RepairGuide::findOrFail($id);
        return view('admin.guides.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = RepairGuide::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.guides.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        RepairGuide::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}