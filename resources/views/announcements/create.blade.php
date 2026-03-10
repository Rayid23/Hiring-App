@extends('layouts.app')
@section('title', 'New Announcement')

@section('content')
<h2 class="text-2xl font-bold mb-6">Create Announcement</h2>

<form method="POST" action="{{ route('announcements.store') }}" class="bg-white rounded-lg shadow p-6 max-w-2xl">
    @csrf
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Job Requirement</label>
            <select name="job_requirement_id" class="w-full border rounded px-3 py-2" required>
                <option value="">Select requirement...</option>
                @foreach($requirements as $req)
                    <option value="{{ $req->id }}" {{ old('job_requirement_id') == $req->id ? 'selected' : '' }}>{{ $req->title }} ({{ $req->department }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2" required>{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deadline</label>
            <input type="date" name="deadline" value="{{ old('deadline') }}" class="w-full border rounded px-3 py-2" required>
        </div>
    </div>
    <div class="mt-6 flex space-x-3">
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Create</button>
        <a href="{{ route('announcements.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Cancel</a>
    </div>
</form>
@endsection
