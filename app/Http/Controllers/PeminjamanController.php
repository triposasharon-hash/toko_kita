<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman milik anggota
    public function index()
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->with('buku')
            ->latest()
            ->get();

        return view('peminjaman.index', compact('peminjaman'));
    }

    // Menampilkan form peminjaman
    public function create()
{
    $bukus = Buku::all();

    return view('peminjaman.create', compact('bukus'));
}

    // Menyimpan data peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'durasi' => 'required|integer|min:1',
        ]);

        // Perhitungan biaya
        if ($request->durasi <= 3) {
            $biaya = 0;
        } else {
            $biaya = ($request->durasi - 3) * 2000;
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'durasi' => $request->durasi,
            'biaya' => $biaya,
            'status' => 'Menunggu Konfirmasi Pustakawan',
        ]);

        return redirect('/peminjaman')
            ->with('success', 'Peminjaman berhasil dibuat.');
    }

    // Halaman admin/pustakawan
    public function adminIndex()
    {
        $peminjaman = Peminjaman::with('user', 'buku')
            ->latest()
            ->get();

        return view('peminjaman.admin', compact('peminjaman'));
    }

    // Update status peminjaman
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Konfirmasi Pustakawan,Sedang Dipinjam,Sudah Dikembalikan',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status' => $request->status,
        ]);

        return redirect()->back()
            ->with('success', 'Status peminjaman berhasil diperbarui.');
    }
}