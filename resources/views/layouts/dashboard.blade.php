<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SimpulTemu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@500;600;700;800&family=Outfit:wght@600;700&family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-icon.png') }}">
    
    <!-- Script Preload: Langsung terapkan status collapsed agar tidak berkedip (No FOUC) -->
    <script>
        (function() {
            try {
                if (localStorage.getItem('simpultemu_sidebar_collapsed') === 'true' && window.innerWidth >= 768) {
                    document.documentElement.classList.add('sidebar-is-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        /* Smooth transitions */
        #dashboard-sidebar {
            transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1), transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }
        #dashboard-main {
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Desktop: Compact Expanded & Collapsed Sidebar State */
        @media (max-width: 767px) {
            #dashboard-sidebar {
                width: 14.5rem !important; /* 232px compact mobile drawer */
                transition: transform 0.44s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.32s ease !important;
                will-change: transform;
            }
            #dashboard-sidebar:not(.is-mobile-open) {
                box-shadow: none !important;
            }
            #dashboard-sidebar .sidebar-nav-item {
                transition: transform 0.38s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.34s ease, background-color 0.2s ease, color 0.2s ease;
            }
            #dashboard-sidebar:not(.is-mobile-open) .sidebar-nav-item {
                opacity: 0;
                transform: translateX(-14px);
            }
            #dashboard-sidebar.is-mobile-open .sidebar-nav-item {
                opacity: 1;
                transform: translateX(0);
            }
            #mobile-sidebar-backdrop {
                transition: opacity 0.38s cubic-bezier(0.16, 1, 0.3, 1) !important;
            }
        }

        @media (min-width: 768px) {
            #dashboard-sidebar {
                width: 13.75rem; /* 220px compact desktop sidebar */
            }

            html.sidebar-is-collapsed #dashboard-sidebar,
            #dashboard-sidebar.is-collapsed {
                width: 4.25rem !important; /* 68px */
            }

            /* Sembunyikan elemen teks saat sidebar menyusut */
            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-text,
            #dashboard-sidebar.is-collapsed .sidebar-text,
            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-logo-full,
            #dashboard-sidebar.is-collapsed .sidebar-logo-full,
            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-btn-collapse,
            #dashboard-sidebar.is-collapsed .sidebar-btn-collapse,
            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-profile-full,
            #dashboard-sidebar.is-collapsed .sidebar-profile-full {
                display: none !important;
            }

            /* Tampilkan logo icon mini dan profil mini saat menyusut */
            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-logo-mini,
            #dashboard-sidebar.is-collapsed .sidebar-logo-mini,
            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-profile-mini,
            #dashboard-sidebar.is-collapsed .sidebar-profile-mini {
                display: flex !important;
            }

            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-header-box,
            #dashboard-sidebar.is-collapsed .sidebar-header-box {
                padding: 0.625rem 0.5rem !important;
                justify-content: center !important;
            }

            /* Item navigasi menjadi di tengah (centered icon) */
            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-nav-item,
            #dashboard-sidebar.is-collapsed .sidebar-nav-item {
                justify-content: center !important;
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }

            html.sidebar-is-collapsed #dashboard-sidebar .sidebar-nav-item .sidebar-icon-pill,
            #dashboard-sidebar.is-collapsed .sidebar-nav-item .sidebar-icon-pill {
                margin-right: 0 !important;
            }
        }

        /* Jarak ikon & teks menu saat sidebar terbuka (berlaku di desktop & mobile) */
        #dashboard-sidebar .sidebar-nav-item .sidebar-icon-pill {
            margin-right: 0.6rem;
            width: 1.75rem;
            height: 1.75rem;
        }

        /* Experimental: Smooth Card Slide Active Indicator di Sidebar */
        #sidebar-active-indicator {
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 0;
            background-color: #FF2E3A;
            border-radius: 14px;
            box-shadow: 0 4px 0 #C41420, 0 6px 12px rgba(255, 46, 58, 0.22);
            pointer-events: none;
            z-index: 0;
            opacity: 0;
            transform-origin: top left;
            will-change: transform;
        }
        #sidebar-active-indicator.is-sliding {
            animation: sidebarCardSlide 220ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes sidebarCardSlide {
            0% {
                transform: translate3d(var(--from-x), var(--from-y), 0) scale(var(--from-sx), var(--from-sy));
            }
            100% {
                transform: translate3d(var(--to-x), var(--to-y), 0) scale(1, 1);
            }
        }
        #dashboard-sidebar.has-sliding-indicator #dashboard-sidebar-nav .sidebar-nav-item.is-active-nav {
            background-color: transparent !important;
            box-shadow: none !important;
        }
        #dashboard-sidebar .sidebar-nav-item {
            z-index: 1;
            padding-top: 0.46rem !important;
            padding-bottom: 0.46rem !important;
            padding-left: 0.7rem !important;
            padding-right: 0.7rem !important;
            font-size: 13px !important;
            line-height: 1.3 !important;
        }

        /* Hide scrollbar visually on sidebar while preserving scroll if viewport is ultra-short */
        #dashboard-sidebar,
        #dashboard-sidebar nav,
        #dashboard-sidebar .overflow-y-auto {
            overflow-x: hidden !important;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        #dashboard-sidebar nav::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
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
        .mascot-pop-stage.reveal-active .mascot-pop-circle {
            animation: mascotCirclePopIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .mascot-pop-stage.reveal-active .mascot-pop-char {
            opacity: 0;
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

        #dashboard-sidebar nav::-webkit-scrollbar-horizontal,
        #dashboard-sidebar::-webkit-scrollbar-horizontal {
            display: none !important;
            height: 0 !important;
            width: 0 !important;
        }

        /* Admin Geometric Ornament Background (Ultra-subtle, Minimalist Watermark) */
        .admin-geometric-canvas {
            background-color: #F8FAFC;
            background-image: 
                radial-gradient(circle at 15% 10%, rgba(2, 132, 199, 0.03) 0%, transparent 45%),
                radial-gradient(circle at 85% 18%, rgba(2, 132, 199, 0.02) 0%, transparent 40%),
                url('{{ asset("images/patterns/admin-geometric-simple.svg") }}?v=20261122_03');
            background-repeat: no-repeat, no-repeat, repeat;
            background-size: 850px 650px, 650px 550px, 96px 96px;
            background-position: top left, top right, 0 0;
            background-attachment: local, local, local;
        }

        /* User & Admin Dashboard Square Grid Background (Biru Pastel #DFF3FF + Jaring Putih) */
        .user-square-grid-canvas {
            background-color: #DFF3FF;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.72) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.72) 1px, transparent 1px);
            background-size: 40px 40px;
            background-attachment: local;
        }

        /* Playful Typography & 3D Tactile Press Buttons */
        .playful-dash-scope {
            font-family: 'Nunito', var(--font-sans), sans-serif;
        }
        .playful-display {
            font-family: 'Fredoka', 'Outfit', sans-serif !important;
            letter-spacing: -0.015em !important;
        }
        .btn-3d-red,
        .btn-3d-white,
        .btn-3d-yellow,
        .btn-3d-emerald {
            transition: transform 0.14s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.14s ease, background-color 0.2s ease;
            user-select: none;
        }
        .btn-3d-red {
            box-shadow: 0 5px 0 #C41420, 0 8px 16px rgba(255, 46, 58, 0.22);
        }
        .btn-3d-red:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 0 #C41420, 0 12px 20px rgba(255, 46, 58, 0.28);
        }
        .btn-3d-red:active {
            transform: translateY(4px) !important;
            box-shadow: 0 1px 0 #C41420, 0 2px 6px rgba(255, 46, 58, 0.18) !important;
        }
        .btn-3d-white {
            box-shadow: 0 4px 0 #94A3B8, 0 6px 12px rgba(15, 23, 42, 0.08);
        }
        .btn-3d-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 0 #94A3B8, 0 10px 16px rgba(15, 23, 42, 0.12);
        }
        .btn-3d-white:active {
            transform: translateY(3px) !important;
            box-shadow: 0 1px 0 #94A3B8, 0 2px 5px rgba(15, 23, 42, 0.06) !important;
        }
        .btn-3d-yellow {
            box-shadow: 0 5px 0 #EAB308, 0 8px 16px rgba(234, 179, 8, 0.24);
        }
        .btn-3d-yellow:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 0 #EAB308, 0 12px 20px rgba(234, 179, 8, 0.30);
        }
        .btn-3d-yellow:active {
            transform: translateY(4px) !important;
            box-shadow: 0 1px 0 #EAB308, 0 2px 6px rgba(234, 179, 8, 0.18) !important;
        }
        .btn-3d-emerald {
            box-shadow: 0 4px 0 #047857, 0 6px 14px rgba(16, 185, 129, 0.22);
        }
        .btn-3d-emerald:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 0 #047857, 0 10px 18px rgba(16, 185, 129, 0.28);
        }
        .btn-3d-emerald:active {
            transform: translateY(3px) !important;
            box-shadow: 0 1px 0 #047857, 0 2px 5px rgba(16, 185, 129, 0.16) !important;
        }
        .playful-dash-card {
            box-shadow: 0 6px 0 var(--card-shadow, #BAE6FD);
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .playful-dash-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 0 var(--card-shadow, #BAE6FD);
        }
    </style>
</head>
<body class="playful-dash-scope bg-[#DFF3FF] text-[#1E407A] antialiased min-h-screen selection:bg-[#DBF6FF] selection:text-[#FF2E3A]">
    
    <!-- Mobile Floating Top Bar (< md) -->
    <style>
        @media (max-width: 767px) {
            #mobile-dashboard-navbar {
                position: fixed;
                top: 8px;
                left: 10px;
                right: 10px;
                z-index: 40;
                border-radius: 16px;
                background-color: transparent;
                border: 1px solid transparent;
                box-shadow: none;
                transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, backdrop-filter 0.25s ease;
            }
            #mobile-dashboard-navbar.is-scrolled {
                background-color: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-color: rgba(226, 232, 240, 0.85);
                box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            }
            #dashboard-main {
                padding-top: 4.25rem;
            }
        }
    </style>
    <header id="mobile-dashboard-navbar" class="md:hidden px-3.5 py-2.5 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <button type="button" onclick="openMobileSidebar()" class="p-2 -ml-1 text-slate-700 hover:text-slate-900 hover:bg-white/60 rounded-xl transition cursor-pointer" aria-label="Buka Menu Sidebar">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <a href="{{ route('home') }}" class="flex items-center focus:outline-none">
                <img src="{{ asset('images/logo/logo-simpultemu.png') }}" alt="SimpulTemu" class="h-8 w-auto object-contain">
            </a>
        </div>
        
        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard') }}" class="w-8 h-8 rounded-full bg-gradient-to-br from-[#FF2E3A] to-[#C71722] text-white flex items-center justify-center font-bold text-xs shadow-xs" title="{{ auth()->user()->name }}">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </a>
        </div>
    </header>

    <!-- Mobile Backdrop Overlay -->
    <div id="mobile-sidebar-backdrop" onclick="closeMobileSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden opacity-0 transition-opacity duration-300 md:hidden" aria-hidden="true"></div>

    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar Kiri (Desktop Sticky & Mobile Drawer) -->
        <aside id="dashboard-sidebar" class="fixed md:sticky top-0 inset-y-0 left-0 z-50 md:z-30 w-60 h-screen bg-white flex flex-col justify-between shrink-0 -translate-x-full md:translate-x-0 transition-all duration-300 ease-in-out" style="box-shadow: 5px 0 0 #BAE6FD, 10px 0 24px rgba(30, 64, 122, 0.06);">
            <div class="flex flex-col flex-1 min-h-0 overflow-hidden">
                <!-- Sidebar Header: Logo & Tombol Tutup/Buka Sidebar di dalam Sidebar (Seperti Google) -->
                <div class="sidebar-header-box px-3.5 py-2 bg-[#F8FBFF] flex items-center justify-between gap-2 min-h-[54px]" style="border-bottom: 2px dashed #BAE6FD;">
                    <!-- 1. Full Brand Logo (Saat Expanded di Desktop & Mobile) -->
                    <a href="{{ route('home') }}" class="sidebar-logo-full flex items-center gap-2 focus:outline-none transition-transform hover:scale-[1.03] overflow-hidden" aria-label="SimpulTemu Beranda">
                        <img src="{{ asset('images/logo/logo-simpultemu.png') }}" alt="SimpulTemu" class="h-8 sm:h-9 w-auto object-contain shrink-0">
                    </a>

                    <!-- 2. Tombol Tutup Sidebar di Dalam Sidebar (Desktop, Saat Expanded) - Seperti Contoh Google [|<] -->
                    <button type="button" 
                            id="sidebar-collapse-btn"
                            onclick="toggleDesktopSidebar()" 
                            data-sidebar-tooltip="Tutup sidebar"
                            class="sidebar-btn-collapse hidden md:flex items-center justify-center p-2 rounded-xl text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors cursor-pointer shrink-0" 
                            title="Tutup sidebar" 
                            aria-label="Tutup sidebar">
                        <svg class="w-5 h-5 text-slate-500 hover:text-slate-800 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v18"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 9l-3 3 3 3"/>
                        </svg>
                    </button>

                    <!-- 3. Mini Brand Logo Icon yang berubah jadi Tombol Buka Sidebar saat di-hover (Desktop, Saat Collapsed) -->
                    <div class="sidebar-logo-mini hidden items-center justify-center mx-auto py-0.5 w-full">
                        <button type="button" 
                                onclick="toggleDesktopSidebar()" 
                                data-sidebar-tooltip="Buka sidebar"
                                class="sidebar-btn-expand relative flex items-center justify-center w-10 h-10 rounded-xl transition-all duration-200 cursor-pointer group focus:outline-none" 
                                title="Buka sidebar" 
                                aria-label="Buka sidebar">
                            <img src="{{ asset('images/logo/logo-icon.png') }}" alt="SimpulTemu" class="h-8 w-8 object-contain transition-all duration-200 group-hover:opacity-0 group-hover:scale-90">
                            <span class="absolute inset-0 flex items-center justify-center rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v18"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 9l3 3-3 3"/>
                                </svg>
                            </span>
                        </button>
                    </div>

                    <!-- 4. Mobile Close Button (✕) -->
                    <button type="button" onclick="closeMobileSidebar()" class="md:hidden p-2 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition-colors cursor-pointer" aria-label="Tutup Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation Menu -->
                <nav id="dashboard-sidebar-nav" class="relative p-2.5 space-y-1 overflow-y-auto overflow-x-hidden flex-1">
                    <div id="sidebar-active-indicator" aria-hidden="true"></div>
                    <!-- 1. Menu: Dashboard -->
                    @php $isDashActive = request()->routeIs('dashboard') && !request()->routeIs('dashboard.*'); @endphp
                    <a href="{{ route('dashboard') }}" data-sidebar-tooltip="Dashboard" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isDashActive ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isDashActive ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #E0F2FE; color: #0284C7;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Dashboard</span>
                    </a>

                    <!-- 2. Menu: Undangan Saya -->
                    @php $isInvActive = request()->routeIs('dashboard.invitations.*') || request()->routeIs('dashboard.editor'); @endphp
                    <a href="{{ route('dashboard.invitations.index') }}" data-sidebar-tooltip="Undangan Saya" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isInvActive ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isInvActive ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #FCE7F3; color: #DB2777;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Undangan Saya</span>
                    </a>

                    <!-- 3. Menu: Pesan & RSVP Masuk -->
                    @php $isMsgActive = request()->routeIs('dashboard.messages'); @endphp
                    <a href="{{ route('dashboard.messages') }}" data-sidebar-tooltip="Pesan &amp; RSVP Masuk" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isMsgActive ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isMsgActive ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #EDE9FE; color: #7C3AED;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Pesan &amp; RSVP Masuk</span>
                    </a>

                    <!-- 4. Menu: Tema Undangan (20 Tema) -->
                    @php $isThemeActive = request()->routeIs('dashboard.themes'); @endphp
                    <a href="{{ route('dashboard.themes') }}" data-sidebar-tooltip="Tema Undangan" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isThemeActive ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isThemeActive ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #D1FAE5; color: #059669;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Tema Undangan</span>
                    </a>

                    <!-- 5. Menu: Paket & Pembayaran -->
                    @php $isBillActive = request()->routeIs('dashboard.billing'); @endphp
                    <a href="{{ route('dashboard.billing') }}" data-sidebar-tooltip="Paket &amp; Pembayaran" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isBillActive ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isBillActive ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #FEF3C7; color: #D97706;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Paket &amp; Pembayaran</span>
                    </a>

                    <!-- 4. Bagian Khusus Admin & Aksi Cepat Admin -->
                    @if(auth()->user()->isAdmin())
                    <div class="my-1.5" style="border-top: 2px dashed #BAE6FD;"></div>
                    <div class="sidebar-text px-2 pt-0.5 pb-0.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[9.5px] font-extrabold uppercase tracking-wider" style="background-color: #FEF0B8; color: #1E407A;">Panel Admin</span>
                    </div>

                    <!-- Admin Overview -->
                    @php $isAdmIdx = request()->routeIs('admin.index'); @endphp
                    <a href="{{ route('admin.index') }}" data-sidebar-tooltip="Admin Overview" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isAdmIdx ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isAdmIdx ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #E0F2FE; color: #0284C7;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Admin Overview</span>
                    </a>

                    <!-- Manage Users -->
                    @php $isAdmUsr = request()->routeIs('admin.users.*'); @endphp
                    <a href="{{ route('admin.users.index') }}" data-sidebar-tooltip="Kelola Pengguna (Manage Users)" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isAdmUsr ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isAdmUsr ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #EDE9FE; color: #7C3AED;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Manage Users</span>
                    </a>

                    <!-- Manage Themes -->
                    @php $isAdmThm = request()->routeIs('admin.themes.*'); @endphp
                    <a href="{{ route('admin.themes.index') }}" data-sidebar-tooltip="Kelola Tema (Manage Themes)" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isAdmThm ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isAdmThm ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #D1FAE5; color: #059669;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Manage Themes</span>
                    </a>

                    <!-- Moderate Comments -->
                    @php $isAdmCmt = request()->routeIs('admin.comments.*'); @endphp
                    <a href="{{ route('admin.comments.index') }}" data-sidebar-tooltip="Moderasi Komentar (Moderate Comments)" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isAdmCmt ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isAdmCmt ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #FEF3C7; color: #D97706;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Moderate Comments</span>
                    </a>

                    <!-- Manage Invitations -->
                    @php $isAdmInv = request()->routeIs('admin.invitations.*'); @endphp
                    <a href="{{ route('admin.invitations.index') }}" data-sidebar-tooltip="Kelola Undangan (Manage Invitations)" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isAdmInv ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isAdmInv ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #FCE7F3; color: #DB2777;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Manage Invitations</span>
                    </a>

                    <!-- Manage Music -->
                    @php $isAdmMus = request()->routeIs('admin.music.*'); @endphp
                    <a href="{{ route('admin.music.index') }}" data-sidebar-tooltip="Pustaka Musik (Manage Music)" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isAdmMus ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                        <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isAdmMus ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #E0F2FE; color: #0284C7;' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                            </svg>
                        </span>
                        <span class="sidebar-text truncate">Manage Music</span>
                    </a>
                    @endif
                </nav>
            </div>

            <!-- Menu Bantuan (Di Bagian Bawah, Tepat Di Atas Profil) -->
            <div class="px-2 sm:px-2.5 py-1.5" style="border-top: 2px dashed #BAE6FD;">
                @php $isHelpActive = request()->routeIs('dashboard.help'); @endphp
                <a href="{{ route('dashboard.help') }}" data-sidebar-tooltip="Bantuan" class="sidebar-nav-item group relative flex items-center px-3 py-2 text-[13px] rounded-2xl transition-all duration-200 {{ $isHelpActive ? 'is-active-nav bg-[#FF2E3A] text-white font-extrabold shadow-xs' : 'text-[#1E407A] font-bold hover:bg-[#E0F2FE]/70' }}">
                    <span class="sidebar-icon-pill w-7 h-7 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105" style="{{ $isHelpActive ? 'background-color: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background-color: #D1FAE5; color: #059669;' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <span class="sidebar-text truncate">Bantuan</span>
                </a>
            </div>

            <!-- Bagian Bawah: Profil Pengguna & Logout -->
            <div class="p-2 sm:p-2.5 border-t border-slate-200 bg-slate-50/50">
                <!-- 1. Full Profile (Saat Expanded) -->
                <div class="sidebar-profile-full flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#FF2E3A] to-[#C71722] text-white flex items-center justify-center font-bold text-xs shadow-sm shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs sm:text-[13px] font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                @if(auth()->user()->isAdmin())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-600 border border-rose-200">
                                        Admin
                                    </span>
                                @elseif(auth()->user()->hasLifetimePremium())
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300 shadow-2xs">
                                        <svg class="w-3 h-3 text-amber-600 fill-current shrink-0" viewBox="0 0 24 24"><path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/></svg>
                                        <span>Premium Selamanya</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        Member
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" title="Keluar" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- 2. Mini Profile (Saat Collapsed di Desktop) -->
                <div class="sidebar-profile-mini hidden flex-col items-center gap-2.5 relative group">
                    <div data-sidebar-tooltip="{{ auth()->user()->name }} ({{ auth()->user()->isAdmin() ? 'Admin' : (auth()->user()->hasLifetimePremium() ? 'Premium Selamanya' : 'Member') }})" class="w-10 h-10 rounded-full bg-gradient-to-br from-[#FF2E3A] to-[#C71722] text-white flex items-center justify-center font-bold text-sm shadow-sm shrink-0 cursor-default">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="shrink-0" data-sidebar-tooltip="Keluar">
                        @csrf
                        <button type="submit" title="Keluar" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <script>
            // Experimental: Smooth Card Slide Active Indicator di Sidebar (Scoped di dalam nav agar terklip rapi saat scroll)
            (function() {
                var STORAGE_KEY = 'simpultemu_sidebar_prev_rect';
                var sidebar = document.getElementById('dashboard-sidebar');
                var navEl = document.getElementById('dashboard-sidebar-nav');
                var indicator = document.getElementById('sidebar-active-indicator');
                if (!sidebar || !navEl || !indicator) return;

                function getRelativeRect(el) {
                    var nRect = navEl.getBoundingClientRect();
                    var eRect = el.getBoundingClientRect();
                    return {
                        top: (eRect.top - nRect.top) + navEl.scrollTop,
                        left: (eRect.left - nRect.left) + navEl.scrollLeft,
                        width: eRect.width,
                        height: eRect.height
                    };
                }

                function applyRect(rect) {
                    indicator.classList.remove('is-sliding');
                    indicator.style.transform = 'translate3d(' + rect.left + 'px, ' + rect.top + 'px, 0)';
                    indicator.style.width = rect.width + 'px';
                    indicator.style.height = rect.height + 'px';
                    indicator.style.opacity = '1';
                }

                function syncIndicator() {
                    var active = navEl.querySelector('.sidebar-nav-item.is-active-nav');
                    if (!active) {
                        indicator.style.opacity = '0';
                        return;
                    }
                    applyRect(getRelativeRect(active));
                }

                sidebar.classList.add('has-sliding-indicator');

                var activeItem = navEl.querySelector('.sidebar-nav-item.is-active-nav');
                if (activeItem && typeof activeItem.scrollIntoView === 'function') {
                    activeItem.scrollIntoView({ block: 'nearest' });
                }

                var prevData = null;
                try {
                    var raw = sessionStorage.getItem(STORAGE_KEY);
                    if (raw) {
                        sessionStorage.removeItem(STORAGE_KEY);
                        var parsed = JSON.parse(raw);
                        if (parsed && typeof parsed.top === 'number' && (Date.now() - (parsed.ts || 0)) < 4000) {
                            prevData = parsed;
                        }
                    }
                } catch (e) {}

                if (activeItem && prevData) {
                    var target = getRelativeRect(activeItem);
                    var prev = {
                        top: prevData.top,
                        left: target.left,
                        width: prevData.width || target.width,
                        height: prevData.height || target.height
                    };

                    if (Math.abs(target.top - prev.top) > 2) {
                        indicator.style.width = target.width + 'px';
                        indicator.style.height = target.height + 'px';

                        indicator.style.setProperty('--from-x', prev.left + 'px');
                        indicator.style.setProperty('--from-y', prev.top + 'px');
                        indicator.style.setProperty('--from-sx', (prev.width / target.width).toFixed(4));
                        indicator.style.setProperty('--from-sy', (prev.height / target.height).toFixed(4));
                        indicator.style.setProperty('--to-x', target.left + 'px');
                        indicator.style.setProperty('--to-y', target.top + 'px');

                        indicator.style.opacity = '1';
                        indicator.classList.remove('is-sliding');
                        void indicator.offsetWidth;
                        indicator.classList.add('is-sliding');

                        indicator.addEventListener('animationend', function onEnd() {
                            indicator.removeEventListener('animationend', onEnd);
                            applyRect(target);
                        });
                    } else {
                        syncIndicator();
                    }
                } else {
                    syncIndicator();
                }

                navEl.querySelectorAll('.sidebar-nav-item').forEach(function(link) {
                    link.addEventListener('click', function() {
                        var currentActive = navEl.querySelector('.sidebar-nav-item.is-active-nav');
                        var rectToSave = currentActive ? getRelativeRect(currentActive) : getRelativeRect(link);
                        try {
                            sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                                top: rectToSave.top,
                                left: rectToSave.left,
                                width: rectToSave.width,
                                height: rectToSave.height,
                                ts: Date.now()
                            }));
                        } catch (e) {}
                    });
                });

                window.addEventListener('resize', syncIndicator);
                sidebar.addEventListener('transitionend', function(e) {
                    if (e.target === sidebar && (e.propertyName === 'width' || e.propertyName === 'transform')) {
                        syncIndicator();
                    }
                });
            })();
        </script>

        <!-- Main Content Area -->
        <main id="dashboard-main" class="flex-1 min-w-0 user-square-grid-canvas" style="overflow-x: clip;">
            <!-- Desktop Top Bar -->
            <div class="hidden md:flex items-center justify-between px-6 lg:px-10 py-3.5 bg-white/90 backdrop-blur-md sticky top-0 z-20" style="box-shadow: 0 5px 0 #BAE6FD, 0 8px 20px rgba(30, 64, 122, 0.05);">
                <div class="flex items-center gap-3">
                    <span class="playful-display text-sm font-bold" style="color: #1E407A;">
                        @yield('title', 'Dashboard')
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    @if(request()->routeIs('admin.*'))
                    <div id="admin-navbar-date" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-50 border border-sky-200 text-xs font-extrabold text-[#1E407A] shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-[#0284C7] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="3" />
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span id="admin-navbar-date-text">{{ now()->locale('id')->translatedFormat('l, d M Y') }}</span>
                    </div>
                    <script>
                        (function() {
                            var el = document.getElementById('admin-navbar-date-text');
                            if (!el) return;
                            function updateAdminDate() {
                                var now = new Date();
                                var dateStr = new Intl.DateTimeFormat('id-ID', {
                                    weekday: 'long',
                                    day: '2-digit',
                                    month: 'short',
                                    year: 'numeric'
                                }).format(now);
                                var timeStr = new Intl.DateTimeFormat('id-ID', {
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    hour12: false
                                }).format(now);
                                el.textContent = dateStr + ' • ' + timeStr;
                            }
                            updateAdminDate();
                            setInterval(updateAdminDate, 30000);
                        })();
                    </script>
                    @endif
                    <a href="{{ route('home') }}" target="_blank" class="btn-3d-white px-4 py-1.5 rounded-full border border-slate-300 text-xs font-extrabold text-[#1E407A] bg-white hover:bg-slate-50 flex items-center gap-1.5">
                        <span>Lihat Website</span>
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Page Content -->
            <div class="p-3 sm:p-6 lg:p-8 @yield('container_max_width', 'max-w-7xl') mx-auto">
                @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    @if(session('published_url'))
                    <a href="{{ session('published_url') }}" target="_blank" class="self-start sm:self-auto inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                        <span>Buka Undangan</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                    @endif
                </div>
                @endif

                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl shadow-sm">
                    <div class="flex items-center gap-2 mb-2 font-semibold text-sm">
                        <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        Mohon periksa kesalahan berikut:
                    </div>
                    <ul class="list-disc list-inside text-sm space-y-1 text-red-700">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Floating Tooltip untuk Sidebar saat Collapsed (Position Fixed, Bebas Overflow & Scrollbar) -->
    <div id="sidebar-floating-tooltip" class="sidebar-tooltip fixed pointer-events-none z-[100] px-3 py-1.5 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-xl whitespace-nowrap opacity-0 -translate-x-2 transition-all duration-150 ease-out hidden"></div>

    <!-- Script Manajemen Sidebar (Desktop Collapsible, Tooltips & Mobile Drawer) -->
    <script>
        // Floating Tooltip Engine for Collapsed Sidebar
        (function() {
            let hideTimeout = null;

            function isCollapsed() {
                const sidebar = document.getElementById('dashboard-sidebar');
                return sidebar &&
                    (document.documentElement.classList.contains('sidebar-is-collapsed') ||
                     sidebar.classList.contains('is-collapsed')) &&
                    window.innerWidth >= 768;
            }

            window.hideSidebarTooltip = function() {
                const tooltip = document.getElementById('sidebar-floating-tooltip');
                if (!tooltip) return;
                tooltip.classList.remove('opacity-100', 'translate-x-0');
                tooltip.classList.add('opacity-0', '-translate-x-2');
                clearTimeout(hideTimeout);
                hideTimeout = setTimeout(function() {
                    if (tooltip.classList.contains('opacity-0')) {
                        tooltip.classList.add('hidden');
                    }
                }, 150);
            };

            window.showSidebarTooltip = function(el) {
                const tooltip = document.getElementById('sidebar-floating-tooltip');
                if (!tooltip) return;

                const isCollapseBtn = el.classList.contains('sidebar-btn-collapse');
                if (!isCollapseBtn && !isCollapsed()) return;

                const text = el.getAttribute('data-sidebar-tooltip');
                if (!text) return;

                clearTimeout(hideTimeout);
                tooltip.textContent = text;
                tooltip.classList.remove('hidden');

                const rect = el.getBoundingClientRect();
                const tooltipHeight = tooltip.offsetHeight || 28;
                const top = rect.top + (rect.height / 2) - (tooltipHeight / 2);
                const left = rect.right + 12;

                tooltip.style.top = Math.max(8, top) + 'px';
                tooltip.style.left = left + 'px';

                requestAnimationFrame(function() {
                    tooltip.classList.remove('opacity-0', '-translate-x-2');
                    tooltip.classList.add('opacity-100', 'translate-x-0');
                });
            };

            document.addEventListener('DOMContentLoaded', function() {
                const sidebar = document.getElementById('dashboard-sidebar');
                if (!sidebar) return;

                document.querySelectorAll('[data-sidebar-tooltip]').forEach(function(item) {
                    item.addEventListener('mouseenter', function() {
                        window.showSidebarTooltip(this);
                    });
                    item.addEventListener('mouseleave', function() {
                        window.hideSidebarTooltip();
                    });
                    item.addEventListener('focus', function() {
                        window.showSidebarTooltip(this);
                    });
                    item.addEventListener('blur', function() {
                        window.hideSidebarTooltip();
                    });
                });

                window.addEventListener('scroll', window.hideSidebarTooltip, { passive: true });
                sidebar.addEventListener('scroll', window.hideSidebarTooltip, { passive: true });
            });
        })();

        // Toggle Desktop Sidebar Collapse
        window.toggleDesktopSidebar = function() {
            if (typeof window.hideSidebarTooltip === 'function') {
                window.hideSidebarTooltip();
            }
            const sidebar = document.getElementById('dashboard-sidebar');
            if (!sidebar) return;

            const isCollapsed = sidebar.classList.toggle('is-collapsed');
            if (isCollapsed) {
                document.documentElement.classList.add('sidebar-is-collapsed');
                try { localStorage.setItem('simpultemu_sidebar_collapsed', 'true'); } catch (e) {}
            } else {
                document.documentElement.classList.remove('sidebar-is-collapsed');
                try { localStorage.setItem('simpultemu_sidebar_collapsed', 'false'); } catch (e) {}
            }
        };

        // Mobile Drawer Management
        window.openMobileSidebar = function() {
            const sidebar = document.getElementById('dashboard-sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            if (!sidebar || !backdrop) return;

            backdrop.classList.remove('hidden');
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0', 'is-mobile-open');
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                });
            });
            document.body.classList.add('overflow-hidden');
        };

        window.closeMobileSidebar = function() {
            const sidebar = document.getElementById('dashboard-sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            if (!sidebar || !backdrop) return;

            sidebar.classList.remove('translate-x-0', 'is-mobile-open');
            sidebar.classList.add('-translate-x-full');

            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0');
            setTimeout(() => {
                backdrop.classList.add('hidden');
            }, 400);
            document.body.classList.remove('overflow-hidden');
        };

        // Keyboard Accessibility (Esc to close mobile drawer)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMobileSidebar();
            }
        });

        // Initialize state on DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('dashboard-sidebar');
            try {
                if (localStorage.getItem('simpultemu_sidebar_collapsed') === 'true' && window.innerWidth >= 768 && sidebar) {
                    sidebar.classList.add('is-collapsed');
                    document.documentElement.classList.add('sidebar-is-collapsed');
                }
            } catch (e) {}

            // Mobile floating navbar scroll state (transparent at top, white when scrolled)
            const mobileNav = document.getElementById('mobile-dashboard-navbar');
            const mainEl = document.getElementById('dashboard-main');
            function updateMobileNavBg() {
                if (!mobileNav) return;
                const sheetBody = document.querySelector('.wizard-sheet-scroll-body');
                const scrolled =
                    window.scrollY > 10 ||
                    (mainEl && mainEl.scrollTop > 10) ||
                    (sheetBody && sheetBody.scrollTop > 10);
                if (scrolled) {
                    mobileNav.classList.add('is-scrolled');
                } else {
                    mobileNav.classList.remove('is-scrolled');
                }
            }
            window.addEventListener('scroll', updateMobileNavBg, { passive: true });
            if (mainEl) mainEl.addEventListener('scroll', updateMobileNavBg, { passive: true });
            document.addEventListener('scroll', updateMobileNavBg, true);
            updateMobileNavBg();
        });
    </script>

    @include('partials.upgrade-modal')
    @include('partials.new-invitation-modal')
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
</body>
</html>
