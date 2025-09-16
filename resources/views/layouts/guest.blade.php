<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Inventaris Olahraga') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-500 via-indigo-500 to-purple-600">

    <div class="min-h-screen flex flex-col sm:justify-center items-center p-6">
        
        <!-- Logo / Title -->
        <div class="mb-6 text-center">
            
            <h1 class="text-2xl font-bold text-white mt-4">Inventaris Olahraga</h1>
            <p class="text-sm text-gray-200">Kelola peminjaman alat olahraga dengan mudah</p>
        </div>

        <!-- Card -->
        <div class="w-full sm:max-w-md px-6 py-8 bg-white dark:bg-gray-800 shadow-2xl rounded-2xl">
            {{ $slot }}
        </div>

        <!-- Footer -->
        <p class="mt-6 text-xs text-white/80">
            &copy; {{ date('Y') }} Inventaris Olahraga. All rights reserved.
        </p>
    </div>
</body>
</html>
