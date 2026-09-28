<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str;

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
        $data = $request->all();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($request->name ?? $request->title ?? uniqid());
        }
        Part::create($data);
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
        $data = $request->all();
        if (empty($data['slug']) && ($request->filled('name') || $request->filled('title'))) {
            $data['slug'] = Str::slug($request->name ?? $request->title);
        }
        $item->update($data);
        return redirect()->route('admin.parts.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        Part::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}