<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $seoTitle = html_entity_decode(trim($__env->yieldContent('title', 'SimpulTemu - Buat Undangan Pernikahan Digital Online Gratis & Modern')), ENT_QUOTES, 'UTF-8');
        $seoDescription = html_entity_decode(trim($__env->yieldContent('description', 'Wujudkan undangan pernikahan digital impian dalam hitungan menit. Lengkap dengan fitur nama tamu personal, RSVP, musik latar, galeri foto, peta lokasi Google Maps, dan amplop digital. Mulai gratis di SimpulTemu.')), ENT_QUOTES, 'UTF-8');
        $seoKeywords = html_entity_decode(trim($__env->yieldContent('keywords', 'undangan pernikahan digital, undangan pernikahan online, buat undangan nikah gratis, undangan digital gratis, website undangan pernikahan modern, template undangan pernikahan, undangan online whatsapp, undangan digital rsvp, amplop digital pernikahan, simpultemu')), ENT_QUOTES, 'UTF-8');
        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'SimpulTemu',
            'alternateName' => ['Simpultemu', 'SimpulTemu Wedding', 'Undangan Digital SimpulTemu'],
            'url' => url('/'),
            'description' => 'Platform pembuatan undangan pernikahan digital online praktis & modern di Indonesia.',
        ];
        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'SimpulTemu',
            'url' => url('/'),
            'logo' => asset('images/logo/logo-icon.png'),
        ];
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="SimpulTemu">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="@yield('og_title', $seoTitle)">
    <meta property="og:description" content="@yield('og_description', $seoDescription)">
    <meta property="og:image" content="@yield('og_image', asset('images/hero-banner.png'))">
    <meta name="google-site-verification" content="GJrrJ1i_rESYWb1Krvsk2_19S31ZWjguQMfWMImE_gU" />
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $seoTitle)">
    <meta name="twitter:description" content="@yield('og_description', $seoDescription)">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero-banner.png'))">

    <!-- Structured Data (JSON-LD) for Google Search -->
    <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('structured_data')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Great+Vibes&family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Cormorant+Garamond:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        /* Proporsi tampilan desktop setara ~110% zoom agar penuh & nyaman di 100% browser zoom */
        @media (min-width: 1024px) {
            html {
                font-size: 17.5px;
            }
        }

        /* Creative Staggered Pop-In Animation untuk Maskot (kecil -> besar tanpa mengubah ukuran akhir) */
        @keyframes mascotCirclePopIn {
            0% {
                opacity: 0;
                transform: scale(0.22) rotate(-14deg);
            }
            65% {
                opacity: 1;
                transform: scale(1.08) rotate(3deg);
            }
            84% {
                transform: scale(0.96) rotate(-1deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }
        @keyframes mascotCharSpringIn {
            0% {
                opacity: 0;
                transform: scale(0.18) translateY(24px) rotate(-10deg);
            }
            58% {
                opacity: 1;
                transform: scale(1.1) translateY(-7px) rotate(4deg);
            }
            80% {
                transform: scale(0.96) translateY(2px) rotate(-2deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0) rotate(0deg);
            }
        }
        .mascot-pop-stage .mascot-pop-circle,
        .mascot-pop-stage .mascot-pop-char {
            opacity: 0;
            will-change: transform, opacity;
        }
        .mascot-pop-stage.reveal-active .mascot-pop-circle {
            animation: mascotCirclePopIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .mascot-pop-stage.reveal-active .mascot-pop-char {
            animation: mascotCharSpringIn 0.78s cubic-bezier(0.22, 1, 0.36, 1) 0.1s forwards;
        }
        .mascot-pop-stage {
            cursor: pointer;
            transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
            transform-origin: center center;
        }
        .mascot-pop-stage .mascot-pop-char {
            pointer-events: auto !important;
        }
        .mascot-pop-stage:hover,
        .mascot-pop-stage.reveal-active:hover {
            transform: translate3d(0, -8px, 0) scale(1.08) rotate(-5deg) !important;
        }

        /* Cute Kawaii Fluffy Cloud Bubble saat maskot disentuh / di-hover */
        .mascot-speech-bubble {
            position: absolute;
            bottom: calc(100% + 8px);
            left: 50%;
            transform: translate3d(-50%, 10px, 0) scale(0.72);
            opacity: 0;
            pointer-events: none;
            z-index: 40;
            width: max-content;
            max-width: 205px;
            padding: 24px 32px 26px;
            color: #1E407A;
            font-family: 'Nunito', sans-serif;
            font-size: 11.5px;
            font-weight: 800;
            line-height: 1.3;
            text-align: center;
            filter: drop-shadow(0 4px 0 #FBCFE8) drop-shadow(0 8px 16px rgba(30, 64, 122, 0.14));
            transition: opacity 0.24s ease, transform 0.36s cubic-bezier(0.34, 1.56, 0.64, 1);
            will-change: transform, opacity;
        }
        .mascot-cloud-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }
        .mascot-cloud-text {
            position: relative;
            z-index: 1;
        }
        .mascot-speech-bubble::before {
            content: '';
            position: absolute;
            bottom: -7px;
            left: 24%;
            width: 11px;
            height: 11px;
            border-radius: 9999px;
            background-color: #FFFDFD;
            border: 2px solid #FB7185;
        }
        .mascot-speech-bubble::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 19%;
            width: 6.5px;
            height: 6.5px;
            border-radius: 9999px;
            background-color: #FFFDFD;
            border: 1.5px solid #FB7185;
        }
        .mascot-pop-stage:hover .mascot-speech-bubble,
        .mascot-pop-stage.is-bubble-open .mascot-speech-bubble {
            opacity: 1;
            transform: translate3d(-50%, 0, 0) scale(1);
        }
        @media (min-width: 640px) {
            .mascot-speech-bubble {
                bottom: auto;
                left: auto;
                top: -46px;
                right: 74%;
                white-space: normal;
                max-width: 205px;
                transform: translate3d(10px, 6px, 0) scale(0.76);
            }
            .mascot-speech-bubble::before {
                bottom: -6px;
                left: auto;
                right: 14px;
            }
            .mascot-speech-bubble::after {
                bottom: -14px;
                left: auto;
                right: 6px;
            }
            .mascot-pop-stage:hover .mascot-speech-bubble,
            .mascot-pop-stage.is-bubble-open .mascot-speech-bubble {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes playfulSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes playfulFloatOrnament {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(0, -6px, 0) scale(1.06); }
        }
        .playful-spin {
            animation: playfulSpin 7.5s linear infinite;
            transform-origin: center;
        }
        .playful-float-ornament {
            animation: playfulFloatOrnament 4.5s ease-in-out infinite;
        }

        /* Real 3D Three.js Scroll-Following Ornaments Canvas (Depan) + Background 3D Besar (Belakang) */
        .scroll-3d-stage {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 30;
        }
        .scroll-3d-bg-stage {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            opacity: 0.34;
        }
        body.has-3d-page-bg .scroll-3d-bg-stage {
            opacity: 0.52;
        }
        body.has-3d-page-bg main > section.bg-white,
        body.has-3d-page-bg main > div.bg-white {
            background-color: rgba(255, 255, 255, 0.62) !important;
        }
        body.has-3d-page-bg main > section[style*="#DFF3FF"],
        body.has-3d-page-bg main > div[style*="#DFF3FF"] {
            background-color: rgba(223, 243, 255, 0.62) !important;
        }
        body.has-3d-page-bg main > section[style*="#F8FBFF"],
        body.has-3d-page-bg main > div[style*="#F8FBFF"],
        body.has-3d-page-bg main > section[style*="#EBF7FF"],
        body.has-3d-page-bg main > div[style*="#EBF7FF"] {
            background-color: rgba(248, 251, 255, 0.62) !important;
        }

        /* Heartbeat 3-Ring Outer Border Pulse (semakin keluar semakin blur, teks & ikon tetap diam) */
        @keyframes heartbeatBorderRing1 {
            0% {
                opacity: 0.7;
                transform: scale(1);
                filter: blur(0px);
            }
            65% {
                opacity: 0;
                transform: scale(1.09, 1.24);
                filter: blur(1px);
            }
            100% {
                opacity: 0;
                transform: scale(1.09, 1.24);
                filter: blur(1px);
            }
        }
        @keyframes heartbeatBorderRing2 {
            0% {
                opacity: 0.55;
                transform: scale(1);
                filter: blur(0.6px);
            }
            70% {
                opacity: 0;
                transform: scale(1.13, 1.34);
                filter: blur(2.2px);
            }
            100% {
                opacity: 0;
                transform: scale(1.13, 1.34);
                filter: blur(2.2px);
            }
        }
        @keyframes heartbeatBorderRing3 {
            0% {
                box-shadow: 0 0 2px 1px rgba(255, 46, 58, 0.35);
            }
            75%, 100% {
                box-shadow: 0 0 10px 8px rgba(255, 46, 58, 0);
            }
        }
        .btn-heartbeat-pulse {
            position: relative;
        }
        .btn-heartbeat-pulse::before,
        .btn-heartbeat-pulse::after {
            content: '';
            position: absolute;
            inset: -1.5px;
            border-radius: inherit;
            border: 1.5px solid rgba(255, 46, 58, 0.6);
            pointer-events: none;
            will-change: transform, opacity, filter;
        }
        .btn-heartbeat-pulse::before {
            animation: heartbeatBorderRing1 2.4s cubic-bezier(0.22, 1, 0.36, 1) 0s infinite;
        }
        .btn-heartbeat-pulse::after {
            animation: heartbeatBorderRing2 2.4s cubic-bezier(0.22, 1, 0.36, 1) 0.45s infinite;
        }
        .btn-demo-outline.btn-heartbeat-pulse {
            animation: heartbeatBorderRing3 2.4s cubic-bezier(0.22, 1, 0.36, 1) 0.9s infinite;
        }
        .btn-heartbeat-pulse:hover::before,
        .btn-heartbeat-pulse:hover::after,
        .btn-demo-outline.btn-heartbeat-pulse:hover {
            animation-play-state: paused;
        }
        .btn-heartbeat-pulse:hover::before,
        .btn-heartbeat-pulse:hover::after {
            opacity: 0;
        }
        .btn-demo-outline {
            border: 1.5px solid #FF2E3A !important;
            background-color: #FFF5F6 !important;
            color: #FF2E3A !important;
        }
        .btn-demo-outline:hover {
            background-color: #FF2E3A !important;
            color: #FFFFFF !important;
        }

        /* Transparent Navbar State (Hero Gelap: Beranda & Katalog Tema) */
        #main-navbar.navbar-transparent,
        #main-navbar.navbar-transparent-light {
            background-color: transparent !important;
            border-color: transparent !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }
        #main-navbar.navbar-transparent .nav-logo-light {
            display: none !important;
        }
        #main-navbar.navbar-transparent .nav-logo-dark {
            display: block !important;
        }
        #main-navbar.navbar-transparent .nav-link-item {
            color: rgba(241, 245, 249, 0.92) !important;
        }
        #main-navbar.navbar-transparent .nav-link-item:hover {
            color: #FFFFFF !important;
            background-color: rgba(255, 255, 255, 0.12) !important;
        }
        #main-navbar.navbar-transparent .nav-link-item.is-active {
            color: #FFFFFF !important;
            background-color: rgba(255, 46, 58, 0.24) !important;
            box-shadow: inset 0 0 0 1px rgba(255, 46, 58, 0.45);
        }
        #main-navbar.navbar-transparent .nav-auth-link,
        #main-navbar.navbar-transparent .mobile-menu-button {
            color: rgba(241, 245, 249, 0.95) !important;
        }
        #main-navbar.navbar-transparent .nav-auth-link:hover,
        #main-navbar.navbar-transparent .mobile-menu-button:hover {
            color: #FFFFFF !important;
            background-color: rgba(255, 255, 255, 0.12) !important;
        }
        /* Smooth GPU-composited animation for mobile burger menu */
        .mobile-menu {
            opacity: 0;
            transform: translate3d(0, -12px, 0) scale(0.97);
            transform-origin: top center;
            will-change: transform, opacity;
            transition: opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.34s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .mobile-menu.hidden {
            display: none;
        }
        .mobile-menu.is-open {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* 3D Tactile Press Buttons (Efek Tekan Fisik Hanya pada Tombol) */
        .btn-3d-red,
        .btn-3d-white,
        .btn-3d-yellow {
            transition: transform 0.14s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.14s ease !important;
            will-change: transform, box-shadow;
            user-select: none;
        }
        .btn-3d-red {
            box-shadow: 0 5px 0 #C41420, 0 8px 16px rgba(255, 46, 58, 0.24) !important;
        }
        .btn-3d-red:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 7px 0 #C41420, 0 12px 20px rgba(255, 46, 58, 0.30) !important;
        }
        .btn-3d-red:active {
            transform: translateY(4px) !important;
            box-shadow: 0 1px 0 #C41420, 0 2px 6px rgba(255, 46, 58, 0.18) !important;
        }

        .btn-3d-white {
            box-shadow: 0 5px 0 #94A3B8, 0 8px 14px rgba(15, 23, 42, 0.08) !important;
        }
        .btn-3d-white:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 7px 0 #94A3B8, 0 10px 18px rgba(15, 23, 42, 0.12) !important;
        }
        .btn-3d-white:active {
            transform: translateY(4px) !important;
            box-shadow: 0 1px 0 #94A3B8, 0 2px 5px rgba(15, 23, 42, 0.06) !important;
        }

        .btn-3d-yellow {
            box-shadow: 0 5px 0 #CA8A04, 0 8px 16px rgba(202, 138, 4, 0.25) !important;
        }
        .btn-3d-yellow:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 7px 0 #CA8A04, 0 12px 20px rgba(202, 138, 4, 0.32) !important;
        }
        .btn-3d-yellow:active {
            transform: translateY(4px) !important;
            box-shadow: 0 1px 0 #CA8A04, 0 2px 6px rgba(202, 138, 4, 0.18) !important;
        }
    </style>
