<link rel="stylesheet" href="{{ asset('css/sewa-form.css') }}">
@extends('layouts.app') {{-- pastikan kamu punya file layouts/app.blade.php --}}
@section('content')
<a href="/home" class="animated-button">← Kembali ke Halaman Utama</a>

<style>
    .animated-button {
        display: inline-block;
        padding: 8px 16px; /* diperkecil dari sebelumnya */
        background: linear-gradient(135deg, #2d89ef, #1c5db3);
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px; /* diperkecil sedikit */
        box-shadow: 0 4px 12px rgba(45, 137, 239, 0.25);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        margin-top: 20px; /* jarak dari atas */
        margin-bottom: 20px; /* jarak bawah sebelum form */
    }

    .animated-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -75%;
        width: 50%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        transform: skewX(-25deg);
        transition: 0.5s;
    }

    .animated-button:hover::before {
        left: 130%;
    }

    .animated-button:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 16px rgba(28, 93, 179, 0.35);
    }
</style>



<div class="container py-4">
    <h2>Form Penyewaan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('sewa.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama:</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>No. Telepon:</label>
            <input type="text" name="telepon" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Produk yang disewa:</label>
            <input type="text" name="nama_produk" value="{{ $product ?? '' }}" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label>Tanggal Mulai:</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai:</label>
            <input type="date" name="tanggal_selesai" class="form-control" required>
        </div>

        <input type="hidden" name="harga" id="harga" value="{{ $harga ?? 0 }}">

        <div class="mb-3">
            <label>Total Harga:</label>
            <input type="text" id="total_harga" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label>Catatan:</label>
            <textarea name="catatan" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Penyewaan</button>
    </form>
</div>

{{-- Script untuk menghitung total harga berdasarkan lama sewa --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const hargaInput = document.getElementById('harga');
        const mulaiInput = document.querySelector('input[name="tanggal_mulai"]');
        const selesaiInput = document.querySelector('input[name="tanggal_selesai"]');
        const totalHargaInput = document.getElementById('total_harga');

        function hitungTotal() {
            const harga = parseInt(hargaInput.value);
            const mulai = new Date(mulaiInput.value);
            const selesai = new Date(selesaiInput.value);

            if (mulai && selesai && !isNaN(mulai) && !isNaN(selesai)) {
                const diffTime = selesai.getTime() - mulai.getTime();
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                if (diffDays > 0) {
                    const total = harga * diffDays;
                    totalHargaInput.value = 'Rp ' + total.toLocaleString('id-ID');
                } else {
                    totalHargaInput.value = 'Tanggal tidak valid';
                }
            }
        }

        mulaiInput.addEventListener('change', hitungTotal);
        selesaiInput.addEventListener('change', hitungTotal);
    });
</script>
@endsection
