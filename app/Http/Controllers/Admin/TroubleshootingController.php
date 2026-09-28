<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str;

use App\Models\TroubleshootingFlow;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TroubleshootingController extends Controller
{
    public function index()
    {
        $items = TroubleshootingFlow::paginate(10);
        return view('admin.troubleshoot.index', compact('items'));
    }

    public function create()
    {
        return view('admin.troubleshoot.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($request->name ?? $request->title ?? uniqid());
        }
        TroubleshootingFlow::create($data);
        return redirect()->route('admin.troubleshoot.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = TroubleshootingFlow::findOrFail($id);
        return view('admin.troubleshoot.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = TroubleshootingFlow::findOrFail($id);
        $data = $request->all();
        if (empty($data['slug']) && ($request->filled('name') || $request->filled('title'))) {
            $data['slug'] = Str::slug($request->name ?? $request->title);
        }
        $item->update($data);
        return redirect()->route('admin.troubleshoot.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        TroubleshootingFlow::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}