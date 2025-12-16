<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sewa extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'email', 'telepon', 'nama_produk', 'tanggal_mulai', 'tanggal_selesai', 'catatan', 'harga', 'total_harga'];


}