</head>
<body class="antialiased bg-[#F8FAFC] text-slate-800 font-sans selection:bg-[#DBF6FF] selection:text-[#FF2E3A] min-h-screen flex flex-col justify-between {{ request()->routeIs('themes.*', 'pricing', 'how-it-works', 'faq') ? 'has-3d-page-bg' : '' }}">
    <!-- Floating Glassmorphism Navbar (Transparan di atas Hero, Kapsul Putih saat Scroll) -->
    @php
        $isDarkHeroNav = request()->routeIs('themes.show', 'themes.demo');
        $isLightHeroNav = request()->routeIs('home', 'themes.index', 'pricing', 'how-it-works', 'faq', 'about', 'login', 'register');
        $transparentNavClass = $isDarkHeroNav ? 'navbar-transparent' : ($isLightHeroNav ? 'navbar-transparent-light' : '');
    @endphp
    <header class="fixed top-2 sm:top-3 inset-x-0 z-50 px-3 sm:px-6 lg:px-8 pointer-events-none transition-all duration-300">
        <nav id="main-navbar" data-transparent-class="{{ $transparentNavClass }}" class="max-w-7xl mx-auto pointer-events-auto bg-white/95 backdrop-blur-xl border border-white/70 shadow-[0_8px_30px_rgba(15,23,42,0.08),0_1px_3px_rgba(0,0,0,0.04)] rounded-2xl sm:rounded-full px-3.5 sm:px-5 py-1.5 transition-all duration-300 {{ $transparentNavClass }}">
            <div class="flex justify-between items-center h-8 sm:h-9 gap-3">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center focus:outline-none transition-transform duration-300 hover:scale-[1.02]" aria-label="SimpulTemu Beranda">
                        <img src="{{ asset('images/logo/logo-simpultemu.png') }}" alt="SimpulTemu" class="nav-logo-light h-6.5 sm:h-7.5 w-auto object-contain">
                        <img src="{{ asset('images/logo/logo-simpultemu-dark.png') }}" alt="SimpulTemu" class="nav-logo-dark hidden h-6.5 sm:h-7.5 w-auto object-contain">
                    </a>
                </div>
                <div class="hidden md:flex items-center justify-center space-x-1 lg:space-x-2">
                    <a href="{{ route('home') }}" class="nav-link-item inline-flex items-center px-2.5 lg:px-3.5 py-1 rounded-full text-xs lg:text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('home') ? 'is-active text-[#FF2E3A] bg-[#FF2E3A]/10 font-semibold shadow-2xs' : 'text-slate-700 hover:text-[#FF2E3A] hover:bg-slate-100/70' }}">
                        Beranda
                    </a>
                    <a href="{{ route('themes.index') }}" class="nav-link-item inline-flex items-center px-2.5 lg:px-3.5 py-1 rounded-full text-xs lg:text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('themes.*') ? 'is-active text-[#FF2E3A] bg-[#FF2E3A]/10 font-semibold shadow-2xs' : 'text-slate-700 hover:text-[#FF2E3A] hover:bg-slate-100/70' }}">
                        Katalog Tema
                    </a>
                    <a href="{{ route('pricing') }}" class="nav-link-item inline-flex items-center px-2.5 lg:px-3.5 py-1 rounded-full text-xs lg:text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('pricing') ? 'is-active text-[#FF2E3A] bg-[#FF2E3A]/10 font-semibold shadow-2xs' : 'text-slate-700 hover:text-[#FF2E3A] hover:bg-slate-100/70' }}">
                        Harga
                    </a>
                    <a href="{{ route('how-it-works') }}" class="nav-link-item inline-flex items-center px-2.5 lg:px-3.5 py-1 rounded-full text-xs lg:text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('how-it-works') ? 'is-active text-[#FF2E3A] bg-[#FF2E3A]/10 font-semibold shadow-2xs' : 'text-slate-700 hover:text-[#FF2E3A] hover:bg-slate-100/70' }}">
                        Cara Kerja
                    </a>
                    <a href="{{ route('faq') }}" class="nav-link-item inline-flex items-center px-2.5 lg:px-3.5 py-1 rounded-full text-xs lg:text-[13px] font-medium transition-all duration-200 {{ request()->routeIs('faq') ? 'is-active text-[#FF2E3A] bg-[#FF2E3A]/10 font-semibold shadow-2xs' : 'text-slate-700 hover:text-[#FF2E3A] hover:bg-slate-100/70' }}">
                        FAQ
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-2.5 lg:space-x-3.5 shrink-0">
                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="nav-auth-link text-slate-600 hover:text-[#FF2E3A] text-xs lg:text-[13px] font-medium px-2.5 py-1 rounded-full hover:bg-slate-100/70 transition-all duration-200 cursor-pointer">Logout</button>
                        </form>
                        <a href="{{ route('dashboard') }}" class="btn-3d-red px-4 lg:px-4.5 py-1.5 rounded-full text-white text-xs lg:text-[13px] font-semibold bg-[#FF2E3A] hover:bg-[#FF2E3A]">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-auth-link text-slate-600 hover:text-[#FF2E3A] text-xs lg:text-[13px] font-medium px-2.5 py-1 rounded-full hover:bg-slate-100/70 transition-all duration-200">Login</a>
                        <a href="{{ route('register') }}" class="btn-3d-red px-4 lg:px-4.5 py-1.5 rounded-full text-white text-xs lg:text-[13px] font-semibold bg-[#FF2E3A] hover:bg-[#FF2E3A]">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>
                <div class="flex items-center md:hidden">
                    <button type="button" class="mobile-menu-button inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/90 border border-sky-200 text-[#1E407A] hover:text-[#FF2E3A] hover:bg-white shadow-2xs focus:outline-none transition-all duration-200 cursor-pointer" aria-label="Toggle menu">
                        <svg class="hamburger-icon h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="close-icon hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
        <div class="mobile-menu hidden md:hidden mt-2.5 max-w-7xl mx-auto pointer-events-auto">
            <div class="pb-2">
                <div class="bg-white rounded-3xl p-4 space-y-3" style="border: 1.5px solid #BAE6FD; box-shadow: 0 7px 0 #BAE6FD, 0 16px 32px rgba(30, 64, 122, 0.12);">
                    <div class="space-y-1.5">
                        @php $mHome = request()->routeIs('home'); @endphp
                        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $mHome ? 'bg-[#FF2E3A] text-white font-extrabold' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}" style="{{ $mHome ? 'box-shadow: 0 4px 0 #C41420;' : '' }}">
                            <span class="w-7 h-7 rounded-xl flex items-center justify-center shrink-0" style="{{ $mHome ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #E0F2FE; color: #0284C7;' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </span>
                            <span>Beranda</span>
                        </a>

                        @php $mThemes = request()->routeIs('themes.*'); @endphp
                        <a href="{{ route('themes.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $mThemes ? 'bg-[#FF2E3A] text-white font-extrabold' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}" style="{{ $mThemes ? 'box-shadow: 0 4px 0 #C41420;' : '' }}">
                            <span class="w-7 h-7 rounded-xl flex items-center justify-center shrink-0" style="{{ $mThemes ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #FCE7F3; color: #DB2777;' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                            </span>
                            <span>Katalog Tema</span>
                        </a>

                        @php $mPrice = request()->routeIs('pricing'); @endphp
                        <a href="{{ route('pricing') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $mPrice ? 'bg-[#FF2E3A] text-white font-extrabold' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}" style="{{ $mPrice ? 'box-shadow: 0 4px 0 #C41420;' : '' }}">
                            <span class="w-7 h-7 rounded-xl flex items-center justify-center shrink-0" style="{{ $mPrice ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #FEF3C7; color: #D97706;' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </span>
                            <span>Harga</span>
                        </a>

                        @php $mHow = request()->routeIs('how-it-works'); @endphp
                        <a href="{{ route('how-it-works') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $mHow ? 'bg-[#FF2E3A] text-white font-extrabold' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}" style="{{ $mHow ? 'box-shadow: 0 4px 0 #C41420;' : '' }}">
                            <span class="w-7 h-7 rounded-xl flex items-center justify-center shrink-0" style="{{ $mHow ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #D1FAE5; color: #059669;' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </span>
                            <span>Cara Kerja</span>
                        </a>

                        @php $mFaq = request()->routeIs('faq'); @endphp
                        <a href="{{ route('faq') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $mFaq ? 'bg-[#FF2E3A] text-white font-extrabold' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}" style="{{ $mFaq ? 'box-shadow: 0 4px 0 #C41420;' : '' }}">
                            <span class="w-7 h-7 rounded-xl flex items-center justify-center shrink-0" style="{{ $mFaq ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #EDE9FE; color: #7C3AED;' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <span>FAQ</span>
                        </a>
                    </div>
                    <div class="pt-3.5 mt-2 space-y-2.5" style="border-top: 2px dashed #BAE6FD;">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-3d-red block text-center px-4 py-2.5 rounded-full text-sm font-extrabold text-white bg-[#FF2E3A]">Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-3d-white block w-full text-center px-4 py-2.5 rounded-full text-sm font-extrabold text-[#1E407A] bg-white border border-slate-300 hover:bg-slate-50 cursor-pointer">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-3d-white block text-center px-4 py-2.5 rounded-full text-sm font-extrabold text-[#1E407A] bg-white border border-slate-300 hover:bg-slate-50">Login</a>
                            <a href="{{ route('register') }}" class="btn-3d-red block text-center px-4 py-2.5 rounded-full text-sm font-extrabold text-white bg-[#FF2E3A]">Daftar Sekarang</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="relative z-10 flex-grow {{ request()->routeIs('home', 'login', 'register', 'themes.*', 'pricing', 'how-it-works', 'faq', 'about') ? '' : 'pt-16 sm:pt-20' }}">
        @yield('content')
    </main>

    <footer class="relative z-10 text-[#1E407A]" style="background-color: rgba(203, 234, 253, 0.78); border-top: 2px dashed #60A5FA; font-family: 'Nunito', var(--font-sans), sans-serif;">
        <div class="max-w-7xl mx-auto py-14 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div class="reveal-init reveal-up delay-100 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block focus:outline-none transition-transform duration-300 hover:scale-[1.03]" aria-label="SimpulTemu Beranda">
                        <img src="{{ asset('images/logo/logo-simpultemu.png') }}" alt="SimpulTemu" class="h-10 sm:h-11 w-auto object-contain">
                    </a>
                    <p class="text-sm text-slate-600 font-semibold leading-relaxed">
                        Platform undangan digital pernikahan yang modern, berkelas, dan personal. Mengabadikan cinta dalam satu tautan berharga.
                    </p>
                    <div class="pt-1">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A;">
                            "Bersama dalam Setiap Momen"
                        </span>
                    </div>
                    <div class="flex items-center gap-3 pt-1">
                        <a href="https://instagram.com/simpultemu.my.id" target="_blank" rel="noopener noreferrer" class="btn-3d-white w-9 h-9 rounded-full bg-white border border-slate-300 hover:bg-[#FF2E3A] text-[#1E407A] hover:text-white flex items-center justify-center transition-colors" title="Instagram @simpultemu.my.id">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="https://wa.me/6285113272182" target="_blank" rel="noopener noreferrer" class="btn-3d-white w-9 h-9 rounded-full bg-white border border-slate-300 hover:bg-[#25D366] text-[#1E407A] hover:text-white flex items-center justify-center transition-colors" title="WhatsApp +6285113272182">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        </a>
                        <a href="mailto:simpultemu2026@gmail.com" class="btn-3d-white w-9 h-9 rounded-full bg-white border border-slate-300 hover:bg-[#FF2E3A] text-[#1E407A] hover:text-white flex items-center justify-center transition-colors" title="Email simpultemu2026@gmail.com">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </a>
                    </div>
                </div>
                <div class="reveal-init reveal-up delay-250">
                    <h4 class="text-base font-bold mb-4 tracking-wide" style="font-family: 'Fredoka', 'Outfit', sans-serif; color: #1E407A;">Koleksi Desain</h4>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-600">
                        <li><a href="{{ route('themes.index') }}" class="hover:text-[#FF2E3A] transition-colors duration-200">Katalog Tema Basic &amp; Premium</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-[#FF2E3A] transition-colors duration-200">Paket &amp; Harga</a></li>
                    </ul>
                </div>
                <div class="reveal-init reveal-up delay-400">
                    <h4 class="text-base font-bold mb-4 tracking-wide" style="font-family: 'Fredoka', 'Outfit', sans-serif; color: #1E407A;">Pusat Bantuan</h4>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-600">
                        <li><a href="{{ route('how-it-works') }}" class="hover:text-[#FF2E3A] transition-colors duration-200">Alur Cara Kerja</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[#FF2E3A] transition-colors duration-200">Tanya Jawab (FAQ)</a></li>
                    </ul>
                </div>
                <div class="reveal-init reveal-up delay-550">
                    <h4 class="text-base font-bold mb-4 tracking-wide" style="font-family: 'Fredoka', 'Outfit', sans-serif; color: #1E407A;">Tentang &amp; Kontak</h4>
                    <ul class="space-y-3 text-sm font-semibold text-slate-600">
                        <li>
                            <a href="{{ route('about') }}" class="hover:text-[#FF2E3A] transition-colors duration-200">Visi &amp; Cerita Kami</a>
                        </li>
                        <li>
                            <a href="mailto:simpultemu2026@gmail.com" class="hover:text-[#FF2E3A] transition-colors duration-200 flex items-center gap-2 group">
                                <svg class="w-4 h-4 text-[#FF2E3A] group-hover:scale-110 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="truncate">simpultemu2026@gmail.com</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://instagram.com/simpultemu.my.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#FF2E3A] transition-colors duration-200 flex items-center gap-2 group">
                                <svg class="w-4 h-4 text-[#FF2E3A] group-hover:scale-110 transition-transform shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                                <span>simpultemu.my.id</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6285113272182" target="_blank" rel="noopener noreferrer" class="hover:text-[#FF2E3A] transition-colors duration-200 flex items-center gap-2 group">
                                <svg class="w-4 h-4 text-[#16A34A] group-hover:scale-110 transition-transform shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                                <span>+6285113272182</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Mitra Resmi -->
            <div class="reveal-init reveal-up delay-600 mt-10 p-4 sm:p-5 bg-white rounded-3xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4" style="border: 1.5px solid #BAE6FD; box-shadow: 0 6px 0 #BAE6FD;">
                <div class="flex items-center gap-3.5">
                    <div class="rounded-2xl bg-[#F8FBFF] border border-sky-100 flex items-center justify-center shrink-0 shadow-2xs overflow-hidden" style="width: 68px; height: 68px;">
                        <img src="{{ asset('images/partners/studio-fotokita.jpg') }}" alt="Studio Fotokita - Photobooth Online" class="w-full h-full object-cover" style="transform: scale(2.45) translateY(-2.5px); transform-origin: center 45%;">
                    </div>
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider mb-1" style="background-color: #E0F2FE; color: #0284C7;">Mitra Resmi</span>
                        <h5 class="text-sm font-bold leading-tight" style="font-family: 'Fredoka', 'Outfit', sans-serif; color: #1E407A;">Studio Fotokita &mdash; Photobooth Online &amp; Cetak Foto Strip Estetik</h5>
                        <p class="text-xs text-slate-600 font-semibold mt-0.5 leading-relaxed max-w-xl">Mau abadikan momen seru bareng pasangan atau sahabat? Coba photobooth online sekarang, pilih frame favoritmu, dan cetak foto strip estetik!</p>
                    </div>
                </div>
                <a href="https://studio-fotokita.zoema.web.id/" target="_blank" rel="noopener noreferrer" class="btn-3d-red inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FF2E3A] text-white text-xs font-extrabold shrink-0">
                    <span>Kunjungi Studio Fotokita</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>

            <div class="reveal-init reveal-up delay-700 mt-8 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs font-bold text-slate-500 gap-4" style="border-top: 2px dashed #93C5FD;">
                <p>&copy; {{ date('Y') }} SimpulTemu Wedding. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-6 text-slate-500">
                    <span>Eksklusif &amp; Modern</span>
                    <span>•</span>
                    <span>Ramah Mobile</span>
                    <span>•</span>
                    <span>RSVP Terintegrasi</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const menuBtn = document.querySelector('.mobile-menu-button');
        const mobileMenu = document.querySelector('.mobile-menu');
        const hamburgerIcon = document.querySelector('.hamburger-icon');
        const closeIcon = document.querySelector('.close-icon');

        let mobileMenuCloseTimer = null;
        menuBtn?.addEventListener('click', function() {
            if (!mobileMenu) return;
            const isOpening = mobileMenu.classList.contains('hidden') || !mobileMenu.classList.contains('is-open');

            if (mobileMenuCloseTimer) {
                clearTimeout(mobileMenuCloseTimer);
                mobileMenuCloseTimer = null;
            }

            if (isOpening) {
                mobileMenu.classList.remove('hidden');
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() {
                        mobileMenu.classList.add('is-open');
                    });
                });
                hamburgerIcon?.classList.add('hidden');
                closeIcon?.classList.remove('hidden');
            } else {
                mobileMenu.classList.remove('is-open');
                hamburgerIcon?.classList.remove('hidden');
                closeIcon?.classList.add('hidden');
                mobileMenuCloseTimer = setTimeout(function() {
                    if (!mobileMenu.classList.contains('is-open')) {
                        mobileMenu.classList.add('hidden');
                    }
                }, 350);
            }
        });

        // Navbar transparan di awal (Beranda, Katalog Tema, Harga, Cara Kerja, FAQ), berubah menjadi kapsul putih saat di-scroll
        (function() {
            const mainNavbar = document.getElementById('main-navbar');
            const transparentClass = mainNavbar ? mainNavbar.dataset.transparentClass : '';
            if (!mainNavbar || !transparentClass) {
                return;
            }

            const syncNavbarState = function() {
                if (window.scrollY > 24) {
                    mainNavbar.classList.remove(transparentClass);
                } else {
                    mainNavbar.classList.add(transparentClass);
                }
            };

            syncNavbarState();
            window.addEventListener('scroll', syncNavbarState, { passive: true });
        })();

        // Universal Scroll Reveal Engine (Silky Smooth)
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver(function(entries, obs) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('reveal-active');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                rootMargin: '0px 0px -50px 0px',
                threshold: 0.05
            });

            document.querySelectorAll('.reveal-init').forEach(function(el) {
                observer.observe(el);
            });

            document.querySelectorAll('.mascot-pop-stage').forEach(function(stage) {
                var msg = stage.getAttribute('data-mascot-msg');
                if (msg && !stage.querySelector('.mascot-speech-bubble')) {
                    var bubble = document.createElement('div');
                    bubble.className = 'mascot-speech-bubble';
                    bubble.setAttribute('aria-hidden', 'true');
                    bubble.innerHTML = '<svg class="mascot-cloud-svg" viewBox="0 0 260 104" preserveAspectRatio="none"><path d="M40 82 C14 82, 4 64, 14 46 C8 26, 28 10, 52 18 C66 4, 96 4, 114 16 C134 2, 168 4, 184 18 C208 10, 236 22, 234 44 C256 50, 256 78, 226 82 C208 94, 178 92, 160 84 C140 94, 112 94, 94 84 C74 94, 52 92, 40 82 Z" fill="#FFFDFD" stroke="#FB7185" stroke-width="2.8" stroke-linejoin="round"/></svg><span class="mascot-cloud-text"></span>';
                    bubble.querySelector('.mascot-cloud-text').textContent = msg;
                    stage.appendChild(bubble);
                }
                var hideTimer = null;
                stage.addEventListener('mouseenter', function() {
                    stage.style.setProperty('transform', 'translate3d(0, -8px, 0) scale(1.08) rotate(-5deg)', 'important');
                });
                stage.addEventListener('mouseleave', function() {
                    stage.style.removeProperty('transform');
                });
                stage.addEventListener('click', function() {
                    stage.classList.add('is-bubble-open');
                    if (hideTimer) { clearTimeout(hideTimer); }
                    hideTimer = setTimeout(function() {
                        stage.classList.remove('is-bubble-open');
                    }, 2800);
                });
            });
        });
    </script>
    @stack('scripts')
    <!-- Background 3D Besar (di belakang konten) + Ornamen 3D Depan -->
    <canvas id="scroll-3d-bg-canvas" class="scroll-3d-bg-stage" aria-hidden="true"></canvas>
    <canvas id="scroll-3d-canvas" class="scroll-3d-stage" aria-hidden="true"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/three@0.147.0/build/three.min.js"></script>
    <script>
        (function() {
            function init3DOrnaments() {
                var canvas = document.getElementById('scroll-3d-canvas');
                if (!canvas || typeof THREE === 'undefined' || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
                    return;
                }

                var renderer;
                var isNarrowMobile = window.innerWidth < 640;
                try {
                    renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: !isNarrowMobile, powerPreference: 'low-power' });
                } catch (e) {
                    return;
                }
                renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, window.innerWidth < 768 ? 1.25 : 1.5));
                renderer.setSize(window.innerWidth, window.innerHeight);

                var scene = new THREE.Scene();
                var camera = new THREE.PerspectiveCamera(42, window.innerWidth / window.innerHeight, 0.1, 100);
                camera.position.z = 12;

                // Pencahayaan cerah & glossy agar bentuk 3D tebal dan membulat terlihat jelas
                var ambientLight = new THREE.AmbientLight(0xffffff, 0.95);
                scene.add(ambientLight);

                var keyLight = new THREE.DirectionalLight(0xffffff, 1.35);
                keyLight.position.set(5, 8, 10);
                scene.add(keyLight);

                var rimLight = new THREE.DirectionalLight(0xffe4e6, 0.8);
                rimLight.position.set(-6, -4, 6);
                scene.add(rimLight);

                // Bentuk 3D Bintang Tebal & Membulat
                function createStarGeometry() {
                    var shape = new THREE.Shape();
                    var outerR = 0.82;
                    var innerR = 0.39;
                    for (var i = 0; i < 10; i++) {
                        var r = (i % 2 === 0) ? outerR : innerR;
                        var angle = (Math.PI / 2) + (i * Math.PI / 5);
                        var x = Math.cos(angle) * r;
                        var y = Math.sin(angle) * r;
                        if (i === 0) { shape.moveTo(x, y); } else { shape.lineTo(x, y); }
                    }
                    shape.closePath();
                    var geo = new THREE.ExtrudeGeometry(shape, {
                        depth: 0.24,
                        bevelEnabled: true,
                        bevelThickness: 0.16,
                        bevelSize: 0.13,
                        bevelSegments: 6,
                        curveSegments: 16
                    });
                    geo.center();
                    return geo;
                }

                // Bentuk 3D Love Tebal & Membulat
                function createHeartGeometry() {
                    var shape = new THREE.Shape();
                    shape.moveTo(0, -0.72);
                    shape.bezierCurveTo(0.26, -0.52, 0.88, -0.08, 0.88, 0.36);
                    shape.bezierCurveTo(0.88, 0.72, 0.42, 0.88, 0.0, 0.48);
                    shape.bezierCurveTo(-0.42, 0.88, -0.88, 0.72, -0.88, 0.36);
                    shape.bezierCurveTo(-0.88, -0.08, -0.26, -0.52, 0, -0.72);
                    var geo = new THREE.ExtrudeGeometry(shape, {
                        depth: 0.26,
                        bevelEnabled: true,
                        bevelThickness: 0.18,
                        bevelSize: 0.14,
                        bevelSegments: 8,
                        curveSegments: 24
                    });
                    geo.center();
                    return geo;
                }

                // Bentuk 3D Bunga 5 Kelopak Bulat (Kawaii Petal)
                function createFlowerGeometry() {
                    var shape = new THREE.Shape();
                    var petals = 5;
                    var offset = Math.PI / 2 - Math.PI / petals;
                    for (var i = 0; i < petals; i++) {
                        var a0 = offset + (i / petals) * Math.PI * 2;
                        var a1 = offset + ((i + 1) / petals) * Math.PI * 2;
                        var rIn = 0.24;
                        var rOut = 0.98;
                        var x0 = Math.cos(a0) * rIn, y0 = Math.sin(a0) * rIn;
                        var cx1 = Math.cos(a0 + 0.14) * rOut, cy1 = Math.sin(a0 + 0.14) * rOut;
                        var cx2 = Math.cos(a1 - 0.14) * rOut, cy2 = Math.sin(a1 - 0.14) * rOut;
                        var x1 = Math.cos(a1) * rIn, y1 = Math.sin(a1) * rIn;
                        if (i === 0) { shape.moveTo(x0, y0); }
                        shape.bezierCurveTo(cx1, cy1, cx2, cy2, x1, y1);
                    }
                    shape.closePath();
                    var geo = new THREE.ExtrudeGeometry(shape, {
                        depth: 0.18,
                        bevelEnabled: true,
                        bevelThickness: 0.13,
                        bevelSize: 0.10,
                        bevelSegments: 6,
                        curveSegments: 18
                    });
                    geo.center();
                    return geo;
                }

                // Bentuk 3D Bunga Sakura 5 Kelopak Berlekuk (Sesuai Referensi)
                function createSakuraGeometry() {
                    var shape = new THREE.Shape();
                    var petals = 5;
                    for (var i = 0; i < petals; i++) {
                        var mid = Math.PI / 2 + (i / petals) * Math.PI * 2;
                        var halfSpan = (Math.PI / petals) * 0.88;
                        var aStart = mid - halfSpan;
                        var aEnd = mid + halfSpan;
                        var rIn = 0.22;
                        var rPeak = 1.02;
                        var rNotch = 0.78;

                        var x0 = Math.cos(aStart) * rIn, y0 = Math.sin(aStart) * rIn;
                        var xNotch = Math.cos(mid) * rNotch, yNotch = Math.sin(mid) * rNotch;
                        var x1 = Math.cos(aEnd) * rIn, y1 = Math.sin(aEnd) * rIn;

                        if (i === 0) { shape.moveTo(x0, y0); }
                        // Sisi kiri kelopak menuju lekukan tengah
                        shape.bezierCurveTo(
                            Math.cos(mid - halfSpan * 0.92) * 0.72, Math.sin(mid - halfSpan * 0.92) * 0.72,
                            Math.cos(mid - halfSpan * 0.45) * rPeak, Math.sin(mid - halfSpan * 0.45) * rPeak,
                            xNotch, yNotch
                        );
                        // Dari lekukan tengah menuju sisi kanan kelopak
                        shape.bezierCurveTo(
                            Math.cos(mid + halfSpan * 0.45) * rPeak, Math.sin(mid + halfSpan * 0.45) * rPeak,
                            Math.cos(mid + halfSpan * 0.92) * 0.72, Math.sin(mid + halfSpan * 0.92) * 0.72,
                            x1, y1
                        );
                    }
                    shape.closePath();
                    var geo = new THREE.ExtrudeGeometry(shape, {
                        depth: 0.17,
                        bevelEnabled: true,
                        bevelThickness: 0.12,
                        bevelSize: 0.09,
                        bevelSegments: 6,
                        curveSegments: 16
                    });
                    geo.center();
                    return geo;
                }

                var starGeo = createStarGeometry();
                var heartGeo = createHeartGeometry();
                var flowerGeo = createFlowerGeometry();
                var sakuraGeo = createSakuraGeometry();
                var flowerCenterGeo = new THREE.SphereGeometry(0.30, 20, 16);
                flowerCenterGeo.scale(1, 1, 0.88);

                var starMat = new THREE.MeshStandardMaterial({
                    color: 0xf59e0b,
                    emissive: 0xb45309,
                    emissiveIntensity: 0.08,
                    roughness: 0.34,
                    metalness: 0.05
                });

                var heartMatCoral = new THREE.MeshStandardMaterial({
                    color: 0xfb7185,
                    emissive: 0xe11d48,
                    emissiveIntensity: 0.18,
                    roughness: 0.22,
                    metalness: 0.08
                });

                var heartMatPink = new THREE.MeshStandardMaterial({
                    color: 0xf472b6,
                    emissive: 0xdb2777,
                    emissiveIntensity: 0.16,
                    roughness: 0.23,
                    metalness: 0.08
                });

                var flowerMat = new THREE.MeshStandardMaterial({
                    color: 0xc084fc,
                    emissive: 0x7e22ce,
                    emissiveIntensity: 0.15,
                    roughness: 0.25,
                    metalness: 0.08
                });

                var flowerPinkMat = new THREE.MeshStandardMaterial({
                    color: 0xff54a8,
                    emissive: 0xdb2777,
                    emissiveIntensity: 0.16,
                    roughness: 0.22,
                    metalness: 0.06
                });

                var flowerYellowMat = new THREE.MeshStandardMaterial({
                    color: 0xf59e0b,
                    emissive: 0xb45309,
                    emissiveIntensity: 0.08,
                    roughness: 0.34,
                    metalness: 0.05
                });

                var flowerCenterMat = new THREE.MeshStandardMaterial({
                    color: 0xfef08a,
                    emissive: 0xeab308,
                    emissiveIntensity: 0.15,
                    roughness: 0.18,
                    metalness: 0.08
                });

                var flowerOrangeCenterMat = new THREE.MeshStandardMaterial({
                    color: 0xf97316,
                    emissive: 0xea580c,
                    emissiveIntensity: 0.18,
                    roughness: 0.18,
                    metalness: 0.10
                });

                var geomMap = {
                    star: starGeo,
                    heart: heartGeo,
                    flower: sakuraGeo,
                    flowerPink: flowerGeo
                };

                // Konfigurasi 5 objek 3D beraneka bentuk (bisa ditarik & dilempar!)
                var hasHeroGap = !!document.getElementById('beranda-stage');
                var homeSections = hasHeroGap ? Array.prototype.slice.call(document.querySelectorAll('section')) : [];
                var curSwap = 1;
                var configs = [
                    { type: 'star',       mat: starMat,         xPct: -0.92, yPct:  0.52, swapYPct:  0.02, mobYPct:  0.76, mobSwapYPct:  0.54, arcX: -0.42, arcY:  0.34, baseScale: 0.38, swayAmp: 0.28, speed: 0.16, dir:  1, desktopOnly: false, heroGapX: -0.16, heroGapY: 0.62 },
                    { type: 'heart',      mat: heartMatCoral,   xPct:  0.86, yPct:  0.26, swapYPct: -0.46, mobYPct:  0.64, mobSwapYPct: -0.64, arcX:  0.46, arcY: -0.26, baseScale: 0.42, swayAmp: 0.45, speed: 0.22, dir: -1, desktopOnly: true,  heroGapX: 0.08, heroGapY: 0.06 },
                    { type: 'flower',     mat: flowerPinkMat,   xPct: -0.92, yPct: -0.06, swapYPct: -0.50, mobYPct: -0.68, mobSwapYPct: -0.48, arcX:  0.32, arcY: -0.34, baseScale: 0.39, swayAmp: 0.30, speed: 0.19, dir: -1, desktopOnly: false, heroGapX: -0.92, heroGapY: 0.42 },
                    { type: 'heart',      mat: heartMatPink,    xPct: -0.91, yPct: -0.52, swapYPct:  0.48, arcX: -0.28, arcY:  0.38, baseScale: 0.38, swayAmp: 0.35, speed: 0.18, dir:  1, desktopOnly: true  },
                    { type: 'flowerPink', mat: flowerYellowMat, xPct:  0.89, yPct: -0.46, swapYPct:  0.44, mobYPct: -0.78, mobSwapYPct:  0.72, arcX: -0.48, arcY:  0.28, baseScale: 0.39, swayAmp: 0.35, speed: 0.25, dir: -1, desktopOnly: true  }
                ];

                function getRealViewportWidth() {
                    var iw = window.innerWidth || 0;
                    var cw = document.documentElement ? document.documentElement.clientWidth : 0;
                    var vv = (window.visualViewport && window.visualViewport.width) ? window.visualViewport.width : 0;
                    var w = iw || cw || 390;
                    if (cw > 0 && cw < w) w = cw;
                    if (vv > 0 && vv < w) w = vv;
                    return w;
                }
                var initIsMobile = getRealViewportWidth() < 768;

                var items = configs.map(function(cfg, idx) {
                    var obj;
                    if (cfg.type === 'flower' || cfg.type === 'flowerPink') {
                        obj = new THREE.Group();
                        var petalsMesh = new THREE.Mesh(geomMap[cfg.type], cfg.mat);
                        var centerMat = (cfg.type === 'flowerPink') ? flowerOrangeCenterMat : flowerCenterMat;
                        var centerMesh = new THREE.Mesh(flowerCenterGeo, centerMat);
                        obj.add(petalsMesh);
                        obj.add(centerMesh);
                    } else {
                        obj = new THREE.Mesh(geomMap[cfg.type], cfg.mat);
                    }
                    obj.visible = !(cfg.desktopOnly && initIsMobile);
                    var initS = cfg.baseScale * (initIsMobile ? 0.38 : 1);
                    obj.scale.set(initS, initS, initS);
                    scene.add(obj);
                    return {
                        mesh: obj,
                        cfg: cfg,
                        idx: idx,
                        offX: 0,
                        offY: 0,
                        vx: 0,
                        vy: 0,
                        spinX: 0,
                        spinY: 0,
                        extraRotX: 0,
                        extraRotY: 0,
                        popScale: 0,
                        isDragging: false
                    };
                });

                function getViewBounds() {
                    var vFov = (camera.fov * Math.PI) / 180;
                    var halfH = Math.tan(vFov / 2) * camera.position.z;
                    var halfW = halfH * camera.aspect;
                    return { halfW: halfW, halfH: halfH };
                }

                var bounds = getViewBounds();
                // Scene & Renderer kedua untuk Background 3D ukuran besar di belakang konten
                var bgCanvas = document.getElementById('scroll-3d-bg-canvas');
                var bgRenderer = null;
                var bgScene = null;
                var bgItems = [];
                if (bgCanvas) {
                    try {
                        bgRenderer = new THREE.WebGLRenderer({ canvas: bgCanvas, alpha: true, antialias: !isNarrowMobile, powerPreference: 'low-power' });
                        bgRenderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, window.innerWidth < 768 ? 1.0 : 1.25));
                        bgRenderer.setSize(window.innerWidth, window.innerHeight);
                        bgScene = new THREE.Scene();
                        bgScene.add(new THREE.AmbientLight(0xffffff, 1.0));
                        var bgKey = new THREE.DirectionalLight(0xffffff, 1.2);
                        bgKey.position.set(5, 7, 9);
                        bgScene.add(bgKey);

                        var isFullPageBg3D = document.body.classList.contains('has-3d-page-bg');
                        var bgConfigs = isFullPageBg3D ? [
                            { type: 'star',  mat: starMat,      xPct: -0.64, yPct:  0.42, scale: 1.32, dir:  1, freeDrift: true },
                            { type: 'heart', mat: heartMatPink, xPct:  0.64, yPct: -0.38, scale: 1.42, dir: -1, freeDrift: true }
                        ] : [
                            { type: 'heart',  mat: heartMatPink,  xPct: -0.54, yPct:  0.12, scale: 1.45, dir:  1 },
                            { type: 'flower', mat: flowerPinkMat, xPct:  0.54, yPct: -0.14, scale: 1.38, dir: -1 }
                        ];
                        bgItems = bgConfigs.map(function(bc, bi) {
                            var mesh;
                            if (bc.type === 'flower' || bc.type === 'flowerPink') {
                                mesh = new THREE.Group();
                                mesh.add(new THREE.Mesh(geomMap[bc.type], bc.mat));
                                mesh.add(new THREE.Mesh(flowerCenterGeo, bc.type === 'flowerPink' ? flowerOrangeCenterMat : flowerCenterMat));
                            } else {
                                mesh = new THREE.Mesh(geomMap[bc.type], bc.mat);
                            }
                            var bsInit = bc.scale * (initIsMobile ? 0.40 : 1);
                            mesh.scale.set(bsInit, bsInit, bsInit);
                            bgScene.add(mesh);
                            return { mesh: mesh, cfg: bc, idx: bi };
                        });
                    } catch (e) {
                        bgRenderer = null;
                    }
                }

                window.addEventListener('resize', function() {
                    camera.aspect = window.innerWidth / window.innerHeight;
                    camera.updateProjectionMatrix();
                    renderer.setSize(window.innerWidth, window.innerHeight);
                    if (bgRenderer) bgRenderer.setSize(window.innerWidth, window.innerHeight);
                    bounds = getViewBounds();
                }, { passive: true });

                // Interaksi Raycaster: Tarik & Lempar Objek 3D dengan Kursor!
                var raycaster = new THREE.Raycaster();
                var pointerNDC = new THREE.Vector2();
                var dragPlane = new THREE.Plane(new THREE.Vector3(0, 0, 1), 0);
                var worldPoint = new THREE.Vector3();
                var activeDrag = null;
                var grabOffset = new THREE.Vector3();
                var lastWorldPos = new THREE.Vector3();
                var lastMoveTime = 0;

                function updatePointer(clientX, clientY) {
                    pointerNDC.x = (clientX / window.innerWidth) * 2 - 1;
                    pointerNDC.y = -(clientY / window.innerHeight) * 2 + 1;
                    raycaster.setFromCamera(pointerNDC, camera);
                }

                function getVisibleMeshes() {
                    var arr = [];
                    for (var i = 0; i < items.length; i++) {
                        if (items[i].mesh.visible) { arr.push(items[i].mesh); }
                    }
                    return arr;
                }

                function findItemByMesh(obj) {
                    var curr = obj;
                    while (curr) {
                        for (var i = 0; i < items.length; i++) {
                            if (items[i].mesh === curr) { return items[i]; }
                        }
                        curr = curr.parent;
                    }
                    return null;
                }

                window.addEventListener('pointerdown', function(e) {
                    updatePointer(e.clientX, e.clientY);
                    var hits = raycaster.intersectObjects(getVisibleMeshes(), true);
                    if (hits.length > 0) {
                        var item = findItemByMesh(hits[0].object);
                        if (item) {
                            e.preventDefault();
                            activeDrag = item;
                            item.isDragging = true;
                            item.vx = 0;
                            item.vy = 0;
                            if (raycaster.ray.intersectPlane(dragPlane, worldPoint)) {
                                grabOffset.copy(item.mesh.position).sub(worldPoint);
                                lastWorldPos.copy(worldPoint);
                                lastMoveTime = performance.now();
                            }
                            document.body.style.cursor = 'grabbing';
                        }
                    }
                }, { passive: false });

                window.addEventListener('pointermove', function(e) {
                    updatePointer(e.clientX, e.clientY);
                    if (activeDrag) {
                        if (raycaster.ray.intersectPlane(dragPlane, worldPoint)) {
                            var now = performance.now();
                            var dt = Math.max(8, now - lastMoveTime) / 1000;
                            var newWorldX = worldPoint.x + grabOffset.x;
                            var newWorldY = worldPoint.y + grabOffset.y;

                            var dx = worldPoint.x - lastWorldPos.x;
                            var dy = worldPoint.y - lastWorldPos.y;
                            activeDrag.vx = Math.max(-0.65, Math.min(0.65, (dx / dt) * 0.016));
                            activeDrag.vy = Math.max(-0.65, Math.min(0.65, (dy / dt) * 0.016));
                            activeDrag.spinY = activeDrag.vx * 0.45;
                            activeDrag.spinX = -activeDrag.vy * 0.45;

                            var baseX = activeDrag.cfg.xPct * bounds.halfW;
                            var baseY = activeDrag.cfg.yPct * bounds.halfH;

                            activeDrag.offX = newWorldX - baseX;
                            activeDrag.offY = newWorldY - baseY;

                            lastWorldPos.copy(worldPoint);
                            lastMoveTime = now;
                        }
                        return;
                    }

                    var hits = raycaster.intersectObjects(getVisibleMeshes(), true);
                    document.body.style.cursor = hits.length > 0 ? 'grab' : '';
                }, { passive: true });

                function releaseDrag() {
                    if (activeDrag) {
                        activeDrag.isDragging = false;
                        activeDrag = null;
                        document.body.style.cursor = '';
                    }
                }
                window.addEventListener('pointerup', releaseDrag, { passive: true });
                window.addEventListener('pointercancel', releaseDrag, { passive: true });

                var targetScroll = window.scrollY || window.pageYOffset || 0;
                var smoothScroll = targetScroll;

                window.addEventListener('scroll', function() {
                    targetScroll = window.scrollY || window.pageYOffset || 0;
                }, { passive: true });

                function animate(now) {
                    if (document.hidden) {
                        requestAnimationFrame(animate);
                        return;
                    }
                    var t = now * 0.001;
                    smoothScroll += (targetScroll - smoothScroll) * 0.085;
                    var scrollDelta = targetScroll - smoothScroll;
                    var isMobile = getRealViewportWidth() < 768;

                    var targetSwap = 1;
                    if (hasHeroGap && homeSections.length > 1) {
                        var refY = smoothScroll + window.innerHeight * 0.45;
                        var centers = [];
                        for (var s = 0; s < homeSections.length; s++) {
                            centers.push(homeSections[s].offsetTop + homeSections[s].offsetHeight * 0.42);
                        }
                        if (refY <= centers[0]) {
                            targetSwap = 1;
                        } else if (refY >= centers[centers.length - 1]) {
                            targetSwap = ((centers.length - 1) % 2 === 0) ? 1 : -1;
                        } else {
                            for (var k = 0; k < centers.length - 1; k++) {
                                if (refY >= centers[k] && refY <= centers[k + 1]) {
                                    var span = Math.max(1, centers[k + 1] - centers[k]);
                                    var p = (refY - centers[k]) / span;
                                    var ease = 0.5 - 0.5 * Math.cos(Math.PI * p);
                                    var fromSign = (k % 2 === 0) ? 1 : -1;
                                    targetSwap = fromSign * (1 - 2 * ease);
                                    break;
                                }
                            }
                        }
                    } else if (!hasHeroGap) {
                        // Untuk halaman lain (seperti Katalog Tema), tukar posisi kiri <-> kanan halus mengikuti jarak scroll
                        targetSwap = Math.cos((smoothScroll / 520) * Math.PI);
                    }
                    curSwap += (targetSwap - curSwap) * 0.08;

                    for (var i = 0; i < items.length; i++) {
                        var item = items[i];
                        var c = item.cfg;
                        var m = item.mesh;

                        if (c.desktopOnly && isMobile) {
                            m.visible = false;
                            continue;
                        }
                        m.visible = true;

                        var mobileFactor = isMobile ? 0.38 : 1;
                        var gapBlend = (hasHeroGap && !isMobile && typeof c.heroGapX === 'number')
                            ? Math.max(0, 1 - (smoothScroll / 220))
                            : 0;
                        var swapBlend = (1 - curSwap) * 0.5;
                        var midArc = Math.sin(swapBlend * Math.PI);
                        var swappedXPct = (c.xPct * curSwap) + (c.arcX || 0) * midArc;
                        var effXPct = (typeof c.heroGapX === 'number')
                            ? (c.heroGapX * gapBlend + swappedXPct * (1 - gapBlend))
                            : swappedXPct;
                        var startYPct = (isMobile && typeof c.mobYPct === 'number') ? c.mobYPct : c.yPct;
                        var endYPct = (isMobile && typeof c.mobSwapYPct === 'number')
                            ? c.mobSwapYPct
                            : (typeof c.swapYPct === 'number' ? c.swapYPct : startYPct);
                        var baseYPct = startYPct * (1 - swapBlend) + endYPct * swapBlend + (c.arcY || 0) * midArc;
                        var effYPct = (typeof c.heroGapY === 'number')
                            ? (c.heroGapY * gapBlend + baseYPct * (1 - gapBlend))
                            : baseYPct;
                        var baseX = effXPct * bounds.halfW;
                        var baseY = effYPct * bounds.halfH;

                        var swayX = Math.sin((smoothScroll * 0.0042) + (i * 1.8) + (t * 0.5)) * c.swayAmp * mobileFactor;
                        var floatY = Math.cos((t * 1.4) + (i * 1.5)) * 0.18 - Math.max(-1.6, Math.min(1.6, scrollDelta * 0.0045 * (1 + c.speed)));

                        if (!item.isDragging) {
                            // Terapkan kecepatan lemparan + pantulan di tepi layar + redaman lembut
                            item.offX += item.vx;
                            item.offY += item.vy;
                            item.vx *= 0.965;
                            item.vy *= 0.965;

                            var worldX = baseX + swayX + item.offX;
                            var worldY = baseY + floatY + item.offY;
                            var pad = isMobile ? 0.24 : 0.55;

                            if (worldX > bounds.halfW - pad) {
                                item.offX = (bounds.halfW - pad) - (baseX + swayX);
                                item.vx = -Math.abs(item.vx) * 0.82;
                            } else if (worldX < -bounds.halfW + pad) {
                                item.offX = (-bounds.halfW + pad) - (baseX + swayX);
                                item.vx = Math.abs(item.vx) * 0.82;
                            }

                            if (worldY > bounds.halfH - pad) {
                                item.offY = (bounds.halfH - pad) - (baseY + floatY);
                                item.vy = -Math.abs(item.vy) * 0.82;
                            } else if (worldY < -bounds.halfH + pad) {
                                item.offY = (-bounds.halfH + pad) - (baseY + floatY);
                                item.vy = Math.abs(item.vy) * 0.82;
                            }

                            // Perlahan kembali ke posisi orbit asal setelah lemparan melambat
                            if (Math.abs(item.vx) < 0.015 && Math.abs(item.vy) < 0.015) {
                                item.offX *= 0.985;
                                item.offY *= 0.985;
                            }

                            item.extraRotX += item.spinX;
                            item.extraRotY += item.spinY;
                            item.spinX *= 0.97;
                            item.spinY *= 0.97;
                        }

                        m.position.x = baseX + (item.isDragging ? 0 : swayX) + item.offX;
                        m.position.y = baseY + (item.isDragging ? 0 : floatY) + item.offY;

                        m.rotation.y = (smoothScroll * 0.0055 * c.dir) + (t * 0.75 * c.dir) + (i * 0.9) + item.extraRotY;
                        m.rotation.x = Math.sin((smoothScroll * 0.003) + (t * 0.8) + i) * 0.42 + item.extraRotX;
                        m.rotation.z = Math.sin((smoothScroll * 0.0025 * c.dir) + (t * 0.6) + i) * 0.24;

                        // Efek tiba-tiba membesar saat scroll bergerak lalu mengecil kembali + gelombang besar-kecil
                        var scrollWave = Math.sin((smoothScroll * 0.009) + (i * 1.7));
                        var targetPop = Math.min(0.48, Math.abs(scrollDelta) * 0.005);
                        item.popScale += (targetPop - item.popScale) * (targetPop > item.popScale ? 0.22 : 0.075);
                        var swapSwell = hasHeroGap ? (1 - Math.abs(curSwap)) * 0.22 : 0;
                        var scrollPulse = 0.92 + 0.36 * scrollWave + item.popScale + swapSwell + 0.05 * Math.sin(t * 2.4 + i);
                        scrollPulse = isMobile
                            ? Math.max(0.78, Math.min(1.08, scrollPulse))
                            : Math.max(0.55, Math.min(1.58, scrollPulse));
                        if (item.isDragging) { scrollPulse = isMobile ? 1.15 : 1.35; }

                        var s = c.baseScale * mobileFactor * scrollPulse;
                        m.scale.set(s, s, s);
                    }

                    if (bgRenderer && bgScene) {
                        for (var b = 0; b < bgItems.length; b++) {
                            var biItem = bgItems[b];
                            var bc = biItem.cfg;
                            var bm = biItem.mesh;
                            var bMob = isMobile ? 0.40 : 1;
                            if (bc.freeDrift) {
                                var driftX = Math.sin(t * 0.27 + b * 2.4) * 0.22 + Math.cos(smoothScroll * 0.0021 + b * 1.9) * 0.18;
                                var driftY = Math.cos(t * 0.33 + b * 1.7) * 0.26 + Math.sin(smoothScroll * 0.0019 + b * 2.7) * 0.22;
                                bm.position.x = (bc.xPct * bounds.halfW * 0.85) + driftX * bounds.halfW * 0.55;
                                bm.position.y = (bc.yPct * bounds.halfH * 0.82) + driftY * bounds.halfH * 0.65;
                            } else {
                                bm.position.x = (bc.xPct * curSwap * bounds.halfW) + Math.sin(t * 0.4 + b * 2) * 0.35;
                                bm.position.y = (bc.yPct * bounds.halfH) + Math.cos(t * 0.55 + b * 1.6) * 0.25;
                            }
                            bm.rotation.y = (smoothScroll * 0.0028 * bc.dir) + (t * 0.32 * bc.dir) + b;
                            bm.rotation.x = Math.sin(t * 0.35 + b) * 0.28;
                            bm.rotation.z = Math.cos(t * 0.25 + b) * 0.18;
                            var scaleWave = bc.freeDrift
                                ? Math.max(0.50, Math.min(isMobile ? 1.12 : 1.80, 0.94 + 0.50 * Math.sin(t * 0.42 + b * 2.5) + 0.30 * Math.cos(smoothScroll * 0.0045 + b * 1.8)))
                                : (1 + 0.08 * Math.sin(smoothScroll * 0.004 + b));
                            var bs = bc.scale * bMob * scaleWave;
                            bm.scale.set(bs, bs, bs);
                        }
                        bgRenderer.render(bgScene, camera);
                    }

                    renderer.render(scene, camera);
                    requestAnimationFrame(animate);
                }
                animate(performance.now());
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init3DOrnaments);
            } else {
                init3DOrnaments();
            }
        })();
    </script>
    @include('auth.partials.floating-auth-sheet')
</body>
</html>
