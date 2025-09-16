<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-6">
        <h2 class="text-3xl font-bold mb-6 text-yellow-400">📊 Daftar Peminjaman</h2>

        {{-- Alert --}}
        @if(session('success'))
            <div class="bg-green-600/90 text-white p-4 rounded-lg mb-6 shadow-md">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-600/90 text-white p-4 rounded-lg mb-6 shadow-md">
                <ul class="list-disc pl-6 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-x-auto shadow-xl rounded-2xl border border-gray-700">
            <table class="w-full text-sm text-left text-gray-300">
                <thead class="text-xs uppercase bg-gradient-to-r from-gray-800 to-gray-700 text-gray-200">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Alat</th>
                        <th class="px-6 py-3">Nama Peminjam</th>
                        <th class="px-6 py-3">Jumlah</th>
                        <th class="px-6 py-3">Tanggal Pinjam</th>
                        <th class="px-6 py-3">Tanggal Kembali</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($form as $index => $pinjam)
                        <tr class="border-b border-gray-700 {{ $index % 2 == 0 ? 'bg-gray-800/60' : 'bg-gray-900/60' }} hover:bg-gray-700/80 transition">
                            <td class="px-6 py-4">{{ $form->firstItem() + $index }}</td>
                            <td class="px-6 py-4">{{ $pinjam->alat->nama_alat ?? '❌ Tidak ditemukan' }}</td>
                            <td class="px-6 py-4">{{ $pinjam->nama_peminjam }}</td>
                            <td class="px-6 py-4">{{ $pinjam->jumlah }}</td>
                            <td class="px-6 py-4">{{ $pinjam->tanggal_pinjam }}</td>
                            <td class="px-6 py-4">{{ $pinjam->tanggal_kembali }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-lg font-medium
                                    {{ $pinjam->status == 'approved' ? 'bg-green-600/80 text-white' : ($pinjam->status == 'declined' ? 'bg-red-600/80 text-white' : 'bg-yellow-600/80 text-white') }}">
                                    {{ ucfirst($pinjam->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 flex gap-2 justify-center">
                                @if($pinjam->status == 'pending')
                                    <form action="{{ route('form.approve', $pinjam->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-green-600 hover:bg-green-500 px-3 py-1 rounded-lg text-white transition">
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('form.decline', $pinjam->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-red-600 hover:bg-red-500 px-3 py-1 rounded-lg text-white transition">
                                            Decline
                                        </button>
                                    </form>
                                @else
                                    {{-- Tombol hapus setelah approved/declined --}}
                                    <form action="{{ route('form.destroy', $pinjam->id) }}" method="POST" onsubmit="return confirm('Yakin hapus peminjaman ini & kembalikan stok?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-gray-600 hover:bg-gray-500 px-3 py-1 rounded-lg text-white transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-6 text-center text-gray-400 italic">
                                Belum ada peminjaman
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol hapus semua --}}
        @if($form->count() > 0)
            <div class="mt-6 flex justify-end">
                <form action="{{ route('form.destroyAll') }}" method="POST" onsubmit="return confirm('Yakin hapus SEMUA peminjaman & kembalikan stok?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-700 hover:bg-red-600 px-5 py-2 rounded-lg text-white font-semibold transition">
                        Hapus Semua
                    </button>
                </form>
            </div>
        @endif

        {{-- Pagination --}}
        <div class="mt-6 flex justify-center">
            {{ $form->links('pagination::tailwind') }}
        </div>
    </div>
</x-app-layout>
