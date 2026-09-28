<?php

$dir = __DIR__ . '/resources/views/admin/troubleshoot/';
$controller = __DIR__ . '/app/Http/Controllers/Admin/TroubleshootingController.php';

// 1. Update Controller to pass $problems
$content = file_get_contents($controller);
if (strpos($content, 'use App\Models\Problem;') === false) {
    $content = preg_replace('/(namespace App\\\\Http\\\\Controllers\\\\Admin;)/', "$1\nuse App\\Models\\Problem;", $content);
}

$content = preg_replace(
    '/public function create\(\)\s*\{\s*return view\(\'admin\.troubleshoot\.create\'\);\s*\}/',
    "public function create()\n    {\n        \$problems = Problem::all();\n        return view('admin.troubleshoot.create', compact('problems'));\n    }",
    $content
);

$content = preg_replace(
    '/public function edit\(\$id\)\s*\{\s*\$item = [^;]+;\s*return view\(\'admin\.troubleshoot\.edit\', compact\(\'item\'\)\);\s*\}/s',
    "public function edit(\$id)\n    {\n        \$item = \\App\\Models\\TroubleshootingFlow::findOrFail(\$id);\n        \$problems = Problem::all();\n        return view('admin.troubleshoot.edit', compact('item', 'problems'));\n    }",
    $content
);
file_put_contents($controller, $content);

// 2. Update Create View
$create = file_get_contents($dir . 'create.blade.php');
$problemSelect = <<<HTML
<div>
    <label class="block text-sm font-medium text-gray-700">Problem (Required)</label>
    <select name="problem_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        <option value="">-- Pilih Problem --</option>
        @foreach(\$problems as \$problem)
            <option value="{{ \$problem->id }}" {{ old('problem_id') == \$problem->id ? 'selected' : '' }}>{{ \$problem->name }}</option>
        @endforeach
    </select>
</div>
HTML;
// Insert right after the opening <div class="space-y-4">
$create = preg_replace('/<div class="space-y-4">\s*/', "<div class=\"space-y-4\">\n            $problemSelect\n", $create);
file_put_contents($dir . 'create.blade.php', $create);

// 3. Update Edit View
$edit = file_get_contents($dir . 'edit.blade.php');
$problemSelectEdit = <<<HTML
<div>
    <label class="block text-sm font-medium text-gray-700">Problem (Required)</label>
    <select name="problem_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        <option value="">-- Pilih Problem --</option>
        @foreach(\$problems as \$problem)
            <option value="{{ \$problem->id }}" {{ old('problem_id', \$item->problem_id) == \$problem->id ? 'selected' : '' }}>{{ \$problem->name }}</option>
        @endforeach
    </select>
</div>
HTML;
$edit = preg_replace('/<div class="space-y-4">\s*/', "<div class=\"space-y-4\">\n            $problemSelectEdit\n", $edit);
file_put_contents($dir . 'edit.blade.php', $edit);

echo "Fixed Troubleshooting Forms\n";

