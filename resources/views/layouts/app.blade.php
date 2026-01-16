<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ClassTrack</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Red, Black & White Theme CSS --> 
    <style>
        :root {
            --primary-red: #dc2626;
            --dark-red: #991b1b;
            --light-red: #fef2f2;
            --pure-black: #000000;
            --dark-gray: #374151;
            --medium-gray: #6b7280;
            --light-gray: #f9fafb;
            --pure-white: #ffffff;
        }

        .bg-red-gradient {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--dark-red) 100%);
        }

        .border-red-accent {
            border-color: var(--primary-red);
        }

        .text-red-accent {
            color: var(--primary-red);
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white">
    <div class="min-h-screen bg-white">
        @if(Auth::user()->user_role === 'admin')
        @include('layouts.navigation')
        @elseif(Auth::user()->user_role === 'student')
        @include('layouts.student-navigation')
        @endif


        <!-- Page Heading -->
        @isset($header)
        <header class="bg-white shadow-md border-b border-gray-200">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ $header }}
                    </h1>
                </div>
            </div>
        </header>
        @endisset

        <!-- Page Content -->
        <main class="bg-white">
            <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-50 border-t border-gray-200 mt-12">
            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-lg flex items-center justify-center shadow-sm">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h1 class="text-2xl font-bold text-gray-900">
                                    <span class="text-red-600">Class</span><span class="text-gray-900">Track</span>
                                </h1>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm">© {{ date('Y') }} All rights reserved</p>
                    </div>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-600 hover:text-red-600 hover:underline transition-colors">Privacy</a>
                        <a href="#" class="text-gray-600 hover:text-red-600 hover:underline transition-colors">Terms</a>
                        <a href="#" class="text-gray-600 hover:text-red-600 hover:underline transition-colors">Contact</a>
                        <a href="#" class="text-gray-600 hover:text-red-600 hover:underline transition-colors">Support</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>