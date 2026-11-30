
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CERIBLUS</title>

    <meta name="description" content="SIAP-NIFAS membantu ibu mempersiapkan diri menghadapi masa nifas dengan tenang dan percaya diri.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 25px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #fff0e6 !important;
            color: #26332b;
            overflow-x: hidden;
        }

        /* =================================
           GLOBAL ANIMATION
        ================================= */

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(35px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideLeft {
            from {
                opacity: 0;
                transform: translateX(60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-13px);
            }
        }

        @keyframes pulseSoft {
            0%, 100% {
                transform: translateX(-50%) scale(1);
            }
            50% {
                transform: translateX(-50%) scale(1.04);
            }
        }

        @keyframes underlineGrow {
            from {
                width: 0;
            }
            to {
                width: 100%;
            }
        }

        /* =================================
           PAGE LOADING ANIMATION
        ================================= */

        .page-content {
            animation: fadeIn 1s ease both;
        }

        .navbar-animate {
            animation: slideDown 0.8s ease both;
        }

        .hero-welcome {
            animation: fadeUp 0.8s ease 0.2s both;
        }

        .hero-title {
            animation: fadeUp 0.9s ease 0.4s both;
        }

        .hero-description {
            animation: fadeUp 0.9s ease 0.6s both;
        }

        .hero-button {
            animation: fadeUp 0.9s ease 0.8s both;
        }

        .hero-image {
            animation: slideLeft 1.1s ease 0.5s both;
        }

        .hero-circle {
            animation: pulseSoft 5s ease-in-out infinite;
        }

        .floating-image {
            animation: floating 4s ease-in-out infinite;
        }

        /* =================================
           SCROLL REVEAL
        ================================= */

        .reveal {
            opacity: 0;
            transform: translateY(45px);
            transition:
                opacity 0.8s ease,
                transform 0.8s cubic-bezier(0.2, 0.7, 0.2, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-45px);
            transition: all 0.8s ease;
        }

        .reveal-left.active {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(45px);
            transition: all 0.8s ease;
        }

        .reveal-right.active {
            opacity: 1;
            transform: translateX(0);
        }

        .delay-1 {
            transition-delay: 0.15s;
        }

        .delay-2 {
            transition-delay: 0.3s;
        }

        .delay-3 {
            transition-delay: 0.45s;
        }

        .delay-4 {
            transition-delay: 0.6s;
        }

        /* =================================
           NAVIGATION HOVER
        ================================= */

        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -7px;
            width: 0;
            height: 3px;
            background: #286b50;
            border-radius: 5px;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* =================================
           FEATURE HOVER
        ================================= */

        .feature-card {
            transition: transform 0.35s ease;
        }

        .feature-card:hover {
            transform: translateY(-9px);
        }

        .feature-icon {
            transition:
                transform 0.4s ease,
                box-shadow 0.4s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.12) rotate(-5deg);
            box-shadow: 0 10px 25px rgba(40, 107, 80, 0.15);
        }

        /* =================================
           BUTTON ANIMATION
        ================================= */

        .btn-animate {
            transition:
                transform 0.3s ease,
                background-color 0.3s ease,
                box-shadow 0.3s ease;
        }

        .btn-animate:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 12px 25px rgba(23, 63, 45, 0.2);
        }

        .btn-animate:active {
            transform: scale(0.97);
        }

        /* =================================
           REDUCED MOTION
        ================================= */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }

            .reveal,
            .reveal-left,
            .reveal-right {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

<div class="max-w-[1250px] mx-auto px-3 py-3 md:px-6 md:py-6 page-content">

    <!-- ================================== -->
    <!-- NAVBAR -->
    <!-- ================================== -->

    <header
        x-data="{ mobileMenu: false }"
        class="relative z-50 bg-white rounded-t-[22px] shadow-sm navbar-animate"
    >

        <nav class="min-h-[90px] px-6 md:px-12 flex items-center justify-between">

            <!-- LOGO CERIBLUS -->
            <a href="#beranda" class="flex items-center gap-2.5 group">

                <img
                    src="{{ asset('images/Logo-ceriblus.png') }}"
                    alt="Logo CERIBLUS"
                    class="w-12 h-12 object-contain transition-transform duration-300 group-hover:scale-110"
                >

                <span class="text-xl md:text-2xl font-extrabold tracking-tight text-[#183f30]">
                    CERIBLUS
                </span>

            </a>

            <!-- DESKTOP NAVIGATION -->
            <div class="hidden md:flex items-center gap-8 text-[16px] font-semibold">

                <a href="#beranda"
                   class="text-[#276c4e] border-b-[3px] border-[#276c4e] pb-2">
                    Beranda
                </a>

                <a href="#program" class="nav-link text-gray-700 hover:text-[#276c4e]">
                    Program
                </a>

                <a href="#tentang" class="nav-link text-gray-700 hover:text-[#276c4e]">
                    Tentang
                </a>

                <a href="#bantuan" class="nav-link text-gray-700 hover:text-[#276c4e]">
                    Bantuan
                </a>

                <a href="{{ route('login') }}"
                   class="btn-animate bg-[#173f2d] text-white px-8 py-3.5 rounded-xl shadow-sm">
                    Masuk
                </a>

            </div>

            <!-- MOBILE MENU BUTTON -->
            <button
                @click="mobileMenu = !mobileMenu"
                class="md:hidden p-2 text-[#174c36]"
                aria-label="Buka menu"
                :aria-expanded="mobileMenu.toString()"
            >

                <svg x-show="!mobileMenu"
                     class="w-7 h-7"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>

                </svg>

                <svg x-show="mobileMenu"
                     x-cloak
                     class="w-7 h-7"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-width="2"
                          d="M6 6l12 12M18 6L6 18"/>

                </svg>

            </button>

        </nav>

        <!-- MOBILE NAVIGATION -->
        <div
            x-show="mobileMenu"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-3"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-3"
            @click.outside="mobileMenu = false"
            class="md:hidden absolute top-full left-0 w-full
                   bg-white shadow-lg rounded-b-2xl px-7 py-5 space-y-4"
        >

            <a @click="mobileMenu=false" href="#beranda"
               class="block font-semibold hover:text-green-700 transition">
                Beranda
            </a>

            <a @click="mobileMenu=false" href="#program"
               class="block font-semibold hover:text-green-700 transition">
                Program
            </a>

            <a @click="mobileMenu=false" href="#tentang"
               class="block font-semibold hover:text-green-700 transition">
                Tentang
            </a>

            <a @click="mobileMenu=false" href="#bantuan"
               class="block font-semibold hover:text-green-700 transition">
                Bantuan
            </a>

            <a @click="mobileMenu=false" href="#masuk"
               class="block bg-[#174c36] text-white text-center py-3 rounded-xl">
                Masuk
            </a>

        </div>

    </header>

    <!-- ================================== -->
    <!-- HERO SECTION -->
    <!-- ================================== -->

    <section
        id="beranda"
        class="relative overflow-hidden bg-[#faeee6]
               min-h-[480px] md:min-h-[490px]
               grid md:grid-cols-[53%_47%]
               rounded-b-[20px]"
    >

        <!-- HERO CONTENT -->
        <div class="relative z-10 flex flex-col justify-center
                    px-7 py-12 md:px-14 md:py-14">

            <p class="text-[27px] md:text-[37px] font-medium
                    tracking-tight text-[#222b25] hero-welcome">
                Selamat Datang di
            </p>

            <h1 class="text-[49px] sm:text-6xl md:text-[72px]
                        font-extrabold tracking-[-3px]
                        text-[#12533a] leading-tight hero-title">
                CERIBLUS
            </h1>

            <p class="text-[19px] md:text-[23px] font-semibold
                    leading-[1.55] text-[#303a32]
                    mt-4 max-w-[490px] hero-description">
                Persiapkan Diri untuk Masa Nifas
                dengan Tenang dan Percaya Diri
            </p>

            <!-- BUTTON -->
            <div class="mt-9 hero-button">

                <a href="{{ route('login') }}"
                   class="btn-animate inline-flex items-center gap-3
                          bg-[#286b50] hover:bg-[#174c36]
                          text-white font-bold text-lg
                          px-9 py-[17px] rounded-full shadow-md">

                    Mulai Sekarang

                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-2"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2.5"
                              d="M5 12h14m-6-6 6 6-6 6"/>

                    </svg>

                </a>

            </div>

        </div>

        <!-- HERO ILLUSTRATION -->
        <div class="relative min-h-[330px] md:min-h-[490px]
                    flex items-end justify-center overflow-hidden">

            <!-- DECORATIVE CIRCLE -->
            <div class="absolute w-[350px] h-[350px]
                        md:w-[440px] md:h-[440px]
                        rounded-full bg-[#dce9e6]
                        top-5 left-1/2 hero-circle">
            </div>

            <!-- PREGNANT WOMAN IMAGE -->
            <img
                src="{{ asset('images/mompregnant.png') }}"
                alt="Ilustrasi ibu hamil SIAP-NIFAS"
                class="relative z-10 w-full h-full
                       max-h-[490px] object-contain
                       object-bottom hero-image floating-image -scale-x-100"
            >

        </div>

    </section>

    <!-- ================================== -->
    <!-- FEATURE SECTION -->
    <!-- ================================== -->

    <section class="bg-white rounded-b-[22px] shadow-sm
                    px-4 py-8 md:py-9">

        <div class="grid grid-cols-2 md:grid-cols-4
                    gap-y-8 gap-x-4 max-w-5xl mx-auto">

            <!-- FEATURE 1 -->
            <div class="feature-card flex flex-col items-center text-center gap-3 group reveal delay-1">

                <div class="feature-icon w-[66px] h-[66px] rounded-full
                            bg-[#eff5ed] flex items-center justify-center
                            text-[#276b50]">

                    <svg class="w-9 h-9"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 3 4 6v5c0 5 3.5 8.5 8 10
                                 4.5-1.5 8-5 8-10V6l-8-3Z"/>

                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 12l2 2 4-4"/>

                    </svg>

                </div>

                <h3 class="font-bold text-[17px] md:text-xl leading-snug">
                    Edukasi<br>Terpercaya
                </h3>

            </div>

            <!-- FEATURE 2 -->
            <div class="feature-card flex flex-col items-center text-center gap-3 group reveal delay-2">

                <div class="feature-icon w-[66px] h-[66px] rounded-full
                            bg-[#f7f1e9] flex items-center justify-center
                            text-[#53725d]">

                    <svg class="w-9 h-9"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <circle cx="12" cy="5" r="2" stroke-width="1.8"/>
                        <circle cx="7" cy="17" r="2" stroke-width="1.8"/>
                        <circle cx="17" cy="17" r="2" stroke-width="1.8"/>

                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              d="M12 7v3m0 0-5 5m5-5 5 5M5 21h14"/>

                    </svg>

                </div>

                <h3 class="font-bold text-[17px] md:text-xl leading-snug">
                    Latihan<br>Relaksasi
                </h3>

            </div>

            <!-- FEATURE 3 -->
            <div class="feature-card flex flex-col items-center text-center gap-3 group reveal delay-3">

                <div class="feature-icon w-[66px] h-[66px] rounded-full
                            bg-[#f7f1e9] flex items-center justify-center
                            text-[#53725d]">

                    <svg class="w-9 h-9"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <rect x="5" y="4" width="14" height="17"
                              rx="2" stroke-width="1.8"/>

                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              d="M9 4V3h6v1M9 10h6M9 14h6M9 18h3"/>

                    </svg>

                </div>

                <h3 class="font-bold text-[17px] md:text-xl leading-snug">
                    Rencana<br>Pemulihan
                </h3>

            </div>

            <!-- FEATURE 4 -->
            <div class="feature-card flex flex-col items-center text-center gap-3 group reveal delay-4">

                <div class="feature-icon w-[66px] h-[66px] rounded-full
                            bg-[#eff5ed] flex items-center justify-center
                            text-[#53725d]">

                    <svg class="w-9 h-9"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 20s-8-4.5-8-10
                                 a4.5 4.5 0 0 1 8-2.5
                                 A4.5 4.5 0 0 1 20 10
                                 c0 5.5-8 10-8 10Z"/>

                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              d="M8 12h2l1-2 2 4 1-2h2"/>

                    </svg>

                </div>

                <h3 class="font-bold text-[17px] md:text-xl leading-snug">
                    Dukungan<br>Profesional
                </h3>

            </div>

        </div>

    </section>

    <!-- ================================== -->
    <!-- PROGRAM SECTION -->
    <!-- ================================== -->

    <section id="program" class="py-20 px-6 text-center">

        <div class="reveal">

            <span class="text-sm font-bold tracking-[3px]
                         uppercase text-[#6b9276]">

                Layanan SIAP-NIFAS

            </span>

            <h2 class="text-3xl md:text-4xl font-bold
                       text-[#174c36] mt-3">

                Persiapan Masa Nifas

            </h2>

            <p class="max-w-2xl mx-auto mt-5 text-gray-600
                      leading-relaxed">

                Temukan informasi dan panduan untuk membantu
                mempersiapkan diri menghadapi masa nifas dengan
                lebih tenang dan percaya diri.

            </p>

        </div>

    </section>

    <!-- ================================== -->
    <!-- ABOUT SECTION -->
    <!-- ================================== -->

    <section id="tentang"
             class="bg-white rounded-2xl
                    px-7 py-12 md:p-14 text-center">

        <div class="reveal">

            <h2 class="text-3xl font-bold text-[#174c36]">

                Tentang SIAP-NIFAS

            </h2>

            <p class="max-w-3xl mx-auto mt-5
                      text-gray-600 leading-relaxed">

                SIAP-NIFAS merupakan platform edukasi yang menyediakan
                informasi dan panduan persiapan masa nifas untuk
                mendukung ibu dalam menjalani masa pemulihan.

            </p>

        </div>

    </section>

    <!-- ================================== -->
    <!-- HELP SECTION -->
    <!-- ================================== -->

    <section id="bantuan"
             class="py-16 px-6 text-center">

        <div class="reveal">

            <h2 class="text-3xl font-bold text-[#174c36]">

                Butuh Bantuan?

            </h2>

            <p class="text-gray-600 mt-4 max-w-xl mx-auto">

                Temukan informasi dan panduan untuk mendukung
                persiapan serta pemulihan masa nifas.

            </p>

        </div>

    </section>

    <!-- ================================== -->
    <!-- FOOTER -->
    <!-- ================================== -->

    <footer class="bg-[#173f2d] rounded-2xl
                   px-6 py-10 text-center text-white reveal">

        <h2 class="text-2xl font-bold">

            SIAP-NIFAS

        </h2>

        <p class="text-green-100 mt-2">

            Persiapkan Diri untuk Masa Nifas dengan Tenang
            dan Percaya Diri.

        </p>

        <div class="border-t border-white/20
                    mt-7 pt-5 text-sm text-green-100">

            © 2026 SIAP-NIFAS. All Rights Reserved.

        </div>

    </footer>

</div>

<!-- ================================== -->
<!-- JAVASCRIPT SCROLL ANIMATION -->
<!-- ================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const revealElements = document.querySelectorAll(
        '.reveal, .reveal-left, .reveal-right'
    );

    // Jika browser tidak mendukung IntersectionObserver
    if (!('IntersectionObserver' in window)) {
        revealElements.forEach(element => {
            element.classList.add('active');
        });
        return;
    }

    const observer = new IntersectionObserver((entries, observer) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                entry.target.classList.add('active');

                // Animasi cukup dijalankan satu kali
                observer.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach(element => {
        observer.observe(element);
    });

});
</script>

</body>
</html>