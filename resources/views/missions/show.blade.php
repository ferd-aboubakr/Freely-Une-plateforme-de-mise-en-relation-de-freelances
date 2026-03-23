<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $mission->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
    @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start mb-4">
                <h1 class="text-3xl font-bold text-gray-900">{{ $mission->title }}</h1>
                <span class="px-4 py-2 rounded-full text-sm font-semibold 
                    @if($mission->status === 'open') bg-green-100 text-green-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($mission->status) }}
                </span>
            </div>

            <div class="mb-6">
                <p class="text-gray-700 text-lg leading-relaxed">{{ $mission->description }}</p>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-6">
                <div>
                    <span class="text-sm text-gray-500">Budget</span>
                    <p class="text-2xl font-bold text-green-600">${{ number_format($mission->budget, 2) }}</p>
                </div>
                <div>
                    <span class="text-sm text-gray-500">Posted by</span>
                    <p class="text-lg font-semibold">{{ $mission->client->name }}</p>
                </div>
            </div>

            <div class="flex gap-4">
                @if(auth()->user()->hasPermissionTo('edit own missions') && $mission->client_id === auth()->id())
                    <a href="{{ route('missions.edit', $mission) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        Edit Mission
                    </a>
                    <form action="{{ route('missions.destroy', $mission) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700"
                            onclick="return confirm('Are you sure you want to delete this mission?')">
                            Delete
                        </button>
                    </form>
                @endif
                
                @if(auth()->user()->hasRole('Freelance') && $mission->status === 'open')
                    @if(!$mission->applications()->where('freelance_id', auth()->id())->exists())
                        <a href="{{ route('applications.create', $mission) }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            Apply for this Mission
                        </a>
                    @else
                        <span class="bg-gray-300 text-gray-600 px-4 py-2 rounded-md">
                            You have already applied
                        </span>
                    @endif
                @endif

                @if($mission->client_id === auth()->id() || auth()->user()->hasRole('Admin'))
                    <a href="{{ route('applications.mission', $mission) }}" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
                        View Applications ({{ $mission->applications->count() }})
                    </a>
                @endif
            </div>
        </div>

        <!-- Applications Section -->
        @if(($mission->client_id === auth()->id() || auth()->user()->hasRole('Admin')) && $mission->applications->count() > 0)
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Applications</h2>
                
                <div class="space-y-4">
                    @foreach($mission->applications as $application)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="font-semibold text-lg">{{ $application->freelance->name }}</h3>
                                    <p class="text-gray-600">{{ $application->freelance->email }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-lg font-bold text-green-600">${{ number_format($application->proposed_budget, 2) }}</span>
                                    <p class="text-sm text-gray-500">Proposed budget</p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <p class="text-gray-700">{{ $application->proposal }}</p>
                            </div>
                            <div class="mt-3">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                    @if($application->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($application->status === 'accepted') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        </div>
    </div>
</x-app-layout>
