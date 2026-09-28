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
        // Simple logic for testing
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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.problems.create');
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
    public function show(Problem $problem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin.problems.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Problem $problem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Problem::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}
