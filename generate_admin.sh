#!/bin/bash
set -e

# Make controllers
php artisan make:controller Admin/ProblemController --resource --model=Problem
php artisan make:controller Admin/TroubleshootingController --resource
php artisan make:controller Admin/ToolController --resource --model=Tool
php artisan make:controller Admin/PartController --resource --model=Part
php artisan make:controller Admin/ServiceCenterController --resource --model=ServiceCenter
php artisan make:controller Admin/UserController --resource --model=User

# Scaffolding views function
make_crud_views() {
    local folder=$1
    local title=$2
    mkdir -p resources/views/admin/$folder
    
    # Index
    cat << 'HTML' > resources/views/admin/$folder/index.blade.php
@extends('layouts.admin')
@section('title', 'TITLE - Admin')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">TITLE</h1>
    <a href="{{ route('admin.FOLDER.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Add New</a>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 text-center text-gray-500">List of TITLE will be displayed here.</div>
</div>
@endsection
HTML
    sed -i "s/TITLE/$title/g" resources/views/admin/$folder/index.blade.php
    sed -i "s/FOLDER/$folder/g" resources/views/admin/$folder/index.blade.php

    # Create
    cat << 'HTML' > resources/views/admin/$folder/create.blade.php
@extends('layouts.admin')
@section('title', 'Create TITLE - Admin')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Create TITLE</h1>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center text-gray-500">
    Form to create TITLE goes here.
</div>
@endsection
HTML
    sed -i "s/TITLE/$title/g" resources/views/admin/$folder/create.blade.php

    # Edit
    cat << 'HTML' > resources/views/admin/$folder/edit.blade.php
@extends('layouts.admin')
@section('title', 'Edit TITLE - Admin')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Edit TITLE</h1>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center text-gray-500">
    Form to edit TITLE goes here.
</div>
@endsection
HTML
    sed -i "s/TITLE/$title/g" resources/views/admin/$folder/edit.blade.php
}

make_crud_views "categories" "Categories"
make_crud_views "brands" "Brands"
make_crud_views "devices" "Devices"
make_crud_views "problems" "Problems"
make_crud_views "guides" "Repair Guides"
make_crud_views "troubleshoot" "Troubleshooting"
make_crud_views "tools" "Tools"
make_crud_views "parts" "Parts"
make_crud_views "service-centers" "Service Centers"
make_crud_views "users" "Users"

echo "Admin CRUD views generated."
