<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
<div class="min-h-screen flex bg-gray-100 dark:bg-gray-900">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-b from-blue-600 to-indigo-700 text-white shadow-lg">
        <!-- Logo -->
        <div class="p-6 border-b border-white/20">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold">🏀 Inventaris</a>
        </div>

        <!-- Menu -->
        <nav class="p-4 space-y-2">
            <a href="{{ route('dashboard') }}"
               class="block p-3 rounded-lg hover:bg-white/20 transition {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                🏠 Dashboard
            </a>
            <a href="{{ route('form.index') }}"
               class="block p-3 rounded-lg hover:bg-white/20 transition {{ request()->routeIs('form.*') ? 'bg-white/20' : '' }}">
                📋 Daftar Pinjaman
            </a>
            @if(Auth::user()->role == 'admin')
            <a href="{{ route('alat.index') }}"
               class="block p-3 rounded-lg hover:bg-white/20 transition {{ request()->routeIs('alat.*') ? 'bg-white/20' : '' }}">
                ⚙️ Kelola Alat
            </a>
            @endif
            <a href="{{ route('profile.edit') }}"
               class="block p-3 rounded-lg hover:bg-white/20 transition {{ request()->routeIs('profile.edit') ? 'bg-white/20' : '' }}">
                👤 Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left p-3 rounded-lg hover:bg-red-600/80 transition">
                    🚪 Logout
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-h-screen">
        <!-- Topbar -->
        <header class="bg-white dark:bg-gray-800 shadow p-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                {{ $header ?? 'Dashboard' }}
            </h1>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600 dark:text-gray-300">{{ Auth::user()->name }}</span>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
                     class="w-8 h-8 rounded-full border" alt="avatar">
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6 flex-1">
            {{ $slot }}
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
