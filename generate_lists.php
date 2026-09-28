<?php

$resources = [
    'categories' => ['model' => 'DeviceCategory', 'controller' => 'DeviceCategoryController', 'title' => 'Categories', 'columns' => ['name' => 'Name', 'slug' => 'Slug']],
    'brands' => ['model' => 'Brand', 'controller' => 'BrandController', 'title' => 'Brands', 'columns' => ['name' => 'Name', 'slug' => 'Slug']],
    'devices' => ['model' => 'Device', 'controller' => 'DeviceController', 'title' => 'Devices', 'columns' => ['name' => 'Name', 'model_number' => 'Model Number']],
    'problems' => ['model' => 'Problem', 'controller' => 'ProblemController', 'title' => 'Problems', 'columns' => ['name' => 'Name']],
    'guides' => ['model' => 'RepairGuide', 'controller' => 'RepairGuideController', 'title' => 'Repair Guides', 'columns' => ['title' => 'Title', 'difficulty' => 'Difficulty']],
    'troubleshoot' => ['model' => 'TroubleshootingFlow', 'controller' => 'TroubleshootingController', 'title' => 'Troubleshooting', 'columns' => ['name' => 'Name']],
    'tools' => ['model' => 'Tool', 'controller' => 'ToolController', 'title' => 'Tools', 'columns' => ['name' => 'Name']],
    'parts' => ['model' => 'Part', 'controller' => 'PartController', 'title' => 'Parts', 'columns' => ['name' => 'Name']],
    'service-centers' => ['model' => 'ServiceCenter', 'controller' => 'ServiceCenterController', 'title' => 'Service Centers', 'columns' => ['name' => 'Name', 'city' => 'City']],
    'users' => ['model' => 'User', 'controller' => 'UserController', 'title' => 'Users', 'columns' => ['name' => 'Name', 'email' => 'Email', 'role' => 'Role']],
];

foreach ($resources as $folder => $config) {
    $model = $config['model'];
    $controller = $config['controller'];
    $title = $config['title'];
    $columns = $config['columns'];
    
    // 1. UPDATE CONTROLLER
    $file = __DIR__ . '/app/Http/Controllers/Admin/' . $controller . '.php';
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Ensure Model is imported
        if (strpos($content, "use App\Models\\$model;") === false) {
            $content = preg_replace('/(namespace App\\\\Http\\\\Controllers\\\\Admin;)/', "$1\n\nuse App\\Models\\$model;", $content);
        }

        // Overwrite index()
        $content = preg_replace(
            '/public function index\(\)\s*\{[^\}]*\}/', 
            "public function index()\n    {\n        \$items = $model::paginate(10);\n        return view('admin.$folder.index', compact('items'));\n    }", 
            $content
        );

        // Overwrite destroy()
        // Some methods use `string $id`, some use `int $id`, some use no type. We match anything inside the parentheses.
        $content = preg_replace(
            '/public function destroy\([^)]*\)\s*\{.*?\}/s', 
            "public function destroy(\$id)\n    {\n        $model::findOrFail(\$id)->delete();\n        return back()->with('success', 'Deleted successfully.');\n    }", 
            $content
        );
        
        file_put_contents($file, $content);
        echo "Updated $controller\n";
    }

    // 2. UPDATE INDEX VIEW
    $viewHtml = "@extends('layouts.admin')\n@section('title', '$title - Admin')\n@section('content')\n";
    $viewHtml .= "<div class=\"flex justify-between items-center mb-6\">\n";
    $viewHtml .= "    <h1 class=\"text-2xl font-bold text-gray-900\">$title</h1>\n";
    $viewHtml .= "    <a href=\"{{ route('admin.$folder.create') }}\" class=\"px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700\">Add New</a>\n";
    $viewHtml .= "</div>\n";
    
    $viewHtml .= "@if(session('success'))\n    <div class=\"mb-4 p-4 bg-green-50 text-green-700 rounded-lg\">{{ session('success') }}</div>\n@endif\n";
    
    $viewHtml .= "<div class=\"bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden\">\n";
    $viewHtml .= "    <div class=\"overflow-x-auto\">\n";
    $viewHtml .= "        <table class=\"min-w-full divide-y divide-gray-200\">\n";
    $viewHtml .= "            <thead class=\"bg-gray-50\">\n";
    $viewHtml .= "                <tr>\n";
    $viewHtml .= "                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">ID</th>\n";
    foreach ($columns as $field => $label) {
        $viewHtml .= "                    <th class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">$label</th>\n";
    }
    $viewHtml .= "                    <th class=\"px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider\">Actions</th>\n";
    $viewHtml .= "                </tr>\n";
    $viewHtml .= "            </thead>\n";
    $viewHtml .= "            <tbody class=\"bg-white divide-y divide-gray-200\">\n";
    $viewHtml .= "                @forelse(\$items as \$item)\n";
    $viewHtml .= "                <tr class=\"hover:bg-gray-50\">\n";
    $viewHtml .= "                    <td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">{{ \$item->id }}</td>\n";
    foreach ($columns as $field => $label) {
        $viewHtml .= "                    <td class=\"px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900\">{{ \$item->$field }}</td>\n";
    }
    $viewHtml .= "                    <td class=\"px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3\">\n";
    $viewHtml .= "                        <a href=\"{{ route('admin.$folder.edit', \$item->id) }}\" class=\"text-blue-600 hover:text-blue-900\">Edit</a>\n";
    $viewHtml .= "                        <form action=\"{{ route('admin.$folder.destroy', \$item->id) }}\" method=\"POST\" class=\"inline-block\" onsubmit=\"return confirm('Are you sure you want to delete this item?');\">\n";
    $viewHtml .= "                            @csrf\n";
    $viewHtml .= "                            @method('DELETE')\n";
    $viewHtml .= "                            <button type=\"submit\" class=\"text-red-600 hover:text-red-900\">Delete</button>\n";
    $viewHtml .= "                        </form>\n";
    $viewHtml .= "                    </td>\n";
    $viewHtml .= "                </tr>\n";
    $viewHtml .= "                @empty\n";
    $viewHtml .= "                <tr>\n";
    $colSpan = count($columns) + 2;
    $viewHtml .= "                    <td colspan=\"$colSpan\" class=\"px-6 py-12 text-center text-gray-500\">\n";
    $viewHtml .= "                        No $title found in the database.\n";
    $viewHtml .= "                    </td>\n";
    $viewHtml .= "                </tr>\n";
    $viewHtml .= "                @endforelse\n";
    $viewHtml .= "            </tbody>\n";
    $viewHtml .= "        </table>\n";
    $viewHtml .= "    </div>\n";
    $viewHtml .= "    @if(\$items->hasPages())\n";
    $viewHtml .= "    <div class=\"px-6 py-4 border-t border-gray-200\">\n";
    $viewHtml .= "        {{ \$items->links() }}\n";
    $viewHtml .= "    </div>\n";
    $viewHtml .= "    @endif\n";
    $viewHtml .= "</div>\n";
    $viewHtml .= "@endsection\n";
    
    file_put_contents(__DIR__ . "/resources/views/admin/$folder/index.blade.php", $viewHtml);
}

echo "Admin lists and delete functionality successfully generated.\n";
