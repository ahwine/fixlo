<?php

$resources = [
    'categories' => [
        'title' => 'Categories',
        'fields' => [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
        ]
    ],
    'brands' => [
        'title' => 'Brands',
        'fields' => [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ]
    ],
    'devices' => [
        'title' => 'Devices',
        'fields' => [
            ['name' => 'name', 'label' => 'Device Name', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'brand_id', 'label' => 'Brand ID', 'type' => 'number'],
            ['name' => 'device_category_id', 'label' => 'Category ID', 'type' => 'number'],
            ['name' => 'model_number', 'label' => 'Model Number', 'type' => 'text'],
            ['name' => 'release_year', 'label' => 'Release Year', 'type' => 'number'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
        ]
    ],
    'problems' => [
        'title' => 'Problems',
        'fields' => [
            ['name' => 'name', 'label' => 'Problem Name', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'device_category_id', 'label' => 'Category ID', 'type' => 'number'],
            ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea'],
        ]
    ],
    'guides' => [
        'title' => 'Repair Guides',
        'fields' => [
            ['name' => 'title', 'label' => 'Guide Title', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'device_id', 'label' => 'Device ID', 'type' => 'number'],
            ['name' => 'difficulty', 'label' => 'Difficulty', 'type' => 'text'],
            ['name' => 'time_required', 'label' => 'Time Required', 'type' => 'text'],
            ['name' => 'introduction', 'label' => 'Introduction', 'type' => 'textarea'],
        ]
    ],
    'troubleshoot' => [
        'title' => 'Troubleshooting',
        'fields' => [
            ['name' => 'name', 'label' => 'Flow Name', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
        ]
    ],
    'tools' => [
        'title' => 'Tools',
        'fields' => [
            ['name' => 'name', 'label' => 'Tool Name', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
        ]
    ],
    'parts' => [
        'title' => 'Parts',
        'fields' => [
            ['name' => 'name', 'label' => 'Part Name', 'type' => 'text'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
        ]
    ],
    'service-centers' => [
        'title' => 'Service Centers',
        'fields' => [
            ['name' => 'name', 'label' => 'Center Name', 'type' => 'text'],
            ['name' => 'address', 'label' => 'Address', 'type' => 'textarea'],
            ['name' => 'city', 'label' => 'City', 'type' => 'text'],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
        ]
    ],
    'users' => [
        'title' => 'Users',
        'fields' => [
            ['name' => 'name', 'label' => 'Full Name', 'type' => 'text'],
            ['name' => 'email', 'label' => 'Email Address', 'type' => 'email'],
            ['name' => 'role', 'label' => 'Role (admin/user)', 'type' => 'text'],
            ['name' => 'password', 'label' => 'Password (leave blank to keep current on edit)', 'type' => 'password'],
        ]
    ],
];

foreach ($resources as $folder => $config) {
    $title = $config['title'];
    $fields = $config['fields'];
    
    // BUILD CREATE FORM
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
            $createHtml .= "                <textarea name=\"{$field['name']}\" class=\"mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500\" rows=\"3\"></textarea>\n";
        } else {
            $createHtml .= "                <input type=\"{$field['type']}\" name=\"{$field['name']}\" class=\"mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500\">\n";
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
    
    // BUILD EDIT FORM
    $editHtml = "@extends('layouts.admin')\n@section('title', 'Edit $title - Admin')\n@section('content')\n";
    $editHtml .= "<div class=\"mb-6 flex items-center justify-between\">\n";
    $editHtml .= "    <h1 class=\"text-2xl font-bold text-gray-900\">Edit $title</h1>\n";
    $editHtml .= "    <a href=\"{{ route('admin.$folder.index') }}\" class=\"text-sm text-gray-500 hover:text-blue-600\">Back to list</a>\n";
    $editHtml .= "</div>\n";
    $editHtml .= "<div class=\"bg-white rounded-xl shadow-sm border border-gray-200 p-6\">\n";
    $editHtml .= "    <form action=\"{{ route('admin.$folder.update', 1) }}\" method=\"POST\">\n"; // Note: The 1 is a placeholder, usually it's $item->id, but controllers aren't passing variables yet. We'll leave it simple for UI display testing.
    $editHtml .= "        @csrf\n";
    $editHtml .= "        @method('PUT')\n";
    $editHtml .= "        <div class=\"space-y-4\">\n";
    
    foreach ($fields as $field) {
        $editHtml .= "            <div>\n";
        $editHtml .= "                <label class=\"block text-sm font-medium text-gray-700\">{$field['label']}</label>\n";
        if ($field['type'] === 'textarea') {
            $editHtml .= "                <textarea name=\"{$field['name']}\" class=\"mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500\" rows=\"3\"></textarea>\n";
        } else {
            $editHtml .= "                <input type=\"{$field['type']}\" name=\"{$field['name']}\" class=\"mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500\">\n";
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

echo "Forms successfully generated.\n";
