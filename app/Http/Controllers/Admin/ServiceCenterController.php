<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ServiceCenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceCenterController extends Controller
{
    public function index(): View
    {
        $items = ServiceCenter::with('brand')->orderBy('city')->paginate(10);

        return view('admin.service-centers.index', compact('items'));
    }

    public function create(): View
    {
        $brands = Brand::orderBy('name')->get();

        return view('admin.service-centers.create', compact('brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCenter($request);
        ServiceCenter::create($validated);

        return redirect()->route('admin.service-centers.index')->with('success', 'Service center berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $item = ServiceCenter::findOrFail($id);
        $brands = Brand::orderBy('name')->get();

        return view('admin.service-centers.edit', compact('item', 'brands'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = ServiceCenter::findOrFail($id);
        $validated = $this->validateCenter($request);
        $item->update($validated);

        return redirect()->route('admin.service-centers.index')->with('success', 'Service center berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        ServiceCenter::findOrFail($id)->delete();

        return back()->with('success', 'Service center berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCenter(Request $request): array
    {
        $validated = $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:official,authorized'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:120'],
            'province' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'opening_hours_text' => ['nullable', 'string', 'max:255'],
            'supported_services' => ['nullable', 'string'],
            'verification_source' => ['nullable', 'string', 'max:255'],
            'verified_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $hoursText = trim((string) ($validated['opening_hours_text'] ?? ''));
        $validated['opening_hours'] = $hoursText !== '' ? ['jadwal' => $hoursText] : null;
        unset($validated['opening_hours_text']);

        $validated['is_active'] = $request->boolean('is_active', true);

        return $validated;
    }
}
