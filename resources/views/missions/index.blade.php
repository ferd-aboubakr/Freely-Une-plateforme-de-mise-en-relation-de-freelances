<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(auth()->user()->hasRole('Admin'))
                All Missions
            @elseif(auth()->user()->hasRole('Client'))
                My Missions
            @else
                Available Missions
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    @if(auth()->user()->hasRole('Client'))
                        <h3 class="text-lg font-semibold text-gray-700">Your Posted Missions</h3>
                    @endif
                </div>
                @if(auth()->user()->hasPermissionTo('create mission'))
                    <a href="{{ route('missions.create') }}" style="background-color: #2563eb; color: white; padding: 12px 24px; border-radius: 8px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-decoration: none; display: inline-block;">
                        🚀 Post New Mission
                    </a>
                @else
                    <div style="background-color: #ef4444; color: white; padding: 12px 24px; border-radius: 8px; font-weight: bold;">
                        ❌ No Permission to Create Mission
                    </div>
                @endif
            </div>

    @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($missions as $mission)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-semibold mb-2">{{ $mission->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($mission->description, 100) }}</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold text-green-600">${{ number_format($mission->budget, 2) }}</span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                @if($mission->status === 'open') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $mission->status }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-500 mb-4">
                            Posted by {{ $mission->client->name }}
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('missions.show', $mission) }}" class="flex-1 bg-gray-100 text-gray-700 px-3 py-2 rounded text-center hover:bg-gray-200">
                                View Details
                            </a>
                            @if(auth()->user()->hasRole('Freelance') && $mission->status === 'open')
                                @if(!$mission->applications()->where('freelance_id', auth()->id())->exists())
                                    <a href="{{ route('applications.create', $mission) }}" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded text-center hover:bg-blue-700">
                                        Apply
                                    </a>
                                @else
                                    <span class="flex-1 bg-gray-300 text-gray-600 px-3 py-2 rounded text-center">
                                        Applied
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        @if(auth()->user()->hasRole('Client'))
                            <p class="text-gray-500 text-lg mb-4">You haven't posted any missions yet.</p>
                            @if(auth()->user()->hasPermissionTo('create mission'))
                                <a href="{{ route('missions.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                                    Post Your First Mission
                                </a>
                            @endif
                        @else
                            <p class="text-gray-500 text-lg">No missions found.</p>
                            <a href="{{ route('missions.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                                Browse Available Missions
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $missions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
