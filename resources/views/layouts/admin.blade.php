<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Admin - Fixlo')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 text-gray-900 antialiased font-sans flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-gray-900 text-white flex flex-col hidden md:flex flex-shrink-0">
            <div class="h-16 flex items-center px-6 border-b border-gray-800">
                <a href="/admin" class="flex items-center gap-2"><img src="/images/fixlo-logo-white.png" alt="Fixlo" class="h-7 w-auto"><span class="text-[10px] bg-slate-800 text-slate-300 font-bold px-2 py-0.5 rounded border border-slate-700">Admin</span></a>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors">
                    Dashboard
                </a>
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Devices</p>
                </div>
                <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Categories</a>
                <a href="{{ route('admin.brands.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Brands</a>
                <a href="{{ route('admin.devices.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Devices</a>
                <a href="{{ route('admin.problems.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Problems</a>
                
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Content</p>
                </div>
                <a href="{{ route('admin.guides.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Repair Guides</a>
                <a href="{{ route('admin.troubleshoot.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Troubleshooting</a>
                <a href="{{ route('admin.tools.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Tools</a>
                <a href="{{ route('admin.parts.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Parts</a>
                
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">System</p>
                </div>
                <a href="{{ route('admin.service-centers.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Service Centers</a>
                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">Users</a>
            </nav>
            <div class="p-4 border-t border-gray-800">
                <a href="/" class="flex items-center text-sm text-gray-400 hover:text-white transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Site
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-10">
                <div class="flex items-center md:hidden">
                    <span class="text-xl font-bold text-gray-900">Fixlo Admin</span>
                </div>
                <div class="flex-1"></div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-gray-900 transition-colors">Log out</button>
                    </form>
                </div>
            </header>
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                @yield('content')
            </main>
        </div>
    </body>
</html>
