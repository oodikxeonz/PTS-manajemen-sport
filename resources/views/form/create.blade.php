<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-900 via-gray-900 to-indigo-900 text-gray-200 min-h-screen flex items-center justify-center">

    <div class="bg-gray-800/90 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-lg">
        <h2 class="text-2xl font-bold text-yellow-400 mb-6 text-center">📋 Form Pinjam Alat Olahraga</h2>

        {{-- Error --}}
        @if($errors->any())
            <div class="bg-red-600/90 p-4 rounded-lg mb-5 text-white shadow">
                <ul class="list-disc pl-6 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('form.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="alat_id" value="{{ $alat->id }}">

            {{-- Nama Alat --}}
            <div>
                <label class="block mb-2 font-semibold">Nama Alat</label>
                <input type="text" value="{{ $alat->nama_alat }}" disabled
                       class="w-full px-4 py-3 bg-gray-700/70 border border-gray-600 rounded-lg text-gray-300">
            </div>

            {{-- Nama Peminjam --}}
            <div>
                <label class="block mb-2 font-semibold">Nama Peminjam</label>
                <input type="text" name="nama_peminjam" value="{{ old('nama_peminjam') }}" required
                       class="w-full px-4 py-3 bg-gray-700/70 border border-gray-600 rounded-lg text-gray-300 
                              focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            {{-- Jumlah --}}
            <div>
                <label class="block mb-2 font-semibold">Jumlah</label>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" max="{{ $alat->stok }}" required
                       class="w-full px-4 py-3 bg-gray-700/70 border border-gray-600 rounded-lg text-gray-300 
                              focus:outline-none focus:ring-2 focus:ring-yellow-400">
                <small class="text-gray-400">Stok tersedia: {{ $alat->stok }}</small>
            </div>

            {{-- Tanggal Pinjam --}}
            <div>
                <label class="block mb-2 font-semibold">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}" required
                       class="w-full px-4 py-3 bg-gray-700/70 border border-gray-600 rounded-lg text-gray-300 
                              focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            {{-- Tanggal Kembali --}}
            <div>
                <label class="block mb-2 font-semibold">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" required
                       class="w-full px-4 py-3 bg-gray-700/70 border border-gray-600 rounded-lg text-gray-300 
                              focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('welcome') }}" 
                   class="bg-gray-600 hover:bg-gray-500 px-5 py-2.5 rounded-lg transition text-white">
                    Batal
                </a>
                <button type="submit" 
                        class="bg-green-600 hover:bg-green-500 px-5 py-2.5 rounded-lg transition text-white font-semibold">
                    ✅ Pinjam
                </button>
            </div>
        </form>
    </div>
</body>
</html>
