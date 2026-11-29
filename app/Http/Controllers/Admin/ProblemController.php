<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceCategory;
use App\Models\Problem;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProblemController extends Controller
{
    public function index(): View
    {
        $items = Problem::with('category')->orderBy('name')->paginate(10);

        return view('admin.problems.index', compact('items'));
    }

    public function create(): View
    {
        $categories = DeviceCategory::orderBy('name')->get();

        return view('admin.problems.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_category_id' => ['nullable', 'exists:device_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'severity_default' => ['nullable', 'in:low,medium,high'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = SlugGenerator::unique(Problem::class, $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        Problem::create($validated);

        return redirect()->route('admin.problems.index')->with('success', 'Masalah perangkat berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $item = Problem::findOrFail($id);
        $categories = DeviceCategory::orderBy('name')->get();

        return view('admin.problems.edit', compact('item', 'categories'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = Problem::findOrFail($id);

        $validated = $request->validate([
            'device_category_id' => ['nullable', 'exists:device_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'severity_default' => ['nullable', 'in:low,medium,high'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['name'];
        $validated['slug'] = SlugGenerator::unique(Problem::class, $slugSource, $item->id);
        $validated['is_active'] = $request->boolean('is_active');

        $item->update($validated);

        return redirect()->route('admin.problems.index')->with('success', 'Masalah perangkat berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Problem::findOrFail($id)->delete();

        return back()->with('success', 'Masalah perangkat berhasil dihapus.');
    }
}
