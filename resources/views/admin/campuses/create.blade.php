<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create Campus</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('admin.campuses.store') }}">
            @csrf

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
                    <ul class="text-red-600 text-sm list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Campus Name
                    </label>
                    <input
                        type="text"
                        name="campus_name"
                        required
                        value="{{ old('campus_name') }}"
                        class="mt-1 border w-full p-2 rounded-md"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Location
                    </label>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location') }}"
                        class="mt-1 border w-full p-2 rounded-md"
                    >
                </div>

            </div>

            <div class="mt-6">
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium">
                    Save Campus
                </button>

                <a href="{{ route('admin.campuses.index') }}"
                    class="ml-3 bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
