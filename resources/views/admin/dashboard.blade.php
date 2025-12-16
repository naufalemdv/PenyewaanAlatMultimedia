@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Dashboard Admin</h2>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Penyewaan</h5>
                    <p class="card-text fs-3">{{ $jumlahPenyewaan }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.products.index') }}">Produk</a>
                    </li>
                </div>
            </div>
        </div>
    </div>
    <h4>Data Penyewaan Terbaru</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Produk</th>
                <th>Tgl Mulai</th>
                <th>Tgl Selesai</th>
                <th>Durasi (hari)</th>
                <th>Total Harga</th>
                <th>Catatan</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataPenyewaan as $sewa)
            <tr>
                <td>{{ $sewa->nama }}</td>
                <td>{{ $sewa->nama_produk }}</td>
                <td>{{ $sewa->tanggal_mulai }}</td>
                <td>{{ $sewa->tanggal_selesai }}</td>
                <td>{{ \Carbon\Carbon::parse($sewa->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($sewa->tanggal_selesai)) }} hari</td>
                <td>Rp{{ number_format($sewa->total_harga, 0, ',', '.') }}</td>
                <td>{{ $sewa->catatan }}</td>
                <td>{{ $sewa->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('sewa.edit', $sewa->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('sewa.destroy', $sewa->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Belum ada data penyewaan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection