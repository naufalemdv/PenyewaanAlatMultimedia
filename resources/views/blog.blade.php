<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SewaCam</title>
    <link rel="stylesheet" href="{{ asset('css/package.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="logo">Sewacam</div>
    <ul class="menu">
        <li><a href="/home">Home</a></li>
        <li><a href="/product">Product</a></li>
        <li><a href="/package">Package</a></li>
        <li><a href="#">Blog</a></li>
    </ul>
</nav>

<div class="container mx-auto py-8">
    



    <!-- Tab Contents -->
    <div id="package" class="tab-content reveal">
        <div class="product-card">
            <img src="images/blog1.png" alt="Package">
            <h2>Abadikan selalu Momen anda dimanapun dan kapanpun</h2>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facilis earum praesentium qui sed accusamus, magni, cum tempore culpa odit eveniet nobis doloribus obcaecati laudantium architecto similique dolorum repudiandae neque provident?</p>
        </div>
        <div class="product-card reveal">
            <img src="images/blog2.png" alt="Package">
            <h2>Alasan belajar fotografi penting</h2>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facilis earum praesentium qui sed accusamus, magni, cum tempore culpa odit eveniet nobis doloribus obcaecati laudantium architecto similique dolorum repudiandae neque provident?</p>
        </div>
        <div class="product-card reveal">
            <img src="images/blog3.png" alt="Package">
            <h2>Merayakan hari fotografi sedunia</h2>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facilis earum praesentium qui sed accusamus, magni, cum tempore culpa odit eveniet nobis doloribus obcaecati laudantium architecto similique dolorum repudiandae neque provident?</p>
        </div>
        <br>
        <br>
        <div class="product-card">
            <img src="images/blog1.png" alt="Package">
            <h2>Abadikan selalu Momen anda dimanapun dan kapanpun</h2>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facilis earum praesentium qui sed accusamus, magni, cum tempore culpa odit eveniet nobis doloribus obcaecati laudantium architecto similique dolorum repudiandae neque provident?</p>
        </div>
        <div class="product-card reveal">
            <img src="images/blog2.png" alt="Package">
            <h2>Alasan belajar fotografi penting</h2>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facilis earum praesentium qui sed accusamus, magni, cum tempore culpa odit eveniet nobis doloribus obcaecati laudantium architecto similique dolorum repudiandae neque provident?</p>
        </div>
        <div class="product-card reveal">
            <img src="images/blog3.png" alt="Package">
            <h2>Merayakan hari fotografi sedunia</h2>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facilis earum praesentium qui sed accusamus, magni, cum tempore culpa odit eveniet nobis doloribus obcaecati laudantium architecto similique dolorum repudiandae neque provident?</p>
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
