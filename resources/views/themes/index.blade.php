@extends('layouts.app')

@section('title', 'Katalog Tema Undangan Pernikahan Digital Gratis & Premium - SimpulTemu')
@section('description', 'Jelajahi berbagai pilihan desain dan template undangan pernikahan digital elegan, adat, minimalis, hingga modern. Coba demo live gratis dan sesuaikan undangan online pernikahanmu.')
@section('keywords', 'tema undangan pernikahan digital, template undangan pernikahan, desain undangan nikah online, contoh undangan pernikahan digital, tema undangan gratis, tema undangan mewah, simpultemu')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
.playful-catalog-scope {
    font-family: 'Nunito', var(--font-sans), sans-serif;
}
.playful-display {
    font-family: 'Fredoka', 'Outfit', sans-serif !important;
    letter-spacing: -0.015em !important;
}
.catalog-filter-pill {
    background-color: #FFFFFF;
    color: #1E407A;
    border: 1.5px solid #334155;
    box-shadow: 0 5px 0 #94A3B8, 0 8px 14px rgba(15, 23, 42, 0.08);
    transition: transform 0.14s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.14s ease, background-color 0.2s ease, color 0.2s ease;
    user-select: none;
}
.catalog-filter-pill:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 0 #94A3B8, 0 10px 18px rgba(15, 23, 42, 0.12);
}
.catalog-filter-pill:active {
    transform: translateY(4px) !important;
    box-shadow: 0 1px 0 #94A3B8, 0 2px 5px rgba(15, 23, 42, 0.06) !important;
}
.catalog-filter-pill.is-active {
    background-color: #FF2E3A !important;
    color: #FFFFFF !important;
    border-color: #FF2E3A !important;
    box-shadow: 0 5px 0 #C41420, 0 8px 16px rgba(255, 46, 58, 0.24) !important;
}
.catalog-filter-pill.is-active:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 0 #C41420, 0 12px 20px rgba(255, 46, 58, 0.30) !important;
}
.catalog-filter-pill.is-active:active {
    transform: translateY(4px) !important;
    box-shadow: 0 1px 0 #C41420, 0 2px 6px rgba(255, 46, 58, 0.18) !important;
}
.catalog-museum-pill {
    background-color: #1E407A;
    color: #FFFFFF;
    border: 1.5px solid #1E407A;
    box-shadow: 0 5px 0 #10254A, 0 8px 16px rgba(30, 64, 122, 0.24);
    transition: transform 0.14s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.14s ease, background-color 0.2s ease;
    user-select: none;
}
.catalog-museum-pill:hover {
    background-color: #25509A;
    transform: translateY(-2px);
    box-shadow: 0 7px 0 #10254A, 0 12px 20px rgba(30, 64, 122, 0.30);
}
.catalog-museum-pill:active {
    transform: translateY(4px) !important;
    box-shadow: 0 1px 0 #10254A, 0 2px 6px rgba(30, 64, 122, 0.18) !important;
}
.catalog-themes-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.75rem;
}
@media (min-width: 640px) {
    .catalog-themes-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }
}
@media (min-width: 1024px) {
    .catalog-themes-grid {
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 1.15rem;
    }
}
.catalog-pastel-card {
    box-shadow: 0 6px 0 var(--card-shadow, #BAE6FD);
    transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.catalog-pastel-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 0 var(--card-shadow, #BAE6FD);
}
/* Animations for Themes Vector Ornaments */
@keyframes gentle-sway {
    0%, 100% { transform: rotate(-3deg); }
    50% { transform: rotate(3deg); }
}
.animate-gentle-sway {
    animation: gentle-sway 3.5s ease-in-out infinite;
}

@keyframes floating-leaf {
    0% { transform: translateY(-4px) rotate(-2deg); opacity: 0.8; }
    50% { transform: translateY(5px) rotate(3deg); opacity: 1; }
    100% { transform: translateY(-4px) rotate(-2deg); opacity: 0.8; }
}
.animate-floating-leaf {
    animation: floating-leaf 4s ease-in-out infinite;
}

@keyframes shimmer-gold {
    0% { filter: drop-shadow(0 0 1px rgba(234,179,8,0.3)); opacity: 0.75; }
    50% { filter: drop-shadow(0 0 6px rgba(250,204,21,0.95)); opacity: 1; }
    100% { filter: drop-shadow(0 0 1px rgba(234,179,8,0.3)); opacity: 0.75; }
}
.animate-shimmer-gold {
    animation: shimmer-gold 2.5s ease-in-out infinite;
}

@keyframes float-slow {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}
.animate-float-slow {
    animation: float-slow 3s ease-in-out infinite;
}

/* Responsive Phone Mockup Scaler for 4-Column Grid */
.catalog-phone-mockup {
    transform-origin: top center;
    transition: transform 0.3s ease;
    transform: scale(0.68);
    margin-bottom: -115px;
}
@media (min-width: 640px) {
    .catalog-phone-mockup {
        transform: scale(0.78);
        margin-bottom: -78px;
    }
}
@media (min-width: 768px) {
    .catalog-phone-mockup {
        transform: scale(0.72);
        margin-bottom: -100px;
    }
}
@media (min-width: 1024px) {
    .catalog-phone-mockup {
        transform: scale(0.82);
        margin-bottom: -65px;
    }
}
@media (min-width: 1280px) {
    .catalog-phone-mockup {
        transform: scale(0.88);
        margin-bottom: -43px;
    }
}

/* Museum 3D Mobile Analog Joystick & Compact Zone Bar */
#museum-joystick {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 92px;
    height: 92px;
    border-radius: 9999px;
    background: rgba(15, 23, 42, 0.62);
    border: 2px solid rgba(255, 255, 255, 0.28);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    position: relative;
    touch-action: none;
    user-select: none;
    -webkit-user-select: none;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
}
#museum-joystick-knob {
    width: 38px;
    height: 38px;
    border-radius: 9999px;
    background: radial-gradient(circle at 35% 30%, #ffffff, #cbd5e1);
    border: 2px solid rgba(15, 23, 42, 0.35);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
    pointer-events: none;
    transition: transform 0.12s ease-out;
}
#museum-joystick.is-active #museum-joystick-knob {
    transition: none;
}
#museum-dpad {
    display: none;
}
#museum-zone-pills {
    flex-wrap: nowrap;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    max-width: 100%;
    scrollbar-width: none;
}
#museum-zone-pills::-webkit-scrollbar {
    display: none;
}
#museum-zone-pills button {
    flex: 0 0 auto;
    white-space: nowrap;
}
@media (min-width: 640px) {
    #museum-joystick {
        display: none;
    }
    #museum-dpad {
        display: flex;
    }
    #museum-zone-pills {
        flex-wrap: wrap;
        overflow-x: visible;
    }
}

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
</style>
@endpush

@section('content')
<div class="playful-catalog-scope relative min-h-screen overflow-hidden" style="background-color: #DFF3FF;">
    <!-- Top Hero Banner (Playful Pastel Sky #DFF3FF) -->
    <section id="catalog-hero" class="theme-hero-mobile-pad relative z-10 pt-24 sm:pt-28 md:pt-32 pb-12 sm:pb-14 md:pb-16 min-h-[380px] sm:min-h-[420px] flex flex-col justify-center text-center overflow-hidden" style="background-color: #DFF3FF;">
        <!-- Pastel Decorative Circles & 3 Dots -->
        <div class="absolute inset-0 pointer-events-none -z-10 overflow-hidden" aria-hidden="true">
            <div id="catalog-hero-bg" class="absolute rounded-full will-change-transform" style="width: 480px; height: 480px; top: -120px; right: -100px; background-color: #BFE8FF;"></div>
            <div class="absolute rounded-full" style="width: 220px; height: 220px; bottom: -40px; left: -70px; background-color: #BFE8FF;"></div>
            <!-- Ornamen 2D Minimal di Area Header -->
            <svg class="playful-spin absolute" style="top: 20%; left: 5%; width: 18px; height: 18px;" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
            </svg>
        </div>

        <!-- Banner Content -->
        <style>
            @keyframes catalogBadgeDrop {
                0% { opacity: 0; transform: translateY(-16px) scale(0.9); }
                100% { opacity: 1; transform: translateY(0) scale(1); }
            }
            @keyframes catalogTitleRise {
                0% { opacity: 0; transform: translateY(22px) scale(0.96); filter: blur(4px); }
                100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
            }
            @keyframes catalogFadeUp {
                0% { opacity: 0; transform: translateY(16px); }
                100% { opacity: 1; transform: translateY(0); }
            }
            @keyframes catalogBtnPop {
                0% { opacity: 0; transform: translateY(14px) scale(0.86); }
                100% { opacity: 1; transform: translateY(0) scale(1); }
            }
            .catalog-anim-badge { opacity: 0; animation: catalogBadgeDrop 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) 0.05s forwards; }
            .catalog-anim-title { opacity: 0; animation: catalogTitleRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.16s forwards; }
            .catalog-anim-desc  { opacity: 0; animation: catalogFadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.28s forwards; }
            .catalog-anim-btn-1 { opacity: 0; animation: catalogBtnPop 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) 0.38s forwards; }
            .catalog-anim-btn-2 { opacity: 0; animation: catalogBtnPop 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) 0.46s forwards; }
            .catalog-anim-btn-3 { opacity: 0; animation: catalogBtnPop 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) 0.54s forwards; }
        </style>
        <div id="catalog-hero-content" class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 will-change-transform">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6 lg:gap-10">
                <div class="text-center lg:text-left max-w-2xl space-y-4 sm:space-y-5">
                    <div class="catalog-anim-badge">
                        <span class="inline-block px-4 py-1.5 rounded-full text-xs font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                            Wedding invitation collection
                        </span>
                    </div>

                    <!-- Title -->
                    <h1 class="playful-display catalog-anim-title text-3xl sm:text-5xl lg:text-[52px] font-bold tracking-tight" style="color: #1E407A;">
                        Katalog Tema
                        <span class="relative inline-block" style="color: #FF2E3A;">
                            Pernikahan
                            <svg class="block absolute left-0 right-0 w-full pointer-events-none" style="bottom: -6px; height: 10px;" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M1 7.5 C 34 2, 76 1.5, 119 4.5 C 76 7.5, 34 7, 1 7.5 Z" fill="#FACC15"/></svg>
                        </span>
                    </h1>

                    <!-- Subtitle Description -->
                    <p class="catalog-anim-desc text-slate-600 text-sm sm:text-base lg:text-[17px] font-semibold leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Tersedia berbagai desain undangan eksklusif: tema Basic gratis dan tema Premium bernuansa mewah dengan audio real-time, sampul pembuka interaktif, dan tata letak elegan.
                    </p>

                    <!-- Filter Tabs -->
                    <div class="flex flex-wrap justify-center lg:justify-start items-center gap-2.5 sm:gap-3.5 pt-2">
                        <button type="button" onclick="filterCategory('all')" id="btn-all" class="catalog-anim-btn-1 catalog-filter-pill is-active px-5 sm:px-6 py-2 sm:py-2.5 rounded-full font-extrabold text-xs sm:text-sm cursor-pointer">
                            Semua Tema ({{ $themes->count() }})
                        </button>
                        <button type="button" onclick="filterCategory('basic')" id="btn-basic" class="catalog-anim-btn-2 catalog-filter-pill px-5 sm:px-6 py-2 sm:py-2.5 rounded-full font-extrabold text-xs sm:text-sm cursor-pointer">
                            Basic Gratis ({{ $themes->where('tier', 'basic')->count() }})
                        </button>
                        <button type="button" onclick="filterCategory('premium')" id="btn-premium" class="catalog-anim-btn-3 catalog-filter-pill px-5 sm:px-6 py-2 sm:py-2.5 rounded-full font-extrabold text-xs sm:text-sm cursor-pointer">
                            Premium Rp59.000 ({{ $themes->where('tier', 'premium')->count() }})
                        </button>
                        <button type="button" onclick="openMuseum3D()" class="catalog-anim-btn-3 catalog-museum-pill inline-flex items-center gap-2 px-5 sm:px-6 py-2 sm:py-2.5 rounded-full font-extrabold text-xs sm:text-sm cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 10h18"/>
                                <path d="M5 10v8"/>
                                <path d="M9.5 10v8"/>
                                <path d="M14.5 10v8"/>
                                <path d="M19 10v8"/>
                                <path d="M2 20h20"/>
                                <path d="M12 3 3 7.5V10h18V7.5L12 3Z"/>
                            </svg>
                            <span>Jelajahi Museum 3D</span>
                        </button>
                    </div>
                </div>

                <!-- Maskot Katalog Tema (Seimbang di Kanan pada Desktop, Bawah/Atas Rapi di HP) -->
                <div class="shrink-0 relative inline-flex items-center justify-center">
                    <svg class="playful-spin absolute pointer-events-none z-20" style="top: -4px; left: -6px; width: 20px; height: 20px;" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
                    </svg>
                    <svg class="playful-float-ornament absolute pointer-events-none z-20" style="top: 6px; right: -6px; width: 18px; height: 18px;" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#FB7185" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                    <svg class="playful-float-ornament absolute pointer-events-none z-20" style="bottom: 6px; left: -4px; width: 15px; height: 15px; animation-delay: -1.8s;" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#F472B6" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                    <svg class="playful-spin absolute pointer-events-none z-20" style="bottom: -2px; right: -4px; width: 16px; height: 16px; animation-duration: 6s; animation-direction: reverse;" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
                    </svg>
                    <div class="reveal-init mascot-pop-stage shrink-0 relative inline-flex items-center justify-center p-2" data-mascot-msg="Yuk pilih tema cantik favoritmu~ 📖">
                        <div class="mascot-pop-circle w-28 h-28 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-full pointer-events-none" style="background-color: #B5E2FF; box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.85), 0 10px 22px rgba(30, 64, 122, 0.10);"></div>
                        <img
                            src="{{ asset('images/mascots/mascot-katalog.png') }}?v=2"
                            alt="Maskot SimpulTemu Katalog Tema"
                            class="mascot-pop-char absolute z-10 w-32 sm:w-36 lg:w-48 h-auto object-contain pointer-events-none select-none drop-shadow-[0_10px_18px_rgba(30,64,122,0.14)]"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Soft Top Gradient & Blur Fade Over Square Grid (Desktop) -->
    <div class="hidden md:block relative z-10 w-full h-16 -mb-16 pointer-events-none" style="background: linear-gradient(180deg, rgba(219, 246, 255, 0.88) 0%, rgba(242, 251, 255, 0.58) 45%, rgba(242, 251, 255, 0) 100%); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px);" aria-hidden="true"></div>

    <!-- Theme Cards Section (Normal Scroll Flow on Desktop & Smartphone) -->
    <div id="themeCatalogSheet" class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-14 sm:pb-20">
        <!-- Ornamen 2D Minimal di Belakang Card (z-0) -->
        <div class="hidden md:block absolute inset-0 pointer-events-none select-none overflow-visible z-0" aria-hidden="true">
            <svg class="playful-float-ornament absolute" style="top: 14%; left: -10px; width: 16px; height: 16px; animation-delay: -0.8s;" viewBox="0 0 24 24">
                <path fill="#FB7185" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            </svg>
            <svg class="playful-spin absolute" style="bottom: 6%; right: -6px; width: 17px; height: 17px; animation-duration: 6.8s;" viewBox="0 0 24 24">
                <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
            </svg>
        </div>

        <!-- ================= 10 TEMA BASIC (GRATIS) ================= -->
        <div id="section-basic" class="mb-20">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 pb-4 gap-2" style="border-bottom: 2px dashed #93C5FD;">
                <div>
                    <h2 class="playful-display text-2xl sm:text-3xl font-bold flex items-center gap-3" style="color: #1E407A;">
                        <span>Tema Basic</span>
                        <span class="px-3 py-1 text-xs font-extrabold rounded-full" style="background-color: #D1F4E3; color: #065F46;">
                            Gratis Undangan Pertama
                        </span>
                    </h2>
                    <p class="text-sm text-slate-600 font-semibold mt-1">Gratis untuk 1 undangan pertama per akun; undangan berikutnya Rp10.000/undangan</p>
                </div>
                <span class="text-xs sm:text-sm font-bold text-slate-600">{{ $themes->where('tier', 'basic')->count() }} Desain Tersedia</span>
            </div>

            @php
                $basicPastels = [
                    ['bg' => '#FCE7F3', 'shadow' => '#FBCFE8'],
                    ['bg' => '#E0F2FE', 'shadow' => '#BAE6FD'],
                    ['bg' => '#EDE9FE', 'shadow' => '#DDD6FE'],
                    ['bg' => '#D1FAE5', 'shadow' => '#A7F3D0'],
                    ['bg' => '#FEF3C7', 'shadow' => '#FDE68A'],
                ];
            @endphp
            <div class="catalog-themes-grid">
                @foreach($themes->where('tier', 'basic')->values() as $bIdx => $theme)
                @php
                    $config = is_array($theme->theme_config) ? $theme->theme_config : (json_decode($theme->theme_config, true) ?? []);
                    $layout = $config['layout'] ?? 'vertical_stack';
                    $cardPastel = $basicPastels[$bIdx % count($basicPastels)];
                @endphp
                <div class="theme-card basic catalog-pastel-card bg-white rounded-2xl overflow-hidden flex flex-col justify-between group p-1.5" style="--card-shadow: {{ $cardPastel['shadow'] }}; border: 1.5px solid {{ $cardPastel['shadow'] }};">
                    <!-- Top Section with 9:16 Smartphone Mockup on Pastel Backdrop -->
                    <div class="p-2 rounded-xl flex flex-col items-center justify-center relative overflow-hidden" style="background-color: {{ $cardPastel['bg'] }};">
                        <div class="w-full flex items-center justify-between mb-1 z-10">
                            <span class="px-2 py-0.5 rounded-full text-[8px] font-extrabold uppercase tracking-wider bg-white text-slate-700 shadow-2xs">
                                Basic
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[8px] font-extrabold uppercase tracking-wider bg-emerald-500 text-white shadow-2xs">
                                Gratis
                            </span>
                        </div>

                        <div style="transform: scale(0.66); transform-origin: center; margin-top: -3.4rem; margin-bottom: -3.4rem;">
                            @include('partials.theme-phone-mockup', ['theme' => $theme, 'size' => 'catalog'])
                        </div>
                    </div>

                    <!-- Details & Actions -->
                    <div class="p-2 sm:p-2.5 flex-1 flex flex-col justify-between space-y-2 bg-white">
                        <div>
                            <div class="flex items-center justify-between gap-1">
                                <h3 class="font-serif text-xs sm:text-[13px] font-bold text-stone-900 group-hover:text-[#FF2E3A] transition-colors truncate">
                                    {{ $theme->name }}
                                </h3>
                                <span class="text-[7px] sm:text-[8px] uppercase font-mono px-1.5 py-0.5 rounded bg-stone-100 text-stone-500 shrink-0">
                                    {{ str_replace('_', ' ', $layout) }}
                                </span>
                            </div>
                            <p class="text-stone-600 text-[10px] mt-1 line-clamp-2 leading-relaxed font-light min-h-[1.8rem]">
                                {{ $theme->description }}
                            </p>
                        </div>

                        <div class="pt-1.5 border-t border-slate-100 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[8.5px] text-stone-500 uppercase tracking-wider font-semibold">Investasi</span>
                                <span class="font-serif text-xs sm:text-[13px] font-extrabold text-emerald-700">Gratis</span>
                            </div>
                            <div class="grid grid-cols-2 gap-1 sm:gap-1.5">
                                <button
                                    type="button"
                                    onclick="openThemeDemoModal({{ $theme->id }}, {{ json_encode($theme->name) }}, {{ json_encode($theme->tier) }}, {{ json_encode($theme->preset_music_label) }})"
                                    class="btn-heartbeat-pulse btn-demo-outline text-center py-1.5 px-1 sm:px-1.5 rounded-lg text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-bold transition-colors duration-300 flex items-center justify-center gap-1 cursor-pointer group/demo"
                                >
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Demo</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Lihat Demo</span>
                                </button>
                                
                                @auth
                                <a
                                    href="{{ route('dashboard.invitations.create', ['theme_id' => $theme->id]) }}"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 shadow-[0_4px_14px_rgba(255,46,58,0.25)] flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Pilih</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Pilih Tema</span>
                                </a>
                                @else
                                <a
                                    href="{{ route('login') }}?redirect={{ urlencode(route('dashboard.invitations.create', ['theme_id' => $theme->id])) }}"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 shadow-[0_4px_14px_rgba(255,46,58,0.25)] flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Pilih</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Pilih Tema</span>
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- ================= 10 TEMA PREMIUM (RP 59.000) ================= -->
        <div id="section-premium">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 pb-4 gap-2" style="border-bottom: 2px dashed #93C5FD;">
                <div>
                    <h2 class="playful-display text-2xl sm:text-3xl font-bold flex items-center gap-3" style="color: #1E407A;">
                        <span>Tema Premium</span>
                        <span class="px-3 py-1 text-xs font-extrabold rounded-full" style="background-color: #D1F4E3; color: #065F46;">
                            Rp59.000 / undangan
                        </span>
                    </h2>
                    <p class="text-sm text-slate-600 font-semibold mt-1">Audio real-time, sampul pembuka interaktif, dan tata letak mewah</p>
                </div>
                <span class="text-xs sm:text-sm font-bold text-slate-600">{{ $themes->where('tier', 'premium')->count() }} Desain Tersedia</span>
            </div>

            @php
                $premiumPastels = [
                    ['bg' => '#CCF5D3', 'shadow' => '#A7F3D0'],
                    ['bg' => '#EDE9FE', 'shadow' => '#DDD6FE'],
                    ['bg' => '#FEF3C7', 'shadow' => '#FDE68A'],
                    ['bg' => '#E0F2FE', 'shadow' => '#BAE6FD'],
                    ['bg' => '#FCE7F3', 'shadow' => '#FBCFE8'],
                ];
            @endphp
            <div class="catalog-themes-grid">
                @foreach($themes->where('tier', 'premium')->values() as $pIdx => $theme)
                @php
                    $config = is_array($theme->theme_config) ? $theme->theme_config : (json_decode($theme->theme_config, true) ?? []);
                    $layout = $config['layout'] ?? 'luxury_layered';
                    $cardPastel = $premiumPastels[$pIdx % count($premiumPastels)];
                @endphp
                <div class="theme-card premium catalog-pastel-card bg-white rounded-2xl overflow-hidden flex flex-col justify-between group relative p-1.5" style="--card-shadow: {{ $cardPastel['shadow'] }}; border: 1.5px solid {{ $cardPastel['shadow'] }};">
                    <!-- Top Section with 9:16 Smartphone Mockup on Pastel Backdrop -->
                    <div class="p-2 rounded-xl flex flex-col items-center justify-center relative overflow-hidden" style="background-color: {{ $cardPastel['bg'] }};">
                        <div class="w-full flex items-center justify-between mb-1 z-10">
                            <span class="px-2 py-0.5 rounded-full text-[8px] font-extrabold uppercase tracking-wider shadow-2xs" style="background-color: #FDE047; color: #1E407A;">
                                Premium
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[8px] font-extrabold uppercase tracking-wider text-white shadow-2xs" style="background-color: #FF2E3A;">
                                Rp 59.000
                            </span>
                        </div>

                        <div style="transform: scale(0.66); transform-origin: center; margin-top: -3.4rem; margin-bottom: -3.4rem;">
                            @include('partials.theme-phone-mockup', ['theme' => $theme, 'size' => 'catalog'])
                        </div>
                    </div>

                    <!-- Details & Actions -->
                    <div class="p-2 sm:p-2.5 flex-1 flex flex-col justify-between space-y-2 bg-white">
                        <div>
                            <div class="flex items-center justify-between gap-1">
                                <h3 class="font-serif text-xs sm:text-[13px] font-bold text-slate-900 group-hover:text-[#FF2E3A] transition-colors truncate">
                                    {{ $theme->name }}
                                </h3>
                                <span class="text-[7px] sm:text-[8px] uppercase font-mono px-1.5 py-0.5 rounded bg-[#DBF6FF]/60 text-[#0284C7] border border-[#BAEAF8] shrink-0 font-semibold">
                                    {{ str_replace('_', ' ', $layout) }}
                                </span>
                            </div>
                            <p class="text-slate-600 text-[10px] mt-1 line-clamp-2 leading-relaxed font-light min-h-[1.8rem]">
                                {{ $theme->description }}
                            </p>
                        </div>

                        <div class="pt-1.5 border-t border-slate-100 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[8.5px] text-slate-500 uppercase tracking-wider font-semibold">Investasi</span>
                                <span class="font-serif text-xs sm:text-sm lg:text-[15px] font-extrabold text-[#FF2E3A]">Rp 59.000</span>
                            </div>
                            <div class="grid grid-cols-2 gap-1 sm:gap-1.5">
                                <button
                                    type="button"
                                    onclick="openThemeDemoModal({{ $theme->id }}, {{ json_encode($theme->name) }}, {{ json_encode($theme->tier) }}, {{ json_encode($theme->preset_music_label) }})"
                                    class="btn-heartbeat-pulse btn-demo-outline text-center py-1.5 px-1 sm:px-1.5 rounded-lg text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-bold transition-colors duration-300 flex items-center justify-center gap-1 cursor-pointer group/demo"
                                >
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Demo</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Lihat Demo</span>
                                </button>
                                
                                @auth
                                <a
                                    href="{{ route('dashboard.invitations.create', ['theme_id' => $theme->id]) }}"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 shadow-[0_4px_14px_rgba(255,46,58,0.25)] flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Pilih</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Pilih Tema</span>
                                </a>
                                @else
                                <a
                                    href="{{ route('login') }}?redirect={{ urlencode(route('dashboard.invitations.create', ['theme_id' => $theme->id])) }}"
                                    class="text-center py-1.5 px-1 sm:px-1.5 rounded-lg bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-[9.5px] sm:text-[10.5px] lg:text-[11px] font-semibold transition-all duration-300 shadow-[0_4px_14px_rgba(255,46,58,0.25)] flex items-center justify-center gap-1 cursor-pointer"
                                >
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span class="sm:hidden md:inline lg:hidden">Pilih</span>
                                    <span class="hidden sm:inline md:hidden lg:inline">Pilih Tema</span>
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@include('partials.theme-demo-modal')
@endsection

@push('scripts')
<script src="{{ asset('js/dynamicThemeEngine.js') }}"></script>
<script>
function filterCategory(category) {
    const secBasic = document.getElementById('section-basic');
    const secPremium = document.getElementById('section-premium');
    const btnAll = document.getElementById('btn-all');
    const btnBasic = document.getElementById('btn-basic');
    const btnPremium = document.getElementById('btn-premium');

    [btnAll, btnBasic, btnPremium].forEach(btn => {
        btn.classList.remove('is-active');
    });

    if (category === 'basic') {
        secBasic.style.display = 'block';
        secPremium.style.display = 'none';
        btnBasic.classList.add('is-active');
    } else if (category === 'premium') {
        secBasic.style.display = 'none';
        secPremium.style.display = 'block';
        btnPremium.classList.add('is-active');
    } else {
        secBasic.style.display = 'block';
        secPremium.style.display = 'block';
        btnAll.classList.add('is-active');
    }
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeThemeDemoModal();
    }
});

// Depth Parallax Effect on Catalog Hero Banner
(function() {
    const hero = document.getElementById('catalog-hero');
    const heroBg = document.getElementById('catalog-hero-bg');
    const heroContent = document.getElementById('catalog-hero-content');
    if (!hero || !heroBg) {
        return;
    }

    let ticking = false;
    const updateCatalogParallax = function() {
        const scrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
        const heroHeight = hero.offsetHeight || 500;
        const progress = Math.min(1, scrollY / heroHeight);

        const bgTranslateY = Math.min(heroHeight * 0.16, scrollY * 0.28);
        const bgScale = 1 + (progress * 0.05);
        heroBg.style.transform = `translate3d(0, ${bgTranslateY.toFixed(2)}px, 0) scale(${bgScale.toFixed(4)})`;

        if (heroContent) {
            const textTranslateY = -(scrollY * 0.14);
            const textOpacity = Math.max(0, 1 - (progress * 0.75));
            heroContent.style.transform = `translate3d(0, ${textTranslateY.toFixed(2)}px, 0)`;
            heroContent.style.opacity = textOpacity.toFixed(3);
        }

        ticking = false;
    };

    window.addEventListener('scroll', function() {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(updateCatalogParallax);
        }
    }, { passive: true });

    window.addEventListener('resize', updateCatalogParallax, { passive: true });
    updateCatalogParallax();
})();

(function() {
    const container = document.getElementById('catalog-hero-stars');
    if (!container) {
        return;
    }

    const starCount = 35;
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
</script>

@php
    $museumVisualPresets = [
        1  => ['bg1' => '#5A0E1A', 'bg2' => '#260409', 'accent' => '#E5C378', 'text' => '#FFF5EA', 'couple' => 'Rian & Maya', 'cover' => '/images/themes/bg/basic-harmony-maroon-cover-portrait.jpg'],
        2  => ['bg1' => '#247E64', 'bg2' => '#144D39', 'accent' => '#D4AF37', 'text' => '#FFFFFF', 'couple' => 'Rian & Maya', 'cover' => ''],
        3  => ['bg1' => '#2E4D71', 'bg2' => '#162944', 'accent' => '#CBDCEB', 'text' => '#FFFFFF', 'couple' => 'Rian & Maya', 'cover' => ''],
        4  => ['bg1' => '#EADBC8', 'bg2' => '#C9B295', 'accent' => '#8B4513', 'text' => '#3B2314', 'couple' => 'Sam & Angel', 'cover' => '/images/themes/wanted-poster/cover.jpg'],
        5  => ['bg1' => '#262626', 'bg2' => '#0A0A0A', 'accent' => '#E5E5E5', 'text' => '#FFFFFF', 'couple' => 'Dilan & Milea', 'cover' => '/images/themes/monochrome/cover-default.jpg'],
        6  => ['bg1' => '#E0F2FE', 'bg2' => '#BAE6FD', 'accent' => '#0284C7', 'text' => '#1E3A5F', 'couple' => 'Putra & Putri', 'cover' => ''],
        7  => ['bg1' => '#F3E8FF', 'bg2' => '#DDD6FE', 'accent' => '#6D28D9', 'text' => '#3B0764', 'couple' => 'Angga & Mita', 'cover' => '/images/themes/lilac-blooms/bg-floral-portrait.jpg'],
        8  => ['bg1' => '#FFFBEB', 'bg2' => '#FDE68A', 'accent' => '#D97706', 'text' => '#451A03', 'couple' => 'Baskara & Anggun', 'cover' => '/images/themes/sunny-botanical/cover.jpg'],
        9  => ['bg1' => '#92400E', 'bg2' => '#3D1602', 'accent' => '#FDE68A', 'text' => '#FEF3C7', 'couple' => 'Dias & Azalia', 'cover' => '/images/themes/whispering-garden/cover.jpg'],
        10 => ['bg1' => '#F4F4F4', 'bg2' => '#D4D4D8', 'accent' => '#18181B', 'text' => '#111111', 'couple' => 'Angga & Selly', 'cover' => '/images/themes/newspaper/bg-vertical.jpg'],
        11 => ['bg1' => '#FAF7F2', 'bg2' => '#E5D8C1', 'accent' => '#B45309', 'text' => '#2C404E', 'couple' => 'Dias & Azalia', 'cover' => '/images/themes/nostalgic-village/bg-pendopo-sunset.jpg'],
        12 => ['bg1' => '#065F46', 'bg2' => '#022C22', 'accent' => '#FACC15', 'text' => '#ECFDF5', 'couple' => 'Rian & Maya', 'cover' => '/images/themes/champagne-bloom/demo-cover.jpg'],
        13 => ['bg1' => '#FFF7ED', 'bg2' => '#FED7AA', 'accent' => '#C2410C', 'text' => '#1E293B', 'couple' => 'Dion & Dea', 'cover' => '/images/themes/summer-vibes/dea-dion-couple.jpg'],
        14 => ['bg1' => '#F9A8D4', 'bg2' => '#EC4899', 'accent' => '#8A1538', 'text' => '#FFFFFF', 'couple' => 'Andrian & Annisa', 'cover' => '/images/themes/fairytale-castle/castle-vertical.jpg'],
        15 => ['bg1' => '#272422', 'bg2' => '#0F0E0D', 'accent' => '#DDA74F', 'text' => '#FAF5EC', 'couple' => 'Rian & Maya', 'cover' => '/images/themes/misty-romance/demo-cover.jpg'],
        16 => ['bg1' => '#F7F2E8', 'bg2' => '#DFD3BE', 'accent' => '#8B1E22', 'text' => '#2A1F1D', 'couple' => 'Rian & Maya', 'cover' => '/images/themes/museum-love/wall-bg.jpg'],
        17 => ['bg1' => '#DBEAFE', 'bg2' => '#BFDBFE', 'accent' => '#1D4ED8', 'text' => '#1E3A8A', 'couple' => 'Justin & Sisca', 'cover' => '/images/themes/ethereal-bloom/bg-watercolor-portrait.jpg'],
        18 => ['bg1' => '#FEF3C7', 'bg2' => '#FDE68A', 'accent' => '#E85A4F', 'text' => '#4A3E3D', 'couple' => 'Dias & Azalia', 'cover' => '/images/themes/crayon-dreams/bg-crayon-texture.jpg'],
        19 => ['bg1' => '#5C0D16', 'bg2' => '#2B0408', 'accent' => '#E5A93C', 'text' => '#FFFFFF', 'couple' => 'Bagas & Arina', 'cover' => '/images/themes/sahala-pattern/cover-bg.jpg'],
        20 => ['bg1' => '#2B1608', 'bg2' => '#0B0908', 'accent' => '#FBBF24', 'text' => '#FFFBEB', 'couple' => 'Dias & Azalia', 'cover' => '/images/themes/melayu-pixelated/bg-hall-clean.jpg'],
    ];

    $museumThemesPayload = $themes->map(function ($t) use ($museumVisualPresets) {
        $vp = $museumVisualPresets[$t->id] ?? [
            'bg1' => $t->tier === 'premium' ? '#3B0764' : '#065F46',
            'bg2' => $t->tier === 'premium' ? '#1E1B4B' : '#064E3B',
            'accent' => $t->tier === 'premium' ? '#FACC15' : '#A7F3D0',
            'text' => '#FFFFFF',
            'couple' => 'Rian & Maya',
            'cover' => '',
        ];
        return [
            'id' => $t->id,
            'name' => $t->name,
            'slug' => $t->slug,
            'tier' => $t->tier,
            'description' => $t->description,
            'preset_music_label' => $t->preset_music_label ?? '',
            'bg1' => $vp['bg1'],
            'bg2' => $vp['bg2'],
            'accent' => $vp['accent'],
            'text' => $vp['text'],
            'couple' => $vp['couple'],
            'cover' => $vp['cover'] ? asset(ltrim($vp['cover'], '/')) : '',
            'use_url' => auth()->check()
                ? route('dashboard.invitations.create', ['theme_id' => $t->id])
                : route('register'),
        ];
    })->values();
@endphp

<!-- Fullscreen 3D Theme Museum & Garden Modal -->
<div id="museum-3d-modal" class="hidden fixed inset-0 flex flex-col select-none" style="z-index: 60; background-color: #1e293b;" aria-hidden="true">
    <!-- Top Museum HUD Bar -->
    <div class="relative z-20 flex items-center justify-between gap-2 px-3 sm:px-5 py-2.5 border-b" style="background-color: rgba(15, 23, 42, 0.90); border-color: rgba(255,255,255,0.12); backdrop-filter: blur(8px);">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="text-xl sm:text-2xl shrink-0">🏛️</span>
            <div class="min-w-0">
                <h2 class="text-xs sm:text-sm font-extrabold text-white truncate">Museum Tema &amp; Taman SimpulTemu 3D</h2>
                <p id="museum-zone-label" class="text-[10px] sm:text-xs font-semibold truncate" style="color: #7dd3fc;">Lorong Masuk • Drag layar untuk menoleh, ketuk lukisan tema untuk melihat desain asli</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" id="museum-audio-btn" onclick="toggleMuseumAudio()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-extrabold text-white active:scale-95 transition-all cursor-pointer border" style="background-color: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.2);">
                <span>🔊</span>
                <span class="hidden sm:inline">Suara</span>
            </button>
            <button type="button" onclick="closeMuseum3D()" class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold text-white active:scale-95 transition-all cursor-pointer shadow" style="background-color: #e11d48;">
                <span>✕</span>
                <span>Tutup</span>
            </button>
        </div>
    </div>

    <!-- 3D Canvas Viewport -->
    <div class="relative flex-1 w-full overflow-hidden">
        <canvas id="museum-3d-canvas" class="block w-full h-full touch-none cursor-grab active:cursor-grabbing"></canvas>

        <!-- Hint Pill -->
        <div class="pointer-events-none absolute top-3 left-1/2 -translate-x-1/2 px-3 py-1 rounded-full text-white text-[10px] sm:text-xs font-semibold whitespace-nowrap border" style="background-color: rgba(15,23,42,0.72); border-color: rgba(255,255,255,0.15);">
            Drag menoleh • Ikuti panah di dinding • Jelajahi tiap ruangan &amp; taman
        </div>

        <!-- Bottom Navigation Controls -->
        <div class="absolute bottom-3 left-0 right-0 z-20 px-2.5 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pointer-events-none">
            <!-- Analog Joystick (Smartphone Only) -->
            <div id="museum-joystick" class="pointer-events-auto" aria-label="Analog Gerak">
                <div id="museum-joystick-knob"></div>
            </div>

            <!-- Quick Zone Jump Pills (Scrollable single row on mobile, wrap on desktop) -->
            <div id="museum-zone-pills" class="pointer-events-auto flex items-center gap-1 p-1.5 rounded-full border" style="background-color: rgba(15,23,42,0.85); border-color: rgba(255,255,255,0.14); backdrop-filter: blur(8px);">
                <button type="button" onclick="museumGoZone('outside')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold text-white hover:bg-white/15 cursor-pointer">🏛️ Depan</button>
                <button type="button" onclick="museumGoZone('entrance')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold text-white hover:bg-white/15 cursor-pointer">🚪 Lorong</button>
                <button type="button" onclick="museumGoZone('about')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #fde68a;">📜 Tentang</button>
                <button type="button" onclick="museumGoZone('center')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #fde047;">💍 Aula</button>
                <button type="button" onclick="museumGoZone('basic')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #6ee7b7;">🌿 R. Basic</button>
                <button type="button" onclick="museumGoZone('premium')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #f9a8d4;">👑 R. Premium</button>
                <button type="button" onclick="museumGoZone('garden')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #7dd3fc;">⛲ Taman</button>
                <button type="button" onclick="museumGoZone('photobooth')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #fda4af;">📸 Photobooth</button>
                <button type="button" onclick="museumGoZone('rooftop')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #fef08a;">☕ Rooftop</button>
                <button type="button" onclick="museumGoZone('stands')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #fdba74;">🍜 Stand</button>
                <button type="button" onclick="museumGoZone('rusun')" class="px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/15 cursor-pointer" style="color: #fde68a;">🏢 Rusun</button>
            </div>

            <!-- Walk D-Pad Controls (Desktop Only) -->
            <div id="museum-dpad" class="pointer-events-auto items-center gap-1 p-1.5 rounded-full border" style="background-color: rgba(15,23,42,0.85); border-color: rgba(255,255,255,0.14); backdrop-filter: blur(8px);">
                <button type="button" data-mwalk="left" aria-label="Geser Kiri" class="w-8 h-8 rounded-full text-white text-xs font-bold flex items-center justify-center touch-none cursor-pointer" style="background-color: rgba(255,255,255,0.14);">◀</button>
                <button type="button" data-mwalk="forward" aria-label="Maju" class="w-8 h-8 rounded-full text-white text-xs font-bold flex items-center justify-center touch-none cursor-pointer" style="background-color: rgba(255,255,255,0.14);">▲</button>
                <button type="button" data-mwalk="backward" aria-label="Mundur" class="w-8 h-8 rounded-full text-white text-xs font-bold flex items-center justify-center touch-none cursor-pointer" style="background-color: rgba(255,255,255,0.14);">▼</button>
                <button type="button" data-mwalk="right" aria-label="Geser Kanan" class="w-8 h-8 rounded-full text-white text-xs font-bold flex items-center justify-center touch-none cursor-pointer" style="background-color: rgba(255,255,255,0.14);">▶</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var museumThemes = @json($museumThemesPayload);
    var modalEl = document.getElementById('museum-3d-modal');
    var canvasEl = document.getElementById('museum-3d-canvas');
            var zoneLabelEl = document.getElementById('museum-zone-label');

    var mInitialized = false;
    var mRunning = false;
    var mAnimId = null;
    var mScene, mCamera, mRenderer;
    var mSculpture = null;
        var mButterflies = [];
        var mClouds = [];
        var mWaterDrops = [];
        var mRippleRings = [];
        var mStageBalloons = [];
    var mInteractMeshes = [];
    var mPhotoBoothHits = [];
    var mFountainArcs = [];
    var mVendor = null;
    var mBoomGate = null;
    var mRusunDoors = null;
    var mRusunBalcDoors = [];
    var mRoom311Door = null;
    var rsX = -38.4, rsSc = 1.30, rsZ = -26.30 - 7.90 * rsSc;
    var rsFloor = 1;
    var rsStair = null;
    var mCats = [];
    var lastZoneHint = '';
    var fotokitaUrl = 'https://studio-fotokita.zoema.web.id/';
    var fotokitaLogoUrl = @json(asset('images/partners/studio-fotokita.jpg'));
        var audioEnabled = true;
        var audioCtx = null;
        var stepPhase = 0;
        var lastStepSign = 1;
        var curBobY = 0;
        var curBobX = 0;
    var logoImgUrl = @json(asset('images/logo/logo-simpultemu.png'));

    function ensureAudioCtx() {
        if (!audioEnabled) return null;
        try {
            var AC = window.AudioContext || window.webkitAudioContext;
            if (!AC) return null;
            if (!audioCtx) audioCtx = new AC();
            if (audioCtx.state === 'suspended') audioCtx.resume().catch(function() {});
            return audioCtx;
        } catch (e) { return null; }
    }

    function playFootstepSound(surface) {
        var ctx = ensureAudioCtx();
        if (!ctx) return;
        try {
            var dur = surface === 'outdoor' ? 0.095 : 0.068;
            var bufLen = Math.floor(ctx.sampleRate * dur);
            var buf = ctx.createBuffer(1, bufLen, ctx.sampleRate);
            var data = buf.getChannelData(0);
            for (var i = 0; i < bufLen; i++) {
                data[i] = (Math.random() * 2 - 1) * Math.exp(-i / (bufLen * 0.28));
            }
            var src = ctx.createBufferSource();
            src.buffer = buf;

            var filt = ctx.createBiquadFilter();
            filt.type = surface === 'wood' ? 'bandpass' : (surface === 'outdoor' ? 'lowpass' : 'highpass');
            filt.frequency.value = surface === 'wood' ? 320 + Math.random() * 70 : (surface === 'outdoor' ? 520 + Math.random() * 140 : 420 + Math.random() * 110);

            var gain = ctx.createGain();
            gain.gain.value = surface === 'outdoor' ? 0.075 : 0.095;
            src.connect(filt);
            filt.connect(gain);
            gain.connect(ctx.destination);
            src.start();
        } catch (e) {}
    }

    window.toggleMuseumAudio = function() {
        audioEnabled = !audioEnabled;
        var btn = document.getElementById('museum-audio-btn');
        if (btn) {
            btn.innerHTML = audioEnabled ? '<span>🔊</span><span class="hidden sm:inline">Suara</span>' : '<span>🔇</span><span class="hidden sm:inline">Mati</span>';
        }
    };

    var camPos = { x: 0, y: 2.45, z: 31.2 };
    var targetPos = { x: 0, y: 2.45, z: 31.2 };
    var camYaw = 0;
    var targetYaw = 0;
    var camPitch = -0.02;
    var targetPitch = -0.02;
    var walkState = { forward: false, backward: false, left: false, right: false };
    var joyVec = { x: 0, y: 0 };

    /* ===== PROCEDURAL TEXTURES (ANTI WHITE-OUT, DETAIL TINGGI) ===== */
    function makeMarbleTileTex(c1, c2, grout, repeatX, repeatY) {
        var c = document.createElement('canvas'); c.width = 256; c.height = 256;
        var ctx = c.getContext('2d');
        ctx.fillStyle = grout; ctx.fillRect(0, 0, 256, 256);
        for (var r = 0; r < 2; r++) {
            for (var col = 0; col < 2; col++) {
                ctx.fillStyle = (r + col) % 2 === 0 ? c1 : c2;
                ctx.fillRect(col * 128 + 3, r * 128 + 3, 122, 122);
                ctx.strokeStyle = 'rgba(100,88,74,0.12)';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.moveTo(col * 128 + 14, r * 128 + 20);
                ctx.bezierCurveTo(col * 128 + 52, r * 128 + 60, col * 128 + 82, r * 128 + 44, col * 128 + 114, r * 128 + 108);
                ctx.stroke();
            }
        }
        var tex = new THREE.CanvasTexture(c);
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(repeatX || 4, repeatY || 4);
        tex.encoding = THREE.sRGBEncoding;
        return tex;
    }

    function makeWoodParquetTex(baseHex, altHex, lineHex, repeatX, repeatY) {
        var c = document.createElement('canvas'); c.width = 256; c.height = 256;
        var ctx = c.getContext('2d');
        ctx.fillStyle = lineHex; ctx.fillRect(0, 0, 256, 256);
        for (var row = 0; row < 8; row++) {
            var off = (row % 2) * 32;
            for (var col = -1; col < 3; col++) {
                ctx.fillStyle = (row + col) % 2 === 0 ? baseHex : altHex;
                ctx.fillRect(col * 128 + off + 2, row * 32 + 2, 124, 28);
                ctx.fillStyle = 'rgba(255,255,255,0.06)';
                ctx.fillRect(col * 128 + off + 2, row * 32 + 4, 124, 5);
            }
        }
        var tex = new THREE.CanvasTexture(c);
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(repeatX || 4, repeatY || 4);
        tex.encoding = THREE.sRGBEncoding;
        return tex;
    }

    function makeWainscotWallTex(upperHex, lowerHex, trimHex, repeatX) {
        var c = document.createElement('canvas'); c.width = 256; c.height = 256;
        var ctx = c.getContext('2d');
        ctx.fillStyle = upperHex; ctx.fillRect(0, 0, 256, 170);
        // Garis wallpaper halus di bagian atas
        ctx.fillStyle = 'rgba(0,0,0,0.035)';
        for (var sx = 0; sx < 256; sx += 32) { ctx.fillRect(sx, 0, 12, 170); }
        // List tengah dinding
        ctx.fillStyle = trimHex; ctx.fillRect(0, 162, 256, 14);
        // Panel wainscoting bawah
        ctx.fillStyle = lowerHex; ctx.fillRect(0, 176, 256, 80);
        ctx.strokeStyle = trimHex; ctx.lineWidth = 5;
        ctx.strokeRect(14, 186, 100, 52);
        ctx.strokeRect(142, 186, 100, 52);
        // Plint / baseboard gelap di dasar dinding
        ctx.fillStyle = '#3b2f2f'; ctx.fillRect(0, 242, 256, 14);
        var tex = new THREE.CanvasTexture(c);
        tex.wrapS = THREE.RepeatWrapping;
        tex.wrapT = THREE.ClampToEdgeWrapping;
        tex.repeat.set(repeatX || 4, 1);
        tex.encoding = THREE.sRGBEncoding;
        return tex;
    }

    function makeGrassTex(repeatX, repeatY) {
        var c = document.createElement('canvas'); c.width = 256; c.height = 256;
        var ctx = c.getContext('2d');
        ctx.fillStyle = '#3fb963'; ctx.fillRect(0, 0, 256, 256);
        var seed = 1337;
        function rnd() { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; }
        for (var p = 0; p < 80; p++) {
            ctx.fillStyle = p % 2 === 0 ? 'rgba(22,163,74,0.22)' : 'rgba(134,239,172,0.18)';
            ctx.beginPath();
            ctx.arc(rnd() * 256, rnd() * 256, 12 + rnd() * 22, 0, Math.PI * 2);
            ctx.fill();
        }
        for (var i = 0; i < 650; i++) {
            var gx = rnd() * 256, gy = rnd() * 256;
            ctx.fillStyle = i % 3 === 0 ? '#16a34a' : (i % 3 === 1 ? '#22c55e' : '#86efac');
            ctx.fillRect(gx, gy, 2 + rnd() * 2.5, 4 + rnd() * 4);
        }
        var tex = new THREE.CanvasTexture(c);
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(repeatX || 12, repeatY || 10);
        tex.encoding = THREE.sRGBEncoding;
        return tex;
    }

    function makeStonePathTex(repeatX, repeatY) {
        var c = document.createElement('canvas'); c.width = 256; c.height = 256;
        var ctx = c.getContext('2d');
        ctx.fillStyle = '#b6ab9a'; ctx.fillRect(0, 0, 256, 256);
        var tones = ['#dfd5c5', '#d6c8b2', '#cbbba3', '#e8dfd1'];
        for (var r = 0; r < 4; r++) {
            var off = (r % 2) * 32;
            for (var col = -1; col < 5; col++) {
                ctx.fillStyle = tones[(r * 3 + col + 4) % tones.length];
                ctx.fillRect(col * 64 + off + 3, r * 64 + 3, 58, 58);
            }
        }
        var tex = new THREE.CanvasTexture(c);
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(repeatX || 2, repeatY || 8);
        tex.encoding = THREE.sRGBEncoding;
        return tex;
    }

    // Tekstur seng gelombang oranye untuk stand jualan bazar di sebelah kiri museum
    function makeSengTex(baseHex, lightHex, darkHex, repeatX, repeatY) {
        var c = document.createElement('canvas'); c.width = 128; c.height = 128;
        var ctx = c.getContext('2d');
        ctx.fillStyle = baseHex || '#f97316'; ctx.fillRect(0, 0, 128, 128);
        for (var x = 0; x < 128; x += 16) {
            ctx.fillStyle = lightHex || '#fb923c'; ctx.fillRect(x, 0, 6, 128);
            ctx.fillStyle = darkHex || '#c2410c'; ctx.fillRect(x + 10, 0, 5, 128);
        }
        ctx.fillStyle = 'rgba(0,0,0,0.06)';
        ctx.fillRect(0, 118, 128, 10);
        var tex = new THREE.CanvasTexture(c);
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(repeatX || 2, repeatY || 1);
        tex.encoding = THREE.sRGBEncoding;
        return tex;
    }

    function makeSignTexture(titleText, subtitleText, bgHex, textHex, borderHex, arrowDir) {
        var c = document.createElement('canvas'); c.width = 640; c.height = 176;
        var ctx = c.getContext('2d');
        ctx.fillStyle = bgHex; ctx.fillRect(0, 0, 640, 176);
        ctx.strokeStyle = borderHex || '#d97706'; ctx.lineWidth = 10;
        ctx.strokeRect(8, 8, 624, 160);
        ctx.fillStyle = textHex; ctx.textAlign = 'center';
        if (arrowDir === 'left') {
            ctx.font = 'bold 54px sans-serif'; ctx.fillText('⬅', 68, 108);
            ctx.font = 'bold 34px sans-serif'; ctx.fillText(titleText, 355, 76);
            ctx.font = '600 22px sans-serif'; ctx.fillStyle = borderHex; ctx.fillText(subtitleText, 355, 118);
        } else if (arrowDir === 'right') {
            ctx.font = 'bold 54px sans-serif'; ctx.fillText('➡', 572, 108);
            ctx.font = 'bold 34px sans-serif'; ctx.fillText(titleText, 285, 76);
            ctx.font = '600 22px sans-serif'; ctx.fillStyle = borderHex; ctx.fillText(subtitleText, 285, 118);
        } else if (arrowDir === 'up') {
            ctx.font = 'bold 38px sans-serif'; ctx.fillText('⬆ ' + titleText + ' ⬆', 320, 78);
            ctx.font = '600 22px sans-serif'; ctx.fillStyle = borderHex; ctx.fillText(subtitleText, 320, 122);
        } else {
            ctx.font = 'bold 38px sans-serif'; ctx.fillText(titleText, 320, 76);
            ctx.font = '600 22px sans-serif'; ctx.fillStyle = borderHex; ctx.fillText(subtitleText, 320, 120);
        }
        var tex = new THREE.CanvasTexture(c);
        tex.encoding = THREE.sRGBEncoding;
        return tex;
    }

    function makeThemeArtTexture(theme) {
        var c = document.createElement('canvas'); c.width = 320; c.height = 480;
        var ctx = c.getContext('2d');
        var tex = new THREE.CanvasTexture(c);
        tex.encoding = THREE.sRGBEncoding;

        function roundRect(x, y, w, h, r) {
            ctx.beginPath();
            ctx.moveTo(x + r, y); ctx.lineTo(x + w - r, y);
            ctx.quadraticCurveTo(x + w, y, x + w, y + r);
            ctx.lineTo(x + w, y + h - r);
            ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
            ctx.lineTo(x + r, y + h);
            ctx.quadraticCurveTo(x, y + h, x, y + h - r);
            ctx.lineTo(x, y + r);
            ctx.quadraticCurveTo(x, y, x + r, y);
            ctx.closePath();
        }
        function drawImgCover(imgObj, x, y, w, h) {
            var iw = imgObj.width || 1, ih = imgObj.height || 1;
            var sc = Math.max(w / iw, h / ih);
            var dw = iw * sc, dh = ih * sc;
            ctx.drawImage(imgObj, x + (w - dw) / 2, y + (h - dh) / 2, dw, dh);
        }
        function drawArchPhoto(imgObj, cx, topY, w, h, bgCol, brdCol) {
            ctx.save();
            ctx.beginPath();
            ctx.moveTo(cx - w / 2, topY + h);
            ctx.lineTo(cx - w / 2, topY + w / 2);
            ctx.arc(cx, topY + w / 2, w / 2, Math.PI, 0, false);
            ctx.lineTo(cx + w / 2, topY + h);
            ctx.closePath();
            ctx.fillStyle = bgCol; ctx.fill();
            ctx.clip();
            if (imgObj) drawImgCover(imgObj, cx - w / 2, topY, w, h);
            ctx.restore();
            ctx.strokeStyle = brdCol; ctx.lineWidth = 4;
            ctx.beginPath();
            ctx.moveTo(cx - w / 2, topY + h);
            ctx.lineTo(cx - w / 2, topY + w / 2);
            ctx.arc(cx, topY + w / 2, w / 2, Math.PI, 0, false);
            ctx.lineTo(cx + w / 2, topY + h);
            ctx.closePath(); ctx.stroke();
        }
        function drawCountdownRow(y, boxBg, boxText) {
            var labels = [['12','HARI'],['08','JAM'],['45','MENIT'],['20','DETIK']];
            for (var i = 0; i < 4; i++) {
                var bx = 46 + i * 59;
                ctx.fillStyle = boxBg; roundRect(bx, y, 50, 38, 6); ctx.fill();
                ctx.strokeStyle = 'rgba(0,0,0,0.12)'; ctx.lineWidth = 1; ctx.stroke();
                ctx.fillStyle = boxText; ctx.textAlign = 'center';
                ctx.font = 'bold 14px sans-serif'; ctx.fillText(labels[i][0], bx + 25, y + 18);
                ctx.font = '600 8px sans-serif'; ctx.fillText(labels[i][1], bx + 25, y + 31);
            }
        }

        function paintCover(imgObj) {
            var id = Number(theme.id || 0);
            ctx.textAlign = 'center';
            ctx.shadowBlur = 0;

            if (id === 2) {
                // Basic Harmony Emerald: halaman putih bersih + kartu hijau zamrud lengkung di tengah
                ctx.fillStyle = '#fdfcf9'; ctx.fillRect(0, 0, 320, 480);
                ctx.fillStyle = '#1e6b52'; ctx.font = 'bold 18px serif'; ctx.fillText('RIAN & MAYA', 160, 56);
                ctx.fillStyle = '#1f6e55'; roundRect(52, 118, 216, 250, 24); ctx.fill();
                ctx.strokeStyle = '#d4af37'; ctx.lineWidth = 3; roundRect(64, 130, 192, 226, 18); ctx.stroke();
                ctx.fillStyle = '#fef3c7'; ctx.font = '600 12px sans-serif'; ctx.fillText('KEPADA YTH.', 160, 178);
                ctx.fillStyle = '#ffffff'; ctx.font = 'bold 18px serif'; ctx.fillText('Budi Santoso &', 160, 206);
                ctx.fillText('Pasangan', 160, 228);
                ctx.fillStyle = '#d4af37'; ctx.beginPath(); ctx.arc(160, 286, 36, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#144d39'; ctx.font = 'bold 10px sans-serif'; ctx.fillText('BUKA', 160, 283); ctx.fillText('UNDANGAN', 160, 297);
            } else if (id === 3) {
                // Basic Harmony Navy: biru tua bergaris pinstripe + frame kotak formal
                var ng = ctx.createLinearGradient(0, 0, 0, 480); ng.addColorStop(0, '#2e4d71'); ng.addColorStop(1, '#162944');
                ctx.fillStyle = ng; ctx.fillRect(0, 0, 320, 480);
                ctx.strokeStyle = 'rgba(255,255,255,0.45)'; ctx.lineWidth = 2; roundRect(44, 108, 232, 270, 10); ctx.stroke();
                ctx.fillStyle = 'rgba(255,255,255,0.16)'; roundRect(102, 40, 116, 22, 11); ctx.fill();
                ctx.fillStyle = '#e2e8f0'; ctx.font = '600 10px sans-serif'; ctx.fillText('THE WEDDING OF', 160, 55);
                ctx.fillStyle = '#cbdceb'; ctx.font = '600 12px sans-serif'; ctx.fillText('THE WEDDING OF', 160, 152);
                ctx.fillStyle = '#ffffff'; ctx.font = 'bold 28px serif'; ctx.fillText('Rian &', 160, 190); ctx.fillText('Maya', 160, 224);
                ctx.fillStyle = '#e2e8f0'; ctx.font = '600 11px sans-serif'; ctx.fillText('KEPADA YTH.', 160, 258);
                ctx.fillStyle = '#ffffff'; ctx.font = 'bold 14px sans-serif'; ctx.fillText('Budi Santoso & Pasangan', 160, 278);
                ctx.strokeStyle = '#ffffff'; ctx.lineWidth = 1.5; roundRect(96, 306, 128, 36, 6); ctx.stroke();
                ctx.fillStyle = '#ffffff'; ctx.font = 'bold 11px sans-serif'; ctx.fillText('BUKA UNDANGAN', 160, 328);
            } else if (id === 4) {
                // Basic Wanted Poster: kertas krem vintage + foto kotak + tombol coklat tua
                ctx.fillStyle = '#f3e5cc'; ctx.fillRect(0, 0, 320, 480);
                ctx.strokeStyle = '#5c3d2e'; ctx.lineWidth = 3; roundRect(18, 18, 284, 444, 14); ctx.stroke();
                ctx.fillStyle = '#3b2314'; ctx.font = 'bold 28px serif'; ctx.fillText('WEDDING', 160, 68); ctx.fillText('INVITATION', 160, 98);
                ctx.font = '600 11px sans-serif'; ctx.fillText('Sunday, 22 February 2026', 160, 124);
                ctx.fillStyle = '#d6c1a3'; ctx.fillRect(42, 142, 236, 168);
                if (imgObj) drawImgCover(imgObj, 42, 142, 236, 168);
                ctx.strokeStyle = '#5c3d2e'; ctx.lineWidth = 3; ctx.strokeRect(42, 142, 236, 168);
                ctx.fillStyle = '#3b2314'; ctx.font = 'bold 22px serif'; ctx.fillText('Anisa & Raden', 160, 344);
                ctx.fillStyle = '#4a2c1d'; roundRect(52, 370, 216, 36, 18); ctx.fill();
                ctx.fillStyle = '#fffbeb'; ctx.font = 'bold 13px sans-serif'; ctx.fillText('✉ Buka Undangan', 160, 393);
                ctx.fillStyle = '#5c3d2e'; ctx.font = 'bold 12px sans-serif'; ctx.fillText('Budi Santoso & Pasangan', 160, 434);
            } else if (id === 6 || id === 8 || id === 9) {
                // Blue Blossom (6) / Sunny Botanical (8) / Whispering Garden (9): putih/krem + foto lengkung + tombol
                var isBlue = id === 6, isSunny = id === 8;
                ctx.fillStyle = isBlue ? '#f8fcff' : '#fffdf7'; ctx.fillRect(0, 0, 320, 480);
                // Dekorasi bunga/daun atas
                ctx.fillStyle = isBlue ? '#bae6fd' : (isSunny ? '#fde68a' : '#d6ccc2');
                ctx.beginPath(); ctx.arc(40, 24, 52, 0, Math.PI * 2); ctx.arc(280, 28, 56, 0, Math.PI * 2); ctx.fill();
                if (isSunny) {
                    ctx.fillStyle = '#451a03'; ctx.font = '600 11px sans-serif'; ctx.fillText('THE WEDDING OF', 160, 68);
                    ctx.font = 'bold 26px serif'; ctx.fillText('Baskara &', 160, 98); ctx.fillText('Anggun', 160, 126);
                    drawArchPhoto(imgObj, 160, 148, 152, 186, '#fef3c7', '#e67e22');
                } else if (id === 9) {
                    ctx.fillStyle = '#5c4033'; ctx.font = 'italic bold 26px serif'; ctx.fillText('Dias & Azalia', 160, 82);
                    ctx.font = '600 11px sans-serif'; ctx.fillText('28 . 03 . 2026', 160, 102);
                    drawArchPhoto(imgObj, 160, 132, 164, 198, '#efe5d8', '#6b442a');
                } else {
                    ctx.fillStyle = '#64748b'; ctx.font = '600 10px sans-serif'; ctx.fillText('WEDDING INVITATION', 160, 44);
                    drawArchPhoto(imgObj, 160, 66, 156, 194, '#e0f2fe', '#38bdf8');
                    ctx.fillStyle = '#1e3a5f'; ctx.font = 'bold 24px serif'; ctx.fillText('Putri & Putra', 160, 294);
                    drawCountdownRow(316, '#fef9c3', '#1e3a5f');
                }
                var btnCol = isBlue ? '#1e40af' : (isSunny ? '#d97706' : '#5c3d2e');
                ctx.fillStyle = btnCol; roundRect(52, 376, 216, 36, 18); ctx.fill();
                ctx.fillStyle = '#ffffff'; ctx.font = 'bold 13px sans-serif'; ctx.fillText('✉ BUKA UNDANGAN', 160, 399);
                ctx.fillStyle = '#475569'; ctx.font = '600 11px sans-serif'; ctx.fillText('Budi Santoso & Pasangan', 160, 438);
            } else if (id === 10) {
                // Classic Newspaper: koran monokrom editorial + foto hitam putih + countdown + tombol hitam
                ctx.fillStyle = '#faf8f2'; ctx.fillRect(0, 0, 320, 480);
                ctx.strokeStyle = '#111111'; ctx.lineWidth = 2; ctx.strokeRect(18, 18, 284, 444);
                ctx.fillStyle = '#111111'; ctx.font = 'bold 12px serif'; ctx.fillText('UNDANGAN PERNIKAHAN   #2', 160, 46);
                ctx.fillRect(28, 56, 264, 2);
                ctx.fillStyle = '#d4d4d8'; ctx.fillRect(36, 70, 248, 160);
                if (imgObj) drawImgCover(imgObj, 36, 70, 248, 160);
                ctx.fillStyle = '#111111'; ctx.font = 'bold 26px serif'; ctx.fillText('Selly & Angga', 160, 268);
                ctx.font = '600 10px sans-serif'; ctx.fillText('MINGGU, 18 OKTOBER 2026', 160, 286);
                drawCountdownRow(302, '#ffffff', '#111111');
                ctx.fillStyle = '#111111'; ctx.fillRect(40, 378, 240, 36);
                ctx.fillStyle = '#ffffff'; ctx.font = 'bold 12px sans-serif'; ctx.fillText('✉ BUKA UNDANGAN', 160, 401);
            } else {
                // Full-bleed photographic front-cover (Maroon 1, Monochrome 5, Lilac 7, & Premium 11-20)
                var grad = ctx.createLinearGradient(0, 0, 0, 480);
                grad.addColorStop(0, theme.bg1 || '#1E3A8A'); grad.addColorStop(1, theme.bg2 || '#0F172A');
                ctx.fillStyle = grad; ctx.fillRect(0, 0, 320, 480);
                if (imgObj) {
                    drawImgCover(imgObj, 0, 0, 320, 480);
                    var darkOv = (id === 7 || id === 11 || id === 13 || id === 16 || id === 17 || id === 18) ? 'rgba(255,255,255,0.22)' : 'rgba(15,23,42,0.48)';
                    ctx.fillStyle = darkOv; ctx.fillRect(0, 0, 320, 480);
                }
                var isLightBg = (id === 7 || id === 11 || id === 13 || id === 16 || id === 17 || id === 18);
                ctx.strokeStyle = theme.accent || '#FACC15'; ctx.lineWidth = 3;
                roundRect(22, 22, 276, 436, 18); ctx.stroke();
                ctx.fillStyle = isLightBg ? '#1e293b' : '#ffffff';
                ctx.shadowColor = isLightBg ? 'rgba(255,255,255,0.8)' : 'rgba(0,0,0,0.75)';
                ctx.shadowBlur = 8;
                ctx.font = '600 11px sans-serif'; ctx.fillText('THE WEDDING OF', 160, 88);
                ctx.font = (id === 5 ? 'italic bold 32px serif' : 'bold 30px serif');
                ctx.fillText(theme.couple || 'Rian & Maya', 160, 134);
                ctx.shadowBlur = 0;
                ctx.fillStyle = isLightBg ? 'rgba(255,255,255,0.85)' : 'rgba(15,23,42,0.68)';
                roundRect(46, 290, 228, 62, 12); ctx.fill();
                ctx.fillStyle = isLightBg ? '#334155' : '#e2e8f0';
                ctx.font = '600 10px sans-serif'; ctx.fillText('KEPADA YTH.', 160, 314);
                ctx.font = 'bold 14px sans-serif'; ctx.fillText('Budi Santoso & Pasangan', 160, 336);
                ctx.fillStyle = isLightBg ? (theme.accent || '#1e407a') : 'rgba(255,255,255,0.92)';
                roundRect(62, 376, 196, 36, 18); ctx.fill();
                ctx.fillStyle = isLightBg ? '#ffffff' : '#0f172a';
                ctx.font = 'bold 12px sans-serif'; ctx.fillText('✉ BUKA UNDANGAN', 160, 399);
            }
            tex.needsUpdate = true;
        }

        paintCover(null);
        if (theme.cover) {
            var img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function() { paintCover(img); };
            img.src = theme.cover;
        }
        return tex;
    }

    function makeButterflyWingTexture(baseHex, accentHex, spotHex) {
        var c = document.createElement('canvas'); c.width = 128; c.height = 128;
        var ctx = c.getContext('2d');
        var grad = ctx.createLinearGradient(0, 0, 128, 128);
        grad.addColorStop(0, accentHex); grad.addColorStop(0.55, baseHex); grad.addColorStop(1, '#1e293b');
        ctx.fillStyle = grad; ctx.fillRect(0, 0, 128, 128);
        ctx.strokeStyle = '#1e293b'; ctx.lineWidth = 14;
        ctx.beginPath(); ctx.moveTo(118, 6); ctx.quadraticCurveTo(124, 64, 108, 122); ctx.stroke();
        ctx.strokeStyle = 'rgba(30,41,59,0.55)'; ctx.lineWidth = 2.6;
        [[110,18],[116,40],[112,62],[96,86],[90,108],[68,120]].forEach(function(pt, idx) {
            ctx.beginPath(); ctx.moveTo(4, idx < 3 ? 52 : 72); ctx.quadraticCurveTo(56, idx < 3 ? 36 : 84, pt[0], pt[1]); ctx.stroke();
        });
        ctx.fillStyle = '#ffffff';
        [[113,18,4],[116,36,4.5],[114,54,4],[106,84,3.8],[100,102,4],[84,115,3.8]].forEach(function(d) {
            ctx.beginPath(); ctx.arc(d[0], d[1], d[2], 0, Math.PI * 2); ctx.fill();
        });
        [{x:76,y:34,r:14,col:spotHex},{x:64,y:96,r:11,col:spotHex}].forEach(function(sp) {
            ctx.fillStyle = sp.col; ctx.beginPath(); ctx.arc(sp.x, sp.y, sp.r, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.arc(sp.x-3, sp.y-3, 4, 0, Math.PI * 2); ctx.fill();
        });
        var tex = new THREE.CanvasTexture(c);
        tex.encoding = THREE.sRGBEncoding;
        return tex;
    }

    /* ===== BUILD COMPLEX MULTI-ROOM MUSEUM + GARDEN ===== */
    function initMuseumScene() {
        if (mInitialized || typeof THREE === 'undefined' || !canvasEl) return;
        var isLowMobile = (window.innerWidth < 640);
        try {
            mRenderer = new THREE.WebGLRenderer({ canvas: canvasEl, antialias: !isLowMobile, powerPreference: 'high-performance' });
        } catch (err) {
            if (zoneLabelEl) zoneLabelEl.textContent = 'WebGL tidak tersedia di perangkat ini';
            return;
        }
        mInitialized = true;

        var maxDpr = (window.innerWidth < 768) ? 1.25 : 1.5;
        mRenderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxDpr));
        mRenderer.setSize(canvasEl.clientWidth, canvasEl.clientHeight, false);
        mRenderer.outputEncoding = THREE.sRGBEncoding;
        mRenderer.toneMapping = THREE.ACESFilmicToneMapping;
        mRenderer.toneMappingExposure = 0.88;

        mScene = new THREE.Scene();
        mScene.background = new THREE.Color(0x7dd3fc);
        mScene.fog = new THREE.Fog(0xbae6fd, 32, 74);

        mCamera = new THREE.PerspectiveCamera(58, canvasEl.clientWidth / Math.max(1, canvasEl.clientHeight), 0.1, 92);

        // Pencahayaan hangat & seimbang (tidak memutihkan ruangan!)
        mScene.add(new THREE.AmbientLight(0xfff4e6, 0.44));
        mScene.add(new THREE.HemisphereLight(0xdbeafe, 0x6b5b4b, 0.38));
        var sunLight = new THREE.DirectionalLight(0xfffbeb, 0.58);
        sunLight.position.set(12, 24, -18);
        mScene.add(sunLight);

        // Point lights hangat di tiap ruangan
        var roomLights = [
            { x: 0, y: 3.6, z: 9.0, c: 0xffe8c2, i: 0.75, d: 14 },
            { x: 0, y: 4.4, z: -5.5, c: 0xfff3d6, i: 0.85, d: 18 },
            { x: -14.5, y: 4.0, z: -6.0, c: 0xd1fae5, i: 0.75, d: 18 },
            { x: 14.5, y: 4.0, z: -6.0, c: 0xfde68a, i: 0.80, d: 18 }
        ];
        roomLights.forEach(function(rl) {
            var pl = new THREE.PointLight(rl.c, rl.i, rl.d, 1.5);
            pl.position.set(rl.x, rl.y, rl.z);
            mScene.add(pl);
        });

        // Shared Materials & Textures
        var marbleHallFloorMat = new THREE.MeshStandardMaterial({ map: makeMarbleTileTex('#e8dfd1', '#cbbda8', '#8d7d6a', 2, 4), roughness: 0.52 });
        var marbleAtriumFloorMat = new THREE.MeshStandardMaterial({ map: makeMarbleTileTex('#ebe3d6', '#d6c8b4', '#9c8c79', 5, 6), roughness: 0.50 });
        var oakFloorMat = new THREE.MeshStandardMaterial({ map: makeWoodParquetTex('#9e7450', '#875f3e', '#593b24', 5, 5), roughness: 0.65 });
        var walnutFloorMat = new THREE.MeshStandardMaterial({ map: makeWoodParquetTex('#5c3d2e', '#4b3023', '#2d1b12', 5, 5), roughness: 0.58 });
        var atriumWallMat = new THREE.MeshStandardMaterial({ map: makeWainscotWallTex('#e8dfd2', '#cbbba6', '#8d6e4f', 4), roughness: 0.82 });
        var basicWallMat = new THREE.MeshStandardMaterial({ map: makeWainscotWallTex('#dceee5', '#4f826a', '#2f5443', 4), roughness: 0.82 });
        var premWallMat = new THREE.MeshStandardMaterial({ map: makeWainscotWallTex('#f2e3df', '#7d3448', '#c59b27', 4), roughness: 0.80 });
        var ceilingWoodMat = new THREE.MeshStandardMaterial({ color: 0x6b4f3a, roughness: 0.85 });
        var ceilingCreamMat = new THREE.MeshStandardMaterial({ color: 0xd9cdbd, roughness: 0.85 });
        var pillarStoneMat = new THREE.MeshStandardMaterial({ color: 0xd4c6b2, roughness: 0.65 });
        var goldMat = new THREE.MeshStandardMaterial({ color: 0xd4a024, roughness: 0.34, metalness: 0.32 });
        var darkWoodMat = new THREE.MeshStandardMaterial({ color: 0x4a3222, roughness: 0.62 });
        var roseGoldMat = new THREE.MeshStandardMaterial({ color: 0xd98a7c, roughness: 0.36, metalness: 0.25 });
        var carpetRedMat = new THREE.MeshStandardMaterial({ color: 0xb91c3c, roughness: 0.82 });
        var velvetBenchMat = new THREE.MeshStandardMaterial({ color: 0x831843, roughness: 0.85 });
        var sageBenchMat = new THREE.MeshStandardMaterial({ color: 0x166534, roughness: 0.85 });
        var lampGlowMat = new THREE.MeshStandardMaterial({ color: 0xfef08a, emissive: 0xfacc15, emissiveIntensity: 0.9 });

        function addPottedPlant(px, pz, scale) {
            var pg = new THREE.Group();
            pg.position.set(px, 0, pz);
            var pot = new THREE.Mesh(new THREE.CylinderGeometry(0.30, 0.22, 0.56, 12), new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.65 }));
            pot.position.y = 0.28;
            var soil = new THREE.Mesh(new THREE.CylinderGeometry(0.27, 0.27, 0.05, 10), darkWoodMat);
            soil.position.y = 0.55;
            var leafMat = new THREE.MeshStandardMaterial({ color: 0x15803d, roughness: 0.72 });
            var leafLight = new THREE.MeshStandardMaterial({ color: 0x22c55e, roughness: 0.72 });
            for (var li = 0; li < 7; li++) {
                var ang = (li / 7) * Math.PI * 2;
                var leaf = new THREE.Mesh(new THREE.SphereGeometry(0.26, 8, 7), li % 2 === 0 ? leafMat : leafLight);
                leaf.scale.set(0.65, 1.4, 0.55);
                leaf.position.set(Math.cos(ang) * 0.16, 0.85 + (li % 2) * 0.16, Math.sin(ang) * 0.16);
                leaf.rotation.z = -Math.cos(ang) * 0.45;
                leaf.rotation.x = Math.sin(ang) * 0.45;
                pg.add(leaf);
            }
            pg.add(pot, soil);
            var s = scale || 1;
            pg.scale.set(s, s, s);
            mScene.add(pg);
        }

        function addBench(bx, bz, rotY, seatMat) {
            var bg = new THREE.Group();
            bg.position.set(bx, 0, bz);
            bg.rotation.y = rotY;
            var seat = new THREE.Mesh(new THREE.BoxGeometry(2.1, 0.18, 0.72), seatMat);
            seat.position.y = 0.48;
            var legGeo = new THREE.BoxGeometry(0.12, 0.42, 0.58);
            var l1 = new THREE.Mesh(legGeo, darkWoodMat); l1.position.set(-0.85, 0.21, 0);
            var l2 = new THREE.Mesh(legGeo, darkWoodMat); l2.position.set(0.85, 0.21, 0);
            var rail = new THREE.Mesh(new THREE.BoxGeometry(1.7, 0.08, 0.12), goldMat); rail.position.set(0, 0.25, 0);
            bg.add(seat, l1, l2, rail);
            mScene.add(bg);
        }

        function addArchPortal(px, pz, rotY, width, height, matTrim) {
            var g = new THREE.Group();
            g.position.set(px, 0, pz);
            g.rotation.y = rotY;
            var pGeo = new THREE.BoxGeometry(0.42, height, 0.50);
            var pL = new THREE.Mesh(pGeo, matTrim); pL.position.set(-width / 2, height / 2, 0);
            var pR = new THREE.Mesh(pGeo, matTrim); pR.position.set(width / 2, height / 2, 0);
            var topBar = new THREE.Mesh(new THREE.BoxGeometry(width + 0.62, 0.34, 0.54), matTrim);
            topBar.position.set(0, height + 0.08, 0);
            // Lengkungan emas terpasang rapat ke kedua tiang dalam + lis vertikal menapak lantai (tidak melayang!)
            var archR = width / 2 - 0.21;
            var springY = Math.max(1.2, height - archR - 0.14);
            var arch = new THREE.Mesh(new THREE.TorusGeometry(archR, 0.105, 10, 30, Math.PI), goldMat);
            arch.position.set(0, springY, 0.10);
            var jambGeo = new THREE.CylinderGeometry(0.105, 0.105, springY, 10);
            var jL = new THREE.Mesh(jambGeo, goldMat); jL.position.set(-archR, springY / 2, 0.10);
            var jR = new THREE.Mesh(jambGeo, goldMat); jR.position.set(archR, springY / 2, 0.10);
            g.add(pL, pR, topBar, arch, jL, jR);
            mScene.add(g);
        }

        function addWallSign(x, y, z, rotY, w, h, title, sub, bgHex, txtHex, brdHex, arrow) {
            var m = new THREE.Mesh(
                new THREE.PlaneGeometry(w, h),
                new THREE.MeshBasicMaterial({ map: makeSignTexture(title, sub, bgHex, txtHex, brdHex, arrow), side: THREE.DoubleSide })
            );
            m.position.set(x, y, z);
            m.rotation.y = rotY;
            mScene.add(m);
        }

        /* ===== HELPER LAMPU GANTUNG PLAFON (TIAP RUANGAN) ===== */
        function addPendantLamp(lx, lyTop, lz, dropLen, radius, rimMat) {
            var lg = new THREE.Group();
            var rod = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, dropLen, 8), goldMat);
            rod.position.set(lx, lyTop - dropLen / 2, lz);
            var shade = new THREE.Mesh(new THREE.CylinderGeometry(radius * 0.55, radius, 0.22, 16), rimMat || goldMat);
            shade.position.set(lx, lyTop - dropLen, lz);
            var bulb = new THREE.Mesh(new THREE.SphereGeometry(radius * 0.52, 12, 10), lampGlowMat);
            bulb.position.set(lx, lyTop - dropLen - 0.14, lz);
            lg.add(rod, shade, bulb);
            mScene.add(lg);
        }

        /* ===== 1. LORONG MASUK (z: 3.5 s/d 14.5, x: -3.2 s/d +3.2) ===== */
        var hallFloor = new THREE.Mesh(new THREE.BoxGeometry(6.4, 0.2, 11.0), marbleHallFloorMat);
        hallFloor.position.set(0, -0.1, 9.0);
        var hallCeil = new THREE.Mesh(new THREE.BoxGeometry(6.6, 0.2, 11.2), ceilingCreamMat);
        hallCeil.position.set(0, 4.5, 9.0);
        // Dinding kiri lorong berlubang pintu masuk ke Ruang Tentang SimpulTemu (z: 6.6 .. 10.6)
        var hallWallLF = new THREE.Mesh(new THREE.BoxGeometry(0.3, 4.6, 3.9), atriumWallMat);
        hallWallLF.position.set(-3.2, 2.25, 12.55);
        var hallWallLB = new THREE.Mesh(new THREE.BoxGeometry(0.3, 4.6, 3.1), atriumWallMat);
        hallWallLB.position.set(-3.2, 2.25, 5.05);
        var hallWallLTop = new THREE.Mesh(new THREE.BoxGeometry(0.3, 1.0, 4.2), atriumWallMat);
        hallWallLTop.position.set(-3.2, 4.08, 8.6);
        var hallWallR = new THREE.Mesh(new THREE.BoxGeometry(0.3, 4.6, 11.0), atriumWallMat);
        hallWallR.position.set(3.2, 2.25, 9.0);
        // Dinding depan lorong TERBUKA (gerbang utama masuk dari jalan luar di z = 14.5!)
        var hallFrontL = new THREE.Mesh(new THREE.BoxGeometry(1.1, 4.6, 0.35), atriumWallMat);
        hallFrontL.position.set(-2.75, 2.25, 14.5);
        var hallFrontR = hallFrontL.clone(); hallFrontR.position.x = 2.75;
        var hallFrontTop = new THREE.Mesh(new THREE.BoxGeometry(4.6, 1.0, 0.35), atriumWallMat);
        hallFrontTop.position.set(0, 4.1, 14.5);
        mScene.add(hallFloor, hallCeil, hallWallLF, hallWallLB, hallWallLTop, hallWallR, hallFrontL, hallFrontR, hallFrontTop);
        addArchPortal(-3.2, 8.6, Math.PI / 2, 3.7, 3.55, pillarStoneMat);

        /* ===== 1B. RUANG KHUSUS "TENTANG SIMPULTEMU" (GULUNGAN KERTAS KUNO) ===== */
        var abFloor = new THREE.Mesh(new THREE.BoxGeometry(11.8, 0.2, 9.4), walnutFloorMat); abFloor.position.set(-9.1, -0.1, 8.9);
        var abCeil = new THREE.Mesh(new THREE.BoxGeometry(12.2, 0.2, 9.8), ceilingWoodMat); abCeil.position.set(-9.1, 4.6, 8.9);
        var abWallMat = new THREE.MeshStandardMaterial({ map: makeWainscotWallTex('#f3e5cc', '#6b4226', '#c59b27', 3), roughness: 0.84 });
        var abBack = new THREE.Mesh(new THREE.BoxGeometry(12.0, 4.7, 0.3), abWallMat); abBack.position.set(-9.1, 2.3, 4.2);
        var abFront = new THREE.Mesh(new THREE.BoxGeometry(12.0, 4.7, 0.3), abWallMat); abFront.position.set(-9.1, 2.3, 13.6);
        var abFarL = new THREE.Mesh(new THREE.BoxGeometry(0.3, 4.7, 9.6), abWallMat); abFarL.position.set(-15.0, 2.3, 8.9);
        var abRoof = new THREE.Mesh(new THREE.BoxGeometry(12.4, 1.0, 9.9), new THREE.MeshStandardMaterial({ color: 0xeae0d0, roughness: 0.72 })); abRoof.position.set(-9.1, 5.15, 8.9);
        var abTh = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.036, 3.8), new THREE.MeshStandardMaterial({ color: 0xc59b27, roughness: 0.42, metalness: 0.25 })); abTh.position.set(-3.2, 0.018, 8.6);
        mScene.add(abFloor, abCeil, abBack, abFront, abFarL, abRoof, abTh);
        var abLight = new THREE.PointLight(0xfde68a, 0.9, 16, 1.5); abLight.position.set(-9.1, 3.9, 8.9); mScene.add(abLight);
        addPendantLamp(-6.8, 4.5, 8.9, 0.65, 0.32, goldMat);
        addPendantLamp(-11.4, 4.5, 8.9, 0.65, 0.32, goldMat);
        addBench(-9.1, 8.9, 0, velvetBenchMat);
        addPottedPlant(-13.8, 5.2, 0.95);
        addPottedPlant(-13.8, 12.6, 0.95);
        addWallSign(-3.45, 3.92, 8.6, -Math.PI / 2, 2.7, 0.66, 'LORONG UTAMA', 'Kembali ke Aula', '#1e293b', '#ffffff', '#fde047', 'up');

        function makeAncientScrollTex(title, lines) {
            var c = document.createElement('canvas'); c.width = 480; c.height = 600;
            var ctx = c.getContext('2d');
            // Gradasi kertas perkamen kuno hangat
            var pg = ctx.createRadialGradient(240, 290, 40, 240, 300, 340);
            pg.addColorStop(0, '#f8e6be');
            pg.addColorStop(0.7, '#e2be84');
            pg.addColorStop(1, '#b88346');
            ctx.fillStyle = pg; ctx.fillRect(0, 0, 480, 600);
            // Bercak serat tua lembut
            var s = 41; function sr() { s = (s * 16807) % 2147483647; return (s - 1) / 2147483646; }
            for (var b = 0; b < 32; b++) {
                ctx.fillStyle = b % 2 === 0 ? 'rgba(139,90,43,0.08)' : 'rgba(255,248,220,0.14)';
                ctx.beginPath(); ctx.arc(sr() * 480, sr() * 600, 18 + sr() * 48, 0, Math.PI * 2); ctx.fill();
            }
            ctx.strokeStyle = 'rgba(107,62,25,0.45)'; ctx.lineWidth = 4; ctx.strokeRect(24, 24, 432, 552);
            ctx.strokeStyle = 'rgba(107,62,25,0.25)'; ctx.lineWidth = 1.5; ctx.strokeRect(34, 34, 412, 532);
            ctx.fillStyle = '#4a2511'; ctx.textAlign = 'center';
            ctx.font = 'bold 30px serif'; ctx.fillText(title, 240, 96);
            ctx.strokeStyle = '#8b4513'; ctx.lineWidth = 2.5;
            ctx.beginPath(); ctx.moveTo(86, 118); ctx.lineTo(394, 118); ctx.stroke();
            ctx.font = '600 20px serif'; ctx.fillStyle = '#3b2314';
            var yPos = 172;
            lines.forEach(function(ln) {
                if (ln === '') { yPos += 14; return; }
                ctx.fillText(ln, 240, yPos); yPos += 34;
            });
            ctx.fillStyle = '#7c2d12'; ctx.font = 'italic bold 17px serif';
            ctx.fillText('— SimpulTemu • Bersama dalam Setiap Momen —', 240, 526);
            var tex = new THREE.CanvasTexture(c); tex.encoding = THREE.sRGBEncoding; return tex;
        }

        function createAncientScroll(x, y, z, rotY, title, lines) {
            var sg = new THREE.Group();
            sg.position.set(x, y, z); sg.rotation.y = rotY;
            var paper = new THREE.Mesh(
                new THREE.PlaneGeometry(2.15, 2.68),
                new THREE.MeshStandardMaterial({ map: makeAncientScrollTex(title, lines), roughness: 0.9, side: THREE.DoubleSide })
            );
            var rollerGeo = new THREE.CylinderGeometry(0.11, 0.11, 2.48, 16);
            var topRoll = new THREE.Mesh(rollerGeo, goldMat); topRoll.rotation.z = Math.PI / 2; topRoll.position.set(0, 1.38, 0.06);
            var botRoll = new THREE.Mesh(rollerGeo, goldMat); botRoll.rotation.z = Math.PI / 2; botRoll.position.set(0, -1.38, 0.06);
            var knobGeo = new THREE.SphereGeometry(0.14, 12, 10);
            [[-1.28,1.38],[1.28,1.38],[-1.28,-1.38],[1.28,-1.38]].forEach(function(kp) {
                var kb = new THREE.Mesh(knobGeo, darkWoodMat); kb.position.set(kp[0], kp[1], 0.06); sg.add(kb);
            });
            // Tali gantungan merah-emas di atas gulungan
            var cord = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.02, 0.55, 6), goldMat);
            cord.position.set(-0.7, 1.66, 0.02); cord.rotation.z = -0.35;
            var cord2 = cord.clone(); cord2.position.x = 0.7; cord2.rotation.z = 0.35;
            sg.add(paper, topRoll, botRoll, cord, cord2);
            mScene.add(sg);
        }

        createAncientScroll(-11.2, 2.25, 4.44, 0, 'Tentang SimpulTemu', [
            'Platform undangan pernikahan',
            'digital modern, praktis, dan',
            'penuh kehangatan untuk setiap',
            'pasangan di Indonesia.',
            '',
            'Kami hadir membantu momen',
            'spesialmu terasa berkelas,',
            'mudah dibagikan, dan selalu',
            'dikenang sepanjang masa.'
        ]);
        createAncientScroll(-7.0, 2.25, 4.44, 0, 'Misi Kami', [
            '1. Menghadirkan beragam desain',
            '   eksklusif Basic & Premium.',
            '2. Memudahkan pasangan bikin',
            '   undangan tanpa perlu koding.',
            '3. Mengurangi limbah kertas',
            '   dengan undangan digital',
            '   ramah lingkungan & cepat.',
            '4. Selalu menjaga kualitas',
            '   tampilan rapi di semua HP.'
        ]);
        createAncientScroll(-14.76, 2.25, 8.9, Math.PI / 2, 'Mengapa Memilih Kami?', [
            '★ Gratis untuk mulai (1 undangan',
            '   Basic pertama tanpa biaya).',
            '★ Harga terjangkau sekali bayar',
            '   tanpa langganan bulanan.',
            '★ Bebas revisi data acara,',
            '   foto & lagu kapan saja.',
            '★ Pengerjaan super cepat,',
            '   siap sebar dalam hitungan menit.'
        ]);
        createAncientScroll(-9.1, 2.25, 13.36, Math.PI, 'Fitur Unggulan', [
            '♥ Beragam Pilihan Tema Elegan',
            '♥ RSVP & Ucapan Doa Tamu',
            '♥ Musik Latar Otomatis',
            '♥ Amplop Digital & Rekening',
            '♥ Navigasi Google Maps',
            '♥ Hitung Mundur Acara',
            '♥ Galeri Foto & Love Story',
            '♥ Siap Sebar via WhatsApp'
        ]);

        // Karpet merah berbingkai emas (terbagi rapi agar tidak menembus pedestal tengah!)
        var carpetBorder1 = new THREE.Mesh(new THREE.BoxGeometry(2.2, 0.018, 18.4), goldMat);
        carpetBorder1.position.set(0, 0.009, 5.2);
        var carpetMain1 = new THREE.Mesh(new THREE.BoxGeometry(1.88, 0.024, 18.3), carpetRedMat);
        carpetMain1.position.set(0, 0.016, 5.2);
        var carpetBorder2 = new THREE.Mesh(new THREE.BoxGeometry(2.2, 0.018, 7.6), goldMat);
        carpetBorder2.position.set(0, 0.009, -11.7);
        var carpetMain2 = new THREE.Mesh(new THREE.BoxGeometry(1.88, 0.024, 7.5), carpetRedMat);
        carpetMain2.position.set(0, 0.016, -11.7);
        mScene.add(carpetBorder1, carpetMain1, carpetBorder2, carpetMain2);

        // Balok plafon, lampu gantung plafon, & pilar klasik di lorong masuk
        for (var hz = 12.8; hz >= 4.8; hz -= 2.65) {
            var beam = new THREE.Mesh(new THREE.BoxGeometry(6.3, 0.22, 0.24), ceilingWoodMat);
            beam.position.set(0, 4.32, hz);
            mScene.add(beam);
            [-2.85, 2.85].forEach(function(hx) {
                var pil = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.20, 4.3, 12), pillarStoneMat);
                pil.position.set(hx, 2.15, hz);
                var pCap = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.16, 0.46), goldMat);
                pCap.position.set(hx, 4.25, hz);
                var sconce = new THREE.Mesh(new THREE.SphereGeometry(0.14, 10, 8), lampGlowMat);
                sconce.position.set(hx + (hx < 0 ? 0.22 : -0.22), 2.75, hz);
                mScene.add(pil, pCap, sconce);
            });
        }
        // 3 Lampu gantung kuningan di sepanjang langit-langit lorong masuk
        addPendantLamp(0, 4.4, 11.8, 0.65, 0.30, goldMat);
        addPendantLamp(0, 4.4, 9.0, 0.65, 0.30, goldMat);
        addPendantLamp(0, 4.4, 6.2, 0.65, 0.30, goldMat);

        addPottedPlant(-2.4, 13.0, 1.0);
        addPottedPlant(2.4, 13.0, 1.0);
        addWallSign(0, 4.62, 3.82, 0, 4.2, 0.90, 'MUSEUM TEMA SIMPULTEMU', 'Silakan Masuk ke Aula Utama', '#1e293b', '#ffffff', '#facc15', 'up');
        addWallSign(-2.92, 3.92, 8.6, Math.PI / 2, 2.95, 0.64, 'TENTANG SIMPULTEMU', 'Visi, Misi & Mengapa Memilih Kami', '#451a03', '#fde68a', '#f59e0b', 'up');
        addWallSign(3.02, 2.58, 8.82, -Math.PI / 2, 2.15, 0.62, 'RUANG PREMIUM', 'Belok Kanan di Aula', '#4c0519', '#ffffff', '#fde047', 'left');

        /* ===== 2. AULA UTAMA / ATRIUM (x: -7 s/d +7, z: -15.5 s/d +3.5) — TANPA OVERLAP LANTAI ===== */
        var atFloor = new THREE.Mesh(new THREE.BoxGeometry(14.0, 0.2, 19.0), marbleAtriumFloorMat);
        atFloor.position.set(0, -0.1, -6.0);
        var atCeil = new THREE.Mesh(new THREE.BoxGeometry(14.4, 0.2, 19.4), ceilingCreamMat);
        atCeil.position.set(0, 5.4, -6.0);
        mScene.add(atFloor, atCeil);

        // Lis ambang pintu emas/batu penutup sambungan lantai antar ruangan (anti kedap-kedip!)
        var thresholdMat = new THREE.MeshStandardMaterial({ color: 0xc59b27, roughness: 0.42, metalness: 0.25 });
        var thBasic = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.036, 3.9), thresholdMat); thBasic.position.set(-7.0, 0.018, -6.0);
        var thPrem = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.036, 3.9), thresholdMat); thPrem.position.set(7.0, 0.018, -6.0);
        var thHall = new THREE.Mesh(new THREE.BoxGeometry(5.2, 0.036, 0.42), thresholdMat); thHall.position.set(0, 0.018, 3.5);
        var thGarden = new THREE.Mesh(new THREE.BoxGeometry(5.6, 0.036, 0.44), thresholdMat); thGarden.position.set(0, 0.018, -15.5);
        var thFront = new THREE.Mesh(new THREE.BoxGeometry(4.6, 0.036, 0.46), thresholdMat); thFront.position.set(0, 0.018, 14.5);
        mScene.add(thBasic, thPrem, thHall, thGarden, thFront);

        // Balok silang plafon aula
        for (var az = 1.5; az >= -13.5; az -= 3.7) {
            var aBeam = new THREE.Mesh(new THREE.BoxGeometry(14.0, 0.28, 0.28), ceilingWoodMat);
            aBeam.position.set(0, 5.2, az);
            mScene.add(aBeam);
        }

        // Dinding depan aula (lubang pintu lorong x: -2.8 .. +2.8)
        var atriumTopMat = new THREE.MeshStandardMaterial({ color: 0xe8dfd2, roughness: 0.82 });
        var atFrontL = new THREE.Mesh(new THREE.BoxGeometry(4.4, 5.5, 0.3), atriumWallMat); atFrontL.position.set(-4.9, 2.7, 3.5);
        var atFrontR = atFrontL.clone(); atFrontR.position.x = 4.9;
        var atFrontTop = new THREE.Mesh(new THREE.BoxGeometry(5.4, 1.3, 0.3), atriumTopMat); atFrontTop.position.set(0, 4.8, 3.5);
        // Dinding belakang aula (lubang pintu Taman Luar x: -2.9 .. +2.9, dipotong pas bebas Z-fighting!)
        var atBackL = new THREE.Mesh(new THREE.BoxGeometry(4.2, 5.5, 0.3), atriumWallMat); atBackL.position.set(-5.0, 2.7, -15.5);
        var atBackR = atBackL.clone(); atBackR.position.x = 5.0;
        var atBackTop = new THREE.Mesh(new THREE.BoxGeometry(5.8, 1.25, 0.3), atriumTopMat); atBackTop.position.set(0, 4.82, -15.5);
        // Dinding kiri aula (lubang ke Ruang Basic z: -8.0 .. -4.0, dipotong pas bebas Z-fighting!)
        var atLeftF = new THREE.Mesh(new THREE.BoxGeometry(0.32, 5.5, 7.6), atriumWallMat); atLeftF.position.set(-7.0, 2.7, -0.2);
        var atLeftB = new THREE.Mesh(new THREE.BoxGeometry(0.32, 5.5, 7.6), atriumWallMat); atLeftB.position.set(-7.0, 2.7, -11.8);
        var atLeftTop = new THREE.Mesh(new THREE.BoxGeometry(0.32, 1.5, 4.0), atriumTopMat); atLeftTop.position.set(-7.0, 4.7, -6.0);
        // Dinding kanan aula (lubang ke Ruang Premium z: -8.0 .. -4.0)
        var atRightF = atLeftF.clone(); atRightF.position.x = 7.0;
        var atRightB = atLeftB.clone(); atRightB.position.x = 7.0;
        var atRightTop = atLeftTop.clone(); atRightTop.position.x = 7.0;
        mScene.add(atFrontL, atFrontR, atFrontTop, atBackL, atBackR, atBackTop, atLeftF, atLeftB, atLeftTop, atRightF, atRightB, atRightTop);

        addArchPortal(0, 14.5, 0, 4.4, 3.6, pillarStoneMat);
        addArchPortal(0, 3.5, 0, 5.2, 4.0, pillarStoneMat);
        addArchPortal(0, -15.5, 0, 5.6, 4.1, pillarStoneMat);
        addArchPortal(-7.0, -6.0, Math.PI / 2, 3.9, 3.9, pillarStoneMat);
        addArchPortal(7.0, -6.0, Math.PI / 2, 3.9, 3.9, pillarStoneMat);

        // Petunjuk Panah Besar di Dinding Aula Utama (diposisikan maju & tinggi agar bebas dari lengkungan!)
        addWallSign(-6.62, 4.48, -6.0, Math.PI / 2, 3.6, 0.86, 'RUANG BASIC', 'Tema Gratis • Masuk ke Sini', '#064e3b', '#ffffff', '#6ee7b7', 'up');
        addWallSign(6.62, 4.48, -6.0, -Math.PI / 2, 3.6, 0.86, 'RUANG PREMIUM', 'Tema Rp59.000 • Masuk ke Sini', '#4c0519', '#ffffff', '#fde047', 'up');
        addWallSign(0, 4.72, -15.05, 0, 4.8, 0.90, 'TAMAN & PANGGUNG NIKAH', 'Keluar ke Area Outdoor & Air Mancur', '#0c4a6e', '#ffffff', '#7dd3fc', 'up');
        addWallSign(-4.7, 2.55, -15.28, 0, 2.8, 0.80, 'RUANG BASIC', 'Di Sebelah Kiri', '#064e3b', '#ffffff', '#6ee7b7', 'left');
        addWallSign(4.7, 2.55, -15.28, 0, 2.8, 0.80, 'RUANG PREMIUM', 'Di Sebelah Kanan', '#4c0519', '#ffffff', '#fde047', 'right');

        // Pedestal Tengah Aula: Patung Monumen & Vas Bunga Pernikahan (MENAPAK KOKOH, TIDAK MELAYANG!)
        var ped1 = new THREE.Mesh(new THREE.CylinderGeometry(1.18, 1.38, 0.42, 24), pillarStoneMat); ped1.position.set(0, 0.21, -6.0);
        var ped2 = new THREE.Mesh(new THREE.CylinderGeometry(0.76, 0.88, 0.92, 24), darkWoodMat); ped2.position.set(0, 0.86, -6.0);
        var ped3 = new THREE.Mesh(new THREE.CylinderGeometry(1.02, 0.92, 0.16, 24), goldMat); ped3.position.set(0, 1.38, -6.0);
        mScene.add(ped1, ped2, ped3);

        mSculpture = new THREE.Group();
        mSculpture.position.set(0, 1.46, -6.0);
        // Alas beludru merah bulat menapak penuh di atas pedestal emas
        var cushion = new THREE.Mesh(new THREE.CylinderGeometry(0.72, 0.78, 0.14, 24), carpetRedMat);
        cushion.position.y = 0.07;
        // Dudukan kuningan + Guci bunga klasik porselen putih-emas menapak penuh di atas bantalan
        var urnFoot = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.42, 0.18, 18), goldMat);
        urnFoot.position.y = 0.23;
        var urnStem = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.28, 0.42, 16), pillarStoneMat);
        urnStem.position.y = 0.52;
        var urnBody = new THREE.Mesh(new THREE.CylinderGeometry(0.46, 0.24, 0.58, 18), new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.35 }));
        urnBody.position.y = 0.96;
        var urnRim = new THREE.Mesh(new THREE.TorusGeometry(0.46, 0.045, 10, 24), goldMat);
        urnRim.rotation.x = Math.PI / 2; urnRim.position.y = 1.24;
        // Buket mawar merah, pink & daun hijau rimbun di dalam guci
        var bouqCols = [0xf43f5e, 0xf472b6, 0xfef08a, 0xffffff, 0xfb7185];
        var leafM = new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.72 });
        for (var lf = 0; lf < 8; lf++) {
            var la = (lf / 8) * Math.PI * 2;
            var leafMesh = new THREE.Mesh(new THREE.SphereGeometry(0.18, 8, 6), leafM);
            leafMesh.scale.set(0.7, 1.3, 0.5);
            leafMesh.position.set(Math.cos(la) * 0.38, 1.32, Math.sin(la) * 0.38);
            leafMesh.rotation.z = -Math.cos(la) * 0.6;
            leafMesh.rotation.x = Math.sin(la) * 0.6;
            mSculpture.add(leafMesh);
        }
        for (var bl = 0; bl < 9; bl++) {
            var ba = (bl / 8) * Math.PI * 2;
            var isTop = bl === 8;
            var flMesh = new THREE.Mesh(new THREE.SphereGeometry(isTop ? 0.20 : 0.16, 10, 8), new THREE.MeshStandardMaterial({ color: bouqCols[bl % bouqCols.length], roughness: 0.45 }));
            flMesh.position.set(isTop ? 0 : Math.cos(ba) * 0.26, isTop ? 1.56 : 1.38 + (bl % 2) * 0.08, isTop ? 0 : Math.sin(ba) * 0.26);
            mSculpture.add(flMesh);
        }
        // Sepasang cincin emas tertancap rapi di atas bantalan depan guci (tidak melayang!)
        var stR1 = new THREE.Mesh(new THREE.TorusGeometry(0.18, 0.036, 10, 20), goldMat);
        stR1.position.set(-0.08, 0.28, 0.52); stR1.rotation.y = 0.25;
        var stR2 = new THREE.Mesh(new THREE.TorusGeometry(0.18, 0.036, 10, 20), roseGoldMat);
        stR2.position.set(0.08, 0.28, 0.50); stR2.rotation.y = -0.25;
        mSculpture.add(cushion, urnFoot, urnStem, urnBody, urnRim, stR1, stR2);
        mScene.add(mSculpture);

        // Chandelier Emas Bertingkat di Aula Tengah + 4 Lampu Gantung Sudut Aula
        var chRod = new THREE.Mesh(new THREE.CylinderGeometry(0.055, 0.055, 1.0, 8), goldMat); chRod.position.set(0, 4.9, -6.0);
        var chRing1 = new THREE.Mesh(new THREE.TorusGeometry(1.25, 0.065, 10, 28), goldMat); chRing1.rotation.x = Math.PI / 2; chRing1.position.set(0, 4.35, -6.0);
        var chRing2 = new THREE.Mesh(new THREE.TorusGeometry(0.70, 0.05, 10, 24), goldMat); chRing2.rotation.x = Math.PI / 2; chRing2.position.set(0, 3.98, -6.0);
        mScene.add(chRod, chRing1, chRing2);
        for (var ci = 0; ci < 10; ci++) {
            var ca = (ci / 10) * Math.PI * 2;
            var bulb = new THREE.Mesh(new THREE.SphereGeometry(0.11, 8, 8), lampGlowMat);
            bulb.position.set(Math.cos(ca) * 1.25, 4.46, -6.0 + Math.sin(ca) * 1.25);
            mScene.add(bulb);
        }
        for (var ci2 = 0; ci2 < 6; ci2++) {
            var ca2 = (ci2 / 6) * Math.PI * 2;
            var bulb2 = new THREE.Mesh(new THREE.SphereGeometry(0.09, 8, 8), lampGlowMat);
            bulb2.position.set(Math.cos(ca2) * 0.70, 4.08, -6.0 + Math.sin(ca2) * 0.70);
            mScene.add(bulb2);
        }
        addPendantLamp(-4.2, 5.3, 0.2, 0.85, 0.28, goldMat);
        addPendantLamp(4.2, 5.3, 0.2, 0.85, 0.28, goldMat);
        addPendantLamp(-4.2, 5.3, -12.0, 0.85, 0.28, goldMat);
        addPendantLamp(4.2, 5.3, -12.0, 0.85, 0.28, goldMat);

        addPottedPlant(-5.6, 1.8, 1.15);
        addPottedPlant(5.6, 1.8, 1.15);
        addPottedPlant(-5.6, -13.8, 1.15);
        addPottedPlant(5.6, -13.8, 1.15);

        /* ===== HELPER PLAKAT / MEJA DESKRIPSI MIRING DI BAWAH TIAP TEMA ===== */
        function makePlaqueTex(theme) {
            var c = document.createElement('canvas'); c.width = 384; c.height = 192;
            var ctx = c.getContext('2d');
            ctx.fillStyle = '#fffdf7'; ctx.fillRect(0, 0, 384, 192);
            ctx.strokeStyle = theme.tier === 'premium' ? '#b45309' : '#047857';
            ctx.lineWidth = 8; ctx.strokeRect(6, 6, 372, 180);
            ctx.fillStyle = theme.tier === 'premium' ? '#92400e' : '#065f46';
            ctx.font = 'bold 20px sans-serif'; ctx.textAlign = 'left';
            ctx.fillText((theme.name || 'Tema').slice(0, 26), 22, 38);
            ctx.fillStyle = theme.tier === 'premium' ? '#d97706' : '#10b981';
            ctx.font = 'bold 14px sans-serif';
            ctx.fillText(theme.tier === 'premium' ? 'PREMIUM • Rp59.000' : 'BASIC • GRATIS', 22, 60);
            ctx.strokeStyle = 'rgba(0,0,0,0.12)'; ctx.lineWidth = 2;
            ctx.beginPath(); ctx.moveTo(22, 70); ctx.lineTo(362, 70); ctx.stroke();
            ctx.fillStyle = '#334155'; ctx.font = '500 15px sans-serif';
            var words = (theme.description || 'Desain undangan digital modern & elegan.').split(' ');
            var line = '', ly = 96, lineCnt = 0;
            for (var wi = 0; wi < words.length; wi++) {
                var test = line + words[wi] + ' ';
                if (ctx.measureText(test).width > 336 && line !== '') {
                    ctx.fillText(line.trim(), 22, ly); line = words[wi] + ' '; ly += 22; lineCnt++;
                    if (lineCnt >= 3) break;
                } else { line = test; }
            }
            if (lineCnt < 3 && line.trim()) ctx.fillText(line.trim(), 22, ly);
            ctx.fillStyle = '#475569'; ctx.font = 'bold 13px sans-serif';
            ctx.fillText('SimpulTemu Gallery Collection', 22, 170);
            var tex = new THREE.CanvasTexture(c); tex.encoding = THREE.sRGBEncoding; return tex;
        }

        function createThemePlaque(theme, x, z, rotY, distForward, standMat) {
            var pg = new THREE.Group();
            pg.position.set(x, 0, z);
            pg.rotation.y = rotY;
            var stand = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.72, 0.16), standMat || darkWoodMat);
            stand.position.set(0, 0.36, distForward);
            var foot = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.06, 0.36), standMat || darkWoodMat);
            foot.position.set(0, 0.03, distForward);
            var desk = new THREE.Mesh(new THREE.BoxGeometry(1.06, 0.08, 0.56), standMat || darkWoodMat);
            desk.position.set(0, 0.74, distForward + 0.03);
            desk.rotation.x = 0.62;
            var plate = new THREE.Mesh(new THREE.PlaneGeometry(0.98, 0.49), new THREE.MeshBasicMaterial({ map: makePlaqueTex(theme) }));
            plate.position.set(0, 0.785, distForward + 0.065);
            plate.rotation.x = -Math.PI / 2 + 0.62;
            plate.userData.themeItem = theme;
            mInteractMeshes.push(plate);
            pg.add(foot, stand, desk, plate);
            mScene.add(pg);
        }

        /* ===== HELPER PAJANGAN TEMA BERVARIASI (BINGKAI DINDING, EASEL KAYU, HERO + TALI + PLAKAT) ===== */
        function createThemeWallDisplay(theme, x, y, z, rotY, scaleW, scaleH, frameMat, withSpot, withRope) {
            var fg = new THREE.Group();
            fg.position.set(x, y, z);
            fg.rotation.y = rotY;
            var fw = 1.32 * scaleW, fh = 1.92 * scaleH;
            var outer = new THREE.Mesh(new THREE.BoxGeometry(fw + 0.22, fh + 0.22, 0.12), frameMat);
            var inner = new THREE.Mesh(new THREE.BoxGeometry(fw + 0.08, fh + 0.08, 0.14), new THREE.MeshStandardMaterial({ color: 0xfef3c7, roughness: 0.7 }));
            var art = new THREE.Mesh(
                new THREE.PlaneGeometry(fw, fh),
                new THREE.MeshBasicMaterial({ map: makeThemeArtTexture(theme) })
            );
            art.position.z = 0.08;
            art.userData.themeItem = theme;
            mInteractMeshes.push(art);
            fg.add(outer, inner, art);
            if (withSpot) {
                var arm = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.06, 0.36), goldMat); arm.position.set(0, fh / 2 + 0.22, 0.16);
                var bar = new THREE.Mesh(new THREE.BoxGeometry(0.75 * scaleW, 0.08, 0.16), lampGlowMat); bar.position.set(0, fh / 2 + 0.22, 0.30);
                fg.add(arm, bar);
            }
            mScene.add(fg);
            // Meja/plakat deskripsi miring tepat di bawah tiap lukisan tema (sesuai sketsa!)
            createThemePlaque(theme, x, z, rotY, withRope ? 1.48 : 0.68, frameMat);
            if (withRope) {
                var rg = new THREE.Group();
                rg.position.set(x, 0, z);
                rg.rotation.y = rotY;
                [-0.95, 0.95].forEach(function(sx) {
                    var post = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.05, 0.92, 8), goldMat);
                    post.position.set(sx, 0.46, 1.05);
                    var topB = new THREE.Mesh(new THREE.SphereGeometry(0.075, 8, 8), goldMat);
                    topB.position.set(sx, 0.96, 1.05);
                    rg.add(post, topB);
                });
                var ropeCurve = new THREE.CatmullRomCurve3([new THREE.Vector3(-0.95, 0.85, 1.05), new THREE.Vector3(0, 0.62, 1.05), new THREE.Vector3(0.95, 0.85, 1.05)]);
                var rope = new THREE.Mesh(new THREE.TubeGeometry(ropeCurve, 14, 0.035, 8, false), carpetRedMat);
                rg.add(rope);
                mScene.add(rg);
            }
        }

        function createThemeEaselDisplay(theme, x, z, rotY, frameMat) {
            var eg = new THREE.Group();
            eg.position.set(x, 0, z);
            eg.rotation.y = rotY;
            // Kaki tripod kayu/emas
            var legGeo = new THREE.CylinderGeometry(0.04, 0.05, 2.25, 8);
            var legL = new THREE.Mesh(legGeo, frameMat); legL.position.set(-0.48, 1.05, 0.16); legL.rotation.set(-0.14, 0, -0.14);
            var legR = new THREE.Mesh(legGeo, frameMat); legR.position.set(0.48, 1.05, 0.16); legR.rotation.set(-0.14, 0, 0.14);
            var legB = new THREE.Mesh(legGeo, frameMat); legB.position.set(0, 1.02, -0.46); legB.rotation.x = 0.36;
            var shelf = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.09, 0.24), frameMat); shelf.position.set(0, 0.98, 0.18);
            // Panel karya miring sedikit ke atas
            var boardGrp = new THREE.Group();
            boardGrp.position.set(0, 1.84, 0.05);
            boardGrp.rotation.x = -0.15;
            var bBack = new THREE.Mesh(new THREE.BoxGeometry(1.36, 1.86, 0.09), frameMat);
            var art = new THREE.Mesh(new THREE.PlaneGeometry(1.22, 1.72), new THREE.MeshBasicMaterial({ map: makeThemeArtTexture(theme) }));
            art.position.z = 0.052;
            art.userData.themeItem = theme;
            mInteractMeshes.push(art);
            boardGrp.add(bBack, art);
            eg.add(legL, legR, legB, shelf, boardGrp);
            mScene.add(eg);
            // Plakat deskripsi miring di depan easel
            createThemePlaque(theme, x, z, rotY, 0.85, frameMat);
        }

        /* ===== 3. RUANG BASIC (x: -22 s/d -7, z: -14.5 s/d +2.5) — TANPA OVERLAP LANTAI ===== */
        var bFloor = new THREE.Mesh(new THREE.BoxGeometry(15.0, 0.2, 17.0), oakFloorMat); bFloor.position.set(-14.5, -0.1, -6.0);
        var bCeil = new THREE.Mesh(new THREE.BoxGeometry(15.2, 0.2, 17.2), ceilingCreamMat); bCeil.position.set(-14.5, 4.9, -6.0);
        var bBack = new THREE.Mesh(new THREE.BoxGeometry(15.2, 5.0, 0.3), basicWallMat); bBack.position.set(-14.5, 2.45, -14.5);
        var bFront = new THREE.Mesh(new THREE.BoxGeometry(15.2, 5.0, 0.3), basicWallMat); bFront.position.set(-14.5, 2.45, 2.5);
        var bFarL = new THREE.Mesh(new THREE.BoxGeometry(0.3, 5.0, 17.2), basicWallMat); bFarL.position.set(-22.0, 2.45, -6.0);
        mScene.add(bFloor, bCeil, bBack, bFront, bFarL);
        // Lampu gantung plafon di Ruang Basic
        addPendantLamp(-14.5, 4.8, -6.0, 0.72, 0.44, goldMat);
        addPendantLamp(-18.2, 4.8, -10.5, 0.70, 0.30, goldMat);
        addPendantLamp(-10.8, 4.8, -10.5, 0.70, 0.30, goldMat);
        addPendantLamp(-18.2, 4.8, -1.5, 0.70, 0.30, goldMat);
        addPendantLamp(-10.8, 4.8, -1.5, 0.70, 0.30, goldMat);
        addWallSign(-14.5, 4.1, -14.3, 0, 4.8, 0.96, 'GALERI TEMA BASIC', 'Desain Cantik • Gratis Undangan Pertama', '#065f46', '#ffffff', '#a7f3d0', '');
        addWallSign(-7.22, 3.85, -6.0, -Math.PI / 2, 3.0, 0.78, 'AULA & TAMAN', 'Keluar ke Tengah & Garden', '#1e293b', '#ffffff', '#fde047', 'up');
        addBench(-14.5, -6.0, Math.PI / 2, sageBenchMat);
        addPottedPlant(-20.8, -13.2, 1.15);
        addPottedPlant(-20.8, 1.2, 1.15);
        addPottedPlant(-8.5, 1.2, 0.95);

        var basicList = museumThemes.filter(function(t) { return t.tier === 'basic'; });
        var basicSlots = [
            { t: 'wall', x: -18.2, y: 2.02, z: -14.28, r: 0, sw: 0.95, sh: 0.95, fm: darkWoodMat, sp: true, rp: false },
            { t: 'wall', x: -14.5, y: 2.28, z: -14.28, r: 0, sw: 1.22, sh: 1.18, fm: pillarStoneMat, sp: true, rp: true },
            { t: 'wall', x: -10.8, y: 1.98, z: -14.28, r: 0, sw: 0.95, sh: 0.95, fm: darkWoodMat, sp: true, rp: false },
            { t: 'wall', x: -21.78, y: 2.05, z: -10.5, r: Math.PI / 2, sw: 0.96, sh: 0.96, fm: pillarStoneMat, sp: true, rp: false },
            { t: 'wall', x: -21.78, y: 2.30, z: -6.0, r: Math.PI / 2, sw: 1.25, sh: 1.20, fm: goldMat, sp: true, rp: true },
            { t: 'wall', x: -21.78, y: 2.02, z: -1.5, r: Math.PI / 2, sw: 0.96, sh: 0.96, fm: pillarStoneMat, sp: true, rp: false },
            { t: 'wall', x: -17.8, y: 2.12, z: 2.28, r: Math.PI, sw: 1.05, sh: 1.02, fm: darkWoodMat, sp: true, rp: false },
            { t: 'wall', x: -11.6, y: 1.96, z: 2.28, r: Math.PI, sw: 1.00, sh: 1.00, fm: darkWoodMat, sp: true, rp: false },
            { t: 'easel', x: -13.6, z: -2.2, r: 0.45, fm: darkWoodMat },
            { t: 'easel', x: -13.6, z: -9.8, r: 2.65, fm: darkWoodMat }
        ];
        basicList.forEach(function(th, i) {
            var s = basicSlots[i % basicSlots.length];
            if (s.t === 'easel') createThemeEaselDisplay(th, s.x, s.z, s.r, s.fm);
            else createThemeWallDisplay(th, s.x, s.y, s.z, s.r, s.sw, s.sh, s.fm, s.sp, s.rp);
        });

        /* ===== 4. RUANG PREMIUM (x: +7 s/d +22, z: -14.5 s/d +2.5) — TANPA OVERLAP LANTAI ===== */
        var pFloor = new THREE.Mesh(new THREE.BoxGeometry(15.0, 0.2, 17.0), walnutFloorMat); pFloor.position.set(14.5, -0.1, -6.0);
        var pCeil = new THREE.Mesh(new THREE.BoxGeometry(15.2, 0.2, 17.2), ceilingWoodMat); pCeil.position.set(14.5, 4.9, -6.0);
        var pBack = new THREE.Mesh(new THREE.BoxGeometry(15.2, 5.0, 0.3), premWallMat); pBack.position.set(14.5, 2.45, -14.5);
        var pFront = new THREE.Mesh(new THREE.BoxGeometry(15.2, 5.0, 0.3), premWallMat); pFront.position.set(14.5, 2.45, 2.5);
        var pFarR = new THREE.Mesh(new THREE.BoxGeometry(0.3, 5.0, 17.2), premWallMat); pFarR.position.set(22.0, 2.45, -6.0);
        mScene.add(pFloor, pCeil, pBack, pFront, pFarR);
        addWallSign(14.5, 4.1, -14.3, 0, 4.8, 0.96, 'GALERI TEMA PREMIUM', 'Desain Mewah • Rp59.000 Sekali Bayar', '#4c0519', '#ffffff', '#fde047', '');
        addWallSign(7.22, 3.85, -6.0, Math.PI / 2, 3.0, 0.78, 'AULA & TAMAN', 'Keluar ke Tengah & Garden', '#1e293b', '#ffffff', '#fde047', 'up');
        addBench(14.5, -6.0, Math.PI / 2, velvetBenchMat);
        addPottedPlant(20.8, -13.2, 1.15);
        addPottedPlant(20.8, 1.2, 1.15);
        addPottedPlant(8.5, 1.2, 0.95);

        // Chandelier Emas Bertingkat + 4 Lampu Gantung Sudut di Ruang Premium
        var pChRod = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.05, 0.78, 8), goldMat); pChRod.position.set(14.5, 4.55, -6.0);
        var pChRing = new THREE.Mesh(new THREE.TorusGeometry(0.95, 0.055, 10, 24), goldMat); pChRing.rotation.x = Math.PI / 2; pChRing.position.set(14.5, 4.15, -6.0);
        mScene.add(pChRod, pChRing);
        for (var pci = 0; pci < 8; pci++) {
            var pa = (pci / 8) * Math.PI * 2;
            var pBulb = new THREE.Mesh(new THREE.SphereGeometry(0.11, 8, 8), lampGlowMat);
            pBulb.position.set(14.5 + Math.cos(pa) * 0.95, 4.25, -6.0 + Math.sin(pa) * 0.95);
            mScene.add(pBulb);
        }
        addPendantLamp(10.8, 4.8, -10.5, 0.70, 0.30, goldMat);
        addPendantLamp(18.2, 4.8, -10.5, 0.70, 0.30, goldMat);
        addPendantLamp(10.8, 4.8, -1.5, 0.70, 0.30, goldMat);
        addPendantLamp(18.2, 4.8, -1.5, 0.70, 0.30, goldMat);

        /* ===== 4B. FASAD LUAR GEDUNG MUSEUM TINGGI, KUBAH EMAS, LOGO, JALANAN & GAPURA ===== */
        function addLogoBoard(lx, ly, lz, rotY, w, h) {
            var c = document.createElement('canvas'); c.width = 512; c.height = 200;
            var ctx = c.getContext('2d');
            var tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            function drawBoard(logoImg) {
                ctx.fillStyle = '#fffbeb'; ctx.fillRect(0, 0, 512, 200);
                ctx.strokeStyle = '#d4a024'; ctx.lineWidth = 10; ctx.strokeRect(8, 8, 496, 184);
                if (logoImg) {
                    var iw = logoImg.width || 1, ih = logoImg.height || 1;
                    var sc = Math.min(260 / iw, 82 / ih);
                    ctx.drawImage(logoImg, (512 - iw * sc) / 2, 22, iw * sc, ih * sc);
                } else {
                    ctx.fillStyle = '#be123c'; ctx.textAlign = 'center'; ctx.font = 'bold 44px sans-serif';
                    ctx.fillText('SimpulTemu', 256, 78);
                }
                ctx.fillStyle = '#1e3a8a'; ctx.textAlign = 'center'; ctx.font = 'bold 34px serif';
                ctx.fillText('MUSEUM TEMA', 256, 146);
                ctx.fillStyle = '#b45309'; ctx.font = 'bold 19px sans-serif';
                ctx.fillText('Galeri Undangan Pernikahan Digital', 256, 178);
                tex.needsUpdate = true;
            }
            drawBoard(null);
            if (logoImgUrl) {
                var li = new Image();
                li.crossOrigin = 'anonymous';
                li.onload = function() { drawBoard(li); };
                li.src = logoImgUrl;
            }
            var board = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ map: tex, side: THREE.DoubleSide }));
            board.position.set(lx, ly, lz);
            board.rotation.y = rotY;
            mScene.add(board);
        }

        // Lantai atap & parapet tinggi ala MUSEUM KLASIK EROPA (Atap Kaca Skylight Piramida — bukan kubah masjid!)
        var facadeMat = new THREE.MeshStandardMaterial({ color: 0xeae0d0, roughness: 0.72 });
        var corniceMat = new THREE.MeshStandardMaterial({ color: 0xcab89e, roughness: 0.65 });
        var slateRoofMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.55, metalness: 0.18 });
        var skylightGlassMat = new THREE.MeshStandardMaterial({ color: 0x7dd3fc, emissive: 0x0284c7, emissiveIntensity: 0.15, roughness: 0.15, metalness: 0.35, transparent: true, opacity: 0.85 });
        // Cornice & parapet atas sayap kiri-kanan & aula utama
        var wingRoofL = new THREE.Mesh(new THREE.BoxGeometry(15.6, 1.35, 17.6), facadeMat); wingRoofL.position.set(-14.5, 5.55, -6.0);
        var wingCornL = new THREE.Mesh(new THREE.BoxGeometry(16.0, 0.32, 18.0), corniceMat); wingCornL.position.set(-14.5, 6.28, -6.0);
        var wingRoofR = wingRoofL.clone(); wingRoofR.position.x = 14.5;
        var wingCornR = wingCornL.clone(); wingCornR.position.x = 14.5;
        var mainUpperBox = new THREE.Mesh(new THREE.BoxGeometry(14.6, 2.2, 19.6), facadeMat); mainUpperBox.position.set(0, 6.5, -6.0);
        var mainCornice = new THREE.Mesh(new THREE.BoxGeometry(15.4, 0.40, 20.4), corniceMat); mainCornice.position.set(0, 7.7, -6.0);
        // Atap Mansard Batu Slate + Atrium Kaca Skylight Eropa (berbingkai perunggu/emas)
        var mansardBase = new THREE.Mesh(new THREE.BoxGeometry(13.8, 0.9, 17.8), slateRoofMat); mansardBase.position.set(0, 8.3, -6.0);
        var atriumFrame = new THREE.Mesh(new THREE.BoxGeometry(9.6, 0.55, 11.6), facadeMat); atriumFrame.position.set(0, 9.0, -6.0);
        var glassPyr = new THREE.Mesh(new THREE.ConeGeometry(6.6, 3.2, 4), skylightGlassMat);
        glassPyr.rotation.y = Math.PI / 4; glassPyr.scale.set(1.0, 1.0, 1.22); glassPyr.position.set(0, 10.85, -6.0);
        var glassRibs = new THREE.Mesh(new THREE.ConeGeometry(6.68, 3.25, 4), new THREE.MeshBasicMaterial({ color: 0x1e293b, wireframe: true }));
        glassRibs.rotation.y = Math.PI / 4; glassRibs.scale.set(1.0, 1.0, 1.22); glassRibs.position.set(0, 10.85, -6.0);
        var crestLine = new THREE.Mesh(new THREE.BoxGeometry(15.6, 0.22, 0.22), goldMat); crestLine.position.set(0, 7.98, 4.1);
        var crestLineB = crestLine.clone(); crestLineB.position.z = -16.1;
        mScene.add(wingRoofL, wingCornL, wingRoofR, wingCornR, mainUpperBox, mainCornice, mansardBase, atriumFrame, glassPyr, glassRibs, crestLine, crestLineB);

        // Jalan Setapak Batu Melingkar Mengelilingi Sisi Kiri & Kanan Gedung Museum (rata tanpa tumpang-tindih Z-fighting!)
        var walkMatV = new THREE.MeshStandardMaterial({ map: makeStonePathTex(2, 12), roughness: 0.85 });
        var walkMatH = new THREE.MeshStandardMaterial({ map: makeStonePathTex(8, 2), roughness: 0.85 });
        var leftPerimeter = new THREE.Mesh(new THREE.BoxGeometry(4.2, 0.05, 44.6), walkMatV); leftPerimeter.position.set(-25.2, -0.02, -4.0);
        var rightPerimeter = leftPerimeter.clone(); rightPerimeter.position.x = 27.1;
        // Konektor depan & belakang dipotong PAS menyambung tepi dalam jalan samping & jalan utama (bebas kedip sudut!)
        var frontConnL = new THREE.Mesh(new THREE.BoxGeometry(20.3, 0.05, 3.6), walkMatH); frontConnL.position.set(-12.95, -0.02, 16.5);
        var frontConnR = new THREE.Mesh(new THREE.BoxGeometry(22.2, 0.05, 3.6), walkMatH); frontConnR.position.set(13.9, -0.02, 16.5);
        var backConnL = new THREE.Mesh(new THREE.BoxGeometry(17.9, 0.05, 3.6), walkMatH); backConnL.position.set(-14.15, -0.02, -24.5);
        var backConnR = new THREE.Mesh(new THREE.BoxGeometry(19.8, 0.05, 3.6), walkMatH); backConnR.position.set(15.1, -0.02, -24.5);
        mScene.add(leftPerimeter, rightPerimeter, frontConnL, frontConnR, backConnL, backConnR);

        // Atap & Portiko Megah di Pintu Depan (z = +14.5) — rata rapi tanpa batu menutupi logo!
        var frontPorticoTop = new THREE.Mesh(new THREE.BoxGeometry(8.8, 2.35, 3.0), facadeMat); frontPorticoTop.position.set(0, 5.75, 15.6);
        var frontPorticoCornice = new THREE.Mesh(new THREE.BoxGeometry(9.35, 0.34, 3.35), corniceMat); frontPorticoCornice.position.set(0, 7.02, 15.6);
        var frontPorticoCrown = new THREE.Mesh(new THREE.BoxGeometry(6.8, 0.65, 2.2), facadeMat); frontPorticoCrown.position.set(0, 7.45, 15.5);
        var frontPorticoCap = new THREE.Mesh(new THREE.BoxGeometry(7.2, 0.22, 2.5), goldMat); frontPorticoCap.position.set(0, 7.82, 15.5);
        [-3.6, -2.0, 2.0, 3.6].forEach(function(px) {
            var fp = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.34, 4.6, 16), pillarStoneMat); fp.position.set(px, 2.3, 16.5);
            var fc = new THREE.Mesh(new THREE.BoxGeometry(0.84, 0.26, 0.84), goldMat); fc.position.set(px, 4.62, 16.5);
            mScene.add(fp, fc);
        });
        mScene.add(frontPorticoTop, frontPorticoCornice, frontPorticoCrown, frontPorticoCap);
        // Logo SimpulTemu besar di fasad DEPAN (menghadap jalan) & fasad BELAKANG (menghadap taman/air mancur!)
        addLogoBoard(0, 5.78, 17.16, 0, 5.8, 2.05);
        addLogoBoard(0, 6.4, -15.92, Math.PI, 6.0, 2.25);

        // Jendela lengkung berbingkai klasik + kusen silang + pilar luar dinding museum (depan, belakang & samping!)
        var winMat = new THREE.MeshStandardMaterial({ color: 0x38bdf8, emissive: 0x0284c7, emissiveIntensity: 0.14, roughness: 0.18, metalness: 0.2 });
        var winFrameMat = new THREE.MeshStandardMaterial({ color: 0xc59b27, roughness: 0.42, metalness: 0.25 });
        function addExtWindow(wx, wy, wz, rotY) {
            var wg = new THREE.Group(); wg.position.set(wx, wy, wz); wg.rotation.y = rotY;
            var outer = new THREE.Mesh(new THREE.BoxGeometry(1.92, 2.86, 0.14), winFrameMat);
            var glass = new THREE.Mesh(new THREE.BoxGeometry(1.64, 2.54, 0.16), winMat);
            var sill = new THREE.Mesh(new THREE.BoxGeometry(2.14, 0.16, 0.28), corniceMat); sill.position.set(0, -1.46, 0.08);
            var mulV = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.58, 0.19), facadeMat);
            var mulH = new THREE.Mesh(new THREE.BoxGeometry(1.68, 0.08, 0.19), facadeMat); mulH.position.y = 0.25;
            var cap = new THREE.Mesh(new THREE.BoxGeometry(2.08, 0.18, 0.24), corniceMat); cap.position.set(0, 1.50, 0.06);
            var archTop = new THREE.Mesh(new THREE.TorusGeometry(0.84, 0.09, 8, 18, Math.PI), winFrameMat); archTop.position.set(0, 1.25, 0.08);
            wg.add(outer, glass, sill, mulV, mulH, cap, archTop);
            mScene.add(wg);
        }
        [-17.5, -13.0, -9.5, 9.5, 13.0, 17.5].forEach(function(wx) {
            addExtWindow(wx, 2.95, -14.72, Math.PI);
            addExtWindow(wx, 2.95, 2.72, 0);
        });
        [-10.5, -6.0, -1.5].forEach(function(wz) {
            // Sisi luar kiri tetap berjendela klasik; sisi kanan ditutup rapi ruang tangga kaca!
            addExtWindow(-22.22, 2.95, wz, -Math.PI / 2);
        });
        // Pilar klasik penegas di sudut & fasad luar sayap kiri/kanan + pagar atap (rooftop balustrade)
        function addExtPilaster(px, pz, h) {
            var pg = new THREE.Group(); pg.position.set(px, 0, pz);
            var shaft = new THREE.Mesh(new THREE.BoxGeometry(0.55, h, 0.55), facadeMat); shaft.position.y = h / 2;
            var base = new THREE.Mesh(new THREE.BoxGeometry(0.76, 0.36, 0.76), corniceMat); base.position.y = 0.18;
            var cap = new THREE.Mesh(new THREE.BoxGeometry(0.78, 0.28, 0.78), goldMat); cap.position.y = h - 0.14;
            pg.add(shaft, base, cap); mScene.add(pg);
        }
        [[-22.15,2.65],[-22.15,-14.65],[22.15,2.65],[22.15,-14.65],[-15.05,13.65],[-15.05,4.15],
         [-15.2,2.65],[-11.2,2.65],[11.2,2.65],[15.2,2.65],[-15.2,-14.65],[15.2,-14.65]].forEach(function(pp) {
            addExtPilaster(pp[0], pp[1], pp[1] > 3.5 ? 4.85 : 5.1);
        });
        // Pagar balustrade sayap kiri (dekoratif) — PAS dengan tepi gedung
        var roofRailMat = new THREE.MeshStandardMaterial({ color: 0xeae0d0, roughness: 0.6 });
        var rrFrontL = new THREE.Mesh(new THREE.BoxGeometry(15.6, 0.85, 0.22), roofRailMat); rrFrontL.position.set(-14.5, 6.86, 2.75);
        var rrBackL = new THREE.Mesh(new THREE.BoxGeometry(15.6, 0.85, 0.22), roofRailMat); rrBackL.position.set(-14.5, 6.86, -14.75);
        var rrOutL = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.85, 17.6), roofRailMat); rrOutL.position.set(-22.25, 6.86, -6.0);
        mScene.add(rrFrontL, rrBackL, rrOutL);

        // Helper tekstur payung bergaris radial (1 cone saja -> bebas kedap-kedip Z-fighting!)
        function makeUmbrellaStripeTex(c1, c2) {
            var c = document.createElement('canvas'); c.width = 256; c.height = 64;
            var ctx = c.getContext('2d');
            for (var i = 0; i < 8; i++) {
                ctx.fillStyle = i % 2 === 0 ? c1 : c2;
                ctx.fillRect(i * 32, 0, 32, 64);
            }
            ctx.fillStyle = 'rgba(0,0,0,0.08)';
            ctx.fillRect(0, 56, 256, 8);
            var tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping; tex.wrapT = THREE.ClampToEdgeWrapping;
            tex.encoding = THREE.sRGBEncoding; return tex;
        }

        // ===== RUANGAN TANGGA KACA BIRU GELAP BERATAP (x: 22.3 .. 24.9, z: +2.0 -> -15.2) =====
        var stairCount = 24;
        var stairGrp = new THREE.Group();
        var stairStartZ = 2.0, stairEndZ = -13.0, stairTopY = 6.44;
        var stGlassMat = new THREE.MeshStandardMaterial({ color: 0x0369a1, emissive: 0x0c4a6e, emissiveIntensity: 0.14, roughness: 0.12, metalness: 0.32, transparent: true, opacity: 0.56, side: THREE.DoubleSide });
        var stRoofGlassMat = new THREE.MeshStandardMaterial({ color: 0x075985, emissive: 0x0c4a6e, emissiveIntensity: 0.12, roughness: 0.14, metalness: 0.35, transparent: true, opacity: 0.62, side: THREE.DoubleSide });
        var stMullionMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.42, metalness: 0.38 });

        for (var st = 0; st < stairCount; st++) {
            var frac = st / (stairCount - 1);
            var sz = stairStartZ + frac * (stairEndZ - stairStartZ);
            var sy = frac * stairTopY;
            var sm = new THREE.Mesh(new THREE.BoxGeometry(2.55, 0.32, 0.72), st % 2 === 0 ? corniceMat : facadeMat);
            sm.position.set(23.58, sy + 0.16, sz);
            stairGrp.add(sm);
        }
        // Dinding kaca biru gelap + ATAP kaca miring lurus diagonal (bukan berundak tangga!)
        var stZStart = 2.2, stZEnd = -15.2, stHStart = 4.2, stHEnd = 10.6;
        var stZLen = stZStart - stZEnd; // 17.4
        var stHLen = stHEnd - stHStart; // 6.4
        var stSlopeLen = Math.hypot(stZLen, stHLen);
        var stSlopeAng = Math.atan2(stHLen, stZLen);
        var stMidY = (stHStart + stHEnd) / 2;
        var stMidZ = (stZStart + stZEnd) / 2;
        function stairRoofH(z) {
            return stHStart + Math.max(0, Math.min(1, (stZStart - z) / stZLen)) * stHLen;
        }
        // Dinding kaca samping luar berbentuk trapesium mengikuti kemiringan atap
        var sideShape = new THREE.Shape();
        sideShape.moveTo(0, 0);
        sideShape.lineTo(stZLen, 0);
        sideShape.lineTo(stZLen, stHEnd);
        sideShape.lineTo(0, stHStart);
        sideShape.closePath();
        var sideGlassMesh = new THREE.Mesh(new THREE.ShapeGeometry(sideShape), stGlassMat);
        sideGlassMesh.position.set(24.90, 0, stZStart);
        sideGlassMesh.rotation.y = Math.PI / 2;
        stairGrp.add(sideGlassMesh);
        // Satu bidang atap kaca miring lurus diagonal + 2 rangka tepi miring menyatu
        var rPaneSlope = new THREE.Mesh(new THREE.BoxGeometry(2.74, 0.08, stSlopeLen), stRoofGlassMat);
        rPaneSlope.position.set(23.55, stMidY, stMidZ);
        rPaneSlope.rotation.x = stSlopeAng;
        var topRailOut = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.16, stSlopeLen + 0.16), stMullionMat);
        topRailOut.position.set(24.90, stMidY, stMidZ);
        topRailOut.rotation.x = stSlopeAng;
        var topRailIn = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.16, stSlopeLen + 0.16), stMullionMat);
        topRailIn.position.set(22.20, stMidY, stMidZ);
        topRailIn.rotation.x = stSlopeAng;
        stairGrp.add(rPaneSlope, topRailOut, topRailIn);
        // Kolom vertikal & balok melintang pas mengikuti garis miring atap
        var wallZList = [2.2, -1.6, -5.4, -9.2, -13.0, -15.2];
        wallZList.forEach(function(wz) {
            var colH = stairRoofH(wz);
            var col = new THREE.Mesh(new THREE.BoxGeometry(0.16, colH, 0.16), stMullionMat);
            col.position.set(24.90, colH / 2, wz);
            var crossBeam = new THREE.Mesh(new THREE.BoxGeometry(2.86, 0.14, 0.14), stMullionMat);
            crossBeam.position.set(23.55, colH, wz);
            stairGrp.add(col, crossBeam);
        });
        // Penutup kaca belakang PAS menyentuh bingkai miring atas & samping (tinggi 10.6, lebar 2.70)
        var backGlass = new THREE.Mesh(new THREE.PlaneGeometry(2.70, stHEnd), stGlassMat);
        backGlass.position.set(23.55, stHEnd / 2, stZEnd);
        var backInCol = new THREE.Mesh(new THREE.BoxGeometry(0.16, stHEnd, 0.16), stMullionMat);
        backInCol.position.set(22.20, stHEnd / 2, stZEnd);
        var frontInCol = new THREE.Mesh(new THREE.BoxGeometry(0.16, stHStart, 0.16), stMullionMat);
        frontInCol.position.set(22.20, stHStart / 2, stZStart);
        var entryBeam = new THREE.Mesh(new THREE.BoxGeometry(2.86, 0.22, 0.22), stMullionMat);
        entryBeam.position.set(23.55, stHStart, stZStart);
        var railCurve = new THREE.CatmullRomCurve3([new THREE.Vector3(24.68, 1.05, stairStartZ), new THREE.Vector3(24.68, stairTopY + 1.05, stairEndZ)]);
        var stairHandrail = new THREE.Mesh(new THREE.TubeGeometry(railCurve, 12, 0.055, 8, false), goldMat);
        var roofLanding = new THREE.Mesh(new THREE.BoxGeometry(2.85, 0.30, 3.4), corniceMat);
        roofLanding.position.set(23.45, stairTopY - 0.12, -13.6);
        stairGrp.add(backGlass, backInCol, frontInCol, entryBeam, stairHandrail, roofLanding);
        mScene.add(stairGrp);
        // Plang ATAP MUSEUM tepat di atas bingkai pintu masuk tangga (tidak ngalangin jalan!)
        addWallSign(23.55, 4.62, 2.34, 0, 2.65, 0.72, 'ATAP MUSEUM', 'Tangga Kaca ke Rooftop Lounge', '#fffbeb', '#1e3a8a', '#d4a024', 'up');

        // ===== ROOFTOP LOUNGE / TEMPAT BERSANTAI DI ATAS SAYAP KANAN (x: 7.4..22.0, z: -14.4..2.4, y=6.44) =====
        var roofDeck = new THREE.Mesh(new THREE.BoxGeometry(14.6, 0.08, 16.8), new THREE.MeshStandardMaterial({ map: makeWoodParquetTex('#a47551', '#8b5e3c', '#5c3d2e', 6, 7), roughness: 0.72 }));
        roofDeck.position.set(14.7, 6.46, -6.0);
        mScene.add(roofDeck);
        // 2 Set Meja Kafe & Payung Bergaris Pastel (1 cone tunggal textured -> tidak kedap-kedip!)
        var roofUmbMat = new THREE.MeshStandardMaterial({ map: makeUmbrellaStripeTex('#f472b6', '#fffbeb'), roughness: 0.68, side: THREE.DoubleSide });
        function addRooftopCafeSet(cx, cz) {
            var cg = new THREE.Group(); cg.position.set(cx, 6.50, cz);
            var tPole = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.08, 0.76, 8), darkWoodMat); tPole.position.y = 0.38;
            var tTop = new THREE.Mesh(new THREE.CylinderGeometry(0.76, 0.76, 0.08, 16), new THREE.MeshStandardMaterial({ color: 0xfffbeb, roughness: 0.5 })); tTop.position.y = 0.78;
            var umbPole = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 2.35, 8), goldMat); umbPole.position.y = 1.95;
            var umbTop = new THREE.Mesh(new THREE.ConeGeometry(1.68, 0.52, 16, 1, true), roofUmbMat); umbTop.position.y = 3.06;
            var umbFinial = new THREE.Mesh(new THREE.SphereGeometry(0.08, 8, 6), goldMat); umbFinial.position.y = 3.34;
            // 2 cangkir kopi kecil di atas meja
            [-0.22, 0.22].forEach(function(ox) {
                var cup = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.05, 0.11, 8), new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.3 }));
                cup.position.set(ox, 0.87, 0.12); cg.add(cup);
            });
            // 3 kursi kafe mengelilingi meja (sandaran pas di atas dudukan -> bebas kedip Z-fighting!)
            [0, 2.1, -2.1].forEach(function(ca) {
                var chX = Math.cos(ca) * 1.12, chZ = Math.sin(ca) * 1.12;
                var seat = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.08, 0.46), new THREE.MeshStandardMaterial({ color: 0xfde68a, roughness: 0.7 })); seat.position.set(chX, 0.46, chZ);
                var back = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.48, 0.07), darkWoodMat); back.position.set(chX + Math.cos(ca) * 0.22, 0.74, chZ + Math.sin(ca) * 0.22); back.rotation.y = -ca + Math.PI / 2;
                var leg = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.07, 0.42, 8), darkWoodMat); leg.position.set(chX, 0.21, chZ);
                cg.add(seat, back, leg);
            });
            cg.add(tPole, tTop, umbPole, umbTop, umbFinial); mScene.add(cg);
        }
        addRooftopCafeSet(11.8, -2.2);
        addRooftopCafeSet(17.6, -2.2);
        // Sofa Lounge Santai + Meja Kopi di area utara rooftop (bidang terpisah rapi -> bebas kedip Z-fighting!)
        var rlGrp = new THREE.Group(); rlGrp.position.set(14.6, 6.50, -9.2);
        var rlSofa = new THREE.Mesh(new THREE.BoxGeometry(3.16, 0.44, 0.96), new THREE.MeshStandardMaterial({ color: 0xf43f5e, roughness: 0.7 })); rlSofa.position.set(0, 0.30, 0.78);
        var rlBack = new THREE.Mesh(new THREE.BoxGeometry(3.16, 0.66, 0.24), new THREE.MeshStandardMaterial({ color: 0xfff1f2, roughness: 0.72 })); rlBack.position.set(0, 0.67, 1.38);
        var rlArmMat = new THREE.MeshStandardMaterial({ color: 0xfff1f2, roughness: 0.72 });
        var rlArmL = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.52, 1.24), rlArmMat); rlArmL.position.set(-1.69, 0.34, 0.88);
        var rlArmR = rlArmL.clone(); rlArmR.position.x = 1.69;
        [[-1.42, 0.40], [1.42, 0.40], [-1.42, 1.32], [1.42, 1.32]].forEach(function(fl) {
            var sFoot = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.04, 0.08, 8), darkWoodMat); sFoot.position.set(fl[0], 0.04, fl[1]); rlGrp.add(sFoot);
        });
        var rlTable = new THREE.Mesh(new THREE.BoxGeometry(1.75, 0.42, 0.90), darkWoodMat); rlTable.position.set(0, 0.21, -0.65);
        var rlTableTop = new THREE.Mesh(new THREE.BoxGeometry(1.84, 0.07, 0.98), new THREE.MeshStandardMaterial({ color: 0xfffbeb, roughness: 0.4 })); rlTableTop.position.set(0, 0.455, -0.65);
        rlGrp.add(rlSofa, rlBack, rlArmL, rlArmR, rlTable, rlTableTop); mScene.add(rlGrp);
        // Tiang lampu & pot bunga di sudut rooftop lounge (dipindah menjauh dari pintu atas tangga agar lega!)
        [[9.0, 1.2], [20.5, 1.2], [9.0, -13.0], [21.0, -6.0]].forEach(function(rp) {
            var rPost = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.08, 3.2, 8), darkWoodMat); rPost.position.set(rp[0], 8.1, rp[1]);
            var rBulb = new THREE.Mesh(new THREE.SphereGeometry(0.18, 10, 8), lampGlowMat); rBulb.position.set(rp[0], 9.78, rp[1]);
            var rPot = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.22, 0.48, 10), new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.7 })); rPot.position.set(rp[0], 6.74, rp[1]);
            var rBush = new THREE.Mesh(new THREE.DodecahedronGeometry(0.42, 1), new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.8, flatShading: true })); rBush.position.set(rp[0], 7.16, rp[1]);
            mScene.add(rPost, rBulb, rPot, rBush);
        });
        // Pagar Kaca Cantik berbingkai besi gelap & pegangan emas mengelilingi rooftop (bukaan tangga z: -14.55..-11.25)
        var rfGlassMat = new THREE.MeshStandardMaterial({ color: 0x0ea5e9, emissive: 0x0369a1, emissiveIntensity: 0.08, roughness: 0.10, metalness: 0.28, transparent: true, opacity: 0.36, side: THREE.DoubleSide });
        function addGlassRailSeg(x1, z1, x2, z2, posts) {
            var len = Math.hypot(x2 - x1, z2 - z1);
            var ang = Math.atan2(x2 - x1, z2 - z1);
            var rg = new THREE.Group();
            rg.position.set((x1 + x2) / 2, 6.50, (z1 + z2) / 2);
            rg.rotation.y = ang;
            var curb = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.16, len + 0.12), corniceMat); curb.position.y = 0.08;
            var pane = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.84, len), rfGlassMat); pane.position.y = 0.58;
            var rail = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.09, len + 0.14), goldMat); rail.position.y = 1.045;
            rg.add(curb, pane, rail);
            var cnt = Math.max(2, posts || 4);
            for (var pi = 0; pi < cnt; pi++) {
                var pz = -len / 2 + (pi / (cnt - 1)) * len;
                var post = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.94, 0.09), stMullionMat); post.position.set(0, 0.55, pz);
                var cap = new THREE.Mesh(new THREE.SphereGeometry(0.065, 8, 6), goldMat); cap.position.set(0, 1.09, pz);
                rg.add(post, cap);
            }
            mScene.add(rg);
        }
        addGlassRailSeg(7.35, 2.55, 22.25, 2.55, 6);     // Sisi depan (selatan)
        addGlassRailSeg(7.35, -14.55, 22.25, -14.55, 6); // Sisi belakang (utara)
        addGlassRailSeg(22.25, -11.25, 22.25, 2.55, 6);  // Sisi luar (timur), terbuka di pintu tangga (-14.55..-11.25)

        // Tanah rumput raksasa menyambung penuh di bawah SELURUH gedung, halaman depan & taman (tidak mengapung!)
        var worldGround = new THREE.Mesh(new THREE.PlaneGeometry(180, 180), new THREE.MeshStandardMaterial({ map: makeGrassTex(28, 28), roughness: 0.92 }));
        worldGround.rotation.x = -Math.PI / 2; worldGround.position.set(0, -0.06, -4.0);
        var frontRoad = new THREE.Mesh(new THREE.BoxGeometry(5.6, 0.06, 22.0), new THREE.MeshStandardMaterial({ map: makeStonePathTex(2, 8), roughness: 0.85 }));
        frontRoad.position.set(0, -0.01, 25.5);
        var roadCurbL = new THREE.Mesh(new THREE.BoxGeometry(0.35, 0.18, 22.0), corniceMat); roadCurbL.position.set(-2.95, 0.07, 25.5);
        var roadCurbR = roadCurbL.clone(); roadCurbR.position.x = 2.95;
        mScene.add(worldGround, frontRoad, roadCurbL, roadCurbR);

        // GAPURA KLASIK MEWAH "WELCOME TO MUSEUM SIMPULTEMU" (pilar berukir + papan krem-emas, BUKAN hitam!)
        var gapGrp = new THREE.Group();
        gapGrp.position.set(0, 0, 23.5);
        [-3.55, 3.55].forEach(function(gx) {
            var gpFoot = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.34, 1.42), corniceMat); gpFoot.position.set(gx, 0.17, 0);
            var gpBase = new THREE.Mesh(new THREE.BoxGeometry(1.16, 0.72, 1.16), facadeMat); gpBase.position.set(gx, 0.68, 0);
            var gpRingB = new THREE.Mesh(new THREE.BoxGeometry(1.26, 0.12, 1.26), goldMat); gpRingB.position.set(gx, 1.08, 0);
            var gpCol = new THREE.Mesh(new THREE.BoxGeometry(0.86, 4.55, 0.86), facadeMat); gpCol.position.set(gx, 3.38, 0);
            // Alur ukiran vertikal depan-belakang pilar gapura
            var flF = new THREE.Mesh(new THREE.BoxGeometry(0.42, 3.85, 0.06), corniceMat); flF.position.set(gx, 3.38, 0.44);
            var flB = flF.clone(); flB.position.z = -0.44;
            var gpCap = new THREE.Mesh(new THREE.BoxGeometry(1.28, 0.28, 1.28), goldMat); gpCap.position.set(gx, 5.78, 0);
            var gpLanternStem = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.12, 0.36, 10), goldMat); gpLanternStem.position.set(gx, 6.10, 0);
            var gpOrb = new THREE.Mesh(new THREE.SphereGeometry(0.32, 12, 10), lampGlowMat); gpOrb.position.set(gx, 6.46, 0);
            gapGrp.add(gpFoot, gpBase, gpRingB, gpCol, flF, flB, gpCap, gpLanternStem, gpOrb);
        });
        var gapArch = new THREE.Mesh(new THREE.TorusGeometry(3.45, 0.18, 10, 32, Math.PI), goldMat);
        gapArch.position.set(0, 4.65, 0);
        var gapBeam = new THREE.Mesh(new THREE.BoxGeometry(8.2, 0.86, 0.92), facadeMat);
        gapBeam.position.set(0, 5.95, 0);
        var gapBeamTrim = new THREE.Mesh(new THREE.BoxGeometry(8.45, 0.14, 1.06), goldMat);
        gapBeamTrim.position.set(0, 6.40, 0);
        var gapSign = new THREE.Mesh(
            new THREE.PlaneGeometry(6.8, 1.56),
            new THREE.MeshBasicMaterial({ map: makeSignTexture('WELCOME TO MUSEUM', 'SimpulTemu • Galeri Tema 3D', '#fffbeb', '#1e3a8a', '#d4a024', ''), side: THREE.DoubleSide })
        );
        gapSign.position.set(0, 7.26, 0.48);
        var gapSignFrame = new THREE.Mesh(new THREE.BoxGeometry(7.05, 1.78, 0.18), goldMat);
        gapSignFrame.position.set(0, 7.26, 0.34);
        var gapSignBack = gapSign.clone(); gapSignBack.position.z = 0.20; gapSignBack.rotation.y = Math.PI;
        gapGrp.add(gapArch, gapBeam, gapBeamTrim, gapSignFrame, gapSign, gapSignBack);
        mScene.add(gapGrp);

        /* ===== 4C. BAPAK ES KRIM DIHAPUS SESUAI PERMINTAAN ===== */
        mVendor = null;

        // Lampu Jalan & Pohon di sepanjang Jalanan Depan Museum
        [18.8, 28.0].forEach(function(lz) {
            [-4.2, 4.2].forEach(function(lx) {
                var lp = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.13, 3.6, 8), new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.5 }));
                lp.position.set(lx, 1.8, lz);
                var lb = new THREE.Mesh(new THREE.SphereGeometry(0.26, 10, 8), lampGlowMat);
                lb.position.set(lx, 3.7, lz);
                mScene.add(lp, lb);
            });
        });

        var premList = museumThemes.filter(function(t) { return t.tier === 'premium'; });
        var premSlots = [
            { t: 'wall', x: 10.8, y: 2.00, z: -14.28, r: 0, sw: 0.98, sh: 0.98, fm: roseGoldMat, sp: true, rp: false },
            { t: 'wall', x: 14.5, y: 2.30, z: -14.28, r: 0, sw: 1.26, sh: 1.22, fm: goldMat, sp: true, rp: true },
            { t: 'wall', x: 18.2, y: 2.00, z: -14.28, r: 0, sw: 0.98, sh: 0.98, fm: roseGoldMat, sp: true, rp: false },
            { t: 'wall', x: 21.78, y: 2.06, z: -10.5, r: -Math.PI / 2, sw: 0.98, sh: 0.98, fm: roseGoldMat, sp: true, rp: false },
            { t: 'wall', x: 21.78, y: 2.32, z: -6.0, r: -Math.PI / 2, sw: 1.28, sh: 1.22, fm: goldMat, sp: true, rp: true },
            { t: 'wall', x: 21.78, y: 2.02, z: -1.5, r: -Math.PI / 2, sw: 0.98, sh: 0.98, fm: roseGoldMat, sp: true, rp: false },
            { t: 'wall', x: 11.6, y: 2.10, z: 2.28, r: Math.PI, sw: 1.04, sh: 1.02, fm: goldMat, sp: true, rp: false },
            { t: 'wall', x: 17.8, y: 1.98, z: 2.28, r: Math.PI, sw: 1.02, sh: 1.00, fm: goldMat, sp: true, rp: false },
            { t: 'easel', x: 13.6, z: -2.2, r: -0.45, fm: goldMat },
            { t: 'easel', x: 13.6, z: -9.8, r: -2.65, fm: goldMat }
        ];
        premList.forEach(function(th, i) {
            var s = premSlots[i % premSlots.length];
            if (s.t === 'easel') createThemeEaselDisplay(th, s.x, s.z, s.r, s.fm);
            else createThemeWallDisplay(th, s.x, s.y, s.z, s.r, s.sw, s.sh, s.fm, s.sp, s.rp);
        });

        /* ===== 4D. AREA STAND SENG (KIRI) -> JALAN 1 -> 3 MEJA BATU BUNDAR -> JALAN 2 -> MUSEUM ===== */
        var fcX = -48.0, fcZ = -4.0;
        var sengOrangeWall = new THREE.MeshStandardMaterial({ map: makeSengTex('#f97316', '#fb923c', '#c2410c', 3, 1), roughness: 0.45, metalness: 0.25 });
        var sengOrangeRoof = new THREE.MeshStandardMaterial({ map: makeSengTex('#ea580c', '#fb923c', '#9a3412', 4, 2), roughness: 0.40, metalness: 0.35 });
        var sengRedWall    = new THREE.MeshStandardMaterial({ map: makeSengTex('#7f1d1d', '#991b1b', '#450a0a', 3, 1), roughness: 0.45, metalness: 0.25 });
        var sengRedRoof    = new THREE.MeshStandardMaterial({ map: makeSengTex('#6b1515', '#881337', '#3b0707', 4, 2), roughness: 0.40, metalness: 0.35 });
        var sengNavyWall   = new THREE.MeshStandardMaterial({ map: makeSengTex('#1e3a5f', '#2c5282', '#0f1f33', 3, 1), roughness: 0.45, metalness: 0.25 });
        var sengNavyRoof   = new THREE.MeshStandardMaterial({ map: makeSengTex('#172c49', '#1e3a5f', '#0b1626', 4, 2), roughness: 0.40, metalness: 0.35 });
        var sengThemes = {
            orange: { wall: sengOrangeWall, roof: sengOrangeRoof, border: '#f97316', text: '#9a3412' },
            red:    { wall: sengRedWall,    roof: sengRedRoof,    border: '#991b1b', text: '#7f1d1d' },
            navy:   { wall: sengNavyWall,   roof: sengNavyRoof,   border: '#1e3a5f', text: '#0f172a' }
        };
        var sengFrameMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.48, metalness: 0.35 });
        var fcPaveMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.82 });
        var fcWalkMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.86 });
        function makeAsphaltMat(rx, ry) {
            var ac = document.createElement('canvas'); ac.width = 256; ac.height = 256;
            var actx = ac.getContext('2d');
            actx.fillStyle = '#5e6670'; actx.fillRect(0, 0, 256, 256);
            var aSeed = 4219;
            function aRnd() { aSeed = (aSeed * 16807) % 2147483647; return (aSeed - 1) / 2147483646; }
            var tones = ['#495059', '#535b64', '#69727c', '#77808b', '#414851'];
            for (var i = 0; i < 4800; i++) {
                actx.fillStyle = tones[i % tones.length];
                var sz = 1 + (i % 3 === 0 ? 1.6 : 0.9);
                actx.fillRect(aRnd() * 256, aRnd() * 256, sz, sz);
            }
            var at = new THREE.CanvasTexture(ac);
            at.wrapS = at.wrapT = THREE.RepeatWrapping;
            at.repeat.set(rx || 2, ry || 12);
            at.encoding = THREE.sRGBEncoding;
            return new THREE.MeshStandardMaterial({ map: at, roughness: 0.94, metalness: 0.04 });
        }
        var fcRoadMat = makeAsphaltMat(11, 3);
        var fcWoodMat = new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.65 });
        var fcHedgeMat = new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.86, flatShading: true });

        // Lantai area stand = RUMPUT alami, hanya jalan kecil 2.0m di tengah (dipotong pas ke rusunRoad di z = -20.1!)
        var fcWalk = new THREE.Mesh(new THREE.BoxGeometry(2.0, 0.05, 34.8), fcWalkMat);
        fcWalk.position.set(fcX, -0.005, -2.7);
        // Jalan 1 aspal gelap DIPERLEBAR (4.8m, x: -40.8 .. -36.0) — dipotong pas di antara jalan depan & jalan Rusunawa!
        var jalan1 = new THREE.Mesh(new THREE.BoxGeometry(4.8, 0.05, 34.8), makeAsphaltMat(2, 14));
        jalan1.position.set(-38.4, -0.02, -2.7);
        // Helper tekstur pagar beton pendek kuning-hitam agar ukuran belang konsisten di semua panjang
        function makeHazardMat(segLen) {
            var hc = document.createElement('canvas'); hc.width = 128; hc.height = 32;
            var hctx = hc.getContext('2d');
            for (var hi = 0; hi < 4; hi++) {
                hctx.fillStyle = hi % 2 === 0 ? '#facc15' : '#18181b';
                hctx.fillRect(hi * 32, 0, 32, 32);
            }
            var ht = new THREE.CanvasTexture(hc);
            ht.wrapS = THREE.RepeatWrapping; ht.wrapT = THREE.ClampToEdgeWrapping;
            ht.repeat.set(Math.max(1, Math.round(segLen / 2.6)), 1); ht.encoding = THREE.sRGBEncoding;
            return new THREE.MeshStandardMaterial({ map: ht, roughness: 0.72 });
        }
        var hzMat = makeHazardMat(34.6);
        var curbRoadL = new THREE.Mesh(new THREE.BoxGeometry(34.6, 0.34, 0.24), hzMat);
        curbRoadL.position.set(-40.72, 0.17, -2.8); curbRoadL.rotation.y = Math.PI / 2;
        var curbRoadR = new THREE.Mesh(new THREE.BoxGeometry(34.6, 0.34, 0.24), hzMat);
        curbRoadR.position.set(-36.08, 0.17, -2.8); curbRoadR.rotation.y = Math.PI / 2;
        // ===== PORTAL BESI KUNING BELANG HITAM DI DEPAN JALAN (x: -40.72 .. -36.08, z = 14.3) =====
        var bgGrp = new THREE.Group();
        var bgStoneMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.85 });
        var bgBodyMat  = new THREE.MeshStandardMaterial({ color: 0x374151, roughness: 0.45, metalness: 0.35 });
        var bgYelMat   = new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.32, metalness: 0.22 });
        var bgBlkMat   = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.42, metalness: 0.25 });
        var bgMetMat   = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.25, metalness: 0.75 });
        // Dudukan beton kiri & kanan + kotak motor portal (kiri dekat Pos Satpam)
        var bgBaseL = new THREE.Mesh(new THREE.BoxGeometry(0.72, 0.22, 0.72), bgStoneMat); bgBaseL.position.set(-40.72, 0.11, 14.3);
        var bgBaseR = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.22, 0.56), bgStoneMat); bgBaseR.position.set(-36.08, 0.11, 14.3);
        var bgBox = new THREE.Mesh(new THREE.BoxGeometry(0.42, 1.06, 0.38), bgBodyMat); bgBox.position.set(-40.72, 0.75, 14.3);
        var bgHead = new THREE.Mesh(new THREE.CylinderGeometry(0.19, 0.19, 0.38, 16), bgBodyMat);
        bgHead.rotation.x = Math.PI / 2; bgHead.position.set(-40.72, 1.24, 14.3);
        var bgLock = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 0.04, 8), bgMetMat);
        bgLock.rotation.x = Math.PI / 2; bgLock.position.set(-40.62, 0.80, 14.50);
        // Palang portal besi bulat kuning belang hitam (8 segmen tegas + pivot otomatis naik saat didekati!)
        var boomPivot = new THREE.Group();
        boomPivot.position.set(-40.72, 1.24, 14.3);
        var boomLen = 4.92, segN = 8, segLen = boomLen / segN;
        for (var bi = 0; bi < segN; bi++) {
            var seg = new THREE.Mesh(new THREE.CylinderGeometry(0.068, 0.068, segLen, 14), bi % 2 === 0 ? bgBlkMat : bgYelMat);
            seg.rotation.z = Math.PI / 2;
            seg.position.set((bi + 0.5) * segLen, 0, 0);
            boomPivot.add(seg);
        }
        var boomCap = new THREE.Mesh(new THREE.SphereGeometry(0.068, 10, 8), bgYelMat);
        boomCap.position.set(boomLen, 0, 0); boomPivot.add(boomCap);
        var boomHub = new THREE.Mesh(new THREE.CylinderGeometry(0.10, 0.10, 0.44, 12), bgBlkMat);
        boomHub.rotation.x = Math.PI / 2; boomPivot.add(boomHub);
        boomPivot.rotation.z = 0.58; // Sudut miring terbuka persis seperti contoh foto!
        // Tiang lampu bollard pendek di sisi kanan jalan
        var blPost = new THREE.Mesh(new THREE.BoxGeometry(0.14, 1.02, 0.14), bgBodyMat); blPost.position.set(-36.08, 0.73, 14.3);
        var blLamp = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.28, 0.20), lampGlowMat); blLamp.position.set(-36.08, 1.38, 14.3);
        var blCap  = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.06, 0.28), bgBodyMat); blCap.position.set(-36.08, 1.55, 14.3);
        bgGrp.add(bgBaseL, bgBaseR, bgBox, bgHead, bgLock, boomPivot, blPost, blLamp, blCap);
        mScene.add(bgGrp);
        mBoomGate = { pivot: boomPivot, x: -38.4, z: 14.3, ang: 0.58 };
        // Penghubung depan + SATU jalan semen mulus di depan Rusunawa (tidak nimpa jalan tengah!)
        var frontConnAll  = new THREE.Mesh(new THREE.BoxGeometry(21.7, 0.05, 3.6), walkMatH); frontConnAll.position.set(-38.15, -0.02, 16.5);
        var rusunRoad = new THREE.Mesh(new THREE.BoxGeometry(26.5, 0.05, 6.2), fcRoadMat);
        rusunRoad.position.set(-40.55, -0.02, -23.2);
        // Pagar beton pendek belang kuning-hitam menyambung rapi di tepi selatan jalan depan Rusunawa
        function addHorizCurb(x1, x2, zPos) {
            var ln = Math.abs(x2 - x1);
            var cb = new THREE.Mesh(new THREE.BoxGeometry(ln, 0.34, 0.24), makeHazardMat(ln));
            cb.position.set((x1 + x2) / 2, 0.17, zPos);
            mScene.add(cb);
        }
        // Sisi selatan saja (menyambung dari ujung curbRoadL & curbRoadR — tidak di depan Rusunawa!)
        addHorizCurb(-53.80, -49.00, -20.02);
        addHorizCurb(-47.00, -40.72, -20.02);
        addHorizCurb(-36.08, -32.45, -20.02);
        addHorizCurb(-30.85, -27.30, -20.02);
        mScene.add(fcWalk, jalan1, curbRoadL, curbRoadR, frontConnAll, rusunRoad);

        // Helper 1 unit Stand Jualan Seng (diperbesar: 2.55 x 1.90 x 2.95m, variasi oranye/merah tua/navy tua!)
        function addZincStand(sx, sz, rotY, title, subText, colorKey) {
            var thm = sengThemes[colorKey] || sengThemes.orange;
            var sg = new THREE.Group();
            sg.position.set(sx, 0, sz);
            sg.rotation.y = rotY;
            var plinth = new THREE.Mesh(new THREE.BoxGeometry(2.58, 0.16, 1.92), sengFrameMat); plinth.position.set(0, 0.08, 0);
            var backW = new THREE.Mesh(new THREE.BoxGeometry(2.48, 2.78, 0.08), thm.wall); backW.position.set(0, 1.55, -0.89);
            var frontLow = new THREE.Mesh(new THREE.BoxGeometry(2.48, 1.06, 0.08), thm.wall); frontLow.position.set(0, 0.69, 0.89);
            var counter = new THREE.Mesh(new THREE.BoxGeometry(2.60, 0.09, 0.40), fcWoodMat); counter.position.set(0, 1.24, 0.92);
            // Dinding samping trapesium mengikuti kemiringan atap seng (belakang 2.95, depan 2.54)
            var stShape = new THREE.Shape();
            stShape.moveTo(-0.93, 0.16); stShape.lineTo(0.93, 0.16); stShape.lineTo(0.93, 2.54); stShape.lineTo(-0.93, 2.95); stShape.closePath();
            var sideMat = thm.wall.clone(); sideMat.side = THREE.DoubleSide;
            var stGeo = new THREE.ShapeGeometry(stShape);
            var sideL = new THREE.Mesh(stGeo, sideMat); sideL.position.set(-1.24, 0, 0); sideL.rotation.y = -Math.PI / 2;
            var sideR = new THREE.Mesh(stGeo, sideMat); sideR.position.set(1.24, 0, 0); sideR.rotation.y = -Math.PI / 2;
            // 4 Tiang sudut besi gelap
            [[-1.23, -0.91, 2.80], [1.23, -0.91, 2.80], [-1.23, 0.91, 2.40], [1.23, 0.91, 2.40]].forEach(function(cp) {
                var p = new THREE.Mesh(new THREE.BoxGeometry(0.11, cp[2], 0.11), sengFrameMat);
                p.position.set(cp[0], 0.16 + cp[2] / 2, cp[1]); sg.add(p);
            });
            // Interior terang hangat + toples pajangan
            var innerBg = new THREE.Mesh(new THREE.BoxGeometry(2.26, 1.00, 0.04), new THREE.MeshStandardMaterial({ color: 0xfef3c7, roughness: 0.7 }));
            innerBg.position.set(0, 1.88, -0.80);
            var lampIn = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.06, 0.12), lampGlowMat);
            lampIn.position.set(0, 2.44, 0.42);
            [[-0.75, 0xf43f5e], [-0.38, 0x38bdf8], [0.0, 0xfacc15], [0.38, 0x34d399], [0.75, 0xa855f7]].forEach(function(jb) {
                var jar = new THREE.Mesh(new THREE.CylinderGeometry(0.085, 0.085, 0.24, 8), new THREE.MeshStandardMaterial({ color: jb[1], roughness: 0.35 }));
                jar.position.set(jb[0], 1.40, 0.78); sg.add(jar);
            });
            // Atap seng miring maju menaungi meja saji
            var roofSlope = new THREE.Mesh(new THREE.BoxGeometry(2.74, 0.08, 2.52), thm.roof);
            roofSlope.position.set(0, 2.74, 0.10);
            roofSlope.rotation.x = Math.atan2(0.54, 2.46);
            // Papan nama menu di bawah kanopi depan
            var signMat = new THREE.MeshBasicMaterial({ map: makeSignTexture(title, subText, '#fffbeb', thm.text, thm.border, ''), side: THREE.DoubleSide });
            var signP = new THREE.Mesh(new THREE.PlaneGeometry(1.94, 0.42), signMat);
            signP.position.set(0, 2.32, 0.99);
            sg.add(plinth, backW, frontLow, counter, sideL, sideR, innerBg, lampIn, roofSlope, signP);
            mScene.add(sg);
        }

        // 4 Stand Kiri (menghadap +X) & 4 Stand Kanan (menghadap -X) — jarak diperlebar (5.2m antar pusat)!
        var fcRowsZ = [-7.8, -2.6, 2.6, 7.8];
        var leftMenus  = [['KOPI & ES', 'Kopi Susu • Es Teh', 'navy'], ['MIE & SNACK', 'Mie Goreng • Kentang', 'orange'], ['TEH', 'Es Teh • Teh Tarik', 'red'], ['SATE', 'Sate Ayam • Lontong', 'orange']];
        var rightMenus = [['BOBA TEA', 'Milk Tea • Matcha', 'red'], ['DIMSUM', 'Siomay • Hakau', 'navy'], ['WAFFLE', 'Es Krim • Coklat', 'orange'], ['ROTI BAKAR', 'Keju • Coklat', 'navy']];
        fcRowsZ.forEach(function(rz, idx) {
            addZincStand(fcX - 6.0, fcZ + rz, Math.PI / 2, leftMenus[idx][0], leftMenus[idx][1], leftMenus[idx][2]);
            addZincStand(fcX + 6.0, fcZ + rz, -Math.PI / 2, rightMenus[idx][0], rightMenus[idx][1], rightMenus[idx][2]);
        });

        // Helper Meja Bundar & 4 Kursi Kafe (bentuk seragam, warna beda tiap stand + opsi payung besar bebas kedip!)
        var teaUmbMat = new THREE.MeshStandardMaterial({ map: makeUmbrellaStripeTex('#991b1b', '#fffbeb'), roughness: 0.65, side: THREE.DoubleSide });
        function addStandCafeSet(tx, tz, accentHex, withUmbrella) {
            var bg = new THREE.Group(); bg.position.set(tx, 0, tz);
            var chairMat = new THREE.MeshStandardMaterial({ color: accentHex, roughness: 0.42 });
            var ped = new THREE.Mesh(new THREE.CylinderGeometry(0.11, 0.22, 0.72, 12), sengFrameMat); ped.position.y = 0.36;
            var rim = new THREE.Mesh(new THREE.CylinderGeometry(0.58, 0.58, 0.03, 18), chairMat); rim.position.y = 0.735;
            var top = new THREE.Mesh(new THREE.CylinderGeometry(0.55, 0.55, 0.06, 18), fcPaveMat); top.position.y = 0.78;
            bg.add(ped, rim, top);
            [0, Math.PI / 2, Math.PI, Math.PI * 1.5].forEach(function(a) {
                var cx = Math.cos(a) * 0.82, cz = Math.sin(a) * 0.82;
                var seat = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.06, 0.38), chairMat); seat.position.set(cx, 0.44, cz);
                var back = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.40, 0.06), chairMat);
                back.position.set(cx + Math.cos(a) * 0.17, 0.67, cz + Math.sin(a) * 0.17);
                back.rotation.y = -a + Math.PI / 2;
                var leg = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.055, 0.41, 8), sengFrameMat); leg.position.set(cx, 0.205, cz);
                bg.add(seat, back, leg);
            });
            if (withUmbrella) {
                // Payung besar 1 cone bergaris (bebas kedap-kedip Z-fighting!)
                var uPole = new THREE.Mesh(new THREE.CylinderGeometry(0.042, 0.042, 2.38, 8), goldMat); uPole.position.y = 1.98;
                var uTop = new THREE.Mesh(new THREE.ConeGeometry(1.82, 0.54, 18, 1, true), teaUmbMat); uTop.position.y = 3.16;
                var uCap = new THREE.Mesh(new THREE.SphereGeometry(0.085, 8, 6), goldMat); uCap.position.y = 3.45;
                bg.add(uPole, uTop, uCap);
            }
            mScene.add(bg);
        }

        // Semua 8 meja-kursi di area stand bentuknya seragam (bundar + 4 kursi), meja stand TEH diberi payung besar!
        var leftColors  = [0x1e3a5f, 0xf97316, 0x991b1b, 0xf59e0b]; // Navy, Oranye, Merah Tua (TEH), Amber
        var rightColors = [0xbe123c, 0x2563eb, 0xec4899, 0x0d9488]; // Merah Tua, Biru, Pink, Teal
        fcRowsZ.forEach(function(rz, rIdx) {
            addStandCafeSet(fcX - 2.9, fcZ + rz, leftColors[rIdx], rIdx === 2);
            addStandCafeSet(fcX + 2.9, fcZ + rz, rightColors[rIdx], false);
        });

        // ===== 3 SET MEJA & KURSI KERAMIK PERSEGI PANJANG (TAMAN RUSUNAWA: x = -31.65) =====
        var sgX = -31.65;
        function makeCeramicTileTex(c1, c2, grout, cols, rows) {
            var cw = 256, ch = 256;
            var c = document.createElement('canvas'); c.width = cw; c.height = ch;
            var ctx = c.getContext('2d');
            ctx.fillStyle = c1; ctx.fillRect(0, 0, cw, ch);
            var cellW = cw / cols, cellH = ch / rows;
            for (var r = 0; r < rows; r++) {
                for (var cl = 0; cl < cols; cl++) {
                    if ((r + cl) % 2 === 1) {
                        ctx.fillStyle = c2;
                        ctx.fillRect(cl * cellW, r * cellH, cellW, cellH);
                    }
                }
            }
            ctx.strokeStyle = grout; ctx.lineWidth = 4;
            ctx.strokeRect(2, 2, cw - 4, ch - 4);
            for (var i = 1; i < cols; i++) {
                ctx.beginPath(); ctx.moveTo(i * cellW, 0); ctx.lineTo(i * cellW, ch); ctx.stroke();
            }
            for (var j = 1; j < rows; j++) {
                ctx.beginPath(); ctx.moveTo(0, j * cellH); ctx.lineTo(cw, j * cellH); ctx.stroke();
            }
            var t = new THREE.CanvasTexture(c);
            t.wrapS = t.wrapT = THREE.ClampToEdgeWrapping;
            t.encoding = THREE.sRGBEncoding;
            return t;
        }
        var stnPadCerTex   = makeCeramicTileTex('#f2ebdc', '#eae1ce', '#bfb198', 1, 1);
        stnPadCerTex.wrapS = stnPadCerTex.wrapT = THREE.RepeatWrapping;
        stnPadCerTex.repeat.set(1.25, 1.25);
        var stnPadTopMat   = new THREE.MeshStandardMaterial({ map: stnPadCerTex, roughness: 0.42 });
        var stnPadCurbMat  = new THREE.MeshStandardMaterial({ color: 0x57534e, roughness: 0.90 });
        var stnPathMat     = new THREE.MeshStandardMaterial({ color: 0xe6d9b5, roughness: 0.86 });
        var stnLegCerMat   = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#efe3ce', '#e5d6bc', '#a89274', 2, 2), roughness: 0.38 });
        // Meja: 2 baris (X) x 4 kolom (Z); Bangku panjang: 1 baris (X) x 4 kolom (Z); Kursi kecil: 2 x 1
        var stnTopCerMat   = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#f1f5f9', '#e6ecf2', '#94a3b8', 2, 4), roughness: 0.30 });
        var stnBenchCerMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#f1f5f9', '#e6ecf2', '#94a3b8', 1, 4), roughness: 0.30 });
        var stnStoolCerMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#f1f5f9', '#e6ecf2', '#94a3b8', 2, 1), roughness: 0.30 });

        // Helper bentuk persegi panjang dengan sudut diagonal (chamfer)
        function makeChamferRectShape(w, d, ch) {
            var hw = w / 2, hd = d / 2;
            var s = new THREE.Shape();
            s.moveTo(-hw + ch, -hd);
            s.lineTo( hw - ch, -hd);
            s.lineTo( hw,      -hd + ch);
            s.lineTo( hw,       hd - ch);
            s.lineTo( hw - ch,  hd);
            s.lineTo(-hw + ch,  hd);
            s.lineTo(-hw,       hd - ch);
            s.lineTo(-hw,      -hd + ch);
            s.closePath();
            return s;
        }
        var stnCurbGeo = new THREE.ExtrudeGeometry(makeChamferRectShape(4.20, 4.90, 0.65), { depth: 0.08, bevelEnabled: false });
        var stnPadGeo  = new THREE.ExtrudeGeometry(makeChamferRectShape(3.96, 4.66, 0.58), { depth: 0.04, bevelEnabled: false });

        // Jalur krem memanjang lurus menghubungkan ke-3 pad dari jalan depan sampai jalan belakang (bebas Z-fighting!)
        var stnStrip = new THREE.Mesh(new THREE.BoxGeometry(1.6, 0.04, 34.8), stnPathMat);
        stnStrip.position.set(sgX, -0.015, -2.7);
        mScene.add(stnStrip);

        function addStoneGardenSet(sx, sz) {
            var sg = new THREE.Group(); sg.position.set(sx, 0, sz);
            // Bantalan persegi panjang bersudut diagonal + lantai keramik (bukan bulat, bebas Z-fighting!)
            var curb = new THREE.Mesh(stnCurbGeo, stnPadCurbMat); curb.rotation.x = -Math.PI / 2; curb.position.y = 0.00;
            var pad  = new THREE.Mesh(stnPadGeo, stnPadTopMat);   pad.rotation.x  = -Math.PI / 2; pad.position.y  = 0.08;
            // Meja KERAMIK PERSEGI PANJANG lebih besar di atas kaki keramik krem
            var ped = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.64, 0.96), stnLegCerMat); ped.position.y = 0.44;
            var tableTop = new THREE.Mesh(new THREE.BoxGeometry(1.18, 0.11, 1.84), stnTopCerMat); tableTop.position.y = 0.815;
            sg.add(curb, pad, ped, tableTop);
            // 2 Bangku panjang kiri & kanan (lebih besar & bergaris keramik!)
            [-1.08, 1.08].forEach(function(bx) {
                [-0.60, 0.60].forEach(function(lz) {
                    var leg = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.38, 0.18), stnLegCerMat);
                    leg.position.set(bx, 0.31, lz); sg.add(leg);
                });
                var bTop = new THREE.Mesh(new THREE.BoxGeometry(0.48, 0.08, 1.66), stnBenchCerMat);
                bTop.position.set(bx, 0.54, 0); sg.add(bTop);
            });
            // 2 Kursi kecil depan & belakang (lebih besar & bergaris keramik!)
            [-1.26, 1.26].forEach(function(bz) {
                [-0.17, 0.17].forEach(function(lx) {
                    var sLeg = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.38, 0.44), stnLegCerMat);
                    sLeg.position.set(lx, 0.31, bz); sg.add(sLeg);
                });
                var sTop = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.08, 0.46), stnStoolCerMat);
                sTop.position.set(0, 0.54, bz); sg.add(sTop);
            });
            mScene.add(sg);
        }
        // Jarak antar 3 pad bundar diperlebar agar lega (9.0m antar pusat, celah rumput 3.8m!)
        [-13.0, -4.0, 5.0].forEach(function(szPos) {
            addStoneGardenSet(sgX, szPos);
        });

        // Plang panjang horizontal pendek "TAMAN RUSUNAWA" tepat di depan meja & kursi keramik batu
        var trGrp = new THREE.Group();
        trGrp.position.set(sgX, 0, 12.6);
        var trBase = new THREE.Mesh(new THREE.BoxGeometry(5.55, 0.24, 0.52), stnPadCurbMat); trBase.position.y = 0.12;
        var trFrame = new THREE.Mesh(new THREE.BoxGeometry(5.32, 0.92, 0.24), new THREE.MeshStandardMaterial({ color: 0x14532d, roughness: 0.6 })); trFrame.position.y = 0.70;
        var trSignMat = new THREE.MeshBasicMaterial({ map: makeSignTexture('TAMAN RUSUNAWA', 'Area Santai & Duduk Bersama', '#fefce8', '#14532d', '#ca8a04', ''), side: THREE.DoubleSide });
        var trSignF = new THREE.Mesh(new THREE.PlaneGeometry(5.12, 0.76), trSignMat); trSignF.position.set(0, 0.70, 0.13);
        var trSignB = trSignF.clone(); trSignB.position.z = -0.13; trSignB.rotation.y = Math.PI;
        trGrp.add(trBase, trFrame, trSignF, trSignB);
        mScene.add(trGrp);

        // Deretan pagar tanaman hijau rapi di luar stand kiri (sisi barat)
        function addHedgeRow(hx, hz, len, rotY) {
            var hg = new THREE.Group(); hg.position.set(hx, 0, hz); hg.rotation.y = rotY;
            var steps = Math.max(2, Math.floor(len / 0.85));
            for (var hi = 0; hi < steps; hi++) {
                var ox = -len / 2 + 0.42 + (hi / (steps - 1)) * Math.max(0.1, len - 0.84);
                var bush = new THREE.Mesh(new THREE.DodecahedronGeometry(0.46 + (hi % 2) * 0.08, 0), fcHedgeMat);
                bush.position.set(ox, 0.42, 0); hg.add(bush);
            }
            mScene.add(hg);
        }
        addHedgeRow(fcX - 7.55, fcZ, 20.6, Math.PI / 2);

        // ===== GEDUNG POS SATPAM MODERN (SESUAI REFERENSI TAMPAK DEPAN, KIRI & KANAN) =====
        var secGrp = new THREE.Group();
        secGrp.position.set(-44.2, 0, 10.6);
        function makeACPPanelTex(bgHex, seamHex, cols, rows) {
            var cw = 256, ch = 128;
            var c = document.createElement('canvas'); c.width = cw; c.height = ch;
            var ctx = c.getContext('2d');
            ctx.fillStyle = bgHex; ctx.fillRect(0, 0, cw, ch);
            ctx.strokeStyle = seamHex; ctx.lineWidth = 3;
            for (var i = 1; i < cols; i++) { var x = (i / cols) * cw; ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, ch); ctx.stroke(); }
            for (var j = 1; j < rows; j++) { var y = (j / rows) * ch; ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(cw, y); ctx.stroke(); }
            var t = new THREE.CanvasTexture(c); t.encoding = THREE.sRGBEncoding; return t;
        }
        function makeSatpamWallTex() {
            var c = document.createElement('canvas'); c.width = 256; c.height = 128;
            var ctx = c.getContext('2d');
            ctx.fillStyle = '#f8fafc'; ctx.fillRect(0, 0, 256, 128);
            ctx.strokeStyle = '#cbd5e1'; ctx.lineWidth = 3;
            for (var y = 16; y < 128; y += 18) { ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(256, y); ctx.stroke(); }
            var t = new THREE.CanvasTexture(c); t.encoding = THREE.sRGBEncoding; return t;
        }
        function makeSatpamLogoTex() {
            var c = document.createElement('canvas'); c.width = 320; c.height = 180;
            var ctx = c.getContext('2d');
            ctx.clearRect(0, 0, 320, 180);
            // Emblem perisai SATPAM
            ctx.fillStyle = '#374151';
            ctx.beginPath(); ctx.moveTo(160, 14); ctx.lineTo(192, 26); ctx.lineTo(188, 68); ctx.lineTo(160, 90); ctx.lineTo(132, 68); ctx.lineTo(128, 26); ctx.closePath(); ctx.fill();
            ctx.strokeStyle = '#cbd5e1'; ctx.lineWidth = 4; ctx.stroke();
            ctx.fillStyle = '#f8fafc'; ctx.fillRect(156, 30, 8, 42);
            ctx.beginPath(); ctx.arc(160, 32, 6, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#1f2937'; ctx.textAlign = 'center'; ctx.font = 'bold 46px sans-serif';
            ctx.fillText('SATPAM', 160, 146);
            var t = new THREE.CanvasTexture(c); t.encoding = THREE.sRGBEncoding; return t;
        }
        var spACPMat = new THREE.MeshStandardMaterial({ map: makeACPPanelTex('#cbd5e1', '#64748b', 6, 1), roughness: 0.45, metalness: 0.12 });
        var spColMat = new THREE.MeshStandardMaterial({ map: makeACPPanelTex('#cbd5e1', '#64748b', 1, 4), roughness: 0.45, metalness: 0.12 });
        var spDarkMat = new THREE.MeshStandardMaterial({ color: 0x374151, roughness: 0.55, metalness: 0.15 });
        var spWhiteMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.65 });
        var spSlatMat = new THREE.MeshStandardMaterial({ map: makeSatpamWallTex(), roughness: 0.6 });
        var spCementMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#cbd5e1', '#c1cbd6', '#94a3b8', 6, 7), roughness: 0.88 });
        var spGlassMat = new THREE.MeshStandardMaterial({ color: 0x93c5fd, roughness: 0.12, metalness: 0.35, transparent: true, opacity: 0.45, side: THREE.DoubleSide });
        var spMetalMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.25, metalness: 0.7 });

        // Lantai semen luas di sekeliling Pos Satpam (menyambung rapi dari jalan tengah stand ke pagar kuning-hitam & jalan depan!)
        var spCementApron = new THREE.Mesh(new THREE.BoxGeometry(6.16, 0.05, 7.70), spCementMat);
        spCementApron.position.set(0.28, -0.02, 0.25);
        var spFloor = new THREE.Mesh(new THREE.BoxGeometry(4.64, 0.14, 3.52), spDarkMat); spFloor.position.set(0, 0.075, -0.02);
        var spFloorTop = new THREE.Mesh(new THREE.BoxGeometry(4.56, 0.02, 3.44), new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.6 })); spFloorTop.position.set(0, 0.155, -0.02);
        // ===== RUANGAN TERTUTUP ASLI DI BAGIAN BELAKANG (z: -1.78 .. -0.30) =====
        var spBackWall = new THREE.Mesh(new THREE.BoxGeometry(4.64, 2.86, 0.18), spWhiteMat); spBackWall.position.set(0, 1.57, -1.69);
        var spPartition = new THREE.Mesh(new THREE.BoxGeometry(4.58, 2.86, 0.18), spWhiteMat); spPartition.position.set(0, 1.57, -0.30);
        // Dinding kiri & kanan menutup penuh ruangan dalam (bukan dinding tipis!)
        var spLeftWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 2.86, 2.12), spWhiteMat); spLeftWall.position.set(-2.23, 1.57, -0.72);
        var spRightWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 2.86, 1.58), spWhiteMat); spRightWall.position.set(2.23, 1.57, -0.99);
        // Jendela kaca belakang ruang dalam (tampak nyata dari arah stand!)
        var spWinBack = new THREE.Mesh(new THREE.BoxGeometry(1.85, 0.96, 0.06), spGlassMat); spWinBack.position.set(-0.65, 1.80, -1.81);
        var spWinBackFrame = new THREE.Mesh(new THREE.BoxGeometry(1.98, 1.08, 0.08), spDarkMat); spWinBackFrame.position.set(-0.65, 1.80, -1.78);
        // Jendela kaca sudut kiri depan (sesuai Tampak Kiri) + list aluminium putih
        var spWinSide = new THREE.Mesh(new THREE.PlaneGeometry(1.32, 2.74), spGlassMat); spWinSide.position.set(-2.23, 1.57, 0.99); spWinSide.rotation.y = Math.PI / 2;
        var spWinBar = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.06, 1.32), spWhiteMat); spWinBar.position.set(-2.23, 1.52, 0.99);
        var spWinMul = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.78, 0.08), spWhiteMat); spWinMul.position.set(-2.23, 1.57, 0.34);
        // Mahkota atap ACP abu-abu terang bergaris panel + plafon putih
        var spCrown = new THREE.Mesh(new THREE.BoxGeometry(4.78, 0.56, 3.76), spACPMat); spCrown.position.set(0, 3.24, -0.02);
        var spCeiling = new THREE.Mesh(new THREE.BoxGeometry(4.48, 0.08, 3.44), spWhiteMat); spCeiling.position.set(0, 2.94, 0.00);
        // Kolom kanan depan ACP bergaris horizontal
        var spRightCol = new THREE.Mesh(new THREE.BoxGeometry(0.42, 2.76, 0.42), spColMat); spRightCol.position.set(2.11, 1.52, 1.56);
        // Balok kepala charcoal melintang depan (pas dengan kolom kanan) + pilar miring kiri
        var spHeader = new THREE.Mesh(new THREE.BoxGeometry(3.92, 0.42, 0.28), spDarkMat); spHeader.position.set(0.24, 2.75, 1.64);
        var tiltShape = new THREE.Shape();
        tiltShape.moveTo(-2.34, 0.14); tiltShape.lineTo(-1.86, 0.14); tiltShape.lineTo(-1.12, 2.96); tiltShape.lineTo(-1.60, 2.96); tiltShape.closePath();
        var spTiltCol = new THREE.Mesh(new THREE.ExtrudeGeometry(tiltShape, { depth: 0.28, bevelEnabled: false }), spDarkMat);
        spTiltCol.position.z = 1.50;
        // Kaca segitiga kecil di sudut depan kiri samping pilar miring
        var triShape = new THREE.Shape();
        triShape.moveTo(-2.23, 0.14); triShape.lineTo(-2.23, 2.92); triShape.lineTo(-1.58, 2.92); triShape.closePath();
        var spFrontGlass = new THREE.Mesh(new THREE.ShapeGeometry(triShape), spGlassMat); spFrontGlass.position.z = 1.62;
        // Dinding loket depan garis putih + ornamen 3D charcoal X - Segi Enam - X (sambungan rapat!)
        var spCounter = new THREE.Mesh(new THREE.BoxGeometry(3.78, 0.96, 0.14), spSlatMat); spCounter.position.set(0.05, 0.66, 1.48);
        var spRailTop = new THREE.Mesh(new THREE.BoxGeometry(3.92, 0.10, 0.22), spDarkMat); spRailTop.position.set(0.04, 1.18, 1.52);
        var spRailBot = new THREE.Mesh(new THREE.BoxGeometry(3.92, 0.10, 0.16), spDarkMat); spRailBot.position.set(0.04, 0.19, 1.54);
        function addLatticeBar(x1, y1, x2, y2) {
            var ln = Math.hypot(x2 - x1, y2 - y1) + 0.08;
            var bar = new THREE.Mesh(new THREE.BoxGeometry(ln, 0.13, 0.08), spDarkMat);
            bar.position.set((x1 + x2) / 2, (y1 + y2) / 2, 1.58);
            bar.rotation.z = Math.atan2(y2 - y1, x2 - x1);
            secGrp.add(bar);
        }
        addLatticeBar(-1.74, 0.22, -0.78, 1.14); addLatticeBar(-1.74, 1.14, -0.78, 0.22);
        addLatticeBar(-0.78, 0.22, -0.44, 0.42); addLatticeBar(-0.78, 1.14, -0.44, 0.94);
        addLatticeBar(-0.44, 0.42,  0.52, 0.42); addLatticeBar(-0.44, 0.94,  0.52, 0.94);
        addLatticeBar( 0.52, 0.42,  0.86, 0.22); addLatticeBar( 0.52, 0.94,  0.86, 1.14);
        addLatticeBar( 0.86, 0.22,  1.82, 1.14); addLatticeBar( 0.86, 1.14,  1.82, 0.22);
        // Logo "SATPAM" & pintu berkusen 3D + gagang di dinding partisi ruangan dalam
        var spLogo = new THREE.Mesh(new THREE.PlaneGeometry(1.72, 0.98), new THREE.MeshBasicMaterial({ map: makeSatpamLogoTex(), transparent: true }));
        spLogo.position.set(-0.72, 2.04, -0.19);
        var spDoorFrame = new THREE.Mesh(new THREE.BoxGeometry(1.02, 2.12, 0.08), new THREE.MeshStandardMaterial({ color: 0x1f2937, roughness: 0.55 })); spDoorFrame.position.set(0.88, 1.22, -0.20);
        var spDoor = new THREE.Mesh(new THREE.BoxGeometry(0.86, 2.02, 0.06), spDarkMat); spDoor.position.set(0.88, 1.18, -0.17);
        var spDoorHandle = new THREE.Mesh(new THREE.SphereGeometry(0.042, 8, 8), spMetalMat); spDoorHandle.position.set(0.56, 1.12, -0.13);
        // Meja piket satpam, monitor, & kursi di teras pos (terlihat nyata dari depan & samping!)
        var spDeskTop = new THREE.Mesh(new THREE.BoxGeometry(1.85, 0.06, 0.58), new THREE.MeshStandardMaterial({ color: 0xd6c7b2, roughness: 0.55 })); spDeskTop.position.set(-0.68, 0.92, 1.10);
        var spDeskLegL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.76, 0.52), spDarkMat); spDeskLegL.position.set(-1.52, 0.53, 1.10);
        var spDeskLegR = spDeskLegL.clone(); spDeskLegR.position.x = 0.16;
        var spMonStand = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.14, 0.12), spDarkMat); spMonStand.position.set(-0.72, 1.02, 1.14);
        var spMon = new THREE.Mesh(new THREE.BoxGeometry(0.52, 0.34, 0.04), new THREE.MeshStandardMaterial({ color: 0x0f172a, emissive: 0x0284c7, emissiveIntensity: 0.25 })); spMon.position.set(-0.72, 1.24, 1.16);
        var spChairSeat = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.06, 0.46), spDarkMat); spChairSeat.position.set(-0.68, 0.56, 0.42);
        var spChairBack = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.52, 0.06), spDarkMat); spChairBack.position.set(-0.68, 0.84, 0.21);
        var spChairLeg = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.14, 0.40, 8), spDarkMat); spChairLeg.position.set(-0.68, 0.36, 0.42);
        // 6 lampu plafon teras depan
        [[-0.95, 1.05], [0.05, 1.05], [1.05, 1.05], [-0.95, 0.18], [0.05, 0.18], [1.05, 0.18]].forEach(function(lp) {
            var dl = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 0.04, 10), lampGlowMat);
            dl.position.set(lp[0], 2.90, lp[1]); secGrp.add(dl);
        });
        secGrp.add(spCementApron, spFloor, spFloorTop, spBackWall, spPartition, spLeftWall, spRightWall, spWinBackFrame, spWinBack, spWinSide, spWinBar, spWinMul, spCrown, spCeiling, spRightCol, spHeader, spTiltCol, spFrontGlass, spCounter, spRailTop, spRailBot, spLogo, spDoorFrame, spDoor, spDoorHandle, spDeskTop, spDeskLegL, spDeskLegR, spMonStand, spMon, spChairSeat, spChairBack, spChairLeg);
        mScene.add(secGrp);

        /* ===== 4E. GEDUNG RUSUNAWA 3 LANTAI & TEMPAT PARKIR KAYU KECIL (BELAKANG STAND & TAMAN) ===== */
        var rsGrp = new THREE.Group();
        rsGrp.position.set(rsX, 0, rsZ);
        rsGrp.scale.set(rsSc, 1, rsSc);
        var rsBaseWallMat = new THREE.MeshStandardMaterial({ color: 0xd8c8a2, roughness: 0.78 }); // Lantai 1 pasir/khaki
        var rsUpperWallMat = new THREE.MeshStandardMaterial({ color: 0xf3e7be, roughness: 0.76 }); // Lantai 2 & 3 krem hangat
        var rsSlabMat = new THREE.MeshStandardMaterial({ color: 0xfaf3dc, roughness: 0.68 });
        var rsPlinthMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.85 });
        var rsDoorMat = new THREE.MeshStandardMaterial({ color: 0x4a3225, roughness: 0.65 });
        var rsIronMat = new THREE.MeshStandardMaterial({ color: 0x1f2937, roughness: 0.50, metalness: 0.35 });
        var rsWinFrameMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.45 });
        var rsGlassMat = new THREE.MeshStandardMaterial({ color: 0x0f2547, emissive: 0x091529, emissiveIntensity: 0.18, roughness: 0.14, metalness: 0.42, transparent: true, opacity: 0.90 });
        // Tekstur genteng coklat tua
        var rfC = document.createElement('canvas'); rfC.width = 128; rfC.height = 128;
        var rfCtx = rfC.getContext('2d');
        rfCtx.fillStyle = '#5c3329'; rfCtx.fillRect(0, 0, 128, 128);
        for (var rr = 0; rr < 8; rr++) {
            rfCtx.fillStyle = rr % 2 === 0 ? '#6e3d31' : '#4f2b22';
            rfCtx.fillRect(0, rr * 16, 128, 14);
            rfCtx.strokeStyle = '#3b1e17'; rfCtx.lineWidth = 2;
            rfCtx.beginPath(); rfCtx.moveTo(0, rr * 16 + 15); rfCtx.lineTo(128, rr * 16 + 15); rfCtx.stroke();
        }
        var rfTex = new THREE.CanvasTexture(rfC);
        rfTex.wrapS = rfTex.wrapT = THREE.RepeatWrapping; rfTex.repeat.set(8, 3); rfTex.encoding = THREE.sRGBEncoding;
        var rsRoofMat = new THREE.MeshStandardMaterial({ map: rfTex, roughness: 0.78, side: THREE.DoubleSide });
        // Pelat aspal depan Rusunawa (menyambung mulus tanpa sambungan nimpa ke jalan rusunRoad!)
        var rsApron = new THREE.Mesh(new THREE.BoxGeometry(27.0, 0.05, 3.2), makeAsphaltMat(11, 1.5));
        rsApron.position.set(0, -0.02, 6.3);
        rsGrp.add(rsApron);

        // Badan bangunan utama 3 lantai BERONGGA (27.0 x 10.76 x 9.4) agar bisa dimasuki!
        var rsIntWallMat = new THREE.MeshStandardMaterial({ color: 0xf6f2e6, roughness: 0.84 });
        var rsPlinth = new THREE.Mesh(new THREE.BoxGeometry(27.4, 0.42, 9.8), rsPlinthMat); rsPlinth.position.y = 0.21;
        var rsEave = new THREE.Mesh(new THREE.BoxGeometry(28.2, 0.68, 10.3), rsSlabMat); rsEave.position.y = 11.44;
        rsGrp.add(rsPlinth, rsEave);

        // Helper dinding luar + lapisan dalam krem bersih agar interior rapi & terang
        function addRsOuterWall(w, h, d, x, y, z, outMat, inOffX, inOffZ) {
            var wm = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), outMat);
            wm.position.set(x, y, z);
            rsGrp.add(wm);
            if (inOffX || inOffZ) {
                var iw = new THREE.Mesh(
                    new THREE.BoxGeometry(inOffX ? 0.02 : Math.max(0.1, w - 0.06), Math.max(0.1, h - 0.04), inOffZ ? 0.02 : Math.max(0.1, d - 0.06)),
                    rsIntWallMat
                );
                iw.position.set(x + (inOffX || 0), y, z + (inOffZ || 0));
                rsGrp.add(iw);
            }
        }
        // Dinding keliling Lantai 1 (y: 0.42..3.82, bukaan pintu depan lebar x: -1.55..+1.55, y: 0.44..3.10)
        addRsOuterWall(11.95, 3.40, 0.22, -7.525, 2.12,  4.59, rsBaseWallMat, 0, -0.12);
        addRsOuterWall(11.95, 3.40, 0.22,  7.525, 2.12,  4.59, rsBaseWallMat, 0, -0.12);
        addRsOuterWall( 3.10, 0.72, 0.22,  0.000, 3.46,  4.59, rsBaseWallMat, 0, -0.12);
        addRsOuterWall(27.00, 3.40, 0.22,  0.000, 2.12, -4.59, rsBaseWallMat, 0,  0.12);
        addRsOuterWall( 0.22, 3.40, 8.96, -13.39, 2.12,  0.00, rsBaseWallMat,  0.12, 0);
        addRsOuterWall( 0.22, 3.40, 8.96,  13.39, 2.12,  0.00, rsBaseWallMat, -0.12, 0);
        // Dinding keliling Lantai 2 (y: 4.16..7.46) & Lantai 3 (y: 7.80..11.10) — tengah dibuka lebar (x: -1.35..+1.35 pintu jalan keluar ke teras!)
        [4.16, 7.80].forEach(function(fy, fi2) {
            var wy = fy + 1.65;
            if (fi2 === 1) {
                // Lantai 3 selatan kiri: buka lubang jendela Kamar 3.11 (x: -8.90..-7.90, y: fy+0.82..fy+2.14) agar transparan tembus pandang keluar!
                addRsOuterWall( 4.60, 3.30, 0.22, -11.20, wy, 4.59, rsUpperWallMat, 0, -0.12);
                addRsOuterWall( 4.80, 3.30, 0.22,  -5.50, wy, 4.59, rsUpperWallMat, 0, -0.12);
                addRsOuterWall( 1.00, 0.82, 0.22,  -8.40, fy + 0.41, 4.59, rsUpperWallMat, 0, -0.12);
                addRsOuterWall( 1.00, 1.16, 0.22,  -8.40, fy + 2.72, 4.59, rsUpperWallMat, 0, -0.12);
            } else {
                addRsOuterWall(10.40, 3.30, 0.22, -8.30, wy, 4.59, rsUpperWallMat, 0, -0.12);
            }
            addRsOuterWall(10.40, 3.30, 0.22,  8.30, wy, 4.59, rsUpperWallMat, 0, -0.12);
            addRsOuterWall( 6.20, 0.44, 0.22,  0.00, fy + 3.08, 4.59, rsUpperWallMat, 0, -0.12);
            // Ambang bawah hanya kiri & kanan agar tengah x: -1.35..+1.35 bisa dilewati keluar ke balkon!
            addRsOuterWall( 1.75, 0.42, 0.22, -2.225, fy + 0.21, 4.59, rsUpperWallMat, 0, -0.12);
            addRsOuterWall( 1.75, 0.42, 0.22,  2.225, fy + 0.21, 4.59, rsUpperWallMat, 0, -0.12);
            addRsOuterWall(27.00, 3.30, 0.22,  0.00, wy, -4.59, rsUpperWallMat, 0,  0.12);
            addRsOuterWall( 0.22, 3.30, 8.96, -13.39, wy, 0.00, rsUpperWallMat,  0.12, 0);
            addRsOuterWall( 0.22, 3.30, 8.96,  13.39, wy, 0.00, rsUpperWallMat, -0.12, 0);
        });

        // Lantai keramik interior Lantai 1, 2, 3 + pelat lantai dengan LUBANG TANGGA U-TURN KIRI & KANAN (sisi selatan x: ±9.70..±13.28, z: 1.15..4.48)
        var rsLorongMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#cbd5e1', '#b8c4d4', '#94a3b8', 14, 2), roughness: 0.44 });
        var rsKosongMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#dbeafe', '#cbd5e1', '#94a3b8', 4, 2), roughness: 0.38 });
        var rsWcFloorMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#f1f5f9', '#e2e8f0', '#cbd5e1', 2, 3), roughness: 0.36 });
        var rsRoomBaseFloorMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.55 });

        function addRsFloorTiles(topY) {
            // Lorong abu-abu penuh (x: -13.28..13.28, z: -1.25..1.15)
            var lor = new THREE.Mesh(new THREE.BoxGeometry(26.56, 0.02, 2.40), rsLorongMat); lor.position.set(0, topY, -0.05);
            // Area Kosong biru muda (lobi depan, x: -3.20..3.20, z: 1.15..4.48)
            var kos = new THREE.Mesh(new THREE.BoxGeometry(6.40, 0.02, 3.33), rsKosongMat); kos.position.set(0, topY, 2.815);
            // Lantai lorong WC kiri & kanan keramik biasa bersih (x: ±13.28..±9.70, z: -4.48..-1.25)
            var wcFL = new THREE.Mesh(new THREE.BoxGeometry(3.58, 0.02, 3.23), rsWcFloorMat); wcFL.position.set(-11.49, topY, -2.865);
            var wcFR = new THREE.Mesh(new THREE.BoxGeometry(3.58, 0.02, 3.23), rsWcFloorMat); wcFR.position.set( 11.49, topY, -2.865);
            rsGrp.add(lor, kos, wcFL, wcFR);
        }
        // Lantai 1 dasar penuh (bawah ubin agar nol z-fighting)
        var rsF1Base = new THREE.Mesh(new THREE.BoxGeometry(26.56, 0.02, 8.96), rsRoomBaseFloorMat);
        rsF1Base.position.set(0, 0.415, 0); rsGrp.add(rsF1Base);
        addRsFloorTiles(0.435);

        // Pelat lantai 2 (y: 3.82..4.16) & lantai 3 (y: 7.46..7.80) berlubang presisi di shaft TANGGA (x: ±9.70..±13.28, z: 1.15..4.48)
        [3.99, 7.63].forEach(function(sy) {
            var topY = sy + 0.17 + 0.01;
            // Pelat utara + koridor penuh (x: -13.5..13.5, z: -4.70..1.15)
            var sNorth = new THREE.Mesh(new THREE.BoxGeometry(27.0, 0.34, 5.85), rsSlabMat); sNorth.position.set(0, sy, -1.775);
            // Pelat selatan tengah (kamar x.1, x.4 + kosong + kamar x.9, x.11: x: -9.70..9.70, z: 1.15..4.70)
            var sSouth = new THREE.Mesh(new THREE.BoxGeometry(19.4, 0.34, 3.55), rsSlabMat); sSouth.position.set(0, sy, 2.925);
            // Penutup tipis dinding luar di tepi shaft tangga agar tampak mulus dari luar gedung
            var rimF = new THREE.Mesh(new THREE.BoxGeometry(27.6, 0.34, 0.25), rsSlabMat); rimF.position.set(0, sy,  4.825);
            var rimB = new THREE.Mesh(new THREE.BoxGeometry(27.6, 0.34, 0.25), rsSlabMat); rimB.position.set(0, sy, -4.825);
            var rimL = new THREE.Mesh(new THREE.BoxGeometry(0.30, 0.34, 9.90), rsSlabMat); rimL.position.set(-13.65, sy, 0);
            var rimR = new THREE.Mesh(new THREE.BoxGeometry(0.30, 0.34, 9.90), rsSlabMat); rimR.position.set( 13.65, sy, 0);
            var sealFL = new THREE.Mesh(new THREE.BoxGeometry(3.80, 0.34, 0.22), rsSlabMat); sealFL.position.set(-11.60, sy, 4.59);
            var sealFR = new THREE.Mesh(new THREE.BoxGeometry(3.80, 0.34, 0.22), rsSlabMat); sealFR.position.set( 11.60, sy, 4.59);
            var sealSL = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.34, 3.55), rsSlabMat); sealSL.position.set(-13.39, sy, 2.925);
            var sealSR = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.34, 3.55), rsSlabMat); sealSR.position.set( 13.39, sy, 2.925);
            rsGrp.add(sNorth, sSouth, rimF, rimB, rimL, rimR, sealFL, sealFR, sealSL, sealSR);
            addRsFloorTiles(topY);
        });

        // TERAS DEPAN BERKERAMIK PUTIH MINIMALIS + ANAK TANGGA MENYAMBUNG DEPAN, KIRI & KANAN
        var rsWhiteCerMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#f8fafc', '#eef2f6', '#cbd5e1', 6, 3), roughness: 0.35 });
        var rsStepCerMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#f8fafc', '#eef2f6', '#cbd5e1', 6, 1), roughness: 0.35 });
        var rsUnitCerMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#f8fafc', '#eef2f6', '#cbd5e1', 6, 1), roughness: 0.35 });
        var rsTerrace = new THREE.Mesh(new THREE.BoxGeometry(8.4, 0.42, 4.30), rsPlinthMat);
        rsTerrace.position.set(0, 0.21, 6.85);
        var rsTerTop = new THREE.Mesh(new THREE.BoxGeometry(8.38, 0.02, 4.28), rsWhiteCerMat);
        rsTerTop.position.set(0, 0.43, 6.85);
        // Anak tangga keliling menyatu (depan + kiri + kanan) dengan keramik putih minimalis yang sama!
        var rsStep1 = new THREE.Mesh(new THREE.BoxGeometry(9.12, 0.28, 4.66), rsStepCerMat); rsStep1.position.set(0, 0.14, 7.03);
        var rsStep2 = new THREE.Mesh(new THREE.BoxGeometry(9.84, 0.14, 5.02), rsStepCerMat); rsStep2.position.set(0, 0.07, 7.21);
        rsGrp.add(rsTerrace, rsTerTop, rsStep1, rsStep2);

        // 2 Tiang kokoh kiri & kanan depan teras menyatu lurus dari Lantai 1 -> 2 -> 3 -> atap!
        [-3.96, 3.96].forEach(function(cx) {
            var col = new THREE.Mesh(new THREE.BoxGeometry(0.38, 10.68, 0.38), rsSlabMat);
            col.position.set(cx, 5.78, 8.76);
            var colBase = new THREE.Mesh(new THREE.BoxGeometry(0.48, 0.14, 0.48), rsPlinthMat);
            colBase.position.set(cx, 0.51, 8.76);
            var tieBeam = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.36, 4.30), rsSlabMat);
            tieBeam.position.set(cx, 11.24, 6.85);
            rsGrp.add(col, colBase, tieBeam);
        });
        // Balok depan kanopi atas + plafon & ATAP genteng coklat menutup rapat (tidak kosong lagi!)
        var frontTopBeam = new THREE.Mesh(new THREE.BoxGeometry(8.4, 0.36, 0.38), rsSlabMat);
        frontTopBeam.position.set(0, 11.24, 8.76);
        var porchCeiling = new THREE.Mesh(new THREE.BoxGeometry(8.56, 0.22, 4.42), rsSlabMat);
        porchCeiling.position.set(0, 11.33, 6.85);
        var pRoofGeo = new THREE.BoxGeometry(8.92, 0.14, 4.74);
        var porchRoof = new THREE.Mesh(pRoofGeo, rsRoofMat);
        porchRoof.position.set(0, 11.88, 6.96);
        porchRoof.rotation.x = Math.atan2(0.88, 4.55);
        var cheekShape = new THREE.Shape();
        cheekShape.moveTo(4.70, 11.38); cheekShape.lineTo(9.00, 11.38); cheekShape.lineTo(4.70, 12.26); cheekShape.closePath();
        var cheekMat = rsSlabMat.clone(); cheekMat.side = THREE.DoubleSide;
        var cheekGeo = new THREE.ShapeGeometry(cheekShape);
        var cheekL = new THREE.Mesh(cheekGeo, cheekMat); cheekL.position.x = -4.16; cheekL.rotation.y = -Math.PI / 2;
        var cheekR = new THREE.Mesh(cheekGeo, cheekMat); cheekR.position.x =  4.16; cheekR.rotation.y = -Math.PI / 2;
        rsGrp.add(frontTopBeam, porchCeiling, porchRoof, cheekL, cheekR);

        // Helper pagar besi hitam vertikal lurus (dipakai untuk teras unit lantai 1!)
        function addIronRailLine(x1, z1, x2, z2, yBase) {
            var len = Math.hypot(x2 - x1, z2 - z1);
            var ang = Math.atan2(x2 - x1, z2 - z1);
            var rg = new THREE.Group(); rg.position.set((x1 + x2) / 2, yBase, (z1 + z2) / 2); rg.rotation.y = ang;
            var topR = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.07, len), rsIronMat); topR.position.y = 0.96; rg.add(topR);
            var cnt = Math.max(2, Math.floor(len / 0.28));
            for (var ri = 0; ri <= cnt; ri++) {
                var bar = new THREE.Mesh(new THREE.BoxGeometry(0.035, 0.96, 0.035), rsIronMat);
                bar.position.set(0, 0.48, -len / 2 + (ri / cnt) * len); rg.add(bar);
            }
            rsGrp.add(rg);
        }

        // TERAS UNIT KIRI & KANAN LANTAI 1 (pintu & jendela depan + pagar besi sama seperti lantai 2!)
        [-1, 1].forEach(function(side) {
            var xMin = side < 0 ? -13.10 : 4.95;
            var xMax = side < 0 ? -4.95 : 13.10;
            var cx = (xMin + xMax) / 2;
            var tw = Math.abs(xMax - xMin);
            var uTer = new THREE.Mesh(new THREE.BoxGeometry(tw, 0.42, 1.65), rsPlinthMat); uTer.position.set(cx, 0.21, 5.525);
            var uTop = new THREE.Mesh(new THREE.BoxGeometry(tw - 0.04, 0.02, 1.61), rsUnitCerMat); uTop.position.set(cx, 0.43, 5.525);
            var uStep = new THREE.Mesh(new THREE.BoxGeometry(1.40, 0.21, 0.36), rsStepCerMat); uStep.position.set(side * 9.6, 0.105, 6.53);
            rsGrp.add(uTer, uTop, uStep);
            // Pagar besi depan (buka celah pintu di ±9.6) & pagar samping luar
            if (side < 0) {
                addIronRailLine(-13.06, 6.31, -10.30, 6.31, 0.42);
                addIronRailLine(-8.90, 6.31, -4.98, 6.31, 0.42);
                addIronRailLine(-13.06, 4.72, -13.06, 6.31, 0.42);
            } else {
                addIronRailLine(4.98, 6.31, 8.90, 6.31, 0.42);
                addIronRailLine(10.30, 6.31, 13.06, 6.31, 0.42);
                addIronRailLine(13.06, 4.72, 13.06, 6.31, 0.42);
            }
        });

        // Rak Sepatu Kayu Coklat Agak Tinggi di Kiri & Kanan Teras (menghadap ke samping, saling berhadapan!)
        var srWoodDark = new THREE.MeshStandardMaterial({ color: 0x5c3820, roughness: 0.72 });
        var srWoodShelf = new THREE.MeshStandardMaterial({ color: 0x7c4a21, roughness: 0.70 });
        var shoeCols = [0x1e293b, 0xef4444, 0x2563eb, 0xf8fafc, 0x16a34a, 0xd97706];
        function addShoeRack(rx, rz, rotY) {
            var rg = new THREE.Group(); rg.position.set(rx, 0.44, rz); rg.rotation.y = rotY || 0;
            var sideL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.92, 0.46), srWoodDark); sideL.position.set(-0.80, 0.96, 0);
            var sideR = sideL.clone(); sideR.position.x = 0.80;
            var backP = new THREE.Mesh(new THREE.BoxGeometry(1.68, 1.92, 0.06), srWoodDark); backP.position.set(0, 0.96, -0.20);
            var topP  = new THREE.Mesh(new THREE.BoxGeometry(1.72, 0.08, 0.50), srWoodDark); topP.position.set(0, 1.94, 0);
            rg.add(sideL, sideR, backP, topP);
            // 5 tingkat ambalan rak + pasangan sepatu kecil warna-warni
            for (var si = 0; si < 5; si++) {
                var sy = 0.14 + si * 0.36;
                var shelf = new THREE.Mesh(new THREE.BoxGeometry(1.56, 0.05, 0.42), srWoodShelf);
                shelf.position.set(0, sy, 0.01); rg.add(shelf);
                for (var sp = 0; sp < 4; sp++) {
                    var shX = -0.58 + sp * 0.38;
                    var sMat = new THREE.MeshStandardMaterial({ color: shoeCols[(si * 3 + sp) % shoeCols.length], roughness: 0.5 });
                    var shoeL = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.09, 0.24), sMat); shoeL.position.set(shX - 0.07, sy + 0.07, 0.05);
                    var shoeR = shoeL.clone(); shoeR.position.x = shX + 0.07;
                    rg.add(shoeL, shoeR);
                }
            }
            rsGrp.add(rg);
        }
        addShoeRack(-3.46, 6.60,  Math.PI / 2); // Menghadap kanan (+X), rapi di dalam tiang
        addShoeRack( 3.46, 6.60, -Math.PI / 2); // Menghadap kiri (-X), saling berhadapan!

        // Helper jendela berkusen putih + pembagi pane
        function addRusunWin(wx, wy, wz, ww, wh, rotY, panes) {
            var wg = new THREE.Group(); wg.position.set(wx, wy, wz); wg.rotation.y = rotY || 0;
            var outer = new THREE.Mesh(new THREE.BoxGeometry(ww + 0.16, wh + 0.16, 0.08), rsWinFrameMat);
            var glass = new THREE.Mesh(new THREE.BoxGeometry(ww, wh, 0.10), rsGlassMat);
            wg.add(outer, glass);
            var pCnt = panes || 2;
            for (var pi = 1; pi < pCnt; pi++) {
                var mul = new THREE.Mesh(new THREE.BoxGeometry(0.06, wh, 0.12), rsWinFrameMat);
                mul.position.x = -ww / 2 + (pi / pCnt) * ww; wg.add(mul);
            }
            var hBar = new THREE.Mesh(new THREE.BoxGeometry(ww, 0.06, 0.12), rsWinFrameMat);
            hBar.position.y = wh * 0.22; wg.add(hBar);
            rsGrp.add(wg);
        }

        // Helper balkon besi hitam vertikal
        function addRusunBalcony(bx, by, bz, bw, bd) {
            var bg = new THREE.Group(); bg.position.set(bx, by, bz);
            var floor = new THREE.Mesh(new THREE.BoxGeometry(bw, 0.22, bd), rsSlabMat); floor.position.y = -0.11;
            var railF = new THREE.Mesh(new THREE.BoxGeometry(bw, 0.07, 0.07), rsIronMat); railF.position.set(0, 0.96, bd / 2 - 0.04);
            var railL = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.07, bd), rsIronMat); railL.position.set(-bw / 2 + 0.04, 0.96, 0);
            var railR = railL.clone(); railR.position.x = bw / 2 - 0.04;
            bg.add(floor, railF, railL, railR);
            var bCnt = Math.max(4, Math.floor(bw / 0.28));
            for (var bi = 0; bi <= bCnt; bi++) {
                var bar = new THREE.Mesh(new THREE.BoxGeometry(0.035, 0.96, 0.035), rsIronMat);
                bar.position.set(-bw / 2 + 0.05 + (bi / bCnt) * (bw - 0.10), 0.48, bd / 2 - 0.04);
                bg.add(bar);
            }
            rsGrp.add(bg);
        }

        // Fasad DEPAN (z = +4.72) — Lantai 1: PINTU KACA LOBI OTOMATIS (BISA DIMASUKI!) + jendela & pintu unit kiri-kanan
        var lbyTopBar = new THREE.Mesh(new THREE.BoxGeometry(6.36, 0.08, 0.14), rsWinFrameMat); lbyTopBar.position.set(0, 3.42, 4.72);
        var lbySideL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 3.04, 0.14), rsWinFrameMat); lbySideL.position.set(-3.14, 1.94, 4.72);
        var lbySideR = lbySideL.clone(); lbySideR.position.x = 3.14;
        var lbyFixL = new THREE.Mesh(new THREE.BoxGeometry(1.54, 2.94, 0.08), rsGlassMat); lbyFixL.position.set(-2.32, 1.91, 4.72);
        var lbyFixR = new THREE.Mesh(new THREE.BoxGeometry(1.54, 2.94, 0.08), rsGlassMat); lbyFixR.position.set( 2.32, 1.91, 4.72);
        var dMulL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.98, 0.14), rsWinFrameMat); dMulL.position.set(-1.55, 1.92, 4.72);
        var dMulR = dMulL.clone(); dMulR.position.x = 1.55;
        var dTransom = new THREE.Mesh(new THREE.BoxGeometry(6.20, 0.07, 0.14), rsWinFrameMat); dTransom.position.set(0, 2.96, 4.72);
        var lbyTransGlass = new THREE.Mesh(new THREE.BoxGeometry(3.10, 0.42, 0.08), rsGlassMat); lbyTransGlass.position.set(0, 3.18, 4.72);
        rsGrp.add(lbyTopBar, lbySideL, lbySideR, lbyFixL, lbyFixR, dMulL, dMulR, dTransom, lbyTransGlass);

        // Sepasang daun pintu kaca geser otomatis + gagang tarik vertikal chrome
        var dHandleMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.22, metalness: 0.8 });
        function makeSlidingGlassLeaf(initX, handleSide) {
            var lg = new THREE.Group();
            lg.position.set(initX, 1.70, 4.65);
            var pane = new THREE.Mesh(new THREE.BoxGeometry(1.52, 2.50, 0.06), rsGlassMat);
            var fTop = new THREE.Mesh(new THREE.BoxGeometry(1.56, 0.06, 0.08), rsWinFrameMat); fTop.position.y = 1.25;
            var fBot = new THREE.Mesh(new THREE.BoxGeometry(1.56, 0.08, 0.08), rsWinFrameMat); fBot.position.y = -1.25;
            var fIn  = new THREE.Mesh(new THREE.BoxGeometry(0.06, 2.56, 0.08), rsWinFrameMat); fIn.position.x = handleSide * 0.76;
            var fOut = fIn.clone(); fOut.position.x = -handleSide * 0.76;
            var hdl  = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, 0.58, 8), dHandleMat);
            hdl.position.set(handleSide * 0.58, -0.10, 0.08);
            var hdlIn = hdl.clone(); hdlIn.position.z = -0.08;
            lg.add(pane, fTop, fBot, fIn, fOut, hdl, hdlIn);
            rsGrp.add(lg);
            return lg;
        }
        var rsDoorL = makeSlidingGlassLeaf(-0.77,  1);
        var rsDoorR = makeSlidingGlassLeaf( 0.77, -1);
        mRusunDoors = { left: rsDoorL, right: rsDoorR, openT: 0, worldX: rsX, worldZ: rsZ + 4.70 * rsSc };
        addRusunWin(-6.0, 2.06, 4.72, 3.8, 2.15, 0, 3);
        addRusunWin( 6.0, 2.06, 4.72, 3.8, 2.15, 0, 3);
        [-9.6, 9.6].forEach(function(dx) {
            var d1 = new THREE.Mesh(new THREE.BoxGeometry(1.05, 2.30, 0.09), rsDoorMat);
            d1.position.set(dx, 1.58, 4.72); rsGrp.add(d1);
        });
        addRusunWin(-11.4, 2.15, 4.72, 1.45, 1.45, 0, 2);
        addRusunWin( 11.4, 2.15, 4.72, 1.45, 1.45, 0, 2);

        // Lantai 2 (y = 4.16) & Lantai 3 (y = 7.80): Balkon kaca bening + PINTU GESER TENGAH BISA KELUAR KE TERAS!
        var rsClearGlassMat = new THREE.MeshStandardMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.22, roughness: 0.12, metalness: 0.2, depthWrite: false, side: THREE.DoubleSide });
        mRusunBalcDoors = [];
        [4.16, 7.80].forEach(function(fy, bi) {
            var vg = new THREE.Group(); vg.position.set(0, fy, 4.70);
            var vTop = new THREE.Mesh(new THREE.BoxGeometry(6.24, 0.10, 0.12), rsWinFrameMat); vTop.position.set(0, 2.88, 0);
            var vL = new THREE.Mesh(new THREE.BoxGeometry(0.10, 2.88, 0.12), rsWinFrameMat); vL.position.set(-3.07, 1.44, 0);
            var vR = vL.clone(); vR.position.x = 3.07;
            var vPostL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.88, 0.12), rsWinFrameMat); vPostL.position.set(-1.35, 1.44, 0);
            var vPostR = vPostL.clone(); vPostR.position.x = 1.35;
            // Kaca bening tetap di sisi kiri & kanan
            var vFixL = new THREE.Mesh(new THREE.PlaneGeometry(1.70, 2.44), rsClearGlassMat); vFixL.position.set(-2.21, 1.64, 0);
            var vFixR = new THREE.Mesh(new THREE.PlaneGeometry(1.70, 2.44), rsClearGlassMat); vFixR.position.set( 2.21, 1.64, 0);
            var vSillL = new THREE.Mesh(new THREE.BoxGeometry(1.72, 0.10, 0.12), rsWinFrameMat); vSillL.position.set(-2.21, 0.42, 0);
            var vSillR = vSillL.clone(); vSillR.position.x = 2.21;
            var vTransG = new THREE.Mesh(new THREE.PlaneGeometry(2.70, 0.62), rsClearGlassMat); vTransG.position.set(0, 2.54, 0);
            var vTransB = new THREE.Mesh(new THREE.BoxGeometry(2.74, 0.07, 0.12), rsWinFrameMat); vTransB.position.set(0, 2.22, 0);
            vg.add(vTop, vL, vR, vPostL, vPostR, vFixL, vFixR, vSillL, vSillR, vTransG, vTransB);
            rsGrp.add(vg);

            // Sepasang pintu kaca geser bening tengah untuk keluar ke teras L2 & L3
            function makeBalcLeaf(ix, hSide) {
                var bg = new THREE.Group(); bg.position.set(ix, fy + 1.11, 4.62);
                var bp = new THREE.Mesh(new THREE.PlaneGeometry(1.32, 2.18), rsClearGlassMat);
                var bt = new THREE.Mesh(new THREE.BoxGeometry(1.36, 0.06, 0.08), rsWinFrameMat); bt.position.y = 1.09;
                var bb = new THREE.Mesh(new THREE.BoxGeometry(1.36, 0.06, 0.08), rsWinFrameMat); bb.position.y = -1.09;
                var bi1 = new THREE.Mesh(new THREE.BoxGeometry(0.06, 2.22, 0.08), rsWinFrameMat); bi1.position.x = hSide * 0.66;
                var bo1 = bi1.clone(); bo1.position.x = -hSide * 0.66;
                var bh = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.02, 0.42, 8), dHandleMat);
                bh.position.set(hSide * 0.50, -0.06, 0.06);
                bg.add(bp, bt, bb, bi1, bo1, bh);
                rsGrp.add(bg);
                return bg;
            }
            mRusunBalcDoors.push({
                floor: bi + 2,
                left: makeBalcLeaf(-0.67, 1),
                right: makeBalcLeaf(0.67, -1),
                openT: 0,
                worldX: rsX,
                worldZ: rsZ + 4.70 * rsSc
            });
            addRusunBalcony(0, fy, 6.85, 8.40, 4.30);
            // 4 Unit balkon simetris kiri & kanan (digeser rapi di luar balkon tengah, nol tabrakan!)
            [-10.4, -6.1, 6.1, 10.4].forEach(function(ux, ui) {
                var doorX = ui < 2 ? ux - 0.90 : ux + 0.90;
                var winX  = ui < 2 ? ux + 0.55 : ux - 0.55;
                var uDoor = new THREE.Mesh(new THREE.BoxGeometry(0.92, 2.25, 0.09), rsDoorMat);
                uDoor.position.set(doorX, fy + 1.15, 4.72); rsGrp.add(uDoor);
                addRusunWin(winX, fy + 1.62, 4.72, 1.85, 1.50, 0, 3);
                addRusunBalcony(ux, fy, 5.25, 2.90, 1.06);
            });
            // Jendela tangga kanan ujung
            addRusunWin(12.2, fy + 2.0, 4.72, 1.1, 0.72, 0, 1);
            addRusunWin(12.2, fy + 0.9, 4.72, 1.1, 0.36, 0, 1);
        });
        // Jendela samping kiri-kanan & belakang agar rapi 360°
        [-13.52, 13.52].forEach(function(sx, si) {
            [2.1, 5.8, 9.4].forEach(function(wy) {
                addRusunWin(sx, wy, 0, 1.8, 1.2, si === 0 ? -Math.PI / 2 : Math.PI / 2, 2);
            });
        });
        [-8.5, 0, 8.5].forEach(function(bx) {
            [2.1, 5.8, 9.4].forEach(function(wy) {
                addRusunWin(bx, wy, -4.72, 2.8, 1.35, Math.PI, 3);
            });
        });

        // Atap perisai coklat tua panjang (BufferGeometry trapesium presisi)
        var roofGeo = new THREE.BufferGeometry();
        var rw = 14.3, rd = 5.3, ry0 = 11.78, ry1 = 15.1, rrx = 9.4;
        var rv = new Float32Array([
            -rw, ry0,  rd,   rw, ry0,  rd,   rrx, ry1, 0,  -rrx, ry1, 0,  // front
             rw, ry0, -rd,  -rw, ry0, -rd,  -rrx, ry1, 0,   rrx, ry1, 0,  // back
            -rw, ry0, -rd,  -rw, ry0,  rd,  -rrx, ry1, 0,                 // left hip
             rw, ry0,  rd,   rw, ry0, -rd,   rrx, ry1, 0                  // right hip
        ]);
        var ruv = new Float32Array([
            0,0, 1,0, 0.85,1, 0.15,1,
            0,0, 1,0, 0.85,1, 0.15,1,
            0,0, 1,0, 0.5,1,
            0,0, 1,0, 0.5,1
        ]);
        roofGeo.setAttribute('position', new THREE.BufferAttribute(rv, 3));
        roofGeo.setAttribute('uv', new THREE.BufferAttribute(ruv, 2));
        roofGeo.setIndex([0,1,2, 0,2,3, 4,5,6, 4,6,7, 8,9,10, 11,12,13]);
        roofGeo.computeVertexNormals();
        var rsRoof = new THREE.Mesh(roofGeo, rsRoofMat);
        var rsRidge = new THREE.Mesh(new THREE.BoxGeometry(rrx * 2 + 0.3, 0.22, 0.30), new THREE.MeshStandardMaterial({ color: 0x3b1e17, roughness: 0.7 }));
        rsRidge.position.set(0, ry1 + 0.05, 0);
        rsGrp.add(rsRoof, rsRidge);

        // ===== INTERIOR LENGKAP RUSUNAWA 3 LANTAI (KAMAR BERNOMOR, TANGGA KIRI-KANAN & 6 WC KIRI-KANAN) =====
        var rsSkirtMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.70 });
        var rsRoomDoorMat = new THREE.MeshStandardMaterial({ color: 0x5c3820, roughness: 0.56 });
        var rsRoomPanelMat = new THREE.MeshStandardMaterial({ color: 0x432818, roughness: 0.62 });
        var rsBrassMat = new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.28, metalness: 0.78 });
        var rsWcWallMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#e0f2fe', '#bae6fd', '#7dd3fc', 6, 3), roughness: 0.38 });
        var rsWcDoorMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.42, metalness: 0.16 });
        var rsWcFrameMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.48 });
        var rsStairMat = new THREE.MeshStandardMaterial({ color: 0xd1d5db, roughness: 0.72 });
        var rsStepNoseMat = new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.62 });
        var rsLedMat = new THREE.MeshBasicMaterial({ color: 0xfefce8 });
        var rsMatDoor = new THREE.MeshStandardMaterial({ color: 0x7c2d12, roughness: 0.92 });
        var rsBenchMat = new THREE.MeshStandardMaterial({ color: 0x92400e, roughness: 0.68 });
        var rsPotMat = new THREE.MeshStandardMaterial({ color: 0xc2410c, roughness: 0.75 });
        var rsLeafMat = new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.80, flatShading: true });

        function makeRoomNumTex(label) {
            var nc = document.createElement('canvas'); nc.width = 192; nc.height = 88;
            var nctx = nc.getContext('2d');
            nctx.fillStyle = '#0f172a'; nctx.fillRect(0, 0, 192, 88);
            nctx.strokeStyle = '#facc15'; nctx.lineWidth = 6; nctx.strokeRect(5, 5, 182, 78);
            nctx.fillStyle = '#f8fafc'; nctx.font = 'bold 52px sans-serif';
            nctx.textAlign = 'center'; nctx.textBaseline = 'middle';
            nctx.fillText(label, 96, 46);
            var nt = new THREE.CanvasTexture(nc); nt.encoding = THREE.sRGBEncoding;
            return nt;
        }
        var rsWcTexCache = {};
        function makeWcNumTex(label, bgHex) {
            var key = label + '|' + (bgHex || '#0369a1');
            if (rsWcTexCache[key]) return rsWcTexCache[key];
            var wc = document.createElement('canvas'); wc.width = 128; wc.height = 56;
            var wctx = wc.getContext('2d');
            wctx.fillStyle = bgHex || '#0369a1'; wctx.fillRect(0, 0, 128, 56);
            wctx.strokeStyle = '#e0f2fe'; wctx.lineWidth = 4; wctx.strokeRect(4, 4, 120, 48);
            wctx.fillStyle = '#ffffff'; wctx.font = 'bold 30px sans-serif';
            wctx.textAlign = 'center'; wctx.textBaseline = 'middle';
            wctx.fillText(label, 64, 29);
            var wt = new THREE.CanvasTexture(wc); wt.encoding = THREE.sRGBEncoding;
            rsWcTexCache[key] = wt;
            return wt;
        }
        function addInteriorSign(w, h, x, y, z, rotY, title, sub, bg, fg, bdr) {
            var sm = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ map: makeSignTexture(title, sub, bg, fg, bdr) }));
            sm.position.set(x, y, z); sm.rotation.y = rotY || 0;
            rsGrp.add(sm);
        }

        // Warna interior normal & realistis (kamar krem hangat, WC keramik putih-abu bersih, tangga beton abu-abu!)
        var rsRoomWallMat = new THREE.MeshStandardMaterial({ color: 0xfef3c7, roughness: 0.78 });
        var rsWcPinkWallMat = new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#f1f5f9', '#e2e8f0', '#cbd5e1', 3, 3), roughness: 0.38 });
        var rsWcPinkDoorMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.42, metalness: 0.14 });
        var rsStairPurpleMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.72 });
        var rsStairNoseMat = new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.60 });

        function addRsRoomDoor(rx, fy, rz, rotY, label) {
            var dg = new THREE.Group(); dg.position.set(rx, fy, rz); dg.rotation.y = rotY || 0;
            var dFrameTop = new THREE.Mesh(new THREE.BoxGeometry(1.06, 0.08, 0.10), rsWinFrameMat); dFrameTop.position.set(0, 2.18, 0);
            var dFrameL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.22, 0.10), rsWinFrameMat); dFrameL.position.set(-0.49, 1.11, 0);
            var dFrameR = dFrameL.clone(); dFrameR.position.x = 0.49;
            var dLeaf = new THREE.Mesh(new THREE.BoxGeometry(0.90, 2.14, 0.06), rsRoomDoorMat); dLeaf.position.set(0, 1.07, 0);
            var dPan1 = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.72, 0.02), rsRoomPanelMat); dPan1.position.set(0, 1.56, 0.035);
            var dPan2 = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.62, 0.02), rsRoomPanelMat); dPan2.position.set(0, 0.64, 0.035);
            var dKnob = new THREE.Mesh(new THREE.SphereGeometry(0.04, 8, 8), rsBrassMat); dKnob.position.set(0.34, 1.02, 0.06);
            var dLock = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.14, 0.02), rsBrassMat); dLock.position.set(0.34, 1.00, 0.04);
            var trFrame = new THREE.Mesh(new THREE.BoxGeometry(1.04, 0.34, 0.04), rsWinFrameMat); trFrame.position.set(0, 2.40, -0.01);
            var trGlass = new THREE.Mesh(new THREE.BoxGeometry(0.92, 0.28, 0.05), rsGlassMat); trGlass.position.set(0, 2.40, 0);
            var numPlaque = new THREE.Mesh(new THREE.PlaneGeometry(0.66, 0.28), new THREE.MeshBasicMaterial({ map: makeRoomNumTex(label) }));
            numPlaque.position.set(0, 2.74, 0.04);
            // Angkat keset di atas ubin lantai (y = 0.038, tinggi 0.016 -> bawah 0.030, atas 0.046) agar ZERO berkedip!
            var kMat = new THREE.Mesh(new THREE.BoxGeometry(0.76, 0.016, 0.42), rsMatDoor); kMat.position.set(0, 0.038, 0.34);
            dg.add(dFrameTop, dFrameL, dFrameR, dLeaf, dPan1, dPan2, dKnob, dLock, trFrame, trGlass, numPlaque, kMat);
            rsGrp.add(dg);
        }

        // 1 lampu hangat utama di tengah gedung Rusunawa (hemat beban GPU dibanding 3 PointLight terpisah!)
        var rsMainLight = new THREE.PointLight(0xfff7ed, 0.85, 42, 1.2);
        rsMainLight.position.set(0, 6.2, 0);
        rsGrp.add(rsMainLight);

        // Lampu LED plafon sepanjang lorong, WC, dan area kosong tiap lantai
        [0.44, 4.16, 7.80].forEach(function(fy, fi) {
            var flrNum = fi + 1;
            var ceilY = fi === 0 ? 3.80 : (fi === 1 ? 7.44 : 11.08);
            var wallH = fi === 0 ? 3.38 : 3.28;

            // Lampu LED sepanjang lorong abu-abu, area kosong & lorong WC kiri-kanan
            [-11.5, -7.2, -3.6, 0, 3.6, 7.2, 11.5].forEach(function(lx) {
                var led = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.05, 0.28), rsLedMat);
                led.position.set(lx, ceilY - 0.025, -0.05); rsGrp.add(led);
            });
            [-11.49, 11.49].forEach(function(wcx) {
                var wLed = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.05, 1.40), rsLedMat);
                wLed.position.set(wcx, ceilY - 0.025, -2.85); rsGrp.add(wLed);
            });
            var kLed = new THREE.Mesh(new THREE.BoxGeometry(1.40, 0.05, 0.36), rsLedMat);
            kLed.position.set(0, ceilY - 0.025, 2.85); rsGrp.add(kLed);

            // === SISI UTARA (z = -1.25): 6 KAMAR (x.10, x.8, x.7, x.6, x.5, x.2 — x.10 di sebelah KIRI dari luar!) ===
            var nWall = new THREE.Mesh(new THREE.BoxGeometry(19.40, wallH, 0.16), rsRoomWallMat);
            nWall.position.set(0, fy + wallH / 2, -1.33);
            var nSkirt = new THREE.Mesh(new THREE.BoxGeometry(19.40, 0.14, 0.18), rsSkirtMat);
            nSkirt.position.set(0, fy + 0.07, -1.33);
            rsGrp.add(nWall, nSkirt);
            var northNums = ['10', '8', '7', '6', '5', '2'];
            for (var ni = 0; ni < 6; ni++) {
                var nX = -9.70 + (ni + 0.5) * (19.40 / 6);
                addRsRoomDoor(nX, fy, -1.23, 0, flrNum + '.' + northNums[ni]);
                // Garis pemisah antar unit kamar agar tampak jelas batasnya
                if (ni > 0) {
                    var nDiv = new THREE.Mesh(new THREE.BoxGeometry(0.08, wallH, 0.06), rsWinFrameMat);
                    nDiv.position.set(-9.70 + ni * (19.40 / 6), fy + wallH / 2, -1.23);
                    rsGrp.add(nDiv);
                }
            }

            // Papan identitas lantai di dinding utara atas tengah
            var flrSub = flrNum < 3 ? '← WC (1–8) & Tangga  |  WC (1–8) & Tangga →' : '← WC (1–8) & Turun  |  WC (1–8) & Turun →';
            addInteriorSign(4.2, 0.34, 0, fy + 3.06, -1.20, 0, 'LANTAI ' + flrNum + ' • RUSUNAWA', flrSub, '#0f172a', '#f8fafc', '#facc15');

            // === SISI UTARA POJOK KIRI & KANAN: RUANG WC WALK-IN (8 PINTU: 1,3,5,7 kiri | 2,4,6,8 kanan) ===
            [-1, 1].forEach(function(side) {
                var blkCX = side < 0 ? -11.49 : 11.49;
                var blkX0 = side < 0 ? -13.28 : 9.70;
                var blkX1 = side < 0 ? -9.70  : 13.28;
                // Dinding sekat samping kiri/kanan ruang WC menghadap kamar x.2 / x.10
                var sepX = side < 0 ? -9.70 : 9.70;
                var sepWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, wallH, 3.23), rsWcPinkWallMat);
                sepWall.position.set(sepX, fy + wallH / 2, -2.865);
                rsGrp.add(sepWall);
                // Dinding penutup depan di kiri & kanan pintu masuk lorong WC (bukaan tengah 1.68m!)
                var hdrL = new THREE.Mesh(new THREE.BoxGeometry(0.95, wallH, 0.16), rsWcPinkWallMat);
                hdrL.position.set(blkX0 + 0.475, fy + wallH / 2, -1.33);
                var hdrR = new THREE.Mesh(new THREE.BoxGeometry(0.95, wallH, 0.16), rsWcPinkWallMat);
                hdrR.position.set(blkX1 - 0.475, fy + wallH / 2, -1.33);
                var hdrTop = new THREE.Mesh(new THREE.BoxGeometry(1.68, wallH - 2.38, 0.16), rsWcPinkWallMat);
                hdrTop.position.set(blkCX, fy + 2.38 + (wallH - 2.38) / 2, -1.33);
                var wcSign = new THREE.Mesh(new THREE.PlaneGeometry(1.64, 0.38), new THREE.MeshBasicMaterial({ map: makeSignTexture('WC 1 – 8', 'Lt. ' + flrNum + (side < 0 ? ' Kiri' : ' Kanan'), '#334155', '#ffffff', '#cbd5e1') }));
                wcSign.position.set(blkCX, fy + 2.74, -1.23);
                rsGrp.add(hdrL, hdrR, hdrTop, wcSign);

                // 2 Baris pintu WC saling berhadapan: kiri (1, 3, 5, 7) & kanan (2, 4, 6, 8)
                var oddNums  = ['1', '3', '5', '7'];
                var evenNums = ['2', '4', '6', '8'];
                var stallLen = 3.23 / 4;
                for (var wi = 0; wi < 4; wi++) {
                    var wz = -4.48 + (wi + 0.5) * stallLen;
                    // Kiri (x = blkCX - 0.84, hadap Timur +X) & Kanan (x = blkCX + 0.84, hadap Barat -X)
                    [[blkCX - 0.84, Math.PI / 2, oddNums[wi]], [blkCX + 0.84, -Math.PI / 2, evenNums[wi]]].forEach(function(cfg) {
                        var wx = cfg[0], wRot = cfg[1], wNum = cfg[2];
                        var wg = new THREE.Group(); wg.position.set(wx, fy, wz); wg.rotation.y = wRot;
                        var backW = new THREE.Mesh(new THREE.BoxGeometry(stallLen, wallH, 0.08), rsWcPinkWallMat); backW.position.set(0, wallH / 2, -0.06);
                        var dFrmT = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.06, 0.07), rsWcFrameMat); dFrmT.position.set(0, 2.02, 0.01);
                        var dFrmL = new THREE.Mesh(new THREE.BoxGeometry(0.05, 2.04, 0.07), rsWcFrameMat); dFrmL.position.set(-0.32, 1.02, 0.01);
                        var dFrmR = dFrmL.clone(); dFrmR.position.x = 0.32;
                        var wLeaf = new THREE.Mesh(new THREE.BoxGeometry(0.60, 1.98, 0.04), rsWcPinkDoorMat); wLeaf.position.set(0, 1.00, 0);
                        var wLatch = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.04, 0.04), dHandleMat); wLatch.position.set(0.20, 1.00, 0.03);
                        var wPlq = new THREE.Mesh(new THREE.PlaneGeometry(0.32, 0.16), new THREE.MeshBasicMaterial({ map: makeWcNumTex(wNum, '#334155') }));
                        wPlq.position.set(0, 2.20, 0.04);
                        wg.add(backW, dFrmT, dFrmL, dFrmR, wLeaf, wLatch, wPlq);
                        rsGrp.add(wg);
                    });
                }
            });

            // === SISI SELATAN (z = +1.15): TANGGA KIRI | x.11 | x.9 | KOSONG | x.4 | x.1 | TANGGA KANAN ===
            // Dinding 2 kamar kiri (x: -9.70..-3.20) & 2 kamar kanan (x: 3.20..9.70), pintu menghadap Utara (-Z)!
            [-6.45, 6.45].forEach(function(cx, ci) {
                var sSkirt = new THREE.Mesh(new THREE.BoxGeometry(6.50, 0.14, 0.18), rsSkirtMat);
                sSkirt.position.set(cx, fy + 0.07, 1.23);
                if (fi === 2 && ci === 0) {
                    // Lantai 3 kiri: buka pintu nyata untuk KAMAR 3.11 di x: -7.82..-6.88 (kanan atas denah kamar!)
                    var w311L = new THREE.Mesh(new THREE.BoxGeometry(1.88, wallH, 0.16), rsRoomWallMat);
                    w311L.position.set(-8.76, fy + wallH / 2, 1.23);
                    var w311R = new THREE.Mesh(new THREE.BoxGeometry(0.43, wallH, 0.16), rsRoomWallMat);
                    w311R.position.set(-6.665, fy + wallH / 2, 1.23);
                    var w311Top = new THREE.Mesh(new THREE.BoxGeometry(0.94, wallH - 2.18, 0.16), rsRoomWallMat);
                    w311Top.position.set(-7.35, fy + 2.18 + (wallH - 2.18) / 2, 1.23);
                    var w39 = new THREE.Mesh(new THREE.BoxGeometry(3.25, wallH, 0.16), rsRoomWallMat);
                    w39.position.set(-4.825, fy + wallH / 2, 1.23);
                    // Potong lis bawah (skirting) tepat di bukaan pintu 3.11 agar ZERO berkedip!
                    var skL = new THREE.Mesh(new THREE.BoxGeometry(1.88, 0.14, 0.18), rsSkirtMat); skL.position.set(-8.76, fy + 0.07, 1.23);
                    var skR = new THREE.Mesh(new THREE.BoxGeometry(3.68, 0.14, 0.18), rsSkirtMat); skR.position.set(-5.04, fy + 0.07, 1.23);
                    rsGrp.add(w311L, w311R, w311Top, w39, skL, skR);
                } else {
                    var sWall = new THREE.Mesh(new THREE.BoxGeometry(6.50, wallH, 0.16), rsRoomWallMat);
                    sWall.position.set(cx, fy + wallH / 2, 1.23);
                    rsGrp.add(sWall, sSkirt);
                }
                var sDiv = new THREE.Mesh(new THREE.BoxGeometry(0.08, wallH, 0.06), rsWinFrameMat);
                sDiv.position.set(cx, fy + wallH / 2, 1.13);
                // Dinding samping penutup menuju area Kosong tengah (x = ±3.20) & menuju tangga (x = ±9.70)
                var sideIn = new THREE.Mesh(new THREE.BoxGeometry(0.16, wallH, 3.33), rsRoomWallMat);
                sideIn.position.set(ci === 0 ? -3.20 : 3.20, fy + wallH / 2, 2.815);
                var sideOut = new THREE.Mesh(new THREE.BoxGeometry(0.16, wallH, 3.33), rsRoomWallMat);
                sideOut.position.set(ci === 0 ? -9.70 : 9.70, fy + wallH / 2, 2.815);
                rsGrp.add(sDiv, sideIn, sideOut);
            });
            if (fi === 2) {
                // === INTERIOR KAMAR 3.11 (WARNA REALISTIS: KASUR MERAH GELAP & NAVY, 3 LEMARI 1-PINTU COKLAT TUA, MEJA KAYU COKLAT, KURSI PLASTIK HIJAU, JENDELA TRANSPARAN) ===
                var r311Plq = new THREE.Mesh(new THREE.PlaneGeometry(0.66, 0.28), new THREE.MeshBasicMaterial({ map: makeRoomNumTex('3.11') }));
                r311Plq.position.set(-7.35, fy + 2.74, 1.13); r311Plq.rotation.y = Math.PI;
                var r311TrF = new THREE.Mesh(new THREE.BoxGeometry(0.98, 0.30, 0.06), rsWinFrameMat); r311TrF.position.set(-7.35, fy + 2.40, 1.16);
                var r311TrG = new THREE.Mesh(new THREE.BoxGeometry(0.88, 0.24, 0.07), rsGlassMat); r311TrG.position.set(-7.35, fy + 2.40, 1.16);
                var r311FrmL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.20, 0.20), rsWinFrameMat); r311FrmL.position.set(-7.82, fy + 1.10, 1.23);
                var r311FrmR = r311FrmL.clone(); r311FrmR.position.x = -6.88;
                var r311FrmT = new THREE.Mesh(new THREE.BoxGeometry(1.02, 0.08, 0.20), rsWinFrameMat); r311FrmT.position.set(-7.35, fy + 2.18, 1.23);
                var r311Mat = new THREE.Mesh(new THREE.BoxGeometry(0.76, 0.016, 0.42), rsMatDoor); r311Mat.position.set(-7.35, fy + 0.038, 0.78);
                // Dinding pemisah kamar 3.11 <-> 3.9 di dalam
                var r311Div = new THREE.Mesh(new THREE.BoxGeometry(0.14, wallH, 3.30), rsIntWallMat);
                r311Div.position.set(-6.45, fy + wallH / 2, 2.83);
                // Lantai keramik bersih di dalam kamar 3.11 (nol z-fighting!)
                var r311Floor = new THREE.Mesh(new THREE.BoxGeometry(3.08, 0.02, 3.16), new THREE.MeshStandardMaterial({ map: makeCeramicTileTex('#e2e8f0', '#cbd5e1', '#94a3b8', 4, 4), roughness: 0.46 }));
                r311Floor.position.set(-8.075, fy + 0.018, 2.90);
                var r311Led = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.04, 0.28), rsLedMat);
                r311Led.position.set(-8.075, ceilY - 0.025, 2.85);
                rsGrp.add(r311Plq, r311TrF, r311TrG, r311FrmL, r311FrmR, r311FrmT, r311Mat, r311Div, r311Floor, r311Led);

                // Pintu berengsel kamar 3.11 (engsel di kanan x = -6.88, ayun membuka ke dalam!)
                var dPivot = new THREE.Group();
                dPivot.position.set(-6.88, fy + 0.02, 1.23);
                var rLeaf = new THREE.Mesh(new THREE.BoxGeometry(0.86, 2.10, 0.06), rsRoomDoorMat); rLeaf.position.set(-0.47, 1.07, 0);
                var rPan1 = new THREE.Mesh(new THREE.BoxGeometry(0.60, 0.68, 0.08), rsRoomPanelMat); rPan1.position.set(-0.47, 1.54, 0);
                var rPan2 = new THREE.Mesh(new THREE.BoxGeometry(0.60, 0.58, 0.08), rsRoomPanelMat); rPan2.position.set(-0.47, 0.64, 0);
                var rKnobOut = new THREE.Mesh(new THREE.SphereGeometry(0.04, 8, 8), rsBrassMat); rKnobOut.position.set(-0.78, 1.02, -0.06);
                var rKnobIn  = rKnobOut.clone(); rKnobIn.position.z = 0.06;
                dPivot.add(rLeaf, rPan1, rPan2, rKnobOut, rKnobIn);
                rsGrp.add(dPivot);
                mRoom311Door = { pivot: dPivot, openT: 0, worldX: rsX - 7.35 * rsSc, worldY: fy + 2.0, worldZ: rsZ + 1.23 * rsSc };

                // Material furnitur kamar 3.11 realistis
                var fBedMaroonMat = new THREE.MeshStandardMaterial({ color: 0x7f1d1d, roughness: 0.86 }); // Kasur merah gelap
                var fBedNavyMat   = new THREE.MeshStandardMaterial({ color: 0x172554, roughness: 0.86 }); // Kasur navy
                var fPillowMat    = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.90 }); // Bantal putih
                var fWoodDeskMat  = new THREE.MeshStandardMaterial({ color: 0x854d27, roughness: 0.62 }); // Meja belajar coklat kayu
                var fMedDeskMat   = new THREE.MeshStandardMaterial({ color: 0x6b3f20, roughness: 0.60 }); // Meja medium dekat pintu coklat
                var fDeskLegMat   = new THREE.MeshStandardMaterial({ color: 0x4a2c18, roughness: 0.68 });
                var fWardrobeMat  = new THREE.MeshStandardMaterial({ color: 0x4a2c18, roughness: 0.72 }); // Lemari coklat tua polos kayu
                var fWardDoorMat  = new THREE.MeshStandardMaterial({ color: 0x3b2212, roughness: 0.74 });
                var fChairGreenMat = new THREE.MeshStandardMaterial({ color: 0x1aa187, roughness: 0.36, metalness: 0.04 }); // Kursi plastik hijau
                var fClearWinMat  = new THREE.MeshStandardMaterial({ color: 0xe0f2fe, transparent: true, opacity: 0.20, roughness: 0.10, depthWrite: false, side: THREE.DoubleSide });
                var r311Fy = fy + 0.028; // Duduk rapi di atas ubin kamar 3.11

                function addR311Mattress(mx, mz, mw, md, pillowSide, bedMat) {
                    var mg = new THREE.Group(); mg.position.set(mx, r311Fy, mz);
                    var base = new THREE.Mesh(new THREE.BoxGeometry(mw, 0.18, md), bedMat); base.position.y = 0.09;
                    var pW = (pillowSide === 'left' || pillowSide === 'right') ? 0.34 : mw * 0.78;
                    var pD = (pillowSide === 'left' || pillowSide === 'right') ? md * 0.78 : 0.34;
                    var pil = new THREE.Mesh(new THREE.BoxGeometry(pW, 0.10, pD), fPillowMat);
                    pil.position.set(
                        pillowSide === 'left' ? -mw / 2 + 0.22 : (pillowSide === 'right' ? mw / 2 - 0.22 : 0),
                        0.23,
                        pillowSide === 'bottom' ? md / 2 - 0.22 : (pillowSide === 'top' ? -md / 2 + 0.22 : 0)
                    );
                    mg.add(base, pil); rsGrp.add(mg);
                }
                function addR311Wardrobe(wx, wz, ww, wd, wh, faceDir) {
                    // Lemari 1 PINTU coklat tua polos kayu!
                    var wg = new THREE.Group(); wg.position.set(wx, r311Fy, wz);
                    var body = new THREE.Mesh(new THREE.BoxGeometry(ww, wh, wd), fWardrobeMat); body.position.y = wh / 2;
                    var fOff = faceDir > 0 ? ww / 2 + 0.012 : -ww / 2 - 0.012;
                    var door = new THREE.Mesh(new THREE.BoxGeometry(0.02, wh - 0.10, wd - 0.08), fWardDoorMat);
                    door.position.set(fOff, wh / 2, 0);
                    var hdl = new THREE.Mesh(new THREE.BoxGeometry(0.03, 0.16, 0.024), rsBrassMat);
                    hdl.position.set(fOff + faceDir * 0.02, wh * 0.50, wd * 0.32);
                    wg.add(body, door, hdl); rsGrp.add(wg);
                }
                function addR311Table(tx, tz, tw, td, th, topMat) {
                    var tg = new THREE.Group(); tg.position.set(tx, r311Fy, tz);
                    var top = new THREE.Mesh(new THREE.BoxGeometry(tw, 0.05, td), topMat); top.position.y = th - 0.025;
                    [[-1,-1],[1,-1],[-1,1],[1,1]].forEach(function(c) {
                        var lg = new THREE.Mesh(new THREE.BoxGeometry(0.045, th - 0.05, 0.045), fDeskLegMat);
                        lg.position.set(c[0] * (tw / 2 - 0.04), (th - 0.05) / 2, c[1] * (td / 2 - 0.04));
                        tg.add(lg);
                    });
                    tg.add(top); rsGrp.add(tg);
                }
                function addPlasticChair(cx, cz, rotY) {
                    // Kursi plastik hijau klasik menyatu rapi (tanpa bagian terputus!)
                    var cg = new THREE.Group(); cg.position.set(cx, r311Fy, cz); cg.rotation.y = rotY || 0;
                    // Dudukan menyatu (skirt persegi membulat di bawah + permukaan duduk bulat di atas)
                    var apron = new THREE.Mesh(new THREE.BoxGeometry(0.37, 0.045, 0.37), fChairGreenMat);
                    apron.position.y = 0.415;
                    var seat = new THREE.Mesh(new THREE.CylinderGeometry(0.205, 0.20, 0.032, 16), fChairGreenMat);
                    seat.position.y = 0.442;
                    cg.add(apron, seat);
                    // 4 kaki menyambung tepat di bawah sudut dudukan, melebar halus ke lantai (bawah keluar, atas masuk!)
                    [[-1,-1],[1,-1],[-1,1],[1,1]].forEach(function(p) {
                        var leg = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.018, 0.44, 10), fChairGreenMat);
                        leg.position.set(p[0] * 0.155, 0.215, p[1] * 0.155);
                        leg.rotation.z =  p[0] * 0.10;
                        leg.rotation.x = -p[1] * 0.10;
                        cg.add(leg);
                        var joint = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.05, 0.06), fChairGreenMat);
                        joint.position.set(p[0] * 0.14, 0.395, p[1] * 0.14);
                        cg.add(joint);
                    });
                    // Sandaran melengkung di sisi belakang (-Z) menempel mulus pada dudukan
                    var backGrp = new THREE.Group();
                    backGrp.position.set(0, 0.42, -0.155);
                    backGrp.rotation.x = -0.12;
                    var postL = new THREE.Mesh(new THREE.CylinderGeometry(0.021, 0.023, 0.35, 10), fChairGreenMat); postL.position.set(-0.155, 0.175, 0);
                    var postR = postL.clone(); postR.position.x = 0.155;
                    var arch  = new THREE.Mesh(new THREE.TorusGeometry(0.155, 0.021, 10, 18, Math.PI), fChairGreenMat);
                    arch.position.set(0, 0.34, 0);
                    var bBase = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.04, 0.042), fChairGreenMat);
                    bBase.position.set(0, 0.015, 0);
                    backGrp.add(postL, postR, arch, bBase);
                    [-0.045, 0, 0.045].forEach(function(sx) {
                        var slat = new THREE.Mesh(new THREE.BoxGeometry(0.024, 0.48, 0.018), fChairGreenMat);
                        slat.position.set(sx, 0.245, 0); backGrp.add(slat);
                    });
                    cg.add(backGrp);
                    rsGrp.add(cg);
                }

                // 1. Kasur lantai atas-kiri (merah gelap, horizontal, bantal di kiri)
                addR311Mattress(-8.74, 1.76, 1.66, 0.84, 'left', fBedMaroonMat);
                // 2. Meja belajar pendek kayu coklat (kiri di bawah kasur atas)
                addR311Table(-9.22, 2.46, 0.64, 0.44, 0.34, fWoodDeskMat);
                // 3. Lemari 1 pintu coklat tua (tengah-kiri, diberi jarak rapi dari lemari bawah-kiri!)
                addR311Wardrobe(-9.31, 3.04, 0.50, 0.58, 1.66, 1);
                // 4. Lemari 1 pintu coklat tua (bawah-kiri, ada jarak ~0.36m dari lemari atas!)
                addR311Wardrobe(-9.31, 4.02, 0.50, 0.58, 1.66, 1);
                // 5. Kursi plastik hijau klasik tepat di bawah jendela agak ke kanan, menghadap depan nyandar dinding
                addPlasticChair(-8.36, 4.16, Math.PI);
                // 6. Meja belajar pendek kayu coklat (bawah tengah-kanan)
                addR311Table(-7.82, 3.80, 0.54, 0.46, 0.34, fWoodDeskMat);
                // 7. Kasur lantai bawah-kanan (navy, vertikal, bantal di bawah)
                addR311Mattress(-6.98, 3.60, 0.82, 1.56, 'bottom', fBedNavyMat);
                // 8. Lemari 1 pintu coklat tua (tengah-kanan, hadap kiri)
                addR311Wardrobe(-6.80, 2.48, 0.50, 0.58, 1.62, -1);
                // 9. Meja tinggi medium coklat dekat pintu (kanan-atas di bawah ayunan pintu)
                addR311Table(-6.82, 1.86, 0.52, 0.50, 0.74, fMedDeskMat);
                // 10. Jendela kaca TRANSPARAN tembus pandang keluar & pintu balkon coklat di dinding selatan
                var rWinTop = new THREE.Mesh(new THREE.BoxGeometry(1.04, 0.08, 0.14), rsWinFrameMat); rWinTop.position.set(-8.40, fy + 2.12, 4.55);
                var rWinBot = rWinTop.clone(); rWinBot.position.y = fy + 0.84;
                var rWinL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.36, 0.14), rsWinFrameMat); rWinL.position.set(-8.90, fy + 1.48, 4.55);
                var rWinR = rWinL.clone(); rWinR.position.x = -7.90;
                var rWinG = new THREE.Mesh(new THREE.PlaneGeometry(0.96, 1.24), fClearWinMat); rWinG.position.set(-8.40, fy + 1.48, 4.55);
                var rWinMul = new THREE.Mesh(new THREE.BoxGeometry(0.04, 1.24, 0.08), rsWinFrameMat); rWinMul.position.set(-8.40, fy + 1.48, 4.55);
                var rBalD = new THREE.Mesh(new THREE.BoxGeometry(0.74, 2.02, 0.06), rsRoomDoorMat); rBalD.position.set(-7.50, r311Fy + 1.01, 4.44);
                var rBalH = new THREE.Mesh(new THREE.SphereGeometry(0.035, 8, 8), rsBrassMat); rBalH.position.set(-7.76, r311Fy + 0.98, 4.38);
                rsGrp.add(rWinTop, rWinBot, rWinL, rWinR, rWinG, rWinMul, rBalD, rBalH);
            } else {
                addRsRoomDoor(-8.075, fy, 1.13, Math.PI, flrNum + '.11');
            }
            addRsRoomDoor(-4.825, fy, 1.13, Math.PI, flrNum + '.9');
            addRsRoomDoor( 4.825, fy, 1.13, Math.PI, flrNum + '.4');
            addRsRoomDoor( 8.075, fy, 1.13, Math.PI, flrNum + '.1');

            // Tanda arah & pengaman TANGGA U-TURN KIRI & KANAN (x: ±9.70..±13.28, z: +1.15..+4.48)
            [-1, 1].forEach(function(side) {
                var outLaneX = side * 12.40;
                var inLaneX  = side * 10.56;
                var stHead = new THREE.Mesh(new THREE.BoxGeometry(3.58, 0.48, 0.14), rsIntWallMat);
                stHead.position.set(side * 11.49, fy + wallH - 0.24, 1.22);
                rsGrp.add(stHead);
                if (fi === 0) {
                    // Lantai 1: jalur LUAR terbuka naik ke L2; jalur DALAM tertutup rapi (kolong bawah tangga!)
                    var underW = new THREE.Mesh(new THREE.BoxGeometry(1.76, wallH - 0.48, 0.16), rsIntWallMat);
                    underW.position.set(inLaneX, fy + (wallH - 0.48) / 2, 1.23);
                    var gDoor = new THREE.Mesh(new THREE.BoxGeometry(0.76, 1.60, 0.05), rsWcFrameMat);
                    gDoor.position.set(inLaneX, fy + 0.80, 1.13);
                    var gLbl = new THREE.Mesh(new THREE.PlaneGeometry(0.62, 0.20), new THREE.MeshBasicMaterial({ map: makeWcNumTex('GUDANG', '#334155') }));
                    gLbl.position.set(inLaneX, fy + 1.72, 1.12);
                    rsGrp.add(underW, gDoor, gLbl);
                    addInteriorSign(1.52, 0.34, outLaneX, fy + 2.86, 1.12, Math.PI, '↑ NAIK LT. 2', 'Tangga ' + (side < 0 ? 'Kiri' : 'Kanan'), '#1e293b', '#ffffff', '#cbd5e1');
                } else if (fi === 1) {
                    // Lantai 2: jalur LUAR naik ke L3, jalur DALAM turun ke L1!
                    addInteriorSign(1.48, 0.34, outLaneX, fy + 2.86, 1.12, Math.PI, '↑ NAIK LT. 3', 'Tangga ' + (side < 0 ? 'Kiri' : 'Kanan'), '#1e293b', '#ffffff', '#cbd5e1');
                    addInteriorSign(1.48, 0.34, inLaneX,  fy + 2.86, 1.12, Math.PI, '↓ TURUN LT. 1', 'Ke Lobi Bawah', '#7c2d12', '#fef3c7', '#fbbf24');
                } else {
                    // Lantai 3: jalur LUAR ditutup pagar besi (tidak ada L4), jalur DALAM turun ke L2!
                    addIronRailLine(side * 11.55, 1.20, side * 13.24, 1.20, fy);
                    addInteriorSign(1.48, 0.34, inLaneX, fy + 2.86, 1.12, Math.PI, '↓ TURUN LT. 2', 'Tangga ' + (side < 0 ? 'Kiri' : 'Kanan'), '#7c2d12', '#fef3c7', '#fbbf24');
                }
            });

            // Bangku & pot tanaman di pinggir area KOSONG (x = ±2.55, z = 3.80, pintu tengah ±1.55 lega!)
            [-2.55, 2.55].forEach(function(bx) {
                var bench = new THREE.Group(); bench.position.set(bx, fy, 3.82);
                var seat = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.08, 0.42), rsBenchMat); seat.position.y = 0.46;
                var legL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.44, 0.34), rsIronMat); legL.position.set(-0.34, 0.22, 0);
                var legR = legL.clone(); legR.position.x = 0.34;
                bench.add(seat, legL, legR);
                var pot = new THREE.Group(); pot.position.set(bx, fy, 2.05);
                var vase = new THREE.Mesh(new THREE.CylinderGeometry(0.20, 0.14, 0.38, 8), rsPotMat); vase.position.y = 0.19;
                var bush = new THREE.Mesh(new THREE.DodecahedronGeometry(0.24, 0), rsLeafMat); bush.position.y = 0.54;
                pot.add(vase, bush);
                rsGrp.add(bench, pot);
            });
        });

        // TANGGA U-TURN (DOG-LEG) KIRI & KANAN (2 lantai per sisi: L1->L2 dan L2->L3, masing-masing 2x8 anak tangga + bordes tengah!)
        function addRusunUStair(side, yBot, yTop) {
            var yMid = (yBot + yTop) / 2;
            var steps = 8;
            var zStart = 1.15, zLand = 3.45, runLen = zLand - zStart;
            var dz = runLen / steps, dy = (yMid - yBot) / steps;
            var outX = side * 12.41; // Jalur luar: NAIK dari lorong -> bordes selatan
            var inX  = side * 10.57; // Jalur dalam: NAIK dari bordes selatan -> lantai atas

            // Flight bawah (jalur luar)
            for (var si = 0; si < steps; si++) {
                var s1 = new THREE.Mesh(new THREE.BoxGeometry(1.70, dy, dz + 0.02), rsStairPurpleMat);
                s1.position.set(outX, yBot + (si + 0.5) * dy, zStart + (si + 0.5) * dz);
                var n1 = new THREE.Mesh(new THREE.BoxGeometry(1.70, 0.03, 0.05), rsStairNoseMat);
                n1.position.set(outX, yBot + (si + 1) * dy + 0.005, zStart + si * dz + 0.03);
                rsGrp.add(s1, n1);
            }
            // Bordes tengah datar (z: 3.45..4.48, lebar penuh 3.58m)
            var hLand = new THREE.Mesh(new THREE.BoxGeometry(3.56, 0.16, 1.03), rsStairPurpleMat);
            hLand.position.set(side * 11.49, yMid - 0.08, 3.965);
            rsGrp.add(hLand);
            // Flight atas (jalur dalam)
            for (var sj = 0; sj < steps; sj++) {
                var s2 = new THREE.Mesh(new THREE.BoxGeometry(1.70, dy, dz + 0.02), rsStairPurpleMat);
                s2.position.set(inX, yMid + (sj + 0.5) * dy, zLand - (sj + 0.5) * dz);
                var n2 = new THREE.Mesh(new THREE.BoxGeometry(1.70, 0.03, 0.05), rsStairNoseMat);
                n2.position.set(inX, yMid + (sj + 1) * dy + 0.005, zLand - sj * dz - 0.03);
                rsGrp.add(s2, n2);
            }
            // Pagar lurus diagonal mengikuti kemiringan masing-masing jalur tangga (+ tiang penyangga vertikal!)
            var midLen = Math.hypot(runLen, yMid - yBot);
            var slopeAng = Math.atan2(yMid - yBot, runLen);
            // Jalur luar naik ke +Z -> rotasi X NEGATIF agar ujung +Z naik!
            var divR1 = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.06, midLen), rsIronMat);
            divR1.position.set(side * 11.49, (yBot + yMid) / 2 + 0.85, (zStart + zLand) / 2);
            divR1.rotation.x = -slopeAng;
            // Jalur dalam naik ke -Z -> rotasi X POSITIF agar ujung -Z naik!
            var divR2 = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.06, midLen), rsIronMat);
            divR2.position.set(side * 11.49, (yMid + yTop) / 2 + 0.85, (zStart + zLand) / 2);
            divR2.rotation.x = slopeAng;
            rsGrp.add(divR1, divR2);
            [0, 0.5, 1.0].forEach(function(pf) {
                var pz = zStart + pf * runLen;
                var p1 = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.85, 0.04), rsIronMat);
                p1.position.set(side * 11.49, yBot + pf * (yMid - yBot) + 0.425, pz);
                var p2 = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.85, 0.04), rsIronMat);
                p2.position.set(side * 11.49, yMid + (1 - pf) * (yTop - yMid) + 0.425, pz);
                rsGrp.add(p1, p2);
            });
        }
        [-1, 1].forEach(function(side) {
            addRusunUStair(side, 0.44, 4.16);
            addRusunUStair(side, 4.16, 7.80);
        });

        mScene.add(rsGrp);

        // ===== TUMPUKAN TONG SAMPAH DI SUDUT KANAN JALAN DEPAN RUSUN (x = -31.8, z = -23.4) =====
        var trashGrp = new THREE.Group();
        trashGrp.position.set(-34.0, 0.005, -20.82);
        var trLidMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.55 });
        var trWheelMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.85 });
        var trBagMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.35 });
        function addDrumBin(dx, dy, dz, rTop, rBot, h, hexCol, rotX, rotZ, openLid) {
            var dg = new THREE.Group();
            dg.position.set(dx, dy, dz);
            dg.rotation.set(rotX || 0, 0, rotZ || 0);
            var bMat = new THREE.MeshStandardMaterial({ color: hexCol, roughness: 0.52, metalness: 0.12 });
            var body = new THREE.Mesh(new THREE.CylinderGeometry(rTop, rBot, h, 14), bMat); body.position.y = h / 2;
            var rim  = new THREE.Mesh(new THREE.TorusGeometry(rTop, 0.032, 6, 16), trLidMat); rim.rotation.x = Math.PI / 2; rim.position.y = h;
            var rib  = new THREE.Mesh(new THREE.TorusGeometry((rTop + rBot) / 2 + 0.005, 0.018, 6, 16), bMat); rib.rotation.x = Math.PI / 2; rib.position.y = h * 0.52;
            dg.add(body, rim, rib);
            if (!openLid) {
                var lid = new THREE.Mesh(new THREE.CylinderGeometry(rTop + 0.025, rTop + 0.025, 0.07, 14), trLidMat);
                lid.position.y = h + 0.04;
                var knob = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.05, 0.05), bMat); knob.position.y = h + 0.095;
                dg.add(lid, knob);
            } else {
                var lidO = new THREE.Mesh(new THREE.CylinderGeometry(rTop + 0.025, rTop + 0.025, 0.06, 14), trLidMat);
                lidO.position.set(-rTop * 0.55, h + 0.24, 0); lidO.rotation.z = 1.15;
                var innerBag = new THREE.Mesh(new THREE.DodecahedronGeometry(rTop * 0.72, 0), trBagMat);
                innerBag.position.y = h - 0.02;
                dg.add(lidO, innerBag);
            }
            trashGrp.add(dg);
        }
        function addWheelieBin(wx, wz, hexCol, rotY) {
            var wg = new THREE.Group(); wg.position.set(wx, 0, wz); wg.rotation.y = rotY || 0;
            var wMat = new THREE.MeshStandardMaterial({ color: hexCol, roughness: 0.48 });
            var box = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.96, 0.62), wMat); box.position.y = 0.54;
            var lid = new THREE.Mesh(new THREE.BoxGeometry(0.64, 0.09, 0.68), trLidMat); lid.position.y = 1.04;
            var handle = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, 0.56, 6), trLidMat);
            handle.rotation.z = Math.PI / 2; handle.position.set(0, 1.04, -0.36);
            [-0.28, 0.28].forEach(function(ox) {
                var wh = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 0.08, 10), trWheelMat);
                wh.rotation.z = Math.PI / 2; wh.position.set(ox, 0.12, -0.24); wg.add(wh);
            });
            wg.add(box, lid, handle);
            trashGrp.add(wg);
        }
        // Baris bawah (6 tong sampah besar warna-warni rapat di jalan sudut kanan Rusun)
        addWheelieBin(-1.05, -0.55, 0x16a34a, 0.25); // Hijau besar (Organik)
        addWheelieBin(-0.32, -0.62, 0xeab308, -0.1); // Kuning besar (Anorganik)
        addWheelieBin( 0.42, -0.52, 0x2563eb, 0.18); // Biru besar (Daur ulang)
        addDrumBin( 1.15, 0, -0.30, 0.34, 0.30, 0.92, 0x334155, 0, 0, true);  // Drum besi abu terbuka
        addDrumBin(-0.78, 0,  0.30, 0.32, 0.28, 0.88, 0xdc2626, 0, 0, false); // Tong merah (B3)
        addDrumBin( 0.08, 0,  0.36, 0.34, 0.30, 0.86, 0x15803d, 0, 0, true);  // Drum hijau terbuka
        // Tumpukan atas (3 tong ditumpuk rapi di atas tong bawah!)
        addDrumBin(-0.78, 0.95, 0.30, 0.26, 0.22, 0.62, 0xfacc15, 0.08, -0.06, false);
        addDrumBin( 0.08, 0.92, 0.36, 0.25, 0.21, 0.58, 0x2563eb, -0.06, 0.10, false);
        addDrumBin( 0.95, 0.98, -0.25, 0.24, 0.20, 0.54, 0xdc2626, 0.05, -0.14, false);
        // Kantong sampah hitam terikat di samping tumpukan
        [[0.78, 0.22, 0.44, 0.24], [1.18, 0.19, 0.32, 0.20], [-1.32, 0.20, 0.16, 0.22]].forEach(function(bp) {
            var bag = new THREE.Mesh(new THREE.DodecahedronGeometry(bp[3], 1), trBagMat);
            bag.scale.set(1.05, 0.85, 1.0); bag.position.set(bp[0], bp[1], bp[2]);
            var knot = new THREE.Mesh(new THREE.ConeGeometry(0.06, 0.12, 6), trBagMat);
            knot.position.set(bp[0], bp[1] + bp[3] * 0.85, bp[2]);
            trashGrp.add(bag, knot);
        });
        mScene.add(trashGrp);

        // ===== TEMPAT PARKIR KAYU KECIL (DI SEBELAH KANAN RUSUNAWA: x = -21.2, z = -33.2) =====
        var pkGrp = new THREE.Group();
        pkGrp.position.set(-17.2, 0, -34.6);
        var pkWoodMat = new THREE.MeshStandardMaterial({ color: 0x7c4a21, roughness: 0.74 });
        var pkWoodLightMat = new THREE.MeshStandardMaterial({ color: 0xa47148, roughness: 0.72 });
        var pkPadMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.88 });
        var pkBase = new THREE.Mesh(new THREE.BoxGeometry(5.8, 0.06, 4.6), pkPadMat); pkBase.position.y = 0.01;
        // Garis slot parkir putih
        [-1.8, -0.6, 0.6, 1.8].forEach(function(px) {
            var ln = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.02, 2.8), rsWinFrameMat);
            ln.position.set(px, 0.045, -0.2); pkGrp.add(ln);
        });
        // 6 Tiang kayu & umpak batu + balok rangka + atap kayu miring
        [-2.5, 0, 2.5].forEach(function(px) {
            [-1.9, 1.9].forEach(function(pz) {
                var pH = pz < 0 ? 2.65 : 2.35;
                var stone = new THREE.Mesh(new THREE.BoxGeometry(0.30, 0.24, 0.30), rsPlinthMat); stone.position.set(px, 0.12, pz);
                var post = new THREE.Mesh(new THREE.BoxGeometry(0.18, pH, 0.18), pkWoodMat); post.position.set(px, 0.24 + pH / 2, pz);
                pkGrp.add(stone, post);
            });
            var rafter = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.14, 4.4), pkWoodMat);
            rafter.position.set(px, 2.74, 0); rafter.rotation.x = Math.atan2(0.30, 3.8);
            pkGrp.add(rafter);
        });
        var pkBeamF = new THREE.Mesh(new THREE.BoxGeometry(5.4, 0.16, 0.16), pkWoodMat); pkBeamF.position.set(0, 2.58, 1.9);
        var pkBeamB = new THREE.Mesh(new THREE.BoxGeometry(5.4, 0.16, 0.16), pkWoodMat); pkBeamB.position.set(0, 2.88, -1.9);
        var pkRoof = new THREE.Mesh(new THREE.BoxGeometry(6.1, 0.10, 4.9), pkWoodLightMat);
        pkRoof.position.set(0, 2.82, 0); pkRoof.rotation.x = Math.atan2(0.30, 3.8);
        var pkSign = new THREE.Mesh(new THREE.PlaneGeometry(1.9, 0.48), new THREE.MeshBasicMaterial({ map: makeSignTexture('PARKIR', 'Khusus Motor Penghuni', '#fef3c7', '#451a03', '#b45309', ''), side: THREE.DoubleSide }));
        pkSign.position.set(0, 2.58, 2.02);
        // 3 Sepeda motor mini terparkir di dalam shelter kayu
        [-1.2, 0.0, 1.2].forEach(function(mx, mi) {
            var mCol = [0xef4444, 0x2563eb, 0xf8fafc][mi];
            var mg = new THREE.Group(); mg.position.set(mx, 0.04, -0.2);
            var wF = new THREE.Mesh(new THREE.CylinderGeometry(0.26, 0.26, 0.09, 12), rsIronMat); wF.rotation.z = Math.PI / 2; wF.position.set(0, 0.26, 0.56);
            var wB = wF.clone(); wB.position.z = -0.56;
            var mBody = new THREE.Mesh(new THREE.BoxGeometry(0.30, 0.36, 0.96), new THREE.MeshStandardMaterial({ color: mCol, roughness: 0.38 })); mBody.position.set(0, 0.48, -0.05);
            var mSeat = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.10, 0.54), rsIronMat); mSeat.position.set(0, 0.70, -0.22);
            var mStem = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 0.55, 6), rsIronMat); mStem.position.set(0, 0.78, 0.44); mStem.rotation.x = -0.22;
            var mBar = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, 0.58, 6), rsIronMat); mBar.rotation.z = Math.PI / 2; mBar.position.set(0, 1.04, 0.38);
            mg.add(wF, wB, mBody, mSeat, mStem, mBar); pkGrp.add(mg);
        });
        // Jalur sambung ke backConnL (z = -26.3)
        var pkPath = new THREE.Mesh(new THREE.BoxGeometry(3.8, 0.05, 4.6), walkMatV);
        pkPath.position.set(0, -0.02, 4.60);
        pkGrp.add(pkBase, pkBeamF, pkBeamB, pkRoof, pkSign, pkPath);
        mScene.add(pkGrp);

        /* ===== 5. RUANGAN LUAR / TAMAN, AIR MANCUR, PANGGUNG NIKAH & KUPU-KUPU ===== */
        // Rumput taman menyatu penuh dengan worldGround (tanpa duplikasi plane yang bikin kedip)

        // Jalur jalan batu dari pintu belakang Aula menuju Air Mancur & Panggung Nikah
        var pathMat = new THREE.MeshStandardMaterial({ map: makeStonePathTex(2, 6), roughness: 0.85 });
        var terraceDeck = new THREE.Mesh(new THREE.BoxGeometry(10.5, 0.08, 4.6), pathMat); terraceDeck.position.set(0, 0.0, -17.8);
        var pathMain = new THREE.Mesh(new THREE.BoxGeometry(3.8, 0.06, 22.0), pathMat); pathMain.position.set(0, -0.01, -29.0);
        var plazaRing = new THREE.Mesh(new THREE.CylinderGeometry(5.6, 5.8, 0.07, 28), pathMat); plazaRing.position.set(0, -0.01, -26.5);
        mScene.add(terraceDeck, pathMain, plazaRing);

        // AIR MANCUR KLASIK 3 TINGKAT REALISTIS (x: 0, z: -26.5) — LatheGeometry + Mosaik + Jet Air Lengkung!
        var ftGroup = new THREE.Group();
        ftGroup.position.set(0, 0, -26.5);
        var stoneMat = new THREE.MeshStandardMaterial({ color: 0xd6cfc2, roughness: 0.62 });
        var stoneTrimMat = new THREE.MeshStandardMaterial({ color: 0xbcb3a4, roughness: 0.58 });
        var waterMat = new THREE.MeshStandardMaterial({ color: 0x0ea5e9, emissive: 0x0369a1, emissiveIntensity: 0.22, roughness: 0.12, metalness: 0.22, transparent: true, opacity: 0.80 });
        var sprayMat = new THREE.MeshBasicMaterial({ color: 0xe0f2fe, transparent: true, opacity: 0.72 });

        // Tekstur mosaik biru pirus di dasar kolam agar air tampak dalam & nyata
        var mosC = document.createElement('canvas'); mosC.width = 128; mosC.height = 128;
        var mosCtx = mosC.getContext('2d');
        for (var mr = 0; mr < 8; mr++) {
            for (var mc = 0; mc < 8; mc++) {
                mosCtx.fillStyle = (mr + mc) % 2 === 0 ? '#0284c7' : '#38bdf8';
                mosCtx.fillRect(mc * 16 + 1, mr * 16 + 1, 14, 14);
            }
        }
        var mosTex = new THREE.CanvasTexture(mosC); mosTex.wrapS = mosTex.wrapT = THREE.RepeatWrapping; mosTex.repeat.set(4, 4);
        var ftFloor = new THREE.Mesh(new THREE.CylinderGeometry(3.05, 3.05, 0.08, 36), new THREE.MeshStandardMaterial({ map: mosTex, roughness: 0.35 }));
        ftFloor.position.y = 0.08;

        // Dinding kolam bulat berbibir batu klasik (coping rim)
        var ftWall = new THREE.Mesh(new THREE.CylinderGeometry(3.26, 3.36, 0.62, 36, 1, true), stoneMat); ftWall.position.y = 0.31;
        var ftWallIn = new THREE.Mesh(new THREE.CylinderGeometry(3.02, 3.02, 0.60, 36, 1, true), stoneTrimMat); ftWallIn.position.y = 0.30; ftWallIn.material.side = THREE.BackSide;
        var ftRim = new THREE.Mesh(new THREE.TorusGeometry(3.15, 0.16, 12, 36), stoneTrimMat); ftRim.rotation.x = Math.PI / 2; ftRim.position.y = 0.62;
        var ftWater = new THREE.Mesh(new THREE.CylinderGeometry(3.02, 3.02, 0.06, 36), waterMat); ftWater.position.y = 0.48;

        // Kolom tengah & 2 mangkuk melengkung halus (LatheGeometry)
        var ftProfile = [
            new THREE.Vector2(0.0, 0.08), new THREE.Vector2(0.88, 0.08), new THREE.Vector2(0.76, 0.35),
            new THREE.Vector2(0.46, 0.62), new THREE.Vector2(0.56, 0.95), new THREE.Vector2(0.36, 1.38),
            new THREE.Vector2(0.55, 1.62), new THREE.Vector2(1.58, 1.88), new THREE.Vector2(1.66, 2.02),
            new THREE.Vector2(1.50, 2.04), new THREE.Vector2(0.42, 1.86), new THREE.Vector2(0.30, 2.15),
            new THREE.Vector2(0.24, 2.65), new THREE.Vector2(0.42, 2.86), new THREE.Vector2(0.92, 3.02),
            new THREE.Vector2(0.96, 3.12), new THREE.Vector2(0.82, 3.12), new THREE.Vector2(0.22, 2.98),
            new THREE.Vector2(0.18, 3.38), new THREE.Vector2(0.0, 3.55)
        ];
        var ftSculpt = new THREE.Mesh(new THREE.LatheGeometry(ftProfile, 32), stoneMat);
        var ftWater1 = new THREE.Mesh(new THREE.CylinderGeometry(1.48, 1.48, 0.05, 28), waterMat); ftWater1.position.y = 1.98;
        var ftWater2 = new THREE.Mesh(new THREE.CylinderGeometry(0.82, 0.82, 0.05, 24), waterMat); ftWater2.position.y = 3.08;
        var ftSpoutBall = new THREE.Mesh(new THREE.SphereGeometry(0.19, 12, 10), goldMat); ftSpoutBall.position.y = 3.55;
        ftGroup.add(ftFloor, ftWall, ftWallIn, ftRim, ftWater, ftSculpt, ftWater1, ftWater2, ftSpoutBall);

        // Lampu biru lembut di dalam air mancur
        var ftGlow = new THREE.PointLight(0x38bdf8, 0.75, 10, 1.8); ftGlow.position.set(0, 1.2, 0); ftGroup.add(ftGlow);

        // 6 Pancuran Air Lengkung (TubeGeometry) dari bibir kolam & mangkuk atas
        for (var ja = 0; ja < 6; ja++) {
            var jAng = (ja / 6) * Math.PI * 2;
            var jCurve = new THREE.CatmullRomCurve3([
                new THREE.Vector3(Math.cos(jAng) * 3.05, 0.68, Math.sin(jAng) * 3.05),
                new THREE.Vector3(Math.cos(jAng) * 2.15, 1.38, Math.sin(jAng) * 2.15),
                new THREE.Vector3(Math.cos(jAng) * 1.15, 0.50, Math.sin(jAng) * 1.15)
            ]);
            var jTube = new THREE.Mesh(new THREE.TubeGeometry(jCurve, 16, 0.045, 7, false), sprayMat.clone());
            ftGroup.add(jTube);
            mFountainArcs.push({ mesh: jTube, phase: ja * 0.4 });
            var nozzle = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.09, 0.18, 8), goldMat);
            nozzle.position.set(Math.cos(jAng) * 3.08, 0.68, Math.sin(jAng) * 3.08);
            ftGroup.add(nozzle);
        }

        // Gelombang air melingkar + 32 percikan jatuh animasi (atas & tengah)
        for (var rri = 0; rri < 4; rri++) {
            var rr = new THREE.Mesh(new THREE.TorusGeometry(0.75, 0.025, 6, 32), new THREE.MeshBasicMaterial({ color: 0xe0f2fe, transparent: true, opacity: 0.7 }));
            rr.rotation.x = Math.PI / 2;
            rr.position.y = 0.53;
            ftGroup.add(rr);
            mRippleRings.push({ mesh: rr, phase: rri * 0.25 });
        }
        var dropGeo = new THREE.SphereGeometry(0.068, 7, 6);
        for (var di = 0; di < 32; di++) {
            var drop = new THREE.Mesh(dropGeo, sprayMat);
            ftGroup.add(drop);
            var isTopPlume = di < 16;
            mWaterDrops.push({
                mesh: drop,
                angle: ((di % 16) / 16) * Math.PI * 2,
                phase: ((di % 8) / 8),
                radius: isTopPlume ? 0.78 : 1.72,
                startY: isTopPlume ? 3.65 : 2.02,
                arcH: isTopPlume ? 1.25 : 0.72,
                dropH: isTopPlume ? 1.68 : 1.54
            });
        }
        mScene.add(ftGroup);

        /* ===== 5B. KIOSK PHOTOBOOTH 3D "STUDIO FOTOKITA" (MITRA RESMI, KLIK UNTUK KUNJUNGI!) ===== */
        function makeFotokitaSignTex(withLogoImg) {
            var c = document.createElement('canvas'); c.width = 512; c.height = 240;
            var ctx = c.getContext('2d');
            var g = ctx.createLinearGradient(0, 0, 512, 240);
            g.addColorStop(0, '#1e3a8a'); g.addColorStop(1, '#e11d48');
            ctx.fillStyle = g; ctx.fillRect(0, 0, 512, 240);
            ctx.strokeStyle = '#fde047'; ctx.lineWidth = 8; ctx.strokeRect(8, 8, 496, 224);
            if (withLogoImg) {
                var iw = withLogoImg.width || 1, ih = withLogoImg.height || 1;
                var cropRatio = 0.52;
                var sw = iw * cropRatio, sh = ih * cropRatio;
                var sx = (iw - sw) / 2, sy = (ih - sh) / 2;
                ctx.fillStyle = '#ffffff'; ctx.fillRect(24, 30, 140, 140);
                ctx.drawImage(withLogoImg, sx, sy, sw, sh, 28, 34, 132, 132);
            } else {
                ctx.fillStyle = '#f43f5e'; ctx.fillRect(28, 36, 128, 128);
                ctx.fillStyle = '#ffffff'; ctx.textAlign = 'center'; ctx.font = 'bold 54px sans-serif'; ctx.fillText('📸', 92, 120);
            }
            ctx.fillStyle = '#fde047'; ctx.textAlign = 'left'; ctx.font = 'bold 20px sans-serif';
            ctx.fillText('MITRA RESMI SIMPULTEMU', 178, 68);
            ctx.fillStyle = '#ffffff'; ctx.font = 'bold 38px sans-serif';
            ctx.fillText('Studio Fotokita', 178, 114);
            ctx.fillStyle = '#e0f2fe'; ctx.font = '600 18px sans-serif';
            ctx.fillText('Photobooth Online & Cetak Strip', 178, 146);
            ctx.fillStyle = '#fde047'; ctx.fillRect(28, 180, 456, 38);
            ctx.fillStyle = '#0f172a'; ctx.textAlign = 'center'; ctx.font = 'bold 20px sans-serif';
            ctx.fillText('KLIK / TAP UNTUK BUKA PHOTOBOOTH ↗', 256, 206);
            var tex = new THREE.CanvasTexture(c); tex.encoding = THREE.sRGBEncoding; return tex;
        }
        function makePhotoStripTex() {
            var c = document.createElement('canvas'); c.width = 160; c.height = 420;
            var ctx = c.getContext('2d');
            ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, 160, 420);
            ['#fbcfe8','#bae6fd','#fef08a','#bbf7d0'].forEach(function(col, i) {
                ctx.fillStyle = col; ctx.fillRect(14, 16 + i * 88, 132, 76);
                ctx.fillStyle = '#334155'; ctx.textAlign = 'center'; ctx.font = 'bold 28px sans-serif';
                ctx.fillText(i % 2 === 0 ? '💑' : '💕', 80, 62 + i * 88);
            });
            ctx.fillStyle = '#e11d48'; ctx.textAlign = 'center'; ctx.font = 'bold 14px sans-serif';
            ctx.fillText('STUDIO FOTOKITA', 80, 396);
            var tex = new THREE.CanvasTexture(c); tex.encoding = THREE.sRGBEncoding; return tex;
        }

        var pbGroup = new THREE.Group();
        pbGroup.position.set(10.6, 0, -28.8);
        pbGroup.rotation.y = -0.62;
        var pbDeck = new THREE.Mesh(new THREE.BoxGeometry(4.1, 0.16, 3.0), corniceMat); pbDeck.position.set(0, 0.08, 0);
        var pbDeckTrim = new THREE.Mesh(new THREE.BoxGeometry(4.16, 0.05, 3.06), goldMat); pbDeckTrim.position.set(0, 0.17, 0);
        var pbBodyMat = new THREE.MeshStandardMaterial({ color: 0xfff5f7, roughness: 0.42 });
        var pbAccentMat = new THREE.MeshStandardMaterial({ color: 0xe11d48, roughness: 0.38 });
        var pbNavyMat = new THREE.MeshStandardMaterial({ color: 0x1e3a8a, roughness: 0.40 });
        var pbBack = new THREE.Mesh(new THREE.BoxGeometry(3.2, 3.0, 0.25), pbBodyMat); pbBack.position.set(0, 1.66, -0.86);
        var pbSideL = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.0, 1.85), pbBodyMat); pbSideL.position.set(-1.50, 1.66, 0.0);
        var pbSideR = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.0, 1.85), pbNavyMat); pbSideR.position.set(1.50, 1.66, 0.0);
        // 2 pilar emas depan & kanopi awning bergaris pink-putih + lampu marquee!
        [-1.50, 1.50].forEach(function(px) {
            var pCol = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 3.0, 10), goldMat); pCol.position.set(px, 1.66, 0.90); pbGroup.add(pCol);
        });
        var pbRoof = new THREE.Mesh(new THREE.BoxGeometry(3.65, 0.28, 2.35), pbAccentMat); pbRoof.position.set(0, 3.24, 0.14);
        for (var aw = 0; aw < 7; aw++) {
            var stripe = new THREE.Mesh(new THREE.BoxGeometry(0.50, 0.36, 0.46), aw % 2 === 0 ? pbAccentMat : new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.45 }));
            stripe.position.set(-1.5 + aw * 0.50, 3.08, 1.24); stripe.rotation.x = 0.45; pbGroup.add(stripe);
        }
        for (var mb = -1.4; mb <= 1.4; mb += 0.4) {
            var bulb = new THREE.Mesh(new THREE.SphereGeometry(0.06, 8, 6), lampGlowMat); bulb.position.set(mb, 3.26, 1.33); pbGroup.add(bulb);
        }
        // Tirai beludru masuk photobooth + bangku bundar kecil di dalam
        var curGeo = new THREE.CylinderGeometry(0.11, 0.12, 2.48, 10);
        [-1.12, -0.90, -0.68, -0.46].forEach(function(cx, idx) {
            var cm = new THREE.Mesh(curGeo, idx % 2 === 0 ? pbAccentMat : new THREE.MeshStandardMaterial({ color: 0xbe123c, roughness: 0.78 }));
            cm.position.set(cx, 1.42, 0.76); pbGroup.add(cm);
        });
        var pbStool = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.26, 0.52, 12), goldMat); pbStool.position.set(-0.78, 0.42, 0.12);
        // Layar kamera dengan UI viewfinder asli + Ring Light LED + tombol bulat "MULAI FOTO"
        var scrC = document.createElement('canvas'); scrC.width = 256; scrC.height = 320;
        var sctx = scrC.getContext('2d');
        sctx.fillStyle = '#0f172a'; sctx.fillRect(0, 0, 256, 320);
        sctx.fillStyle = '#1e293b'; sctx.fillRect(18, 18, 220, 176);
        sctx.strokeStyle = 'rgba(255,255,255,0.45)'; sctx.lineWidth = 2; sctx.strokeRect(26, 26, 204, 160);
        sctx.fillStyle = '#fde047'; sctx.textAlign = 'center'; sctx.font = 'bold 20px sans-serif'; sctx.fillText('3 • 2 • 1 • SMILE! 📸', 128, 114);
        sctx.fillStyle = '#f43f5e'; sctx.fillRect(36, 222, 184, 52);
        sctx.fillStyle = '#ffffff'; sctx.font = 'bold 20px sans-serif'; sctx.fillText('MULAI FOTO ↗', 128, 255);
        sctx.fillStyle = '#94a3b8'; sctx.font = '600 13px sans-serif'; sctx.fillText('Studio Fotokita Online', 128, 300);
        var scrTex = new THREE.CanvasTexture(scrC); scrTex.encoding = THREE.sRGBEncoding;
        var pbScreenBg = new THREE.Mesh(new THREE.BoxGeometry(1.22, 1.54, 0.14), pbNavyMat); pbScreenBg.position.set(0.66, 1.78, 0.72);
        var pbScreenFace = new THREE.Mesh(new THREE.PlaneGeometry(1.12, 1.42), new THREE.MeshBasicMaterial({ map: scrTex })); pbScreenFace.position.set(0.66, 1.78, 0.80);
        var pbRing = new THREE.Mesh(new THREE.TorusGeometry(0.24, 0.04, 8, 22), lampGlowMat); pbRing.position.set(0.66, 2.74, 0.82);
        var pbBtn = pbScreenFace;
        // Strip foto contoh menempel di dinding samping kanan
        var stripTex = makePhotoStripTex();
        var stripM = new THREE.Mesh(new THREE.PlaneGeometry(0.42, 1.08), new THREE.MeshBasicMaterial({ map: stripTex }));
        stripM.position.set(1.64, 1.75, 0.25); stripM.rotation.y = Math.PI / 2;
        var stripM2 = stripM.clone(); stripM2.position.z = -0.35;

        // Papan Atas Studio Fotokita dengan Logo Asli (KLIK -> Buka website mitra!)
        var fkSignTex = makeFotokitaSignTex(null);
        var fkSignMesh = new THREE.Mesh(new THREE.PlaneGeometry(3.38, 1.54), new THREE.MeshBasicMaterial({ map: fkSignTex, side: THREE.DoubleSide }));
        fkSignMesh.position.set(0, 4.24, 0.12);
        var fkFrame = new THREE.Mesh(new THREE.BoxGeometry(3.52, 1.68, 0.18), goldMat);
        fkFrame.position.set(0, 4.24, 0.01);
        if (fotokitaLogoUrl) {
            var fkImg = new Image(); fkImg.crossOrigin = 'anonymous';
            fkImg.onload = function() {
                fkSignMesh.material.map = makeFotokitaSignTex(fkImg);
                fkSignMesh.material.needsUpdate = true;
            };
            fkImg.src = fotokitaLogoUrl;
        }
        [fkSignMesh, pbScreenBg, pbScreenFace, pbSideL, pbSideR, pbBack, pbRoof].forEach(function(hm) {
            hm.userData.externalUrl = fotokitaUrl;
            mPhotoBoothHits.push(hm);
        });
        pbGroup.add(pbDeck, pbDeckTrim, pbBack, pbSideL, pbSideR, pbRoof, pbStool, pbScreenBg, pbScreenFace, pbRing, stripM, stripM2, fkFrame, fkSignMesh);
        mScene.add(pbGroup);

        // PANGGUNG NIKAH 3D MEWAH & DETAIL DI UJUNG TAMAN (x: 0, z: -39.5)
        var wStage = new THREE.Group();
        wStage.position.set(0, 0, -39.5);
        var stStep1Mat = new THREE.MeshStandardMaterial({ color: 0xc084fc, roughness: 0.62 });
        var stStep2Mat = new THREE.MeshStandardMaterial({ color: 0xf472b6, roughness: 0.62 });
        var stPillarMat = new THREE.MeshStandardMaterial({ color: 0xeae2d6, roughness: 0.58 });
        var stCarveMat = new THREE.MeshStandardMaterial({ color: 0xd0c1ab, roughness: 0.62 });
        var stDrapeMat = new THREE.MeshStandardMaterial({ color: 0xf4a261, roughness: 0.72 });
        var stDrapeDark = new THREE.MeshStandardMaterial({ color: 0xe07a3b, roughness: 0.76 });
        var stArchGold = new THREE.MeshStandardMaterial({ color: 0xfde047, emissive: 0xfacc15, emissiveIntensity: 0.14, roughness: 0.34, metalness: 0.08 });
        var stLeafMat = new THREE.MeshStandardMaterial({ color: 0x22c55e, roughness: 0.62 });
        var stDarkLeaf = new THREE.MeshStandardMaterial({ color: 0x15803d, roughness: 0.68 });
        var stCenterMat = new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.35 });

        function makeStFlower(colHex, sc) {
            var fg = new THREE.Group();
            var pMat = new THREE.MeshStandardMaterial({ color: colHex, roughness: 0.42 });
            for (var p = 0; p < 5; p++) {
                var pa = (p / 5) * Math.PI * 2;
                var pet = new THREE.Mesh(new THREE.SphereGeometry(0.10, 8, 6), pMat);
                pet.scale.set(0.95, 1.15, 0.40);
                pet.position.set(Math.cos(pa) * 0.115, Math.sin(pa) * 0.115, 0);
                pet.rotation.z = pa - Math.PI / 2;
                fg.add(pet);
            }
            var ctr = new THREE.Mesh(new THREE.SphereGeometry(0.065, 8, 6), stCenterMat);
            ctr.position.z = 0.04; fg.add(ctr);
            fg.scale.set(sc, sc, sc);
            return fg;
        }

        function addStFlowerGarland(cx, cy, cz, spanX, count, sc) {
            var cols = [0xf472b6, 0xfde047, 0xfb7185, 0xffffff, 0xfda4af];
            var grp = new THREE.Group();
            grp.position.set(cx, cy, cz);
            for (var i = 0; i < count; i++) {
                var ox = count === 1 ? 0 : ((i / (count - 1)) - 0.5) * spanX;
                var oy = (i % 2 === 0 ? -0.05 : 0.07) * sc;
                var lf = new THREE.Mesh(new THREE.SphereGeometry(0.13, 8, 6), i % 2 === 0 ? stLeafMat : stDarkLeaf);
                lf.scale.set(1.4 * sc, 0.5 * sc, 0.35 * sc);
                lf.position.set(ox, oy + (i % 2 === 0 ? 0.14 : -0.14) * sc, -0.04);
                lf.rotation.z = (i % 2 === 0 ? 0.5 : -0.5);
                var fl = makeStFlower(cols[i % cols.length], sc);
                fl.position.set(ox, oy, 0.04 + (i % 2) * 0.03);
                grp.add(lf, fl);
            }
            wStage.add(grp);
        }

        function addStCurtain(tx, ty, wx, wy, bx, by, zPos) {
            [-0.10, 0, 0.10].forEach(function(off, idx) {
                var mat = idx === 1 ? stDrapeMat : stDrapeDark;
                var lenU = Math.hypot(wx - (tx + off), ty - wy);
                var up = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.055, lenU, 10), mat);
                up.position.set((tx + off + wx) / 2, (ty + wy) / 2, zPos + (idx === 1 ? 0.03 : 0));
                up.rotation.z = Math.atan2(wx - (tx + off), ty - wy);
                var lenL = Math.hypot((bx + off) - wx, wy - by);
                var lo = new THREE.Mesh(new THREE.CylinderGeometry(0.055, 0.11, lenL, 10), mat);
                lo.position.set((wx + bx + off) / 2, (wy + by) / 2, zPos + (idx === 1 ? 0.03 : 0));
                lo.rotation.z = Math.atan2((bx + off) - wx, wy - by);
                wStage.add(up, lo);
            });
            var tie = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.16, 0.09, 12), goldMat);
            tie.position.set(wx, wy, zPos + 0.02);
            wStage.add(tie);
        }

        // 2 Tingkat lantai panggung + list emas + karpet merah sampai menyentuh tangga
        var stageBase1 = new THREE.Mesh(new THREE.BoxGeometry(10.8, 0.44, 6.0), stStep1Mat); stageBase1.position.set(0, 0.22, 0);
        var step1Trim = new THREE.Mesh(new THREE.BoxGeometry(10.88, 0.06, 6.08), goldMat); step1Trim.position.set(0, 0.42, 0);
        var stageBase2 = new THREE.Mesh(new THREE.BoxGeometry(9.2, 0.42, 4.6), stStep2Mat); stageBase2.position.set(0, 0.65, -0.35);
        var step2Trim = new THREE.Mesh(new THREE.BoxGeometry(9.28, 0.06, 4.68), goldMat); step2Trim.position.set(0, 0.84, -0.35);
        var stageCarpetGold = new THREE.Mesh(new THREE.BoxGeometry(2.96, 0.03, 6.6), goldMat); stageCarpetGold.position.set(0, 0.015, 5.2);
        var stageCarpet = new THREE.Mesh(new THREE.BoxGeometry(2.58, 0.05, 6.6), carpetRedMat); stageCarpet.position.set(0, 0.03, 5.2);
        wStage.add(stageBase1, step1Trim, stageBase2, step2Trim, stageCarpetGold, stageCarpet);

        // Permadani berdetail di bawah sofa (bingkai pink, emas, krem & motif sudut)
        var stRugOuter = new THREE.Mesh(new THREE.BoxGeometry(4.4, 0.03, 2.55), new THREE.MeshStandardMaterial({ color: 0xfda4af, roughness: 0.78 })); stRugOuter.position.set(0, 0.875, -0.35);
        var stRugGold = new THREE.Mesh(new THREE.BoxGeometry(4.12, 0.036, 2.28), goldMat); stRugGold.position.set(0, 0.878, -0.35);
        var stRugInner = new THREE.Mesh(new THREE.BoxGeometry(3.92, 0.042, 2.08), new THREE.MeshStandardMaterial({ color: 0xfef3c7, roughness: 0.82 })); stRugInner.position.set(0, 0.881, -0.35);
        var stRugCore = new THREE.Mesh(new THREE.BoxGeometry(2.8, 0.046, 1.3), new THREE.MeshStandardMaterial({ color: 0xfbcfe8, roughness: 0.78 })); stRugCore.position.set(0, 0.883, -0.35);
        wStage.add(stRugOuter, stRugGold, stRugInner, stRugCore);

        // Panel backdrop tengah + sayap kiri/kanan + tirai peach berlipit
        var bdCenter = new THREE.Mesh(new THREE.BoxGeometry(4.1, 3.85, 0.16), new THREE.MeshStandardMaterial({ color: 0xfce7f3, roughness: 0.82 })); bdCenter.position.set(0, 2.78, -2.05);
        var bdWingL = new THREE.Mesh(new THREE.BoxGeometry(2.1, 3.05, 0.14), new THREE.MeshStandardMaterial({ color: 0xfbcfe8, roughness: 0.82 })); bdWingL.position.set(-3.2, 2.38, -2.05);
        var bdWingR = bdWingL.clone(); bdWingR.position.x = 3.2;
        wStage.add(bdCenter, bdWingL, bdWingR);

        // 4 Pilar kotak berukir (alas, mahkota & alur vertikal) + balok horizontal atas
        [
            { x: -2.15, h: 4.15, w: 0.46 },
            { x:  2.15, h: 4.15, w: 0.46 },
            { x: -4.25, h: 3.30, w: 0.42 },
            { x:  4.25, h: 3.30, w: 0.42 }
        ].forEach(function(pc) {
            var pg = new THREE.Group(); pg.position.set(pc.x, 0.86 + pc.h / 2, -1.88);
            pg.add(new THREE.Mesh(new THREE.BoxGeometry(pc.w, pc.h, 0.42), stPillarMat));
            var cBase = new THREE.Mesh(new THREE.BoxGeometry(pc.w + 0.10, 0.18, 0.50), stCarveMat); cBase.position.y = -pc.h / 2 + 0.09;
            var cTop = new THREE.Mesh(new THREE.BoxGeometry(pc.w + 0.10, 0.18, 0.50), stCarveMat); cTop.position.y = pc.h / 2 - 0.09;
            var flute = new THREE.Mesh(new THREE.BoxGeometry(pc.w * 0.55, pc.h * 0.72, 0.04), stCarveMat); flute.position.z = 0.22;
            var diam = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.14, 0.05), goldMat); diam.rotation.z = Math.PI / 4; diam.position.set(0, pc.h * 0.18, 0.24);
            var diam2 = diam.clone(); diam2.position.y = -pc.h * 0.18;
            pg.add(cBase, cTop, flute, diam, diam2);
            wStage.add(pg);
        });
        var beamCenter = new THREE.Mesh(new THREE.BoxGeometry(4.95, 0.30, 0.48), stPillarMat); beamCenter.position.set(0, 5.02, -1.86);
        var beamCenterTr = new THREE.Mesh(new THREE.BoxGeometry(5.0, 0.08, 0.52), stCarveMat); beamCenterTr.position.set(0, 4.88, -1.86);
        var beamWingL = new THREE.Mesh(new THREE.BoxGeometry(2.55, 0.24, 0.42), stPillarMat); beamWingL.position.set(-3.2, 4.18, -1.86);
        var beamWingR = beamWingL.clone(); beamWingR.position.x = 3.2;
        wStage.add(beamCenter, beamCenterTr, beamWingL, beamWingR);

        // Tirai peach berlipit dengan ikatan pita emas
        addStCurtain(-1.35, 4.82, -1.85, 2.75, -1.82, 0.88, -1.80);
        addStCurtain( 1.35, 4.82,  1.85, 2.75,  1.82, 0.88, -1.80);
        addStCurtain(-2.65, 4.02, -3.15, 2.45, -3.20, 0.88, -1.84);
        addStCurtain(-3.82, 4.02, -3.32, 2.45, -3.28, 0.88, -1.84);
        addStCurtain( 2.65, 4.02,  3.15, 2.45,  3.20, 0.88, -1.84);
        addStCurtain( 3.82, 4.02,  3.32, 2.45,  3.28, 0.88, -1.84);

        // Lampu hias fairy lights hangat di atas panel tengah & sayap
        for (var flx = -1.6; flx <= 1.6; flx += 0.4) {
            var fb = new THREE.Mesh(new THREE.SphereGeometry(0.075, 8, 6), lampGlowMat);
            fb.position.set(flx, 4.62 - Math.abs(flx) * 0.08, -1.78);
            wStage.add(fb);
        }

        // Lengkung emas cerah menapak penuh ke lantai panggung + rangkaian bunga & corak dinding dalam
        var stArchR = 1.38;
        var stArchY = 2.95;
        var stArchRing = new THREE.Mesh(new THREE.TorusGeometry(stArchR, 0.085, 10, 28, Math.PI), stArchGold);
        stArchRing.position.set(0, stArchY, -1.92);
        var stArchInner = new THREE.Mesh(new THREE.TorusGeometry(stArchR - 0.14, 0.036, 8, 26, Math.PI), stPillarMat);
        stArchInner.position.set(0, stArchY, -1.94);
        var stPostH = stArchY - 0.86;
        var stPostL = new THREE.Mesh(new THREE.CylinderGeometry(0.085, 0.085, stPostH, 10), stArchGold); stPostL.position.set(-stArchR, 0.86 + stPostH / 2, -1.92);
        var stPostR = stPostL.clone(); stPostR.position.x = stArchR;
        wStage.add(stArchRing, stArchInner, stPostL, stPostR);

        var stArchFCols = [0xf472b6, 0xfde047, 0xfb7185, 0xffffff, 0xfda4af];
        for (var af = 0; af < 13; af++) {
            var thA = 0.15 + (af / 12) * (Math.PI - 0.30);
            var fx = Math.cos(thA) * (stArchR + 0.02), fy = stArchY + Math.sin(thA) * (stArchR + 0.02);
            var fl = makeStFlower(stArchFCols[af % stArchFCols.length], af % 2 === 0 ? 1.15 : 0.95);
            fl.position.set(fx, fy, -1.80);
            var lf = new THREE.Mesh(new THREE.SphereGeometry(0.14, 7, 5), af % 2 === 0 ? stLeafMat : stDarkLeaf);
            lf.scale.set(1.2, 0.45, 0.25); lf.rotation.z = thA + 0.5; lf.position.set(fx, fy, -1.86);
            wStage.add(lf, fl);
        }
        // Corak bunga lembut di dalam dinding belakang sofa
        [[-0.7, 3.3, 0.85, 0xf9a8d4],[0.7, 3.3, 0.85, 0xf9a8d4],[0, 3.65, 0.95, 0xfde68a],[-0.5, 2.75, 0.72, 0xffffff],[0.5, 2.75, 0.72, 0xffffff]].forEach(function(wm) {
            var wf = makeStFlower(wm[3], wm[2]); wf.position.set(wm[0], wm[1], -1.94); wStage.add(wf);
        });

        // Rangkaian bunga melimpah di atas balok tengah & sayap
        addStFlowerGarland(0, 5.26, -1.62, 4.1, 11, 1.38);
        addStFlowerGarland(-3.2, 4.40, -1.64, 1.9, 6, 1.15);
        addStFlowerGarland( 3.2, 4.40, -1.64, 1.9, 6, 1.15);

        // 4 Vas emas tinggi menapak penuh di atas panggung dengan bunga rimbun
        [[-2.85, -1.05, 1.25], [-3.48, -0.35, 0.98], [2.85, -1.05, 1.25], [3.48, -0.35, 0.98]].forEach(function(vs) {
            var vg = new THREE.Group(); vg.position.set(vs[0], 0.86, vs[1]);
            var vBase = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.30, 0.14, 14), goldMat); vBase.position.y = 0.07;
            var vBody = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.14, vs[2], 14), goldMat); vBody.position.y = 0.14 + vs[2] / 2;
            var vRim = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.18, 0.14, 14), goldMat); vRim.position.y = 0.14 + vs[2];
            vg.add(vBase, vBody, vRim);
            wStage.add(vg);
            addStFlowerGarland(vs[0], 0.86 + vs[2] + 0.32, vs[1], 0.75, 5, 1.05);
        });

        // SOFA PELAMINAN KARTUN EMPUK & MEMBULAT (bukan kotak kaku!)
        var stSofa = new THREE.Group();
        stSofa.position.set(0, 0.86, -0.68);
        var sfPink = new THREE.MeshStandardMaterial({ color: 0xf472b6, roughness: 0.58 });
        var sfSeat = new THREE.MeshStandardMaterial({ color: 0xfbcfe8, roughness: 0.65 });
        var sfBack = new THREE.MeshStandardMaterial({ color: 0xfff1f2, roughness: 0.70 });
        var sfWood = new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.48 });
        var sfPill = new THREE.MeshStandardMaterial({ color: 0xfde047, roughness: 0.55 });
        // 4 Kaki kayu pendek & rangka bawah kayu
        [[-1.25,-0.32],[1.25,-0.32],[-1.25,0.32],[1.25,0.32]].forEach(function(lg) {
            var leg = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.045, 0.16, 10), sfWood);
            leg.position.set(lg[0], 0.08, lg[1]); stSofa.add(leg);
        });
        var sfFrame = new THREE.Mesh(new THREE.BoxGeometry(2.86, 0.10, 0.92), sfWood); sfFrame.position.set(0, 0.18, 0);
        // Dasar jok membulat + 2 bantal dudukan empuk
        var sfBase = new THREE.Mesh(new THREE.BoxGeometry(2.92, 0.28, 0.96), sfPink); sfBase.position.set(0, 0.36, 0);
        var sfFrontRoll = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.14, 2.92, 12), sfPink); sfFrontRoll.rotation.z = Math.PI / 2; sfFrontRoll.position.set(0, 0.36, 0.46);
        var cGeo = new THREE.BoxGeometry(1.16, 0.22, 0.78);
        var c1 = new THREE.Mesh(cGeo, sfSeat); c1.position.set(-0.62, 0.58, 0.06);
        var c2 = new THREE.Mesh(cGeo, sfSeat); c2.position.set( 0.62, 0.58, 0.06);
        var cRollGeo = new THREE.CylinderGeometry(0.11, 0.11, 1.16, 10);
        var cr1 = new THREE.Mesh(cRollGeo, sfSeat); cr1.rotation.z = Math.PI / 2; cr1.position.set(-0.62, 0.58, 0.44);
        var cr2 = new THREE.Mesh(cRollGeo, sfSeat); cr2.rotation.z = Math.PI / 2; cr2.position.set( 0.62, 0.58, 0.44);
        // Sandaran punggung lengkung empuk krem + bingkai atas pink
        var bkCore = new THREE.Mesh(new THREE.BoxGeometry(2.58, 0.88, 0.28), sfBack); bkCore.position.set(0, 0.96, -0.34);
        var bkArch = new THREE.Mesh(new THREE.CylinderGeometry(0.15, 0.15, 2.66, 12), sfPink); bkArch.rotation.z = Math.PI / 2; bkArch.position.set(0, 1.40, -0.34);
        var bkCrest = new THREE.Mesh(new THREE.SphereGeometry(0.42, 14, 10), sfPink); bkCrest.scale.set(2.4, 0.55, 0.42); bkCrest.position.set(0, 1.44, -0.34);
        // 2 Sandaran tangan gulung membulat (rolled armrests)
        [-1.38, 1.38].forEach(function(ax) {
            var armBox = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.62, 0.92), sfPink); armBox.position.set(ax, 0.66, 0.0);
            var armTop = new THREE.Mesh(new THREE.CylinderGeometry(0.20, 0.20, 0.96, 12), sfPink); armTop.rotation.x = Math.PI / 2; armTop.position.set(ax, 0.98, 0.0);
            stSofa.add(armBox, armTop);
        });
        // 2 Bantal kecil kuning miring empuk di sudut sofa
        [-0.95, 0.95].forEach(function(px, idx) {
            var pillow = new THREE.Mesh(new THREE.SphereGeometry(0.26, 12, 10), sfPill);
            pillow.scale.set(0.95, 0.92, 0.42);
            pillow.position.set(px, 0.82, -0.05);
            pillow.rotation.set(-0.22, idx === 0 ? 0.35 : -0.35, idx === 0 ? 0.24 : -0.24);
            stSofa.add(pillow);
        });
        stSofa.add(sfFrame, sfBase, sfFrontRoll, c1, c2, cr1, cr2, bkCore, bkArch, bkCrest);
        wStage.add(stSofa);

        // Kelompok balon warna-warni bertali & berbandul di kiri-kanan panggung
        var bCols = [0x38bdf8, 0xf472b6, 0xfacc15, 0xfb7185, 0xa78bfa, 0x34d399];
        [
            { wx: -5.9, wz: 0.6, bx: -6.35, by: 2.8, bz: 0.7 },
            { wx: -5.9, wz: 0.6, bx: -5.85, by: 3.5, bz: 0.4 },
            { wx: -5.9, wz: 0.6, bx: -5.40, by: 2.6, bz: 0.8 },
            { wx:  5.9, wz: 0.6, bx:  5.40, by: 2.7, bz: 0.8 },
            { wx:  5.9, wz: 0.6, bx:  5.85, by: 3.55, bz: 0.4 },
            { wx:  5.9, wz: 0.6, bx:  6.35, by: 2.85, bz: 0.7 }
        ].forEach(function(bp, bi) {
            if (bi === 0 || bi === 3) {
                var wgt = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.26, 0.22, 12), goldMat);
                wgt.position.set(bp.wx, 0.11, bp.wz); wStage.add(wgt);
            }
            var bal = new THREE.Mesh(new THREE.SphereGeometry(0.42, 14, 12), new THREE.MeshStandardMaterial({ color: bCols[bi % bCols.length], roughness: 0.24 }));
            bal.scale.set(0.94, 1.12, 0.94);
            bal.position.set(bp.bx, bp.by, bp.bz);
            var sGeo = new THREE.BufferGeometry().setFromPoints([new THREE.Vector3(bp.wx, 0.18, bp.wz), new THREE.Vector3(bp.bx, bp.by - 0.4, bp.bz)]);
            var str = new THREE.Line(sGeo, new THREE.LineBasicMaterial({ color: 0x64748b }));
            wStage.add(bal, str);
            mStageBalloons.push({ mesh: bal, baseY: bp.by, phase: bi * 1.15 });
        });
        mScene.add(wStage);

        // Pohon Realistis Bervariasi Tinggi/Rendah + Semak-Semak + Pot Bunga Outdoor
        var barkMat = new THREE.MeshStandardMaterial({ color: 0x5c3d2e, roughness: 0.92 });
        var oakCols = [0x14532d, 0x166534, 0x15803d, 0x22c55e];
        var sakuraCols = [0xec4899, 0xf472b6, 0xf9a8d4, 0xfbcfe8, 0xfff1f2];
        var pineCols = [0x14532d, 0x166534, 0x15803d];
        var bushFlCols = [0xf472b6, 0xfde047, 0xffffff, 0xfb7185, 0x38bdf8];
        function addGardenTree(tx, tz, type, scaleH, slimTall) {
            var tg = new THREE.Group(); tg.position.set(tx, 0, tz);
            var hMul = scaleH || 1.0;
            if (type === 'tallOak') {
                // Pohon tinggi banget, bercabang banyak & rimbun hijau (pengganti pohon pink!)
                var tallTrunk = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.30, 5.4, 10), barkMat);
                tallTrunk.position.y = 2.7; tg.add(tallTrunk);
                for (var trt = 0; trt < 5; trt++) {
                    var tra = (trt / 5) * Math.PI * 2;
                    var troot = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.12, 0.8, 6), barkMat);
                    troot.position.set(Math.cos(tra) * 0.28, 0.16, Math.sin(tra) * 0.28);
                    troot.rotation.z = -Math.cos(tra) * 0.85; troot.rotation.x = Math.sin(tra) * 0.85;
                    tg.add(troot);
                }
                for (var tbr = 0; tbr < 6; tbr++) {
                    var tba = (tbr / 6) * Math.PI * 2 + 0.25;
                    var tby = 4.5 + (tbr % 2) * 0.85;
                    var tbranch = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.10, 2.4, 7), barkMat);
                    tbranch.position.set(Math.cos(tba) * 0.82, tby + 0.55, Math.sin(tba) * 0.82);
                    tbranch.rotation.z = -Math.cos(tba) * 0.72; tbranch.rotation.x = Math.sin(tba) * 0.72;
                    tg.add(tbranch);
                }
                var tOffsets = [
                    [0, 6.8, 0, 1.25], [-1.35, 6.1, 0.65, 1.05], [1.4, 6.2, -0.55, 1.08], [0.25, 6.0, 1.35, 0.98],
                    [-0.35, 5.9, -1.35, 0.96], [-1.15, 7.1, -0.85, 0.94], [1.1, 7.2, 0.85, 0.95], [0, 7.9, 0.15, 1.08],
                    [-1.85, 5.4, -0.45, 0.82], [1.85, 5.5, 0.55, 0.85], [-0.85, 5.3, 1.55, 0.80], [0.95, 5.4, -1.45, 0.82],
                    [1.5, 6.8, -1.0, 0.76], [-1.45, 6.7, 1.15, 0.76], [0, 8.6, -0.1, 0.82]
                ];
                tOffsets.forEach(function(to, ti) {
                    var tpuff = new THREE.Mesh(
                        new THREE.DodecahedronGeometry(to[3], 1),
                        new THREE.MeshStandardMaterial({ color: oakCols[ti % oakCols.length], roughness: 0.80, flatShading: true })
                    );
                    tpuff.position.set(to[0], to[1], to[2]);
                    tpuff.scale.set(1.06, 0.84, 1.04);
                    tg.add(tpuff);
                });
                tg.scale.set(1.0, hMul, 1.0);
                mScene.add(tg);
                return;
            }
            var tTopR = slimTall ? 0.10 : 0.18;
            var tBotR = slimTall ? 0.18 : 0.36;
            var tH = slimTall ? 3.65 : 2.55;
            var yOff = slimTall ? 1.10 : 0;
            var trunk = new THREE.Mesh(new THREE.CylinderGeometry(tTopR, tBotR, tH, 10), barkMat); trunk.position.y = tH / 2; tg.add(trunk);
            for (var rt = 0; rt < 4; rt++) {
                var ra = (rt / 4) * Math.PI * 2 + 0.3;
                var root = new THREE.Mesh(new THREE.CylinderGeometry(slimTall ? 0.035 : 0.06, slimTall ? 0.075 : 0.14, slimTall ? 0.45 : 0.65, 6), barkMat);
                root.position.set(Math.cos(ra) * (slimTall ? 0.17 : 0.28), slimTall ? 0.10 : 0.14, Math.sin(ra) * (slimTall ? 0.17 : 0.28));
                root.rotation.z = -Math.cos(ra) * 0.9; root.rotation.x = Math.sin(ra) * 0.9;
                tg.add(root);
            }
            if (type === 'pine') {
                for (var tier = 0; tier < 5; tier++) {
                    var cone = new THREE.Mesh(
                        new THREE.ConeGeometry(1.75 - tier * 0.28, 1.45, 9),
                        new THREE.MeshStandardMaterial({ color: pineCols[tier % pineCols.length], roughness: 0.85, flatShading: true })
                    );
                    cone.position.y = 2.0 + yOff + tier * 0.82;
                    cone.rotation.y = tier * 0.55;
                    tg.add(cone);
                }
            } else {
                for (var br = 0; br < 4; br++) {
                    var ba = (br / 4) * Math.PI * 2 + 0.4;
                    var branch = new THREE.Mesh(new THREE.CylinderGeometry(slimTall ? 0.038 : 0.055, slimTall ? 0.072 : 0.11, 1.35, 7), barkMat);
                    branch.position.set(Math.cos(ba) * 0.48, 2.35 + yOff, Math.sin(ba) * 0.48);
                    branch.rotation.z = -Math.cos(ba) * 0.65; branch.rotation.x = Math.sin(ba) * 0.65;
                    tg.add(branch);
                }
                var palette = type === 'sakura' ? sakuraCols : oakCols;
                var offsets = [
                    [0,3.55,0,0.88],[-0.85,3.15,0.35,0.72],[0.85,3.25,-0.25,0.74],[0.15,3.2,0.88,0.68],[-0.2,3.1,-0.85,0.68],
                    [-0.65,3.65,-0.45,0.62],[0.62,3.72,0.48,0.64],[0,4.08,0.1,0.66],[-1.15,2.85,-0.25,0.58],[1.15,2.9,0.35,0.58],
                    [-0.45,2.85,0.95,0.56],[0.55,2.8,-0.85,0.55],[0.8,3.6,-0.7,0.52],[-0.8,3.55,0.75,0.52]
                ];
                offsets.forEach(function(o, idx) {
                    var puff = new THREE.Mesh(
                        new THREE.DodecahedronGeometry(o[3], 1),
                        new THREE.MeshStandardMaterial({ color: palette[idx % palette.length], roughness: 0.78, flatShading: true })
                    );
                    puff.position.set(o[0], o[1] + yOff, o[2]);
                    puff.scale.set(1.0 + (idx % 3) * 0.08, 0.78 + (idx % 2) * 0.14, 1.0 + ((idx + 1) % 3) * 0.06);
                    tg.add(puff);
                });
            }
            if (slimTall) tg.scale.set(0.95, hMul, 0.95);
            else tg.scale.set(0.85 + hMul * 0.18, hMul, 0.85 + hMul * 0.18);
            mScene.add(tg);
        }
        function addBush(bx, bz, sc, withFlowers) {
            var bg = new THREE.Group(); bg.position.set(bx, 0, bz);
            [[0,0.42,0,0.55],[-0.45,0.34,0.15,0.42],[0.45,0.36,-0.12,0.44],[0.1,0.32,0.38,0.36]].forEach(function(p, i) {
                var bm = new THREE.Mesh(
                    new THREE.DodecahedronGeometry(p[3], 1),
                    new THREE.MeshStandardMaterial({ color: oakCols[i % oakCols.length], roughness: 0.84, flatShading: true })
                );
                bm.position.set(p[0], p[1], p[2]); bm.scale.y = 0.82; bg.add(bm);
            });
            if (withFlowers) {
                for (var f = 0; f < 6; f++) {
                    var fa = (f / 6) * Math.PI * 2;
                    var fl = new THREE.Mesh(new THREE.SphereGeometry(0.11, 7, 6), new THREE.MeshStandardMaterial({ color: bushFlCols[f % bushFlCols.length], roughness: 0.5 }));
                    fl.position.set(Math.cos(fa) * 0.42, 0.56 + (f % 2) * 0.12, Math.sin(fa) * 0.34); bg.add(fl);
                }
            }
            bg.scale.set(sc, sc, sc); mScene.add(bg);
        }
        function addOutdoorFlowerPot(px, pz, sc) {
            var ug = new THREE.Group(); ug.position.set(px, 0, pz);
            var base = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.40, 0.24, 12), pillarStoneMat); base.position.y = 0.12;
            var body = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.26, 0.54, 14), new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.65 })); body.position.y = 0.48;
            var rim = new THREE.Mesh(new THREE.TorusGeometry(0.42, 0.05, 8, 16), corniceMat); rim.rotation.x = Math.PI / 2; rim.position.y = 0.74;
            var foliage = new THREE.Mesh(new THREE.DodecahedronGeometry(0.42, 1), new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.8, flatShading: true })); foliage.position.y = 0.88; foliage.scale.y = 0.65;
            ug.add(base, body, rim, foliage);
            for (var fi = 0; fi < 7; fi++) {
                var fa = (fi / 7) * Math.PI * 2;
                var fl = new THREE.Mesh(new THREE.SphereGeometry(0.12, 8, 6), new THREE.MeshStandardMaterial({ color: bushFlCols[fi % bushFlCols.length], roughness: 0.45 }));
                fl.position.set(fi === 6 ? 0 : Math.cos(fa) * 0.28, fi === 6 ? 1.2 : 1.02 + (fi % 2) * 0.08, fi === 6 ? 0 : Math.sin(fa) * 0.28);
                ug.add(fl);
            }
            ug.scale.set(sc, sc, sc); mScene.add(ug);
        }

        [
            [-10, -21, 'sakura', 1.25], [10, -21, 'oak', 0.92], [-14, -28, 'pine', 1.38], [14, -28, 'pine', 0.88],
            [-12, -35, 'oak', 1.30], [12, -35, 'sakura', 0.82], [-9, -42, 'pine', 1.15], [9, -42, 'pine', 1.42],
            [-16, -40, 'sakura', 1.05], [16, -40, 'oak', 0.76],
            [-8.5, 19.5, 'sakura', 1.18], [8.5, 19.5, 'sakura', 0.80], [-9.5, 28.5, 'oak', 1.32], [19.8, 29.8, 'pine', 0.96],
            [-18.5, 18.8, 'oak', 1.08], [18.5, 18.8, 'sakura', 1.12],
            // Tambahan pohon asri sekeliling jalan luar (tetap lega & tidak menutupi jalan batu / area stand)
            [-15.5, 27.5, 'sakura', 1.14], [15.5, 27.5, 'oak', 1.22], [-12.5, 33.5, 'pine', 1.05], [12.5, 33.5, 'sakura', 0.92],
            [-29.2, 11.2, 'oak', 1.24, true], [-29.2, -16.2, 'tallOak', 1.18], [-61.5, -31.5, 'pine', 1.36],
            [-34.4, 9.6, 'oak', 1.22, true], [-34.6, -18.5, 'tallOak', 1.12],
            [-57.5, -10.0, 'oak', 1.20], [-57.5, 2.0, 'sakura', 1.08],
            [30.8, 6.0, 'pine', 1.22], [30.8, -10.0, 'oak', 1.15], [30.8, -22.0, 'sakura', 1.08]
        ].forEach(function(td) { addGardenTree(td[0], td[1], td[2], td[3], td[4]); });

        // Semak-semak berbunga di tepi rumput (BERSIH: tidak ada yang di tengah jalan batu / menabrak gerobak / tangga / stand!)
        [[5.4, 21.0, 1.1, true], [-7.2, 24.5, 0.95, true], [5.8, 26.8, 1.05, true],
         [-7.6, 30.2, 1.0, false], [7.6, 30.2, 1.05, true], [-13.0, 22.8, 1.0, true], [13.0, 22.8, 1.0, false],
         [-6.6, -20.0, 1.1, true], [6.6, -20.0, 1.0, true], [-7.8, -32.0, 1.15, true], [7.8, -32.0, 1.15, false],
         [-13.0, -20.8, 0.95, true], [13.0, -20.8, 0.95, true], [-28.8, 12.2, 1.05, true], [30.4, -2.0, 1.05, true],
         [-28.8, -16.0, 1.0, false], [30.4, -16.0, 1.0, true]
        ].forEach(function(bd) { addBush(bd[0], bd[1], bd[2], bd[3]); });

        // ===== HEWAN KUCING 3D LUCU DI HALAMAN DEPAN, TAMAN & ROOFTOP =====
        function addGardenCat(cx, cy, cz, bodyHex, earHex, rotY, walkRadius) {
            var cg = new THREE.Group(); cg.position.set(cx, cy, cz); cg.rotation.y = rotY;
            var cMat = new THREE.MeshStandardMaterial({ color: bodyHex, roughness: 0.72 });
            var eInMat = new THREE.MeshStandardMaterial({ color: earHex || 0xfbcfe8, roughness: 0.65 });
            var cBody = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.24, 0.50), cMat); cBody.position.set(0, 0.24, 0);
            var cHead = new THREE.Mesh(new THREE.SphereGeometry(0.165, 12, 10), cMat); cHead.position.set(0, 0.36, 0.26);
            var earGeo = new THREE.ConeGeometry(0.065, 0.14, 4);
            var earL = new THREE.Mesh(earGeo, cMat); earL.position.set(-0.10, 0.50, 0.25); earL.rotation.z = 0.22;
            var earR = new THREE.Mesh(earGeo, cMat); earR.position.set(0.10, 0.50, 0.25); earR.rotation.z = -0.22;
            var nose = new THREE.Mesh(new THREE.SphereGeometry(0.025, 6, 6), eInMat); nose.position.set(0, 0.34, 0.415);
            var eyeL = new THREE.Mesh(new THREE.SphereGeometry(0.022, 6, 6), new THREE.MeshBasicMaterial({ color: 0x0f172a })); eyeL.position.set(-0.06, 0.39, 0.39);
            var eyeR = eyeL.clone(); eyeR.position.x = 0.06;
            // 4 kaki kucing berengsel pinggul (bisa melangkah natural saat berjalan!) + ekor melengkung
            var legPivots = [];
            [[-0.10, 0.16], [0.10, 0.16], [-0.10, -0.16], [0.10, -0.16]].forEach(function(lp) {
                var pivot = new THREE.Group();
                pivot.position.set(lp[0], 0.16, lp[1]);
                var leg = new THREE.Mesh(new THREE.CylinderGeometry(0.042, 0.036, 0.15, 8), cMat);
                leg.position.set(0, -0.075, 0);
                var foot = new THREE.Mesh(new THREE.SphereGeometry(0.040, 8, 6), cMat);
                foot.scale.set(1.0, 0.62, 1.25);
                foot.position.set(0, -0.142, 0.012);
                pivot.add(leg, foot);
                cg.add(pivot);
                legPivots.push(pivot);
            });
            var tailPivot = new THREE.Group(); tailPivot.position.set(0, 0.28, -0.25);
            var tail = new THREE.Mesh(new THREE.CylinderGeometry(0.028, 0.038, 0.38, 8), cMat);
            tail.position.set(0, 0.16, -0.06); tail.rotation.x = -0.45;
            tailPivot.add(tail);
            cg.add(cBody, cHead, earL, earR, nose, eyeL, eyeR, tailPivot);
            cg.scale.set(1.24, 1.24, 1.24);
            cg.traverse(function(obj) { obj.frustumCulled = false; });
            mScene.add(cg);
            mCats.push({ grp: cg, tail: tailPivot, legs: legPivots, cx: cx, cy: cy, cz: cz, r: walkRadius || 0, phase: 0 });
        }
        // Ditempatkan di area terbuka bebas semak/pilar/lampu agar tidak pernah tenggelam atau menghilang!
        addGardenCat(6.8, 0.04, 23.8, 0xf59e0b, 0xfda4af, -0.8, 0.75);  // Kucing Oyen di halaman depan
        addGardenCat(-5.4, 0.04, -29.6, 0xf8fafc, 0xfbcfe8, 0.6, 0.75); // Kucing Putih di samping plaza air mancur
        addGardenCat(14.5, 6.50, -5.8, 0x94a3b8, 0xfda4af, 0.2, 0.85);  // Kucing Abu santai di Rooftop Cafe!

        [[-4.2, 16.5, 1.0], [4.2, 16.5, 1.0], [-4.8, 23.5, 1.05], [4.8, 23.5, 1.05],
         [-3.4, -18.8, 0.95], [3.4, -18.8, 0.95], [-6.2, -39.0, 1.05], [6.2, -39.0, 1.05]
        ].forEach(function(pd) { addOutdoorFlowerPot(pd[0], pd[1], pd[2]); });

        // Bangku & Lampu Taman di sekeliling Air Mancur
        addBench(-6.8, -26.5, Math.PI / 2, darkWoodMat);
        addBench(6.8, -26.5, -Math.PI / 2, darkWoodMat);
        [[-4.8, -21.2], [4.8, -21.2], [-4.8, -32.2], [4.8, -32.2]].forEach(function(lp) {
            var post = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.12, 3.2, 8), new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.5 }));
            post.position.set(lp[0], 1.6, lp[1]);
            var bulb = new THREE.Mesh(new THREE.SphereGeometry(0.24, 10, 8), lampGlowMat);
            bulb.position.set(lp[0], 3.3, lp[1]);
            mScene.add(post, bulb);
        });

        // Awan bergerak di langit taman
        var cloudMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.9 });
        [[-14, 15, -36], [-2, 17, -48], [13, 14, -42], [20, 18, -34], [-22, 16, -45]].forEach(function(cp, ci) {
            var cg = new THREE.Group();
            for (var p = 0; p < 4; p++) {
                var puff = new THREE.Mesh(new THREE.SphereGeometry(1.5 + (p % 2) * 0.6, 9, 7), cloudMat);
                puff.position.set((p - 1.5) * 1.4, (p % 2) * 0.45, 0);
                cg.add(puff);
            }
            cg.position.set(cp[0], cp[1], cp[2]);
            mScene.add(cg);
            mClouds.push({ mesh: cg, speed: 0.015 + ci * 0.004 });
        });

        // 10 Kupu-Kupu 3D Bermotif Asli Berterbangan di Taman & Sekitar Panggung
        var bfShape = new THREE.Shape();
        bfShape.moveTo(0, 0.02); bfShape.bezierCurveTo(0.14, 0.24, 0.34, 0.22, 0.29, 0.02);
        bfShape.bezierCurveTo(0.25, -0.05, 0.13, -0.03, 0.07, -0.05);
        bfShape.bezierCurveTo(0.21, -0.10, 0.23, -0.24, 0.08, -0.22);
        bfShape.bezierCurveTo(0.02, -0.20, 0.01, -0.08, 0, -0.04);
        var bfGeo = new THREE.ExtrudeGeometry(bfShape, { depth: 0.014, bevelEnabled: false });
        bfGeo.rotateX(Math.PI / 2);
        var bpa = bfGeo.attributes.position, buv = new Float32Array(bpa.count * 2);
        for (var u = 0; u < bpa.count; u++) {
            buv[u * 2] = Math.min(1, Math.max(0, bpa.getX(u) / 0.31));
            buv[u * 2 + 1] = Math.min(1, Math.max(0, (0.23 - bpa.getZ(u)) / 0.46));
        }
        bfGeo.setAttribute('uv', new THREE.BufferAttribute(buv, 2));
        var bfBodyM = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.55 });
        var bfPal = [
            ['#f472b6','#fbcfe8','#fef08a'], ['#facc15','#fef08a','#fb7185'],
            ['#38bdf8','#bae6fd','#fde047'], ['#a78bfa','#ddd6fe','#f9a8d4']
        ];
        // 14 Kupu-Kupu 3D Bermotif Asli Terbang Bebas di Halaman Depan, Taman, Air Mancur & Panggung
        for (var bfi = 0; bfi < 14; bfi++) {
            var bg = new THREE.Group();
            var body = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.014, 0.24, 6), bfBodyM); body.rotation.x = Math.PI / 2;
            var pal = bfPal[bfi % bfPal.length];
            var wM = new THREE.MeshStandardMaterial({ map: makeButterflyWingTexture(pal[0], pal[1], pal[2]), side: THREE.DoubleSide, roughness: 0.4 });
            var wR = new THREE.Mesh(bfGeo, wM), wL = new THREE.Mesh(bfGeo, wM); wL.scale.x = -1;
            bg.add(body, wR, wL);
            var bscl = 1.05 + (bfi % 4) * 0.16;
            bg.scale.set(bscl, bscl, bscl);
            var isFront = bfi >= 10;
            var startX = (Math.random() - 0.5) * (isFront ? 18 : 26);
            var startY = 1.4 + Math.random() * 2.8;
            var startZ = isFront ? (17 + Math.random() * 14) : (-18 - Math.random() * 24);
            bg.position.set(startX, startY, startZ);
            mScene.add(bg);
            mButterflies.push({
                grp: bg, wL: wL, wR: wR,
                x: startX, y: startY, z: startZ,
                vx: 0, vy: 0, vz: 0,
                tx: startX, ty: startY, tz: startZ,
                isFront: isFront,
                waitTimer: Math.random() * 2,
                phase: Math.random() * Math.PI * 2,
                flapSpd: 10 + Math.random() * 6,
                maxSpd: 0.028 + Math.random() * 0.025
            });
        }

        // Kontrol Drag Menoleh & Raycaster Klik/Tap Lukisan
        var dragPtr = null, lastX = 0, lastY = 0, movedDist = 0;
        var raycaster = new THREE.Raycaster(), pointerNDC = new THREE.Vector2();
        canvasEl.addEventListener('pointerdown', function(e) {
            dragPtr = e.pointerId; lastX = e.clientX; lastY = e.clientY; movedDist = 0;
            if (canvasEl.setPointerCapture) canvasEl.setPointerCapture(e.pointerId);
        });
        canvasEl.addEventListener('pointermove', function(e) {
            if (dragPtr !== e.pointerId) return;
            var dx = e.clientX - lastX, dy = e.clientY - lastY;
            movedDist += Math.hypot(dx, dy);
            targetYaw += dx * 0.0046;
            targetPitch = Math.max(-0.55, Math.min(0.45, targetPitch + dy * 0.0036));
            lastX = e.clientX; lastY = e.clientY;
        });
        canvasEl.addEventListener('pointerup', function(e) {
            if (dragPtr !== e.pointerId) return;
            dragPtr = null;
            if (movedDist < 5 && mPhotoBoothHits.length > 0) {
                var rect = canvasEl.getBoundingClientRect();
                pointerNDC.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
                pointerNDC.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
                raycaster.setFromCamera(pointerNDC, mCamera);
                var hits = raycaster.intersectObjects(mPhotoBoothHits, false);
                if (hits.length > 0 && hits[0].object.userData.externalUrl && hits[0].distance <= 9.5) {
                    // Pastikan tidak terhalang dinding gedung, pohon, atau objek lain di depan photobooth!
                    var allHits = raycaster.intersectObjects(mScene.children, true);
                    var firstHit = null;
                    for (var hi = 0; hi < allHits.length; hi++) {
                        if (allHits[hi].object.visible) { firstHit = allHits[hi]; break; }
                    }
                    if (firstHit && firstHit.object.userData && firstHit.object.userData.externalUrl) {
                        window.open(firstHit.object.userData.externalUrl, '_blank', 'noopener,noreferrer');
                    }
                }
            }
        });
        canvasEl.addEventListener('pointercancel', function() { dragPtr = null; });
        window.addEventListener('resize', function() {
            if (!mRunning || !mRenderer || !mCamera) return;
            mCamera.aspect = canvasEl.clientWidth / Math.max(1, canvasEl.clientHeight);
            mCamera.updateProjectionMatrix();
            mRenderer.setSize(canvasEl.clientWidth, canvasEl.clientHeight, false);
        }, { passive: true });
    }

    window.museumGoZone = function(zone) {
        rsStair = null; rsFloor = 1;
        if (zone === 'outside') {
            targetPos = { x: 0, y: 2.45, z: 31.2 }; targetYaw = 0; targetPitch = 0.04;
        } else if (zone === 'entrance') {
            targetPos = { x: 0, y: 2.25, z: 12.0 }; targetYaw = 0; targetPitch = -0.02;
        } else if (zone === 'about') {
            targetPos = { x: -5.8, y: 2.25, z: 8.9 }; targetYaw = Math.PI / 2; targetPitch = -0.02;
        } else if (zone === 'center') {
            targetPos = { x: 0, y: 2.25, z: -0.2 }; targetYaw = 0; targetPitch = -0.03;
        } else if (zone === 'basic') {
            targetPos = { x: -10.0, y: 2.25, z: -6.0 }; targetYaw = Math.PI / 2; targetPitch = -0.02;
        } else if (zone === 'premium') {
            targetPos = { x: 10.0, y: 2.25, z: -6.0 }; targetYaw = -Math.PI / 2; targetPitch = -0.02;
        } else if (zone === 'garden') {
            targetPos = { x: 0, y: 2.45, z: -19.0 }; targetYaw = 0; targetPitch = -0.04;
        } else if (zone === 'photobooth') {
            targetPos = { x: 6.4, y: 2.35, z: -24.8 }; targetYaw = -0.78; targetPitch = 0.02;
        } else if (zone === 'rooftop') {
            targetPos = { x: 14.6, y: 8.79, z: 0.4 }; targetYaw = 0; targetPitch = -0.05;
        } else if (zone === 'stands') {
            targetPos = { x: -48.0, y: 2.45, z: 7.5 }; targetYaw = 0; targetPitch = -0.03;
        } else if (zone === 'rusun') {
            targetPos = { x: -38.4, y: 2.85, z: -12.0 }; targetYaw = 0; targetPitch = 0.08;
        }
    };

    function clampMuseumPosition(prevX, prevZ, nx, nz) {
        var inStairBand = (prevX >= 22.15 && prevX <= 24.75 && prevZ >= -15.0 && prevZ <= 2.9);
        var inRoofBand = (targetPos.y > 5.2 && prevX >= 7.2 && prevX <= 22.3 && prevZ >= -15.0 && prevZ <= 2.5);

        // Satu zona L menyatu: Rooftop + Landing Atas + Ruang Tangga Kaca (tanpa celah buntu/nyangkut!)
        if (inStairBand || inRoofBand) {
            // Keluar lewat kaki bawah tangga kembali ke halaman luar
            if (inStairBand && !inRoofBand && nz > 2.6 && targetPos.y < 3.5) {
                return { x: Math.min(24.60, Math.max(22.25, nx)), z: nz };
            }
            var tX = Math.max(7.6, Math.min(24.60, nx));
            var tZ = Math.max(-14.6, Math.min(2.8, nz));

            if (tX > 22.20) {
                // Bukaan pintu atas tangga ke rooftop: z = -14.6 .. -11.25 (sesuai akhir pagar rrOut!)
                if (tZ > -11.25) {
                    if (prevX <= 22.20) {
                        tX = 22.00;
                    } else {
                        tX = Math.max(22.45, tX);
                    }
                }
            } else {
                tZ = Math.max(-14.4, Math.min(2.15, tZ));
                if (prevX > 22.20 && prevZ > -11.25) {
                    tX = 22.45;
                }
            }
            return { x: tX, z: tZ };
        }

        // Batas luar dunia luas agar bisa berjalan mengelilingi 360° museum + taman batu + area stand!
        nz = Math.max(-46.5, Math.min(36.0, nz));
        nx = Math.max(-58.5, Math.min(31.0, nx));

        // === ZONA INTERIOR RUSUNAWA 3 LANTAI (SESUAI DENAH + SKALA LEGA rsSc + BALKON L2/L3 BISA DIJALANI!) ===
        var rsLX = (prevX - rsX) / rsSc, rsLZ = (prevZ - rsZ) / rsSc;
        var rsNLX = (nx - rsX) / rsSc, rsNLZ = (nz - rsZ) / rsSc;
        var inRusunBalcPrev = (rsFloor >= 2 && Math.abs(rsLX) <= 3.95 && rsLZ > 4.20 && rsLZ <= 8.85);
        var inRusunPrev = ((Math.abs(rsLX) <= 13.28 && rsLZ >= -4.48 && rsLZ <= 4.52) || inRusunBalcPrev);

        if (inRusunPrev || rsStair !== null) {
            // Keluar mulus lewat pintu kaca depan Lantai 1 ke teras bawah
            if (rsStair === null && rsFloor === 1 && Math.abs(rsNLX) < 1.38 && rsNLZ > 4.12) {
                return { x: rsX + Math.max(-1.34, Math.min(1.34, rsNLX)) * rsSc, z: rsZ + rsNLZ * rsSc };
            }

            // Sedang di luar di atas Teras / Balkon Lantai 2 atau Lantai 3
            if (rsStair === null && rsFloor >= 2 && rsLZ > 4.20) {
                var inBalcDoor = (Math.abs(rsNLX) < 1.26);
                rsNLX = Math.max(-3.72, Math.min(3.72, rsNLX));
                rsNLZ = Math.min(8.52, rsNLZ);
                if (rsNLZ < 4.55 && !inBalcDoor) rsNLZ = 4.55;
                return { x: rsX + rsNLX * rsSc, z: rsZ + rsNLZ * rsSc };
            }

            if (rsStair !== null) {
                var isLeft = rsStair[0] === 'L';
                var isUp12 = rsStair.slice(1) === '12';
                var absX = Math.max(9.92, Math.min(13.02, Math.abs(rsNLX)));
                var prevAbsX = Math.abs(rsLX);
                // Sekat railing tengah di antara kedua jalur tangga (hanya pada z < 3.25)
                if (rsNLZ < 3.25) {
                    if (prevAbsX > 11.49 && absX < 11.72) absX = 11.72;
                    else if (prevAbsX <= 11.49 && absX > 11.26) absX = 11.26;
                }
                rsNLX = isLeft ? -absX : absX;
                rsNLZ = Math.max(0.95, Math.min(4.24, rsNLZ));
                // Keluar kembali ke lorong di z < 1.05
                if (rsNLZ < 1.05) {
                    var onOuterLane = Math.abs(rsNLX) > 11.49;
                    rsFloor = onOuterLane ? (isUp12 ? 1 : 2) : (isUp12 ? 2 : 3);
                    rsStair = null;
                }
                return { x: rsX + rsNLX * rsSc, z: rsZ + rsNLZ * rsSc };
            }

            // Batas luar dinding gedung (di L2/L3 izinkan keluar lewat pintu kaca balkon tengah!)
            var outToBalc = (rsFloor >= 2 && Math.abs(rsNLX) < 1.26 && rsNLZ > 4.18);
            rsNLX = Math.max(-13.00, Math.min(13.00, rsNLX));
            rsNLZ = Math.max(-4.16, Math.min(outToBalc ? 8.52 : 4.18, rsNLZ));

            // Sisi utara (z < -0.95): boleh masuk lorong WC kiri & kanan (|x| 10.90..12.08), selain itu tertahan dinding kamar x.2..x.10
            if (rsNLZ < -0.95) {
                var inWcLeft  = (rsNLX >= -12.08 && rsNLX <= -10.90);
                var inWcRight = (rsNLX >=  10.90 && rsNLX <=  12.08);
                if (rsLZ >= -0.95) {
                    if (!inWcLeft && !inWcRight) rsNLZ = -0.95;
                } else {
                    if (rsLX < 0) rsNLX = Math.max(-12.08, Math.min(-10.90, rsNLX));
                    else rsNLX = Math.max(10.90, Math.min(12.08, rsNLX));
                }
            }

            // Sisi selatan (z > 0.85): area Kosong tengah (|x| < 2.95) bebas; kamar 3.11 bisa dimasuki di Lt. 3; jalur tangga U-turn terbuka sesuai lantai!
            if (rsNLZ > 0.85) {
                var wasInKosong = (rsLZ > 0.85 && Math.abs(rsLX) < 2.95);
                var wasIn311 = (rsFloor === 3 && rsLZ > 0.85 && rsLX >= -9.55 && rsLX <= -6.60);
                var inKosong = (Math.abs(rsNLX) < 2.95);
                var inDoor311 = (rsFloor === 3 && rsNLX >= -7.78 && rsNLX <= -6.94);
                var inStairOuter = (Math.abs(rsNLX) >= 11.72 && Math.abs(rsNLX) <= 13.00);
                var inStairInner = (Math.abs(rsNLX) >=  9.92 && Math.abs(rsNLX) <= 11.26);
                if (wasInKosong) {
                    rsNLX = Math.max(-2.90, Math.min(2.90, rsNLX));
                } else if (wasIn311) {
                    // Bebas jalan di dalam Kamar 3.11, keluar lewat pintu (-7.78..-6.94)
                    rsNLX = Math.max(-9.36, Math.min(-6.78, rsNLX));
                    rsNLZ = Math.min(4.10, rsNLZ);
                    if (rsNLZ < 1.38 && !inDoor311) rsNLZ = 1.38;
                } else if (inDoor311) {
                    // Masuk lurus dari lorong ke dalam Kamar 3.11
                } else if (inKosong) {
                    // Masuk lurus dari lorong ke area Kosong
                } else if (rsNLZ > 1.18 && inStairOuter && (rsFloor === 1 || rsFloor === 2)) {
                    rsStair = (rsNLX < 0 ? 'L' : 'R') + (rsFloor === 1 ? '12' : '23');
                } else if (rsNLZ > 1.18 && inStairInner && (rsFloor === 2 || rsFloor === 3)) {
                    rsStair = (rsNLX < 0 ? 'L' : 'R') + (rsFloor === 2 ? '12' : '23');
                } else if (!(inStairOuter && (rsFloor === 1 || rsFloor === 2)) && !(inStairInner && (rsFloor === 2 || rsFloor === 3))) {
                    rsNLZ = 0.85;
                }
            }
            return { x: rsX + rsNLX * rsSc, z: rsZ + rsNLZ * rsSc };
        }

        // Deteksi apakah user berada di dalam bangunan (Lorong / Tentang / Aula / Basic / Premium)
        var inHallPrev = (prevZ >= 3.5 && prevZ <= 14.5 && prevX >= -3.2 && prevX <= 3.2);
        var inAboutPrev = (prevZ >= 4.2 && prevZ <= 13.6 && prevX >= -15.0 && prevX < -3.2);
        var inMainPrev = (prevZ >= -15.5 && prevZ <= 3.5 && Math.abs(prevX) <= 7.0);
        var inBasicPrev = (prevZ >= -14.5 && prevZ <= 2.5 && prevX >= -22.0 && prevX <= -7.0);
        var inPremPrev = (prevZ >= -14.5 && prevZ <= 2.5 && prevX >= 7.0 && prevX <= 22.0);
        var wasInside = (inHallPrev || inAboutPrev || inMainPrev || inBasicPrev || inPremPrev);

        if (wasInside) {
            // Dinding depan lorong <-> jalan luar (pintu x: -2.2 .. +2.2)
            if (inHallPrev && nz > 13.8 && Math.abs(nx) >= 2.15) nz = 13.8;
            // Dinding kiri lorong <-> Ruang Tentang SimpulTemu (x = -3.2, pintu z: 6.8 .. 10.4)
            var inAboutDoor = (nz > 6.8 && nz < 10.4);
            if (inHallPrev && !inAboutDoor && nz > 3.5 && nz <= 14.5) {
                nx = Math.max(-2.35, Math.min(2.35, nx));
            } else if (inHallPrev && inAboutDoor) {
                nx = Math.min(2.35, nx);
            }
            if (inAboutPrev) {
                nx = Math.max(-13.8, nx);
                nz = Math.max(5.2, Math.min(12.6, nz));
                if (!inAboutDoor && nx > -3.9) nx = -3.9;
            }
            // Dinding lorong <-> aula (z = 3.5, pintu x: -2.4 .. +2.4)
            if (!inAboutPrev && Math.abs(nx) >= 2.35 && ((prevZ >= 3.5 && nz < 4.1) || (prevZ < 3.5 && nz > 2.8))) {
                nz = prevZ >= 3.5 ? 4.1 : 2.8;
            }
            // Dinding aula <-> basic (x = -7.0) & premium (x = +7.0) (pintu z: -7.8 .. -4.2)
            if (nz <= 3.5 && nz >= -15.5) {
                var inSideDoor = (nz > -7.8 && nz < -4.2);
                if (!inSideDoor) {
                    if (prevX >= -7.0 && nx < -6.2) nx = -6.2;
                    else if (prevX < -7.0 && nx > -7.8) nx = -7.8;
                    if (prevX <= 7.0 && nx > 6.2) nx = 6.2;
                    else if (prevX > 7.0 && nx < 7.8) nx = 7.8;
                }
            }
            // Dinding luar Ruang Basic & Premium
            if (inBasicPrev) { nx = Math.max(-20.8, nx); nz = Math.max(-13.6, Math.min(1.6, nz)); }
            if (inPremPrev) { nx = Math.min(20.8, nx); nz = Math.max(-13.6, Math.min(1.6, nz)); }
            // Dinding belakang aula <-> taman luar (z = -15.5, pintu x: -2.6 .. +2.6)
            if (inMainPrev && Math.abs(nx) >= 2.55 && nz < -14.8) nz = -14.8;
            // Pedestal monumen di tengah aula (0, -6.0)
            var dxP = nx, dzP = nz + 6.0, distP = Math.hypot(dxP, dzP);
            if (distP < 1.95 && distP > 0.01) {
                nx = (dxP / distP) * 1.95; nz = -6.0 + (dzP / distP) * 1.95;
            }
        } else {
            var inFrontDoor = (Math.abs(nx) < 2.15 && nz >= 13.0);
            var inGardenDoor = (Math.abs(nx) < 2.55 && nz <= -14.0);
            if (!inFrontDoor && !inGardenDoor) {
                var hitWings = (Math.abs(nx) > 6.8 && Math.abs(nx) < 22.25 && nz > -15.5 && nz < 3.5);
                var hitAtrium = (Math.abs(nx) <= 7.8 && nz > -16.2 && nz < 4.2);
                var hitHall = (Math.abs(nx) <= 3.9 && nz >= 3.5 && nz < 15.2);
                var hitAbout = (nx >= -15.8 && nx <= -3.0 && nz >= 3.8 && nz <= 14.2);
                var inRusunDoor = (Math.abs((nx - rsX) / rsSc) < 1.38 && (nz - rsZ) / rsSc >= 3.9 && (nz - rsZ) / rsSc <= 5.6);
                var hitRusun = (!inRusunDoor && Math.abs((nx - rsX) / rsSc) <= 13.7 && (nz - rsZ) / rsSc >= -5.0 && (nz - rsZ) / rsSc <= 4.95);
                if (hitWings || hitAtrium || hitHall || hitAbout || hitRusun) {
                    nx = prevX; nz = prevZ;
                }
            }
            // Hindari menabrak kolam air mancur (0, -26.5)
            var dxF = nx, dzF = nz + 26.5, distF = Math.hypot(dxF, dzF);
            if (distF < 3.9 && distF > 0.01) {
                nx = (dxF / distF) * 3.9; nz = -26.5 + (dzF / distF) * 3.9;
            }
        }
        return { x: nx, z: nz };
    }

    function updateZoneLabel() {
        var txt = 'Halaman Luar • Bisa jalan keliling 360° mengitari gedung museum!';
        if (camPos.y > 6.0 && camPos.x > 0) txt = 'Atap Museum (Rooftop) • Pemandangan Taman, Air Mancur & Panggung Nikah';
        else if (Math.abs((camPos.x - rsX) / rsSc) <= 13.35 && (camPos.z - rsZ) / rsSc >= -4.6 && (camPos.z - rsZ) / rsSc <= (rsFloor >= 2 ? 8.8 : 4.6)) {
            if (rsStair !== null) {
                var stSideTxt = rsStair[0] === 'L' ? 'Tangga Kiri' : 'Tangga Kanan';
                var stFlrTxt = rsStair.slice(1) === '12' ? 'Lt. 1 ↔ Lt. 2' : 'Lt. 2 ↔ Lt. 3';
                txt = stSideTxt + ' Rusunawa • ' + stFlrTxt;
            } else if (rsFloor >= 2 && (camPos.z - rsZ) / rsSc > 4.6) {
                txt = 'Teras / Balkon Lantai ' + rsFloor + ' Rusunawa • Pemandangan Taman & Area Stand';
            } else if (rsFloor === 3 && (camPos.x - rsX) / rsSc >= -9.65 && (camPos.x - rsX) / rsSc <= -6.50 && (camPos.z - rsZ) / rsSc >= 1.15) {
                txt = 'Kamar 3.11 • 2 Kasur Lantai, 3 Lemari, Meja Belajar & Meja Medium';
            } else {
                txt = 'Rusunawa Lt. ' + rsFloor + ' • Kamar ' + rsFloor + '.1–' + rsFloor + '.11 • WC 1–8 Kiri & Kanan';
            }
        }
        else if (camPos.z < -26.0 && camPos.x < -17.0) txt = 'Area Rusunawa 3 Lantai • Masuk lewat pintu kaca depan!';
        else if (camPos.z < -15.5) txt = 'Taman Luar • Air Mancur, Panggung Nikah & Kupu-Kupu 3D';
        else if (camPos.x < -40.6 && camPos.z >= -12.5 && camPos.z <= 6.5) txt = 'Area Kuliner & Stand • 8 Stand Seng (Oranye, Merah Tua & Navy)';
        else if (camPos.x >= -36.8 && camPos.x <= -27.3 && camPos.z >= -14.0 && camPos.z <= 6.0) txt = 'Taman Santai Batu • 3 Set Meja & Kursi Batu Bundar';
        else if (camPos.x < -22.2 || camPos.x > 22.2) txt = 'Jalan Samping Museum • Terus berjalan untuk mengelilingi gedung';
        else if (camPos.x >= -15.0 && camPos.x < -3.2 && camPos.z >= 4.2 && camPos.z <= 13.6) txt = 'Ruang Tentang SimpulTemu • Gulungan Kertas Kuno Visi, Misi & Keunggulan';
        else if (camPos.x < -7.0 && camPos.z >= -14.6 && camPos.z <= 2.6) txt = 'Ruang Basic • Koleksi Tema Gratis';
        else if (camPos.x > 7.0 && camPos.z >= -14.6 && camPos.z <= 2.6) txt = 'Ruang Premium • Koleksi Tema Eksklusif Rp59.000';
        else if (camPos.z <= 3.5 && camPos.z >= -15.5 && Math.abs(camPos.x) <= 7.0) txt = 'Aula Utama • Ikuti panah kiri (Basic), kanan (Premium), atau lurus (Taman)';
        else if (camPos.z <= 14.5 && Math.abs(camPos.x) <= 3.2) txt = 'Lorong Masuk • Kiri ke Tentang SimpulTemu, Lurus ke Aula Utama';
        if (txt !== lastZoneHint && zoneLabelEl) {
            lastZoneHint = txt;
            zoneLabelEl.textContent = txt;
        }
    }

        var mZoneTick = 0;
        var mLastNow = 0;
        function renderMuseumLoop(now) {
        if (!mRunning) return;
        mAnimId = requestAnimationFrame(renderMuseumLoop);
        if (document.hidden) { mLastNow = now; return; }
        var dt = mLastNow ? Math.min(0.08, Math.max(0.008, (now - mLastNow) * 0.001)) : (1 / 60);
        mLastNow = now;
        var t = now * 0.001;

        var moveSpeed = 4.6 * dt;
        var sinY = Math.sin(camYaw), cosY = Math.cos(camYaw);
        var nx = targetPos.x, nz = targetPos.z;
        var moveX = joyVec.x + (walkState.right ? 1 : 0) - (walkState.left ? 1 : 0);
        var moveZ = joyVec.y + (walkState.forward ? 1 : 0) - (walkState.backward ? 1 : 0);
        var moveMag = Math.hypot(moveX, moveZ);
        if (moveMag > 1) { moveX /= moveMag; moveZ /= moveMag; }
        var isWalking = moveMag > 0.08;
        if (isWalking) {
            nx += (cosY * moveX - sinY * moveZ) * moveSpeed;
            nz += (-sinY * moveX - cosY * moveZ) * moveSpeed;
        }
        var clamped = clampMuseumPosition(targetPos.x, targetPos.z, nx, nz);
        targetPos.x = clamped.x; targetPos.z = clamped.z;

        var posSmooth = 1 - Math.exp(-8.5 * dt);
        var rotSmooth = 1 - Math.exp(-10.0 * dt);
        camPos.x += (targetPos.x - camPos.x) * posSmooth;
        camPos.y += (targetPos.y - camPos.y) * posSmooth;
        camPos.z += (targetPos.z - camPos.z) * posSmooth;
        camYaw += (targetYaw - camYaw) * rotSmooth;
        camPitch += (targetPitch - camPitch) * rotSmooth;

        // Ketinggian kamera mulus: ruang tangga kaca museum, interior 3 lantai Rusunawa, atau halaman luar
        var onStairs = (targetPos.x >= 22.20 && targetPos.x <= 24.85 && targetPos.z <= 2.6 && targetPos.z >= -15.0);
        var onRoof = (targetPos.y > 5.2 && targetPos.x >= 7.2 && targetPos.x <= 22.25 && targetPos.z <= 2.5 && targetPos.z >= -15.0);
        var rLX = (targetPos.x - rsX) / rsSc, rLZ = (targetPos.z - rsZ) / rsSc;
        var inRusunBox = (Math.abs(rLX) <= 13.32 && rLZ >= -4.50 && rLZ <= (rsFloor >= 2 ? 8.80 : 4.55));
        if (onStairs) {
            var sFrac = Math.max(0, Math.min(1, (2.0 - targetPos.z) / 15.0));
            targetPos.y = 2.35 + sFrac * 6.44;
        } else if (onRoof) {
            targetPos.y = 8.79;
        } else if (rsStair !== null) {
            var st12 = rsStair.slice(1) === '12';
            var yBot = st12 ? 0.44 : 4.16;
            var yTop = st12 ? 4.16 : 7.80;
            var yMid = (yBot + yTop) / 2;
            var stFrac = Math.max(0, Math.min(1, (rLZ - 1.15) / 2.30));
            if (rLZ >= 3.45) {
                targetPos.y = yMid + 2.00;
            } else if (Math.abs(rLX) > 11.49) {
                targetPos.y = yBot + stFrac * (yMid - yBot) + 2.00;
            } else {
                targetPos.y = yMid + (1 - stFrac) * (yTop - yMid) + 2.00;
            }
        } else if (inRusunBox) {
            targetPos.y = (rsFloor === 1 ? 0.44 : (rsFloor === 2 ? 4.16 : 7.80)) + 2.00;
        } else if (targetPos.z > 14.5 || targetPos.z < -15.5) {
            targetPos.y = 2.45;
        } else {
            targetPos.y = 2.25;
        }

        // Efek langkah kaki manusia santai & halus (tanpa bergetar) + suara langkah sintetis
        var targetBobY = 0, targetBobX = 0;
        if (isWalking) {
            stepPhase += 0.115;
            var sinStep = Math.sin(stepPhase);
            targetBobY = sinStep * 0.032;
            targetBobX = Math.cos(stepPhase * 0.5) * 0.018;
            var curSign = sinStep >= 0 ? 1 : -1;
            if (curSign !== lastStepSign) {
                lastStepSign = curSign;
                var surf = (camPos.z > 14.5 || camPos.z < -15.5) ? 'outdoor' : (Math.abs(camPos.x) > 7.0 ? 'wood' : 'marble');
                playFootstepSound(surf);
            }
        }
        curBobY += (targetBobY - curBobY) * 0.14;
        curBobX += (targetBobX - curBobX) * 0.14;

        mCamera.position.set(camPos.x + curBobX, camPos.y + curBobY, camPos.z);
        mCamera.rotation.order = 'YXZ';
        mCamera.rotation.y = camYaw;
        mCamera.rotation.x = camPitch;
        if ((++mZoneTick % 6) === 0) updateZoneLabel();

        if (mVendor) {
            var dVend = Math.hypot(camPos.x - mVendor.worldX, camPos.z - mVendor.worldZ);
            var nearVendor = dVend < 6.8;
            mVendor.standT += ((nearVendor ? 1 : 0) - mVendor.standT) * 0.10;
            // Transisi duduk -> berdiri menyambut saat kita mendekat
            mVendor.body.position.y = mVendor.standT * 0.24;
            mVendor.legL.rotation.x = -(1 - mVendor.standT) * 1.15;
            mVendor.legR.rotation.x = -(1 - mVendor.standT) * 1.15;
            mVendor.legL.position.z = (1 - mVendor.standT) * 0.20;
            mVendor.legR.position.z = (1 - mVendor.standT) * 0.20;
            if (mVendor.shoeL && mVendor.shoeR) {
                mVendor.shoeL.position.z = 0.22 + (1 - mVendor.standT) * 0.26;
                mVendor.shoeR.position.z = 0.22 + (1 - mVendor.standT) * 0.26;
            }
            mVendor.armR.rotation.z = nearVendor ? (2.3 + Math.sin(t * 6.5) * 0.35) : 0.15;
            if (mVendor.handR) {
                mVendor.handR.position.set(
                    nearVendor ? 0.30 + Math.sin(mVendor.armR.rotation.z) * 0.26 : 0.30,
                    nearVendor ? 1.18 + Math.cos(mVendor.armR.rotation.z) * 0.08 : 0.68,
                    0
                );
            }
            mVendor.bubble.material.opacity = mVendor.standT;
            mVendor.bubble.position.y = 2.86 + mVendor.standT * 0.26 + Math.sin(t * 2.6) * 0.04;
        }
        if (mBoomGate) {
            var dGate = Math.hypot(camPos.x - mBoomGate.x, camPos.z - mBoomGate.z);
            var targetAng = dGate < 6.5 ? 1.32 : 0.58;
            mBoomGate.ang += (targetAng - mBoomGate.ang) * 0.06;
            mBoomGate.pivot.rotation.z = mBoomGate.ang;
        }
        if (mRusunDoors) {
            var dRsDoor = Math.hypot(camPos.x - mRusunDoors.worldX, camPos.z - mRusunDoors.worldZ);
            var tgtOpen = dRsDoor < 7.2 ? 1 : 0;
            mRusunDoors.openT += (tgtOpen - mRusunDoors.openT) * 0.08;
            mRusunDoors.left.position.x  = -0.77 - mRusunDoors.openT * 1.48;
            mRusunDoors.right.position.x =  0.77 + mRusunDoors.openT * 1.48;
        }
        if (mRusunBalcDoors.length > 0) {
            for (var bdi = 0; bdi < mRusunBalcDoors.length; bdi++) {
                var bd = mRusunBalcDoors[bdi];
                var dBalc = (rsFloor === bd.floor) ? Math.hypot(camPos.x - bd.worldX, camPos.z - bd.worldZ) : 99;
                var tgtB = dBalc < 4.2 ? 1 : 0;
                bd.openT += (tgtB - bd.openT) * 0.08;
                bd.left.position.x  = -0.67 - bd.openT * 1.25;
                bd.right.position.x =  0.67 + bd.openT * 1.25;
            }
        }
        if (mRoom311Door) {
            var d311 = (rsFloor === 3) ? Math.hypot(camPos.x - mRoom311Door.worldX, camPos.z - mRoom311Door.worldZ) : 99;
            var tgt311 = d311 < 2.8 ? 1 : 0;
            mRoom311Door.openT += (tgt311 - mRoom311Door.openT) * 0.10;
            mRoom311Door.pivot.rotation.y = mRoom311Door.openT * 1.38;
        }
        for (var ci = 0; ci < mCats.length; ci++) {
            var cat = mCats[ci];
            cat.tail.rotation.z = Math.sin(t * 4.5 + cat.phase) * 0.45;
            if (cat.r > 0) {
                var ct = t * 0.42 + cat.phase;
                var stride = t * 5.2 + cat.phase;
                var swing = Math.sin(stride) * 0.52;
                var nxC = cat.cx + Math.sin(ct) * cat.r;
                var nzC = cat.cz + Math.cos(ct) * cat.r;
                cat.grp.position.set(nxC, cat.cy + Math.abs(Math.sin(stride)) * 0.018, nzC);
                cat.grp.rotation.y = Math.atan2(Math.cos(ct), -Math.sin(ct));
                if (cat.legs && cat.legs.length === 4) {
                    // Gaya jalan diagonal alami: kiri-depan & kanan-belakang bareng, pasangan lainnya berlawanan
                    cat.legs[0].rotation.x = swing;
                    cat.legs[1].rotation.x = -swing;
                    cat.legs[2].rotation.x = -swing;
                    cat.legs[3].rotation.x = swing;
                }
            }
        }

        if (mSculpture) {
            mSculpture.rotation.y = t * 0.35;
        }
        for (var r = 0; r < mRippleRings.length; r++) {
            var rr = mRippleRings[r], rp = (t * 0.45 + rr.phase) % 1;
            var rs = 0.6 + rp * 2.6;
            rr.mesh.scale.set(rs, rs, rs);
            rr.mesh.material.opacity = (1 - rp) * 0.65;
        }
        for (var fa = 0; fa < mFountainArcs.length; fa++) {
            mFountainArcs[fa].mesh.material.opacity = 0.56 + Math.sin(t * 7.5 + mFountainArcs[fa].phase) * 0.22;
        }
        for (var d = 0; d < mWaterDrops.length; d++) {
            var dr = mWaterDrops[d], dp = (t * 1.15 + dr.phase) % 1;
            dr.mesh.position.set(
                Math.cos(dr.angle) * (0.08 + dp * dr.radius),
                dr.startY + Math.sin(dp * Math.PI) * dr.arcH - dp * dr.dropH,
                Math.sin(dr.angle) * (0.08 + dp * dr.radius)
            );
        }
        for (var bl = 0; bl < mStageBalloons.length; bl++) {
            mStageBalloons[bl].mesh.position.y = mStageBalloons[bl].baseY + Math.sin(t * 1.4 + mStageBalloons[bl].phase) * 0.16;
        }
        for (var cl = 0; cl < mClouds.length; cl++) {
            mClouds[cl].mesh.position.x += mClouds[cl].speed;
            if (mClouds[cl].mesh.position.x > 30) mClouds[cl].mesh.position.x = -30;
        }
        for (var b = 0; b < mButterflies.length; b++) {
            var bf = mButterflies[b];
            var dtx = bf.tx - bf.x, dty = bf.ty - bf.y, dtz = bf.tz - bf.z;
            var distT = Math.hypot(dtx, dty, dtz);
            bf.waitTimer -= 0.016;
            if (distT < 0.8 || bf.waitTimer <= 0) {
                bf.tx = (Math.random() - 0.5) * (bf.isFront ? 22 : 30);
                bf.ty = 1.1 + Math.random() * 3.8;
                bf.tz = bf.isFront ? (17 + Math.random() * 15) : (-17.5 - Math.random() * 25.5);
                bf.waitTimer = 3.0 + Math.random() * 4.5;
            }
            var inv = distT > 0.001 ? 1 / distT : 0;
            bf.vx += ((dtx * inv * bf.maxSpd) - bf.vx) * 0.035;
            bf.vy += ((dty * inv * bf.maxSpd) + Math.sin(t * 2.8 + bf.phase) * 0.008 - bf.vy) * 0.05;
            bf.vz += ((dtz * inv * bf.maxSpd) - bf.vz) * 0.035;
            bf.x += bf.vx; bf.y += bf.vy; bf.z += bf.vz;
            bf.grp.position.set(bf.x, bf.y, bf.z);
            if (Math.hypot(bf.vx, bf.vz) > 0.002) {
                bf.grp.rotation.y = Math.atan2(bf.vx, bf.vz);
            }
            bf.grp.rotation.x = Math.max(-0.35, Math.min(0.35, -bf.vy * 6));
            var flap = Math.sin(t * bf.flapSpd + bf.phase) * 0.88;
            bf.wR.rotation.z = flap; bf.wL.rotation.z = -flap;
        }

        mRenderer.render(mScene, mCamera);
    }

    window.openMuseum3D = function() {
        if (!modalEl) return;
        modalEl.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        initMuseumScene();
        if (mRenderer && mCamera && canvasEl) {
            mCamera.aspect = canvasEl.clientWidth / Math.max(1, canvasEl.clientHeight);
            mCamera.updateProjectionMatrix();
            mRenderer.setSize(canvasEl.clientWidth, canvasEl.clientHeight, false);
        }
        window.museumGoZone('outside');
        mRunning = true;
        renderMuseumLoop(performance.now());
    };

    var joyEl = document.getElementById('museum-joystick');
    var joyKnob = document.getElementById('museum-joystick-knob');
    var joyPtr = null;
    function resetMuseumJoystick() {
        joyPtr = null;
        joyVec.x = 0; joyVec.y = 0;
        if (joyEl) joyEl.classList.remove('is-active');
        if (joyKnob) joyKnob.style.transform = 'translate(0px, 0px)';
    }
    function updateMuseumJoystick(clientX, clientY) {
        if (!joyEl || !joyKnob) return;
        var rect = joyEl.getBoundingClientRect();
        var cx = rect.left + rect.width / 2;
        var cy = rect.top + rect.height / 2;
        var maxR = Math.max(18, rect.width * 0.34);
        var dx = clientX - cx, dy = clientY - cy;
        var dist = Math.hypot(dx, dy);
        if (dist > maxR) { dx = (dx / dist) * maxR; dy = (dy / dist) * maxR; }
        joyKnob.style.transform = 'translate(' + dx.toFixed(1) + 'px, ' + dy.toFixed(1) + 'px)';
        joyVec.x = dx / maxR;
        joyVec.y = -dy / maxR;
    }
    if (joyEl) {
        joyEl.addEventListener('pointerdown', function(e) {
            e.preventDefault(); e.stopPropagation();
            joyPtr = e.pointerId;
            joyEl.classList.add('is-active');
            if (joyEl.setPointerCapture) joyEl.setPointerCapture(e.pointerId);
            updateMuseumJoystick(e.clientX, e.clientY);
        });
        joyEl.addEventListener('pointermove', function(e) {
            if (joyPtr !== e.pointerId) return;
            e.preventDefault(); e.stopPropagation();
            updateMuseumJoystick(e.clientX, e.clientY);
        });
        joyEl.addEventListener('pointerup', function(e) {
            if (joyPtr === e.pointerId) resetMuseumJoystick();
        });
        joyEl.addEventListener('pointercancel', resetMuseumJoystick);
    }

    window.closeMuseum3D = function() {
        if (!modalEl) return;
        modalEl.classList.add('hidden');
        document.body.style.overflow = '';
        mRunning = false;
        resetMuseumJoystick();
        if (mAnimId) cancelAnimationFrame(mAnimId);
    };

    document.querySelectorAll('[data-mwalk]').forEach(function(btn) {
        var dirKey = btn.getAttribute('data-mwalk');
        btn.addEventListener('pointerdown', function(e) { e.preventDefault(); walkState[dirKey] = true; });
        btn.addEventListener('pointerup', function() { walkState[dirKey] = false; });
        btn.addEventListener('pointerleave', function() { walkState[dirKey] = false; });
        btn.addEventListener('pointercancel', function() { walkState[dirKey] = false; });
    });

    window.addEventListener('keydown', function(e) {
        if (!mRunning) return;
        if (e.key === 'w' || e.key === 'W' || e.key === 'ArrowUp') walkState.forward = true;
        if (e.key === 's' || e.key === 'S' || e.key === 'ArrowDown') walkState.backward = true;
        if (e.key === 'a' || e.key === 'A' || e.key === 'ArrowLeft') walkState.left = true;
        if (e.key === 'd' || e.key === 'D' || e.key === 'ArrowRight') walkState.right = true;
        if (e.key === 'Escape') window.closeMuseum3D();
    });
    window.addEventListener('keyup', function(e) {
        if (e.key === 'w' || e.key === 'W' || e.key === 'ArrowUp') walkState.forward = false;
        if (e.key === 's' || e.key === 'S' || e.key === 'ArrowDown') walkState.backward = false;
        if (e.key === 'a' || e.key === 'A' || e.key === 'ArrowLeft') walkState.left = false;
        if (e.key === 'd' || e.key === 'D' || e.key === 'ArrowRight') walkState.right = false;
    });
})();
</script>
@endpush
