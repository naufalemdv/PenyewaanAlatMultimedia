<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SewaCam</title>
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

    <style>
    .hidden {
        display: none;
        }

    .hero-section {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        padding: 60px 5%;
        background-color: #fff;
    }

    .hero-text {
        flex: 1;
        min-width: 300px;
        max-width: 600px;
    }

    .hero-text h1 {
        font-size: 48px;
        font-weight: bold;
        margin-bottom: 20px;
        line-height: 1.3;
        color: #000;
    }

    .hero-text p {
        font-size: 18px;
        color: #444;
        line-height: 1.6;
    }

    .hero-image {
        flex: 1;
        min-width: 300px;
        text-align: center;
    }

    .hero-image img {
        max-width: 75%;
        height: auto;
        transition: transform 0.8s ease-in-out;
    }

    .hero-image img:hover {
        transform: rotateY(180deg);
    }

    /* Responsif */
    @media (max-width: 768px) {
        .hero-section {
            flex-direction: column;
            text-align: center;
        }

        .hero-text h1 {
            font-size: 36px;
        }

        .hero-text p {
            font-size: 16px;
        }
    }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">Sewacam</div>
    <ul class="menu">
        <li><a href="/home">Home</a></li>
        <li><a href="#">Product</a></li>
        <li><a href="/package">Package</a></li>
        <li><a href="/blog">blog</a></li>
    </ul>
</nav>
<section class="hero-section">
    <div class="hero-text">
        <h1>
            Film, Multimedia <br />
            & Photography <br />
            Equipment Rental
        </h1>
        <p>
            Terima kasih untuk 10 tahun perjalanan bersama di industri kreatif.<br />
            Dengan lebih dari 10.000 pelanggan di Bali, Bandung & Surabaya,<br />
            kami terus berupaya memberikan pelayanan terbaik hingga 24 jam<br />
            di seluruh store, free delivery dan berbagai promo sewa 3 hari bayar<br />
            2 hari berlaku kelipatan hingga cashback 50%.
        </p>
    </div>
    <div class="hero-image">
        <img src="{{ asset('images/sonyshoot.png') }}" alt="Sony Camera">
    </div>
</section>

<div class="container mx-auto py-8 ">
    

    

    <!-- Tabs -->
    <div class="tabs">
        <button class="tab-link active" data-tab="camera">Camera</button>
        <button class="tab-link" data-tab="lighting">Lighting</button>
        <button class="tab-link" data-tab="lensa">Lensa</button>
        <button class="tab-link" data-tab="drone">Drone</button>
        <button class="tab-link" data-tab="webcam">Webcam</button>
        <button class="tab-link" data-tab="gadget">Gadget</button>
    </div>

    <!-- Tab Contents -->
    <div id="camera" class="tab-content">
        <div class="product-card reveal">
            <img src="images/sony.png" alt="Sony A I">
            <a href="{{ route('sewa.form', ['produk' => 'Sony AI', 'harga' => 250000] ) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/sony a 7 2.png" alt="Sony AII">
            <a href="{{ route('sewa.form', ['produk' => 'Sony A II', 'harga' => 325000 ]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/sony a 7 3.png" alt="Sony A III">
            <a href="{{ route('sewa.form', ['produk' => 'Sony A III', 'harga' => 450000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/canon 750D.png" alt="Canon 750D">
            <a href="{{ route('sewa.form', ['produk' => 'Canon 750D', 'harga' => 150000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/canon r8.png" alt="Canon r8">
            <a href="{{ route('sewa.form', ['produk' => 'Canon R8', 'harga' => 465000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/canon r6.png" alt="Canon r6">
            <a href="{{ route('sewa.form', ['produk' => 'Canon R6', 'harga' => 345000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

    </div>

    <div id="lighting" class="tab-content hidden">
        <div class="product-card reveal">
            <img src="images/godox.png" alt="Godox V1">
            <a href="{{ route('sewa.form', ['produk' => 'Godox V1 Pro', 'harga' => 80000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
        <div class="product-card reveal">
            <img src="images/flashsonyF60M.png" alt="Flash Sony F60M">
            <a href="{{ route('sewa.form', ['produk' => 'Flash Sony F60M', 'harga' => 90000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
        <div class="product-card reveal">
            <img src="images/flashgodox.png" alt="Godox TT600">
            <a href="{{ route('sewa.form', ['produk' => 'Godox TT600', 'harga' => 70000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
    </div>

    <div id="lensa" class="tab-content hidden">
        <div class="product-card reveal">
            <img src="images/lensasony.png" alt="Sony 50mm">
            <a href="{{ route('sewa.form', ['produk' => 'Sony 50mm', 'harga' => 150000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
        <div class="product-card reveal">
            <img src="images/Canon EF 16-35mm.png" alt="Canon EF 16-35mm">
            <a href="{{ route('sewa.form', ['produk' => 'Canon EF 16-35mm', 'harga' => 200000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
        <div class="product-card reveal">
            <img src="images/Canon EF 70-200mm.png" alt="Canon EF 70-200mm">
            <a href="{{ route('sewa.form', ['produk' => 'Canon EF 70-200mm', 'harga' => 340000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
    </div>

    <div id="drone" class="tab-content hidden">
        <div class="product-card reveal">
            <img src="images/drone.png" alt="DJI Air 2S">
            <a href="{{ route('sewa.form', ['produk' => 'DJI Air 2S', 'harga' => 300000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/DJI MINI 3 PRO.png" alt="DJI Mini 3 Pro">
            <a href="{{ route('sewa.form', ['produk' => 'DJI Mini 3 Pro', 'harga' => 450000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/DJI MAVIC 3.png" alt="DJI Mavic 3">
            <a href="{{ route('sewa.form', ['produk' => 'DJI Mavic 3', 'harga' => 550000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
    </div>

    <div id="webcam" class="tab-content hidden">
        <div class="product-card reveal">
            <img src="images/webcam.png" alt="DJI OSMO 2">
            <a href="{{ route('sewa.form', ['produk' => 'DJI Osmo 2', 'harga' => 135000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
            <div class="product-card reveal">
            <img src="images/DJI OSMO 3.png" alt="DJI OSMO 3">
            <a href="{{ route('sewa.form', ['produk' => 'DJI Osmo 3', 'harga' => 170000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
        </div>
    </div>

    <div id="gadget" class="tab-content hidden">
        <div class="product-card reveal">
            <img src="images/iphone.png" alt="iphone">
            <a href="{{ route('sewa.form', ['produk' => 'Iphone 13', 'harga' => 200000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/IPHONE 13.png" alt="iphone 13">
            <a href="{{ route('sewa.form', ['produk' => 'Iphone 13', 'harga' => 200000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/IPHONE 15.png" alt="iphone 15">
            <a href="{{ route('sewa.form', ['produk' => 'Iphone 15', 'harga' => 350000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
    </div>
