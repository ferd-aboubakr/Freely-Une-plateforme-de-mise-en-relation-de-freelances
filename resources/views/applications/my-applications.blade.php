<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Applications
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <p class="text-gray-600">Track all your mission applications here.</p>
            </div>

    @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-md rounded-lg">
                @forelse($applications as $application)
                    <div class="p-6 border-b border-gray-200 last:border-b-0">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold mb-2">
                                    <a href="{{ route('missions.show', $application->mission) }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $application->mission->title }}
                                    </a>
                                </h3>
                                <p class="text-gray-600 mb-2">{{ Str::limit($application->proposal, 150) }}</p>
                                <div class="flex gap-4 text-sm text-gray-500">
                                    <span>Posted by: {{ $application->mission->client->name }}</span>
                                    <span>Applied: {{ $application->created_at->format('M j, Y') }}</span>
                                </div>
                            </div>
                            <div class="text-right ml-6">
                                <div class="text-lg font-bold text-green-600">${{ number_format($application->proposed_budget, 2) }}</div>
                                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold 
                                    @if($application->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($application->status === 'accepted') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <p class="text-gray-500 text-lg">You haven't applied to any missions yet.</p>
                        <a href="{{ route('missions.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                            Browse Available Missions
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $applications->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
