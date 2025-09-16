<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-100 leading-tight">
            ✏️ Edit Alat
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gradient-to-b from-blue-600 to-indigo-700 p-8 rounded-2xl shadow-xl">

            <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Nama alat --}}
                <div>
                    <label for="nama_alat" class="block mb-2 text-white font-semibold">Nama Alat</label>
                    <input type="text" name="nama_alat" id="nama_alat"
                           value="{{ old('nama_alat', $alat->nama_alat) }}"
                           class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white 
                                  placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                           required>
                </div>

          
            {{-- Stok --}}
<div>
    <label for="stok" class="block mb-2 text-white font-semibold">Stok</label>
    <input type="number" name="stok" id="stok"
           value="{{ old('stok', $alat->stok) }}"
           class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white 
                  placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400"
           min="0" required>
</div>

                {{-- Status alat --}}
              <div>
    <label for="status" class="block mb-2 text-white font-semibold">Status Alat</label>
    <select name="status" id="status"
            class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white
                   focus:outline-none focus:ring-2 focus:ring-yellow-400 rounded-lg"
            required>
        <option value="Baik" class="text-gray-900"
            {{ old('status', $alat->status) == 'Baik' ? 'selected' : '' }}>Baik</option>
        <option value="Rusak" class="text-gray-900"
            {{ old('status', $alat->status) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
        <option value="Dipinjam Semua" class="text-gray-900"
            {{ old('status', $alat->status) == 'Dipinjam Semua' ? 'selected' : '' }}>Dipinjam Semua</option>
    </select>
</div>

                {{-- Gambar --}}
                <div>
                    <label for="gambar" class="block mb-2 text-white font-semibold">Gambar Alat</label>
                    @if($alat->gambar)
                        <div class="mb-3">
                            <img src="{{ asset('storage/'.$alat->gambar) }}" alt="gambar alat"
                                 class="h-24 rounded-lg shadow-md border border-white/30">
                        </div>
                    @endif

                    <input type="file" name="gambar" id="gambar"
                           class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white 
                                  focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-3">
                    <a href="{{ route('alat.index') }}"
                       class="bg-gray-500 hover:bg-gray-400 px-5 py-2.5 rounded-lg text-white transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 px-5 py-2.5 rounded-lg text-white font-semibold transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
