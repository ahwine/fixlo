<?php

$controllerFile = __DIR__ . '/app/Http/Controllers/Admin/DeviceController.php';
$content = file_get_contents($controllerFile);

// Import models if not present
if (strpos($content, 'use App\Models\Brand;') === false) {
    $content = preg_replace('/use App\\\\Models\\\\Device;/', "use App\\Models\\Device;\nuse App\\Models\\Brand;\nuse App\\Models\\DeviceCategory;", $content);
}

// Update create method
$content = preg_replace(
    '/public function create\(\)\s*\{\s*return view\(\'admin\.devices\.create\'\);\s*\}/',
    "public function create()\n    {\n        \$brands = Brand::all();\n        \$categories = DeviceCategory::all();\n        return view('admin.devices.create', compact('brands', 'categories'));\n    }",
    $content
);

// Update edit method
$content = preg_replace(
    '/public function edit\(\$id\)\s*\{\s*\$item = Device::findOrFail\(\$id\);\s*return view\(\'admin\.devices\.edit\', compact\(\'item\'\)\);\s*\}/',
    "public function edit(\$id)\n    {\n        \$item = Device::findOrFail(\$id);\n        \$brands = Brand::all();\n        \$categories = DeviceCategory::all();\n        return view('admin.devices.edit', compact('item', 'brands', 'categories'));\n    }",
    $content
);
file_put_contents($controllerFile, $content);

// Update create.blade.php
$createBlade = file_get_contents(__DIR__ . '/resources/views/admin/devices/create.blade.php');
$createBlade = preg_replace(
    '/<input type="number" name="brand_id".*?>/s',
    '<select name="brand_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Select Brand --</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old(\'brand_id\') == $brand->id ? \'selected\' : \'\' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>',
    $createBlade
);
$createBlade = preg_replace(
    '/<input type="number" name="device_category_id".*?>/s',
    '<select name="device_category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old(\'device_category_id\') == $category->id ? \'selected\' : \'\' }}>{{ $category->name }}</option>
                    @endforeach
                </select>',
    $createBlade
);
file_put_contents(__DIR__ . '/resources/views/admin/devices/create.blade.php', $createBlade);

// Update edit.blade.php
$editBlade = file_get_contents(__DIR__ . '/resources/views/admin/devices/edit.blade.php');
$editBlade = preg_replace(
    '/<input type="number" name="brand_id".*?>/s',
    '<select name="brand_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Select Brand --</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old(\'brand_id\', $item->brand_id) == $brand->id ? \'selected\' : \'\' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>',
    $editBlade
);
$editBlade = preg_replace(
    '/<input type="number" name="device_category_id".*?>/s',
    '<select name="device_category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old(\'device_category_id\', $item->device_category_id) == $category->id ? \'selected\' : \'\' }}>{{ $category->name }}</option>
                    @endforeach
                </select>',
    $editBlade
);
file_put_contents(__DIR__ . '/resources/views/admin/devices/edit.blade.php', $editBlade);

echo "Device forms updated with dropdowns.\n";
