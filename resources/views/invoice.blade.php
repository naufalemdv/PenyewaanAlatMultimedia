<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice Pemesanan</title>
    <style>
        body { font-family: sans-serif; }
        .invoice-box {
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
        }
        table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }
        td {
            padding: 5px;
            vertical-align: top;
        }
        .heading {
            background: #eee;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <h2>Invoice Penyewaan</h2>
        <p><strong>Tanggal Cetak:</strong> {{ date('d-m-Y') }}</p>

        <table cellpadding="0" cellspacing="0">
            <tr>
                <td><strong>No. Pesanan</strong></td>
                <td>{{ $sewa->no_pesanan }}</td>
            </tr>
            <tr>
                <td><strong>Nama</strong></td>
                <td>{{ $sewa->nama }}</td>
            </tr>
            <tr>
                <td><strong>Email</strong></td>
                <td>{{ $sewa->email }}</td>
            </tr>
            <tr>
                <td><strong>Telepon</strong></td>
                <td>{{ $sewa->telepon }}</td>
            </tr>
            <tr>
                <td><strong>Produk</strong></td>
                <td>{{ $sewa->nama_produk }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Mulai</strong></td>
                <td>{{ $sewa->tanggal_mulai }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Selesai</strong></td>
                <td>{{ $sewa->tanggal_selesai }}</td>
            </tr>
            <tr>
                <td><strong>Durasi Sewa</strong></td>
                <td>
                    @php
                        use Carbon\Carbon;
                        $mulai = Carbon::parse($sewa->tanggal_mulai);
                        $selesai = Carbon::parse($sewa->tanggal_selesai);
                        $durasi = $mulai->diffInDays($selesai) + 1;
                    @endphp
                    {{ $durasi }} hari
                </td>
            </tr>
            <tr>
                <td><strong>Harga per Hari</strong></td>
                <td>Rp {{ number_format($sewa->harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Total Harga</strong></td>
                <td>Rp {{ number_format($sewa->harga * $durasi, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Catatan</strong></td>
                <td>{{ $sewa->catatan }}</td>
            </tr>
        </table>

        <br><br>
        <p><strong>Terima kasih atas pemesanan Anda!</strong></p>
    </div>
</body>
</html>
