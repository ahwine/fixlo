<?php

$controllers = [
    'BrandController' => 'brands',
    'DeviceCategoryController' => 'categories',
    'DeviceController' => 'devices',
    'RepairGuideController' => 'guides',
    'ProblemController' => 'problems',
    'TroubleshootingController' => 'troubleshoot',
    'ToolController' => 'tools',
    'PartController' => 'parts',
    'ServiceCenterController' => 'service-centers',
    'UserController' => 'users',
];

foreach ($controllers as $class => $viewFolder) {
    $file = __DIR__ . '/app/Http/Controllers/Admin/' . $class . '.php';
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Update index()
        $content = preg_replace(
            '/public function index\(\)\s*\{[^\}]*\}/', 
            "public function index()\n    {\n        return view('admin.$viewFolder.index');\n    }", 
            $content
        );

        // Update create()
        $content = preg_replace(
            '/public function create\(\)\s*\{[^\}]*\}/', 
            "public function create()\n    {\n        return view('admin.$viewFolder.create');\n    }", 
            $content
        );

        // Update edit()
        $content = preg_replace(
            '/public function edit\(.*?\)\s*\{[^\}]*\}/', 
            "public function edit(\$id)\n    {\n        return view('admin.$viewFolder.edit');\n    }", 
            $content
        );

        file_put_contents($file, $content);
        echo "Updated $class\n";
    } else {
        echo "Missing $class\n";
    }
}
