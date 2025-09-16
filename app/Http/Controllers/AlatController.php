<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    // Dashboard menampilkan semua Alat dengan search & pagination
    public function index(Request $request)
    {
        $query = Alat::query();

        if ($request->filled('search')) {
            $query->where('nama_alat', 'like', "%{$request->search}%");
        }

        $alat = $query->latest()->paginate(5)->withQueryString();

        return view('dashboard', compact('alat'));
    }

    // Halaman welcome
    public function welcome()
    {
          $alat = Alat::whereIn('status', ['Baik', 'Dipinjam Semua'])
                ->latest()
                ->paginate(6);

    return view('welcome', compact('alat'));
    }

    // Form tambah alat
    public function create()
    {
        return view('alat.create');
    }

    // Simpan alat baru
    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_alat' => 'required|string|max:255',
        'stok'      => 'required|integer|min:0',
        'status'    => 'required|string|in:Baik,Rusak,Dipinjam Semua',
        'gambar'    => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('gambar')) {
        $validated['gambar'] = $request->file('gambar')->store('alat', 'public');
    }

    Alat::create($validated);

    return redirect()->route('dashboard')->with('success', 'Alat berhasil ditambahkan!');
}


    // Edit Alat
    public function edit(Alat $alat)
    {
        return view('alat.edit', compact('alat'));
    }

    // Update barang
   public function update(Request $request, Alat $alat)
{
    $validated = $request->validate([
        'nama_alat' => 'required|string|max:255',
        'stok'      => 'required|integer|min:0',
        'status'    => 'required|string|in:Baik,Rusak,Dipinjam Semua',
        'gambar'    => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('gambar')) {
        // hapus gambar lama
        if ($alat->gambar && \Storage::disk('public')->exists($alat->gambar)) {
            \Storage::disk('public')->delete($alat->gambar);
        }
        $validated['gambar'] = $request->file('gambar')->store('alat', 'public');
    }

    $alat->update($validated);

    return redirect()->route('dashboard')->with('success', 'Alat berhasil diperbarui!');
}


    // Hapus alat
    public function destroy(Alat $alat)
    {
        $alat->delete();
        return redirect()->route('dashboard')->with('success', 'Alat berhasil dihapus!');
    }

    // Tampilkan detail alat
    public function show(Alat $alat)
    {
        return view('alat.show', compact('alat'));
    }
}
