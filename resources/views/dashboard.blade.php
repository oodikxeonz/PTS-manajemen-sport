<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-2 rounded-lg shadow-md inline-block">
            🏋️ Dashboard Alat Olahraga
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        {{-- Tombol tambah & search --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-6">
            <a href="{{ route('alat.create') }}" 
               class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg shadow hover:scale-105 transform transition">
                ➕ Tambah Alat
            </a>

            <form method="GET" action="{{ route('dashboard') }}" class="relative w-full md:w-72">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari alat..." 
                       class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg shadow focus:ring-2 focus:ring-indigo-500">
            </form>
        </div>

        {{-- Tabel --}}
        <div class="mt-4 relative overflow-x-auto shadow-lg sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-700 dark:text-gray-200">
                <thead class="text-xs uppercase bg-gradient-to-r from-gray-800 to-gray-700 text-gray-200 sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Alat</th>
                        <th class="px-6 py-3">Stok</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Gambar</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alat as $a)
                        <tr class="odd:bg-white even:bg-gray-50 dark:odd:bg-gray-900 dark:even:bg-gray-800 hover:scale-[1.01] hover:shadow-md transition">
                            <td class="px-6 py-4">{{ $alat->firstItem() + $loop->index }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ $a->nama_alat }}
                            </td>
                            <td class="px-6 py-4">{{ $a->stok }}</td>
                            <td class="px-6 py-4">
                                @if($a->status === 'Baik')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1 bg-gradient-to-r from-green-400 to-green-600 text-white shadow">
                                        ✅ Baik
                                    </span>
                                @elseif($a->status === 'Dipinjam Semua')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1 bg-gradient-to-r from-yellow-400 to-yellow-600 text-white shadow">
                                        ⚠️ Dipinjam Semua
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1 bg-gradient-to-r from-red-400 to-red-600 text-white shadow">
                                        ❌ Rusak
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($a->gambar)
                                    <img src="{{ asset('storage/'.$a->gambar) }}" alt="{{ $a->nama_alat }}" 
                                         class="h-12 w-12 object-cover rounded-md border shadow hover:scale-110 transition">
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex items-center justify-center gap-2">
                                <a href="{{ route('alat.show', $a->id) }}" 
                                   class="px-3 py-1 text-xs rounded-md bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                    Detail
                                </a>
                                <a href="{{ route('alat.edit', $a->id) }}" 
                                   class="px-3 py-1 text-xs rounded-md bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition">
                                    Edit
                                </a>
                                <form action="{{ route('alat.destroy', $a->id) }}" method="POST" 
                                      onsubmit="return confirm('Yakin hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 text-xs rounded-md bg-red-100 text-red-700 hover:bg-red-200 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-6 text-center text-gray-500 dark:text-gray-400">
                                Belum ada Alatnya
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $alat->links('pagination::tailwind') }}
        </div>
    </div>
</x-app-layout>
