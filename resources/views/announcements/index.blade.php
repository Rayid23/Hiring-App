@extends('layouts.app')
@section('title', 'Announcements')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Elon — Job Announcements</h2>
    <a href="{{ route('announcements.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ New Announcement</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Title</th>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Requirement</th>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Deadline</th>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Status</th>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($announcements as $ann)
            <tr>
                <td class="px-6 py-4"><a href="{{ route('announcements.show', $ann) }}" class="text-indigo-600 hover:underline">{{ $ann->title }}</a></td>
                <td class="px-6 py-4">{{ $ann->jobRequirement->title ?? 'N/A' }}</td>
                <td class="px-6 py-4">{{ $ann->deadline->format('M d, Y') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $ann->status === 'published' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $ann->status === 'draft' ? 'bg-gray-100 text-gray-800' : '' }}
                        {{ $ann->status === 'pending_approval' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $ann->status === 'closed' ? 'bg-red-100 text-red-800' : '' }}
                    ">{{ str_replace('_', ' ', ucfirst($ann->status)) }}</span>
                </td>
                <td class="px-6 py-4 space-x-2">
                    @if($ann->status === 'draft')
                    <form method="POST" action="{{ route('announcements.submit-approval', $ann) }}" class="inline">
                        @csrf @method('PATCH')
                        <button class="text-sm text-green-600 hover:underline">Submit for Approval</button>
                    </form>
                    @endif
                    <a href="{{ route('announcements.edit', $ann) }}" class="text-sm text-blue-600 hover:underline">Edit</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No announcements found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $announcements->links() }}</div>
@endsection
