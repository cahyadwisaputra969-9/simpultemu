@extends('layouts.app')

@section('title', 'SimpulTemu - Buat Undangan Pernikahan Digital Online Gratis & Modern')
@section('description', 'Buat undangan pernikahan digital online gratis dan praktis di SimpulTemu. Dilengkapi 20 pilihan tema modern, nama tamu personal, RSVP, musik latar, galeri foto, peta Google Maps, dan amplop digital.')
@section('keywords', 'undangan pernikahan digital, undangan pernikahan online, buat undangan pernikahan gratis, website undangan nikah, template undangan pernikahan modern, undangan digital whatsapp, undangan rsvp online, amplop digital, simpultemu')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    .playful-home-scope {
        font-family: 'Nunito', var(--font-sans), sans-serif;
    }
    .playful-display {
        font-family: 'Fredoka', 'Outfit', sans-serif !important;
        letter-spacing: -0.015em !important;
    }
</style>
@endpush

@section('content')
<div class="playful-home-scope">
    <style>
        .sky-star {
            position: absolute;
            pointer-events: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            animation-name: skyTwinkle;
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
            will-change: opacity, transform;
        }

        .sky-star svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        @keyframes skyTwinkle {
            0%, 100% {
                opacity: 0;
                transform: scale(0.35);
            }
            50% {
                opacity: var(--star-max-opacity, 0.95);
                transform: scale(1.2);
            }
        }

        #beranda-stage {
            height: calc(100svh + 260px);
        }
        #beranda {
            position: sticky;
            top: 0;
            min-height: 100svh;
        }

        @media (min-width: 1024px) {
            #beranda-stage {
                height: calc(100vh + 320px);
            }
            #beranda {
                position: sticky;
                top: 0;
                min-height: 100vh;
                height: auto;
                padding-top: 5rem;
                padding-bottom: 8.5rem;
            }
        }

        .theme-train-from-right {
            opacity: 0;
            transform: translate3d(110vw, 0, 0) scale(0.95);
            transition: transform 0.85s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.55s ease-out;
            will-change: transform, opacity;
        }

        .theme-train-from-left {
            opacity: 0;
            transform: translate3d(-110vw, 0, 0) scale(0.95);
            transition: transform 0.85s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.55s ease-out;
            will-change: transform, opacity;
        }

        .theme-train-from-right.is-arrived,
        .theme-train-from-left.is-arrived {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        .featured-theme-card-item.is-arrived {
            transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }

        .featured-theme-card-item.is-arrived:hover {
            transition-delay: 0ms !important;
            transform: translate3d(0, -6px, 0) scale(1.045) rotate(2deg);
            z-index: 20;
        }

        .featured-theme-card-item.is-arrived:nth-child(even):hover {
            transform: translate3d(0, -6px, 0) scale(1.045) rotate(-2deg);
        }

        .featured-themes-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.75rem;
        }

        .featured-themes-row > .featured-theme-card-item {
            width: calc(50% - 0.375rem);
        }

        @media (min-width: 640px) {
            .featured-themes-row {
                gap: 0.875rem;
            }
            .featured-themes-row > .featured-theme-card-item {
                width: calc(33.333% - 0.6rem);
            }
        }

        @media (min-width: 1024px) {
            .featured-themes-row {
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 1rem;
            }
            .featured-themes-row > .featured-theme-card-item {
                width: 100%;
            }
        }

        @keyframes playfulBlobFloat {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(0, -14px, 0) scale(1.04);
            }
        }
        @keyframes playfulWiggle {
            0%, 100% {
                transform: rotate(-3deg);
            }
            50% {
                transform: rotate(3deg);
            }
        }
        @keyframes playfulSpin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        .playful-blob {
            animation: playfulBlobFloat 7s ease-in-out infinite;
        }
        .playful-wiggle {
            animation: playfulWiggle 4.5s ease-in-out infinite;
        }
        .playful-spin {
            animation: playfulSpin 7.5s linear infinite;
            transform-origin: center;
        }
        .playful-card-hover {
            transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }
        .playful-card-hover:hover {
            transform: translate3d(0, -6px, 0) scale(1.045) rotate(2deg);
            z-index: 20;
        }
        .playful-card-wrap:nth-child(even) .playful-card-hover:hover {
            transform: translate3d(0, -6px, 0) scale(1.045) rotate(-2deg);
        }
        .playful-btn-bounce {
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, background-color 0.2s ease;
        }
        .playful-btn-bounce:hover {
            transform: translateY(-3px) scale(1.03);
        }
        .playful-btn-bounce:active {
            transform: scale(0.96);
        }
        .playful-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 2.25rem;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .playful-hero-grid {
                grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
                gap: 1.5rem;
            }
            #hero-parallax-text {
                position: relative;
                top: 34px;
            }
        }
        .hero-dual-phones-box {
            transform-style: preserve-3d;
            will-change: transform;
        }
        #hero-phones-3d-stage .catalog-phone-mockup {
            transform: none !important;
            margin-bottom: 0 !important;
        }
        #hero-phones-3d-stage .phone-3d-screen > div {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
        .hero-phone-back {
            transform-origin: center center;
            transform-style: preserve-3d;
        }
        .hero-phone-back:hover {
            z-index: 25;
        }
        .hero-phone-front {
            transform-origin: center center;
            transform-style: preserve-3d;
        }
        .phone-3d-body {
            position: relative;
            width: 180px;
            height: 360px;
            transform-style: preserve-3d;
        }
        .phone-3d-screen {
            position: relative;
            width: 180px;
            height: 360px;
            transform: translateZ(1px);
            transform-style: preserve-3d;
        }
        .phone-3d-slab {
            position: absolute;
            inset: 0.5px;
            border-radius: 2.3rem;
            pointer-events: none;
        }
        .phone-3d-btn {
            position: absolute;
            border-radius: 3px;
            pointer-events: none;
            background: linear-gradient(180deg, #CBD5E1 0%, #94A3B8 45%, #64748B 100%);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.35);
        }
        .phone-3d-island {
            position: absolute;
            top: 11px;
            left: 50%;
            transform: translateX(-50%) translateZ(3px);
            width: 44px;
            height: 11px;
            border-radius: 9999px;
            background-color: #0F172A;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 4px;
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.12);
            pointer-events: none;
            z-index: 20;
        }
        .phone-3d-camera-lens {
            width: 5px;
            height: 5px;
            border-radius: 9999px;
            background: radial-gradient(circle at 35% 35%, #60A5FA 0%, #1E3A8A 45%, #020617 100%);
            box-shadow: 0 0 0 1px rgba(148, 163, 184, 0.25);
        }
        @media (max-width: 639px) {
            #beranda {
                padding-top: 4.4rem !important;
                padding-bottom: 2rem !important;
                min-height: 100svh !important;
                align-items: flex-start !important;
            }
            #hero-parallax-text > * + * {
                margin-top: 0.95rem !important;
            }
            .playful-hero-grid {
                gap: 1.5rem !important;
            }
            .hero-main-heading {
                font-size: clamp(25px, 7.2vw, 31px) !important;
                line-height: 1.14 !important;
            }
            .hero-circle-sky {
                width: 240px !important;
                height: 240px !important;
                top: -55px !important;
                right: -65px !important;
            }
            .hero-circle-mint {
                width: 140px !important;
                height: 140px !important;
                bottom: 16px !important;
                left: -50px !important;
            }
            .hero-phones-mobile-scale {
                width: 310px !important;
                height: 272px !important;
                padding: 0 !important;
                margin-top: 0.25rem !important;
                margin-bottom: 0 !important;
            }
            .hero-dual-phones-box {
                width: 290px !important;
                height: 245px !important;
            }
            .hero-phone-back {
                right: 8px !important;
                top: -74px !important;
                transform: perspective(900px) rotateX(6deg) rotateY(-16deg) rotateZ(5deg) scale(0.50) !important;
            }
            .hero-phone-front {
                left: 8px !important;
                top: -64px !important;
                bottom: auto !important;
                transform: perspective(900px) rotateX(6deg) rotateY(-16deg) rotateZ(-6deg) scale(0.52) !important;
            }
            .hero-demo-pill-pos {
                bottom: 6px !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
            }
            .hero-flowers-pos {
                bottom: 4px !important;
                right: -14px !important;
                width: 74px !important;
                height: 52px !important;
            }
        }
        .hero-main-heading {
            font-size: clamp(29px, 8vw, 36px) !important;
            line-height: 1.06 !important;
            letter-spacing: -0.025em !important;
        }
        @media (min-width: 640px) {
            .hero-main-heading {
                font-size: 42px !important;
            }
        }
        @media (min-width: 768px) {
            .hero-main-heading {
                font-size: 42px !important;
            }
        }
        @media (min-width: 1024px) {
            .hero-main-heading {
                font-size: clamp(46px, 4.1vw, 56px) !important;
            }
        }
        @media (min-width: 1280px) {
            .hero-main-heading {
                font-size: 56px !important;
            }
        }
        @media (min-width: 1024px) and (max-height: 700px) {
            #beranda {
                padding-top: 4.75rem !important;
                padding-bottom: 1.5rem !important;
                min-height: 100vh !important;
            }
        }
        @media (min-width: 1536px) {
            .hero-main-heading {
                font-size: 64px !important;
            }
        }
        .hero-wave-svg {
            height: 150px !important;
        }
        @media (min-width: 640px) {
            .hero-wave-svg {
                height: 195px !important;
            }
        }
        @media (min-width: 768px) {
            .hero-wave-svg {
                height: 240px !important;
            }
        }
        @media (min-width: 1024px) {
            .hero-wave-svg {
                height: 280px !important;
            }
        }
        @media (min-width: 1280px) {
            .hero-wave-svg {
                height: 325px !important;
            }
        }
        @media (min-width: 1536px) {
            .hero-wave-svg {
                height: 365px !important;
            }
        }
        @keyframes heroFeatureMarquee {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        .hero-marquee-viewport {
            width: 100%;
            overflow: hidden;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 10%, #000 90%, transparent 100%);
            mask-image: linear-gradient(to right, transparent 0%, #000 10%, #000 90%, transparent 100%);
        }
        .hero-marquee-track {
            display: flex;
            align-items: center;
            width: max-content;
            animation: heroFeatureMarquee 26s linear infinite;
            will-change: transform;
        }
        .hero-marquee-viewport:hover .hero-marquee-track {
            animation-play-state: paused;
        }
        .hero-marquee-group {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding-right: 1.5rem;
            white-space: nowrap;
        }
        @media (min-width: 640px) {
            .hero-marquee-group {
                gap: 2.25rem;
                padding-right: 2.25rem;
            }
        }
        @media (max-width: 767px) {
            #hero-parallax-bg {
                background-size: cover !important;
                background-position: 38% center !important;
            }
        }
        @media (max-width: 1023px) {
            #featured-themes-marquee {
                -webkit-overflow-scrolling: touch;
                overscroll-behavior-x: contain;
                scroll-snap-type: x proximity;
                touch-action: pan-x pan-y;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
            #featured-themes-marquee::-webkit-scrollbar {
                display: none;
            }
            #featured-themes-track {
                padding-left: calc(50% - 98px) !important;
                padding-right: calc(50% - 98px) !important;
            }
            .featured-theme-card {
                scroll-snap-align: center;
            }
        }
    </style>

    <!-- Hero Scroll Stage (Playful, Cerah & Ramah Persis Referensi) -->
    <div id="beranda-stage" class="relative w-full">
        <section
            id="beranda"
            class="relative overflow-hidden pt-24 pb-14 sm:pt-28 sm:pb-16 md:pt-28 md:pb-20 lg:pt-20 lg:pb-20 xl:pt-20 xl:pb-24 min-h-[480px] sm:min-h-[540px] lg:min-h-screen flex items-center w-full"
            style="background-color: #DFF3FF;"
        >
        <!-- Solid Flat Pastel Circles Background (Persis Referensi) -->
        <div
            id="hero-parallax-bg"
            class="absolute inset-0 z-0 pointer-events-none select-none overflow-hidden"
            aria-hidden="true"
        >
            <!-- Lingkaran Biru Muda Besar Kanan Atas (#BFE8FF) -->
            <div class="hero-circle-sky playful-blob absolute rounded-full" style="width: 520px; height: 520px; top: -110px; right: -90px; background-color: #BFE8FF;"></div>
            <!-- Lingkaran Biru Muda Kiri Tengah -->
            <div class="hero-circle-mint playful-blob absolute rounded-full" style="width: 240px; height: 240px; bottom: 24px; left: -70px; animation-delay: -3s; background-color: #BFE8FF;"></div>
        </div>

        <!-- Lapisan Langit Biru Cerah (muncul makin cerah saat discroll agar langit tampak nyata!) -->
        <div id="hero-sky-bg" class="absolute inset-0 pointer-events-none" style="z-index: 0; opacity: 0.22; background: linear-gradient(180deg, #38BDF8 0%, #7DD3FC 42%, #BAE6FD 78%, #E0F2FE 100%);" aria-hidden="true"></div>
        <!-- Ruangan & Panggung Nikah 3D Gaya Kartun (Samar di awal, makin jelas saat scroll!) -->
        <canvas id="hero-wedding-stage-3d" class="absolute inset-0 w-full h-full pointer-events-none" style="z-index: 1; opacity: 0.34; will-change: opacity;" aria-hidden="true"></canvas>
        <!-- Lapisan Terang Lembut di Belakang Teks (hilang saat scroll agar pemandangan 3D ikut tajam!) -->
        <div id="hero-text-wash" class="absolute inset-0 pointer-events-none" style="z-index: 2; background: radial-gradient(ellipse 68% 72% at 32% 46%, rgba(223, 243, 255, 0.88) 0%, rgba(223, 243, 255, 0.58) 58%, rgba(223, 243, 255, 0) 100%);" aria-hidden="true"></div>

        <div class="relative z-20 w-full mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 74rem;">
            <div class="playful-hero-grid">
                <!-- Left Column: Yellow Tilted Pill, Fredoka Navy Headline, Subtitle, CTAs & Pastel Feature Pills -->
                <div id="hero-parallax-text" class="text-center lg:text-left space-y-2.5 sm:space-y-4 z-10" style="will-change: transform, opacity;">
                    <!-- Playful Tilted Yellow Pill -->
                    <div class="reveal-init reveal-down delay-100 inline-block">
                        <span class="playful-wiggle inline-block px-3.5 sm:px-4 py-1 sm:py-1.5 rounded-full text-[11px] sm:text-[13px] font-extrabold shadow-2xs whitespace-nowrap" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                            Gratis untuk mulai, lho!
                        </span>
                    </div>

                    <!-- Main Heading (Chunky Rounded Fredoka Navy #1E407A) -->
                    <h1 class="playful-display hero-main-heading reveal-init reveal-up delay-250 font-bold text-[34px] sm:text-[42px] md:text-[50px] lg:text-[52px] xl:text-[56px]" style="color: #1E407A; line-height: 1.08;">
                        <span class="block">Undangan Digital</span>
                        <span class="block">
                            Modern &amp;
                            <span class="relative inline-block" style="color: #FF2E3A;">
                                Praktis
                                <svg class="block absolute left-0 right-0 w-full pointer-events-none" style="bottom: -6px; height: 10px;" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M1 7.5 C 34 2, 76 1.5, 119 4.5 C 76 7.5, 34 7, 1 7.5 Z" fill="#FACC15"/></svg>
                            </span>
                        </span>
                        <span class="block">Untuk Hari <span class="hidden lg:block"></span>Bahagiamu</span>
                    </h1>

                    <!-- Friendly Subtitle -->
                    <p class="reveal-init reveal-up delay-400 text-slate-600 text-xs sm:text-base lg:text-[17px] mx-auto lg:mx-0 font-semibold leading-relaxed" style="max-width: 30rem;">
                        Bikin undangan pernikahan digital yang cantik dan gampang dibagikan ke keluarga, teman, dan orang-orang tersayang.
                    </p>

                    <!-- Action Buttons (Side-by-Side di Smartphone) -->
                    <div class="reveal-init reveal-up delay-550 flex flex-row items-center justify-center lg:justify-start gap-2.5 sm:gap-3 pt-0.5 sm:pt-1">
                        <a
                            href="{{ route('themes.index') }}"
                            class="btn-3d-red inline-flex items-center justify-center px-4 py-2.5 sm:px-7 sm:py-3.5 rounded-full text-xs sm:text-[15px] font-extrabold text-white cursor-pointer whitespace-nowrap"
                            style="background-color: #FF2E3A;"
                        >
                            <span class="sm:hidden">Lihat Tema</span>
                            <span class="hidden sm:inline">Lihat Koleksi Tema</span>
                        </a>
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="btn-3d-white inline-flex items-center justify-center px-4 py-2.5 sm:px-7 sm:py-3.5 rounded-full text-xs sm:text-[15px] font-extrabold bg-white hover:bg-slate-50 cursor-pointer whitespace-nowrap"
                                style="color: #1E407A; border: 1.5px solid #334155;"
                            >
                                Ke Dashboard
                            </a>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="btn-3d-white inline-flex items-center justify-center px-4 py-2.5 sm:px-7 sm:py-3.5 rounded-full text-xs sm:text-[15px] font-extrabold bg-white hover:bg-slate-50 cursor-pointer whitespace-nowrap"
                                style="color: #1E407A; border: 1.5px solid #334155;"
                            >
                                <span class="sm:hidden">Buat Gratis</span>
                                <span class="hidden sm:inline">Buat Undangan Gratis</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Auto-Scrolling Pastel Feature Pills Marquee (Kanan ke Kiri + Blur Fade di Tepi) -->
                    <style>
                        @keyframes heroPillsMarquee {
                            0% { transform: translate3d(0, 0, 0); }
                            100% { transform: translate3d(-50%, 0, 0); }
                        }
                        .hero-pills-viewport {
                            width: 100%;
                            max-width: 540px;
                            overflow: hidden;
                            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 12%, black 88%, transparent 100%);
                            mask-image: linear-gradient(to right, transparent 0%, black 12%, black 88%, transparent 100%);
                        }
                        .hero-pills-track {
                            display: flex;
                            width: max-content;
                            animation: heroPillsMarquee 22s linear infinite;
                            will-change: transform;
                        }
                        .hero-pills-viewport:hover .hero-pills-track {
                            animation-play-state: paused;
                        }
                    </style>
                    @php
                        $heroFeaturePills = [
                            ['label' => '20 Pilihan Tema', 'bg' => '#D6EEFF', 'iconColor' => '#0284C7', 'svg' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>'],
                            ['label' => 'RSVP &amp; Lagu', 'bg' => '#FDE2E7', 'iconColor' => '#DB2777', 'svg' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/></svg>'],
                            ['label' => 'Amplop Digital', 'bg' => '#D1F4E3', 'iconColor' => '#059669', 'svg' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>'],
                            ['label' => 'Navigasi Maps', 'bg' => '#E8DEFE', 'iconColor' => '#7C3AED', 'svg' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>'],
                            ['label' => 'Countdown', 'bg' => '#FEF0B8', 'iconColor' => '#D97706', 'svg' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'],
                            ['label' => 'Gallery Foto', 'bg' => '#D1F4E3', 'iconColor' => '#059669', 'svg' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>'],
                            ['label' => 'Share', 'bg' => '#FDE2E7', 'iconColor' => '#DB2777', 'svg' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13"/></svg>'],
                            ['label' => 'Ucapan &amp; Doa', 'bg' => '#E8DEFE', 'iconColor' => '#7C3AED', 'svg' => '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>'],
                        ];
                    @endphp
                    <div class="reveal-init reveal-up delay-700 pt-1 sm:pt-2 mx-auto lg:mx-0 hero-pills-viewport">
                        <div class="hero-pills-track text-[11px] sm:text-[13px] font-bold">
                            @for($copy = 0; $copy < 2; $copy++)
                                <div class="flex items-center gap-2 sm:gap-2.5 pr-2 sm:pr-2.5 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                                    @foreach($heroFeaturePills as $pill)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-3.5 sm:py-1.5 rounded-full whitespace-nowrap" style="background-color: {{ $pill['bg'] }}; color: #1E407A;">
                                            <span style="color: {{ $pill['iconColor'] }};">{!! $pill['svg'] !!}</span>
                                            <span>{!! $pill['label'] !!}</span>
                                        </span>
                                    @endforeach
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Petunjuk Mini Game di Bawah -->
                    <div class="reveal-init reveal-up delay-700 pt-2 flex justify-center lg:justify-start">
                        <a href="#mini-game-panah"
                           onclick="event.preventDefault(); document.getElementById('mini-game-panah')?.scrollIntoView({ behavior: 'smooth' });"
                           class="group inline-flex items-center gap-2.5 pl-2 pr-2.5 py-1.5 rounded-full bg-white hover:bg-[#FFFDF5] border border-sky-200 text-[11px] sm:text-xs font-extrabold text-[#1E407A] transition-all duration-200 hover:-translate-y-0.5 cursor-pointer"
                           style="box-shadow: 0 3px 0 #BAE6FD, 0 8px 18px rgba(30, 64, 122, 0.08);">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center shrink-0" style="background-color: #FEF08A; color: #1E407A;">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="2" y="6" width="20" height="12" rx="6"/>
                                    <path d="M6 12h4M8 10v4"/>
                                    <circle cx="15.5" cy="11" r="0.8" fill="currentColor"/>
                                    <circle cx="17.5" cy="13" r="0.8" fill="currentColor"/>
                                </svg>
                            </span>
                            <span>Ada mini game seru di bawah, cobain yuk!</span>
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-white shrink-0 transition-transform duration-200 group-hover:translate-y-0.5" style="background-color: #FF2E3A;">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 5v14M19 12l-7 7-7-7"/>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Real Theme Dual-Phone Mockup + Star, Heart & Cute Flower Cluster -->
                <div id="hero-parallax-phones" class="relative w-full flex items-center justify-center z-20 mt-2 lg:mt-0 overflow-visible" style="will-change: transform, opacity;">
                    <div class="hero-phones-mobile-scale reveal-init reveal-scale delay-200 relative flex items-center justify-center overflow-visible" style="width: 370px; height: 390px; max-width: 100%; padding: 12px;">
                        <!-- Cute Spinning Yellow Star Top-Left -->
                        <svg class="playful-spin absolute pointer-events-none" style="top: 12px; left: 10px; width: 28px; height: 28px;" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
                        </svg>

                        <!-- Cute Floating Coral Heart Top-Right -->
                        <svg class="playful-blob absolute pointer-events-none" style="top: 52px; right: 2px; width: 24px; height: 24px;" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#FB7185" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>

                        <!-- Cute Spinning Yellow Star Bottom-Left -->
                        <svg class="playful-spin absolute pointer-events-none" style="bottom: 26px; left: 4px; width: 20px; height: 20px; animation-duration: 6s; animation-direction: reverse;" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
                        </svg>

                        <!-- Cute Floating Pink Heart Bottom-Right (Above Flowers) -->
                        <svg class="playful-blob absolute pointer-events-none" style="bottom: 86px; right: 0px; width: 20px; height: 20px; animation-delay: -2s;" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#F472B6" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>

                        <!-- Real Theme Dual-Phone Mockup Container (Crayon Dreams & Lilac Blooms) -->
                        <div id="hero-phones-3d-stage" class="hero-dual-phones-box relative flex items-center justify-center overflow-visible" style="width: 340px; height: 375px;">
                            @if(!empty($heroPhones['back']))
                                <!-- Back Phone (Right, Basic Lilac Blooms) -->
                                <a
                                    href="{{ route('themes.demo', ['theme' => $heroPhones['back']['id']]) }}"
                                    title="Lihat Demo {{ $heroPhones['back']['name'] }}"
                                    id="hero-phone-back-3d"
                                    class="hero-phone-back block absolute"
                                    style="right: 0; top: 0;"
                                >
                                    <div class="phone-3d-body">
                                        @for($z = -14; $z <= -1; $z++)
                                            <span class="phone-3d-slab" style="transform: translateZ({{ $z }}px); background: {{ $z <= -11 ? 'linear-gradient(135deg, #64748B 0%, #475569 100%)' : ($z <= -6 ? 'linear-gradient(135deg, #94A3B8 0%, #64748B 100%)' : 'linear-gradient(135deg, #CBD5E1 0%, #94A3B8 100%)') }}; {{ $z === -14 ? 'box-shadow: 0 20px 36px rgba(15, 23, 42, 0.24);' : '' }}"></span>
                                        @endfor
                                        <!-- Tombol Volume (Kiri) & Power (Kanan) pada Sisi Silver -->
                                        <span class="phone-3d-btn" style="left: -1.5px; top: 76px; width: 3px; height: 22px; transform: translateZ(-7px);"></span>
                                        <span class="phone-3d-btn" style="left: -1.5px; top: 106px; width: 3px; height: 22px; transform: translateZ(-7px);"></span>
                                        <span class="phone-3d-btn" style="right: -1.5px; top: 88px; width: 3px; height: 34px; transform: translateZ(-7px);"></span>
                                        <div class="phone-3d-screen">
                                            <div class="phone-3d-island" aria-hidden="true"><span class="phone-3d-camera-lens"></span></div>
                                            {!! $heroPhones['back']['mockup_html'] !!}
                                        </div>
                                    </div>
                                </a>
                            @endif

                            @if(!empty($heroPhones['front']))
                                <!-- Front Phone (Left, Premium Crayon Dreams) -->
                                <a
                                    href="{{ route('themes.demo', ['theme' => $heroPhones['front']['id']]) }}"
                                    title="Lihat Demo {{ $heroPhones['front']['name'] }}"
                                    id="hero-phone-front-3d"
                                    class="hero-phone-front block absolute z-10"
                                    style="left: 0; bottom: 0;"
                                >
                                    <div class="phone-3d-body">
                                        @for($z = -14; $z <= -1; $z++)
                                            <span class="phone-3d-slab" style="transform: translateZ({{ $z }}px); background: {{ $z <= -11 ? 'linear-gradient(135deg, #64748B 0%, #475569 100%)' : ($z <= -6 ? 'linear-gradient(135deg, #94A3B8 0%, #64748B 100%)' : 'linear-gradient(135deg, #CBD5E1 0%, #94A3B8 100%)') }}; {{ $z === -14 ? 'box-shadow: 0 22px 40px rgba(15, 23, 42, 0.26);' : '' }}"></span>
                                        @endfor
                                        <!-- Tombol Volume (Kiri) & Power (Kanan) pada Sisi Silver -->
                                        <span class="phone-3d-btn" style="left: -1.5px; top: 76px; width: 3px; height: 22px; transform: translateZ(-7px);"></span>
                                        <span class="phone-3d-btn" style="left: -1.5px; top: 106px; width: 3px; height: 22px; transform: translateZ(-7px);"></span>
                                        <span class="phone-3d-btn" style="right: -1.5px; top: 88px; width: 3px; height: 34px; transform: translateZ(-7px);"></span>
                                        <div class="phone-3d-screen">
                                            <div class="phone-3d-island" aria-hidden="true"><span class="phone-3d-camera-lens"></span></div>
                                            {!! $heroPhones['front']['mockup_html'] !!}
                                        </div>
                                    </div>
                                </a>
                            @endif
                        </div>

                        <!-- Interactive Live Demo Floating Pill -->
                        <div class="hero-demo-pill-pos absolute z-30 pointer-events-auto" style="bottom: -10px; left: 26px;">
                            <a
                                href="{{ route('themes.demo', ['theme' => 1]) }}"
                                class="btn-3d-red btn-heartbeat-pulse inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-white text-xs sm:text-sm font-extrabold cursor-pointer whitespace-nowrap"
                                style="background-color: #FF2E3A;"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                                <span>Lihat Demo Live</span>
                            </a>
                        </div>

                        <!-- Cute Colorful Flower Cluster Bottom-Right (Persis Referensi) -->
                        <svg class="hero-flowers-pos absolute pointer-events-none select-none z-20" style="bottom: -16px; right: -8px; width: 112px; height: 80px;" viewBox="0 0 120 80" fill="none" aria-hidden="true">
                            <!-- Leaves -->
                            <ellipse cx="30" cy="60" rx="14" ry="6" transform="rotate(-25 30 60)" fill="#86EFAC"/>
                            <ellipse cx="64" cy="62" rx="16" ry="6" transform="rotate(15 64 62)" fill="#4ADE80"/>
                            <ellipse cx="92" cy="64" rx="12" ry="5" transform="rotate(-15 92 64)" fill="#86EFAC"/>
                            <!-- Yellow Flower Left -->
                            <g transform="translate(20, 44)">
                                <circle cx="0" cy="-7" r="5" fill="#FDE047"/><circle cx="7" cy="-2" r="5" fill="#FDE047"/><circle cx="4" cy="6" r="5" fill="#FDE047"/><circle cx="-4" cy="6" r="5" fill="#FDE047"/><circle cx="-7" cy="-2" r="5" fill="#FDE047"/>
                                <circle cx="0" cy="0" r="4" fill="#F97316"/>
                            </g>
                            <!-- Red Flower Mid-Left -->
                            <g transform="translate(46, 40)">
                                <circle cx="0" cy="-8" r="6" fill="#E11D48"/><circle cx="8" cy="-2" r="6" fill="#E11D48"/><circle cx="5" cy="7" r="6" fill="#E11D48"/><circle cx="-5" cy="7" r="6" fill="#E11D48"/><circle cx="-8" cy="-2" r="6" fill="#E11D48"/>
                                <circle cx="0" cy="0" r="4.5" fill="#FACC15"/>
                            </g>
                            <!-- Big Coral Pink Flower Right -->
                            <g transform="translate(80, 36)">
                                <circle cx="0" cy="-11" r="8" fill="#FB7185"/><circle cx="11" cy="-3" r="8" fill="#FB7185"/><circle cx="7" cy="9" r="8" fill="#FB7185"/><circle cx="-7" cy="9" r="8" fill="#FB7185"/><circle cx="-11" cy="-3" r="8" fill="#FB7185"/>
                                <circle cx="0" cy="0" r="6" fill="#FDE047"/>
                            </g>
                            <!-- Tiny Lavender Flower Far Right -->
                            <g transform="translate(105, 52)">
                                <circle cx="0" cy="-5" r="4" fill="#C4B5FD"/><circle cx="5" cy="-1" r="4" fill="#C4B5FD"/><circle cx="3" cy="5" r="4" fill="#C4B5FD"/><circle cx="-3" cy="5" r="4" fill="#C4B5FD"/><circle cx="-5" cy="-1" r="4" fill="#C4B5FD"/>
                                <circle cx="0" cy="0" r="3" fill="#FDE047"/>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        </section>
    </div>

    <!-- Featured Themes Section (5 Atas & 5 Bawah Sama Rata Pastel Playful, Animasi Kereta Api) -->
    <section id="tema-pilihan" class="relative py-12 sm:py-16 lg:py-16 border-b border-slate-100 overflow-x-clip w-full bg-white">
        <div class="absolute left-0 right-0 pointer-events-none select-none" style="top: -42px; height: 42px; z-index: 25; background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.55) 55%, #FFFFFF 100%);" aria-hidden="true"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6 sm:mb-8 space-y-1.5 sm:space-y-2">
                <div class="reveal-init reveal-down delay-100 inline-block">
                    <span class="playful-wiggle inline-block px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                        Koleksi Desain Pernikahan
                    </span>
                </div>
                <h2 class="playful-display reveal-init reveal-up delay-250 font-heading text-3xl sm:text-4xl xl:text-5xl font-bold" style="color: #1E407A;">
                    Koleksi Tema <span style="color: #FF2E3A;">Pilihan</span>
                </h2>
                <p class="reveal-init reveal-up delay-400 text-sm sm:text-base lg:text-lg text-slate-500 max-w-2xl mx-auto font-normal">
                    Warna cerah, tampilan nyaman, tinggal pilih yang paling cocok untuk momen spesialmu.
                </p>
            </div>

            @php
                $topRowThemes = $themes->values()->filter(fn ($t, $idx) => $idx % 2 === 0)->take(5)->values();
                $pastelCardTints = [
                    ['bg' => '#FCE7F3', 'border' => '#FBCFE8'],
                    ['bg' => '#D6EEFF', 'border' => '#BCE0FC'],
                    ['bg' => '#C2F5EA', 'border' => '#A4EBDC'],
                    ['bg' => '#E8DEFE', 'border' => '#D7C6FC'],
                    ['bg' => '#CCF5D3', 'border' => '#ADE8B8'],
                ];
            @endphp

            <div id="featured-themes-train-wrap" class="py-1">
                <!-- 5 Card Pilihan: Muncul Whushh dari Kanan ke Kiri, Hover Zoom & Miring -->
                <div class="featured-themes-row">
                    @foreach($topRowThemes as $idx => $theme)
                        @php
                            $isPremium = !empty($theme['is_premium']) || ($theme['tier'] ?? '') === 'premium';
                            $priceFormatted = ($theme['price'] ?? 0) > 0 ? 'Rp ' . number_format($theme['price'], 0, ',', '.') : 'Gratis';
                            $tint = $pastelCardTints[$idx % count($pastelCardTints)];
                        @endphp
                        <div
                            class="featured-theme-card-item theme-train-from-right relative rounded-2xl overflow-hidden flex flex-col justify-between group p-2.5"
                            style="background-color: {{ $tint['bg'] }}; border: 1.5px solid {{ $tint['border'] }}; box-shadow: 0 7px 0 {{ $tint['border'] }}; transition-delay: {{ $idx * 95 }}ms;"
                        >
                            <!-- Top Section with Phone Mockup -->
                            <div class="p-2 rounded-xl bg-white/80 flex flex-col items-center justify-center relative overflow-hidden">
                                <div class="w-full flex items-center justify-between mb-1 z-10">
                                    <span class="px-2 py-0.5 rounded-full text-[7.5px] font-bold uppercase tracking-wider bg-white text-slate-700 border border-slate-200 shadow-2xs">
                                        {{ $isPremium ? 'Premium' : 'Basic' }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[7.5px] font-bold uppercase tracking-wider shadow-2xs {{ $isPremium ? 'bg-[#FF2E3A] text-white' : 'bg-emerald-500 text-white' }}">
                                        {{ $priceFormatted }}
                                    </span>
                                </div>
                                <div style="transform: scale(0.64); transform-origin: center; margin-top: -2.3rem; margin-bottom: -2.3rem;">
                                    {!! $theme['mockup_html'] !!}
                                </div>
                            </div>

                            <!-- Details & Actions -->
                            <div class="pt-2.5 px-1 pb-0.5 flex-1 flex flex-col justify-between space-y-1.5">
                                <div>
                                    <h3 class="font-heading text-xs sm:text-[13px] font-bold text-[#1E407A] group-hover:text-[#FF2E3A] transition-colors truncate">
                                        {{ $theme['name'] }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-slate-600 line-clamp-2 mt-0.5 leading-snug">
                                        {{ $theme['description'] }}
                                    </p>
                                </div>

                                <div class="pt-2 flex items-center justify-between gap-1" style="border-top: 1.5px dashed rgba(30, 64, 122, 0.16);">
                                    <span class="text-xs sm:text-sm font-bold text-[#FF2E3A]">
                                        {{ $priceFormatted }}
                                    </span>
                                    <a
                                        href="{{ route('themes.show', $theme['id']) }}"
                                        class="text-[9.5px] sm:text-[10.5px] font-bold px-2.5 py-1 rounded-full text-[#1E407A] bg-white hover:bg-[#FF2E3A] hover:text-white shadow-2xs transition-all duration-300 cursor-pointer whitespace-nowrap"
                                    >
                                        Detail &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-7 sm:mt-9 text-center">
                <a
                    href="{{ route('themes.index') }}"
                    class="btn-3d-red reveal-init reveal-scale delay-200 inline-block px-8 py-3.5 rounded-full text-sm sm:text-base text-white font-bold bg-[#FF2E3A] cursor-pointer"
                >
                    Jelajahi Semua 20 Tema
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section (Pastel Biru Langit #DFF3FF) -->
    <section id="fitur" class="relative py-12 sm:py-16 border-b border-sky-100 overflow-hidden" style="background-color: #DFF3FF;">
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-10 space-y-2 sm:space-y-3">
                <div class="reveal-init reveal-down delay-100 inline-block">
                    <span class="playful-wiggle inline-block px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                        Fitur Terlengkap
                    </span>
                </div>
                <h2 class="playful-display reveal-init reveal-up delay-250 font-heading text-2xl sm:text-4xl md:text-5xl font-bold" style="color: #1E407A;">
                    Semua Kebutuhan Acara dalam <span style="color: #FF2E3A;">Satu Tautan</span>
                </h2>
                <p class="reveal-init reveal-up delay-400 text-xs sm:text-lg text-slate-600 max-w-2xl mx-auto font-normal">
                   Beragam fitur praktis hadir untuk memudahkan pengelolaan undangan sekaligus memberikan pengalaman seru, interaktif, dan personal bagi para tamu.
                </p>
            </div>

            @php
                $featuresList = [
                    [
                        'title' => 'Unlimited Share',
                        'bg' => '#D6EEFF', 'border' => '#BCE0FC', 'iconColor' => '#0284C7',
                        'svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13"/></svg>'
                    ],
                    [
                        'title' => 'Custom Nama Tamu',
                        'bg' => '#C2F5EA', 'border' => '#A4EBDC', 'iconColor' => '#059669',
                        'svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'
                    ],
                    [
                        'title' => 'RSVP',
                        'bg' => '#CCF5D3', 'border' => '#ADE8B8', 'iconColor' => '#16A34A',
                        'svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>'
                    ],
                    [
                        'title' => 'Gallery Foto',
                        'bg' => '#E8DEFE', 'border' => '#D7C6FC', 'iconColor' => '#7C3AED',
                        'svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>'
                    ],
                    [
                        'title' => 'Countdown',
                        'bg' => '#FCE7F3', 'border' => '#FBCFE8', 'iconColor' => '#DB2777',
                        'svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
                    ],
                    [
                        'title' => 'Amplop Digital',
                        'bg' => '#D6EEFF', 'border' => '#BCE0FC', 'iconColor' => '#0284C7',
                        'svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>'
                    ],
                    [
                        'title' => 'Ucapan & Doa',
                        'bg' => '#C2F5EA', 'border' => '#A4EBDC', 'iconColor' => '#0D9488',
                        'svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>'
                    ],
                    [
                        'title' => 'Navigasi Maps',
                        'bg' => '#E8DEFE', 'border' => '#D7C6FC', 'iconColor' => '#7C3AED',
                        'svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>'
                    ],
                ];
            @endphp

            <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-2 lg:grid-cols-4">
                @foreach($featuresList as $fIdx => $feat)
                    @php
                        $colIdx = $fIdx % 4;
                        $rowIdx = floor($fIdx / 4);
                        $featDelay = 'delay-' . (100 + $colIdx * 120 + $rowIdx * 80);
                        $revealDirections = [
                            'reveal-left', 'reveal-down', 'reveal-down', 'reveal-right',
                            'reveal-left', 'reveal-up', 'reveal-up', 'reveal-right',
                        ];
                        $revealDir = $revealDirections[$fIdx] ?? 'reveal-up';
                    @endphp
                    <div class="playful-card-wrap reveal-init {{ $revealDir }} {{ $featDelay }}">
                        <div
                            class="playful-card-hover relative p-4 sm:p-6 rounded-2xl text-center flex flex-col items-center justify-center h-full"
                            style="background-color: {{ $feat['bg'] }}; border: 1.5px solid {{ $feat['border'] }}; box-shadow: 0 7px 0 {{ $feat['border'] }};"
                        >
                            <div class="inline-flex items-center justify-center w-11 h-11 sm:w-14 sm:h-14 rounded-2xl mb-2.5 sm:mb-3.5 bg-white shadow-2xs shrink-0 [&>svg]:w-5 [&>svg]:h-5 sm:[&>svg]:w-7 sm:[&>svg]:h-7" style="color: {{ $feat['iconColor'] }};">
                                {!! $feat['svg'] !!}
                            </div>
                            <h3 class="font-heading font-bold text-xs sm:text-base line-clamp-2" style="color: #1E407A;">
                                {{ $feat['title'] }}
                            </h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section id="tentang" class="relative py-12 sm:py-20 border-b border-slate-100 overflow-hidden bg-white">

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-14 space-y-2 sm:space-y-3">
                <div class="reveal-init reveal-down delay-100 inline-block">
                    <span class="playful-wiggle inline-block px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                        Keunggulan SimpulTemu
                    </span>
                </div>
                <h2 class="playful-display reveal-init reveal-up delay-250 font-heading text-2xl sm:text-4xl md:text-5xl font-bold" style="color: #1E407A;">
                    Mengapa <span style="color: #FF2E3A;">Memilih</span> Kami?
                </h2>
            </div>

            @php
                $benefitsList = [
                    [
                        'title' => 'Harga Terjangkau',
                        'description' => 'Dengan harga terjangkau, kamu akan mendapatkan undangan digital premium desain yang menarik',
                        'bg' => '#FEF3C7', 'shadow' => '#FDE68A', 'iconColor' => '#D97706',
                        'svg' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><line x1="12" x2="12" y1="2" y2="22"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
                        'class' => 'reveal-left delay-150',
                    ],
                    [
                        'title' => 'Bebas Revisi',
                        'description' => 'Revisi data undangan tanpa batasan dan tanpa biaya tambahan kapan saja',
                        'bg' => '#D1FAE5', 'shadow' => '#A7F3D0', 'iconColor' => '#059669',
                        'svg' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 3v5h-5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H3v5"/></svg>',
                        'class' => 'reveal-up delay-350',
                    ],
                    [
                        'title' => 'Pengerjaan Cepat',
                        'description' => 'Buat undangan dalam hitungan menit secara mandiri tanpa koding',
                        'bg' => '#FCE7F3', 'shadow' => '#FBCFE8', 'iconColor' => '#DB2777',
                        'svg' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                        'class' => 'reveal-right delay-550 col-span-2 md:col-span-1',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-8">
                @foreach($benefitsList as $bIdx => $b)
                    <div class="playful-card-wrap reveal-init {{ $b['class'] }}">
                        <div class="playful-card-hover relative bg-white p-4 sm:p-8 rounded-2xl sm:rounded-3xl text-center flex flex-col items-center justify-start h-full" style="border: 1.5px solid {{ $b['shadow'] }}; box-shadow: 0 7px 0 {{ $b['shadow'] }};">
                            <div class="inline-flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-2xl mb-3 sm:mb-5 shrink-0 [&>svg]:w-6 [&>svg]:h-6 sm:[&>svg]:w-8 sm:[&>svg]:h-8" style="background-color: {{ $b['bg'] }}; color: {{ $b['iconColor'] }};">
                                {!! $b['svg'] !!}
                            </div>
                            <h3 class="font-heading text-xs sm:text-xl font-bold mb-1.5 sm:mb-3 text-[#1E407A]">
                                {{ $b['title'] }}
                            </h3>
                            <p class="text-slate-600 font-normal leading-relaxed text-[11px] sm:text-base">
                                {{ $b['description'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Interactive Mini Game: Lindungi Putri & Panah Hati SimpulTemu -->
    <section id="mini-game-panah" class="relative pt-14 pb-12 sm:pt-18 sm:pb-16 border-t-2 border-dashed border-sky-200 border-b border-b-sky-100 overflow-hidden" style="background: linear-gradient(180deg, #F0F9FF 0%, #F8FAFC 45%, #FFFFFF 100%);">
        <!-- Pembatas Dekoratif Bergelombang di Atas Mini Game -->
        <div class="absolute top-0 left-0 right-0 pointer-events-none select-none overflow-hidden" aria-hidden="true">
            <svg class="w-full h-6 sm:h-8" viewBox="0 0 1440 36" preserveAspectRatio="none">
                <path d="M0,0 L1440,0 L1440,12 Q1260,34 1080,12 Q900,-4 720,14 Q540,34 360,12 Q180,-4 0,12 Z" fill="#FFFFFF"/>
            </svg>
        </div>
        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-5 sm:mb-6 space-y-2.5">
                <span class="inline-block px-3.5 py-1 rounded-full text-[11px] sm:text-xs font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A;">
                    Main Sebentar Yuk!
                </span>
                <h2 class="playful-display font-heading text-2xl sm:text-4xl font-bold tracking-tight" style="color: #1E407A;">
                    <span id="mini-game-title-prefix">Lindungi</span> <span id="mini-game-title-accent" class="relative inline-block" style="color: #FF2E3A;">Putri
                        <svg class="block absolute left-0 right-0 w-full pointer-events-none" style="bottom: -4px; height: 8px;" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M1 7.5 C 34 2, 76 1.5, 119 4.5 C 76 7.5, 34 7, 1 7.5 Z" fill="#FACC15"/></svg>
                    </span>
                </h2>
                <p id="mini-game-subtitle" class="text-slate-600 text-xs sm:text-sm font-semibold">
                    Kawal &amp; lindungi Tuan Putri dari serangan monster di sepanjang perjalanan hingga hari pernikahan!
                </p>

                <!-- 2-Game Slide Switcher -->
                <div class="inline-flex items-center gap-1.5 p-1 rounded-full bg-sky-50 border border-sky-200 shadow-2xs pt-1">
                    <button type="button" id="mg-tab-2" onclick="switchMiniGameSlide(2)" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs sm:text-sm font-extrabold bg-[#FF2E3A] text-white shadow-xs transition cursor-pointer whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/></svg>
                        <span>Lindungi Putri</span>
                    </button>
                    <button type="button" id="mg-tab-1" onclick="switchMiniGameSlide(1)" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        <span>Panah Hati</span>
                    </button>
                </div>
            </div>

            <!-- SLIDE 1: PANAH HATI -->
            <div id="mini-game-slide-1" class="hidden reveal-init reveal-scale delay-100 relative max-w-4xl mx-auto rounded-3xl p-2.5 sm:p-4 border-2 border-sky-200" style="background: linear-gradient(180deg, #EEF8FF 0%, #DFF3FF 100%); box-shadow: 0 10px 0 #BAE6FD, 0 20px 36px rgba(30, 64, 122, 0.10);">
                <!-- HUD Bar -->
                <div class="flex flex-wrap items-center justify-between gap-2 px-2 sm:px-3 pb-2.5">
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full bg-white text-xs sm:text-sm font-extrabold border border-rose-200 shadow-2xs" style="color: #1E407A;">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="#FF2E3A" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            Skor: <span id="cupid-score" class="text-[#FF2E3A]">0</span>
                        </span>
                        <span id="cupid-timer-badge" class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1 rounded-full bg-white text-xs sm:text-sm font-extrabold border border-sky-200 shadow-2xs" style="color: #1E407A;">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                            <span id="cupid-timer">30</span>d
                        </span>
                        <span id="cupid-combo-badge" class="hidden inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold text-amber-800 bg-amber-100 border border-amber-300">
                            Combo x2!
                        </span>
                    </div>
                    <button type="button" id="cupid-reset-btn" class="px-3 py-1 rounded-full bg-white hover:bg-slate-50 text-[11px] sm:text-xs font-bold border border-slate-200 transition cursor-pointer" style="color: #1E407A;">
                        Reset
                    </button>
                </div>

                <!-- Interactive Bow & Arrow Canvas -->
                <div class="relative w-full rounded-2xl overflow-hidden bg-white/60 border border-sky-100">
                    <canvas id="cupid-bow-canvas" width="840" height="340" class="block w-full h-auto touch-none select-none cursor-grab active:cursor-grabbing"></canvas>

                    <!-- Game Over Overlay (Waktu Habis / Kena Bom) -->
                    <div id="cupid-gameover-overlay" class="hidden absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-900/45 backdrop-blur-[3px] p-4 text-center">
                        <div class="bg-white rounded-3xl px-6 py-5 sm:px-8 sm:py-6 max-w-xs w-full shadow-2xl border-2 border-sky-100 space-y-3">
                            <div id="cupid-go-emoji" class="w-14 h-14 mx-auto rounded-2xl bg-sky-50 border border-sky-200 text-[#FF2E3A] flex items-center justify-center">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/></svg>
                            </div>
                            <h3 id="cupid-go-title" class="playful-display font-heading text-lg sm:text-xl font-bold" style="color: #1E407A;">Duar! Kena Bom!</h3>
                            <p id="cupid-go-desc" class="text-xs sm:text-sm font-semibold text-slate-600">Skor akhir kamu: <span class="font-extrabold text-[#FF2E3A]">0</span></p>
                            <button type="button" id="cupid-play-again-btn" class="btn-3d-red w-full py-2.5 rounded-full text-white text-xs sm:text-sm font-extrabold cursor-pointer" style="background-color: #FF2E3A;">
                                Main Lagi
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2: PEMANAH VS MONSTER (2D CHARACTER ACTION SHOOTER) -->
            <div id="mini-game-slide-2" class="reveal-init reveal-scale delay-100 relative max-w-4xl mx-auto rounded-3xl p-2.5 sm:p-4 border-2 border-purple-200" style="background: linear-gradient(180deg, #F5F3FF 0%, #EDE9FE 100%); box-shadow: 0 10px 0 #DDD6FE, 0 20px 36px rgba(30, 64, 122, 0.10);">
                <!-- HUD Bar Game 2 -->
                <div class="flex flex-wrap items-center justify-between gap-1.5 sm:gap-2 px-1 sm:px-3 pb-2.5">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                        <span class="inline-flex items-center gap-1 px-2 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white text-[11px] sm:text-sm font-extrabold border border-purple-200 shadow-2xs whitespace-nowrap" style="color: #1E407A;">
                            <svg class="w-3.5 h-3.5 shrink-0 text-purple-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.4 7.4H22l-6 4.6 2.3 7.2L12 16.8 5.7 21.2 8 14l-6-4.6h7.6z"/></svg>
                            Skor: <span id="monster-score" class="text-[#FF2E3A]">0</span>
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white text-[11px] sm:text-sm font-extrabold border border-rose-200 shadow-2xs whitespace-nowrap" style="color: #1E407A;">
                            Pahlawan: <span id="monster-lives" class="inline-flex items-center gap-0.5 text-[#FF2E3A] align-middle"></span>
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white text-[11px] sm:text-sm font-extrabold border border-pink-200 shadow-2xs whitespace-nowrap" style="color: #1E407A;">
                            Putri: <span id="monster-princess-life" class="inline-flex items-center gap-0.5 text-[#EC4899] align-middle"></span>
                        </span>
                        <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-[11px] font-extrabold text-purple-800 bg-purple-100 border border-purple-200 whitespace-nowrap">
                            Gelombang <span id="monster-wave" class="ml-1">1</span>
                        </span>
                    </div>
                    <button type="button" id="monster-reset-btn" class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white hover:bg-slate-50 text-[11px] sm:text-xs font-bold border border-slate-200 transition cursor-pointer whitespace-nowrap" style="color: #1E407A;">
                        Reset
                    </button>
                </div>

                <!-- 2D Character vs Monster Canvas -->
                <div class="relative w-full rounded-2xl overflow-hidden bg-white/60 border border-purple-100">
                    <canvas id="monster-shooter-canvas" width="840" height="340" class="block w-full h-auto touch-none select-none cursor-crosshair"></canvas>

                    <!-- Tombol Aksi Gendong Putri (Muncul Jelas di Atas Layar Game) -->
                    <button type="button" id="monster-carry-btn" onclick="window.carryPrincessAction && window.carryPrincessAction()" class="hidden absolute bottom-3 left-1/2 -translate-x-1/2 z-10 px-5 py-2 rounded-full bg-pink-500 hover:bg-pink-600 text-white text-xs sm:text-sm font-extrabold shadow-xl animate-bounce cursor-pointer border-2 border-white whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            <span class="sm:hidden">Tekan untuk Gendong</span>
                            <span class="hidden sm:inline">Gendong Putri (Tekan E)</span>
                        </span>
                    </button>

                    <!-- Game Over Overlay Game 2 -->
                    <div id="monster-gameover-overlay" class="hidden absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-900/50 backdrop-blur-[3px] p-4 text-center">
                        <div class="bg-white rounded-3xl px-6 py-5 sm:px-8 sm:py-6 max-w-xs w-full shadow-2xl border-2 border-purple-100 space-y-3">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-purple-100 border border-purple-200 text-purple-700 flex items-center justify-center">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.4 7.4H22l-6 4.6 2.3 7.2L12 16.8 5.7 21.2 8 14l-6-4.6h7.6z"/></svg>
                            </div>
                            <h3 id="monster-go-title" class="playful-display font-heading text-lg sm:text-xl font-bold" style="color: #1E407A;">Monster Menang!</h3>
                            <p id="monster-go-desc" class="text-xs sm:text-sm font-semibold text-slate-600">Skor akhir kamu: <span class="font-extrabold text-[#FF2E3A]">0</span></p>
                            <button type="button" id="monster-play-again-btn" class="btn-3d-red w-full py-2.5 rounded-full text-white text-xs sm:text-sm font-extrabold cursor-pointer" style="background-color: #FF2E3A;">
                                Main Lagi
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Petunjuk Kontrol Keyboard (Desktop) & Tombol Jalan (Smartphone) -->
                <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 px-1">
                    <div class="hidden sm:flex items-center gap-2 text-[11px] font-semibold text-slate-600">
                        <span>Jalan: <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">W</kbd> <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">A</kbd> <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">S</kbd> <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">D</kbd> / Panah</span>
                        <span>•</span>
                        <span>Loncat: <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">Shift</kbd> / <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">J</kbd></span>
                        <span>•</span>
                        <span>Tembak: Klik / <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">Spasi</kbd></span>
                    </div>
                    <div class="flex sm:hidden items-center justify-between gap-2 w-full px-1 py-1">
                        <!-- Kiri: Analog Bulat Jalan + Tombol Loncat -->
                        <div class="flex items-center gap-2.5 shrink-0">
                            <div id="m-move-joystick" aria-label="Analog Jalan" class="relative w-[92px] h-[92px] shrink-0 rounded-full bg-purple-100/80 border-2 border-purple-200 shadow-inner flex items-center justify-center select-none touch-none">
                                <div class="absolute inset-2 rounded-full border border-dashed border-purple-300/70 pointer-events-none"></div>
                                <div id="m-move-knob" class="w-11 h-11 rounded-full text-white flex items-center justify-center shadow-lg border-2 border-white pointer-events-none transition-transform duration-75" style="background-color: #1E407A;">
                                    <span class="text-lg leading-none font-bold">✥</span>
                                </div>
                            </div>

                            <button type="button" id="m-btn-jump" aria-label="Loncat" class="w-12 h-12 flex flex-col items-center justify-center rounded-full bg-amber-400 active:scale-90 text-[#1E407A] font-extrabold shadow-md border-2 border-white select-none touch-none">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-6 6m6-6l6 6"/></svg>
                                <span class="text-[9px] leading-tight mt-0.5">Loncat</span>
                            </button>
                        </div>

                        <!-- Kanan: Analog Bulat Logo Panah Ala Stik PS -->
                        <div id="m-aim-joystick" aria-label="Analog Bidik dan Tembak" class="relative w-[92px] h-[92px] shrink-0 rounded-full bg-purple-100/80 border-2 border-purple-200 shadow-inner flex items-center justify-center select-none touch-none">
                            <div class="absolute inset-2 rounded-full border border-dashed border-purple-300/70 pointer-events-none"></div>
                            <div id="m-aim-knob" class="w-11 h-11 rounded-full bg-[#FF2E3A] text-white flex items-center justify-center shadow-lg border-2 border-white pointer-events-none transition-transform duration-75">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.5" fill="currentColor"/><path stroke-linecap="round" d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Playful Red Banner CTA Section -->
    <section class="py-12 sm:py-20 overflow-hidden" style="background-color: #DFF3FF;">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal-init reveal-scale delay-150 relative rounded-3xl px-6 py-10 sm:px-12 sm:py-12 overflow-hidden shadow-[0_18px_40px_rgba(255,46,58,0.28)]" style="background-color: #FF2E3A;">
                <!-- Subtle Playful Decorative Circles -->
                <div class="absolute -top-12 -left-12 w-40 h-40 rounded-full bg-white/10 pointer-events-none"></div>
                <div class="absolute -bottom-14 -right-10 w-48 h-48 rounded-full bg-white/10 pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6 md:gap-10">
                    <div class="text-center md:text-left max-w-xl space-y-4 sm:space-y-5">
                        <h2 class="playful-display font-heading text-2xl sm:text-4xl font-bold text-white leading-tight">
                            Siap Membagikan Kebahagiaan?
                        </h2>
                        <p class="text-xs sm:text-base text-white/90 font-normal">
                            Mulai gratis sekarang, upgrade ke tema Premium kapan saja.
                        </p>
                        <div class="pt-2">
                            @auth
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="btn-3d-yellow inline-block px-8 py-3.5 sm:px-10 sm:py-4 rounded-full font-bold text-sm sm:text-base cursor-pointer"
                                    style="background-color: #FDE047; color: #1E407A;"
                                >
                                    Kelola Undangan di Dashboard
                                </a>
                            @else
                                <a
                                    href="{{ route('register') }}"
                                    class="btn-3d-yellow inline-block px-8 py-3.5 sm:px-10 sm:py-4 rounded-full font-bold text-sm sm:text-base cursor-pointer"
                                    style="background-color: #FDE047; color: #1E407A;"
                                >
                                    Buat Undangan Sekarang
                                </a>
                            @endauth
                        </div>
                    </div>

                    <!-- Maskot Beranda di Sisi Kanan -->
                    <div class="reveal-init mascot-pop-stage shrink-0 relative inline-flex items-center justify-center p-2" data-mascot-msg="Yuk buat undangan impianmu! ✨">
                        <div class="mascot-pop-circle w-28 h-28 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-full pointer-events-none" style="background-color: #BFE8FF; box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.85), 0 12px 24px rgba(0, 0, 0, 0.18);"></div>
                        <img
                            src="{{ asset('images/mascots/mascot-beranda.png') }}?v=2"
                            alt="Maskot SimpulTemu Beranda"
                            class="mascot-pop-char absolute z-10 w-32 sm:w-36 lg:w-44 h-auto object-contain pointer-events-none select-none drop-shadow-[0_10px_18px_rgba(30,64,122,0.22)]"
                        >
                    </div>
                </div>
            </div>

            <!-- SLIDE 2: PEMANAH VS MONSTER (2D CHARACTER ACTION SHOOTER) -->
            <div id="mini-game-slide-2" class="hidden relative max-w-4xl mx-auto rounded-3xl p-2.5 sm:p-4 border-2 border-purple-200" style="background: linear-gradient(180deg, #F5F3FF 0%, #EDE9FE 100%); box-shadow: 0 10px 0 #DDD6FE, 0 20px 36px rgba(30, 64, 122, 0.10);">
                <!-- HUD Bar Game 2 -->
                <div class="flex flex-wrap items-center justify-between gap-1.5 sm:gap-2 px-1 sm:px-3 pb-2.5">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                        <span class="inline-flex items-center gap-1 px-2 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white text-[11px] sm:text-sm font-extrabold border border-purple-200 shadow-2xs whitespace-nowrap" style="color: #1E407A;">
                            <svg class="w-3.5 h-3.5 shrink-0 text-purple-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.4 7.4H22l-6 4.6 2.3 7.2L12 16.8 5.7 21.2 8 14l-6-4.6h7.6z"/></svg>
                            Skor: <span id="monster-score" class="text-[#FF2E3A]">0</span>
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white text-[11px] sm:text-sm font-extrabold border border-rose-200 shadow-2xs whitespace-nowrap" style="color: #1E407A;">
                            Pahlawan: <span id="monster-lives" class="inline-flex items-center gap-0.5 text-[#FF2E3A] align-middle"></span>
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white text-[11px] sm:text-sm font-extrabold border border-pink-200 shadow-2xs whitespace-nowrap" style="color: #1E407A;">
                            Putri: <span id="monster-princess-life" class="inline-flex items-center gap-0.5 text-[#EC4899] align-middle"></span>
                        </span>
                        <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full text-[11px] font-extrabold text-purple-800 bg-purple-100 border border-purple-200 whitespace-nowrap">
                            Gelombang <span id="monster-wave" class="ml-1">1</span>
                        </span>
                    </div>
                    <button type="button" id="monster-reset-btn" class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white hover:bg-slate-50 text-[11px] sm:text-xs font-bold border border-slate-200 transition cursor-pointer whitespace-nowrap" style="color: #1E407A;">
                        Reset
                    </button>
                </div>

                <!-- 2D Character vs Monster Canvas -->
                <div class="relative w-full rounded-2xl overflow-hidden bg-white/60 border border-purple-100">
                    <canvas id="monster-shooter-canvas" width="840" height="340" class="block w-full h-auto touch-none select-none cursor-crosshair"></canvas>

                    <!-- Tombol Aksi Gendong Putri (Muncul Jelas di Atas Layar Game) -->
                    <button type="button" id="monster-carry-btn" onclick="window.carryPrincessAction && window.carryPrincessAction()" class="hidden absolute bottom-3 left-1/2 -translate-x-1/2 z-10 px-5 py-2 rounded-full bg-pink-500 hover:bg-pink-600 text-white text-xs sm:text-sm font-extrabold shadow-xl animate-bounce cursor-pointer border-2 border-white whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            <span class="sm:hidden">Tekan untuk Gendong</span>
                            <span class="hidden sm:inline">Gendong Putri (Tekan E)</span>
                        </span>
                    </button>

                    <!-- Game Over Overlay Game 2 -->
                    <div id="monster-gameover-overlay" class="hidden absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-900/50 backdrop-blur-[3px] p-4 text-center">
                        <div class="bg-white rounded-3xl px-6 py-5 sm:px-8 sm:py-6 max-w-xs w-full shadow-2xl border-2 border-purple-100 space-y-3">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-purple-100 border border-purple-200 text-purple-700 flex items-center justify-center">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.4 7.4H22l-6 4.6 2.3 7.2L12 16.8 5.7 21.2 8 14l-6-4.6h7.6z"/></svg>
                            </div>
                            <h3 id="monster-go-title" class="playful-display font-heading text-lg sm:text-xl font-bold" style="color: #1E407A;">Monster Menang!</h3>
                            <p id="monster-go-desc" class="text-xs sm:text-sm font-semibold text-slate-600">Skor akhir kamu: <span class="font-extrabold text-[#FF2E3A]">0</span></p>
                            <button type="button" id="monster-play-again-btn" class="btn-3d-red w-full py-2.5 rounded-full text-white text-xs sm:text-sm font-extrabold cursor-pointer" style="background-color: #FF2E3A;">
                                Main Lagi
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Petunjuk Kontrol Keyboard (Desktop) & Tombol Jalan (Smartphone) -->
                <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 px-1">
                    <div class="hidden sm:flex items-center gap-2 text-[11px] font-semibold text-slate-600">
                        <span>Jalan: <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">W</kbd> <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">A</kbd> <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">S</kbd> <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">D</kbd> / Panah</span>
                        <span>•</span>
                        <span>Loncat: <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">Shift</kbd> / <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">J</kbd></span>
                        <span>•</span>
                        <span>Tembak: Klik / <kbd class="px-1.5 py-0.5 rounded bg-white border border-purple-200 font-mono text-[10px]">Spasi</kbd></span>
                    </div>
                    <div class="flex sm:hidden items-center justify-between gap-2 w-full px-1 py-1">
                        <!-- Kiri: Analog Bulat Jalan + Tombol Loncat -->
                        <div class="flex items-center gap-2.5 shrink-0">
                            <div id="m-move-joystick" aria-label="Analog Jalan" class="relative w-[92px] h-[92px] shrink-0 rounded-full bg-purple-100/80 border-2 border-purple-200 shadow-inner flex items-center justify-center select-none touch-none">
                                <div class="absolute inset-2 rounded-full border border-dashed border-purple-300/70 pointer-events-none"></div>
                                <div id="m-move-knob" class="w-11 h-11 rounded-full text-white flex items-center justify-center shadow-lg border-2 border-white pointer-events-none transition-transform duration-75" style="background-color: #1E407A;">
                                    <span class="text-lg leading-none font-bold">✥</span>
                                </div>
                            </div>

                            <button type="button" id="m-btn-jump" aria-label="Loncat" class="w-12 h-12 flex flex-col items-center justify-center rounded-full bg-amber-400 active:scale-90 text-[#1E407A] font-extrabold shadow-md border-2 border-white select-none touch-none">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-6 6m6-6l6 6"/></svg>
                                <span class="text-[9px] leading-tight mt-0.5">Loncat</span>
                            </button>
                        </div>

                        <!-- Kanan: Analog Bulat Logo Panah Ala Stik PS -->
                        <div id="m-aim-joystick" aria-label="Analog Bidik dan Tembak" class="relative w-[92px] h-[92px] shrink-0 rounded-full bg-purple-100/80 border-2 border-purple-200 shadow-inner flex items-center justify-center select-none touch-none">
                            <div class="absolute inset-2 rounded-full border border-dashed border-purple-300/70 pointer-events-none"></div>
                            <div id="m-aim-knob" class="w-11 h-11 rounded-full bg-[#FF2E3A] text-white flex items-center justify-center shadow-lg border-2 border-white pointer-events-none transition-transform duration-75">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.5" fill="currentColor"/><path stroke-linecap="round" d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const trainWrap = document.getElementById('featured-themes-train-wrap');
    if (!trainWrap) {
        return;
    }

    const trainCards = trainWrap.querySelectorAll('.theme-train-from-right, .theme-train-from-left');
    if (trainCards.length === 0) {
        return;
    }

    let hasArrived = false;
    const triggerTrainArrival = function() {
        if (hasArrived) {
            return;
        }
        hasArrived = true;
        trainCards.forEach(function(card) {
            card.classList.add('is-arrived');
        });
    };

    const checkInView = function() {
        if (hasArrived) {
            return;
        }
        const rect = trainWrap.getBoundingClientRect();
        const triggerPoint = window.innerHeight * 0.78;
        if (rect.top <= triggerPoint && rect.bottom >= 80) {
            triggerTrainArrival();
        }
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    triggerTrainArrival();
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '0px 0px -22% 0px',
            threshold: 0.12
        });

        observer.observe(trainWrap);
    }

    window.addEventListener('scroll', checkInView, { passive: true });
    checkInView();
});

// Efek Parallax halus pada latar belakang section Fitur
document.addEventListener('DOMContentLoaded', function() {
    const fiturSection = document.getElementById('fitur');
    const fiturBg = document.getElementById('fitur-parallax-bg');
    if (!fiturSection || !fiturBg) {
        return;
    }

    let parallaxTicking = false;
    const updateParallax = function() {
        const rect = fiturSection.getBoundingClientRect();
        const viewportH = window.innerHeight || 800;
        if (rect.bottom >= 0 && rect.top <= viewportH) {
            const centerOffset = (viewportH * 0.5) - (rect.top + rect.height * 0.5);
            const translateY = Math.max(-180, Math.min(180, centerOffset * 0.55));
            fiturBg.style.transform = `translate3d(0, ${translateY}px, 0)`;
        }
        parallaxTicking = false;
    };

    window.addEventListener('scroll', function() {
        if (!parallaxTicking) {
            parallaxTicking = true;
            requestAnimationFrame(updateParallax);
        }
    }, { passive: true });

    window.addEventListener('resize', updateParallax, { passive: true });
    updateParallax();
});

// Efek Sticky Hero Parallax & Fade (Teks + HP naik & memudar dulu sebelum masuk section Tema)
document.addEventListener('DOMContentLoaded', function() {
    const heroStage = document.getElementById('beranda-stage');
    const heroSection = document.getElementById('beranda');
    const heroBg = document.getElementById('hero-parallax-bg');
    const heroText = document.getElementById('hero-parallax-text');
    const heroPhones = document.getElementById('hero-parallax-phones');
    if (!heroStage || !heroSection || !heroBg || !heroText) {
        return;
    }

    let heroTicking = false;
    const updateHeroParallax = function() {
        const scrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
        const stageRange = heroStage.offsetHeight - heroSection.offsetHeight;

        if (stageRange > 40) {
            const progress = Math.min(1, Math.max(0, scrollY / stageRange));
            const bgShiftY = progress * 24;
            const textShiftY = -(progress * 65);
            const phonesShiftY = -(progress * 55);
            const contentOpacity = Math.max(0, 1 - (progress * 1.45));

            heroBg.style.transform = `translate3d(0, ${bgShiftY}px, 0)`;

            heroText.style.transform = `translate3d(0, ${textShiftY}px, 0)`;
            heroText.style.opacity = contentOpacity.toFixed(3);
            heroText.style.pointerEvents = contentOpacity <= 0.05 ? 'none' : '';

            if (heroPhones) {
                heroPhones.style.transform = `translate3d(0, ${phonesShiftY}px, 0)`;
                heroPhones.style.opacity = contentOpacity.toFixed(3);
                heroPhones.style.pointerEvents = contentOpacity <= 0.05 ? 'none' : '';
            }
        } else {
            heroBg.style.transform = '';
            heroText.style.transform = '';
            heroText.style.opacity = '1';
            heroText.style.pointerEvents = '';

            if (heroPhones) {
                heroPhones.style.transform = '';
                heroPhones.style.opacity = '1';
                heroPhones.style.pointerEvents = '';
            }
        }

        heroTicking = false;
    };

    window.addEventListener('scroll', function() {
        if (!heroTicking) {
            heroTicking = true;
            requestAnimationFrame(updateHeroParallax);
        }
    }, { passive: true });

    window.addEventListener('resize', updateHeroParallax, { passive: true });
    updateHeroParallax();
});

// Efek 3D Interactive Tilt + Ketebalan Real Smartphone pada Dual-Phone Mockup Beranda
(function() {
    var zone = document.getElementById('hero-parallax-phones');
    var stage = document.getElementById('hero-phones-3d-stage');
    var frontPhone = document.getElementById('hero-phone-front-3d');
    var backPhone = document.getElementById('hero-phone-back-3d');
    if (!zone || !stage || window.innerWidth < 768) {
        return;
    }

    var targetRx = 7;
    var targetRy = -18;
    var curRx = 7;
    var curRy = -18;
    var isHovering = false;
    var hoverFront = false;
    var hoverBack = false;

    if (frontPhone) {
        frontPhone.addEventListener('mouseenter', function() { hoverFront = true; }, { passive: true });
        frontPhone.addEventListener('mouseleave', function() { hoverFront = false; }, { passive: true });
    }
    if (backPhone) {
        backPhone.addEventListener('mouseenter', function() { hoverBack = true; }, { passive: true });
        backPhone.addEventListener('mouseleave', function() { hoverBack = false; }, { passive: true });
    }

    zone.addEventListener('mousemove', function(e) {
        var rect = zone.getBoundingClientRect();
        var nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        var ny = ((e.clientY - rect.top) / rect.height) * 2 - 1;
        targetRy = Math.max(-26, Math.min(26, nx * 26));
        targetRx = Math.max(-16, Math.min(16, -ny * 16));
        isHovering = true;
    }, { passive: true });

    zone.addEventListener('mouseleave', function() {
        isHovering = false;
        targetRx = 7;
        targetRy = -18;
    }, { passive: true });

    function tickPhones3D(now) {
        if (document.hidden || (window.scrollY || window.pageYOffset || 0) > 1100) {
            requestAnimationFrame(tickPhones3D);
            return;
        }
        var idleRx = isHovering ? 0 : Math.sin(now * 0.0014) * 3;
        var idleRy = isHovering ? 0 : Math.cos(now * 0.0011) * 4;
        var floatY = Math.sin(now * 0.002) * 7;

        curRx += ((targetRx + idleRx) - curRx) * 0.12;
        curRy += ((targetRy + idleRy) - curRy) * 0.12;

        stage.style.transform = 'translate3d(0, ' + floatY.toFixed(1) + 'px, 0)';

        if (frontPhone) {
            var fScale = hoverFront ? 0.78 : 0.74;
            var fLift = hoverFront ? -5 : 0;
            frontPhone.style.transform =
                'perspective(950px) translate3d(0, ' + fLift + 'px, 0) rotateX(' + curRx.toFixed(2) + 'deg) rotateY(' + curRy.toFixed(2) + 'deg) rotateZ(-6deg) scale(' + fScale + ')';
        }
        if (backPhone) {
            var bScale = hoverBack ? 0.76 : 0.72;
            var bLift = hoverBack ? -5 : 0;
            backPhone.style.transform =
                'perspective(950px) translate3d(0, ' + bLift + 'px, 0) rotateX(' + (curRx * 0.85).toFixed(2) + 'deg) rotateY(' + (curRy * 0.85).toFixed(2) + 'deg) rotateZ(5deg) scale(' + bScale + ')';
        }

        requestAnimationFrame(tickPhones3D);
    }
    requestAnimationFrame(tickPhones3D);
})();

(function() {
    const container = document.getElementById('home-hero-stars');
    if (!container) {
        return;
    }

    const starCount = 42;
    const starSvg = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0 C12.4 9.2 14.8 11.6 24 12 C14.8 12.4 12.4 14.8 12 24 C11.6 14.8 9.2 12.4 0 12 C9.2 11.6 11.6 9.2 12 0 Z"/></svg>';
    const sizeChoices = [4.5, 6, 7.5, 9, 11, 13.5, 16];
    const fragment = document.createDocumentFragment();

    for (let i = 0; i < starCount; i++) {
        const star = document.createElement('span');
        const size = sizeChoices[Math.floor(Math.random() * sizeChoices.length)] + (Math.random() * 1.2);
        const maxOpacity = 0.28 + Math.random() * 0.34;

        star.className = 'sky-star';
        star.innerHTML = starSvg;
        star.style.width = `${size.toFixed(1)}px`;
        star.style.height = `${size.toFixed(1)}px`;
        star.style.left = `${(3 + Math.random() * 94).toFixed(2)}%`;
        star.style.top = `${(5 + Math.random() * 88).toFixed(2)}%`;
        star.style.color = '#FFFFFF';
        star.style.setProperty('--star-max-opacity', maxOpacity.toFixed(2));
        star.style.animationDuration = `${(1.4 + Math.random() * 1.8).toFixed(2)}s`;
        star.style.animationDelay = `-${(Math.random() * 3.2).toFixed(2)}s`;

        fragment.appendChild(star);
    }

    container.appendChild(fragment);
})();

// Mini Game Interaktif: Panah Busur 3D Tembak Love 3D (Responsif Desktop & Smartphone)
(function() {
    var canvas = document.getElementById('cupid-bow-canvas');
    var scoreEl = document.getElementById('cupid-score');
    var timerEl = document.getElementById('cupid-timer');
    var timerBadge = document.getElementById('cupid-timer-badge');
    var comboEl = document.getElementById('cupid-combo-badge');
    var resetBtn = document.getElementById('cupid-reset-btn');
    var overlayEl = document.getElementById('cupid-gameover-overlay');
    var goEmojiEl = document.getElementById('cupid-go-emoji');
    var goTitleEl = document.getElementById('cupid-go-title');
    var goDescEl = document.getElementById('cupid-go-desc');
    var playAgainBtn = document.getElementById('cupid-play-again-btn');
    if (!canvas || !canvas.getContext) {
        return;
    }

    var ctx = canvas.getContext('2d');
    var W = 840;
    var H = 340;
    var bowX = 138;
    var bowY = 186;
    var maxPull = 88;
    var gravity = 0.27;
    var isMobileArena = false;

    function syncArenaDimensions() {
        var mobile = window.innerWidth < 640;
        isMobileArena = mobile;
        W = mobile ? 520 : 840;
        H = mobile ? 380 : 340;
        canvas.width = W;
        canvas.height = H;
        bowX = mobile ? 112 : 138;
        bowY = mobile ? 205 : 186;
        maxPull = mobile ? 76 : 88;
    }
    syncArenaDimensions();

    var isPulling = false;
    var pullX = bowX;
    var pullY = bowY;
    var score = 0;
    var combo = 0;
    var timeLeft = 30;
    var gameState = 'ready'; // 'ready' | 'playing' | 'gameover'
    var lastFrameTime = performance.now();

    var arrows = [];
    var particles = [];
    var popups = [];
    var hearts = [];
    var bombs = [];
    var wlees = [];
    var wleeImg = new Image();
    wleeImg.src = "{{ asset('images/games/wlee-target.png') }}";

    function spawnHeart(delayMs) {
        var palettes = [
            { light: '#FFA6C1', mid: '#FF3B5C', dark: '#E11D48', rim: '#BE123C' },
            { light: '#FFD1E8', mid: '#FF66A3', dark: '#EC4899', rim: '#DB2777' },
            { light: '#FFD6CE', mid: '#FF6B6B', dark: '#F43F5E', rim: '#E11D48' },
            { light: '#FBCFE8', mid: '#F472B6', dark: '#DB2777', rim: '#BE185D' }
        ];
        var minX = isMobileArena ? 275 : 465;
        var maxX = isMobileArena ? 465 : 775;
        var minY = isMobileArena ? 68 : 66;
        var maxY = isMobileArena ? 310 : 274;
        hearts.push({
            baseX: minX + Math.random() * (maxX - minX),
            baseY: minY + Math.random() * (maxY - minY),
            x: 0,
            y: 0,
            r: (isMobileArena ? 20 : 19) + Math.random() * 7,
            phase: Math.random() * Math.PI * 2,
            speed: 1.4 + Math.random() * 1.1,
            pal: palettes[Math.floor(Math.random() * palettes.length)],
            scale: delayMs ? 0 : 1,
            spawnAt: performance.now() + (delayMs || 0)
        });
    }

    function spawnBomb() {
        var minX = isMobileArena ? 270 : 440;
        var maxX = isMobileArena ? 455 : 745;
        var minY = isMobileArena ? 75 : 72;
        var maxY = isMobileArena ? 305 : 268;
        bombs.push({
            baseX: minX + Math.random() * (maxX - minX),
            baseY: minY + Math.random() * (maxY - minY),
            x: 0,
            y: 0,
            r: isMobileArena ? 18 : 17,
            phase: Math.random() * Math.PI * 2,
            speed: 1.2 + Math.random() * 0.9
        });
    }

    function spawnWlee(delayMs) {
        var minX = isMobileArena ? 275 : 460;
        var maxX = isMobileArena ? 465 : 770;
        var minY = isMobileArena ? 70 : 64;
        var maxY = isMobileArena ? 308 : 276;
        var spdX = (isMobileArena ? 2.1 : 3.2) * (Math.random() < 0.5 ? 1 : -1);
        var spdY = (isMobileArena ? 1.8 : 2.5) * (Math.random() < 0.5 ? 1 : -1);
        wlees.push({
            x: minX + Math.random() * (maxX - minX),
            y: minY + Math.random() * (maxY - minY),
            vx: spdX,
            vy: spdY,
            r: isMobileArena ? 24 : 25,
            scale: delayMs ? 0 : 1,
            spawnAt: performance.now() + (delayMs || 0)
        });
    }

    function resetTargets() {
        hearts = [];
        bombs = [];
        wlees = [];
        for (var i = 0; i < 5; i++) { spawnHeart(0); }
        for (var b = 0; b < 2; b++) { spawnBomb(); }
        spawnWlee(0);
    }
    resetTargets();

    function updateTimerUI() {
        var sec = Math.max(0, Math.ceil(timeLeft));
        if (timerEl) { timerEl.textContent = String(sec); }
        if (timerBadge) {
            if (sec <= 5 && gameState === 'playing') {
                timerBadge.style.color = '#FF2E3A';
                timerBadge.style.borderColor = '#FECDD3';
            } else {
                timerBadge.style.color = '#1E407A';
                timerBadge.style.borderColor = '#BAE6FD';
            }
        }
    }

    function triggerGameOver(reason) {
        gameState = 'gameover';
        isPulling = false;
        pullX = bowX;
        pullY = bowY;
        if (overlayEl) {
            if (reason === 'bomb') {
                if (goEmojiEl) {
                    goEmojiEl.innerHTML = '<svg class="w-8 h-8 text-[#FF2E3A]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>';
                }
                if (goTitleEl) { goTitleEl.textContent = 'Duar! Kena Bom!'; }
                if (goDescEl) { goDescEl.innerHTML = 'Kamu langsung kalah! Skor: <span class="font-extrabold text-[#FF2E3A]">' + score + '</span>'; }
            } else {
                if (goEmojiEl) {
                    goEmojiEl.innerHTML = '<svg class="w-8 h-8 text-[#1E407A]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>';
                }
                if (goTitleEl) { goTitleEl.textContent = 'Waktu Habis!'; }
                if (goDescEl) { goDescEl.innerHTML = 'Hebat! Skor akhir kamu: <span class="font-extrabold text-[#FF2E3A]">' + score + '</span>'; }
            }
            overlayEl.classList.remove('hidden');
        }
    }

    function resetGame() {
        score = 0;
        combo = 0;
        timeLeft = 30;
        gameState = 'ready';
        isPulling = false;
        pullX = bowX;
        pullY = bowY;
        arrows = [];
        particles = [];
        popups = [];
        resetTargets();
        if (scoreEl) { scoreEl.textContent = '0'; }
        if (comboEl) { comboEl.classList.add('hidden'); }
        if (overlayEl) { overlayEl.classList.add('hidden'); }
        updateTimerUI();
    }

    window.addEventListener('resize', function() {
        var prevMobile = isMobileArena;
        syncArenaDimensions();
        if (prevMobile !== isMobileArena) {
            resetTargets();
        }
        pullX = bowX;
        pullY = bowY;
    }, { passive: true });

    function getCanvasPoint(e) {
        var rect = canvas.getBoundingClientRect();
        return {
            x: ((e.clientX - rect.left) / rect.width) * W,
            y: ((e.clientY - rect.top) / rect.height) * H
        };
    }

    function clampPull(px, py) {
        var dx = px - bowX;
        var dy = py - bowY;
        if (dx > -10) { dx = -10; }
        var dist = Math.hypot(dx, dy);
        if (dist > maxPull) {
            dx = (dx / dist) * maxPull;
            dy = (dy / dist) * maxPull;
        }
        return { x: bowX + dx, y: bowY + dy };
    }

    function getLaunchVelocity(px, py) {
        var dx = bowX - px;
        var dy = bowY - py;
        var power = isMobileArena ? 0.215 : 0.235;
        return { vx: dx * power, vy: dy * power };
    }

    canvas.addEventListener('pointerdown', function(e) {
        if (gameState === 'gameover') { return; }
        var pt = getCanvasPoint(e);
        if (Math.hypot(pt.x - bowX, pt.y - bowY) < (isMobileArena ? 150 : 130)) {
            if (gameState === 'ready') {
                gameState = 'playing';
                lastFrameTime = performance.now();
            }
            isPulling = true;
            var clamped = clampPull(pt.x, pt.y);
            pullX = clamped.x;
            pullY = clamped.y;
            canvas.setPointerCapture(e.pointerId);
        }
    });

    canvas.addEventListener('pointermove', function(e) {
        if (!isPulling) { return; }
        var pt = getCanvasPoint(e);
        var clamped = clampPull(pt.x, pt.y);
        pullX = clamped.x;
        pullY = clamped.y;
    });

    function releaseArrow() {
        if (!isPulling) { return; }
        isPulling = false;
        var pullDist = Math.hypot(bowX - pullX, bowY - pullY);
        if (pullDist > 16) {
            var vel = getLaunchVelocity(pullX, pullY);
            arrows.push({
                x: bowX + 10,
                y: bowY,
                vx: vel.vx,
                vy: vel.vy,
                hit: false
            });
        }
        pullX = bowX;
        pullY = bowY;
    }

    canvas.addEventListener('pointerup', releaseArrow);
    canvas.addEventListener('pointercancel', function() {
        isPulling = false;
        pullX = bowX;
        pullY = bowY;
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', resetGame);
    }
    if (playAgainBtn) {
        playAgainBtn.addEventListener('click', resetGame);
    }

    function traceHeartPath(s) {
        ctx.beginPath();
        ctx.moveTo(0, 8 * s);
        ctx.bezierCurveTo(-15 * s, -2 * s, -24 * s, -14 * s, -13 * s, -22 * s);
        ctx.bezierCurveTo(-5 * s, -27 * s, 0, -18 * s, 0, -14 * s);
        ctx.bezierCurveTo(0, -18 * s, 5 * s, -27 * s, 13 * s, -22 * s);
        ctx.bezierCurveTo(24 * s, -14 * s, 15 * s, -2 * s, 0, 8 * s);
        ctx.closePath();
    }

    // Gambar Love 3D dengan ketebalan, gradasi cahaya & kilau glossy
    function drawHeart3D(x, y, size, pal, tiltX) {
        ctx.save();
        ctx.translate(x, y);
        ctx.scale(tiltX, 1);
        var s = size * 0.056;

        // Bayangan lembut di bawah
        ctx.save();
        ctx.translate(3, 8);
        traceHeartPath(s);
        ctx.fillStyle = 'rgba(15, 23, 42, 0.14)';
        ctx.fill();
        ctx.restore();

        // Lapisan ketebalan 3D di belakang
        for (var d = 3; d >= 1; d--) {
            ctx.save();
            ctx.translate(d * 0.95, d * 0.85);
            traceHeartPath(s);
            ctx.fillStyle = d === 3 ? pal.rim : pal.dark;
            ctx.fill();
            ctx.restore();
        }

        // Permukaan depan dengan gradasi 3D cerah & lembut
        traceHeartPath(s);
        var grad = ctx.createRadialGradient(-5 * s, -14 * s, 2 * s, 0, -6 * s, 23 * s);
        grad.addColorStop(0, pal.light);
        grad.addColorStop(0.55, pal.mid);
        grad.addColorStop(1, pal.dark);
        ctx.fillStyle = grad;
        ctx.fill();

        ctx.lineWidth = 1.5;
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.78)';
        ctx.stroke();

        // Kilau glossy di sisi kiri atas
        ctx.fillStyle = 'rgba(255, 255, 255, 0.55)';
        ctx.beginPath();
        ctx.ellipse(-6.5 * s, -13.5 * s, 3.6 * s, 2.0 * s, -0.5, 0, Math.PI * 2);
        ctx.fill();

        ctx.restore();
    }

    // Gambar Anak Panah Cinta 3D (batang emas, bulu sayap pink-putih, mata panah hati 3D)
    function drawArrow3D(x, y, angle) {
        ctx.save();
        ctx.translate(x, y);
        ctx.rotate(angle);

        // Bayangan tipis di bawah anak panah
        ctx.strokeStyle = 'rgba(15, 23, 42, 0.14)';
        ctx.lineWidth = 4.5;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.moveTo(-36, 4);
        ctx.lineTo(18, 4);
        ctx.stroke();

        // Batang emas metalik bergradasi 3D
        var shaftGrad = ctx.createLinearGradient(0, -2.5, 0, 2.5);
        shaftGrad.addColorStop(0, '#FEF08A');
        shaftGrad.addColorStop(0.5, '#F59E0B');
        shaftGrad.addColorStop(1, '#92400E');
        ctx.strokeStyle = shaftGrad;
        ctx.lineWidth = 4.2;
        ctx.beginPath();
        ctx.moveTo(-37, 0);
        ctx.lineTo(18, 0);
        ctx.stroke();

        // Bulu sayap cinta (pink & putih) di ekor
        ctx.fillStyle = '#F43F5E';
        ctx.beginPath();
        ctx.moveTo(-25, 0);
        ctx.quadraticCurveTo(-35, -11, -43, -7);
        ctx.lineTo(-36, 0);
        ctx.lineTo(-43, 7);
        ctx.quadraticCurveTo(-35, 11, -25, 0);
        ctx.closePath();
        ctx.fill();

        ctx.fillStyle = '#FFE4E6';
        ctx.beginPath();
        ctx.moveTo(-27, 0);
        ctx.quadraticCurveTo(-34, -7, -39, -4);
        ctx.lineTo(-34, 0);
        ctx.lineTo(-39, 4);
        ctx.quadraticCurveTo(-34, 7, -27, 0);
        ctx.closePath();
        ctx.fill();

        // Mata panah berbentuk Hati 3D Glossy
        ctx.save();
        ctx.translate(22, 0);
        ctx.rotate(Math.PI / 2);
        var hs = 0.54;
        ctx.save();
        ctx.translate(1.5, 1.5);
        traceHeartPath(hs);
        ctx.fillStyle = '#881337';
        ctx.fill();
        ctx.restore();

        traceHeartPath(hs);
        var tipGrad = ctx.createRadialGradient(-4 * hs, -13 * hs, 2 * hs, 0, -6 * hs, 20 * hs);
        tipGrad.addColorStop(0, '#FDA4AF');
        tipGrad.addColorStop(0.45, '#FF2E3A');
        tipGrad.addColorStop(1, '#BE123C');
        ctx.fillStyle = tipGrad;
        ctx.fill();
        ctx.lineWidth = 1.1;
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.75)';
        ctx.stroke();

        ctx.fillStyle = 'rgba(255, 255, 255, 0.6)';
        ctx.beginPath();
        ctx.ellipse(-5 * hs, -13 * hs, 3.2 * hs, 1.8 * hs, -0.4, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        ctx.restore();
    }

    // Gambar Bom 3D glossy dengan sumbu & percikan api
    function drawBomb3D(x, y, r, t) {
        ctx.save();
        ctx.translate(x, y);

        // Bayangan lembut
        ctx.fillStyle = 'rgba(15, 23, 42, 0.18)';
        ctx.beginPath();
        ctx.arc(3, 6, r, 0, Math.PI * 2);
        ctx.fill();

        // Bola bom 3D gelap bergradasi
        var bGrad = ctx.createRadialGradient(-r * 0.35, -r * 0.35, r * 0.12, 0, 0, r);
        bGrad.addColorStop(0, '#64748B');
        bGrad.addColorStop(0.45, '#1E293B');
        bGrad.addColorStop(1, '#020617');
        ctx.fillStyle = bGrad;
        ctx.beginPath();
        ctx.arc(0, 0, r, 0, Math.PI * 2);
        ctx.fill();
        ctx.lineWidth = 1.5;
        ctx.strokeStyle = '#334155';
        ctx.stroke();

        // Kilau glossy
        ctx.fillStyle = 'rgba(255, 255, 255, 0.35)';
        ctx.beginPath();
        ctx.ellipse(-r * 0.35, -r * 0.35, r * 0.28, r * 0.16, -0.6, 0, Math.PI * 2);
        ctx.fill();

        // Tutup sumbu metalik di atas
        ctx.fillStyle = '#475569';
        ctx.fillRect(-4, -r - 4, 8, 6);

        // Sumbu melengkung & percikan api berkedip
        ctx.strokeStyle = '#D97706';
        ctx.lineWidth = 2.4;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.moveTo(0, -r - 4);
        ctx.quadraticCurveTo(6, -r - 12, 11, -r - 9);
        ctx.stroke();

        var sparkR = 3.5 + Math.sin(t * 18) * 1.4;
        ctx.fillStyle = '#FACC15';
        ctx.beginPath();
        ctx.arc(11, -r - 9, sparkR, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#FF2E3A';
        ctx.beginPath();
        ctx.arc(11, -r - 9, sparkR * 0.55, 0, Math.PI * 2);
        ctx.fill();

        ctx.restore();
    }

    function renderLoop(now) {
        if (document.hidden || window.activeMiniGameSlide === 2) {
            lastFrameTime = now;
            requestAnimationFrame(renderLoop);
            return;
        }
        var dt = Math.min(0.1, (now - lastFrameTime) / 1000);
        lastFrameTime = now;
        var t = now * 0.001;

        if (gameState === 'playing') {
            timeLeft -= dt;
            if (timeLeft <= 0) {
                timeLeft = 0;
                updateTimerUI();
                triggerGameOver('time');
            } else {
                updateTimerUI();
            }
        }

        ctx.clearRect(0, 0, W, H);

        // Latar Langit Pastel Cerah + Matahari Lembut + Awan Melayang + Bukit Pastel
        var skyGrad = ctx.createLinearGradient(0, 0, 0, H);
        skyGrad.addColorStop(0, '#CFEAFF');
        skyGrad.addColorStop(0.58, '#EAF6FF');
        skyGrad.addColorStop(1, '#FFF2F6');
        ctx.fillStyle = skyGrad;
        ctx.fillRect(0, 0, W, H);

        // Lingkaran matahari pastel hangat di kanan atas
        var sunX = W * 0.78;
        var sunY = H * 0.22;
        var sunGlow = ctx.createRadialGradient(sunX, sunY, 8, sunX, sunY, 78);
        sunGlow.addColorStop(0, 'rgba(254, 240, 138, 0.75)');
        sunGlow.addColorStop(0.5, 'rgba(254, 240, 138, 0.22)');
        sunGlow.addColorStop(1, 'rgba(254, 240, 138, 0)');
        ctx.fillStyle = sunGlow;
        ctx.beginPath();
        ctx.arc(sunX, sunY, 78, 0, Math.PI * 2);
        ctx.fill();

        // Bintang kecil berkedip di langit atas
        var skyStars = [
            { x: 0.14, y: 0.16, r: 2.5, p: 0.4 },
            { x: 0.34, y: 0.11, r: 2.0, p: 1.7 },
            { x: 0.56, y: 0.19, r: 2.6, p: 2.9 },
            { x: 0.90, y: 0.14, r: 2.2, p: 4.1 }
        ];
        for (var si = 0; si < skyStars.length; si++) {
            var st = skyStars[si];
            ctx.fillStyle = 'rgba(255, 255, 255, ' + (0.45 + 0.4 * Math.sin(t * 2.6 + st.p)).toFixed(2) + ')';
            ctx.beginPath();
            ctx.arc(W * st.x, H * st.y, st.r, 0, Math.PI * 2);
            ctx.fill();
        }

        // Awan putih lembut melayang pelan
        function drawFluffyCloud(cx, cy, sc) {
            ctx.save();
            ctx.translate(cx, cy);
            ctx.scale(sc, sc);
            ctx.fillStyle = 'rgba(255, 255, 255, 0.78)';
            ctx.beginPath();
            ctx.arc(-22, 4, 15, 0, Math.PI * 2);
            ctx.arc(0, -4, 21, 0, Math.PI * 2);
            ctx.arc(24, 4, 16, 0, Math.PI * 2);
            ctx.arc(4, 9, 17, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }
        var c1x = ((t * 10) % (W + 140)) - 70;
        var c2x = ((t * 6.5 + W * 0.55) % (W + 160)) - 80;
        drawFluffyCloud(c1x, H * 0.20, isMobileArena ? 0.75 : 0.95);
        drawFluffyCloud(c2x, H * 0.34, isMobileArena ? 0.60 : 0.80);

        // Pegunungan pastel berlapis yang lebih tegas & jelas
        var mtnGrad = ctx.createLinearGradient(0, H * 0.56, 0, H);
        mtnGrad.addColorStop(0, '#93C5FD');
        mtnGrad.addColorStop(1, '#DBEAFE');
        ctx.fillStyle = mtnGrad;
        ctx.beginPath();
        ctx.moveTo(0, H);
        ctx.lineTo(0, H * 0.74);
        ctx.quadraticCurveTo(W * 0.14, H * 0.58, W * 0.28, H * 0.72);
        ctx.quadraticCurveTo(W * 0.44, H * 0.54, W * 0.62, H * 0.73);
        ctx.quadraticCurveTo(W * 0.80, H * 0.57, W, H * 0.71);
        ctx.lineTo(W, H);
        ctx.closePath();
        ctx.fill();

        // Bukit tengah hijau mint pastel
        var hillGrad1 = ctx.createLinearGradient(0, H * 0.72, 0, H);
        hillGrad1.addColorStop(0, '#6EE7B7');
        hillGrad1.addColorStop(1, '#A7F3D0');
        ctx.fillStyle = hillGrad1;
        ctx.beginPath();
        ctx.moveTo(0, H);
        ctx.lineTo(0, H * 0.80);
        ctx.quadraticCurveTo(W * 0.26, H * 0.69, W * 0.55, H * 0.81);
        ctx.quadraticCurveTo(W * 0.82, H * 0.90, W, H * 0.77);
        ctx.lineTo(W, H);
        ctx.closePath();
        ctx.fill();

        // Bukit depan hijau segar
        var hillGrad2 = ctx.createLinearGradient(0, H * 0.82, 0, H);
        hillGrad2.addColorStop(0, '#34D399');
        hillGrad2.addColorStop(1, '#6EE7B7');
        ctx.fillStyle = hillGrad2;
        ctx.beginPath();
        ctx.moveTo(0, H);
        ctx.lineTo(0, H * 0.87);
        ctx.quadraticCurveTo(W * 0.32, H * 0.94, W * 0.64, H * 0.84);
        ctx.quadraticCurveTo(W * 0.86, H * 0.78, W, H * 0.88);
        ctx.lineTo(W, H);
        ctx.closePath();
        ctx.fill();

        // Update & gambar target love 3D
        for (var i = hearts.length - 1; i >= 0; i--) {
            var h = hearts[i];
            if (now < h.spawnAt) { continue; }
            h.scale += (1 - h.scale) * 0.12;
            h.x = h.baseX + Math.sin(t * h.speed + h.phase) * (isMobileArena ? 9 : 14);
            h.y = h.baseY + Math.cos(t * (h.speed * 0.9) + h.phase) * (isMobileArena ? 12 : 16);
            var tiltX = 0.88 + 0.12 * Math.cos(t * 2.2 + h.phase);

            ctx.save();
            ctx.translate(h.x, h.y);
            ctx.scale(h.scale, h.scale);
            drawHeart3D(0, 6, h.r, h.pal, tiltX);
            ctx.restore();
        }

        // Update & gambar bom 3D
        for (var bi = 0; bi < bombs.length; bi++) {
            var bm = bombs[bi];
            bm.x = bm.baseX + Math.cos(t * bm.speed + bm.phase) * (isMobileArena ? 10 : 16);
            bm.y = bm.baseY + Math.sin(t * (bm.speed * 1.1) + bm.phase) * (isMobileArena ? 12 : 18);
            drawBomb3D(bm.x, bm.y, bm.r, t);
        }

        // Update & gambar target spesial "Wlee!" yang bergerak cepat
        var wMinX = isMobileArena ? 255 : 430;
        var wMaxX = W - 36;
        var wMinY = 44;
        var wMaxY = H - 44;
        for (var wi = wlees.length - 1; wi >= 0; wi--) {
            var wl = wlees[wi];
            if (now < wl.spawnAt) { continue; }
            wl.scale += (1 - wl.scale) * 0.14;
            wl.x += wl.vx;
            wl.y += wl.vy;
            if (wl.x < wMinX) { wl.x = wMinX; wl.vx = Math.abs(wl.vx); }
            if (wl.x > wMaxX) { wl.x = wMaxX; wl.vx = -Math.abs(wl.vx); }
            if (wl.y < wMinY) { wl.y = wMinY; wl.vy = Math.abs(wl.vy); }
            if (wl.y > wMaxY) { wl.y = wMaxY; wl.vy = -Math.abs(wl.vy); }

            ctx.save();
            ctx.translate(wl.x, wl.y);
            ctx.rotate(Math.sin(t * 7) * 0.14);
            ctx.scale(wl.scale, wl.scale);
            // Bayangan lembut
            ctx.fillStyle = 'rgba(15, 23, 42, 0.14)';
            ctx.beginPath();
            ctx.ellipse(2, wl.r * 0.85, wl.r * 0.72, wl.r * 0.25, 0, 0, Math.PI * 2);
            ctx.fill();
            if (wleeImg.complete && wleeImg.naturalWidth > 0) {
                var sz = wl.r * 2.1;
                ctx.drawImage(wleeImg, -sz / 2, -sz / 2, sz, sz);
            }
            ctx.restore();

            // Gelembung pop-up "Wlee! 😜" yang muncul mengikuti karakter saat berlari
            var bubblePulse = 0.94 + 0.08 * Math.sin(t * 9);
            ctx.save();
            ctx.translate(wl.x, wl.y - wl.r - 16);
            ctx.scale(wl.scale * bubblePulse, wl.scale * bubblePulse);
            ctx.font = 'bold 12px sans-serif';
            var bText = 'Wlee! 😜';
            var btw = ctx.measureText(bText).width;
            var bpw = btw + 16;
            var bph = 22;
            ctx.fillStyle = '#FFFFFF';
            ctx.strokeStyle = '#F59E0B';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.roundRect(-bpw / 2, -bph / 2, bpw, bph, 11);
            ctx.fill();
            ctx.stroke();
            // Ekor kecil gelembung di bawah
            ctx.fillStyle = '#FFFFFF';
            ctx.beginPath();
            ctx.moveTo(-4, bph / 2 - 1);
            ctx.lineTo(0, bph / 2 + 5);
            ctx.lineTo(4, bph / 2 - 1);
            ctx.closePath();
            ctx.fill();
            ctx.fillStyle = '#1E407A';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(bText, 0, 1);
            ctx.restore();
        }

        // Hitung sudut busur & garis lengkung bidik
        var aimAngle = isPulling ? Math.atan2(bowY - pullY, bowX - pullX) : -0.22;
        var stringX = isPulling ? pullX : bowX - 10;
        var stringY = isPulling ? pullY : bowY;

        // Gambar garis lengkung putus-putus saat menarik busur
        if (isPulling && Math.hypot(bowX - pullX, bowY - pullY) > 15) {
            var pred = getLaunchVelocity(pullX, pullY);
            var px = bowX + 10;
            var py = bowY;
            var pvx = pred.vx;
            var pvy = pred.vy;
            for (var step = 0; step < 30; step++) {
                px += pvx;
                py += pvy;
                pvy += gravity;
                if (step % 2 === 0 && px < W - 10 && py < H - 10) {
                    var alpha = Math.max(0.14, 0.82 - step * 0.022);
                    ctx.fillStyle = 'rgba(30, 64, 122, ' + alpha.toFixed(2) + ')';
                    ctx.beginPath();
                    ctx.arc(px, py, 3.2 - step * 0.05, 0, Math.PI * 2);
                    ctx.fill();
                }
            }
        } else if (!isPulling && arrows.length === 0) {
            ctx.fillStyle = 'rgba(30, 64, 122, 0.58)';
            ctx.font = 'bold 13px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('Tarik busur!', bowX - 54, bowY - 22);
        }

        // Busur Cinta Recurve 3D (ikut berputar sesuai arah bidik!)
        var pullDist = isPulling ? Math.hypot(bowX - pullX, bowY - pullY) : 10;
        var localPullX = -pullDist;

        ctx.save();
        ctx.translate(bowX, bowY);
        ctx.rotate(aimAngle);

        // Tali busur elastis
        ctx.strokeStyle = '#1E407A';
        ctx.lineWidth = 2.4;
        ctx.beginPath();
        ctx.moveTo(-14, -64);
        ctx.lineTo(localPullX, 0);
        ctx.lineTo(-14, 64);
        ctx.stroke();

        // Bayangan lembut busur
        ctx.lineCap = 'round';
        ctx.strokeStyle = 'rgba(15, 23, 42, 0.14)';
        ctx.lineWidth = 9;
        ctx.beginPath();
        ctx.moveTo(-12, -61);
        ctx.bezierCurveTo(6, -63, 24, -36, 18, 3);
        ctx.bezierCurveTo(24, 42, 6, 69, -12, 67);
        ctx.stroke();

        // Kedalaman 3D gelap
        ctx.strokeStyle = '#881337';
        ctx.lineWidth = 8.5;
        ctx.beginPath();
        ctx.moveTo(-14, -64);
        ctx.bezierCurveTo(4, -66, 22, -39, 16, 0);
        ctx.bezierCurveTo(22, 39, 4, 66, -14, 64);
        ctx.stroke();

        // Permukaan utama busur rose-pink bergradasi 3D
        var bowGrad = ctx.createLinearGradient(-16, -64, 24, 64);
        bowGrad.addColorStop(0, '#FDA4AF');
        bowGrad.addColorStop(0.35, '#FF2E3A');
        bowGrad.addColorStop(0.7, '#F43F5E');
        bowGrad.addColorStop(1, '#BE123C');
        ctx.strokeStyle = bowGrad;
        ctx.lineWidth = 6.2;
        ctx.beginPath();
        ctx.moveTo(-15, -65);
        ctx.bezierCurveTo(3, -67, 21, -40, 15, -1);
        ctx.bezierCurveTo(21, 38, 3, 65, -15, 63);
        ctx.stroke();

        // Garis kilau emas & putih pada lekukan busur
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.55)';
        ctx.lineWidth = 1.8;
        ctx.beginPath();
        ctx.moveTo(-11, -59);
        ctx.bezierCurveTo(3, -58, 17, -34, 13, -6);
        ctx.stroke();

        // Ujung emas berlekuk (atas & bawah)
        ctx.fillStyle = '#FACC15';
        ctx.strokeStyle = '#B45309';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.arc(-15, -65, 4.8, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(-15, 63, 4.8, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();

        // Emblem hati emas-merah di tengah grip busur
        ctx.save();
        ctx.translate(16, -1);
        ctx.rotate(Math.PI / 2);
        traceHeartPath(0.42);
        ctx.fillStyle = '#FACC15';
        ctx.fill();
        ctx.lineWidth = 1.4;
        ctx.strokeStyle = '#B45309';
        ctx.stroke();
        ctx.restore();

        // Anak panah cinta 3D di atas busur
        drawArrow3D(localPullX + 34, 0, 0);
        ctx.restore();

        // Update & gambar anak panah terbang
        for (var a = arrows.length - 1; a >= 0; a--) {
            var ar = arrows[a];
            ar.x += ar.vx;
            ar.y += ar.vy;
            ar.vy += gravity;
            var angle = Math.atan2(ar.vy, ar.vx);
            drawArrow3D(ar.x, ar.y, angle);

            var tipX = ar.x + Math.cos(angle) * 25;
            var tipY = ar.y + Math.sin(angle) * 25;

            // Cek kena bom -> langsung kalah!
            for (var bi2 = 0; bi2 < bombs.length; bi2++) {
                var bomb = bombs[bi2];
                if (gameState === 'playing' && Math.hypot(tipX - bomb.x, tipY - bomb.y) < bomb.r + 8) {
                    for (var ep = 0; ep < 22; ep++) {
                        var eAng = (ep / 22) * Math.PI * 2;
                        var eSpd = 2.5 + Math.random() * 4.5;
                        particles.push({
                            x: bomb.x,
                            y: bomb.y,
                            vx: Math.cos(eAng) * eSpd,
                            vy: Math.sin(eAng) * eSpd,
                            color: ep % 3 === 0 ? '#1E293B' : (ep % 2 === 0 ? '#FF2E3A' : '#FACC15'),
                            size: 5 + Math.random() * 4,
                            life: 1
                        });
                    }
                    ar.hit = true;
                    triggerGameOver('bomb');
                    break;
                }
            }
            if (ar.hit) {
                arrows.splice(a, 1);
                continue;
            }

            // Cek kena target cepat "Wlee!" -> bonus +3 & pop-up "Wlee! 😜"
            for (var wi2 = wlees.length - 1; wi2 >= 0; wi2--) {
                var wt = wlees[wi2];
                if (now < wt.spawnAt) { continue; }
                if (Math.hypot(tipX - wt.x, tipY - wt.y) < wt.r + (isMobileArena ? 16 : 12)) {
                    combo += 1;
                    score += 3;
                    if (scoreEl) { scoreEl.textContent = String(score); }
                    if (comboEl) {
                        if (combo >= 2) {
                            comboEl.textContent = 'Combo x' + combo + '!';
                            comboEl.classList.remove('hidden');
                        } else {
                            comboEl.classList.add('hidden');
                        }
                    }

                    popups.push({ x: wt.x, y: wt.y - 18, text: 'Kena! +3', isPill: true, life: 1.15 });
                    for (var wp = 0; wp < 16; wp++) {
                        var wang = (wp / 16) * Math.PI * 2 + Math.random() * 0.3;
                        var wspd = 2.5 + Math.random() * 4;
                        particles.push({
                            x: wt.x,
                            y: wt.y,
                            vx: Math.cos(wang) * wspd,
                            vy: Math.sin(wang) * wspd,
                            color: wp % 2 === 0 ? '#FACC15' : '#FB7185',
                            size: 4.5 + Math.random() * 3,
                            life: 1
                        });
                    }

                    wlees.splice(wi2, 1);
                    spawnWlee(900);
                    ar.hit = true;
                    break;
                }
            }
            if (ar.hit) {
                arrows.splice(a, 1);
                continue;
            }

            for (var hi = hearts.length - 1; hi >= 0; hi--) {
                var target = hearts[hi];
                if (now < target.spawnAt) { continue; }
                if (Math.hypot(tipX - target.x, tipY - target.y) < target.r + (isMobileArena ? 16 : 12)) {
                    combo += 1;
                    var pts = combo >= 3 ? 2 : 1;
                    score += pts;
                    if (scoreEl) { scoreEl.textContent = String(score); }
                    if (comboEl) {
                        if (combo >= 2) {
                            comboEl.textContent = 'Combo x' + combo + '!';
                            comboEl.classList.remove('hidden');
                        } else {
                            comboEl.classList.add('hidden');
                        }
                    }

                    popups.push({ x: target.x, y: target.y - 12, text: '+' + pts, life: 1 });
                    for (var p = 0; p < 12; p++) {
                        var ang = (p / 12) * Math.PI * 2 + Math.random() * 0.4;
                        var spd = 2 + Math.random() * 3.5;
                        particles.push({
                            x: target.x,
                            y: target.y,
                            vx: Math.cos(ang) * spd,
                            vy: Math.sin(ang) * spd,
                            color: p % 2 === 0 ? target.pal.mid : '#FACC15',
                            size: 4 + Math.random() * 3,
                            life: 1
                        });
                    }

                    hearts.splice(hi, 1);
                    spawnHeart(650);
                    ar.hit = true;
                    break;
                }
            }

            if (ar.hit || ar.x > W + 50 || ar.y > H + 50 || ar.y < -80) {
                if (!ar.hit && ar.x > W + 40) {
                    combo = 0;
                    if (comboEl) { comboEl.classList.add('hidden'); }
                }
                arrows.splice(a, 1);
            }
        }

        // Update partikel letupan
        for (var pi = particles.length - 1; pi >= 0; pi--) {
            var pt = particles[pi];
            pt.x += pt.vx;
            pt.y += pt.vy;
            pt.vy += 0.08;
            pt.life -= 0.03;
            if (pt.life <= 0) {
                particles.splice(pi, 1);
                continue;
            }
            ctx.globalAlpha = pt.life;
            ctx.fillStyle = pt.color;
            ctx.beginPath();
            ctx.arc(pt.x, pt.y, pt.size, 0, Math.PI * 2);
            ctx.fill();
            ctx.globalAlpha = 1;
        }

        // Teks +1 & pop-up "Wlee! 😜" melayang
        for (var ti = popups.length - 1; ti >= 0; ti--) {
            var pop = popups[ti];
            pop.y -= pop.isPill ? 0.85 : 1.1;
            pop.life -= pop.isPill ? 0.018 : 0.025;
            if (pop.life <= 0) {
                popups.splice(ti, 1);
                continue;
            }
            ctx.save();
            ctx.globalAlpha = Math.min(1, pop.life);
            if (pop.isPill) {
                ctx.font = 'bold 14px sans-serif';
                var tw = ctx.measureText(pop.text).width;
                var pw = tw + 22;
                var ph = 28;
                var px0 = Math.max(10, Math.min(W - pw - 10, pop.x - pw / 2));
                var py0 = pop.y - ph / 2;
                ctx.fillStyle = '#FFFFFF';
                ctx.strokeStyle = '#F59E0B';
                ctx.lineWidth = 2.2;
                ctx.beginPath();
                ctx.roundRect(px0, py0, pw, ph, 14);
                ctx.fill();
                ctx.stroke();
                ctx.fillStyle = '#1E407A';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(pop.text, px0 + pw / 2, py0 + ph / 2 + 1);
            } else {
                ctx.fillStyle = '#FF2E3A';
                ctx.font = 'bold 18px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(pop.text, pop.x, pop.y);
            }
            ctx.restore();
        }

        requestAnimationFrame(renderLoop);
    }

    requestAnimationFrame(renderLoop);
})();

// Switcher 2 Slide Mini Game (Pemanah vs Monster 2D sebagai default, Panah Hati di kanan)
window.activeMiniGameSlide = 2;
window.switchMiniGameSlide = function(slideNum) {
    window.activeMiniGameSlide = slideNum;
    var s1 = document.getElementById('mini-game-slide-1');
    var s2 = document.getElementById('mini-game-slide-2');
    var t1 = document.getElementById('mg-tab-1');
    var t2 = document.getElementById('mg-tab-2');
    var prefixEl = document.getElementById('mini-game-title-prefix');
    var accentEl = document.getElementById('mini-game-title-accent');
    var subEl = document.getElementById('mini-game-subtitle');

    var activeTab = 'px-4 py-1.5 rounded-full text-xs sm:text-sm font-extrabold bg-[#FF2E3A] text-white shadow-xs transition cursor-pointer';
    var inactiveTab = 'px-4 py-1.5 rounded-full text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer';

    if (slideNum === 2) {
        if (s1) s1.classList.add('hidden');
        if (s2) s2.classList.remove('hidden');
        if (t1) t1.className = inactiveTab;
        if (t2) t2.className = activeTab;
        if (prefixEl) prefixEl.textContent = 'Lindungi';
        if (accentEl && accentEl.firstChild) accentEl.firstChild.textContent = 'Putri ';
        if (subEl) subEl.textContent = 'Kawal & lindungi Tuan Putri dari serangan monster di sepanjang perjalanan hingga hari pernikahan!';
        if (typeof window.startMonsterGameIfReady === 'function') window.startMonsterGameIfReady();
    } else {
        if (s2) s2.classList.add('hidden');
        if (s1) s1.classList.remove('hidden');
        if (t2) t2.className = inactiveTab;
        if (t1) t1.className = activeTab;
        if (prefixEl) prefixEl.textContent = 'Panah';
        if (accentEl && accentEl.firstChild) accentEl.firstChild.textContent = 'Hati ';
        if (subEl) subEl.textContent = 'Tarik anak panahnya ke belakang, arahkan garis lengkungnya, tembak love sebanyak-banyaknya dalam 30 detik. Hati-hati jangan kena bom!';
    }
};

// Mini Game 2: Game 2D Karakter Pemanah vs Monster
(function() {
    var canvas = document.getElementById('monster-shooter-canvas');
    var scoreEl = document.getElementById('monster-score');
    var livesEl = document.getElementById('monster-lives');
    var princessLifeEl = document.getElementById('monster-princess-life');
    var waveEl = document.getElementById('monster-wave');
    var resetBtn = document.getElementById('monster-reset-btn');
    var overlayEl = document.getElementById('monster-gameover-overlay');
    var goTitleEl = document.getElementById('monster-go-title');
    var goDescEl = document.getElementById('monster-go-desc');
    var playAgainBtn = document.getElementById('monster-play-again-btn');
    if (!canvas || !canvas.getContext) return;

    var ctx = canvas.getContext('2d');
    var W = 840;
    var H = 340;
    var isMobile = false;

    function syncSize() {
        isMobile = window.innerWidth < 640;
        W = isMobile ? 520 : 840;
        H = isMobile ? 380 : 340;
        canvas.width = W;
        canvas.height = H;
    }
    syncSize();

    function getGrassMinY() { return H * 0.76 - 10; }
    function getGrassMaxY() { return H - 36; }

    var player = { x: 110, y: H * 0.82, targetY: H * 0.82, jumpZ: 0, jumpVz: 0, aimX: 420, aimY: H * 0.55, hurtTimer: 0, isWalking: false };
    var princess = { x: 64, y: H * 0.82, jumpZ: 0, life: 1 };
    var keys = { up: false, down: false, left: false, right: false, shoot: false, aimUp: false, aimDown: false };
    var cameraX = 0;
    var isFiring = false;
    var lastShotAt = 0;
    var score = 0;
    var lives = 3;
    var wave = 1;
    var gameOver = false;
    var spawnTimer = 0;
    var chatTimer = 0;
    var idleTimer = 0;
    var comboKills = 0;
    var missCount = 0;
    var shotCount = 0;
    var totalKills = 0;
    var holdingHands = false;
    var sulkingActive = false;
    var awaitingCarry = false;
    var princessCarried = false;
    var carryDone = false;
    var cutsceneActive = false;
    var cutsceneTimer = 0;
    var journeyTime = 0;
    var carryBtn = document.getElementById('monster-carry-btn');
    var blushTimer = 0;
    var hatArrowTimer = 0;
    var pokeTimer = 0;
    var nextPokeAt = 16;
    var sandalCooldown = 4;
    var waveQuipShown = {};
    var reactiveQueue = [];
    var activeReactive = null;
    var lastReactiveAt = -20;
    var sandals = [];

    var randomBanters = [
        ['Nanti nikahannya ada bakso ngga? 🍜', 'Ada! Kalo kita selamat dari slime ini! 😅'],
        ['Enak banget digendong gini, ga capek~ 😌', 'Iyaa, yang capek sekarang kakiku nih 😭'],
        ['Nanti souvenir nikahannya apa dong? 🎁', 'Slime ijo dikemas pake pita lucu gimana? 🟢🎀'],
        ['Kamu ganteng banget pas lagi memanah~ 😍', 'Waduh jangan digombalin, panahku meleset! 😳'],
        ['Kalo aku jadi slime, masih sayang ngga? 🥺', 'Sayang, asal jangan nyenggol nyawaku aja 😭']
    ];
    var lastBanterCycle = -1;
    var activeBanterIdx = 0;
    var lastTime = performance.now();

    var arrows = [];
    var monsters = [];
    var particles = [];
    var popups = [];
    var arrowUpgrades = [];
    var arrowLevel = 1;
    var upgradeSpawnTimer = 10;
    var lifePickups = [];
    var lifeSpawnTimer = 14;

    function pushReactiveChat(lines) {
        if (reactiveQueue.length >= 2) return;
        for (var i = 0; i < lines.length; i++) {
            reactiveQueue.push({ speaker: lines[i].speaker, text: lines[i].text, color: lines[i].color, dur: lines[i].dur || 3.2, praise: !!lines[i].praise });
        }
    }

    function updateHud() {
        var heartFullSvg = '<svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>';
        var heartOffSvg = '<svg class="w-3.5 h-3.5 shrink-0 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>';
        var crownSvg = '<svg class="w-3.5 h-3.5 shrink-0 text-amber-500" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/></svg>';
        if (scoreEl) scoreEl.textContent = String(score);
        if (livesEl) livesEl.innerHTML = lives > 0 ? heartFullSvg.repeat(lives) : heartOffSvg;
        if (princessLifeEl) princessLifeEl.innerHTML = crownSvg + (princess.life > 0 ? heartFullSvg : heartOffSvg);
        if (waveEl) waveEl.textContent = String(wave);
    }

    function resetMonsterGame() {
        score = 0;
        lives = 3;
        wave = 1;
        gameOver = false;
        spawnTimer = 0.3;
        chatTimer = 0;
        idleTimer = 0;
        comboKills = 0;
        missCount = 0;
        shotCount = 0;
        totalKills = 0;
        holdingHands = false;
        sulkingActive = false;
        awaitingCarry = false;
        princessCarried = false;
        carryDone = false;
        cutsceneActive = false;
        cutsceneTimer = 0;
        journeyTime = 0;
        if (carryBtn) carryBtn.classList.add('hidden');
        blushTimer = 0;
        hatArrowTimer = 0;
        pokeTimer = 0;
        nextPokeAt = 16;
        sandalCooldown = 4;
        waveQuipShown = {};
        reactiveQueue = [];
        activeReactive = null;
        lastReactiveAt = -20;
        sandals = [];
        arrows = [];
        monsters = [];
        particles = [];
        popups = [];
        arrowUpgrades = [];
        arrowLevel = 1;
        upgradeSpawnTimer = 10;
        lifePickups = [];
        lifeSpawnTimer = 14;
        player.x = isMobile ? 84 : 112;
        player.y = H * 0.82;
        player.targetY = player.y;
        player.jumpZ = 0;
        player.jumpVz = 0;
        player.hurtTimer = 0;
        player.isWalking = false;
        princess.x = player.x - 44;
        princess.y = player.y;
        princess.jumpZ = 0;
        princess.life = 1;
        cameraX = 0;
        if (overlayEl) overlayEl.classList.add('hidden');
        updateHud();
    }

    window.addEventListener('resize', function() {
        var prev = isMobile;
        syncSize();
        if (prev !== isMobile) {
            player.x = isMobile ? 84 : 112;
            player.y = Math.max(getGrassMinY(), Math.min(getGrassMaxY(), player.y));
            player.targetY = player.y;
            princess.x = Math.max(24, player.x - 44);
            princess.y = player.y;
        }
    }, { passive: true });

    function getPt(e) {
        var rect = canvas.getBoundingClientRect();
        return {
            x: ((e.clientX - rect.left) / rect.width) * W,
            y: ((e.clientY - rect.top) / rect.height) * H
        };
    }

    canvas.addEventListener('pointerdown', function(e) {
        if (gameOver || window.activeMiniGameSlide !== 2) return;
        var pt = getPt(e);
        player.aimX = Math.max(player.x + 25, pt.x);
        player.aimY = pt.y;
        isFiring = true;
        fireArrow();
        canvas.setPointerCapture(e.pointerId);
    });

    canvas.addEventListener('pointermove', function(e) {
        if (window.activeMiniGameSlide !== 2) return;
        var pt = getPt(e);
        player.aimX = Math.max(player.x + 25, pt.x);
        player.aimY = pt.y;
    });

    canvas.addEventListener('pointerup', function() { isFiring = false; });
    canvas.addEventListener('pointercancel', function() { isFiring = false; });

    // Analog kiri bulat (Jalan 8 arah ala stik PS)
    (function setupMoveJoystick() {
        var joy = document.getElementById('m-move-joystick');
        var knob = document.getElementById('m-move-knob');
        if (!joy || !knob) return;
        var activePtr = null;
        var maxR = 26;
        var dead = 6;

        function updateMove(clientX, clientY) {
            var rect = joy.getBoundingClientRect();
            var cx = rect.left + rect.width / 2;
            var cy = rect.top + rect.height / 2;
            var dx = clientX - cx;
            var dy = clientY - cy;
            var dist = Math.hypot(dx, dy);
            if (dist > maxR) {
                dx = (dx / dist) * maxR;
                dy = (dy / dist) * maxR;
            }
            knob.style.transform = 'translate(' + dx.toFixed(1) + 'px, ' + dy.toFixed(1) + 'px)';
            keys.left = dx < -dead;
            keys.right = dx > dead;
            keys.up = dy < -dead;
            keys.down = dy > dead;
        }

        function resetMove() {
            activePtr = null;
            keys.left = false;
            keys.right = false;
            keys.up = false;
            keys.down = false;
            knob.style.transform = 'translate(0px, 0px)';
        }

        joy.addEventListener('pointerdown', function(e) {
            e.preventDefault();
            activePtr = e.pointerId;
            updateMove(e.clientX, e.clientY);
            if (joy.setPointerCapture) joy.setPointerCapture(e.pointerId);
        });
        joy.addEventListener('pointermove', function(e) {
            if (activePtr !== e.pointerId) return;
            updateMove(e.clientX, e.clientY);
        });
        joy.addEventListener('pointerup', function(e) {
            if (activePtr === e.pointerId) resetMove();
        });
        joy.addEventListener('pointercancel', resetMove);
    })();

    // Analog kanan bulat (Bidik sudut panah + Tembak saat digeser/ditekan)
    (function setupAimJoystick() {
        var joy = document.getElementById('m-aim-joystick');
        var knob = document.getElementById('m-aim-knob');
        if (!joy || !knob) return;
        var activePtr = null;
        var maxR = 26;

        function updateStick(clientX, clientY) {
            var rect = joy.getBoundingClientRect();
            var cx = rect.left + rect.width / 2;
            var cy = rect.top + rect.height / 2;
            var dx = clientX - cx;
            var dy = clientY - cy;
            var dist = Math.hypot(dx, dy);
            if (dist > maxR) {
                dx = (dx / dist) * maxR;
                dy = (dy / dist) * maxR;
            }
            knob.style.transform = 'translate(' + dx.toFixed(1) + 'px, ' + dy.toFixed(1) + 'px)';
            var aimAngle = Math.atan2(dy, Math.max(8, dx + 18));
            player.aimX = player.x + Math.cos(aimAngle) * 240;
            player.aimY = Math.max(20, Math.min(H - 16, player.y + Math.sin(aimAngle) * 240));
        }

        function resetStick() {
            activePtr = null;
            keys.shoot = false;
            knob.style.transform = 'translate(0px, 0px)';
        }

        joy.addEventListener('pointerdown', function(e) {
            e.preventDefault();
            activePtr = e.pointerId;
            keys.shoot = true;
            updateStick(e.clientX, e.clientY);
            if (joy.setPointerCapture) joy.setPointerCapture(e.pointerId);
        });
        joy.addEventListener('pointermove', function(e) {
            if (activePtr !== e.pointerId) return;
            updateStick(e.clientX, e.clientY);
        });
        joy.addEventListener('pointerup', function(e) {
            if (activePtr === e.pointerId) resetStick();
        });
        joy.addEventListener('pointercancel', resetStick);
    })();

    function triggerJump() {
        if (gameOver || cutsceneActive) return;
        if (player.jumpZ >= -1) {
            player.jumpVz = -355;
        }
    }

    var jumpBtn = document.getElementById('m-btn-jump');
    if (jumpBtn) {
        jumpBtn.addEventListener('pointerdown', function(e) {
            e.preventDefault();
            triggerJump();
        });
    }

    window.carryPrincessAction = function() {
        if (!awaitingCarry || gameOver || cutsceneActive) return;
        awaitingCarry = false;
        princessCarried = true;
        carryDone = true;
        sulkingActive = false;
        holdingHands = false;
        if (carryBtn) carryBtn.classList.add('hidden');
        pushReactiveChat([{ speaker: 'princess', text: 'Yeayy digendong! Nyaman banget~ 🥰', color: '#F472B6', dur: 3.0, praise: true }]);
    };

    window.addEventListener('keydown', function(e) {
        if (window.activeMiniGameSlide !== 2) return;
        var handled = false;
        if (e.key === 'ArrowUp' || e.key === 'w' || e.key === 'W') { keys.up = true; handled = true; }
        if (e.key === 'ArrowDown' || e.key === 's' || e.key === 'S') { keys.down = true; handled = true; }
        if (e.key === 'ArrowLeft' || e.key === 'a' || e.key === 'A') { keys.left = true; handled = true; }
        if (e.key === 'ArrowRight' || e.key === 'd' || e.key === 'D') { keys.right = true; handled = true; }
        if (e.key === ' ' || e.code === 'Space') { keys.shoot = true; handled = true; }
        if (e.key === 'Shift' || e.key === 'j' || e.key === 'J') { triggerJump(); handled = true; }
        if ((e.key === 'e' || e.key === 'E') && awaitingCarry) { window.carryPrincessAction(); handled = true; }
        if (handled) e.preventDefault();
    });
    window.addEventListener('keyup', function(e) {
        if (e.key === 'ArrowUp' || e.key === 'w' || e.key === 'W') { keys.up = false; }
        if (e.key === 'ArrowDown' || e.key === 's' || e.key === 'S') { keys.down = false; }
        if (e.key === 'ArrowLeft' || e.key === 'a' || e.key === 'A') { keys.left = false; }
        if (e.key === 'ArrowRight' || e.key === 'd' || e.key === 'D') { keys.right = false; }
        if (e.key === ' ' || e.code === 'Space') { keys.shoot = false; }
    });

    if (resetBtn) resetBtn.addEventListener('click', resetMonsterGame);
    if (playAgainBtn) playAgainBtn.addEventListener('click', resetMonsterGame);

    function fireArrow() {
        var now = performance.now();
        var cooldown = arrowLevel >= 4 ? 175 : (arrowLevel >= 2 ? 205 : 240);
        if (now - lastShotAt < cooldown || gameOver) return;
        lastShotAt = now;
        idleTimer = 0;
        shotCount += 1;
        var ang = Math.atan2(player.aimY - (player.y + player.jumpZ), player.aimX - player.x);
        var spd = (isMobile ? 9.5 : 11.5) * (arrowLevel >= 4 ? 1.22 : 1);
        var dmg = arrowLevel >= 4 ? 2 : 1;
        var offsets = arrowLevel === 1 ? [0] : (arrowLevel === 2 ? [-0.07, 0.07] : [-0.13, 0, 0.13]);
        for (var oi = 0; oi < offsets.length; oi++) {
            var a = ang + offsets[oi];
            arrows.push({
                x: player.x + Math.cos(a) * 24,
                y: player.y + player.jumpZ + Math.sin(a) * 24,
                vx: Math.cos(a) * spd,
                vy: Math.sin(a) * spd,
                dmg: dmg,
                super: arrowLevel >= 4
            });
        }
    }

    function spawnMonster() {
        var roll = Math.random();
        var kind = roll < 0.58 ? 'slime' : (roll < 0.88 ? 'bat' : 'boss');
        var speedBase = (isMobile ? 1.1 : 1.45) + Math.min(1.15, (wave - 1) * 0.12);
        var hp = kind === 'boss' ? Math.min(4, 2 + Math.floor(wave / 4)) : 1;
        var spawnY = (kind === 'bat')
            ? (H * 0.22 + Math.random() * (H * 0.36))
            : (getGrassMinY() + Math.random() * Math.max(10, getGrassMaxY() - getGrassMinY()));
        var weddingTag = '';
        if (wave === 1 && kind === 'slime') weddingTag = 'Kapan Nikah?';
        else if (wave === 2 && kind === 'bat') weddingTag = 'Mantan Muncul';
        else if (wave >= 3 && kind === 'boss') weddingTag = 'Tagihan Gedung';

        monsters.push({
            kind: kind,
            tag: weddingTag,
            x: W + 34,
            y: spawnY,
            vx: -(kind === 'bat' ? speedBase * 1.15 : (kind === 'boss' ? speedBase * 0.65 : speedBase)),
            r: kind === 'boss' ? 26 : (kind === 'bat' ? 18 : 20),
            hp: hp,
            maxHp: hp,
            phase: Math.random() * Math.PI * 2,
            hitFlash: 0
        });
    }

    function draw2DPrincess(x, y, t, isWalking, jumpOffset) {
        var jz = jumpOffset || 0;
        ctx.save();
        ctx.translate(x, y);
        var bob = isWalking ? Math.abs(Math.sin(t * 14)) * -3 : Math.sin(t * 4) * 1.5;

        // Pose ngambek: menghadap belakang ukuran penuh (tidak mengecil!) & agak merunduk
        if (sulkingActive) {
            ctx.translate(0, 4);
            ctx.scale(-1, 1);
        }

        // Bayangan di rumput (tetap di tanah saat loncat; disembunyikan saat digendong)
        if (!princessCarried) {
            var pShScale = Math.max(0.55, 1 + jz / 120);
            ctx.fillStyle = 'rgba(15, 23, 42, 0.14)';
            ctx.beginPath();
            ctx.ellipse(0, 31 - jz, 16 * pShScale, 5 * pShScale, 0, 0, Math.PI * 2);
            ctx.fill();
        }

        // Kaki Tuan Putri + sepatu pink imut (tertekuk memeluk pinggang saat digendong!)
        if (princessCarried) {
            ctx.strokeStyle = '#FFE0BD';
            ctx.lineWidth = 4;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(2, 13 + bob); ctx.lineTo(13, 15 + bob);
            ctx.stroke();
            ctx.fillStyle = '#DB2777';
            ctx.beginPath();
            ctx.ellipse(14, 15 + bob, 3.6, 2.3, 0.2, 0, Math.PI * 2);
            ctx.fill();
        } else {
            var pLeg = isWalking ? Math.sin(t * 18) * (holdingHands ? 7 : 5.5) : 0;
            ctx.strokeStyle = '#FFE0BD';
            ctx.lineWidth = 4;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(-4, 22 + bob); ctx.lineTo(-5 - pLeg, 29);
            ctx.moveTo(4, 22 + bob); ctx.lineTo(5 + pLeg, 29);
            ctx.stroke();
            ctx.fillStyle = '#DB2777';
            ctx.beginPath();
            ctx.ellipse(-4.5 - pLeg, 30, 3.6, 2.2, 0, 0, Math.PI * 2);
            ctx.ellipse(5.5 + pLeg, 30, 3.6, 2.2, 0, 0, Math.PI * 2);
            ctx.fill();
        }

        // Leher kecil penyambung kepala & gaun
        ctx.fillStyle = '#FFE0BD';
        ctx.fillRect(-3, -3 + bob, 6, 7);

        // Gaun Tuan Putri Pink-Putih mengembang (lebih ringkas saat digendong)
        var skirtBottom = princessCarried ? 16 : 25;
        ctx.fillStyle = '#F472B6';
        ctx.beginPath();
        ctx.moveTo(-8, 2 + bob);
        ctx.lineTo(princessCarried ? -11 : -15, skirtBottom + bob);
        ctx.lineTo(princessCarried ? 11 : 15, skirtBottom + bob);
        ctx.lineTo(8, 2 + bob);
        ctx.closePath();
        ctx.fill();
        ctx.fillStyle = '#FCE7F3';
        ctx.beginPath();
        ctx.moveTo(-4, 4 + bob);
        ctx.lineTo(princessCarried ? -5 : -7, skirtBottom + bob);
        ctx.lineTo(princessCarried ? 5 : 7, skirtBottom + bob);
        ctx.lineTo(4, 4 + bob);
        ctx.closePath();
        ctx.fill();

        // Tangan mungil Tuan Putri (memeluk leher saat digendong / gandeng tangan / colek bahu)
        ctx.strokeStyle = '#FFE0BD';
        ctx.lineWidth = 3.5;
        ctx.lineCap = 'round';
        ctx.beginPath();
        if (princessCarried) {
            ctx.moveTo(5, 3 + bob); ctx.lineTo(15, 1 + bob);
        } else {
            ctx.moveTo(-7, 5 + bob); ctx.lineTo(-12, 13 + bob);
            if (holdingHands && !sulkingActive) {
                ctx.moveTo(7, 5 + bob); ctx.lineTo(17, 9 + bob);
            } else if (pokeTimer > 0.35) {
                ctx.moveTo(7, 5 + bob); ctx.lineTo(22, 1 + bob);
            } else {
                ctx.moveTo(7, 5 + bob); ctx.lineTo(12, 13 + bob);
            }
        }
        ctx.stroke();

        // Nada siul polos saat colek bahu
        if (pokeTimer > 0) {
            ctx.fillStyle = '#0284C7';
            ctx.font = 'bold 12px sans-serif';
            ctx.fillText('🎵', 12, -26 + bob - Math.sin(t * 8) * 3);
        }

        // Rambut panjang terurai di belakang bahu + poni manis di dahi
        ctx.fillStyle = '#6B3A2A';
        ctx.beginPath();
        ctx.moveTo(-11, -16 + bob);
        ctx.quadraticCurveTo(-18, -4 + bob, -15, 13 + bob);
        ctx.quadraticCurveTo(-9, 16 + bob, -4, 11 + bob);
        ctx.lineTo(-4, -14 + bob);
        ctx.closePath();
        ctx.fill();

        // Kepala & rambut atas
        ctx.fillStyle = '#78350F';
        ctx.beginPath();
        ctx.arc(0, -14 + bob, 12.6, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#FFE0BD';
        ctx.beginPath();
        ctx.arc(1, -13 + bob, 11.4, 0, Math.PI * 2);
        ctx.fill();

        // Poni depan menutupi dahi dengan rapi
        ctx.fillStyle = '#78350F';
        ctx.beginPath();
        ctx.arc(0.5, -15 + bob, 12.2, Math.PI * 1.05, Math.PI * 1.98);
        ctx.quadraticCurveTo(4, -17 + bob, -3, -15 + bob);
        ctx.quadraticCurveTo(-7, -14 + bob, -11, -13 + bob);
        ctx.closePath();
        ctx.fill();

        // Mahkota Emas Tuan Putri
        ctx.fillStyle = '#FACC15';
        ctx.strokeStyle = '#B45309';
        ctx.lineWidth = 1.2;
        ctx.beginPath();
        ctx.moveTo(-7, -23 + bob);
        ctx.lineTo(-9, -31 + bob);
        ctx.lineTo(-3, -26 + bob);
        ctx.lineTo(1, -33 + bob);
        ctx.lineTo(5, -26 + bob);
        ctx.lineTo(10, -31 + bob);
        ctx.lineTo(8, -23 + bob);
        ctx.closePath();
        ctx.fill();
        ctx.stroke();

        // Mata, pipi merona & mulut manis Tuan Putri (dimajukan ke depan wajah)
        ctx.fillStyle = '#0F172A';
        ctx.beginPath();
        ctx.arc(5.5, -13 + bob, 1.9, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = 'rgba(251, 113, 133, 0.6)';
        ctx.beginPath();
        ctx.arc(2.5, -9 + bob, 2.4, 0, Math.PI * 2);
        ctx.fill();
        ctx.strokeStyle = '#9F1239';
        ctx.lineWidth = 1.5;
        ctx.lineCap = 'round';
        ctx.beginPath();
        if (sulkingActive) {
            ctx.moveTo(6.5, -8 + bob); ctx.lineTo(9.5, -8.5 + bob);
        } else {
            ctx.arc(8.2, -9.2 + bob, 2.1, 0.15, Math.PI * 0.85);
        }
        ctx.stroke();

        ctx.restore();
    }

    function draw2DArcher(x, y, aimAngle, t, hurt, jumpOffset) {
        var jz = jumpOffset || 0;
        ctx.save();
        ctx.translate(x, y);
        if (hurt > 0 && Math.floor(t * 20) % 2 === 0) {
            ctx.globalAlpha = 0.45;
        }
        var bob = Math.sin(t * 6) * 2.5;

        // Bayangan di rumput (tetap di tanah saat karakter loncat)
        var hShScale = Math.max(0.55, 1 + jz / 120);
        ctx.fillStyle = 'rgba(15, 23, 42, 0.16)';
        ctx.beginPath();
        ctx.ellipse(0, 32 - jz, 20 * hShScale, 6 * hShScale, 0, 0, Math.PI * 2);
        ctx.fill();

        // Tempat anak panah (Quiver) di punggung + 3 anak panah menyembul
        ctx.save();
        ctx.translate(-10, 4 + bob);
        ctx.rotate(-0.42);
        // Batang & bulu anak panah di dalam quiver
        for (var q = -1; q <= 1; q++) {
            ctx.strokeStyle = '#F59E0B';
            ctx.lineWidth = 2.2;
            ctx.beginPath();
            ctx.moveTo(q * 2.5, -9);
            ctx.lineTo(q * 2.5, -17);
            ctx.stroke();
            ctx.fillStyle = q === 0 ? '#FACC15' : '#FF2E3A';
            ctx.beginPath();
            ctx.arc(q * 2.5, -17, 2.1, 0, Math.PI * 2);
            ctx.fill();
        }
        // Kantong kulit quiver
        ctx.fillStyle = '#92400E';
        ctx.strokeStyle = '#78350F';
        ctx.lineWidth = 1.2;
        ctx.beginPath();
        ctx.roundRect(-5, -10, 10, 20, 3);
        ctx.fill();
        ctx.stroke();
        // Sabuk emas
        ctx.fillStyle = '#FACC15';
        ctx.fillRect(-5, -4, 10, 2.5);
        ctx.restore();

        // Jubah merah melambai di belakang
        ctx.fillStyle = '#FF2E3A';
        ctx.beginPath();
        ctx.moveTo(-6, -4 + bob);
        ctx.quadraticCurveTo(-24, 12 + bob + Math.sin(t * 8) * 3, -18, 26 + bob);
        ctx.lineTo(-2, 22 + bob);
        ctx.closePath();
        ctx.fill();

        // Kaki animasi jalan saat bergerak
        var legSwing = player.isWalking ? Math.sin(t * 18) * 7 : 0;
        ctx.strokeStyle = '#1E407A';
        ctx.lineWidth = 5;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.moveTo(-4, 18 + bob); ctx.lineTo(-6 - legSwing, 29);
        ctx.moveTo(4, 18 + bob); ctx.lineTo(6 + legSwing, 29);
        ctx.stroke();

        // Badan karakter (tunik biru dongker)
        ctx.fillStyle = '#1E407A';
        ctx.beginPath();
        ctx.roundRect(-11, -6 + bob, 22, 26, 8);
        ctx.fill();

        // Kepala bulat imut
        ctx.fillStyle = '#FFE0BD';
        ctx.beginPath();
        ctx.arc(0, -16 + bob, 13, 0, Math.PI * 2);
        ctx.fill();

        // Topi pemanah bertelinga lucu + bulu kuning
        ctx.fillStyle = '#FF2E3A';
        ctx.beginPath();
        ctx.arc(0, -20 + bob, 13.5, Math.PI, 0);
        ctx.fill();
        ctx.fillStyle = '#FACC15';
        ctx.beginPath();
        ctx.ellipse(-8, -28 + bob, 6, 2.5, -0.6, 0, Math.PI * 2);
        ctx.fill();

        // Mata, pipi merona (lebih merah saat salah tingkah!) & mulut Pahlawan
        ctx.fillStyle = '#0F172A';
        ctx.beginPath();
        ctx.arc(sulkingActive ? -3 : 5.5, -16 + bob, 2.1, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = blushTimer > 0 ? 'rgba(244, 63, 94, 0.78)' : 'rgba(251, 113, 133, 0.55)';
        ctx.beginPath();
        ctx.arc(sulkingActive ? 0 : 2.5, -12 + bob, blushTimer > 0 ? 3.5 : 2.6, 0, Math.PI * 2);
        ctx.fill();
        if (blushTimer > 0) {
            ctx.fillStyle = '#FF2E3A';
            ctx.font = 'bold 11px sans-serif';
            ctx.fillText('💕', -4, -36 + bob - Math.sin(t * 6) * 3);
        }
        ctx.strokeStyle = '#7C2D12';
        ctx.lineWidth = 1.6;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.arc(8.5, -12.0 + bob, 2.2, 0.1, Math.PI * 0.85);
        ctx.stroke();

        // Lengan belakang menggandeng tangan Tuan Putri saat akhir manis!
        if (holdingHands && !princessCarried) {
            ctx.strokeStyle = '#1E407A';
            ctx.lineWidth = 4.6;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(-6, 3 + bob);
            ctx.lineTo(-16, 8 + bob);
            ctx.stroke();
            ctx.fillStyle = '#FFE0BD';
            ctx.beginPath();
            ctx.arc(-17, 9 + bob, 3.6, 0, Math.PI * 2);
            ctx.fill();
            ctx.font = '10px sans-serif';
            ctx.fillText('❤️', -22, 1 + bob);
        }

        // Tangan, Anak Panah & Busur 2D mengikuti arah bidikan
        var pullBack = holdingHands ? 10 : ((isFiring || keys.shoot) ? 4 : 9);
        ctx.save();
        ctx.translate(4, 2 + bob);
        ctx.rotate(aimAngle);

        // Lengan depan memegang gagang busur
        ctx.strokeStyle = '#1E407A';
        ctx.lineWidth = 5;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.moveTo(0, -1);
        ctx.lineTo(22, -1);
        ctx.stroke();
        ctx.fillStyle = '#FFE0BD';
        ctx.beginPath();
        ctx.arc(23, -1, 3.6, 0, Math.PI * 2);
        ctx.fill();

        // Busur kayu lengkung
        ctx.strokeStyle = '#92400E';
        ctx.lineWidth = 3.8;
        ctx.beginPath();
        ctx.arc(8, 0, 18, -Math.PI * 0.42, Math.PI * 0.42);
        ctx.stroke();

        // Tali busur yang ditarik ke belakang
        ctx.strokeStyle = '#F8FAFC';
        ctx.lineWidth = 1.6;
        ctx.beginPath();
        ctx.moveTo(12, -17);
        ctx.lineTo(pullBack, 0);
        ctx.lineTo(12, 17);
        ctx.stroke();

        // Anak panah siap tembak di tali busur
        ctx.strokeStyle = '#F59E0B';
        ctx.lineWidth = 2.8;
        ctx.beginPath();
        ctx.moveTo(pullBack, 0);
        ctx.lineTo(pullBack + 24, 0);
        ctx.stroke();
        ctx.fillStyle = '#FF2E3A';
        ctx.beginPath();
        ctx.moveTo(pullBack + 28, 0);
        ctx.lineTo(pullBack + 21, -4.5);
        ctx.lineTo(pullBack + 21, 4.5);
        ctx.closePath();
        ctx.fill();

        // Lengan belakang menarik tali busur & anak panah (disembunyikan saat menggandeng tangan Putri agar tidak jadi 3 tangan)
        if (!holdingHands) {
            ctx.strokeStyle = '#1E407A';
            ctx.lineWidth = 4.6;
            ctx.beginPath();
            ctx.moveTo(-4, 2);
            ctx.lineTo(pullBack - 1, 2);
            ctx.stroke();
            ctx.fillStyle = '#FFE0BD';
            ctx.beginPath();
            ctx.arc(pullBack, 1, 3.5, 0, Math.PI * 2);
            ctx.fill();
        }

        ctx.restore();

        ctx.restore();
    }

    function draw2DMonster(m, t) {
        ctx.save();
        ctx.translate(m.x, m.y);
        var wobble = Math.sin(t * 7 + m.phase) * 0.08;
        ctx.scale(1 + wobble, 1 - wobble);

        if (m.hitFlash > 0) {
            ctx.filter = 'brightness(1.6)';
        }

        // Bayangan
        ctx.fillStyle = 'rgba(15, 23, 42, 0.16)';
        ctx.beginPath();
        ctx.ellipse(0, m.r + 5, m.r * 0.75, 5, 0, 0, Math.PI * 2);
        ctx.fill();

        if (m.kind === 'bat') {
            // Sayap kelelawar ungu
            var flap = Math.sin(t * 16 + m.phase) * 10;
            ctx.fillStyle = '#7C3AED';
            ctx.beginPath();
            ctx.moveTo(-6, 0);
            ctx.quadraticCurveTo(-24, -18 + flap, -22, 6);
            ctx.closePath();
            ctx.fill();
            ctx.beginPath();
            ctx.moveTo(6, 0);
            ctx.quadraticCurveTo(24, -18 + flap, 22, 6);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = '#8B5CF6';
            ctx.beginPath();
            ctx.arc(0, 0, m.r * 0.88, 0, Math.PI * 2);
            ctx.fill();
        } else if (m.kind === 'boss') {
            // Monster Raja Bertanduk
            ctx.fillStyle = '#F59E0B';
            ctx.beginPath();
            ctx.moveTo(-14, -m.r + 6); ctx.lineTo(-20, -m.r - 10); ctx.lineTo(-4, -m.r + 2); ctx.fill();
            ctx.beginPath();
            ctx.moveTo(14, -m.r + 6); ctx.lineTo(20, -m.r - 10); ctx.lineTo(4, -m.r + 2); ctx.fill();

            ctx.fillStyle = '#DB2777';
            ctx.beginPath();
            ctx.arc(0, 0, m.r, 0, Math.PI * 2);
            ctx.fill();
            ctx.lineWidth = 2.5;
            ctx.strokeStyle = '#9D174D';
            ctx.stroke();
        } else {
            // Slime Monster Hijau-Teal
            ctx.fillStyle = '#10B981';
            ctx.beginPath();
            ctx.arc(0, 2, m.r, Math.PI, 0);
            ctx.quadraticCurveTo(m.r, m.r * 0.85, 0, m.r * 0.85);
            ctx.quadraticCurveTo(-m.r, m.r * 0.85, -m.r, 2);
            ctx.fill();
            ctx.lineWidth = 2;
            ctx.strokeStyle = '#047857';
            ctx.stroke();
        }

        // Mata galak tapi imut
        ctx.fillStyle = '#FFFFFF';
        ctx.beginPath();
        ctx.arc(-6, -3, 4.5, 0, Math.PI * 2);
        ctx.arc(4, -3, 4.5, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#0F172A';
        ctx.beginPath();
        ctx.arc(-7.5, -3, 2.3, 0, Math.PI * 2);
        ctx.arc(2.5, -3, 2.3, 0, Math.PI * 2);
        ctx.fill();

        // Mulut taring mini
        ctx.strokeStyle = '#0F172A';
        ctx.lineWidth = 1.8;
        ctx.beginPath();
        ctx.arc(-1, 6, 5, 0.15, Math.PI - 0.15);
        ctx.stroke();

        // Tag tema pernikahan di atas monster (Kapan Nikah?, Mantan Muncul, Tagihan Gedung)
        if (m.tag) {
            ctx.font = 'bold 10px sans-serif';
            var tagW = ctx.measureText(m.tag).width + 12;
            var tagY = -m.r - (m.maxHp > 1 ? 32 : 20);
            ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
            ctx.strokeStyle = m.kind === 'boss' ? '#F59E0B' : '#F472B6';
            ctx.lineWidth = 1.3;
            ctx.beginPath();
            ctx.roundRect(-tagW / 2, tagY, tagW, 16, 8);
            ctx.fill();
            ctx.stroke();
            ctx.fillStyle = '#1E407A';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(m.tag, 0, tagY + 8.5);
        }

        // Bar HP untuk Boss
        if (m.maxHp > 1) {
            var bw = 34;
            ctx.fillStyle = 'rgba(15, 23, 42, 0.45)';
            ctx.fillRect(-bw / 2, -m.r - 16, bw, 5);
            ctx.fillStyle = '#FACC15';
            ctx.fillRect(-bw / 2, -m.r - 16, bw * (m.hp / m.maxHp), 5);
        }

        ctx.restore();
    }

    function renderMonsterLoop(now) {
        requestAnimationFrame(renderMonsterLoop);
        if (document.hidden || window.activeMiniGameSlide !== 2) {
            lastTime = now;
            return;
        }

        var dt = Math.min(0.08, (now - lastTime) / 1000);
        lastTime = now;
        var t = now * 0.001;

        var worldDelta = 0;
        if (!gameOver) {
            if (keys.up) player.targetY = Math.max(getGrassMinY(), player.targetY - 190 * dt);
            if (keys.down) player.targetY = Math.min(getGrassMaxY(), player.targetY + 190 * dt);
            if (keys.aimUp) {
                player.aimX = Math.max(player.x + 180, player.aimX);
                player.aimY = Math.max(24, player.aimY - 220 * dt);
            }
            if (keys.aimDown) {
                player.aimX = Math.max(player.x + 180, player.aimX);
                player.aimY = Math.min(H - 18, player.aimY + 220 * dt);
            }
            player.y += (player.targetY - player.y) * 0.22;

            // Fisika loncat Pahlawan
            if (player.jumpZ < 0 || player.jumpVz < 0) {
                player.jumpZ += player.jumpVz * dt;
                player.jumpVz += 1080 * dt;
                if (player.jumpZ >= 0) {
                    player.jumpZ = 0;
                    player.jumpVz = 0;
                }
            }

            var moveSpeed = 210 * dt;
            var maxForwardX = W * 0.34;
            var minBackX = isMobile ? 76 : 96;
            player.isWalking = !!(keys.left || keys.right || keys.up || keys.down);

            if (keys.right) {
                if (player.x < maxForwardX) {
                    player.x = Math.min(maxForwardX, player.x + moveSpeed * 0.85);
                } else {
                    worldDelta = moveSpeed;
                    cameraX += worldDelta;
                }
            } else if (keys.left) {
                if (player.x > minBackX) {
                    player.x = Math.max(minBackX, player.x - moveSpeed * 0.85);
                } else if (cameraX > 0) {
                    worldDelta = -Math.min(cameraX, moveSpeed * 0.65);
                    cameraX += worldDelta;
                }
            }

            // Tuan Putri selalu mengikuti di belakang, kecuali saat ngambek (diam di tempat!) atau sedang digendong
            if (princessCarried) {
                princess.x = player.x - 19;
                princess.y = player.y - 19;
                princess.jumpZ = player.jumpZ;
            } else if (sulkingActive) {
                princess.x = Math.max(24, princess.x - worldDelta);
                princess.jumpZ = 0;
            } else {
                var targetPrincessX = Math.max(24, player.x - (holdingHands ? 33 : 44));
                princess.x += (targetPrincessX - princess.x) * 0.16;
                princess.y += (player.y - princess.y) * 0.14;
                if (holdingHands) {
                    princess.jumpZ = player.jumpZ;
                } else {
                    princess.jumpZ += (player.jumpZ - princess.jumpZ) * 0.28;
                }
            }

            if (player.hurtTimer > 0) player.hurtTimer -= dt;
            if (blushTimer > 0) blushTimer -= dt;
            if (hatArrowTimer > 0) hatArrowTimer -= dt;
            if (pokeTimer > 0) pokeTimer -= dt;
            if (sandalCooldown > 0) sandalCooldown -= dt;

            if (isFiring || keys.shoot) fireArrow();

            // Aksi kocak: Tuan Putri mencolek bahu Pahlawan hingga bidikan sedikit bergeser
            if (!holdingHands && !sulkingActive && chatTimer > nextPokeAt) {
                nextPokeAt += 24;
                pokeTimer = 1.1;
                player.aimY = Math.max(40, player.aimY - 45);
            }

            spawnTimer -= dt * (worldDelta > 0 ? 1.15 : 1);
            if (spawnTimer <= 0 && monsters.length < 6) {
                spawnMonster();
                spawnTimer = Math.max(0.95, 1.95 - (wave - 1) * 0.09);
            }
            wave = 1 + Math.floor(score / 18);

            if (arrowLevel < 4 && !cutsceneActive) {
                upgradeSpawnTimer -= dt * (worldDelta > 0 ? 1.3 : 1);
                if (upgradeSpawnTimer <= 0) {
                    upgradeSpawnTimer = 14;
                    arrowUpgrades.push({
                        x: W + 24,
                        y: getGrassMinY() + Math.random() * Math.max(12, getGrassMaxY() - getGrassMinY()),
                        vx: -1.35,
                        phase: Math.random() * 6
                    });
                }
            }

            if (lives < 3 && !cutsceneActive) {
                lifeSpawnTimer -= dt * (worldDelta > 0 ? 1.25 : 1);
                if (lifeSpawnTimer <= 0 && lifePickups.length < 1) {
                    lifeSpawnTimer = 15;
                    lifePickups.push({
                        x: W + 24,
                        y: getGrassMinY() + Math.random() * Math.max(12, getGrassMaxY() - getGrassMinY()),
                        vx: -1.3,
                        phase: Math.random() * 6
                    });
                }
            }
        }

        if (!gameOver && !cutsceneActive) {
            journeyTime += dt;
        }
        var dayProgress = Math.min(1, journeyTime / 150);

        function mixHex(c1, c2, f) {
            var r1 = parseInt(c1.slice(1, 3), 16), g1 = parseInt(c1.slice(3, 5), 16), b1 = parseInt(c1.slice(5, 7), 16);
            var r2 = parseInt(c2.slice(1, 3), 16), g2 = parseInt(c2.slice(3, 5), 16), b2 = parseInt(c2.slice(5, 7), 16);
            var r = Math.round(r1 + (r2 - r1) * f), g = Math.round(g1 + (g2 - g1) * f), b = Math.round(b1 + (b2 - b1) * f);
            return 'rgb(' + r + ',' + g + ',' + b + ')';
        }

        // Latar 2D Dinamis: Siang Cerah -> Sore Senja -> Malam Berbintang
        var skyTop, skyMid, skyBot, mtnCol, grassCol;
        if (dayProgress < 0.42) {
            var f1 = dayProgress / 0.42;
            skyTop = mixHex('#7DD3FC', '#FB923C', f1 * 0.35);
            skyMid = mixHex('#E0F2FE', '#FDE68A', f1 * 0.45);
            skyBot = mixHex('#FEF9C3', '#FBCFE8', f1 * 0.5);
            mtnCol = mixHex('#818CF8', '#A78BFA', f1);
            grassCol = mixHex('#34D399', '#10B981', f1 * 0.4);
        } else if (dayProgress < 0.72) {
            var f2 = (dayProgress - 0.42) / 0.30;
            skyTop = mixHex('#A5B4FC', '#1E1B4B', f2);
            skyMid = mixHex('#FDBA74', '#312E81', f2);
            skyBot = mixHex('#F9A8D4', '#4C1D95', f2);
            mtnCol = mixHex('#A78BFA', '#3730A3', f2);
            grassCol = mixHex('#10B981', '#065F46', f2);
        } else {
            skyTop = '#1E1B4B';
            skyMid = '#312E81';
            skyBot = '#4C1D95';
            mtnCol = '#3730A3';
            grassCol = '#065F46';
        }

        var bg = ctx.createLinearGradient(0, 0, 0, H);
        bg.addColorStop(0, skyTop);
        bg.addColorStop(0.55, skyMid);
        bg.addColorStop(1, skyBot);
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, W, H);

        // Bintang malam mulai muncul saat senja menuju malam
        if (dayProgress > 0.55) {
            var starAlpha = Math.min(1, (dayProgress - 0.55) / 0.25);
            for (var si = 0; si < 18; si++) {
                var sx = (si * 97 + 30) % (W - 20);
                var sy = 20 + ((si * 53) % (H * 0.45));
                ctx.fillStyle = 'rgba(255, 255, 255, ' + (starAlpha * (0.45 + 0.45 * Math.sin(t * 2.5 + si))).toFixed(2) + ')';
                ctx.beginPath();
                ctx.arc(sx, sy, (si % 3 === 0 ? 2.2 : 1.4), 0, Math.PI * 2);
                ctx.fill();
            }
        }

        // Matahari turun perlahan (Siang -> Sore) lalu Bulan Sabit naik saat Malam
        if (dayProgress < 0.72) {
            var sunY = H * 0.14 + (dayProgress / 0.72) * (H * 0.58);
            var sunX = W * 0.76;
            var sunGlow = ctx.createRadialGradient(sunX, sunY, 8, sunX, sunY, 52);
            sunGlow.addColorStop(0, dayProgress > 0.35 ? 'rgba(251, 146, 60, 0.95)' : 'rgba(253, 224, 71, 0.95)');
            sunGlow.addColorStop(0.5, 'rgba(253, 224, 71, 0.35)');
            sunGlow.addColorStop(1, 'rgba(253, 224, 71, 0)');
            ctx.fillStyle = sunGlow;
            ctx.beginPath(); ctx.arc(sunX, sunY, 52, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = dayProgress > 0.35 ? '#FB923C' : '#FACC15';
            ctx.beginPath(); ctx.arc(sunX, sunY, 20, 0, Math.PI * 2); ctx.fill();
        }
        if (dayProgress > 0.62) {
            var moonF = Math.min(1, (dayProgress - 0.62) / 0.25);
            var moonX = W * 0.80;
            var moonY = H * 0.52 - moonF * (H * 0.33);
            ctx.fillStyle = 'rgba(254, 249, 195, ' + moonF.toFixed(2) + ')';
            ctx.beginPath(); ctx.arc(moonX, moonY, 18, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = skyTop;
            ctx.beginPath(); ctx.arc(moonX + 7, moonY - 4, 15, 0, Math.PI * 2); ctx.fill();
        }

        // Kelompok burung berterbangan periodik di langit (Siang -> Sore)
        if (dayProgress < 0.72) {
            var birdCycle = (t * 0.075) % 1;
            if (birdCycle < 0.52) {
                var flockProg = birdCycle / 0.52;
                var flockX = -60 + flockProg * (W + 140);
                var flockY = H * 0.16 + Math.sin(flockProg * Math.PI * 2) * 14;
                ctx.save();
                ctx.strokeStyle = dayProgress > 0.45 ? 'rgba(51, 65, 85, 0.75)' : 'rgba(30, 64, 122, 0.65)';
                ctx.lineWidth = 2;
                ctx.lineCap = 'round';
                var flockOffsets = [
                    { dx: 0, dy: 0 },
                    { dx: -16, dy: -8 },
                    { dx: -18, dy: 9 },
                    { dx: -34, dy: -15 },
                    { dx: -36, dy: 16 }
                ];
                for (var bi = 0; bi < flockOffsets.length; bi++) {
                    var bx = flockX + flockOffsets[bi].dx;
                    var by = flockY + flockOffsets[bi].dy;
                    var wing = Math.sin(t * 11 + bi * 0.85) * 4.2;
                    ctx.beginPath();
                    ctx.moveTo(bx - 6, by + wing);
                    ctx.quadraticCurveTo(bx - 2, by - 4, bx, by);
                    ctx.quadraticCurveTo(bx + 2, by - 4, bx + 6, by + wing);
                    ctx.stroke();
                }
                ctx.restore();
            }
        }

        // Layer 1 Parallax: Awan lembut rolling
        var cloudSpan = W + 200;
        ctx.fillStyle = dayProgress > 0.65 ? 'rgba(255, 255, 255, 0.22)' : 'rgba(255, 255, 255, 0.78)';
        for (var ci = 0; ci < 4; ci++) {
            var cx = ((ci * (cloudSpan / 4) - cameraX * 0.18) % cloudSpan + cloudSpan) % cloudSpan - 80;
            var cy = 44 + (ci % 2) * 32;
            ctx.beginPath();
            ctx.arc(cx - 16, cy + 4, 12, 0, Math.PI * 2);
            ctx.arc(cx, cy - 2, 16, 0, Math.PI * 2);
            ctx.arc(cx + 18, cy + 4, 12, 0, Math.PI * 2);
            ctx.fill();
        }

        // Layer 2 Parallax: Pegunungan 2 lapis dengan tinggi & bentuk puncak beragam
        var farMtnTile = 520;
        var farMtnOff = -((cameraX * 0.24) % farMtnTile + farMtnTile) % farMtnTile;
        ctx.save();
        ctx.globalAlpha = 0.45;
        ctx.fillStyle = mtnCol;
        ctx.beginPath();
        ctx.moveTo(0, H);
        for (var fmx = farMtnOff - farMtnTile; fmx <= W + farMtnTile; fmx += farMtnTile) {
            ctx.lineTo(fmx, H * 0.72);
            ctx.lineTo(fmx + farMtnTile * 0.22, H * 0.46);
            ctx.lineTo(fmx + farMtnTile * 0.45, H * 0.62);
            ctx.lineTo(fmx + farMtnTile * 0.72, H * 0.50);
            ctx.lineTo(fmx + farMtnTile, H * 0.72);
        }
        ctx.lineTo(W + farMtnTile, H);
        ctx.closePath();
        ctx.fill();
        ctx.restore();

        var mtnTile = 440;
        var mtnOff = -((cameraX * 0.42) % mtnTile + mtnTile) % mtnTile;
        ctx.fillStyle = mtnCol;
        ctx.beginPath();
        ctx.moveTo(0, H);
        for (var mx = mtnOff - mtnTile; mx <= W + mtnTile; mx += mtnTile) {
            ctx.lineTo(mx, H * 0.74);
            ctx.quadraticCurveTo(mx + mtnTile * 0.16, H * 0.55, mx + mtnTile * 0.30, H * 0.66);
            ctx.lineTo(mx + mtnTile * 0.55, H * 0.50);
            ctx.lineTo(mx + mtnTile * 0.78, H * 0.65);
            ctx.quadraticCurveTo(mx + mtnTile * 0.90, H * 0.59, mx + mtnTile, H * 0.74);
        }
        ctx.lineTo(W + mtnTile, H);
        ctx.closePath();
        ctx.fill();

        // Layer 3: Padang Rumput Hijau
        ctx.fillStyle = grassCol;
        ctx.beginPath();
        ctx.moveTo(0, H);
        ctx.lineTo(0, H * 0.76);
        ctx.quadraticCurveTo(W * 0.5, H * 0.72, W, H * 0.77);
        ctx.lineTo(W, H);
        ctx.closePath();
        ctx.fill();

        // Layer 4 Parallax: Pohon beragam bentuk (Cemara, Rindang, Sakura, Ramping), semak & bunga warna-warni
        var treeSpan = 560;
        var treeOff = -((cameraX * 0.85) % treeSpan + treeSpan) % treeSpan;
        for (var tx = treeOff - treeSpan; tx <= W + treeSpan; tx += treeSpan) {
            // 1. Pohon Cemara bertingkat
            ctx.fillStyle = '#78350F';
            ctx.fillRect(tx + 46, H * 0.68, 7, 22);
            ctx.fillStyle = '#059669';
            ctx.beginPath(); ctx.moveTo(tx + 32, H * 0.70); ctx.lineTo(tx + 49.5, H * 0.56); ctx.lineTo(tx + 67, H * 0.70); ctx.closePath(); ctx.fill();
            ctx.fillStyle = '#10B981';
            ctx.beginPath(); ctx.moveTo(tx + 35, H * 0.63); ctx.lineTo(tx + 49.5, H * 0.50); ctx.lineTo(tx + 64, H * 0.63); ctx.closePath(); ctx.fill();

            // 2. Pohon Rindang Berkelompok
            ctx.fillStyle = '#92400E';
            ctx.fillRect(tx + 186, H * 0.66, 8, 28);
            ctx.fillStyle = '#10B981';
            ctx.beginPath(); ctx.arc(tx + 178, H * 0.65, 13, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.arc(tx + 201, H * 0.65, 13, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.arc(tx + 190, H * 0.59, 15, 0, Math.PI * 2); ctx.fill();

            // 3. Pohon Sakura Pink Pastel
            ctx.fillStyle = '#78350F';
            ctx.fillRect(tx + 326, H * 0.67, 7, 25);
            ctx.fillStyle = '#F9A8D4';
            ctx.beginPath(); ctx.arc(tx + 321, H * 0.65, 12, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.arc(tx + 338, H * 0.65, 11, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.arc(tx + 329, H * 0.59, 14, 0, Math.PI * 2); ctx.fill();

            // 4. Pohon Ramping Tinggi
            ctx.fillStyle = '#92400E';
            ctx.fillRect(tx + 468, H * 0.67, 6, 25);
            ctx.fillStyle = '#34D399';
            ctx.beginPath();
            ctx.ellipse(tx + 471, H * 0.58, 11, 22, 0, 0, Math.PI * 2);
            ctx.fill();

            // Semak beragam & batu kecil
            ctx.fillStyle = '#059669';
            ctx.beginPath();
            ctx.arc(tx + 120, H * 0.85, 10, Math.PI, 0);
            ctx.arc(tx + 133, H * 0.85, 13, Math.PI, 0);
            ctx.arc(tx + 402, H * 0.86, 11, Math.PI, 0);
            ctx.fill();

            // Bunga rumput warna-warni
            ctx.fillStyle = '#FEF08A';
            ctx.beginPath(); ctx.arc(tx + 95, H * 0.90, 3, 0, Math.PI * 2); ctx.arc(tx + 265, H * 0.83, 2.8, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#F9A8D4';
            ctx.beginPath(); ctx.arc(tx + 370, H * 0.89, 3, 0, Math.PI * 2); ctx.arc(tx + 515, H * 0.84, 2.8, 0, Math.PI * 2); ctx.fill();

            // Hewan latar di rumput: Kelinci putih kecil melompat + Kupu-kupu pastel
            var bunHop = Math.abs(Math.sin(t * 4.2 + (tx * 0.01))) * -5.5;
            var bx0 = tx + 295;
            var by0 = H * 0.855 + bunHop;
            ctx.fillStyle = 'rgba(15, 23, 42, 0.12)';
            ctx.beginPath(); ctx.ellipse(bx0, H * 0.855 + 6, 8, 2.6, 0, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#FFFFFF';
            ctx.beginPath(); ctx.ellipse(bx0, by0, 7, 5, 0, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.arc(bx0 + 5, by0 - 4, 4.5, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.arc(bx0 - 6, by0 + 1, 2.4, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.ellipse(bx0 + 3, by0 - 10, 1.8, 4.5, -0.2, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.ellipse(bx0 + 6, by0 - 10, 1.8, 4.5, 0.2, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#0F172A';
            ctx.beginPath(); ctx.arc(bx0 + 6.5, by0 - 4.5, 1.1, 0, Math.PI * 2); ctx.fill();

            // Kupu-kupu kecil mengepak di dekat bunga
            var bfx = tx + 145 + Math.sin(t * 2.2) * 10;
            var bfy = H * 0.80 + Math.cos(t * 3.1) * 5;
            var bWing = 2.5 + Math.abs(Math.sin(t * 14)) * 3.5;
            ctx.fillStyle = '#F472B6';
            ctx.beginPath(); ctx.ellipse(bfx - 2, bfy, bWing, 3, -0.4, 0, Math.PI * 2); ctx.fill();
            ctx.beginPath(); ctx.ellipse(bfx + 2, bfy, bWing, 3, 0.4, 0, Math.PI * 2); ctx.fill();
        }

        if (journeyTime >= 150 && score >= 60 && !cutsceneActive && !gameOver) {
            cutsceneActive = true;
            cutsceneTimer = 0;
            monsters = [];
            arrows = [];
            sandals = [];
            arrowUpgrades = [];
            lifePickups = [];
            princessCarried = false;
            holdingHands = false;
            player.jumpZ = 0;
            player.jumpVz = 0;
            princess.jumpZ = 0;
            if (carryBtn) carryBtn.classList.add('hidden');
        }

        if (cutsceneActive) {
            cutsceneTimer += dt;
            var isMorningWedding = cutsceneTimer >= 4.8;
            var cBg = ctx.createLinearGradient(0, 0, 0, H);
            if (!isMorningWedding) {
                // Adegan 1: Malam Berbintang saat Melamar
                cBg.addColorStop(0, '#1E1B4B');
                cBg.addColorStop(0.55, '#312E81');
                cBg.addColorStop(1, '#4C1D95');
            } else {
                // Adegan 2: Keesokan Pagi yang Cerah saat Menikah!
                cBg.addColorStop(0, '#7DD3FC');
                cBg.addColorStop(0.55, '#FEF9C3');
                cBg.addColorStop(1, '#D1FAE5');
            }
            ctx.fillStyle = cBg;
            ctx.fillRect(0, 0, W, H);

            if (!isMorningWedding) {
                for (var nsi = 0; nsi < 22; nsi++) {
                    ctx.fillStyle = 'rgba(255,255,255,' + (0.45 + 0.45 * Math.sin(t * 3 + nsi)).toFixed(2) + ')';
                    ctx.beginPath(); ctx.arc((nsi * 89 + 20) % W, 18 + ((nsi * 47) % (H * 0.45)), (nsi % 3 === 0 ? 2.2 : 1.5), 0, Math.PI * 2); ctx.fill();
                }
                ctx.fillStyle = '#FEF9C3';
                ctx.beginPath(); ctx.arc(W * 0.82, H * 0.2, 18, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#1E1B4B';
                ctx.beginPath(); ctx.arc(W * 0.82 + 7, H * 0.2 - 4, 15, 0, Math.PI * 2); ctx.fill();
                // Siluet pegunungan malam
                ctx.fillStyle = 'rgba(55, 48, 163, 0.55)';
                ctx.beginPath();
                ctx.moveTo(0, H * 0.74);
                ctx.lineTo(W * 0.25, H * 0.52);
                ctx.lineTo(W * 0.52, H * 0.66);
                ctx.lineTo(W * 0.78, H * 0.48);
                ctx.lineTo(W, H * 0.74);
                ctx.closePath();
                ctx.fill();
            } else {
                // Matahari pagi hangat + pegunungan pastel cerah
                var mGlow = ctx.createRadialGradient(W * 0.82, H * 0.2, 10, W * 0.82, H * 0.2, 58);
                mGlow.addColorStop(0, 'rgba(253, 224, 71, 0.95)');
                mGlow.addColorStop(1, 'rgba(253, 224, 71, 0)');
                ctx.fillStyle = mGlow;
                ctx.beginPath(); ctx.arc(W * 0.82, H * 0.2, 58, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#FACC15';
                ctx.beginPath(); ctx.arc(W * 0.82, H * 0.2, 22, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = 'rgba(167, 139, 250, 0.45)';
                ctx.beginPath();
                ctx.moveTo(0, H * 0.74);
                ctx.lineTo(W * 0.28, H * 0.54);
                ctx.lineTo(W * 0.56, H * 0.67);
                ctx.lineTo(W * 0.82, H * 0.52);
                ctx.lineTo(W, H * 0.74);
                ctx.closePath();
                ctx.fill();
            }

            // Padang rumput & kelopak bunga berterbangan
            ctx.fillStyle = isMorningWedding ? '#34D399' : '#065F46';
            ctx.fillRect(0, H * 0.74, W, H * 0.26);

            for (var fi = 0; fi < 12; fi++) {
                var fx = (W * 0.08) + ((fi * 83 + cutsceneTimer * 26) % (W * 0.88));
                var fy = (H * 0.14) + Math.sin(cutsceneTimer * 2.2 + fi) * 24 + (fi % 3) * 38;
                ctx.fillStyle = fi % 3 === 0 ? 'rgba(244, 114, 182, 0.85)' : (fi % 3 === 1 ? 'rgba(255, 46, 58, 0.8)' : 'rgba(250, 204, 21, 0.85)');
                ctx.font = '15px sans-serif';
                ctx.fillText(fi % 3 === 0 ? '🌸' : (fi % 3 === 1 ? '❤️' : '✨'), fx, fy);
            }

            var cx = W * 0.5;
            var cy = H * 0.74;

            // Caption film kecil di atas
            ctx.save();
            ctx.fillStyle = isMorningWedding ? 'rgba(255, 255, 255, 0.88)' : 'rgba(30, 27, 75, 0.75)';
            ctx.strokeStyle = isMorningWedding ? '#F472B6' : '#A78BFA';
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.roundRect(cx - 115, 14, 230, 24, 12);
            ctx.fill(); ctx.stroke();
            ctx.fillStyle = isMorningWedding ? '#1E407A' : '#FEF9C3';
            ctx.font = 'bold 11px sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(isMorningWedding ? '☀️ Keesokan Pagi — Hari Pernikahan 💍' : '✨ Malam Hari — Adegan Lamaran ✨', cx, 26.5);
            ctx.restore();

            if (!isMorningWedding) {
                // Tuan Putri menghadap ke KIRI (menatap Pahlawan yang melamar)
                ctx.save();
                ctx.translate(cx + 34, cy - 29);
                ctx.scale(-1, 1);
                draw2DPrincess(0, 0, t, false);
                ctx.restore();

                // Pahlawan berlutut satu lutut + jubah merah + senyum & pipi merona + kotak cincin
                ctx.save();
                ctx.translate(cx - 28, cy - 16);
                ctx.fillStyle = 'rgba(15, 23, 42, 0.25)';
                ctx.beginPath(); ctx.ellipse(0, 17, 18, 5, 0, 0, Math.PI * 2); ctx.fill();
                // Jubah merah
                ctx.fillStyle = '#EF4444';
                ctx.beginPath();
                ctx.moveTo(-6, -4); ctx.quadraticCurveTo(-20, 4, -18, 15); ctx.lineTo(-4, 13); ctx.closePath(); ctx.fill();
                // Kaki berlutut
                ctx.strokeStyle = '#1E407A'; ctx.lineWidth = 5; ctx.lineCap = 'round';
                ctx.beginPath();
                ctx.moveTo(-4, 8); ctx.lineTo(-8, 15); ctx.lineTo(-2, 15);
                ctx.moveTo(4, 8); ctx.lineTo(10, 10); ctx.lineTo(10, 15);
                ctx.stroke();
                // Badan & Kepala
                ctx.fillStyle = '#1E407A';
                ctx.beginPath(); ctx.roundRect(-10, -8, 20, 18, 7); ctx.fill();
                ctx.fillStyle = '#FFE0BD';
                ctx.beginPath(); ctx.arc(0, -18, 12, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#FF2E3A';
                ctx.beginPath(); ctx.arc(0, -22, 12.5, Math.PI, 0); ctx.fill();
                ctx.fillStyle = '#FACC15';
                ctx.beginPath(); ctx.ellipse(-7, -29, 5.5, 2.2, -0.5, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#0F172A';
                ctx.beginPath(); ctx.arc(5, -18, 2, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = 'rgba(244, 63, 94, 0.72)';
                ctx.beginPath(); ctx.arc(2, -14, 2.8, 0, Math.PI * 2); ctx.fill();
                ctx.strokeStyle = '#7C2D12'; ctx.lineWidth = 1.5;
                ctx.beginPath(); ctx.arc(7.5, -14.5, 2, 0.1, Math.PI * 0.85); ctx.stroke();
                // Tangan menyodorkan cincin
                ctx.strokeStyle = '#1E407A'; ctx.lineWidth = 4.6;
                ctx.beginPath(); ctx.moveTo(5, -2); ctx.lineTo(22, -6); ctx.stroke();
                ctx.fillStyle = '#FFE0BD';
                ctx.beginPath(); ctx.arc(23, -6, 3.3, 0, Math.PI * 2); ctx.fill();
                ctx.font = '16px sans-serif';
                ctx.fillText('💍', 22, -11);
                ctx.restore();

                if (cutsceneTimer < 2.4) {
                    drawDialogueBubble(cx - 28, cy - 64, 'Malam ini... maukah kamu menikah denganku? 💍', '#FF2E3A');
                } else {
                    drawDialogueBubble(cx + 34, cy - 72, 'Mauuu!! Besok pagi kita nikah!! ❤️😭', '#F472B6');
                }
            } else {
                // Karpet merah pernikahan
                ctx.fillStyle = '#FDA4AF';
                ctx.beginPath();
                ctx.moveTo(cx - 46, cy);
                ctx.lineTo(cx + 46, cy);
                ctx.lineTo(cx + 78, H);
                ctx.lineTo(cx - 78, H);
                ctx.closePath();
                ctx.fill();

                // Warga & Tamu Undangan Nikahan di kiri-kanan karpet merah ikut bersorak!
                var guests = [
                    { dx: -102, dy: -2,  shirt: '#38BDF8', hair: '#451A03', cheer: '👏' },
                    { dx: -136, dy: 8,   shirt: '#A78BFA', hair: '#78350F', cheer: '🥳' },
                    { dx: -172, dy: 1,   shirt: '#F59E0B', hair: '#1E293B', cheer: ''   },
                    { dx: -206, dy: 11,  shirt: '#EC4899', hair: '#92400E', cheer: '🎉' },
                    { dx: 102,  dy: -2,  shirt: '#14B8A6', hair: '#78350F', cheer: '👏' },
                    { dx: 136,  dy: 8,   shirt: '#F97316', hair: '#1E293B', cheer: '🎉' },
                    { dx: 172,  dy: 1,   shirt: '#6366F1', hair: '#451A03', cheer: ''   },
                    { dx: 206,  dy: 11,  shirt: '#FB7185', hair: '#92400E', cheer: '🥳' }
                ];
                for (var gi = 0; gi < guests.length; gi++) {
                    var g = guests[gi];
                    var gx = cx + g.dx * (isMobile ? 0.62 : 1);
                    if (gx < 18 || gx > W - 18) continue;
                    var gy = cy + g.dy - 14;
                    var gBounce = Math.abs(Math.sin(t * 7 + gi * 1.15)) * -4.5;
                    var faceDir = g.dx < 0 ? 1 : -1;

                    ctx.save();
                    ctx.translate(gx, gy);
                    ctx.fillStyle = 'rgba(15, 23, 42, 0.14)';
                    ctx.beginPath(); ctx.ellipse(0, 22, 11, 3.6, 0, 0, Math.PI * 2); ctx.fill();

                    ctx.save();
                    ctx.scale(faceDir, 1);
                    // Kaki
                    ctx.strokeStyle = '#334155'; ctx.lineWidth = 3.5; ctx.lineCap = 'round';
                    ctx.beginPath(); ctx.moveTo(-3, 12 + gBounce); ctx.lineTo(-4, 21); ctx.moveTo(3, 12 + gBounce); ctx.lineTo(4, 21); ctx.stroke();
                    // Baju pesta warna-warni
                    ctx.fillStyle = g.shirt;
                    ctx.beginPath(); ctx.roundRect(-8, -3 + gBounce, 16, 17, 5); ctx.fill();
                    // Tangan bersorak ke atas
                    var waveArm = Math.sin(t * 10 + gi) * 3;
                    ctx.strokeStyle = '#FFE0BD'; ctx.lineWidth = 3;
                    ctx.beginPath();
                    ctx.moveTo(-6, 1 + gBounce); ctx.lineTo(-12, -7 + gBounce + waveArm);
                    ctx.moveTo(6, 1 + gBounce); ctx.lineTo(12, -8 + gBounce - waveArm);
                    ctx.stroke();
                    // Kepala & rambut
                    ctx.fillStyle = g.hair;
                    ctx.beginPath(); ctx.arc(-1, -11 + gBounce, 9.6, 0, Math.PI * 2); ctx.fill();
                    ctx.fillStyle = '#FFE0BD';
                    ctx.beginPath(); ctx.arc(0.5, -10 + gBounce, 8.8, 0, Math.PI * 2); ctx.fill();
                    ctx.fillStyle = g.hair;
                    ctx.beginPath(); ctx.arc(0, -12 + gBounce, 9.2, Math.PI * 1.02, Math.PI * 1.98); ctx.fill();
                    // Mata & senyum bahagia
                    ctx.fillStyle = '#0F172A';
                    ctx.beginPath(); ctx.arc(3.5, -10 + gBounce, 1.5, 0, Math.PI * 2); ctx.fill();
                    ctx.strokeStyle = '#7C2D12'; ctx.lineWidth = 1.2;
                    ctx.beginPath(); ctx.arc(4.5, -7.8 + gBounce, 1.8, 0.1, Math.PI * 0.85); ctx.stroke();
                    ctx.restore();

                    if (g.cheer) {
                        ctx.font = '12px sans-serif';
                        ctx.textAlign = 'center';
                        ctx.fillText(g.cheer, 0, -25 + gBounce);
                    }
                    ctx.restore();
                }

                // Gazebo / Gerbang Bunga Pernikahan berpilar menancap di tanah
                ctx.strokeStyle = '#FFFBEB';
                ctx.lineWidth = 7;
                ctx.beginPath();
                ctx.moveTo(cx - 66, cy); ctx.lineTo(cx - 66, cy - 32);
                ctx.moveTo(cx + 66, cy); ctx.lineTo(cx + 66, cy - 32);
                ctx.stroke();
                ctx.strokeStyle = '#F472B6';
                ctx.lineWidth = 8;
                ctx.beginPath();
                ctx.arc(cx, cy - 32, 66, Math.PI, 0);
                ctx.stroke();
                ctx.font = '20px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('🌸', cx - 64, cy - 42);
                ctx.fillText('💐', cx, cy - 100);
                ctx.fillText('🌸', cx + 64, cy - 42);

                // Tuan Putri menghadap kiri menatap Pahlawan + veil pengantin putih
                ctx.save();
                ctx.translate(cx + 24, cy - 29);
                ctx.scale(-1, 1);
                draw2DPrincess(0, 0, t, false);
                ctx.fillStyle = 'rgba(255, 255, 255, 0.72)';
                ctx.beginPath();
                ctx.moveTo(-4, -22);
                ctx.quadraticCurveTo(-22, -10, -20, 18);
                ctx.lineTo(-8, 18);
                ctx.closePath();
                ctx.fill();
                ctx.restore();

                // Pahlawan berdiri gagah TANPA busur panah, bergandengan tangan dengan Putri!
                ctx.save();
                ctx.translate(cx - 24, cy - 29);
                ctx.fillStyle = 'rgba(15, 23, 42, 0.16)';
                ctx.beginPath(); ctx.ellipse(0, 30, 16, 5, 0, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#EF4444';
                ctx.beginPath(); ctx.moveTo(-6, -4); ctx.quadraticCurveTo(-20, 6, -17, 22); ctx.lineTo(-4, 18); ctx.closePath(); ctx.fill();
                ctx.strokeStyle = '#1E407A'; ctx.lineWidth = 5; ctx.lineCap = 'round';
                ctx.beginPath(); ctx.moveTo(-4, 18); ctx.lineTo(-5, 29); ctx.moveTo(4, 18); ctx.lineTo(5, 29); ctx.stroke();
                ctx.fillStyle = '#1E407A';
                ctx.beginPath(); ctx.roundRect(-11, -6, 22, 26, 8); ctx.fill();
                // Dasi kupu-kupu pengantin
                ctx.fillStyle = '#F43F5E';
                ctx.beginPath(); ctx.moveTo(2, -1); ctx.lineTo(8, -4); ctx.lineTo(8, 2); ctx.closePath(); ctx.fill();
                ctx.fillStyle = '#FFE0BD';
                ctx.beginPath(); ctx.arc(0, -16, 13, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#FF2E3A';
                ctx.beginPath(); ctx.arc(0, -20, 13.5, Math.PI, 0); ctx.fill();
                ctx.fillStyle = '#FACC15';
                ctx.beginPath(); ctx.ellipse(-8, -28, 6, 2.5, -0.6, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#0F172A';
                ctx.beginPath(); ctx.arc(5.5, -16, 2.1, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = 'rgba(244, 63, 94, 0.72)';
                ctx.beginPath(); ctx.arc(2.5, -12, 3.2, 0, Math.PI * 2); ctx.fill();
                ctx.strokeStyle = '#7C2D12'; ctx.lineWidth = 1.6;
                ctx.beginPath(); ctx.arc(8.5, -12, 2.2, 0.1, Math.PI * 0.85); ctx.stroke();
                // Tangan menggenggam tangan Putri di tengah
                ctx.strokeStyle = '#1E407A'; ctx.lineWidth = 4.6;
                ctx.beginPath(); ctx.moveTo(6, 3); ctx.lineTo(20, 9); ctx.stroke();
                ctx.fillStyle = '#FFE0BD';
                ctx.beginPath(); ctx.arc(22, 9, 3.6, 0, Math.PI * 2); ctx.fill();
                ctx.font = '13px sans-serif';
                ctx.fillText('❤️', 18, -4 - Math.sin(t * 5) * 3);
                ctx.restore();

                if (cutsceneTimer < 7.6) {
                    drawDialogueBubble(cx, cy - 116, 'Keesokan Pagi... Sah!! 🥳💍', '#1E407A');
                } else {
                    drawDialogueBubble(cx, cy - 116, 'Yuk bikin undangan digitalmu di SimpulTemu! 💌', '#FF2E3A');
                }
            }

            if (cutsceneTimer >= 10.6 && !gameOver) {
                gameOver = true;
                if (goTitleEl) goTitleEl.textContent = 'Selamat! Mereka Menikah! 💍🥳';
                if (goDescEl) goDescEl.innerHTML = 'Berhasil bertahan dari siang hingga pagi hari pernikahan! Skor: <span class="font-extrabold text-[#FF2E3A]">' + score + '</span>';
                if (overlayEl) overlayEl.classList.remove('hidden');
            }
            return;
        }

        // Gambar Tuan Putri di belakang & Karakter Pemanah 2D di depan melindunginya (termasuk offset loncat)
        draw2DPrincess(princess.x, princess.y + princess.jumpZ, t, (sulkingActive || princess.jumpZ < -2) ? false : player.isWalking, princess.jumpZ);
        var aimAng = Math.atan2(player.aimY - (player.y + player.jumpZ), player.aimX - player.x);
        draw2DArcher(player.x, player.y + player.jumpZ, aimAng, t, player.hurtTimer, player.jumpZ);

        // Pop-up chat bergantian antara Tuan Putri & Pahlawan
        function drawDialogueBubble(bx, by, text, strokeCol) {
            ctx.save();
            ctx.font = 'bold 11px sans-serif';
            var tw = ctx.measureText(text).width;
            var pw = tw + 16;
            var ph = 23;
            var rx = Math.max(8, Math.min(W - pw - 8, bx - pw / 2));
            var ry = by - ph;
            ctx.fillStyle = '#FFFFFF';
            ctx.strokeStyle = strokeCol;
            ctx.lineWidth = 1.8;
            ctx.beginPath();
            ctx.roundRect(rx, ry, pw, ph, 11);
            ctx.fill();
            ctx.stroke();
            var tailX = Math.max(rx + 10, Math.min(rx + pw - 10, bx));
            ctx.fillStyle = '#FFFFFF';
            ctx.beginPath();
            ctx.moveTo(tailX - 4, ry + ph - 1);
            ctx.lineTo(tailX, ry + ph + 5);
            ctx.lineTo(tailX + 4, ry + ph - 1);
            ctx.closePath();
            ctx.fill();
            ctx.fillStyle = '#1E407A';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(text, rx + pw / 2, ry + ph / 2 + 0.5);
            ctx.restore();
        }
        if (!activeReactive && !awaitingCarry) {
            chatTimer += dt * (player.isWalking ? 1.25 : 0.75);
        }
        if (!gameOver) {
            var ct = chatTimer;
            sulkingActive = awaitingCarry || (ct >= 74.5 && !carryDone);
            if (ct >= 55.5 && !princessCarried && !awaitingCarry && ct < 74.5) { holdingHands = true; }
            if (ct >= 78.0 && !carryDone && !awaitingCarry) {
                awaitingCarry = true;
                holdingHands = false;
                if (carryBtn) carryBtn.classList.remove('hidden');
            }

            // Cek antrean dialog reaktif dulu (chatTimer dijeda agar alur cerita tidak terlewat)
            if (!activeReactive && reactiveQueue.length > 0) {
                activeReactive = reactiveQueue.shift();
                if (activeReactive.praise) blushTimer = 3.0;
            }
            if (activeReactive) {
                activeReactive.dur -= dt;
                var rx = activeReactive.speaker === 'princess' ? princess.x + 2 : player.x + 6;
                var ry = (activeReactive.speaker === 'princess' ? princess.y : player.y) - 42;
                drawDialogueBubble(rx, ry, activeReactive.text, activeReactive.color);
                if (activeReactive.dur <= 0) activeReactive = null;
            } else if (awaitingCarry) {
                drawDialogueBubble(player.x + 6, player.y - 42, 'Eh jangan! Yaudah sini aku gendong! 🥹', '#FF2E3A');
            } else if (ct < 78.5) {
                // Alur Rapi: Sayang -> Cantik -> Lapar -> Gandeng Tangan -> Capek -> Ngambek -> Gendong!
                if (ct >= 2.0 && ct < 5.6) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, 'Kamu sayang aku ngga? 🥺', '#F472B6');
                } else if (ct >= 6.0 && ct < 9.6) {
                    drawDialogueBubble(player.x + 6, player.y - 42, 'Sayang banget dong! ❤️', '#FF2E3A');
                } else if (ct >= 12.5 && ct < 16.1) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, 'Beneran sayang aku kan? 🥹', '#F472B6');
                } else if (ct >= 16.5 && ct < 20.1) {
                    drawDialogueBubble(player.x + 6, player.y - 42, 'Iyaa sayang, ini lagi perang! 😅', '#FF2E3A');
                } else if (ct >= 23.0 && ct < 26.6) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, 'Kamu sayang aku ngga sih?! 😤', '#F472B6');
                } else if (ct >= 27.0 && ct < 30.8) {
                    drawDialogueBubble(player.x + 6, player.y - 42, 'YAA AMPUN nanya mulu! Fokus dong! 😑💢', '#D97706');
                } else if (ct >= 33.5 && ct < 37.1) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, 'Kalau monsternya lebih cantik dari aku? 😏', '#F472B6');
                } else if (ct >= 37.5 && ct < 41.1) {
                    drawDialogueBubble(player.x + 6, player.y - 42, 'Mana ada! Dia kan hijau! 🫠', '#FF2E3A');
                } else if (ct >= 43.5 && ct < 46.8) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, 'Aku lapar... 🥺', '#F472B6');
                } else if (ct >= 47.2 && ct < 50.8) {
                    drawDialogueBubble(player.x + 6, player.y - 42, 'Ya ampun, ini hutan, bukan restoran! 😩', '#D97706');
                } else if (ct >= 52.5 && ct < 55.8) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, 'Gandeng tangan aku dong... 🥹', '#F472B6');
                } else if (ct >= 56.2 && ct < 60.2) {
                    drawDialogueBubble(player.x + 6, player.y - 42, 'Nih! Tapi nembaknya pakai satu tangan ya! 🏹❤️', '#FF2E3A');
                } else if (ct >= 62.0 && ct < 65.2) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, 'Ini kapan sampenyaa? 😫', '#F472B6');
                } else if (ct >= 65.5 && ct < 68.2) {
                    drawDialogueBubble(player.x + 6, player.y - 42, 'Bentar lagi kok! 🏃', '#FF2E3A');
                } else if (ct >= 68.5 && ct < 71.2) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, 'Kaki aku capee... 🥺', '#F472B6');
                } else if (ct >= 71.5 && ct < 74.3) {
                    drawDialogueBubble(player.x + 6, player.y - 42, 'Bentar lagi kok, tahan ya!', '#FF2E3A');
                } else if (ct >= 74.5 && ct < 78.0) {
                    drawDialogueBubble(princess.x + 2, princess.y - 40, 'Ya udah, aku ngambek! Capek!! 😤', '#F472B6');
                }
            } else {
                // Babak 2+: Dialog lawak random seputar nikahan & monster!
                var extraT = ct - 78.5;
                var cycleIdx = Math.floor(extraT / 12.5);
                var phase = extraT % 12.5;
                if (cycleIdx !== lastBanterCycle) {
                    lastBanterCycle = cycleIdx;
                    var nextIdx = Math.floor(Math.random() * randomBanters.length);
                    if (nextIdx === activeBanterIdx) nextIdx = (nextIdx + 1) % randomBanters.length;
                    activeBanterIdx = nextIdx;
                }
                var pair = randomBanters[activeBanterIdx];
                if (phase >= 1.5 && phase < 5.5) {
                    drawDialogueBubble(princess.x + 2, princess.y - 42, pair[0], '#F472B6');
                } else if (phase >= 5.9 && phase < 10.1) {
                    drawDialogueBubble(player.x + 6, player.y - 42, pair[1], '#FF2E3A');
                    if (pair[0].indexOf('ganteng') !== -1) blushTimer = 0.25;
                }
            }
        }

        // Badge Level Panah di pojok kiri atas canvas
        ctx.save();
        ctx.fillStyle = 'rgba(255, 255, 255, 0.88)';
        ctx.strokeStyle = arrowLevel >= 4 ? '#F59E0B' : '#A78BFA';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.roundRect(12, 12, 92, 24, 12);
        ctx.fill();
        ctx.stroke();
        ctx.fillStyle = '#1E407A';
        ctx.font = 'bold 11px sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('🏹 Panah Lv.' + arrowLevel, 58, 24.5);
        ctx.restore();

        // Update & gambar item upgrade panah di jalan
        for (var ui = arrowUpgrades.length - 1; ui >= 0; ui--) {
            var upg = arrowUpgrades[ui];
            upg.x += upg.vx - worldDelta;
            var uBob = Math.sin(t * 5 + upg.phase) * 4;
            ctx.save();
            ctx.translate(upg.x, upg.y + uBob);
            var uGlow = ctx.createRadialGradient(0, 0, 4, 0, 0, 22);
            uGlow.addColorStop(0, 'rgba(250, 204, 21, 0.85)');
            uGlow.addColorStop(1, 'rgba(250, 204, 21, 0)');
            ctx.fillStyle = uGlow;
            ctx.beginPath(); ctx.arc(0, 0, 22, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#FFFFFF';
            ctx.strokeStyle = '#F59E0B';
            ctx.lineWidth = 2.2;
            ctx.beginPath(); ctx.arc(0, 0, 14, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
            ctx.font = '14px sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('🏹', 0, 0.5);
            ctx.fillStyle = '#D97706';
            ctx.font = 'bold 9px sans-serif';
            ctx.fillText('UP!', 0, -18);
            ctx.restore();

            if (!gameOver && Math.hypot(upg.x - player.x, upg.y - player.y) < 30) {
                arrowLevel = Math.min(4, arrowLevel + 1);
                var label = arrowLevel === 2 ? '🏹 Panah Ganda (Lv.2)!' : (arrowLevel === 3 ? '🏹 Panah Tiga (Lv.3)!' : '⚡ Panah Emas Max (Lv.4)!');
                popups.push({ x: player.x, y: player.y - 38, text: label, life: 1.5 });
                for (var up = 0; up < 10; up++) {
                    var ua = (up / 10) * Math.PI * 2;
                    particles.push({ x: upg.x, y: upg.y, vx: Math.cos(ua) * 3, vy: Math.sin(ua) * 3, color: '#FACC15', size: 4, life: 1 });
                }
                arrowUpgrades.splice(ui, 1);
            } else if (upg.x < -30) {
                arrowUpgrades.splice(ui, 1);
            }
        }

        // Update & gambar item nyawa di jalan (hanya memulihkan nyawa yang hilang, maks tetap 3)
        for (var li = lifePickups.length - 1; li >= 0; li--) {
            var lp = lifePickups[li];
            lp.x += lp.vx - worldDelta;
            var lBob = Math.sin(t * 5 + lp.phase) * 4;
            ctx.save();
            ctx.translate(lp.x, lp.y + lBob);
            var lGlow = ctx.createRadialGradient(0, 0, 4, 0, 0, 22);
            lGlow.addColorStop(0, 'rgba(244, 63, 94, 0.75)');
            lGlow.addColorStop(1, 'rgba(244, 63, 94, 0)');
            ctx.fillStyle = lGlow;
            ctx.beginPath(); ctx.arc(0, 0, 22, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#FFFFFF';
            ctx.strokeStyle = '#F43F5E';
            ctx.lineWidth = 2.2;
            ctx.beginPath(); ctx.arc(0, 0, 14, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
            ctx.font = '14px sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('❤️', 0, 0.5);
            ctx.fillStyle = '#E11D48';
            ctx.font = 'bold 9px sans-serif';
            ctx.fillText('+1', 0, -18);
            ctx.restore();

            if (!gameOver && Math.hypot(lp.x - player.x, lp.y - player.y) < 30) {
                if (lives < 3) {
                    lives = Math.min(3, lives + 1);
                    updateHud();
                    popups.push({ x: player.x, y: player.y - 38, text: '❤️ +1 Nyawa!', life: 1.4 });
                } else {
                    popups.push({ x: player.x, y: player.y - 38, text: '❤️ Nyawa Penuh!', life: 1.2 });
                }
                for (var lpi = 0; lpi < 10; lpi++) {
                    var la = (lpi / 10) * Math.PI * 2;
                    particles.push({ x: lp.x, y: lp.y, vx: Math.cos(la) * 3, vy: Math.sin(la) * 3, color: '#FB7185', size: 4, life: 1 });
                }
                lifePickups.splice(li, 1);
            } else if (lp.x < -30) {
                lifePickups.splice(li, 1);
            }
        }

        // Update & gambar panah
        for (var ai = arrows.length - 1; ai >= 0; ai--) {
            var ar = arrows[ai];
            ar.x += ar.vx;
            ar.y += ar.vy;
            var ang = Math.atan2(ar.vy, ar.vx);

            ctx.save();
            ctx.translate(ar.x, ar.y);
            ctx.rotate(ang);
            ctx.strokeStyle = ar.super ? '#FACC15' : '#F59E0B';
            ctx.lineWidth = ar.super ? 4.2 : 3.5;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(-16, 0); ctx.lineTo(12, 0);
            ctx.stroke();
            ctx.fillStyle = ar.super ? '#EC4899' : '#FF2E3A';
            ctx.beginPath();
            ctx.moveTo(16, 0); ctx.lineTo(7, -5); ctx.lineTo(7, 5); ctx.closePath();
            ctx.fill();
            ctx.restore();

            var hit = false;
            for (var mi = monsters.length - 1; mi >= 0; mi--) {
                var mo = monsters[mi];
                if (Math.hypot(ar.x - mo.x, ar.y - mo.y) < mo.r + 10) {
                    mo.hp -= (ar.dmg || 1);
                    mo.hitFlash = 0.12;
                    hit = true;
                    if (mo.hp <= 0) {
                        var pts = mo.kind === 'boss' ? 5 : (mo.kind === 'bat' ? 2 : 1);
                        score += pts;
                        totalKills += 1;
                        comboKills += 1;
                        updateHud();

                        popups.push({ x: mo.x, y: mo.y - 12, text: '+' + pts, life: 1 });
                        for (var p = 0; p < 12; p++) {
                            var pa = (p / 12) * Math.PI * 2;
                            var ps = 2 + Math.random() * 3.5;
                            particles.push({
                                x: mo.x, y: mo.y,
                                vx: Math.cos(pa) * ps, vy: Math.sin(pa) * ps,
                                color: mo.kind === 'boss' ? '#FACC15' : (mo.kind === 'bat' ? '#A78BFA' : '#34D399'),
                                size: 4 + Math.random() * 2.5, life: 1
                            });
                        }
                        monsters.splice(mi, 1);
                    }
                    break;
                }
            }
            if (hit || ar.x > W + 30 || ar.y < -30 || ar.y > H + 30) {
                if (!hit) {
                    comboKills = 0;
                }
                arrows.splice(ai, 1);
            }
        }

        // Update sandal lemparan diam-diam dari Tuan Putri!
        for (var si = sandals.length - 1; si >= 0; si--) {
            var sd = sandals[si];
            sd.x += sd.vx;
            sd.y += sd.vy;
            sd.vy += 0.28;
            sd.rot += 0.35;
            ctx.save();
            ctx.translate(sd.x, sd.y);
            ctx.rotate(sd.rot);
            ctx.fillStyle = '#F472B6';
            ctx.strokeStyle = '#BE185D';
            ctx.lineWidth = 1.4;
            ctx.beginPath();
            ctx.roundRect(-7, -3.5, 14, 7, 3.5);
            ctx.fill();
            ctx.stroke();
            ctx.restore();

            var sHit = false;
            for (var smi = monsters.length - 1; smi >= 0; smi--) {
                var smo = monsters[smi];
                if (Math.hypot(sd.x - smo.x, sd.y - smo.y) < smo.r + 12) {
                    smo.hp -= 1;
                    smo.hitFlash = 0.15;
                    sHit = true;
                    if (smo.hp <= 0) {
                        score += 1;
                        updateHud();
                        popups.push({ x: smo.x, y: smo.y - 12, text: 'BONK! +1', life: 1 });
                        monsters.splice(smi, 1);
                    }
                    break;
                }
            }
            if (sHit || sd.y > H + 20 || sd.x > W + 20) {
                sandals.splice(si, 1);
            }
        }

        // Update & gambar monster (menargetkan Tuan Putri!)
        for (var mi2 = monsters.length - 1; mi2 >= 0; mi2--) {
            var m = monsters[mi2];
            m.x += m.vx - worldDelta;

            // Monster perlahan mengarah ke posisi Y Tuan Putri
            var dyToPrincess = princess.y - m.y;
            if (m.kind === 'bat') {
                m.y += Math.sign(dyToPrincess) * Math.min(Math.abs(dyToPrincess), 55 * dt) + Math.sin(t * 5 + m.phase) * 0.9;
            } else {
                m.y += Math.sign(dyToPrincess) * Math.min(Math.abs(dyToPrincess), 32 * dt);
                m.y = Math.max(getGrassMinY(), Math.min(getGrassMaxY(), m.y));
            }

            if (m.hitFlash > 0) m.hitFlash -= dt;
            draw2DMonster(m, t);

            // Tuan Putri diam-diam melempar sandal jika monster hampir menyentuh pahlawan!
            if (!gameOver && sandalCooldown <= 0 && m.x > player.x + 22 && m.x < player.x + 68 && Math.abs(m.y - player.y) < 42) {
                sandalCooldown = 9;
                sandals.push({
                    x: princess.x + 10,
                    y: princess.y - 6,
                    vx: (m.x - princess.x) * 0.08,
                    vy: -5.2,
                    rot: 0
                });
            }

            var hitHero = Math.hypot(m.x - player.x, m.y - (player.y + player.jumpZ)) < m.r + 18;
            var hitPrincess = !princessCarried && Math.hypot(m.x - princess.x, m.y - (princess.y + princess.jumpZ)) < m.r + 16;

            if (!gameOver && hitPrincess) {
                monsters.splice(mi2, 1);
                princess.life = 0;
                updateHud();
                gameOver = true;
                if (goTitleEl) goTitleEl.textContent = 'SIAPA YANG BERANI NYENTUH PUTRIKU?! 😡🔥';
                if (goDescEl) goDescEl.innerHTML = 'Monster berhasil menyentuh Tuan Putri! Skor: <span class="font-extrabold text-[#FF2E3A]">' + score + '</span>';
                if (overlayEl) overlayEl.classList.remove('hidden');
            } else if (!gameOver && hitHero) {
                monsters.splice(mi2, 1);
                if (player.hurtTimer <= 0) {
                    lives -= 1;
                    comboKills = 0;
                    player.hurtTimer = 0.8;
                    updateHud();
                    if (lives <= 0) {
                        gameOver = true;
                        if (goTitleEl) goTitleEl.textContent = 'Pahlawan Tumbang!';
                        if (goDescEl) goDescEl.innerHTML = 'Skor akhir kamu: <span class="font-extrabold text-[#FF2E3A]">' + score + '</span>';
                        if (overlayEl) overlayEl.classList.remove('hidden');
                    }
                }
            } else if (m.x < -30) {
                monsters.splice(mi2, 1);
            }
        }

        // Partikel & Popup skor
        for (var pi = particles.length - 1; pi >= 0; pi--) {
            var pt = particles[pi];
            pt.x += pt.vx; pt.y += pt.vy; pt.life -= 0.035;
            if (pt.life <= 0) { particles.splice(pi, 1); continue; }
            ctx.globalAlpha = pt.life;
            ctx.fillStyle = pt.color;
            ctx.beginPath(); ctx.arc(pt.x, pt.y, pt.size, 0, Math.PI * 2); ctx.fill();
            ctx.globalAlpha = 1;
        }
        for (var ti = popups.length - 1; ti >= 0; ti--) {
            var pop = popups[ti];
            pop.y -= 1.0; pop.life -= 0.025;
            if (pop.life <= 0) { popups.splice(ti, 1); continue; }
            ctx.globalAlpha = pop.life;
            ctx.fillStyle = '#1E407A';
            ctx.font = 'bold 16px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(pop.text, pop.x, pop.y);
            ctx.globalAlpha = 1;
        }
    }

    window.startMonsterGameIfReady = function() {
        lastTime = performance.now();
    };
    requestAnimationFrame(renderMonsterLoop);
})();

// Background Ruangan & Panggung Nikah 3D Gaya Kartun di Hero Beranda
window.addEventListener('load', function() {
    var canvas = document.getElementById('hero-wedding-stage-3d');
    if (!canvas || typeof THREE === 'undefined' || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
        return;
    }

    var host = canvas.parentElement;
    var renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: window.innerWidth >= 640, powerPreference: 'low-power' });
    } catch (e) {
        return;
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, window.innerWidth < 768 ? 1.25 : 1.5));

    var scene = new THREE.Scene();
    var camera = new THREE.PerspectiveCamera(44, 1, 0.1, 60);
    camera.position.set(2.2, 4.25, 6.8);

    var isPortraitViewport = false;
    function syncStageSize() {
        var w = host ? host.clientWidth : window.innerWidth;
        var h = host ? host.clientHeight : 640;
        isPortraitViewport = w < h;
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isPortraitViewport ? 1.25 : 1.5));
        renderer.setSize(w, h, false);
        camera.aspect = w / Math.max(1, h);
        camera.fov = isPortraitViewport ? 62 : 44;
        camera.position.z = isPortraitViewport ? 7.4 : 6.8;
        camera.updateProjectionMatrix();
    }
    syncStageSize();
    window.addEventListener('resize', syncStageSize, { passive: true });

    // Pencahayaan kartun seimbang agar warna panggung, karpet & sofa tidak silau memutih
    scene.add(new THREE.AmbientLight(0xffffff, 0.62));
    var dirLight = new THREE.DirectionalLight(0xfffbeb, 0.72);
    dirLight.position.set(4, 8, 6);
    scene.add(dirLight);
    var pinkFill = new THREE.DirectionalLight(0xfbcfe8, 0.35);
    pinkFill.position.set(-5, 4, 3);
    scene.add(pinkFill);

    // Grup ruangan & panggung digeser ke kanan, dilihat dari atas kanan menghadap tengah-kiri
    var stageGroup = new THREE.Group();
    stageGroup.position.set(2.45, -0.15, -0.4);
    stageGroup.rotation.y = -0.22;
    scene.add(stageGroup);

    // Lantai teras bukit SOLID (tidak transparan) + ketebalan dek teras agar bukit tidak tembus ke atas ubin
    var floorMat = new THREE.MeshStandardMaterial({ color: 0xe0f2fe, roughness: 0.85 });
    var floor = new THREE.Mesh(new THREE.BoxGeometry(14.8, 0.42, 9.8), floorMat);
    floor.position.set(0.0, -1.86, -3.3);
    stageGroup.add(floor);

    var grid = new THREE.GridHelper(14.2, 12, 0x60a5fa, 0x93c5fd);
    grid.scale.set(1, 1, 9.4 / 14.2);
    grid.position.set(0.0, -1.64, -3.3);
    grid.material.opacity = 0.48;
    grid.material.transparent = true;
    stageGroup.add(grid);

    // Karpet merah muda coral pekat + lis emas menempel rapat ke tangga panggung
    var carpet = new THREE.Mesh(
        new THREE.BoxGeometry(2.5, 0.06, 9.8),
        new THREE.MeshStandardMaterial({ color: 0xf43f5e, roughness: 0.7 })
    );
    carpet.position.set(0, -1.61, -0.4);
    stageGroup.add(carpet);
    var trimGeo = new THREE.BoxGeometry(0.11, 0.07, 9.8);
    var trimMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.45 });
    var trimL = new THREE.Mesh(trimGeo, trimMat);
    trimL.position.set(-1.25, -1.61, -0.4);
    var trimR = new THREE.Mesh(trimGeo, trimMat);
    trimR.position.set(1.25, -1.61, -0.4);
    stageGroup.add(trimL, trimR);

    // Panggung pelaminan persegi bertingkat 2 (warna lebih tegas agar tidak memutih kena cahaya atas)
    var step1 = new THREE.Mesh(
        new THREE.BoxGeometry(7.2, 0.28, 4.0),
        new THREE.MeshStandardMaterial({ color: 0xc084fc, roughness: 0.72 })
    );
    step1.position.set(0, -1.50, -6.2);
    stageGroup.add(step1);

    var step2 = new THREE.Mesh(
        new THREE.BoxGeometry(6.3, 0.26, 3.4),
        new THREE.MeshStandardMaterial({ color: 0xf472b6, roughness: 0.70 })
    );
    step2.position.set(0, -1.23, -6.3);
    stageGroup.add(step2);

    // Permadani / karpet panggung berdetail di bawah sofa (bingkai pink, list emas, motif sudut & rumbai)
    var rugGroup = new THREE.Group();
    rugGroup.position.set(0, -1.09, -6.15);
    var rugBorderMat = new THREE.MeshStandardMaterial({ color: 0xfda4af, roughness: 0.78 });
    var rugGoldMat = new THREE.MeshStandardMaterial({ color: 0xfbbf24, roughness: 0.5 });
    var rugBodyMat = new THREE.MeshStandardMaterial({ color: 0xfef3c7, roughness: 0.82 });
    var rugPatternMat = new THREE.MeshStandardMaterial({ color: 0xf9a8d4, roughness: 0.75 });
    var rugFringeMat = new THREE.MeshStandardMaterial({ color: 0xfde68a, roughness: 0.85 });

    var rugOuter = new THREE.Mesh(new THREE.BoxGeometry(3.6, 0.028, 2.2), rugBorderMat);
    var rugGoldFrame = new THREE.Mesh(new THREE.BoxGeometry(3.36, 0.032, 1.96), rugGoldMat);
    var rugInner = new THREE.Mesh(new THREE.BoxGeometry(3.22, 0.036, 1.82), rugBodyMat);
    var rugCenterBand = new THREE.Mesh(new THREE.BoxGeometry(2.45, 0.039, 1.18), rugPatternMat);
    var rugCenterCore = new THREE.Mesh(new THREE.BoxGeometry(2.26, 0.041, 1.00), rugBodyMat);
    rugGroup.add(rugOuter, rugGoldFrame, rugInner, rugCenterBand, rugCenterCore);

    // Motif belah ketupat di 4 sudut karpet & tengah depan
    var rugCorners = [
        { x: -1.32, z: -0.66 }, { x: 1.32, z: -0.66 },
        { x: -1.32, z:  0.66 }, { x: 1.32, z:  0.66 },
        { x:  0.00, z:  0.74 }
    ];
    for (var rc = 0; rc < rugCorners.length; rc++) {
        var rMotif = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.044, 0.16), rugGoldMat);
        rMotif.position.set(rugCorners[rc].x, 0, rugCorners[rc].z);
        rMotif.rotation.y = Math.PI / 4;
        rugGroup.add(rMotif);
    }

    // Rumbai-rumbai halus di tepi depan & belakang karpet
    var fringeGeo = new THREE.BoxGeometry(0.055, 0.014, 0.10);
    for (var fx = -1.68; fx <= 1.68; fx += 0.14) {
        var frFront = new THREE.Mesh(fringeGeo, rugFringeMat);
        frFront.position.set(fx, -0.005, 1.14);
        var frBack = new THREE.Mesh(fringeGeo, rugFringeMat);
        frBack.position.set(fx, -0.005, -1.14);
        rugGroup.add(frFront, frBack);
    }
    stageGroup.add(rugGroup);

    // Helper membuat Bunga Kartun 3D Kecil & Rimbun + Daun Hijau Terlihat Jelas di Sekitarnya
    var petalGeo3D = new THREE.SphereGeometry(0.082, 10, 8);
    var centerGeo3D = new THREE.SphereGeometry(0.052, 10, 8);
    var leafGeo3D = new THREE.SphereGeometry(0.11, 10, 8);
    var leafMat3D = new THREE.MeshStandardMaterial({ color: 0x22c55e, roughness: 0.55 });
    var darkLeafMat3D = new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.6 });
    var centerMat3D = new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.35 });

    function makeSingleFlower(petalColor, sizeScale) {
        var fg = new THREE.Group();
        var pMat = new THREE.MeshStandardMaterial({ color: petalColor, roughness: 0.4 });
        for (var p = 0; p < 5; p++) {
            var pa = (p / 5) * Math.PI * 2;
            var pet = new THREE.Mesh(petalGeo3D, pMat);
            pet.scale.set(0.95, 1.15, 0.40);
            pet.rotation.z = pa - Math.PI / 2;
            pet.position.set(Math.cos(pa) * 0.095, Math.sin(pa) * 0.095, 0);
            fg.add(pet);
        }
        var ctr = new THREE.Mesh(centerGeo3D, centerMat3D);
        ctr.scale.set(1, 1, 0.65);
        ctr.position.z = 0.035;
        fg.add(ctr);
        fg.scale.set(sizeScale, sizeScale, sizeScale);
        return fg;
    }

    function addFlowerCluster(cx, cy, cz, scale, count) {
        var cluster = new THREE.Group();
        var petalCols = [0xf472b6, 0xfb7185, 0xfda4af, 0xfecdd3, 0xfde68a];
        var numFlowers = Math.max(4, Math.min(7, Math.round(count / 2)));
        // Daun hijau menyebar keluar di sekeliling bunga agar terlihat rimbun
        for (var l = 0; l < 6; l++) {
            var la = (l / 6) * Math.PI * 2 + 0.25;
            var lf = new THREE.Mesh(leafGeo3D, l % 2 === 0 ? leafMat3D : darkLeafMat3D);
            lf.scale.set(1.55 * scale, 0.50 * scale, 0.32 * scale);
            lf.rotation.z = la;
            lf.position.set(Math.cos(la) * 0.34 * scale, Math.sin(la) * 0.16 * scale, -0.04);
            cluster.add(lf);
        }
        for (var i = 0; i < numFlowers; i++) {
            var spread = numFlowers === 1 ? 0 : ((i / (numFlowers - 1)) - 0.5) * 0.68 * scale;
            var rowY = (i % 2 === 0 ? -0.04 : 0.07) * scale;
            var fl = makeSingleFlower(petalCols[i % petalCols.length], (i % 2 === 0 ? 0.82 : 0.72) * scale);
            fl.position.set(spread, rowY, 0.03 + (i % 2) * 0.03 * scale);
            fl.rotation.x = -0.15;
            cluster.add(fl);
        }
        cluster.position.set(cx, cy, cz);
        stageGroup.add(cluster);
    }

    // Backdrop 3 Bagian Lurus dengan Panel Pink Lembut, Bingkai Emas, Lampu Hias & Tirai Peach
    var pillarMat = new THREE.MeshStandardMaterial({ color: 0xf3ede4, roughness: 0.58 });
    var drapeMat = new THREE.MeshStandardMaterial({ color: 0xf4a261, roughness: 0.72 });
    var sheerMat = new THREE.MeshStandardMaterial({ color: 0xfce7f3, roughness: 0.82 });
    var frameAccentMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.4, metalness: 0.25 });

    // Panel tirai belakang berwarna pink pastel lembut + panel sayap kiri-kanan berdekorasi + lampu hias
    var backSheer = new THREE.Mesh(new THREE.PlaneGeometry(7.0, 3.15), sheerMat);
    backSheer.position.set(0, 0.48, -7.65);
    var innerPanelMat = new THREE.MeshStandardMaterial({ color: 0xfbcfe8, roughness: 0.8 });
    var centerInnerFrame = new THREE.Mesh(new THREE.BoxGeometry(3.3, 2.75, 0.05), innerPanelMat);
    centerInnerFrame.position.set(0, 0.52, -7.60);
    var leftWingPanel = new THREE.Mesh(new THREE.BoxGeometry(1.55, 2.25, 0.05), innerPanelMat);
    leftWingPanel.position.set(-2.72, 0.14, -7.60);
    var rightWingPanel = new THREE.Mesh(new THREE.BoxGeometry(1.55, 2.25, 0.05), innerPanelMat);
    rightWingPanel.position.set(2.72, 0.14, -7.60);
    var fairyMat = new THREE.MeshStandardMaterial({ color: 0xfef08a, emissive: 0xfacc15, emissiveIntensity: 0.65, roughness: 0.3 });
    var fairyGeo = new THREE.SphereGeometry(0.06, 8, 8);
    for (var fli = -4; fli <= 4; fli++) {
        var fairy = new THREE.Mesh(fairyGeo, fairyMat);
        fairy.position.set(fli * 0.36, 1.88 - Math.abs(fli) * 0.04, -7.42);
        stageGroup.add(fairy);
    }
    var wingFairyXs = [-3.25, -2.75, -2.25, 2.25, 2.75, 3.25];
    for (var wf = 0; wf < wingFairyXs.length; wf++) {
        var wFairy = new THREE.Mesh(fairyGeo, fairyMat);
        wFairy.position.set(wingFairyXs[wf], 1.18, -7.42);
        stageGroup.add(wFairy);
    }
    stageGroup.add(backSheer, centerInnerFrame, leftWingPanel, rightWingPanel);

    // Dekorasi lengkung emas cerah + corak bunga-bunga di dinding belakang sofa
    var archGoldMat = new THREE.MeshStandardMaterial({ color: 0xfde047, emissive: 0xfacc15, emissiveIntensity: 0.12, roughness: 0.34, metalness: 0.08 });
    var archGroup = new THREE.Group();
    archGroup.position.set(0, 0.72, -7.52);
    var archRadius = 1.02;
    var archRing = new THREE.Mesh(new THREE.TorusGeometry(archRadius, 0.068, 10, 28, Math.PI), archGoldMat);
    archGroup.add(archRing);
    var archInnerRing = new THREE.Mesh(new THREE.TorusGeometry(archRadius - 0.11, 0.030, 8, 26, Math.PI), pillarMat);
    archInnerRing.position.z = -0.01;
    archGroup.add(archInnerRing);
    var archPostGeo = new THREE.CylinderGeometry(0.068, 0.068, 1.80, 10);
    var archLeftPost = new THREE.Mesh(archPostGeo, archGoldMat);
    archLeftPost.position.set(-archRadius, -0.90, 0);
    var archRightPost = new THREE.Mesh(archPostGeo, archGoldMat);
    archRightPost.position.set(archRadius, -0.90, 0);
    var archInnerPostGeo = new THREE.CylinderGeometry(0.030, 0.030, 1.80, 8);
    var archInnerLeftPost = new THREE.Mesh(archInnerPostGeo, pillarMat);
    archInnerLeftPost.position.set(-(archRadius - 0.11), -0.90, -0.01);
    var archInnerRightPost = new THREE.Mesh(archInnerPostGeo, pillarMat);
    archInnerRightPost.position.set(archRadius - 0.11, -0.90, -0.01);
    archGroup.add(archLeftPost, archRightPost, archInnerLeftPost, archInnerRightPost);

    // Rangkaian bunga & daun mengikuti lengkungan di dinding belakang sofa
    var archPetalCols = [0xf472b6, 0xfef08a, 0xfb7185, 0xffffff, 0xfda4af];
    var archFlowerCount = 11;
    for (var af = 0; af < archFlowerCount; af++) {
        var theta = 0.18 + (af / (archFlowerCount - 1)) * (Math.PI - 0.36);
        var fx = Math.cos(theta) * (archRadius + 0.01);
        var fy = Math.sin(theta) * (archRadius + 0.01);
        var leafL = new THREE.Mesh(leafGeo3D, af % 2 === 0 ? leafMat3D : darkLeafMat3D);
        leafL.scale.set(1.15, 0.42, 0.25);
        leafL.rotation.z = theta + 0.55;
        leafL.position.set(fx - Math.cos(theta) * 0.05, fy - Math.sin(theta) * 0.05, 0.02);
        archGroup.add(leafL);
        var leafR = new THREE.Mesh(leafGeo3D, af % 2 === 0 ? darkLeafMat3D : leafMat3D);
        leafR.scale.set(1.10, 0.40, 0.25);
        leafR.rotation.z = theta - 0.55;
        leafR.position.set(fx + Math.cos(theta) * 0.04, fy + Math.sin(theta) * 0.04, 0.02);
        archGroup.add(leafR);
        var archFl = makeSingleFlower(archPetalCols[af % archPetalCols.length], af % 2 === 0 ? 0.68 : 0.56);
        archFl.position.set(fx, fy, 0.075);
        archGroup.add(archFl);
    }

    // Corak bunga-bunga lembut di dalam panel dinding belakang sofa
    var wallMotifs = [
        { x: -0.56, y: 0.46, s: 0.54, c: 0xf9a8d4 },
        { x:  0.56, y: 0.46, s: 0.54, c: 0xf9a8d4 },
        { x:  0.00, y: 0.66, s: 0.62, c: 0xfde68a },
        { x: -0.36, y: 0.14, s: 0.46, c: 0xffffff },
        { x:  0.36, y: 0.14, s: 0.46, c: 0xffffff },
        { x: -0.68, y: -0.18, s: 0.42, c: 0xfda4af },
        { x:  0.68, y: -0.18, s: 0.42, c: 0xfda4af }
    ];
    for (var wm = 0; wm < wallMotifs.length; wm++) {
        var m = wallMotifs[wm];
        var mLeaf1 = new THREE.Mesh(leafGeo3D, leafMat3D);
        mLeaf1.scale.set(0.95 * m.s, 0.36 * m.s, 0.16 * m.s);
        mLeaf1.rotation.z = 0.5;
        mLeaf1.position.set(m.x - 0.08 * m.s, m.y - 0.05 * m.s, -0.045);
        var mLeaf2 = new THREE.Mesh(leafGeo3D, darkLeafMat3D);
        mLeaf2.scale.set(0.95 * m.s, 0.36 * m.s, 0.16 * m.s);
        mLeaf2.rotation.z = -0.5;
        mLeaf2.position.set(m.x + 0.08 * m.s, m.y - 0.05 * m.s, -0.045);
        var mFl = makeSingleFlower(m.c, m.s);
        mFl.position.set(m.x, m.y, -0.03);
        archGroup.add(mLeaf1, mLeaf2, mFl);
    }
    stageGroup.add(archGroup);

    // 4 Pilar kotak beralur & berukir (2 tengah tinggi, 2 sayap luar)
    var pillarCarveMat = new THREE.MeshStandardMaterial({ color: 0xd6cbb9, roughness: 0.62 });
    var pillarTrimMat = new THREE.MeshStandardMaterial({ color: 0xc5b8a5, roughness: 0.58 });
    pillarMat.color.setHex(0xeae2d6);

    var innerPillarGeo = new THREE.BoxGeometry(0.38, 3.25, 0.34);
    var outerPillarGeo = new THREE.BoxGeometry(0.34, 2.50, 0.30);
    var pPositions = [
        { x: -1.85, y: 0.52, w: 0.38, h: 3.25, d: 0.34, geo: innerPillarGeo },
        { x:  1.85, y: 0.52, w: 0.38, h: 3.25, d: 0.34, geo: innerPillarGeo },
        { x: -3.55, y: 0.15, w: 0.34, h: 2.50, d: 0.30, geo: outerPillarGeo },
        { x:  3.55, y: 0.15, w: 0.34, h: 2.50, d: 0.30, geo: outerPillarGeo }
    ];
    for (var pi = 0; pi < pPositions.length; pi++) {
        var pCfg = pPositions[pi];
        var pGrp = new THREE.Group();
        pGrp.position.set(pCfg.x, pCfg.y, -7.35);

        var pm = new THREE.Mesh(pCfg.geo, pillarMat);
        pGrp.add(pm);

        // Alas bawah & mahkota atas pilar (list profil lebih gelap)
        var capBase = new THREE.Mesh(new THREE.BoxGeometry(pCfg.w + 0.08, 0.14, pCfg.d + 0.08), pillarCarveMat);
        capBase.position.y = -pCfg.h / 2 + 0.07;
        var capTop = new THREE.Mesh(new THREE.BoxGeometry(pCfg.w + 0.08, 0.14, pCfg.d + 0.08), pillarCarveMat);
        capTop.position.y = pCfg.h / 2 - 0.07;
        var capNeck = new THREE.Mesh(new THREE.BoxGeometry(pCfg.w + 0.04, 0.06, pCfg.d + 0.04), pillarTrimMat);
        capNeck.position.y = pCfg.h / 2 - 0.18;
        pGrp.add(capBase, capTop, capNeck);

        // Alur ukiran vertikal & panel bingkai depan pilar
        var panelBack = new THREE.Mesh(new THREE.BoxGeometry(pCfg.w * 0.68, pCfg.h * 0.74, 0.02), pillarCarveMat);
        panelBack.position.z = pCfg.d / 2 + 0.008;
        pGrp.add(panelBack);

        var fluteOffsets = [-pCfg.w * 0.18, 0, pCfg.w * 0.18];
        for (var fl = 0; fl < fluteOffsets.length; fl++) {
            var flute = new THREE.Mesh(new THREE.BoxGeometry(0.032, pCfg.h * 0.66, 0.022), pillarTrimMat);
            flute.position.set(fluteOffsets[fl], 0, pCfg.d / 2 + 0.016);
            pGrp.add(flute);
        }

        // Ornamen ukiran belah ketupat kecil di bagian atas & bawah panel pilar
        var motifYs = [pCfg.h * 0.22, -pCfg.h * 0.22];
        for (var my = 0; my < motifYs.length; my++) {
            var diamond = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.11, 0.028), pillarTrimMat);
            diamond.position.set(0, motifYs[my], pCfg.d / 2 + 0.024);
            diamond.rotation.z = Math.PI / 4;
            pGrp.add(diamond);
        }

        stageGroup.add(pGrp);
    }

    // Balok horizontal lurus di atas tengah & sayap kiri/kanan + list ukiran bawah
    var centerBeam = new THREE.Mesh(new THREE.BoxGeometry(4.2, 0.24, 0.42), pillarMat);
    centerBeam.position.set(0, 2.18, -7.32);
    var centerBeamTrim = new THREE.Mesh(new THREE.BoxGeometry(4.22, 0.06, 0.45), pillarCarveMat);
    centerBeamTrim.position.set(0, 2.08, -7.32);
    var leftBeam = new THREE.Mesh(new THREE.BoxGeometry(1.9, 0.20, 0.36), pillarMat);
    leftBeam.position.set(-2.78, 1.44, -7.32);
    var leftBeamTrim = new THREE.Mesh(new THREE.BoxGeometry(1.92, 0.05, 0.39), pillarCarveMat);
    leftBeamTrim.position.set(-2.78, 1.35, -7.32);
    var rightBeam = leftBeam.clone();
    rightBeam.position.set(2.78, 1.44, -7.32);
    var rightBeamTrim = leftBeamTrim.clone();
    rightBeamTrim.position.set(2.78, 1.35, -7.32);
    stageGroup.add(centerBeam, centerBeamTrim, leftBeam, leftBeamTrim, rightBeam, rightBeamTrim);

    // Tirai peach berlipit (pleated folds) + pita pengikat emas di pinggang
    var tieGoldMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.35, metalness: 0.3 });
    var drapeDarkMat = new THREE.MeshStandardMaterial({ color: 0xea8c4a, roughness: 0.75 });
    function addTiedCurtain(topX, topY, waistX, waistY, botX, botY, zPos) {
        var foldOffsets = [-0.09, 0, 0.09];
        for (var f = 0; f < foldOffsets.length; f++) {
            var off = foldOffsets[f];
            var mat = f === 1 ? drapeMat : drapeDarkMat;
            var upper = new THREE.Mesh(new THREE.CylinderGeometry(0.10, 0.045, 1.45, 10), mat);
            upper.position.set((topX + waistX) / 2 + off * 0.7, (topY + waistY) / 2, zPos + (f === 1 ? 0.03 : 0));
            upper.rotation.z = Math.atan2(waistX - (topX + off), topY - waistY);
            var lower = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.095, 1.55, 10), mat);
            lower.position.set((waistX + botX) / 2 + off * 0.7, (waistY + botY) / 2, zPos + (f === 1 ? 0.03 : 0));
            lower.rotation.z = Math.atan2((botX + off) - waistX, waistY - botY);
            stageGroup.add(upper, lower);
        }
        // Pita ikat emas di pinggang tirai
        var tieRing = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.14, 0.07, 14), tieGoldMat);
        tieRing.position.set(waistX, waistY, zPos + 0.01);
        stageGroup.add(tieRing);
    }
    addTiedCurtain(-1.15, 2.05, -1.62, 0.72, -1.58, -0.95, -7.38);
    addTiedCurtain( 1.15, 2.05,  1.62, 0.72,  1.58, -0.95, -7.38);
    addTiedCurtain(-2.20, 1.32, -2.65, 0.35, -2.75, -0.95, -7.42);
    addTiedCurtain(-3.25, 1.32, -2.85, 0.35, -2.80, -0.95, -7.42);
    addTiedCurtain( 2.20, 1.32,  2.65, 0.35,  2.75, -0.95, -7.42);
    addTiedCurtain( 3.25, 1.32,  2.85, 0.35,  2.80, -0.95, -7.42);

    // Rangkaian bunga lurus memanjang di atas balok tengah, kiri, dan kanan (persis referensi!)
    addFlowerCluster(0, 2.34, -7.12, 1.35, 12);
    addFlowerCluster(-1.05, 2.28, -7.12, 1.10, 10);
    addFlowerCluster(1.05, 2.28, -7.12, 1.10, 10);
    addFlowerCluster(-2.78, 1.58, -7.12, 1.05, 10);
    addFlowerCluster(2.78, 1.58, -7.12, 1.05, 10);

    // Vas emas tinggi + kaki alas melebar menapak penuh di atas panggung
    var goldMat = new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.35, metalness: 0.35 });
    var vasSpots = [
        { x: -2.32, z: -6.35, h: 1.02 },
        { x: -2.78, z: -5.65, h: 0.82 },
        { x:  2.32, z: -6.35, h: 1.02 },
        { x:  2.78, z: -5.65, h: 0.82 }
    ];
    var vasBaseGeo = new THREE.CylinderGeometry(0.17, 0.23, 0.09, 14);
    var vasRimGeo = new THREE.CylinderGeometry(0.19, 0.16, 0.06, 14);
    for (var vi = 0; vi < vasSpots.length; vi++) {
        var vs = vasSpots[vi];
        var vas = new THREE.Mesh(new THREE.CylinderGeometry(0.15, 0.14, vs.h, 14), goldMat);
        vas.position.set(vs.x, -1.10 + vs.h / 2, vs.z);
        var vBase = new THREE.Mesh(vasBaseGeo, goldMat);
        vBase.position.set(vs.x, -1.06, vs.z);
        var vRim = new THREE.Mesh(vasRimGeo, goldMat);
        vRim.position.set(vs.x, -1.10 + vs.h, vs.z);
        stageGroup.add(vas, vBase, vRim);
        addFlowerCluster(vs.x, -1.05 + vs.h + 0.12, vs.z, 0.92, 10);
    }
    // Semak bunga di ujung depan kiri & kanan atas panggung (dinaikkan agar tidak tenggelam)
    addFlowerCluster(-2.55, -0.90, -4.95, 1.05, 10);
    addFlowerCluster( 2.55, -0.90, -4.95, 1.05, 10);

    // Sofa Pelaminan 3D Gaya Kartun Empuk & Membulat (sesuai gambar referensi sofa + bantal sudut!)
    var sofaGroup = new THREE.Group();
    sofaGroup.position.set(0, -1.08, -6.45);
    var sofaOuterMat = new THREE.MeshStandardMaterial({ color: 0xf472b6, roughness: 0.65 });
    var sofaSeatMat = new THREE.MeshStandardMaterial({ color: 0xfda4af, roughness: 0.68 });
    var sofaBackMat = new THREE.MeshStandardMaterial({ color: 0xfff1f2, roughness: 0.72 });
    var sofaWoodMat = new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.45 });
    var pillowMat = new THREE.MeshStandardMaterial({ color: 0xfde047, roughness: 0.6 });

    function makeRoundedBox(w, h, d, r, mat) {
        var hw = w / 2 - r, hh = h / 2 - r;
        var s = new THREE.Shape();
        s.moveTo(-hw, -h / 2);
        s.lineTo(hw, -h / 2);
        s.quadraticCurveTo(w / 2, -h / 2, w / 2, -hh);
        s.lineTo(w / 2, hh);
        s.quadraticCurveTo(w / 2, h / 2, hw, h / 2);
        s.lineTo(-hw, h / 2);
        s.quadraticCurveTo(-w / 2, h / 2, -w / 2, hh);
        s.lineTo(-w / 2, -hh);
        s.quadraticCurveTo(-w / 2, -h / 2, -hw, -h / 2);
        var geo = new THREE.ExtrudeGeometry(s, { depth: Math.max(0.04, d - r * 2), bevelEnabled: true, bevelThickness: r, bevelSize: r, bevelSegments: 3 });
        geo.center();
        return new THREE.Mesh(geo, mat);
    }

    // Rangka kayu bawah + 4 kaki kayu miring imut
    var woodBar = makeRoundedBox(2.05, 0.10, 0.76, 0.03, sofaWoodMat);
    woodBar.position.set(0, 0.16, 0);
    sofaGroup.add(woodBar);
    var legGeo = new THREE.CylinderGeometry(0.055, 0.035, 0.22, 10);
    var legSpecs = [
        { x: -0.90, z:  0.30, rx:  0.14, rz: -0.14 },
        { x:  0.90, z:  0.30, rx:  0.14, rz:  0.14 },
        { x: -0.90, z: -0.30, rx: -0.14, rz: -0.14 },
        { x:  0.90, z: -0.30, rx: -0.14, rz:  0.14 }
    ];
    for (var lsi = 0; lsi < legSpecs.length; lsi++) {
        var ls = legSpecs[lsi];
        var leg = new THREE.Mesh(legGeo, sofaWoodMat);
        leg.position.set(ls.x, 0.08, ls.z);
        leg.rotation.set(ls.rx, 0, ls.rz);
        sofaGroup.add(leg);
    }

    // Alas dasar sofa membulat
    var baseBody = makeRoundedBox(2.26, 0.22, 0.88, 0.08, sofaOuterMat);
    baseBody.position.set(0, 0.27, 0);
    sofaGroup.add(baseBody);

    // 2 Bantalan duduk empuk & membulat
    var seatL = makeRoundedBox(0.92, 0.22, 0.72, 0.075, sofaSeatMat);
    seatL.position.set(-0.47, 0.42, 0.06);
    var seatR = makeRoundedBox(0.92, 0.22, 0.72, 0.075, sofaSeatMat);
    seatR.position.set(0.47, 0.42, 0.06);
    sofaGroup.add(seatL, seatR);

    // 2 Sandaran punggung tinggi & membulat lembut
    var backL = makeRoundedBox(0.94, 0.66, 0.26, 0.09, sofaBackMat);
    backL.position.set(-0.48, 0.74, -0.28);
    backL.rotation.x = -0.10;
    var backR = makeRoundedBox(0.94, 0.66, 0.26, 0.09, sofaBackMat);
    backR.position.set(0.48, 0.74, -0.28);
    backR.rotation.x = -0.10;
    sofaGroup.add(backL, backR);

    // Sandaran tangan membulat menyatu di kiri & kanan
    var armL = makeRoundedBox(0.28, 0.42, 0.84, 0.10, sofaOuterMat);
    armL.position.set(-1.04, 0.48, 0.02);
    var armR = makeRoundedBox(0.28, 0.42, 0.84, 0.10, sofaOuterMat);
    armR.position.set(1.04, 0.48, 0.02);
    sofaGroup.add(armL, armR);

    // 2 Bantal kecil miring di sudut kiri & kanan sofa
    var pilL = makeRoundedBox(0.32, 0.30, 0.12, 0.045, pillowMat);
    pilL.position.set(-0.74, 0.60, -0.06);
    pilL.rotation.set(-0.22, 0.38, 0.18);
    var pilR = makeRoundedBox(0.32, 0.30, 0.12, 0.045, pillowMat);
    pilR.position.set(0.74, 0.60, -0.06);
    pilR.rotation.set(-0.22, -0.38, -0.18);
    sofaGroup.add(pilL, pilR);
    stageGroup.add(sofaGroup);

    // Lembah & Perbukitan Hijau Memanjang Penuh (lebih rendah agar langit biru cerah & awan terlihat luas!)
    var valleyGeo = new THREE.PlaneGeometry(110, 56, 36, 18);
    valleyGeo.rotateX(-Math.PI / 2);
    var vPos = valleyGeo.attributes.position;
    for (var vi0 = 0; vi0 < vPos.count; vi0++) {
        var vx = vPos.getX(vi0);
        var vz = vPos.getZ(vi0);
        var waveH = Math.sin(vx * 0.14) * 0.55 + Math.cos(vz * 0.16) * 0.35;
        vPos.setY(vi0, waveH);
    }
    valleyGeo.computeVertexNormals();
    var valleyMesh = new THREE.Mesh(
        valleyGeo,
        new THREE.MeshStandardMaterial({ color: 0x34d399, roughness: 0.92 })
    );
    valleyMesh.position.set(0, -6.8, -12.0);
    stageGroup.add(valleyMesh);

    var farRidgeGeo = new THREE.PlaneGeometry(120, 20, 32, 8);
    farRidgeGeo.rotateX(-Math.PI / 2);
    var frPos = farRidgeGeo.attributes.position;
    for (var fi0 = 0; fi0 < frPos.count; fi0++) {
        var fx = frPos.getX(fi0);
        frPos.setY(fi0, Math.sin(fx * 0.10 + 1.2) * 0.75);
    }
    farRidgeGeo.computeVertexNormals();
    var farRidgeMesh = new THREE.Mesh(
        farRidgeGeo,
        new THREE.MeshStandardMaterial({ color: 0x6ee7b7, roughness: 0.94 })
    );
    farRidgeMesh.position.set(0, -6.3, -22.0);
    stageGroup.add(farRidgeMesh);

    // Matahari hangat jauh di langit belakang + Awan Kartun 3D Jauh di Langit Terbuka
    var sunMesh = new THREE.Mesh(
        new THREE.SphereGeometry(1.15, 20, 16),
        new THREE.MeshStandardMaterial({ color: 0xfde047, emissive: 0xfacc15, emissiveIntensity: 0.35, roughness: 0.4 })
    );
    sunMesh.position.set(11.5, 2.2, -26.0);
    stageGroup.add(sunMesh);

    var cloudMat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.9, transparent: true, opacity: 0.92 });
    var cloudSphere = new THREE.SphereGeometry(0.55, 12, 10);
    var cloudConfigs = [
        { x: -13.0, y: 1.5, z: -24.0, s: 1.35, spd: 0.35, puffs: [[0,0,1.0],[-0.62,-0.1,0.78],[0.55,-0.08,0.84],[1.02,-0.18,0.62]] },
        { x:  -2.5, y: 2.1, z: -27.0, s: 1.45, spd: 0.26, puffs: [[-0.2,0.08,1.05],[0.38,0.12,0.92],[-0.75,-0.12,0.75],[0.88,-0.12,0.72],[0.08,-0.14,0.88]] },
        { x:   7.5, y: 1.6, z: -25.0, s: 1.25, spd: 0.40, puffs: [[0,0.04,0.95],[-0.55,-0.08,0.72],[0.52,-0.12,0.68]] },
        { x:  16.0, y: 2.2, z: -26.5, s: 1.15, spd: 0.30, puffs: [[-0.25,0,0.88],[0.35,-0.06,0.72],[-0.68,-0.12,0.58]] }
    ];
    var clouds = [];
    for (var cli = 0; cli < cloudConfigs.length; cli++) {
        var cs = cloudConfigs[cli];
        var cg = new THREE.Group();
        for (var pf = 0; pf < cs.puffs.length; pf++) {
            var p = cs.puffs[pf];
            var cm = new THREE.Mesh(cloudSphere, cloudMat);
            cm.scale.set(p[2], p[2] * 0.88, p[2] * 0.85);
            cm.position.set(p[0], p[1], (pf % 2) * 0.08);
            cg.add(cm);
        }
        cg.position.set(cs.x, cs.y, cs.z);
        cg.scale.set(cs.s * 1.18, cs.s * 0.86, cs.s * 0.8);
        stageGroup.add(cg);
        clouds.push({ mesh: cg, baseX: cs.x, baseY: cs.y, spd: cs.spd, phase: cli * 1.7 });
    }

    // Tiang-Tiang Teras Bulat Berukir & Pagar Terbuka di Tepi Kiri & Belakang + Kain Drapery Berlipit Menyambung
    var railPillarMat = new THREE.MeshStandardMaterial({ color: 0xeae2d6, roughness: 0.58 });
    var railCarveMat = new THREE.MeshStandardMaterial({ color: 0xd6cbb9, roughness: 0.62 });
    var railGoldMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.35, metalness: 0.25 });
    var railGeo = new THREE.CylinderGeometry(0.14, 0.17, 4.4, 14);
    var capGeo = new THREE.SphereGeometry(0.20, 12, 10);
    var railBaseGeo = new THREE.CylinderGeometry(0.24, 0.28, 0.22, 14);
    var railPlinthGeo = new THREE.CylinderGeometry(0.20, 0.23, 0.16, 14);
    var railRingGeo = new THREE.TorusGeometry(0.165, 0.032, 8, 18);
    var railTopCollarGeo = new THREE.CylinderGeometry(0.21, 0.17, 0.18, 14);
    var railFluteGeo = new THREE.BoxGeometry(0.028, 3.6, 0.028);

    var terracePillars = [
        { x: -7.2, z:  1.4 },
        { x: -7.2, z: -3.4 },
        { x: -7.2, z: -8.1 },
        { x: -3.6, z: -8.1 },
        { x:  3.6, z: -8.1 },
        { x:  7.2, z: -8.1 }
    ];
    for (var tp = 0; tp < terracePillars.length; tp++) {
        var pos = terracePillars[tp];
        var tpGrp = new THREE.Group();
        tpGrp.position.set(pos.x, 0, pos.z);

        var tPil = new THREE.Mesh(railGeo, railPillarMat);
        tPil.position.y = 0.55;
        var tCap = new THREE.Mesh(capGeo, railGoldMat);
        tCap.position.y = 2.84;

        // Alas bertingkat di bawah pilar bulat
        var tBase = new THREE.Mesh(railBaseGeo, railCarveMat);
        tBase.position.y = -1.56;
        var tPlinth = new THREE.Mesh(railPlinthGeo, railPillarMat);
        tPlinth.position.y = -1.39;

        // Mahkota & cincin ukiran melingkar di atas, tengah & bawah pilar bulat
        var tCollar = new THREE.Mesh(railTopCollarGeo, railCarveMat);
        tCollar.position.y = 2.66;
        var ringYs = [-1.20, 0.55, 2.48];
        for (var ry = 0; ry < ringYs.length; ry++) {
            var rMesh = new THREE.Mesh(railRingGeo, railCarveMat);
            rMesh.rotation.x = Math.PI / 2;
            rMesh.position.y = ringYs[ry];
            tpGrp.add(rMesh);
        }

        // Alur ukiran vertikal mengelilingi batang pilar bulat
        for (var flIdx = 0; flIdx < 6; flIdx++) {
            var flAng = (flIdx / 6) * Math.PI * 2;
            var flMesh = new THREE.Mesh(railFluteGeo, railCarveMat);
            flMesh.position.set(Math.cos(flAng) * 0.145, 0.62, Math.sin(flAng) * 0.145);
            flMesh.rotation.y = -flAng;
            tpGrp.add(flMesh);
        }

        tpGrp.add(tPil, tCap, tBase, tPlinth, tCollar);
        stageGroup.add(tpGrp);
    }

    // Palang pagar teras menyambung rapat antar tiang sudut kiri & belakang + list atas
    var leftRailBar = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.14, 9.6), railPillarMat);
    leftRailBar.position.set(-7.2, -0.75, -3.35);
    var leftRailTrim = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.04, 9.6), railCarveMat);
    leftRailTrim.position.set(-7.2, -0.66, -3.35);
    var backRailBar = new THREE.Mesh(new THREE.BoxGeometry(14.5, 0.14, 0.14), railPillarMat);
    backRailBar.position.set(0, -0.75, -8.1);
    var backRailTrim = new THREE.Mesh(new THREE.BoxGeometry(14.5, 0.04, 0.18), railCarveMat);
    backRailTrim.position.set(0, -0.66, -8.1);
    stageGroup.add(leftRailBar, leftRailTrim, backRailBar, backRailTrim);

    // Kain Drapery Tebal Berlipit Berlapis (menyambung rapat antar tiang, sesuai referensi kain!)
    var swagMat1 = new THREE.MeshStandardMaterial({ color: 0xfb7185, roughness: 0.78, side: THREE.DoubleSide });
    var swagMat2 = new THREE.MeshStandardMaterial({ color: 0xfda4af, roughness: 0.72, side: THREE.DoubleSide });
    function addFabricSwag(x1, z1, x2, z2, yTop) {
        var dx = x2 - x1;
        var dz = z2 - z1;
        var span = Math.hypot(dx, dz);
        var yaw = Math.atan2(-dz, dx);
        var swagGroup = new THREE.Group();
        swagGroup.position.set((x1 + x2) / 2, yTop, (z1 + z2) / 2);
        swagGroup.rotation.y = yaw;

        // 3 lapis lipatan kain penuh (mesh lengkung berisi) agar tampak bertekstur & tidak putus
        var layers = [
            { sag: 0.55, zOff:  0.00, mat: swagMat1 },
            { sag: 0.78, zOff:  0.04, mat: swagMat2 },
            { sag: 1.02, zOff:  0.08, mat: swagMat1 }
        ];
        for (var li = 0; li < layers.length; li++) {
            var ly = layers[li];
            var shape = new THREE.Shape();
            var halfW = span / 2;
            shape.moveTo(-halfW, 0);
            shape.quadraticCurveTo(0, -ly.sag * 1.6, halfW, 0);
            shape.quadraticCurveTo(0, -ly.sag * 1.15, -halfW, 0);
            var cloth = new THREE.Mesh(
                new THREE.ExtrudeGeometry(shape, { depth: 0.05, bevelEnabled: true, bevelThickness: 0.02, bevelSize: 0.02, bevelSegments: 2 }),
                ly.mat
            );
            cloth.position.z = ly.zOff - 0.025;
            swagGroup.add(cloth);
        }
        stageGroup.add(swagGroup);
    }

    // Pasang kain menyambung antar tiang kiri & sudut belakang tanpa putus
    addFabricSwag(-7.2,  1.4, -7.2, -3.4, 2.72);
    addFabricSwag(-7.2, -3.4, -7.2, -8.1, 2.72);
    addFabricSwag(-7.2, -8.1, -3.6, -8.1, 2.72);
    addFabricSwag( 3.6, -8.1,  7.2, -8.1, 2.72);

    // Kain menjuntai vertikal di tiang depan kiri
    var tailCloth = new THREE.Mesh(new THREE.CylinderGeometry(0.11, 0.24, 2.4, 12), swagMat1);
    tailCloth.position.set(-7.2, 1.52, 1.48);
    stageGroup.add(tailCloth);

    // 2 Buket Balon Terikat Rapi ke Pemberat Emas di Samping Kiri & Kanan Panggung
    var balloons = [];
    var balloonClusters = [
        { anchorX: -4.15, anchorZ: -5.3, items: [
            { dx: -0.46, dy: 2.08, dz:  0.22, color: 0x38bdf8 },
            { dx:  0.42, dy: 2.48, dz: -0.18, color: 0xfacc15 },
            { dx: -0.02, dy: 1.72, dz: -0.28, color: 0xf472b6 }
        ]},
        { anchorX: 4.15, anchorZ: -5.3, items: [
            { dx:  0.46, dy: 2.12, dz:  0.22, color: 0xf43f5e },
            { dx: -0.42, dy: 2.52, dz: -0.18, color: 0xfacc15 },
            { dx:  0.02, dy: 1.75, dz: -0.28, color: 0x38bdf8 }
        ]}
    ];
    var balloonGeo = new THREE.SphereGeometry(0.32, 18, 16);
    var knotGeo = new THREE.ConeGeometry(0.06, 0.10, 10);
    var stringMat = new THREE.LineBasicMaterial({ color: 0x64748b, transparent: true, opacity: 0.78 });
    var floorY = -1.62;

    for (var ci = 0; ci < balloonClusters.length; ci++) {
        var cl = balloonClusters[ci];
        var weight = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.18, 0.14, 12), goldMat);
        weight.position.set(cl.anchorX, floorY + 0.07, cl.anchorZ);
        stageGroup.add(weight);

        for (var bi = 0; bi < cl.items.length; bi++) {
            var it = cl.items[bi];
            var bGroup = new THREE.Group();
            var bMat = new THREE.MeshStandardMaterial({ color: it.color, roughness: 0.3, metalness: 0.08 });
            var bBody = new THREE.Mesh(balloonGeo, bMat);
            bBody.scale.set(1, 1.22, 1);
            var bKnot = new THREE.Mesh(knotGeo, bMat);
            bKnot.position.y = -0.40;
            bGroup.add(bBody, bKnot);
            var bx = cl.anchorX + it.dx;
            var by = floorY + it.dy;
            var bz = cl.anchorZ + it.dz;
            bGroup.position.set(bx, by, bz);
            stageGroup.add(bGroup);

            var strGeo = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(cl.anchorX, floorY + 0.12, cl.anchorZ),
                new THREE.Vector3(bx, by - 0.42, bz)
            ]);
            var strLine = new THREE.Line(strGeo, stringMat);
            stageGroup.add(strLine);

            balloons.push({
                mesh: bGroup,
                line: strLine,
                baseX: bx,
                baseY: by,
                z: bz,
                phase: (ci * 3 + bi) * 1.1
            });
        }
    }

    // Kupu-Kupu 3D Terbang Mengepakkan Sayap dengan Motif Sayap Asli, Antena & Kepala
    var butterflies = [];
    var bfBodyMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.55 });
    var bfWingShape = new THREE.Shape();
    bfWingShape.moveTo(0, 0.02);
    bfWingShape.bezierCurveTo(0.14, 0.24, 0.34, 0.22, 0.29, 0.02);
    bfWingShape.bezierCurveTo(0.25, -0.05, 0.13, -0.03, 0.07, -0.05);
    bfWingShape.bezierCurveTo(0.21, -0.10, 0.23, -0.24, 0.08, -0.22);
    bfWingShape.bezierCurveTo(0.02, -0.20, 0.01, -0.08, 0, -0.04);
    var bfWingGeo = new THREE.ExtrudeGeometry(bfWingShape, { depth: 0.014, bevelEnabled: true, bevelThickness: 0.005, bevelSize: 0.005, bevelSegments: 2 });
    bfWingGeo.rotateX(Math.PI / 2);

    // Normalisasi UV sayap agar motif CanvasTexture menempel pas di permukaan atas & bawah sayap
    var bfPosAttr = bfWingGeo.attributes.position;
    var bfUvArr = new Float32Array(bfPosAttr.count * 2);
    for (var uvi = 0; uvi < bfPosAttr.count; uvi++) {
        var vx = bfPosAttr.getX(uvi);
        var vz = bfPosAttr.getZ(uvi);
        bfUvArr[uvi * 2] = Math.min(1, Math.max(0, vx / 0.31));
        bfUvArr[uvi * 2 + 1] = Math.min(1, Math.max(0, (0.23 - vz) / 0.46));
    }
    bfWingGeo.setAttribute('uv', new THREE.BufferAttribute(bfUvArr, 2));

    function makeButterflyWingTexture(baseHex, accentHex, spotHex) {
        var c = document.createElement('canvas');
        c.width = 128;
        c.height = 128;
        var ctx = c.getContext('2d');

        // Gradasi warna dasar sayap dari pangkal ke ujung luar
        var grad = ctx.createLinearGradient(0, 0, 128, 128);
        grad.addColorStop(0, accentHex);
        grad.addColorStop(0.55, baseHex);
        grad.addColorStop(1, '#1e293b');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, 128, 128);

        // Bingkai gelap alami di tepi luar sayap kupu-kupu
        ctx.strokeStyle = '#1e293b';
        ctx.lineWidth = 14;
        ctx.beginPath();
        ctx.moveTo(118, 6);
        ctx.quadraticCurveTo(124, 64, 108, 122);
        ctx.stroke();

        // Urat / tulang sayap halus memancar dari pangkal badan
        ctx.strokeStyle = 'rgba(30, 41, 59, 0.55)';
        ctx.lineWidth = 2.6;
        var veinTargets = [
            [110, 18], [116, 40], [112, 62],
            [96, 86], [90, 108], [68, 120]
        ];
        for (var vt = 0; vt < veinTargets.length; vt++) {
            ctx.beginPath();
            ctx.moveTo(4, vt < 3 ? 52 : 72);
            ctx.quadraticCurveTo(56, (vt < 3 ? 36 : 84), veinTargets[vt][0], veinTargets[vt][1]);
            ctx.stroke();
        }

        // Bintik-bintik putih/pastel di tepi hitam luar sayap (ciri khas motif kupu-kupu)
        ctx.fillStyle = '#ffffff';
        var edgeDots = [
            [113, 18, 4.2], [116, 36, 4.5], [114, 54, 4.0],
            [106, 84, 3.8], [100, 102, 4.2], [84, 115, 3.8]
        ];
        for (var ed = 0; ed < edgeDots.length; ed++) {
            ctx.beginPath();
            ctx.arc(edgeDots[ed][0], edgeDots[ed][1], edgeDots[ed][2], 0, Math.PI * 2);
            ctx.fill();
        }

        // Motif mata / bintik utama berwarna cerah di sayap atas & bawah
        var mainSpots = [
            { x: 76, y: 34, r: 14, col: spotHex },
            { x: 64, y: 96, r: 11, col: spotHex },
            { x: 44, y: 46, r: 7,  col: '#ffffff' }
        ];
        for (var ms = 0; ms < mainSpots.length; ms++) {
            var sp = mainSpots[ms];
            ctx.fillStyle = 'rgba(30, 41, 59, 0.35)';
            ctx.beginPath();
            ctx.arc(sp.x, sp.y, sp.r + 2.2, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = sp.col;
            ctx.beginPath();
            ctx.arc(sp.x, sp.y, sp.r, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = '#ffffff';
            ctx.beginPath();
            ctx.arc(sp.x - sp.r * 0.25, sp.y - sp.r * 0.25, sp.r * 0.32, 0, Math.PI * 2);
            ctx.fill();
        }

        var tex = new THREE.CanvasTexture(c);
        tex.needsUpdate = true;
        return tex;
    }

    var bfSpecs = [
        { cx: -2.0, cy: 0.90, cz: -5.5, rx: 1.1, ry: 0.40, rz: 0.8, spd: 0.85, base: '#f472b6', acc: '#fbcfe8', spot: '#fef08a', s: 0.95 },
        { cx:  2.2, cy: 1.00, cz: -5.4, rx: 1.0, ry: 0.38, rz: 0.8, spd: 0.92, base: '#facc15', acc: '#fef08a', spot: '#fb7185', s: 0.95 },
        { cx: -8.8, cy: 0.15, cz: -5.0, rx: 1.6, ry: 0.45, rz: 1.4, spd: 0.68, base: '#38bdf8', acc: '#bae6fd', spot: '#fde047', s: 1.10 },
        { cx: -6.4, cy: 0.75, cz: -9.8, rx: 1.8, ry: 0.42, rz: 1.2, spd: 0.76, base: '#a78bfa', acc: '#ddd6fe', spot: '#f9a8d4', s: 1.05 },
        { cx: -10.6, cy: 0.35, cz: -1.2, rx: 1.9, ry: 0.48, rz: 2.0, spd: 0.70, base: '#fb923c', acc: '#fed7aa', spot: '#fef08a', s: 1.12 },
        { cx: -11.4, cy: 1.15, cz: -6.2, rx: 2.1, ry: 0.45, rz: 1.8, spd: 0.64, base: '#f472b6', acc: '#fce7f3', spot: '#7dd3fc', s: 1.15 },
        { cx:  7.8, cy: 0.45, cz: -6.8, rx: 1.5, ry: 0.42, rz: 1.3, spd: 0.80, base: '#fb7185', acc: '#fecdd3', spot: '#fef08a', s: 1.08 }
    ];
    for (var bfi = 0; bfi < bfSpecs.length; bfi++) {
        var bs = bfSpecs[bfi];
        var bfGroup = new THREE.Group();
        var bodyMesh = new THREE.Mesh(new THREE.CylinderGeometry(0.020, 0.014, 0.24, 8), bfBodyMat);
        bodyMesh.rotation.x = Math.PI / 2;
        var headMesh = new THREE.Mesh(new THREE.SphereGeometry(0.026, 8, 8), bfBodyMat);
        headMesh.position.set(0, 0.008, 0.13);
        var antGeo = new THREE.CylinderGeometry(0.004, 0.004, 0.09, 6);
        var antL = new THREE.Mesh(antGeo, bfBodyMat);
        antL.position.set(-0.022, 0.042, 0.16);
        antL.rotation.set(0.6, 0, 0.35);
        var antR = new THREE.Mesh(antGeo, bfBodyMat);
        antR.position.set(0.022, 0.042, 0.16);
        antR.rotation.set(0.6, 0, -0.35);
        bfGroup.add(bodyMesh, headMesh, antL, antR);

        var wTex = makeButterflyWingTexture(bs.base, bs.acc, bs.spot);
        var wMat = new THREE.MeshStandardMaterial({ map: wTex, roughness: 0.38, side: THREE.DoubleSide });
        var wingR = new THREE.Mesh(bfWingGeo, wMat);
        var wingL = new THREE.Mesh(bfWingGeo, wMat);
        wingL.scale.x = -1;
        bfGroup.add(wingR, wingL);
        bfGroup.scale.set(bs.s, bs.s, bs.s);
        stageGroup.add(bfGroup);

        butterflies.push({
            group: bfGroup,
            wingL: wingL,
            wingR: wingR,
            spec: bs,
            phase: bfi * 1.4
        });
    }

    function applyCameraParallax(nx, ny, xRange, yRange) {
        var baseCamX = isPortraitViewport ? 2.0 : 2.2;
        var baseCamY = isPortraitViewport ? 4.65 : 4.25;
        var baseLookX = isPortraitViewport ? 0.35 : 0.55;
        targetCamX = baseCamX + nx * xRange;
        targetCamY = baseCamY - ny * yRange;
        targetLookX = baseLookX + nx * 1.65;
        targetLookY = -0.35 - ny * 0.85;
    }

    var targetCamX = isPortraitViewport ? 2.0 : 2.2;
    var targetCamY = isPortraitViewport ? 4.65 : 4.25;
    var targetLookX = isPortraitViewport ? 0.35 : 0.55;
    var targetLookY = -0.35;
    var curLookX = targetLookX;
    var curLookY = -0.35;
    var gyroActive = false;

    window.addEventListener('pointermove', function(e) {
        if (e.pointerType === 'touch' || gyroActive) return;
        var nx = (e.clientX / Math.max(1, window.innerWidth)) - 0.5;
        var ny = (e.clientY / Math.max(1, window.innerHeight)) - 0.5;
        applyCameraParallax(nx, ny, 4.4, 2.2);
    }, { passive: true });

    // Sensor kompas & gyroscope HP (saat HP diarahkan/dimiringkan kiri-kanan & atas-bawah)
    var baseAlpha = null;
    var baseBeta = null;
    function onDeviceOrientation(e) {
        if (e.alpha === null && e.gamma === null && e.beta === null) return;
        gyroActive = true;
        if (baseAlpha === null && typeof e.alpha === 'number') baseAlpha = e.alpha;
        if (baseBeta === null && typeof e.beta === 'number') baseBeta = e.beta;

        var deltaAlpha = 0;
        if (typeof e.alpha === 'number' && baseAlpha !== null) {
            deltaAlpha = ((e.alpha - baseAlpha + 540) % 360) - 180;
        }
        var gammaTilt = typeof e.gamma === 'number' ? e.gamma : 0;
        var deltaBeta = (typeof e.beta === 'number' && baseBeta !== null) ? (e.beta - baseBeta) : 0;

        var nx = Math.max(-1, Math.min(1, (-deltaAlpha / 34) + (gammaTilt / 36)));
        var ny = Math.max(-1, Math.min(1, deltaBeta / 30));
        applyCameraParallax(nx, ny, 3.2, 1.5);
    }

    if (typeof window.DeviceOrientationEvent !== 'undefined') {
        if (typeof window.DeviceOrientationEvent.requestPermission === 'function') {
            var askGyroOnce = function() {
                window.DeviceOrientationEvent.requestPermission().then(function(state) {
                    if (state === 'granted') {
                        window.addEventListener('deviceorientation', onDeviceOrientation, true);
                    }
                }).catch(function() {});
            };
            window.addEventListener('touchstart', askGyroOnce, { once: true, passive: true });
        } else {
            window.addEventListener('deviceorientation', onDeviceOrientation, true);
        }
    }

    var textWash = document.getElementById('hero-text-wash');
    var skyBgEl = document.getElementById('hero-sky-bg');
    var lastRevealT = -1;
    function renderStage(now) {
        if (document.hidden) {
            requestAnimationFrame(renderStage);
            return;
        }
        var t = now * 0.001;
        var scrollY = window.scrollY || window.pageYOffset || 0;
        var revealT = Math.min(1, Math.max(0, scrollY / 240));
        if (Math.abs(revealT - lastRevealT) > 0.002) {
            lastRevealT = revealT;
            canvas.style.opacity = (0.34 + revealT * 0.61).toFixed(3);
            if (textWash) textWash.style.opacity = (1 - revealT).toFixed(3);
            if (skyBgEl) skyBgEl.style.opacity = (0.22 + revealT * 0.78).toFixed(3);
        }
        if (scrollY < (host ? host.offsetHeight + 160 : 900)) {
            camera.position.x += (targetCamX - camera.position.x) * 0.09;
            camera.position.y += ((targetCamY + Math.min(2.2, scrollY * 0.0065)) - camera.position.y) * 0.09;
            curLookX += (targetLookX - curLookX) * 0.09;
            curLookY += (targetLookY - curLookY) * 0.09;
            camera.lookAt(curLookX, curLookY, -6.2);

            for (var k = 0; k < balloons.length; k++) {
                var bl = balloons[k];
                var bx = bl.baseX + Math.sin(t * 1.1 + bl.phase) * 0.08;
                var by = bl.baseY + Math.cos(t * 1.5 + bl.phase) * 0.12;
                bl.mesh.position.set(bx, by, bl.z);
                bl.mesh.rotation.z = Math.sin(t * 1.1 + bl.phase) * 0.08;
                var posArr = bl.line.geometry.attributes.position.array;
                posArr[3] = bx;
                posArr[4] = by - 0.47;
                bl.line.geometry.attributes.position.needsUpdate = true;
            }
            for (var ci0 = 0; ci0 < clouds.length; ci0++) {
                var cld = clouds[ci0];
                cld.mesh.position.x = ((cld.baseX + t * cld.spd + 22) % 44) - 22;
                cld.mesh.position.y = cld.baseY + Math.sin(t * 0.65 + cld.phase) * 0.08;
            }
            for (var bfk = 0; bfk < butterflies.length; bfk++) {
                var bf = butterflies[bfk];
                var sp = bf.spec;
                var ang = t * sp.spd + bf.phase;
                var nx = sp.cx + Math.sin(ang) * sp.rx;
                var ny = sp.cy + Math.sin(ang * 2.0) * sp.ry;
                var nz = sp.cz + Math.cos(ang) * sp.rz;
                var dx = Math.cos(ang) * sp.rx;
                var dz = -Math.sin(ang) * sp.rz;
                bf.group.position.set(nx, ny, nz);
                bf.group.rotation.y = Math.atan2(dx, dz);
                bf.group.rotation.x = -0.18;
                var flap = Math.sin(t * 16 + bf.phase) * 0.88;
                bf.wingR.rotation.z = flap;
                bf.wingL.rotation.z = -flap;
            }
            renderer.render(scene, camera);
        }
        requestAnimationFrame(renderStage);
    }
    requestAnimationFrame(renderStage);
});
</script>
@endpush

