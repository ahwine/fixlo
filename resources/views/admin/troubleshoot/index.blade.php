@extends('layouts.admin')
@section('title', 'Troubleshooting - Admin')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Troubleshooting</h1>
    <a href="{{ route('admin.troubleshoot.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Add New</a>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 text-center text-gray-500">List of Troubleshooting will be displayed here.</div>
</div>
@endsection
