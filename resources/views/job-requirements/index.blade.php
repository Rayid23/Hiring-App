@extends('layouts.app')
@section('title', 'Job Requirements')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Talab A — Job Requirements</h2>
    <a href="{{ route('job-requirements.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ New Requirement</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Title</th>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Department</th>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Positions</th>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Status</th>
                <th class="px-6 py-3 text-sm font-medium text-gray-500">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($requirements as $req)
            <tr>
                <td class="px-6 py-4"><a href="{{ route('job-requirements.show', $req) }}" class="text-indigo-600 hover:underline">{{ $req->title }}</a></td>
                <td class="px-6 py-4">{{ $req->department }}</td>
                <td class="px-6 py-4">{{ $req->positions_count }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $req->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $req->status === 'draft' ? 'bg-gray-100 text-gray-800' : '' }}
                        {{ $req->status === 'closed' ? 'bg-red-100 text-red-800' : '' }}
                    ">{{ ucfirst($req->status) }}</span>
                </td>
                <td class="px-6 py-4 space-x-2">
                    <a href="{{ route('job-requirements.edit', $req) }}" class="text-sm text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('job-requirements.destroy', $req) }}" class="inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No requirements found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $requirements->links() }}</div>
@endsection
