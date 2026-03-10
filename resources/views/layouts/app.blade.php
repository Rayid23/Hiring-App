<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Hiring Workflow') }} - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-800 text-white flex-shrink-0">
            <div class="p-4 border-b border-indigo-700">
                <h1 class="text-xl font-bold">Hiring Workflow</h1>
                <p class="text-indigo-300 text-sm mt-1">{{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-indigo-700 {{ request()->routeIs('dashboard') ? 'bg-indigo-700' : '' }}">
                    Dashboard
                </a>

                @if(auth()->user()->hasRole('admin', 'hr'))
                <a href="{{ route('job-requirements.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-700 {{ request()->routeIs('job-requirements.*') ? 'bg-indigo-700' : '' }}">
                    Talab A (Requirements)
                </a>
                <a href="{{ route('announcements.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-700 {{ request()->routeIs('announcements.*') ? 'bg-indigo-700' : '' }}">
                    Elon (Announcements)
                </a>
                @endif

                @if(auth()->user()->hasRole('admin', 'team_lead'))
                <a href="{{ route('approvals.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-700 {{ request()->routeIs('approvals.*') ? 'bg-indigo-700' : '' }}">
                    Team Lead (Approvals)
                </a>
                @endif

                <a href="{{ route('applications.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-700 {{ request()->routeIs('applications.*') ? 'bg-indigo-700' : '' }}">
                    Applications
                </a>

                @if(auth()->user()->hasRole('admin', 'hr', 'team_lead'))
                <a href="{{ route('interviews.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-700 {{ request()->routeIs('interviews.*') ? 'bg-indigo-700' : '' }}">
                    Suxbat (Interviews)
                </a>
                @endif

                @if(auth()->user()->hasRole('admin', 'hr'))
                <a href="{{ route('offers.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-700 {{ request()->routeIs('offers.*') ? 'bg-indigo-700' : '' }}">
                    Taklif (Offers)
                </a>
                <a href="{{ route('outcomes.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-700 {{ request()->routeIs('outcomes.*') ? 'bg-indigo-700' : '' }}">
                    Chiqish (Outcomes)
                </a>
                @endif

                <hr class="border-indigo-700 my-3">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded hover:bg-indigo-700">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-indigo-700">Logout</button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
