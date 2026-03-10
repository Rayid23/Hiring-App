@extends('layouts.app')
@section('title', $requirement->title)

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">{{ $requirement->title }}</h2>
    <div class="space-x-2">
        @if($requirement->status === 'draft')
        <form method="POST" action="{{ route('job-requirements.activate', $requirement) }}" class="inline">
            @csrf @method('PATCH')
            <button class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Activate</button>
        </form>
        @elseif($requirement->status === 'active')
        <form method="POST" action="{{ route('job-requirements.close', $requirement) }}" class="inline">
            @csrf @method('PATCH')
            <button class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Close</button>
        </form>
        @endif
        <a href="{{ route('job-requirements.edit', $requirement) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Edit</a>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div><span class="text-gray-500 text-sm">Department:</span> <strong>{{ $requirement->department }}</strong></div>
        <div><span class="text-gray-500 text-sm">Positions:</span> <strong>{{ $requirement->positions_count }}</strong></div>
        <div><span class="text-gray-500 text-sm">Status:</span> <strong>{{ ucfirst($requirement->status) }}</strong></div>
        <div><span class="text-gray-500 text-sm">Created by:</span> <strong>{{ $requirement->creator->name }}</strong></div>
        @if($requirement->salary_min || $requirement->salary_max)
        <div><span class="text-gray-500 text-sm">Salary Range:</span> <strong>${{ number_format($requirement->salary_min) }} - ${{ number_format($requirement->salary_max) }}</strong></div>
        @endif
    </div>
    <div class="mb-4">
        <span class="text-gray-500 text-sm">Description:</span>
        <p class="mt-1">{{ $requirement->description }}</p>
    </div>
    @if($requirement->skills_required)
    <div class="mb-4">
        <span class="text-gray-500 text-sm">Skills:</span>
        <div class="flex flex-wrap gap-2 mt-1">
            @foreach($requirement->skills_required as $skill)
                <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">{{ $skill }}</span>
            @endforeach
        </div>
    </div>
    @endif
</div>

@if($requirement->announcements->isNotEmpty())
<div class="mt-6 bg-white rounded-lg shadow p-6 max-w-3xl">
    <h3 class="text-lg font-semibold mb-3">Related Announcements</h3>
    @foreach($requirement->announcements as $ann)
    <div class="border-b last:border-0 py-2">
        <a href="{{ route('announcements.show', $ann) }}" class="text-indigo-600 hover:underline">{{ $ann->title }}</a>
        <span class="text-sm text-gray-500 ml-2">{{ ucfirst($ann->status) }}</span>
    </div>
    @endforeach
</div>
@endif
@endsection
