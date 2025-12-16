@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Manajemen Produk</h2>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
            <tr>
                <td>{{ $product->nama }}</td>
                <td>{{ $product->kategori->nama ?? 'Kategori tidak ditemukan' }}</td>
                <td>Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                <td>
                    @if($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" width="80">
                    @else
                        <span class="text-muted">Tidak ada gambar</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">Belum ada produk</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
