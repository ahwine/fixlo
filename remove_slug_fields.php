<?php

$resources = [
    'categories' => ['controller' => 'DeviceCategoryController', 'model' => 'DeviceCategory'],
    'brands' => ['controller' => 'BrandController', 'model' => 'Brand'],
    'devices' => ['controller' => 'DeviceController', 'model' => 'Device'],
    'problems' => ['controller' => 'ProblemController', 'model' => 'Problem'],
    'guides' => ['controller' => 'RepairGuideController', 'model' => 'RepairGuide'],
    'troubleshoot' => ['controller' => 'TroubleshootingController', 'model' => 'TroubleshootingFlow'],
    'tools' => ['controller' => 'ToolController', 'model' => 'Tool'],
    'parts' => ['controller' => 'PartController', 'model' => 'Part'],
];

foreach ($resources as $folder => $config) {
    // 1. Remove Slug field from Views
    foreach (['create', 'edit'] as $view) {
        $viewFile = __DIR__ . "/resources/views/admin/$folder/$view.blade.php";
        if (file_exists($viewFile)) {
            $content = file_get_contents($viewFile);
            // We want to remove the entire <div> that contains the label "Slug"
            $content = preg_replace('/<div>\s*<label[^>]*>Slug<\/label>\s*<input[^>]*name="slug"[^>]*>\s*<\/div>/is', '', $content);
            file_put_contents($viewFile, $content);
        }
    }

    // 2. Update Controller to auto-generate slug
    $controller = $config['controller'];
    $model = $config['model'];
    $controllerFile = __DIR__ . '/app/Http/Controllers/Admin/' . $controller . '.php';
    if (file_exists($controllerFile)) {
        $content = file_get_contents($controllerFile);
        
        // Make sure Str is imported
        if (strpos($content, 'use Illuminate\Support\Str;') === false) {
            $content = preg_replace('/(namespace App\\\\Http\\\\Controllers\\\\Admin;)/', "$1\nuse Illuminate\\Support\\Str;", $content);
        }

        // Replace store method
        $storeReplacement = <<<PHP
public function store(Request \$request)
    {
        \$data = \$request->all();
        if (empty(\$data['slug'])) {
            \$data['slug'] = Str::slug(\$request->name ?? \$request->title ?? uniqid());
        }
        $model::create(\$data);
        return redirect()->route('admin.$folder.index')->with('success', 'Created successfully.');
    }
PHP;
        $content = preg_replace('/public function store\(Request \$request\)\s*\{[^\}]*\}/s', $storeReplacement, $content);

        // Replace update method
        $updateReplacement = <<<PHP
public function update(Request \$request, \$id)
    {
        \$item = $model::findOrFail(\$id);
        \$data = \$request->all();
        if (empty(\$data['slug']) && (\$request->filled('name') || \$request->filled('title'))) {
            \$data['slug'] = Str::slug(\$request->name ?? \$request->title);
        }
        \$item->update(\$data);
        return redirect()->route('admin.$folder.index')->with('success', 'Updated successfully.');
    }
PHP;
        $content = preg_replace('/public function update\(Request \$request, \$id\)\s*\{[^\}]*\}/s', $updateReplacement, $content);

        file_put_contents($controllerFile, $content);
    }
    
    echo "Updated $folder (Slug auto-generation added)\n";
}
