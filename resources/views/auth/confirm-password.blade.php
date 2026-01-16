<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <!-- Logo Section -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-md">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                <div class="text-left">
                    <h1 class="text-2xl font-bold text-gray-900">
                        <span class="text-red-600">Class</span><span class="text-gray-900">Track</span>
                    </h1>
                </div>
            </div>
        </div>

        <!-- Confirm Password Form Card -->
        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 max-w-md w-full">
            <h2 class="text-xl font-bold text-gray-900 text-center mb-2">Confirm Password</h2>
            <p class="text-gray-600 text-center mb-6 text-sm">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <!-- Password -->
                <div class="mb-8">
                    <x-input-label for="password" :value="__('Password')" class="text-gray-900 font-medium mb-2 text-sm" />
                    <x-text-input id="password"
                        class="block w-full bg-white text-gray-900 border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm rounded-lg px-4 py-3"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
                </div>

                <!-- Confirm Button -->
                <div class="mb-6">
                    <x-primary-button class="w-full justify-center bg-red-600 hover:bg-red-700 focus:bg-red-700 text-white font-semibold py-3 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                        {{ __('Confirm') }}
                    </x-primary-button>
                </div>

                <!-- Cancel Link -->
                <div class="text-center pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-600">
                        Changed your mind?
                        <a href="{{ url()->previous() }}" class="font-semibold text-red-600 hover:text-red-800 hover:underline transition-colors">
                            Go Back
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>