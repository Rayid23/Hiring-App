@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h2 class="text-2xl font-bold mb-6">Dashboard</h2>

<!-- Workflow Pipeline -->
<div class="mb-8">
    <h3 class="text-lg font-semibold mb-3">Workflow Pipeline</h3>
    <div class="flex items-center space-x-2 overflow-x-auto pb-4">
        <div class="flex-shrink-0 bg-blue-100 border-2 border-blue-500 rounded-lg p-4 text-center min-w-[140px]">
            <div class="text-2xl font-bold text-blue-700">{{ $stats['requirements'] }}</div>
            <div class="text-sm text-blue-600 font-medium">Talab A</div>
            <div class="text-xs text-gray-500">Requirements</div>
        </div>
        <div class="text-gray-400 text-2xl">&rarr;</div>
        <div class="flex-shrink-0 bg-purple-100 border-2 border-purple-500 rounded-lg p-4 text-center min-w-[140px]">
            <div class="text-2xl font-bold text-purple-700">{{ $stats['announcements'] }}</div>
            <div class="text-sm text-purple-600 font-medium">Elon</div>
            <div class="text-xs text-gray-500">Announcements</div>
        </div>
        <div class="text-gray-400 text-2xl">&rarr;</div>
        <div class="flex-shrink-0 bg-yellow-100 border-2 border-yellow-500 rounded-lg p-4 text-center min-w-[140px]">
            <div class="text-2xl font-bold text-yellow-700">{{ $stats['pending_approvals'] }}</div>
            <div class="text-sm text-yellow-600 font-medium">Team Lead</div>
            <div class="text-xs text-gray-500">Pending Approvals</div>
        </div>
        <div class="text-gray-400 text-2xl">&rarr;</div>
        <div class="flex-shrink-0 bg-orange-100 border-2 border-orange-500 rounded-lg p-4 text-center min-w-[140px]">
            <div class="text-2xl font-bold text-orange-700">{{ $stats['scheduled_interviews'] }}</div>
            <div class="text-sm text-orange-600 font-medium">Suxbat</div>
            <div class="text-xs text-gray-500">Interviews</div>
        </div>
        <div class="text-gray-400 text-2xl">&rarr;</div>
        <div class="flex-shrink-0 bg-teal-100 border-2 border-teal-500 rounded-lg p-4 text-center min-w-[140px]">
            <div class="text-2xl font-bold text-teal-700">{{ $stats['pending_offers'] }}</div>
            <div class="text-sm text-teal-600 font-medium">Taklif</div>
            <div class="text-xs text-gray-500">Offers</div>
        </div>
        <div class="text-gray-400 text-2xl">&rarr;</div>
        <div class="flex-shrink-0 bg-green-100 border-2 border-green-500 rounded-lg p-4 text-center min-w-[140px]">
            <div class="text-2xl font-bold text-green-700">{{ $stats['hired'] }}</div>
            <div class="text-sm text-green-600 font-medium">Chiqish</div>
            <div class="text-xs text-gray-500">Hired</div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-5">
        <div class="text-sm text-gray-500">Total Applications</div>
        <div class="text-3xl font-bold">{{ $stats['total_applications'] }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <div class="text-sm text-gray-500">Active Requirements</div>
        <div class="text-3xl font-bold">{{ $stats['active_requirements'] }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <div class="text-sm text-gray-500">Published Announcements</div>
        <div class="text-3xl font-bold">{{ $stats['published_announcements'] }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <div class="text-sm text-red-500">Rejected</div>
        <div class="text-3xl font-bold text-red-600">{{ $stats['rejected'] }}</div>
    </div>
</div>

<!-- Recent Applications -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Recent Applications</h3>
    </div>
    <div class="p-6">
        @if($recentApplications->isEmpty())
            <p class="text-gray-500">No applications yet.</p>
        @else
        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th class="pb-2">Candidate</th>
                    <th class="pb-2">Position</th>
                    <th class="pb-2">Status</th>
                    <th class="pb-2">Applied</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentApplications as $app)
                <tr class="border-b last:border-0">
                    <td class="py-2">{{ $app->candidate->name }}</td>
                    <td class="py-2">{{ $app->jobAnnouncement->title }}</td>
                    <td class="py-2">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $app->status === 'hired' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $app->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                            {{ in_array($app->status, ['applied', 'screening']) ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $app->status === 'interviewing' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $app->status === 'offered' ? 'bg-purple-100 text-purple-800' : '' }}
                        ">{{ ucfirst($app->status) }}</span>
                    </td>
                    <td class="py-2">{{ $app->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
