<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-100 leading-tight">
            🔍 Detail Alat
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gradient-to-b from-blue-600 to-indigo-700 p-8 rounded-2xl shadow-xl text-white">

            <div class="grid md:grid-cols-2 gap-8 items-center">
                {{-- Informasi --}}
                <div>
                    <h3 class="text-3xl font-extrabold mb-6 border-b border-white/20 pb-2">
                        {{ $alat->nama_alat }}
                    </h3>

                    <div class="space-y-3 text-lg">
                        <p class="flex items-center gap-2">
                            <span class="text-yellow-300 text-xl">📦</span>
                            <span><strong>Stok:</strong> {{ $alat->stok }}</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <span class="text-green-300 text-xl">⚙️</span>
                            <span><strong>Status:</strong> {{ $alat->status ?? '-' }}</span>
                        </p>
                    </div>
                </div>

                {{-- Gambar --}}
                <div class="flex flex-col items-center">
                    <span class="font-semibold mb-2">🖼️ Gambar:</span>
                    @if($alat->gambar)
                        <img src="{{ asset('storage/'.$alat->gambar) }}" alt="{{ $alat->nama_alat }}"
                             class="h-56 w-56 object-cover rounded-xl border-4 border-white/30 shadow-lg hover:scale-105 transform transition">
                    @else
                        <span class="text-gray-200 italic">Belum ada gambar</span>
                    @endif
                </div>
            </div>

            {{-- Tombol --}}
            <div class="mt-8 flex justify-end">
                <a href="{{ route('dashboard') }}"
                   class="bg-gray-800/70 hover:bg-gray-700 px-6 py-2.5 rounded-lg text-white font-medium shadow-md transition">
                    ⬅️ Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
