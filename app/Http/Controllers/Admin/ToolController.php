<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(): View
    {
        $items = Tool::orderBy('name')->paginate(10);

        return view('admin.tools.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.tools.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = SlugGenerator::unique(Tool::class, $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image'] = MediaStorage::storeImage($request->file('image'), 'tools');
        }

        Tool::create($validated);

        return redirect()->route('admin.tools.index')->with('success', 'Perkakas berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $item = Tool::findOrFail($id);

        return view('admin.tools.edit', compact('item'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = Tool::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['name'];
        $validated['slug'] = SlugGenerator::unique(Tool::class, $slugSource, $item->id);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = MediaStorage::storeImage($request->file('image'), 'tools', $item->image);
        } else {
            unset($validated['image']);
        }

        $item->update($validated);

        return redirect()->route('admin.tools.index')->with('success', 'Perkakas berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = Tool::findOrFail($id);
        MediaStorage::delete($item->image);
        $item->delete();

        return back()->with('success', 'Perkakas berhasil dihapus.');
    }
}
