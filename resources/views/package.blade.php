<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SewaCam</title>
    <link rel="stylesheet" href="{{ asset('css/package.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

    <style>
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
        max-width: 41%;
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
        <li><a href="/product">Product</a></li>
        <li><a href="#">Package</a></li>
        <li><a href="/blog">Blog</a></li>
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
        <img src="{{ asset('images/gimbal.png') }}" alt="Gimbal">
    </div>
</section>

<div class="container mx-auto py-8">



    <!-- Tab Contents -->
    <div id="package" class="tab-content">
        <div class="product-card reveal">
            <img src="images/paketwisuda.png" alt="Paket Wisuda">
            <a href="{{ route('sewa.form', ['produk' => 'Paket Wisuda', 'harga' => 899000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
        
        <div class="product-card reveal">
            <img src="images/paketA.png" alt="Paket A">
            <a href="{{ route('sewa.form', ['produk' => 'Paket A', 'harga' => 599000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/paketB.png" alt="Paket B">
            <a href="{{ route('sewa.form', ['produk' => 'Paket B', 'harga' => 779000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <br>
        <br>

        <div class="product-card reveal">
            <img src="images/paketC.png" alt="Paket C">
            <a href="{{ route('sewa.form', ['produk' => 'Paket C', 'harga' => 1399000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>

        <div class="product-card reveal">
            <img src="images/paketWedding.png" alt="Paket Wedding">
            <a href="{{ route('sewa.form', ['produk' => 'Paket Wedding', 'harga' => 1199000]) }}">
                <button>Pesan Sekarang</button>
            </a>
        </div>
        

    </div>    
</div>

<!-- Tab Script -->
 <script>
        // Fungsi untuk tab switching
        function openTab(evt, tabName) {
            const tabContents = document.querySelectorAll('.tab-content');
            const tabLinks = document.querySelectorAll('.tab-link');

            tabContents.forEach(tab => tab.classList.remove('active'));
            tabLinks.forEach(btn => btn.classList.remove('active'));

            document.getElementById(tabName).classList.add('active');
            evt.currentTarget.classList.add('active');
        }

        // Scroll reveal animation
        document.addEventListener("DOMContentLoaded", function () {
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
            revealOnScroll(); // jalankan saat pertama load
        });
    </script>

</body>
</html>
