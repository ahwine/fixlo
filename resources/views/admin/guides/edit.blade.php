@extends('layouts.admin')
@section('title', 'Edit Repair Guides - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-900">Edit Repair Guides</h1>
    <a href="{{ route('admin.guides.index') }}" class="text-sm text-gray-500 hover:text-blue-600">Back to list</a>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <form action="{{ route('admin.guides.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Guide Title</label>
                <input type="text" name="title" value="{{ old('title', $item->title) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Device</label>
                <select name="device_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Select Device --</option>
                    @foreach($devices as $opt)
                        <option value="{{ $opt->id }}" {{ old('device_id', $item->device_id) == $opt->id ? 'selected' : '' }}>{{ $opt->name ?? $opt->title }}</option>
                    @endforeach
                </select>device_id) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Difficulty</label>
                <select name="difficulty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
    <option value="">-- Pilih Tingkat Kesulitan --</option>
    <option value="easy" {{ old('difficulty', $item->difficulty) == 'easy' ? 'selected' : '' }}>Easy (Mudah)</option>
    <option value="moderate" {{ old('difficulty', $item->difficulty) == 'moderate' ? 'selected' : '' }}>Moderate (Sedang)</option>
    <option value="advanced" {{ old('difficulty', $item->difficulty) == 'advanced' ? 'selected' : '' }}>Advanced (Sulit)</option>
</select>difficulty) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Estimasi Waktu</label>
                <select name="estimated_minutes" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
    <option value="">-- Pilih Estimasi Waktu --</option>
    <option value="15" {{ old('estimated_minutes', $item->estimated_minutes) == '15' ? 'selected' : '' }}>15 Menit</option>
    <option value="30" {{ old('estimated_minutes', $item->estimated_minutes) == '30' ? 'selected' : '' }}>30 Menit</option>
    <option value="45" {{ old('estimated_minutes', $item->estimated_minutes) == '45' ? 'selected' : '' }}>45 Menit</option>
    <option value="60" {{ old('estimated_minutes', $item->estimated_minutes) == '60' ? 'selected' : '' }}>1 Jam</option>
    <option value="120" {{ old('estimated_minutes', $item->estimated_minutes) == '120' ? 'selected' : '' }}>2 Jam</option>
    <option value="180" {{ old('estimated_minutes', $item->estimated_minutes) == '180' ? 'selected' : '' }}>3 Jam+</option>
</select>estimated_minutes) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Summary / Ringkasan</label>
                <textarea name="summary" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" rows="3">{{ old('introduction', $item->summary) }}</textarea>
            </div>
            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Repair Guides</button>
            </div>
        </div>
    </form>
</div>
@endsection
