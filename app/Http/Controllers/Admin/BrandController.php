<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $items = Brand::withCount('devices')->orderBy('name')->paginate(10);

        return view('admin.brands.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.brands.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = SlugGenerator::unique(Brand::class, $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('logo')) {
            $validated['logo'] = MediaStorage::storeImage($request->file('logo'), 'brands');
        }

        Brand::create($validated);

        return redirect()->route('admin.brands.index')->with('success', 'Merek berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $item = Brand::findOrFail($id);

        return view('admin.brands.edit', compact('item'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = Brand::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['name'];
        $validated['slug'] = SlugGenerator::unique(Brand::class, $slugSource, $item->id);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $validated['logo'] = MediaStorage::storeImage($request->file('logo'), 'brands', $item->logo);
        } else {
            unset($validated['logo']);
        }

        $item->update($validated);

        return redirect()->route('admin.brands.index')->with('success', 'Merek berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = Brand::findOrFail($id);
        MediaStorage::delete($item->logo);
        $item->delete();

        return back()->with('success', 'Merek berhasil dihapus.');
    }
}
