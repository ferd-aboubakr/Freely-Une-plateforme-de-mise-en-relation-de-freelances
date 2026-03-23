<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Apply for Mission
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <p class="text-gray-600">Submit your proposal for: {{ $mission->title }}</p>
            </div>

    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
                <h3 class="text-xl font-semibold mb-3">Mission Details</h3>
                <p class="text-gray-700 mb-3">{{ $mission->description }}</p>
                <div class="flex gap-6 text-sm">
                    <span><strong>Budget:</strong> ${{ number_format($mission->budget, 2) }}</span>
                    <span><strong>Posted by:</strong> {{ $mission->client->name }}</span>
                </div>
            </div>

            <form action="{{ route('applications.store', $mission) }}" method="POST">
                @csrf
                
                <div class="bg-white shadow-md rounded-lg p-6">
                    <div class="mb-6">
                        <label for="proposal" class="block text-sm font-medium text-gray-700 mb-2">Your Proposal</label>
                        <textarea name="proposal" id="proposal" rows="8"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Explain why you're the right person for this job, your approach, timeline, etc..."
                            required>{{ old('proposal') }}</textarea>
                        @error('proposal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="proposed_budget" class="block text-sm font-medium text-gray-700 mb-2">Your Proposed Budget ($)</label>
                        <input type="number" name="proposed_budget" id="proposed_budget" step="0.01" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter your proposed budget"
                            value="{{ old('proposed_budget') }}" required>
                        <p class="mt-1 text-sm text-gray-500">The client's budget is ${{ number_format($mission->budget, 2) }}</p>
                        @error('proposed_budget')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
                            Submit Application
                        </button>
                        <a href="{{ route('missions.show', $mission) }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
