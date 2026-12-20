@extends('layouts.app')

@section('title', 'Katalog 20 Tema Undangan Pernikahan Digital Gratis & Premium - SimpulTemu')
@section('description', 'Jelajahi 20 pilihan desain dan template undangan pernikahan digital elegan, adat, minimalis, hingga modern. Coba demo live gratis dan sesuaikan undangan online pernikahanmu.')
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

/* Floating Draggable Bottom Sheet for Theme Catalog (Smartphone Only < 768px) */
@media (max-width: 767px) {
    .theme-sheet-overlay {
        position: fixed;
        inset: 0;
        background-color: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 35;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .theme-sheet-overlay.is-open {
        opacity: 1;
        pointer-events: auto;
    }

    .theme-catalog-sheet {
        position: fixed !important;
        left: 0;
        right: 0;
        bottom: 0;
        height: 86dvh;
        max-height: 86dvh;
        background-color: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-top: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 24px 24px 0 0;
        box-shadow: 0 -14px 40px rgba(15, 23, 42, 0.28), 0 -2px 12px rgba(15, 23, 42, 0.08);
        z-index: 40;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        padding: 0 !important;
        transform: translateY(58%);
        transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .theme-catalog-sheet.state-expanded {
        transform: translateY(0);
    }
    .theme-catalog-sheet.state-collapsed {
        transform: translateY(58%);
    }
    .theme-catalog-sheet.state-closed {
        transform: translateY(100%);
        pointer-events: none;
    }
    .theme-catalog-sheet.is-dragging {
        transition: none !important;
    }

    .theme-sheet-scroll-body {
        flex: 1 1 auto;
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        padding: 0.5rem 1rem 2rem;
    }
    .theme-catalog-sheet.state-collapsed .theme-sheet-scroll-body {
        overflow-y: hidden;
    }

    .theme-hero-mobile-pad {
        min-height: 100dvh !important;
        justify-content: flex-start !important;
        padding-top: 5.5rem !important;
        padding-bottom: 42dvh !important;
    }
}

@media (min-width: 768px) {
    .theme-sheet-overlay,
    .theme-sheet-handle,
    .theme-sheet-reopen-bar {
        display: none !important;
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
                        Tersedia 20 desain undangan eksklusif: 10 tema Basic gratis dan 10 tema Premium bernuansa mewah dengan audio real-time, sampul pembuka interaktif, dan tata letak elegan.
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

    <!-- Dark Transparent Overlay for Expanded Theme Sheet (Smartphone Only) -->
    <div id="themeSheetOverlay" class="theme-sheet-overlay md:hidden" aria-hidden="true"></div>

    <!-- Reopen Floating Pill when Sheet is Closed (Smartphone Only) -->
    <div id="themeSheetReopenBar" class="theme-sheet-reopen-bar hidden md:hidden fixed bottom-4 left-4 right-4 z-40 flex justify-center pointer-events-none">
        <button type="button" id="themeSheetReopenBtn" class="pointer-events-auto px-5 py-3 rounded-full bg-[#FF2E3A] hover:bg-[#E01E2A] text-white text-xs font-bold shadow-[0_10px_28px_rgba(255,46,58,0.4)] flex items-center gap-2 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
            </svg>
            <span>Lihat Katalog Tema (20)</span>
        </button>
    </div>

    <!-- Soft Top Gradient & Blur Fade Over Square Grid (Desktop) -->
    <div class="hidden md:block relative z-10 w-full h-16 -mb-16 pointer-events-none" style="background: linear-gradient(180deg, rgba(219, 246, 255, 0.88) 0%, rgba(242, 251, 255, 0.58) 45%, rgba(242, 251, 255, 0) 100%); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px);" aria-hidden="true"></div>

    <!-- Theme Cards Section (Static on Desktop, Floating Draggable Bottom Sheet on Smartphone) -->
    <div id="themeCatalogSheet" class="theme-catalog-sheet relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-14 sm:pb-20">
        <!-- Ornamen 2D Minimal di Belakang Card (z-0) -->
        <div class="hidden md:block absolute inset-0 pointer-events-none select-none overflow-visible z-0" aria-hidden="true">
            <svg class="playful-float-ornament absolute" style="top: 14%; left: -10px; width: 16px; height: 16px; animation-delay: -0.8s;" viewBox="0 0 24 24">
                <path fill="#FB7185" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            </svg>
            <svg class="playful-spin absolute" style="bottom: 6%; right: -6px; width: 17px; height: 17px; animation-duration: 6.8s;" viewBox="0 0 24 24">
                <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
            </svg>
        </div>
        <!-- Drag Handle & Header (Smartphone Only) -->
        <div id="themeSheetHandle" class="theme-sheet-handle md:hidden shrink-0 px-4 pt-3 pb-2.5 border-b border-slate-100 cursor-grab active:cursor-grabbing select-none touch-none">
            <div class="relative flex items-center justify-center mb-1.5">
                <span class="w-11 h-1.5 rounded-full" style="background-color: #64748B;"></span>
                <button type="button" id="themeSheetClose" class="absolute right-0 -top-0.5 w-7 h-7 rounded-full bg-slate-100 hover:bg-[#FF2E3A]/10 text-slate-500 hover:text-[#FF2E3A] flex items-center justify-center transition cursor-pointer" aria-label="Tutup daftar tema">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="font-heading font-bold text-slate-900">Koleksi 20 Tema Undangan</span>
            </div>
        </div>

        <div class="theme-sheet-scroll-body">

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

    // Ensure bottom sheet is visible/expanded when filter button is tapped on smartphone
    if (window.innerWidth < 768 && typeof window.setThemeSheetState === 'function') {
        const sheetEl = document.getElementById('themeCatalogSheet');
        if (sheetEl && sheetEl.classList.contains('state-closed')) {
            window.setThemeSheetState('collapsed');
        }
        const bodyEl = sheetEl ? sheetEl.querySelector('.theme-sheet-scroll-body') : null;
        if (bodyEl) bodyEl.scrollTop = 0;
    }
}

// Floating Draggable Bottom Sheet Controller for Theme Catalog (Smartphone Only)
(function () {
    const MOBILE_MAX_WIDTH = 767;
    const sheet = document.getElementById('themeCatalogSheet');
    const overlay = document.getElementById('themeSheetOverlay');
    const handle = document.getElementById('themeSheetHandle');
    const closeBtn = document.getElementById('themeSheetClose');
    const reopenBar = document.getElementById('themeSheetReopenBar');
    const reopenBtn = document.getElementById('themeSheetReopenBtn');

    if (!sheet || !overlay || !handle) return;

    let currentState = 'collapsed'; // 'expanded' | 'collapsed' | 'closed'
    let isDragging = false;
    let dragMoved = false;
    let startY = 0;
    let deltaY = 0;
    let baseY = 0;

    function isMobile() {
        return window.innerWidth <= MOBILE_MAX_WIDTH;
    }

    function getCollapsedY() {
        return Math.round(sheet.offsetHeight * 0.58);
    }

    function setThemeSheetState(state) {
        if (!isMobile()) {
            sheet.style.transform = '';
            sheet.classList.remove('state-expanded', 'state-collapsed', 'state-closed', 'is-dragging');
            overlay.classList.remove('is-open');
            if (reopenBar) reopenBar.classList.add('hidden');
            return;
        }

        currentState = state;
        sheet.style.transform = '';
        sheet.classList.remove('state-expanded', 'state-collapsed', 'state-closed', 'is-dragging');

        if (state === 'expanded') {
            sheet.classList.add('state-expanded');
            overlay.classList.add('is-open');
            if (reopenBar) reopenBar.classList.add('hidden');
        } else if (state === 'collapsed') {
            sheet.classList.add('state-collapsed');
            overlay.classList.remove('is-open');
            if (reopenBar) reopenBar.classList.add('hidden');
        } else {
            sheet.classList.add('state-closed');
            overlay.classList.remove('is-open');
            if (reopenBar) reopenBar.classList.remove('hidden');
        }
    }

    window.setThemeSheetState = setThemeSheetState;

    function beginDrag(y) {
        if (!isMobile()) return;
        isDragging = true;
        dragMoved = false;
        startY = y;
        deltaY = 0;
        baseY = currentState === 'collapsed' ? getCollapsedY() : 0;
        sheet.classList.add('is-dragging');
    }

    function moveDrag(y) {
        if (!isDragging || !isMobile()) return;
        const diff = y - startY;
        if (Math.abs(diff) > 4) dragMoved = true;
        deltaY = diff;
        const maxTranslate = sheet.offsetHeight;
        const nextY = Math.max(0, Math.min(maxTranslate, baseY + deltaY));
        sheet.style.transform = 'translateY(' + nextY + 'px)';
    }

    function finishDrag() {
        if (!isDragging || !isMobile()) return;
        isDragging = false;
        sheet.classList.remove('is-dragging');

        if (!dragMoved) {
            setThemeSheetState(currentState === 'expanded' ? 'collapsed' : 'expanded');
            return;
        }

        const finalY = baseY + deltaY;
        const collapsedY = getCollapsedY();
        const closeThreshold = Math.round(sheet.offsetHeight * 0.80);

        if (finalY > closeThreshold) {
            setThemeSheetState('closed');
        } else if (finalY > collapsedY * 0.55) {
            setThemeSheetState('collapsed');
        } else {
            setThemeSheetState('expanded');
        }
    }

    handle.addEventListener('touchstart', function (e) {
        if (e.target.closest('#themeSheetClose')) return;
        if (e.touches.length === 1) beginDrag(e.touches[0].clientY);
    }, { passive: true });

    window.addEventListener('touchmove', function (e) {
        if (isDragging && e.touches.length === 1) moveDrag(e.touches[0].clientY);
    }, { passive: true });

    window.addEventListener('touchend', finishDrag);

    handle.addEventListener('mousedown', function (e) {
        if (e.target.closest('#themeSheetClose')) return;
        beginDrag(e.clientY);
    });

    window.addEventListener('mousemove', function (e) {
        if (isDragging) moveDrag(e.clientY);
    });

    window.addEventListener('mouseup', finishDrag);

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            setThemeSheetState('closed');
        });
    }

    overlay.addEventListener('click', function () {
        setThemeSheetState('collapsed');
    });

    if (reopenBtn) {
        reopenBtn.addEventListener('click', function () {
            setThemeSheetState('expanded');
        });
    }

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            setThemeSheetState('collapsed');
        } else if (
            !sheet.classList.contains('state-expanded') &&
            !sheet.classList.contains('state-collapsed') &&
            !sheet.classList.contains('state-closed')
        ) {
            setThemeSheetState('collapsed');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        if (isMobile()) {
            setThemeSheetState('collapsed');
        }
    });
})();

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
@endpush
