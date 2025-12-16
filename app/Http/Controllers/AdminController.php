<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sewa;
// use App\Models\Produk; // atau Alat jika kamu pakai nama itu

class AdminController extends Controller
{
    public function index()
    {
        $jumlahPenyewaan = Sewa::count();
        // $jumlahAlat = Produk::sum('stok'); // atau count() kalau alat tidak punya field stok
        $dataPenyewaan = Sewa::latest()->take(5)->get(); // tampilkan 5 terakhir

        return view('admin.dashboard', compact('jumlahPenyewaan', 'dataPenyewaan'));
    }
}