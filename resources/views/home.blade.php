<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SewaCam</title>
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
   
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
        max-width: 100%;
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
        <li><a href="#">Home</a></li>
        <li><a href="/product">Product</a></li>
        <li><a href="/package">Package</a></li>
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
        <img src="{{ asset('images/bannershooting.png') }}" alt="Sony Camera">
    </div>
</section>

<div class="product-section">
    <div class="product-title">NEW PRODUCT</div>
    <div class="product-grid">
        <div class="product-card">
            <span class="product-badge">BARU</span>
            <img src="{{ asset('images/sony a 7 3.png') }}" alt="Sony A73">
            <div class="product-name">SONY A 7 iii</div>
            <div>Seri terbaru</div>
        </div>
        <div class="product-card">
            <span class="product-badge">BARU</span>
            <img src="{{ asset('images/IPHONE 15.png') }}" alt="iPhone 15">
            <div class="product-name">IPHONE 15</div>
            <div>Chip A15 Bionic CPU 6-core dengan 2 core performa</div>
        </div>
        <div class="product-card">
            <span class="product-badge">BARU</span>
            <img src="{{ asset('images/DJI MAVIC 3.png') }}" alt="DJI MAVIC 3">
            <div class="product-name">DJI MAVIC 3</div>
            <div>Drone terbaru dengan harga sewa yang baik</div>
        </div>
        <div class="product-card">
            <span class="product-badge">BARU</span>
            <img src="{{ asset('images/paketwisuda.png') }}" alt="PAKET WISUDA">
            <div class="product-name">PAKET WISUDA</div>
            <div>Paket terbaik untuk wisuda anda</div>
        </div>
    </div>
        <br>
        <div>
    <!-- Tombol -->
    <button class="pesan-btn">
        <a href="/product">Pesan Sekarang</a>
    </button>

    <!-- CSS di dalam div yang sama -->
    <style>
        .pesan-btn {
            padding: 12px 24px;
            font-size: 18px;
            background-color: turquoise;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .pesan-btn:hover {
            background-color: aqua;
            transform: scale(1.05);
        }

        .pesan-btn:active {
            transform: scale(0.95);
        }

        /* Responsif */
        @media (max-width: 768px) {
            .pesan-btn {
                width: 100%;
                font-size: 16px;
            }
        }
    </style>
</div>
</div>

<!-- BRAND SECTION -->
<div class="brand-section">
    <div class="brand-header">
        <span class="brand-title">BRAND</span>
    </div>
    <div class="brand-logos" id="brandLogos">
        <img src="{{ asset('images/brands/logodji.png') }}" alt="DJI">
        <img src="{{ asset('images/brands/logosony.png') }}" alt="Sony">
        <img src="{{ asset('images/brands/logocanon.png') }}" alt="Canon">
        <img src="{{ asset('images/brands/logoapple.png') }}" alt="Apple">
        <img src="{{ asset('images/brands/logogodox.png') }}" alt="Godox">
    </div>
</div>

<!-- FOOTER SECTION -->
<footer class="footer">
    <div class="footer-container">
        <!-- About Us -->
        <div class="footer-column">
            <h4>ABOUT US</h4>
            <p>
               <b>Sewacam</b> menyediakan sewa Kamera Lensa Lighting Stabilizer Audio Multimedia dll. Tersedia di Jakarta, Bandung, dan Bogor sejak tahun 2025. Buka 24 Jam. <br>
                Feel free to contact us what you need for your best equipment production.
            </p>
        </div>

        <!-- Social Media -->
        <div class="footer-column">
            <h4>SOCIAL MEDIA</h4>
            <div class="social-icons">
                <a href="#"><img src="{{ asset('images/icons/logoig.png') }}" alt="Instagram"></a>
                <a href="#"><img src="{{ asset('images/icons/logowa.png') }}" alt="WhatsApp"></a>
                <a href="#"><img src="{{ asset('images/icons/logott.png') }}" alt="TikTok"></a>
            </div>
        </div>

        <!-- Contact Us -->
        <div class="footer-column">
            <h4>CONTACT US</h4>
            <p><strong>Whatsapp 08977-777-222 (24 Hours)</strong></p>
            <p>Sewacam@gmail.com</p>
            <p>Jakarta, Bandung & Bogor</p>
        </div>
    </div>
</footer>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('.tab-link');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                contents.forEach(c => c.classList.add('hidden'));

                tab.classList.add('active');
                const tabId = tab.getAttribute('data-tab');
                document.getElementById(tabId).classList.remove('hidden');
            });
        });

        let index = 0;
        const slides = document.getElementById('carousel-slide');
        const totalSlides = slides.children.length;

        function showSlide(i) {
            slides.style.transform = `translateX(-${i * 100}%)`;
        }

        function nextSlide() {
            index = (index + 1) % totalSlides;
            showSlide(index);
        }

        function prevSlide() {
            index = (index - 1 + totalSlides) % totalSlides;
            showSlide(index);
        }

        setInterval(nextSlide, 5000);

        window.nextSlide = nextSlide;
        window.prevSlide = prevSlide;
    });
</script>

</body>
</html>
