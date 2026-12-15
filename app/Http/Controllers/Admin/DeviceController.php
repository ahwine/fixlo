<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\Problem;
use App\Models\RepairabilityScore;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function index(): View
    {
        $items = Device::with(['brand', 'category', 'repairabilityScores'])
            ->withCount(['repairGuides', 'problems'])
            ->latest('id')
            ->paginate(15);

        return view('admin.devices.index', compact('items'));
    }

    public function create(): View
    {
        $brands = Brand::orderBy('name')->get();
        $categories = DeviceCategory::orderBy('name')->get();

        return view('admin.devices.create', compact('brands', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_category_id' => ['required', 'exists:device_categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'series' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'model_number' => ['nullable', 'string', 'max:100'],
            'release_year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'description' => ['nullable', 'string'],
            'specifications_text' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $seriesTrimmed = trim((string) ($validated['series'] ?? ''));
        $validated['series'] = $seriesTrimmed !== '' ? $seriesTrimmed : null;
        $validated['series_slug'] = $validated['series'] ? Str::slug($validated['series']) : null;
        $validated['slug'] = SlugGenerator::unique(Device::class, $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['specifications'] = $this->parseSpecifications($request->input('specifications_text'));
        unset($validated['specifications_text']);

        if ($request->hasFile('image')) {
            $validated['image'] = MediaStorage::storeImage($request->file('image'), 'devices');
        }

        $device = Device::create($validated);

        return redirect()->route('admin.devices.edit', $device->id)->with('success', 'Perangkat berhasil ditambahkan. Kamu bisa melengkapi skor kemudahan servis dan masalah umum di bawah.');
    }

    public function edit(int $id): View
    {
        $item = Device::with(['repairabilityScores', 'problems'])->findOrFail($id);
        $brands = Brand::orderBy('name')->get();
        $categories = DeviceCategory::orderBy('name')->get();
        $problems = Problem::orderBy('name')->get();

        return view('admin.devices.edit', compact('item', 'brands', 'categories', 'problems'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = Device::findOrFail($id);

        $validated = $request->validate([
            'device_category_id' => ['required', 'exists:device_categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'series' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'model_number' => ['nullable', 'string', 'max:100'],
            'release_year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'description' => ['nullable', 'string'],
            'specifications_text' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $seriesTrimmed = trim((string) ($validated['series'] ?? ''));
        $validated['series'] = $seriesTrimmed !== '' ? $seriesTrimmed : null;
        $validated['series_slug'] = $validated['series'] ? Str::slug($validated['series']) : null;
        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['name'];
        $validated['slug'] = SlugGenerator::unique(Device::class, $slugSource, $item->id);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['specifications'] = $this->parseSpecifications($request->input('specifications_text'));
        unset($validated['specifications_text']);

        if ($request->hasFile('image')) {
            $validated['image'] = MediaStorage::storeImage($request->file('image'), 'devices', $item->image);
        } else {
            unset($validated['image']);
        }

        $item->update($validated);

        return redirect()->route('admin.devices.edit', $item->id)->with('success', 'Perangkat berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = Device::findOrFail($id);
        MediaStorage::delete($item->image);
        $item->delete();

        return back()->with('success', 'Perangkat berhasil dihapus.');
    }

    public function storeScore(Request $request, int $id): RedirectResponse
    {
        $device = Device::findOrFail($id);

        $validated = $request->validate([
            'component_name' => ['required', 'string', 'max:120'],
            'score' => ['required', 'numeric', 'min:0', 'max:10'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $device->repairabilityScores()->create($validated);

        return back()->with('success', 'Skor kemudahan servis komponen berhasil ditambahkan.');
    }

    public function destroyScore(int $id, int $scoreId): RedirectResponse
    {
        RepairabilityScore::where('device_id', $id)->findOrFail($scoreId)->delete();

        return back()->with('success', 'Skor komponen berhasil dihapus.');
    }

    public function syncProblems(Request $request, int $id): RedirectResponse
    {
        $device = Device::findOrFail($id);

        $validated = $request->validate([
            'problem_ids' => ['nullable', 'array'],
            'problem_ids.*' => ['exists:problems,id'],
        ]);

        $device->problems()->sync($validated['problem_ids'] ?? []);

        return back()->with('success', 'Daftar masalah umum perangkat berhasil diperbarui.');
    }

    /**
     * Parse "Key: Value" lines into a clean associative array.
     *
     * @return array<string, string>|null
     */
    private function parseSpecifications(?string $raw): ?array
    {
        if (empty(trim((string) $raw))) {
            return null;
        }

        $specs = [];
        foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
            $line = trim($line);
            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }
            [$key, $val] = explode(':', $line, 2);
            $key = trim($key);
            $val = trim($val);
            if ($key !== '' && $val !== '') {
                $specs[$key] = $val;
            }
        }

        return $specs === [] ? null : $specs;
    }
}
