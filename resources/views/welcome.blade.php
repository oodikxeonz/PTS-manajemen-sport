<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-gray-200 min-h-screen p-6">

    {{-- Navbar --}}
    <nav class="flex justify-between items-center mb-10 px-6 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg">
        <span class="text-lg sm:text-xl font-bold text-white tracking-wide">⚽ Inventaris Alat Olahraga</span>
        <div class="flex gap-2">
            @if(Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-white/10 rounded-lg hover:bg-white/20 transition text-white text-sm font-medium">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-white/10 rounded-lg hover:bg-white/20 transition text-white text-sm font-medium">
                        Login
                    </a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-white/10 rounded-lg hover:bg-white/20 transition text-white text-sm font-medium">
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    {{-- Hero / Banner --}}
    <div class="mb-10 p-8 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg text-center">
        <h1 class="text-3xl sm:text-4xl font-bold mb-2">Selamat Datang di Inventaris Alat Olahraga!</h1>
        <p class="text-sm sm:text-lg opacity-90">Cek stok alat olahraga favoritmu dan pinjam dengan mudah melalui form online.</p>
    </div>

    {{-- Search Bar --}}
    <div class="mb-6 flex justify-center">
        <form action="{{ route('welcome') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" placeholder="Cari alat..." 
                   class="px-4 py-2 rounded-lg w-full sm:w-64 text-gray-900 focus:outline-none">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Cari</button>
        </form>
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-600 text-white rounded-lg shadow-md text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Grid daftar alat --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($alat as $a)
            <div class="bg-gray-800/80 backdrop-blur-md rounded-xl shadow-lg overflow-hidden flex flex-col transform hover:scale-[1.03] hover:shadow-2xl hover:rotate-1 transition duration-300">
                
                {{-- Gambar Alat --}}
                @if($a->gambar)
                    <img src="{{ asset('storage/'.$a->gambar) }}" 
                         alt="{{ $a->nama_alat }}" 
                         class="w-full h-48 object-cover hover:opacity-90 transition">
                @else
                    <div class="w-full h-48 bg-gray-700 flex items-center justify-center text-gray-400">
                        Tidak ada gambar
                    </div>
                @endif

                {{-- Konten --}}
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="font-bold text-lg text-white mb-3 border-b border-gray-700 pb-2">
                        {{ $a->nama_alat }}
                    </h3>

                    {{-- Badge status --}}
                    @if($a->status === 'Baik')
                        <span class="inline-block w-fit px-3 py-1 text-xs font-semibold rounded-full mb-4 bg-green-200 text-green-900 animate-pulse">
                            Stok: {{ $a->stok }} tersedia
                        </span>
                    @elseif($a->status === 'Dipinjam Semua')
                        <span class="inline-block w-fit px-3 py-1 text-xs font-semibold rounded-full mb-4 bg-yellow-200 text-yellow-900 animate-pulse">
                            Stok habis (Dipinjam semua)
                        </span>
                    @else
                        <span class="inline-block w-fit px-3 py-1 text-xs font-semibold rounded-full mb-4 bg-red-200 text-red-900 animate-pulse">
                            Rusak
                        </span>
                    @endif

                    {{-- Tombol --}}
                    @if($a->status === 'Baik')
                        <a href="{{ route('form.create', $a->id) }}" 
                           class="mt-auto w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded-lg text-center font-medium hover:opacity-90 transition">
                            Mau pinjam? Isi form
                        </a>
                    @elseif($a->status === 'Dipinjam Semua')
                        <button disabled class="mt-auto w-full bg-yellow-600 text-white px-4 py-2 rounded-lg opacity-70 cursor-not-allowed">
                            Stok habis
                        </button>
                    @else
                        <button disabled class="mt-auto w-full bg-red-600 text-white px-4 py-2 rounded-lg opacity-70 cursor-not-allowed">
                            Rusak
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $alat->links() }}
    </div>

    {{-- Footer --}}
    <footer class="mt-12 text-center text-gray-400 text-sm">
        &copy; 2025 Inventaris Alat Olahraga. Dibuat dengan 💖 oleh Tim RPL.
    </footer>

</body>
</html>
