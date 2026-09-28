<?php

$resources = [
    'devices' => [
        'controller' => 'DeviceController',
        'fields' => [
            ['name' => 'brand_id', 'label' => 'Brand', 'model' => 'Brand', 'var' => 'brands'],
            ['name' => 'device_category_id', 'label' => 'Category', 'model' => 'DeviceCategory', 'var' => 'categories']
        ]
    ],
    'problems' => [
        'controller' => 'ProblemController',
        'fields' => [
            ['name' => 'device_category_id', 'label' => 'Category', 'model' => 'DeviceCategory', 'var' => 'categories']
        ]
    ],
    'guides' => [
        'controller' => 'RepairGuideController',
        'fields' => [
            ['name' => 'device_id', 'label' => 'Device', 'model' => 'Device', 'var' => 'devices']
        ]
    ]
];

foreach ($resources as $folder => $config) {
    $controller = $config['controller'];
    
    // 1. Update Controllers
    $file = __DIR__ . '/app/Http/Controllers/Admin/' . $controller . '.php';
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Ensure Models are imported
        foreach ($config['fields'] as $field) {
            $modelClass = $field['model'];
            if (strpos($content, "use App\Models\\$modelClass;") === false) {
                $content = preg_replace('/(namespace App\\\\Http\\\\Controllers\\\\Admin;)/', "$1\nuse App\\Models\\$modelClass;", $content);
            }
        }

        // Build data variables for create/edit
        $dataVars = "";
        $compactList = ["'item'"]; // For edit
        $compactListCreate = []; // For create
        foreach ($config['fields'] as $field) {
            $modelClass = $field['model'];
            $varName = $field['var'];
            $dataVars .= "        \$$varName = $modelClass::all();\n";
            $compactList[] = "'$varName'";
            $compactListCreate[] = "'$varName'";
        }
        $compactEdit = "compact(" . implode(", ", $compactList) . ")";
        $compactCreate = "compact(" . implode(", ", $compactListCreate) . ")";
        
        // Replace create method
        $content = preg_replace(
            '/public function create\(\)\s*\{[^\}]*\}/', 
            "public function create()\n    {\n$dataVars        return view('admin.$folder.create', $compactCreate);\n    }", 
            $content
        );

        // Replace edit method
        $content = preg_replace(
            '/public function edit\(\$id\)\s*\{.*?(return view.*?;)\s*\}/s', 
            "public function edit(\$id)\n    {\n        \$item = \\App\\Models\\" . ($folder == 'guides' ? 'RepairGuide' : ($folder == 'problems' ? 'Problem' : 'Device')) . "::findOrFail(\$id);\n$dataVars        return view('admin.$folder.edit', $compactEdit);\n    }", 
            $content
        );
        
        file_put_contents($file, $content);
    }
    
    // 2. Update Views
    foreach (['create', 'edit'] as $viewType) {
        $viewFile = __DIR__ . "/resources/views/admin/$folder/$viewType.blade.php";
        if (file_exists($viewFile)) {
            $viewContent = file_get_contents($viewFile);
            
            foreach ($config['fields'] as $field) {
                $name = $field['name'];
                $label = $field['label'];
                $varName = $field['var'];
                
                // Regex to find the div block containing the input for this field
                // This covers <input type="..."> or <select ...> inside a <div>
                // Wait, it's easier to just replace the label text and input.
                
                // Replace Label: <label class="...">Category ID</label> -> <label class="...">Category</label>
                $viewContent = preg_replace(
                    '/<label class="([^"]*)">([^<]*ID)<\/label>/i',
                    '<label class="$1">'. $label .'</label>',
                    $viewContent
                );

                // For the input replacement, we want to replace the whole <input...> or <select...> tag
                // If it's create, use old(), if edit use old(..., $item->...)
                if ($viewType === 'create') {
                    $selectHtml = '<select name="'.$name.'" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Select '.$label.' --</option>
                    @foreach($'.$varName.' as $opt)
                        <option value="{{ $opt->id }}" {{ old(\''.$name.'\') == $opt->id ? \'selected\' : \'\' }}>{{ $opt->name ?? $opt->title }}</option>
                    @endforeach
                </select>';
                } else {
                    $selectHtml = '<select name="'.$name.'" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Select '.$label.' --</option>
                    @foreach($'.$varName.' as $opt)
                        <option value="{{ $opt->id }}" {{ old(\''.$name.'\', $item->'.$name.') == $opt->id ? \'selected\' : \'\' }}>{{ $opt->name ?? $opt->title }}</option>
                    @endforeach
                </select>';
                }

                // Replace the <input name="X"> or <select name="X"> with the new select HTML
                $viewContent = preg_replace(
                    '/<(input|select)[^>]*name="'.$name.'"[^>]*>(?:.*?<\/\1>)?/s',
                    $selectHtml,
                    $viewContent
                );
            }
            
            file_put_contents($viewFile, $viewContent);
        }
    }
    
    echo "Updated $folder Dropdowns\n";
}
