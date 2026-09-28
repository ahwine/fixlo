<?php

$resources = [
    'categories' => ['model' => 'DeviceCategory', 'controller' => 'DeviceCategoryController', 'title' => 'Categories', 'fields' => [
        ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
    ]],
    'brands' => ['model' => 'Brand', 'controller' => 'BrandController', 'title' => 'Brands', 'fields' => [
        ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ]],
    'devices' => ['model' => 'Device', 'controller' => 'DeviceController', 'title' => 'Devices', 'fields' => [
        ['name' => 'name', 'label' => 'Device Name', 'type' => 'text'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ['name' => 'brand_id', 'label' => 'Brand ID', 'type' => 'number'],
        ['name' => 'device_category_id', 'label' => 'Category ID', 'type' => 'number'],
        ['name' => 'model_number', 'label' => 'Model Number', 'type' => 'text'],
        ['name' => 'release_year', 'label' => 'Release Year', 'type' => 'number'],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
    ]],
    'problems' => ['model' => 'Problem', 'controller' => 'ProblemController', 'title' => 'Problems', 'fields' => [
        ['name' => 'name', 'label' => 'Problem Name', 'type' => 'text'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ['name' => 'device_category_id', 'label' => 'Category ID', 'type' => 'number'],
        ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea'],
    ]],
    'guides' => ['model' => 'RepairGuide', 'controller' => 'RepairGuideController', 'title' => 'Repair Guides', 'fields' => [
        ['name' => 'title', 'label' => 'Guide Title', 'type' => 'text'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ['name' => 'device_id', 'label' => 'Device ID', 'type' => 'number'],
        ['name' => 'difficulty', 'label' => 'Difficulty', 'type' => 'text'],
        ['name' => 'time_required', 'label' => 'Time Required', 'type' => 'text'],
        ['name' => 'introduction', 'label' => 'Introduction', 'type' => 'textarea'],
    ]],
    'troubleshoot' => ['model' => 'TroubleshootingFlow', 'controller' => 'TroubleshootingController', 'title' => 'Troubleshooting', 'fields' => [
        ['name' => 'name', 'label' => 'Flow Name', 'type' => 'text'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
    ]],
    'tools' => ['model' => 'Tool', 'controller' => 'ToolController', 'title' => 'Tools', 'fields' => [
        ['name' => 'name', 'label' => 'Tool Name', 'type' => 'text'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
    ]],
    'parts' => ['model' => 'Part', 'controller' => 'PartController', 'title' => 'Parts', 'fields' => [
        ['name' => 'name', 'label' => 'Part Name', 'type' => 'text'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
    ]],
    'service-centers' => ['model' => 'ServiceCenter', 'controller' => 'ServiceCenterController', 'title' => 'Service Centers', 'fields' => [
        ['name' => 'name', 'label' => 'Center Name', 'type' => 'text'],
        ['name' => 'address', 'label' => 'Address', 'type' => 'textarea'],
        ['name' => 'city', 'label' => 'City', 'type' => 'text'],
        ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
    ]],
    'users' => ['model' => 'User', 'controller' => 'UserController', 'title' => 'Users', 'fields' => [
        ['name' => 'name', 'label' => 'Full Name', 'type' => 'text'],
        ['name' => 'email', 'label' => 'Email Address', 'type' => 'email'],
        ['name' => 'role', 'label' => 'Role (admin/user)', 'type' => 'text'],
    ]],
];

foreach ($resources as $folder => $config) {
    $model = $config['model'];
    $controller = $config['controller'];
    $title = $config['title'];
    $fields = $config['fields'];
    
    // 1. UPDATE CONTROLLER
    $file = __DIR__ . '/app/Http/Controllers/Admin/' . $controller . '.php';
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Ensure Model is imported
        if (strpos($content, "use App\Models\\$model;") === false) {
            $content = preg_replace('/(namespace App\\\\Http\\\\Controllers\\\\Admin;)/', "$1\n\nuse App\\Models\\$model;", $content);
        }

        // Replace complete class body
        $classBody = <<<PHP
{
    public function index()
    {
        \$items = $model::paginate(10);
        return view('admin.$folder.index', compact('items'));
    }

    public function create()
    {
        return view('admin.$folder.create');
    }

    public function store(Request \$request)
    {
        // Simple logic for testing
        $model::create(\$request->all());
        return redirect()->route('admin.$folder.index')->with('success', 'Created successfully.');
    }

    public function show(\$id)
    {
        //
    }

    public function edit(\$id)
    {
        \$item = $model::findOrFail(\$id);
        return view('admin.$folder.edit', compact('item'));
    }

    public function update(Request \$request, \$id)
    {
        \$item = $model::findOrFail(\$id);
        \$item->update(\$request->all());
        return redirect()->route('admin.$folder.index')->with('success', 'Updated successfully.');
    }

    public function destroy(\$id)
    {
        $model::findOrFail(\$id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}
PHP;
        $content = preg_replace('/class\s+'.$controller.'\s+extends\s+Controller\s*\{.*?\}/s', "class $controller extends Controller\n$classBody", $content);
        file_put_contents($file, $content);
        echo "Updated $controller\n";
    }

    // 2. BUILD CREATE FORM
    $createHtml = "@extends('layouts.admin')\n@section('title', 'Create $title - Admin')\n@section('content')\n";
    $createHtml .= "<div class=\"mb-6 flex items-center justify-between\">\n";
    $createHtml .= "    <h1 class=\"text-2xl font-bold text-gray-900\">Create $title</h1>\n";
    $createHtml .= "    <a href=\"{{ route('admin.$folder.index') }}\" class=\"text-sm text-gray-500 hover:text-blue-600\">Back to list</a>\n";
    $createHtml .= "</div>\n";
    $createHtml .= "<div class=\"bg-white rounded-xl shadow-sm border border-gray-200 p-6\">\n";
    $createHtml .= "    <form action=\"{{ route('admin.$folder.store') }}\" method=\"POST\">\n";
    $createHtml .= "        @csrf\n";
    $createHtml .= "        <div class=\"space-y-4\">\n";
    
    foreach ($fields as $field) {
        $createHtml .= "            <div>\n";
        $createHtml .= "                <label class=\"block text-sm font-medium text-gray-700\">{$field['label']}</label>\n";
        if ($field['type'] === 'textarea') {
            $createHtml .= "                <textarea name=\"{$field['name']}\" class=\"mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500\" rows=\"3\">{{ old('{$field['name']}') }}</textarea>\n";
        } else {
            $createHtml .= "                <input type=\"{$field['type']}\" name=\"{$field['name']}\" value=\"{{ old('{$field['name']}') }}\" class=\"mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500\">\n";
        }
        $createHtml .= "            </div>\n";
    }
    
    $createHtml .= "            <div class=\"pt-4\">\n";
    $createHtml .= "                <button type=\"submit\" class=\"px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700\">Save $title</button>\n";
    $createHtml .= "            </div>\n";
    $createHtml .= "        </div>\n";
    $createHtml .= "    </form>\n";
    $createHtml .= "</div>\n";
    $createHtml .= "@endsection\n";
    file_put_contents(__DIR__ . "/resources/views/admin/$folder/create.blade.php", $createHtml);

    // 3. BUILD EDIT FORM
    $editHtml = "@extends('layouts.admin')\n@section('title', 'Edit $title - Admin')\n@section('content')\n";
    $editHtml .= "<div class=\"mb-6 flex items-center justify-between\">\n";
    $editHtml .= "    <h1 class=\"text-2xl font-bold text-gray-900\">Edit $title</h1>\n";
    $editHtml .= "    <a href=\"{{ route('admin.$folder.index') }}\" class=\"text-sm text-gray-500 hover:text-blue-600\">Back to list</a>\n";
    $editHtml .= "</div>\n";
    $editHtml .= "<div class=\"bg-white rounded-xl shadow-sm border border-gray-200 p-6\">\n";
    $editHtml .= "    <form action=\"{{ route('admin.$folder.update', \$item->id) }}\" method=\"POST\">\n";
    $editHtml .= "        @csrf\n";
    $editHtml .= "        @method('PUT')\n";
    $editHtml .= "        <div class=\"space-y-4\">\n";
    
    foreach ($fields as $field) {
        $editHtml .= "            <div>\n";
        $editHtml .= "                <label class=\"block text-sm font-medium text-gray-700\">{$field['label']}</label>\n";
        if ($field['type'] === 'textarea') {
            $editHtml .= "                <textarea name=\"{$field['name']}\" class=\"mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500\" rows=\"3\">{{ old('{$field['name']}', \$item->{$field['name']}) }}</textarea>\n";
        } else {
            $editHtml .= "                <input type=\"{$field['type']}\" name=\"{$field['name']}\" value=\"{{ old('{$field['name']}', \$item->{$field['name']}) }}\" class=\"mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500\">\n";
        }
        $editHtml .= "            </div>\n";
    }
    
    $editHtml .= "            <div class=\"pt-4\">\n";
    $editHtml .= "                <button type=\"submit\" class=\"px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700\">Update $title</button>\n";
    $editHtml .= "            </div>\n";
    $editHtml .= "        </div>\n";
    $editHtml .= "    </form>\n";
    $editHtml .= "</div>\n";
    $editHtml .= "@endsection\n";
    file_put_contents(__DIR__ . "/resources/views/admin/$folder/edit.blade.php", $editHtml);
}

echo "CRUD logic completed!\n";
