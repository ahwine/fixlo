<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Fixlo - Understand. Diagnose. Repair.')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 text-gray-900 antialiased font-sans selection:bg-blue-600 selection:text-white flex flex-col min-h-screen">
        <header class="w-full bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="/" class="text-2xl font-bold tracking-tight text-blue-600">Fixlo</a>
                    </div>
                    <nav class="hidden md:flex space-x-8">
                        <a href="/devices" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">Devices</a>
                        <a href="/troubleshoot" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">Troubleshoot</a>
                        <a href="/repair-guides" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">Guides</a>
                        <a href="/service-centers" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">Service Centers</a>
                    </nav>
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">Log in</a>
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition-colors">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="bg-white border-t border-gray-100 py-12 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <span class="text-xl font-bold text-gray-900">Fixlo</span>
                    <p class="text-sm text-gray-500 mt-2">Understand. Diagnose. Repair.</p>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-gray-900 transition-colors">About</a>
                    <a href="#" class="text-gray-400 hover:text-gray-900 transition-colors">Terms</a>
                    <a href="#" class="text-gray-400 hover:text-gray-900 transition-colors">Privacy</a>
                </div>
            </div>
        </footer>
    </body>
</html>

