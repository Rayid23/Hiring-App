@extends('layouts.app')
@section('title', 'Edit Job Requirement')

@section('content')
<h2 class="text-2xl font-bold mb-6">Edit Job Requirement</h2>

<form method="POST" action="{{ route('job-requirements.update', $requirement) }}" class="bg-white rounded-lg shadow p-6 max-w-2xl">
    @csrf @method('PUT')
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $requirement->title) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
            <input type="text" name="department" value="{{ old('department', $requirement->department) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2" required>{{ old('description', $requirement->description) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Positions Count</label>
                <input type="number" name="positions_count" value="{{ old('positions_count', $requirement->positions_count) }}" min="1" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Skills (comma-separated)</label>
                <input type="text" name="skills_required" value="{{ old('skills_required', is_array($requirement->skills_required) ? implode(', ', $requirement->skills_required) : '') }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Salary Min</label>
                <input type="number" name="salary_min" value="{{ old('salary_min', $requirement->salary_min) }}" step="0.01" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Salary Max</label>
                <input type="number" name="salary_max" value="{{ old('salary_max', $requirement->salary_max) }}" step="0.01" class="w-full border rounded px-3 py-2">
            </div>
        </div>
    </div>
    <div class="mt-6 flex space-x-3">
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
        <a href="{{ route('job-requirements.show', $requirement) }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Cancel</a>
    </div>
</form>
@endsection
