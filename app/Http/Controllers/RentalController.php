<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function create()
    {
        return view('rental.form');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string',
            'email' => 'required|email',
            'tanggal_sewa' => 'required|date',
            'kamera' => 'required|string'
        ]);

        // Simpan ke database (nanti kita buat modelnya)
        // Contoh hanya untuk tes sementara
        return redirect()->route('rental.form')->with('success', 'Penyewaan berhasil dikirim!');
    }
}
