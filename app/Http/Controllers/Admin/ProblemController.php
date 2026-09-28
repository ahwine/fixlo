<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str;
use App\Models\DeviceCategory;

use App\Http\Controllers\Controller;
use App\Models\Problem;
use Illuminate\Http\Request;

class ProblemController extends Controller
{
    public function index()
    {
        $items = Problem::paginate(10);
        return view('admin.problems.index', compact('items'));
    }

    public function create()
    {
        $categories = DeviceCategory::all();
        return view('admin.problems.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($request->name ?? $request->title ?? uniqid());
        }
        Problem::create($data);
        return redirect()->route('admin.problems.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = \App\Models\Problem::findOrFail($id);
        $categories = DeviceCategory::all();
        return view('admin.problems.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $item = Problem::findOrFail($id);
        $data = $request->all();
        if (empty($data['slug']) && ($request->filled('name') || $request->filled('title'))) {
            $data['slug'] = Str::slug($request->name ?? $request->title);
        }
        $item->update($data);
        return redirect()->route('admin.problems.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        Problem::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}