@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Tambah Produk</h2>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="nama">Nama Produk</label>
        <input type="text" name="nama" required>

        <label for="kategori_id">Kategori</label>
        <select name="kategori_id" required>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
            @endforeach
        </select>

        <label for="harga">Harga</label>
        <input type="number" name="harga" required>

        <label for="gambar">Gambar</label>
        <input type="file" name="gambar">

        <button type="submit">Simpan</button>
    </form>
</div>
@endsection
