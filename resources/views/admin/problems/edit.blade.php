@extends('layouts.admin')
@section('title', 'Edit Problems - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-900">Edit Problems</h1>
    <a href="{{ route('admin.problems.index') }}" class="text-sm text-gray-500 hover:text-blue-600">Back to list</a>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <form action="{{ route('admin.problems.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Problem Name</label>
                <input type="text" name="name" value="{{ old('name', $item->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Category</label>
                <select name="device_category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $opt)
                        <option value="{{ $opt->id }}" {{ old('device_category_id', $item->device_category_id) == $opt->id ? 'selected' : '' }}>{{ $opt->name ?? $opt->title }}</option>
                    @endforeach
                </select>device_category_id) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Short Description</label>
                <textarea name="short_description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" rows="3">{{ old('short_description', $item->short_description) }}</textarea>
            </div>
            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Problems</button>
            </div>
        </div>
    </form>
</div>
@endsection
