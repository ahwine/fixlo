<?php

$dir = __DIR__ . '/resources/views/admin/service-centers/';
$controller = __DIR__ . '/app/Http/Controllers/Admin/ServiceCenterController.php';

// 1. Update Controller to pass $brands
$content = file_get_contents($controller);
if (strpos($content, 'use App\Models\Brand;') === false) {
    $content = preg_replace('/(namespace App\\\\Http\\\\Controllers\\\\Admin;)/', "$1\nuse App\\Models\\Brand;", $content);
}

$content = preg_replace(
    '/public function create\(\)\s*\{\s*return view\(\'admin\.service-centers\.create\'\);\s*\}/',
    "public function create()\n    {\n        \$brands = Brand::all();\n        return view('admin.service-centers.create', compact('brands'));\n    }",
    $content
);

$content = preg_replace(
    '/public function edit\(\$id\)\s*\{\s*\$item = [^;]+;\s*return view\(\'admin\.service-centers\.edit\', compact\(\'item\'\)\);\s*\}/s',
    "public function edit(\$id)\n    {\n        \$item = \\App\\Models\\ServiceCenter::findOrFail(\$id);\n        \$brands = Brand::all();\n        return view('admin.service-centers.edit', compact('item', 'brands'));\n    }",
    $content
);
file_put_contents($controller, $content);

// 2. Update Create View
$create = file_get_contents($dir . 'create.blade.php');
$additions = <<<HTML
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Brand (Required)</label>
        <select name="brand_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            <option value="">-- Pilih Brand --</option>
            @foreach(\$brands as \$brand)
                <option value="{{ \$brand->id }}" {{ old('brand_id') == \$brand->id ? 'selected' : '' }}>{{ \$brand->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Type (Required)</label>
        <select name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="official" {{ old('type') == 'official' ? 'selected' : '' }}>Official Service Center</option>
            <option value="authorized" {{ old('type') == 'authorized' ? 'selected' : '' }}>Authorized Service Provider</option>
        </select>
    </div>
</div>
HTML;
$create = preg_replace('/<div class="space-y-4">\s*/', "<div class=\"space-y-4\">\n            $additions\n", $create);
file_put_contents($dir . 'create.blade.php', $create);

// 3. Update Edit View
$edit = file_get_contents($dir . 'edit.blade.php');
$additionsEdit = <<<HTML
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Brand (Required)</label>
        <select name="brand_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            <option value="">-- Pilih Brand --</option>
            @foreach(\$brands as \$brand)
                <option value="{{ \$brand->id }}" {{ old('brand_id', \$item->brand_id) == \$brand->id ? 'selected' : '' }}>{{ \$brand->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Type (Required)</label>
        <select name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="official" {{ old('type', \$item->type) == 'official' ? 'selected' : '' }}>Official Service Center</option>
            <option value="authorized" {{ old('type', \$item->type) == 'authorized' ? 'selected' : '' }}>Authorized Service Provider</option>
        </select>
    </div>
</div>
HTML;
$edit = preg_replace('/<div class="space-y-4">\s*/', "<div class=\"space-y-4\">\n            $additionsEdit\n", $edit);
file_put_contents($dir . 'edit.blade.php', $edit);

echo "Fixed Service Centers Forms\n";

