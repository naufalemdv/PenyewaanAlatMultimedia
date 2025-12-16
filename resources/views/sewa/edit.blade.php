@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Edit Penyewaan</h2>

    <form action="{{ route('sewa.update', $sewa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $sewa->nama }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $sewa->email }}">
        </div>

        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ $sewa->telepon }}">
        </div>

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ $sewa->nama_produk }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ $sewa->tanggal_mulai }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" value="{{ $sewa->tanggal_selesai }}">
        </div>

        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control">{{ $sewa->catatan }}</textarea>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('sewa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
