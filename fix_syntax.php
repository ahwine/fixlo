<?php
$dir = __DIR__ . '/app/Http/Controllers/Admin/';
$files = glob($dir . '*Controller.php');

foreach ($files as $file) {
    $content = file_get_contents($file);
    
    // Find the position of 'class Name extends Controller'
    preg_match('/class\s+([A-Za-z0-9_]+)\s+extends\s+Controller/', $content, $matches, PREG_OFFSET_CAPTURE);
    if ($matches) {
        $className = $matches[1][0];
        $classStart = $matches[0][1];
        
        // Truncate the file at the start of the class definition
        $head = substr($content, 0, $classStart);
        
        $folderMap = [
            'DeviceCategoryController' => 'categories',
            'BrandController' => 'brands',
            'DeviceController' => 'devices',
            'ProblemController' => 'problems',
            'RepairGuideController' => 'guides',
            'TroubleshootingController' => 'troubleshoot',
            'ToolController' => 'tools',
            'PartController' => 'parts',
            'ServiceCenterController' => 'service-centers',
            'UserController' => 'users',
        ];
        
        $modelMap = [
            'DeviceCategoryController' => 'DeviceCategory',
            'BrandController' => 'Brand',
            'DeviceController' => 'Device',
            'ProblemController' => 'Problem',
            'RepairGuideController' => 'RepairGuide',
            'TroubleshootingController' => 'TroubleshootingFlow',
            'ToolController' => 'Tool',
            'PartController' => 'Part',
            'ServiceCenterController' => 'ServiceCenter',
            'UserController' => 'User',
        ];

        if (!isset($folderMap[$className])) {
            continue;
        }

        $folder = $folderMap[$className];
        $model = $modelMap[$className];
        
        $classBody = <<<PHP
class $className extends Controller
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
        file_put_contents($file, $head . $classBody);
        echo "Fixed $className\n";
    }
}
