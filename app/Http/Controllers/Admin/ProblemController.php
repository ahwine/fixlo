<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin.problems.create');
    }

    public function store(Request $request)
    {
        Problem::create($request->all());
        return redirect()->route('admin.problems.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = Problem::findOrFail($id);
        return view('admin.problems.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Problem::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.problems.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        Problem::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}