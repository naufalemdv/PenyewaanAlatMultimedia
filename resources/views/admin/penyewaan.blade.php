@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Daftar Penyewaan</h2>

    <a href="/home" class="animated-button">← Kembali ke Halaman Utama</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Nama Produk</th>
                <th>Tgl Mulai</th>
                <th>Tgl Selesai</th>
                <th>Catatan</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataPenyewaan as $sewa)
            <tr>
                <td>{{ $sewa->nama }}</td>
                <td>{{ $sewa->email }}</td>
                <td>{{ $sewa->telepon }}</td>
                <td>{{ $sewa->nama_produk }}</td>
                <td>{{ $sewa->tanggal_mulai }}</td>
                <td>{{ $sewa->tanggal_selesai }}</td>
                <td>{{ $sewa->catatan }}</td>
                <td>{{ $sewa->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada data penyewaan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
