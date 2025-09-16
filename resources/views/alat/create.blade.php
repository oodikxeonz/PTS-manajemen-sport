<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-2 rounded-lg shadow-md inline-block">
            ➕ Tambah Alat
        </h2>
    </x-slot>

    <div class="py-10 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gradient-to-b from-blue-600 to-indigo-700 p-8 rounded-2xl shadow-2xl">

            {{-- Error alert --}}
            @if($errors->any())
                <div class="bg-red-600/90 p-4 rounded-lg mb-6 text-white shadow-md">
                    <ul class="list-disc pl-6 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Nama Alat --}}
                <div>
                    <label class="block mb-2 text-white font-semibold">Nama Alat</label>
                    <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" required
                           class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-gray-300
                                  focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
                </div>

                {{-- Stok --}}
                <div>
                    <label class="block mb-2 text-white font-semibold">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok') }}" min="0" required
                           class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-gray-300
                                  focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
                </div>

                {{-- Status --}}
               <div>
    <label class="block mb-2 text-white font-semibold">Status</label>
    <select name="status"
            class="w-full px-4 py-3 bg-white text-gray-900 border border-white/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
        <option value="" disabled {{ old('status') ? '' : 'selected' }}>Pilih status</option>
        <option value="Baik" {{ old('status') == 'Baik' ? 'selected' : '' }}>Baik</option>
        <option value="Rusak" {{ old('status') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
        <option value="Dipinjam Semua" {{ old('status') == 'Dipinjam Semua' ? 'selected' : '' }}>Dipinjam Semua</option>
    </select>
</div>


                {{-- Gambar --}}
                <div>
                    <label class="block mb-2 text-white font-semibold">Gambar (opsional)</label>
                    <input type="file" name="gambar" accept="image/*"
                           class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-yellow-500 file:text-white hover:file:bg-yellow-600
                                  focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-3">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-1 bg-gray-500 hover:bg-gray-400 px-5 py-2.5 rounded-lg text-white transition">
                        ↩ Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-1 bg-yellow-500 hover:bg-yellow-600 px-5 py-2.5 rounded-lg text-white font-semibold transition">
                        💾 Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
