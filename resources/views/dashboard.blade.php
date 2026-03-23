<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard - {{ auth()->user()->getRoleNames()->first() }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(auth()->user()->hasRole('Admin'))
                <!-- Admin Dashboard -->
                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Total Users</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ \App\Models\User::count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Total Missions</h3>
                        <p class="text-3xl font-bold text-green-600">{{ \App\Models\Mission::count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Total Applications</h3>
                        <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Application::count() }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold mb-4">Quick Actions</h3>
                    <div class="space-x-4">
                        <a href="{{ route('missions.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View All Missions</a>
                        <a href="{{ route('admin.users') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Manage Users</a>
                    </div>
                </div>

            @elseif(auth()->user()->hasRole('Client'))
                <!-- Client Dashboard -->
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">My Missions</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ auth()->user()->missions()->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Total Applications</h3>
                        <p class="text-3xl font-bold text-green-600">
                            {{ \App\Models\Application::whereIn('mission_id', auth()->user()->missions()->pluck('id'))->count() }}
                        </p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold mb-4">Quick Actions</h3>
                    <div class="space-x-4">
                        <a href="{{ route('missions.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">My Missions</a>
                        <a href="{{ route('missions.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Post New Mission</a>
                    </div>
                </div>

            @else
                <!-- Freelance Dashboard -->
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Available Missions</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Mission::where('status', 'open')->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">My Applications</h3>
                        <p class="text-3xl font-bold text-green-600">{{ auth()->user()->applications()->count() }}</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold mb-4">Quick Actions</h3>
                    <div class="space-x-4">
                        <a href="{{ route('missions.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Browse Missions</a>
                        <a href="{{ route('applications.my') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">My Applications</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
