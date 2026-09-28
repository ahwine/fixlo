@extends('layouts.admin')
@section('title', 'Edit Troubleshooting - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-900">Edit Troubleshooting</h1>
    <a href="{{ route('admin.troubleshoot.index') }}" class="text-sm text-gray-500 hover:text-blue-600">Back to list</a>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <form action="{{ route('admin.troubleshoot.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
    <label class="block text-sm font-medium text-gray-700">Problem (Required)</label>
    <select name="problem_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        <option value="">-- Pilih Problem --</option>
        @foreach($problems as $problem)
            <option value="{{ $problem->id }}" {{ old('problem_id', $item->problem_id) == $problem->id ? 'selected' : '' }}>{{ $problem->name }}</option>
        @endforeach
    </select>
</div>
<div>
                <label class="block text-sm font-medium text-gray-700">Flow Name</label>
                <input type="text" name="name" value="{{ old('name', $item->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" rows="3">{{ old('description', $item->description) }}</textarea>
            </div>
            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Troubleshooting</button>
            </div>
        </div>
    </form>
</div>
@endsection
