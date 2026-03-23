<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Applications for "{{ $mission->title }}"
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <p class="text-gray-600">Review and manage applications for your mission.</p>
            </div>

    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <span class="text-sm text-gray-500">Mission Budget</span>
                        <p class="text-xl font-bold text-green-600">${{ number_format($mission->budget, 2) }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Total Applications</span>
                        <p class="text-xl font-bold">{{ $applications->count() }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Posted</span>
                        <p class="text-xl font-bold">{{ $mission->created_at->format('M j, Y') }}</p>
                    </div>
                </div>
            </div>

            @forelse($applications as $application)
                <div class="bg-white shadow-md rounded-lg p-6 mb-4">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h3 class="text-xl font-semibold mr-3">{{ $application->freelance->name }}</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                    @if($application->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($application->status === 'accepted') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                            <p class="text-gray-600 mb-3">{{ $application->freelance->email }}</p>
                            <div class="text-sm text-gray-500 mb-3">
                                Applied on {{ $application->created_at->format('M j, Y \a\t g:i A') }}
                            </div>
                        </div>
                        <div class="text-right ml-6">
                            <div class="text-2xl font-bold text-green-600">${{ number_format($application->proposed_budget, 2) }}</div>
                            <p class="text-sm text-gray-500">Proposed budget</p>
                            
                            @if($application->status === 'pending')
                                <div class="mt-3 space-x-2">
                                    <button class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                        Accept
                                    </button>
                                    <button class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                        Reject
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="border-t pt-4">
                        <h4 class="font-semibold mb-2">Proposal:</h4>
                        <p class="text-gray-700">{{ $application->proposal }}</p>
                    </div>
                </div>
            @empty
                <div class="bg-white shadow-md rounded-lg p-12 text-center">
                    <p class="text-gray-500 text-lg">No applications yet.</p>
                </div>
            @endforelse

            <div class="mt-6">
                <a href="{{ route('missions.show', $mission) }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
                    Back to Mission
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
