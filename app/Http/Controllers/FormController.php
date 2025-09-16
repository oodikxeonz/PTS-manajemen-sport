<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Alat;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index()
{
    // Ambil data form beserta relasi alat
    // dan paginate 10 data per halaman
    $form = Form::with('alat')->latest()->paginate(10);


    return view('form.index', compact('form'));
}
    public function destroy($id)
{
    $pinjam = Form::findOrFail($id);

    if ($pinjam->alat && $pinjam->status == 'approved') {
        $pinjam->alat->stok += $pinjam->jumlah;

        // Status otomatis kecuali kalau sudah Rusak (manual admin)
        if ($pinjam->alat->status !== 'Rusak') {
            if ($pinjam->alat->stok > 0) {
                $pinjam->alat->status = 'Baik'; // stok ada, bisa dipinjam
            } else {
                $pinjam->alat->status = 'Dipinjam Semua'; // stok 0, ditampilkan tapi tidak bisa dipinjam
            }
        }

        $pinjam->alat->save();
    }

    $pinjam->delete();

    return redirect()->route('dashboard')->with('success', 'Peminjaman berhasil dihapus ✅');
}




public function destroyAll()
{
    $forms = Form::all();

    foreach ($forms as $pinjam) {
        if ($pinjam->alat && $pinjam->status == 'approved') {
            $pinjam->alat->stok += $pinjam->jumlah;

            if ($pinjam->alat->status !== 'Rusak') {
                if ($pinjam->alat->stok > 0) {
                    $pinjam->alat->status = 'Baik';
                } else {
                    $pinjam->alat->status = 'Dipinjam Semua';
                }
            }

            $pinjam->alat->save();
        }

        $pinjam->delete();
    }

    return redirect()->route('dashboard')->with('success', 'Semua peminjaman berhasil dihapus ✅');
}







    public function create($id)
    {
        $alat = Alat::findOrFail($id);
        return view('form.create', compact('alat'));
    }

    public function approve($id)
{
    $form = Form::findOrFail($id);
    $alat = $form->alat;

    if ($alat->stok < $form->jumlah) {
        return back()->withErrors(['stok' => 'Stok tidak cukup untuk disetujui.']);
    }

    $form->status = 'approved';
    $form->save();

    // Kurangi stok alat
    $alat->stok -= $form->jumlah;

    // Update status otomatis HANYA kalau status sekarang bukan Rusak
    if ($alat->status !== 'Rusak') {
        if ($alat->stok == 0) {
            $alat->status = 'Dipinjam Semua';
        } else {
            $alat->status = 'Baik';
        }
    }

    $alat->save();

    return back()->with('success', 'Peminjaman disetujui dan stok berkurang.');
}


    public function decline($id)
{
    $form = Form::findOrFail($id);

    $form->status = 'declined';
    $form->save();

    // Balikin stok
    $alat = $form->alat;
    $alat->stok += $form->jumlah;

    if ($alat->status !== 'Rusak') {
        if ($alat->stok == 0) {
            $alat->status = 'Dipinjam Semua';
        } else {
            $alat->status = 'Baik';
        }
    }

    $alat->save();

    return back()->with('success', 'Peminjaman ditolak dan stok dikembalikan.');
}


    public function store(Request $request)
    {
        // Ambil alat dulu supaya bisa dipakai di validasi
        $alat = Alat::findOrFail($request->alat_id);

        $request->validate([
            'alat_id'        => 'required|exists:alat,id',
            'nama_peminjam'  => 'required|string|max:255',
            'jumlah'         => 'required|integer|min:1|max:' . $alat->stok,
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_pinjam',
        ], [
            'jumlah.max' => 'Jumlah tidak boleh lebih dari stok tersedia (' . $alat->stok . ').'
        ]);

        Form::create([
            'alat_id'        => $request->alat_id,
            'nama_peminjam'  => $request->nama_peminjam,
            'jumlah'         => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali'=> $request->tanggal_kembali,
            'status'         => 'pending', // default
        ]);

        return redirect()->route('welcome')->with('success', 'Peminjaman berhasil diajukan, menunggu persetujuan.');
    }
}
