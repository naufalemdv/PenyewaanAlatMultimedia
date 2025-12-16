<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Sewa;
use Illuminate\Http\Request;

class SewaController extends Controller
{
    // Tampilkan form penyewaan
    public function create(Request $request)
    {
        $product = $request->query('produk'); // ambil nama produk dari query string
        $harga = $request->query('harga');    // ambil harga dari query string

        return view('rental.form', compact('product', 'harga'));
    }

    // Admin - Tampilkan semua data penyewaan
    public function index()
    {
        $dataPenyewaan = Sewa::latest()->get();
        return view('admin.penyewaan', compact('dataPenyewaan'));
    }

    // Simpan data penyewaan ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|string|max:20',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string',
        ]);

        // Hitung jumlah hari dan total harga
        $tanggal_mulai = new \DateTime($request->tanggal_mulai);
        $tanggal_selesai = new \DateTime($request->tanggal_selesai);
        $jumlah_hari = $tanggal_mulai->diff($tanggal_selesai)->days + 1;
        $total_harga = $request->harga * $jumlah_hari;

        // Simpan data sewa
        $sewa = new Sewa($validated);
        $sewa->total_harga = $total_harga;
        $sewa->no_pesanan = 'SEWA-2025' . strtoupper(uniqid());
        $sewa->save();

        return redirect()->route('sewa.invoice', $sewa->id);
    }

    // Update data penyewaan
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|string|max:20',
            'nama_produk' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string',
        ]);

        $sewa = Sewa::findOrFail($id);

        // Hitung ulang total harga berdasarkan tanggal
        $tanggal_mulai = new \DateTime($request->tanggal_mulai);
        $tanggal_selesai = new \DateTime($request->tanggal_selesai);
        $jumlah_hari = $tanggal_mulai->diff($tanggal_selesai)->days + 1;

        $harga = $sewa->harga ?? 0;
        $total_harga = $harga * $jumlah_hari;

        $sewa->update(array_merge($validated, [
            'total_harga' => $total_harga,
        ]));

        return redirect()->route('sewa.index')->with('success', 'Data berhasil diupdate');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $sewa = Sewa::findOrFail($id);
        return view('sewa.edit', compact('sewa'));
    }

    // Hapus data penyewaan
    public function destroy($id)
    {
        $sewa = Sewa::findOrFail($id);
        $sewa->delete();

        return redirect()->route('sewa.index')->with('success', 'Data berhasil dihapus');
    }

    // Generate Invoice PDF
    public function invoice($id)
    {
        $sewa = Sewa::findOrFail($id);
        $pdf = Pdf::loadView('invoice', compact('sewa'));

        return $pdf->download('invoice-pemesanan.pdf');
    }
}