</div>

<!-- Tab Script -->
<script>
    function openTab(evt, tabName) {
        const tabContents = document.querySelectorAll('.tab-content');
        const tabLinks = document.querySelectorAll('.tab-link');

        tabContents.forEach(tab => {
            tab.classList.add('hidden');
            tab.classList.remove('active');
        });

        tabLinks.forEach(btn => btn.classList.remove('active'));

        document.getElementById(tabName).classList.remove('hidden');
        document.getElementById(tabName).classList.add('active');
        evt.currentTarget.classList.add('active');
    }

    document.addEventListener("DOMContentLoaded", function () {
        // Aktifkan event click untuk tab
        const tabLinks = document.querySelectorAll('.tab-link');
        tabLinks.forEach(btn => {
            btn.addEventListener('click', function (e) {
                const tabName = btn.getAttribute('data-tab');
                openTab(e, tabName);
            });
        });

        // Scroll reveal animation
        const reveals = document.querySelectorAll('.reveal');
        function revealOnScroll() {
            for (let i = 0; i < reveals.length; i++) {
                const windowHeight = window.innerHeight;
                const elementTop = reveals[i].getBoundingClientRect().top;
                const elementVisible = 100;

                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                } else {
                    reveals[i].classList.remove("active");
                }
            }
        }

        window.addEventListener("scroll", revealOnScroll);
        revealOnScroll();

        // Hitung total harga di form penyewaan
        const hargaInput = document.getElementById('harga');
        const totalHargaInput = document.getElementById('total_harga');
        const tglMulaiInput = document.querySelector('[name="tanggal_mulai"]');
        const tglSelesaiInput = document.querySelector('[name="tanggal_selesai"]');

        function hitungHari(tgl1, tgl2) {
            const satuHari = 24 * 60 * 60 * 1000;
            const mulai = new Date(tgl1);
            const selesai = new Date(tgl2);
            return Math.round((selesai - mulai) / satuHari) + 1;
        }

        function updateTotalHarga() {
            const harga = parseFloat(hargaInput?.value || 0);
            const mulai = tglMulaiInput?.value;
            const selesai = tglSelesaiInput?.value;

            if (mulai && selesai && harga) {
                const hari = hitungHari(mulai, selesai);
                const total = hari * harga;
                if (totalHargaInput) {
                    totalHargaInput.value = 'Rp ' + total.toLocaleString('id-ID');
                }
            }
        }

        if (tglMulaiInput && tglSelesaiInput) {
            tglMulaiInput.addEventListener('change', updateTotalHarga);
            tglSelesaiInput.addEventListener('change', updateTotalHarga);
        }
    });
</script>


</body>
</html>
