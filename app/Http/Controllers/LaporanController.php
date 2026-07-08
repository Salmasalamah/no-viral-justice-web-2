<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    // --- FUNGSI UNTUK WARGA (Dashboard) ---
    public function index()
    {
        // Menampilkan laporan milik user yang sedang login saja
        $laporans = Laporan::where('user_id', Auth::id())->latest()->get();
        return view('dashboard', compact('laporans'));
    }

    // Fungsi untuk Simpan Laporan Warga
    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Menyimpan file ke folder storage/app/public/laporan
        $fotoPath = $request->hasFile('foto') ? $request->file('foto')->store('laporan', 'public') : null;

        Laporan::create([
            'user_id'   => Auth::id(),
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'foto'      => $fotoPath,
            'status'    => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil dibuat!');
    }

    // --- FUNGSI UNTUK ADMIN ---

    // 1. Fungsi untuk Admin melihat semua laporan
    public function adminIndex()
    {
        // Menggunakan 'with' agar relasi user dimuat (mencegah error saat memanggil $laporan->user->name)
        $laporans = Laporan::with('user')->latest()->get();
        return view('admin.index', compact('laporans'));
    }

    // 2. Fungsi untuk Admin mengubah status dan memberikan balasan
    public function updateStatus(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        // Validasi input dari form admin
        $request->validate([
            'status'  => 'required|in:pending,proses,selesai',
            'balasan' => 'nullable|string',
        ]);

        // Update ke database
        $laporan->update([
            'status'  => $request->status,
            'balasan' => $request->balasan,
        ]);

        return redirect()->route('admin.index')->with('success', 'Laporan berhasil diperbarui!');
    }
}