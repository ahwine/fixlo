<?php

$dir = __DIR__ . '/resources/views/admin/guides/';

// Create
$create = file_get_contents($dir . 'create.blade.php');

// Rename introduction to summary
$create = str_replace('name="introduction"', 'name="summary"', $create);
$create = str_replace('Introduction', 'Summary / Ringkasan', $create);

// Replace Difficulty input with Dropdown
$difficultySelect = <<<HTML
<select name="difficulty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
    <option value="">-- Pilih Tingkat Kesulitan --</option>
    <option value="easy" {{ old('difficulty') == 'easy' ? 'selected' : '' }}>Easy (Mudah)</option>
    <option value="moderate" {{ old('difficulty') == 'moderate' ? 'selected' : '' }}>Moderate (Sedang)</option>
    <option value="advanced" {{ old('difficulty') == 'advanced' ? 'selected' : '' }}>Advanced (Sulit)</option>
</select>
HTML;
$create = preg_replace('/<input type="text" name="difficulty"[^>]*>/', $difficultySelect, $create);

// Replace time_required with estimated_minutes dropdown
$create = str_replace('name="time_required"', 'name="estimated_minutes"', $create);
$create = str_replace('Time Required', 'Estimasi Waktu', $create);

$timeSelect = <<<HTML
<select name="estimated_minutes" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
    <option value="">-- Pilih Estimasi Waktu --</option>
    <option value="15" {{ old('estimated_minutes') == '15' ? 'selected' : '' }}>15 Menit</option>
    <option value="30" {{ old('estimated_minutes') == '30' ? 'selected' : '' }}>30 Menit</option>
    <option value="45" {{ old('estimated_minutes') == '45' ? 'selected' : '' }}>45 Menit</option>
    <option value="60" {{ old('estimated_minutes') == '60' ? 'selected' : '' }}>1 Jam</option>
    <option value="120" {{ old('estimated_minutes') == '120' ? 'selected' : '' }}>2 Jam</option>
    <option value="180" {{ old('estimated_minutes') == '180' ? 'selected' : '' }}>3 Jam+</option>
</select>
HTML;
$create = preg_replace('/<input type="text" name="estimated_minutes"[^>]*>/', $timeSelect, $create);

file_put_contents($dir . 'create.blade.php', $create);


// Edit
$edit = file_get_contents($dir . 'edit.blade.php');

// Rename introduction to summary
$edit = str_replace('name="introduction"', 'name="summary"', $edit);
$edit = str_replace('$item->introduction', '$item->summary', $edit);
$edit = str_replace('Introduction', 'Summary / Ringkasan', $edit);

// Replace Difficulty input with Dropdown
$difficultySelectEdit = <<<HTML
<select name="difficulty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
    <option value="">-- Pilih Tingkat Kesulitan --</option>
    <option value="easy" {{ old('difficulty', \$item->difficulty) == 'easy' ? 'selected' : '' }}>Easy (Mudah)</option>
    <option value="moderate" {{ old('difficulty', \$item->difficulty) == 'moderate' ? 'selected' : '' }}>Moderate (Sedang)</option>
    <option value="advanced" {{ old('difficulty', \$item->difficulty) == 'advanced' ? 'selected' : '' }}>Advanced (Sulit)</option>
</select>
HTML;
$edit = preg_replace('/<input type="text" name="difficulty"[^>]*>/', $difficultySelectEdit, $edit);

// Replace time_required with estimated_minutes dropdown
$edit = str_replace('name="time_required"', 'name="estimated_minutes"', $edit);
$edit = str_replace('$item->time_required', '$item->estimated_minutes', $edit);
$edit = str_replace('Time Required', 'Estimasi Waktu', $edit);

$timeSelectEdit = <<<HTML
<select name="estimated_minutes" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
    <option value="">-- Pilih Estimasi Waktu --</option>
    <option value="15" {{ old('estimated_minutes', \$item->estimated_minutes) == '15' ? 'selected' : '' }}>15 Menit</option>
    <option value="30" {{ old('estimated_minutes', \$item->estimated_minutes) == '30' ? 'selected' : '' }}>30 Menit</option>
    <option value="45" {{ old('estimated_minutes', \$item->estimated_minutes) == '45' ? 'selected' : '' }}>45 Menit</option>
    <option value="60" {{ old('estimated_minutes', \$item->estimated_minutes) == '60' ? 'selected' : '' }}>1 Jam</option>
    <option value="120" {{ old('estimated_minutes', \$item->estimated_minutes) == '120' ? 'selected' : '' }}>2 Jam</option>
    <option value="180" {{ old('estimated_minutes', \$item->estimated_minutes) == '180' ? 'selected' : '' }}>3 Jam+</option>
</select>
HTML;
$edit = preg_replace('/<input type="text" name="estimated_minutes"[^>]*>/', $timeSelectEdit, $edit);

file_put_contents($dir . 'edit.blade.php', $edit);

echo "Fixed Guides Forms\n";

