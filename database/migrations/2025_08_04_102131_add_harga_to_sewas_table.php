<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            // Pastikan kolom 'nama_produk' ada sebelum menambahkan kolom lainnya
            if (!Schema::hasColumn('sewas', 'nama_produk')) {
                $table->string('nama_produk')->nullable();
            }

            // Tambahkan kolom harga & total_harga jika belum ada
            if (!Schema::hasColumn('sewas', 'harga')) {
                $table->integer('harga')->nullable();
            }

            if (!Schema::hasColumn('sewas', 'total_harga')) {
                $table->integer('total_harga')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('sewas', function (Blueprint $table) {
            // Hapus kolom jika ada
            if (Schema::hasColumn('sewas', 'nama_produk')) {
                $table->dropColumn('nama_produk');
            }

            if (Schema::hasColumn('sewas', 'harga')) {
                $table->dropColumn('harga');
            }

            if (Schema::hasColumn('sewas', 'total_harga')) {
                $table->dropColumn('total_harga');
            }
        });
    }
};
