@extends('layouts.app')

@section('title', 'Harga & Paket Undangan Pernikahan Digital Gratis hingga Premium - SimpulTemu')
@section('description', 'Buat undangan pernikahan digital gratis khusus undangan pertama dengan 10 tema Basic (5 tamu & 5 lagu). Undangan kedua dan seterusnya Rp10.000/undangan, Add-On mulai Rp17.000, atau Premium Rp59.000 per undangan.')
@section('keywords', 'harga undangan pernikahan digital, undangan pernikahan online gratis, paket undangan digital murah, undangan nikah sekali bayar, buat undangan online gratis, simpultemu')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    .playful-pricing-scope {
        font-family: 'Nunito', var(--font-sans), sans-serif;
    }
    .playful-display {
        font-family: 'Fredoka', 'Outfit', sans-serif !important;
        letter-spacing: -0.015em !important;
    }
    .playful-card-pop {
        transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
    }
    .playful-card-pop:hover {
        transform: translate3d(0, -6px, 0) scale(1.04) rotate(2deg);
        z-index: 20;
    }
    .playful-card-wrap:nth-child(even) .playful-card-pop:hover {
        transform: translate3d(0, -6px, 0) scale(1.04) rotate(-2deg);
    }
    .playful-btn-pop {
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
    }
    .playful-btn-pop:hover {
        transform: translateY(-2px) scale(1.02);
    }
    .playful-btn-pop:active {
        transform: scale(0.97);
    }
</style>
@endpush

@section('content')
<div class="playful-pricing-scope relative pt-24 sm:pt-28 pb-12 sm:pb-16 min-h-screen overflow-hidden" style="background-color: #DFF3FF;">
    <!-- Pastel Decorative Circles -->
    <div class="absolute inset-0 z-0 pointer-events-none select-none overflow-hidden" aria-hidden="true">
        <div class="absolute rounded-full" style="width: 460px; height: 460px; top: -120px; right: -100px; background-color: #BFE8FF;"></div>
        <div class="absolute rounded-full" style="width: 240px; height: 240px; top: 38%; left: -90px; background-color: #BFE8FF;"></div>
        <!-- Ornamen 2D Minimal (Melengkapi Ornamen 3D) -->
        <svg class="playful-spin absolute" style="top: 108px; left: 5%; width: 18px; height: 18px;" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
        </svg>
        <svg class="playful-float-ornament absolute" style="bottom: 8%; right: 6%; width: 16px; height: 16px; animation-delay: -2.4s;" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#FB7185" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <!-- Brand Header Section (Seimbang Kiri-Kanan) -->
        <div class="max-w-5xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-6 lg:gap-10">
            <div class="text-center lg:text-left max-w-2xl space-y-2.5 sm:space-y-3">
                <!-- Tilted Yellow Pill Badge -->
                <div class="reveal-init reveal-down delay-100 inline-block">
                    <span class="inline-block px-4 py-1.5 rounded-full text-xs font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                        Pilihan paket &amp; investasi
                    </span>
                </div>

                <!-- Headline Title -->
                <h1 class="playful-display reveal-init reveal-up delay-200 text-2xl sm:text-4xl lg:text-[42px] font-bold tracking-tight leading-tight" style="color: #1E407A;">
                    Pilih Paket Yang Sesuai Dengan
                    <span class="relative inline-block" style="color: #FF2E3A;">
                        Kebutuhanmu
                        <svg class="block absolute left-0 right-0 w-full pointer-events-none" style="bottom: -6px; height: 10px;" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M1 7.5 C 34 2, 76 1.5, 119 4.5 C 76 7.5, 34 7, 1 7.5 Z" fill="#FACC15"/></svg>
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="reveal-init reveal-up delay-300 text-slate-600 text-xs sm:text-sm md:text-base font-semibold max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Buat undangan lebih lengkap, semakin berkesan. Akses selamanya tanpa biaya langganan bulanan.
                </p>
            </div>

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
                <div class="reveal-init mascot-pop-stage shrink-0 relative inline-flex items-center justify-center p-2" data-mascot-msg="Sekali bayar, aktif selamanya! 💛">
                    <div class="mascot-pop-circle w-28 h-28 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-full pointer-events-none" style="background-color: #B5E2FF; box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.85), 0 10px 22px rgba(30, 64, 122, 0.10);"></div>
                    <img
                        src="{{ asset('images/mascots/mascot-harga.png') }}"
                        alt="Maskot SimpulTemu Harga"
                        class="mascot-pop-char absolute z-10 w-32 sm:w-36 lg:w-44 h-auto object-contain pointer-events-none select-none drop-shadow-[0_10px_18px_rgba(30,64,122,0.14)]"
                    >
                </div>
            </div>
        </div>

        <!-- 4 Columns Pricing Cards Grid (2 Kolom di Smartphone, 4 Kolom di Desktop) -->
        <div class="mt-8 sm:mt-10 grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-5 items-stretch">
            <!-- CARD 1: Basic (Gratis) -->
            <div class="playful-card-wrap reveal-init reveal-up delay-100 flex">
            <div class="playful-card-pop relative w-full rounded-2xl sm:rounded-3xl p-3 sm:p-5 flex flex-col justify-between" style="background-color: #FFFFFF; border: 1.5px solid #BAE6FD; box-shadow: 0 7px 0 #BAE6FD;">
                <div class="space-y-2 sm:space-y-3">
                    <div>
                        <h3 class="playful-display text-sm sm:text-lg font-bold" style="color: #1E407A;">Basic</h3>
                        <div class="mt-0.5 sm:mt-1">
                            <span class="playful-display text-xl sm:text-3xl font-bold" style="color: #FF2E3A;">Gratis</span>
                        </div>
                        <p class="text-[10px] sm:text-xs font-bold text-slate-600 mt-0.5">Khusus 1 undangan pertama per akun</p>
                    </div>

                    <div class="pt-2 sm:pt-3" style="border-top: 2px dashed #BAE6FD;">
                        <ul class="space-y-1.5 sm:space-y-2 text-[10.5px] sm:text-xs font-bold text-slate-700">
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full text-[#FF2E3A] flex items-center justify-center shrink-0 mt-0.5" style="background-color: #E0F2FE;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>1 Undangan (khusus undangan pertama)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full text-[#FF2E3A] flex items-center justify-center shrink-0 mt-0.5" style="background-color: #E0F2FE;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>5 Nama Tamu</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full text-[#FF2E3A] flex items-center justify-center shrink-0 mt-0.5" style="background-color: #E0F2FE;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>5 Pilihan Lagu</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full text-slate-600 flex items-center justify-center shrink-0 mt-0.5" style="background-color: #E0F2FE;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>10 Tema Basic Estetik</span>
                            </li>
                        </ul>
                        <p class="mt-3 p-2.5 rounded-2xl text-[11px] text-slate-700 leading-relaxed font-semibold" style="background-color: #F0F9FF; border: 1px solid #BAE6FD;">
                            Undangan ke-2 &amp; seterusnya: <strong class="text-[#FF2E3A]">Rp10.000/undangan</strong>. Tidak ada gratis ulang meski undangan pertama dihapus.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-2">
                    <a href="{{ auth()->check() ? route('dashboard.invitations.create') : route('register') }}"
                       class="playful-btn-pop block w-full py-2.5 px-4 rounded-full bg-white text-[#FF2E3A] hover:bg-[#FF2E3A] hover:text-white font-extrabold text-xs sm:text-sm text-center shadow-2xs"
                       style="border: 1.5px solid #FF2E3A;">
                        Mulai Sekarang
                    </a>
                </div>
            </div>
            </div>

            <!-- CARD 2: Add-On Paket Basic 1 (Rp17.000) -->
            <div class="playful-card-wrap reveal-init reveal-up delay-200 flex">
            <div class="playful-card-pop relative w-full rounded-2xl sm:rounded-3xl p-3 sm:p-5 flex flex-col justify-between" style="background-color: #FFFFFF; border: 1.5px solid #A7F3D0; box-shadow: 0 7px 0 #A7F3D0;">
                <div class="space-y-2 sm:space-y-3">
                    <div>
                        <h3 class="playful-display text-sm sm:text-lg font-bold" style="color: #1E407A;">Add-On Paket Basic 1</h3>
                        <div class="mt-0.5 sm:mt-1">
                            <span class="playful-display text-xl sm:text-3xl font-bold" style="color: #FF2E3A;">Rp17.000</span>
                        </div>
                        <p class="text-[10px] sm:text-xs font-bold text-slate-600 mt-0.5">Sekali bayar</p>
                    </div>

                    <div class="pt-2 sm:pt-3" style="border-top: 2px dashed #A7F3D0;">
                        <ul class="space-y-1.5 sm:space-y-2 text-[10.5px] sm:text-xs font-bold text-slate-700">
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full text-[#FF2E3A] flex items-center justify-center shrink-0 mt-0.5" style="background-color: #D1FAE5;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Tambahan 7 Nama Tamu (total 12)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full text-[#FF2E3A] flex items-center justify-center shrink-0 mt-0.5" style="background-color: #D1FAE5;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Tambahan 5 Lagu (total 10)</span>
                            </li>
                            <li class="flex items-start gap-2 text-slate-600">
                                <span class="w-4 h-4 rounded-full text-slate-600 flex items-center justify-center shrink-0 mt-0.5" style="background-color: #D1FAE5;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Berlaku untuk satu undangan</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6 pt-2">
                    <a href="{{ auth()->check() ? route('dashboard.invitations.create') : route('register') }}"
                       class="playful-btn-pop block w-full py-2.5 px-4 rounded-full bg-white text-[#FF2E3A] hover:bg-[#FF2E3A] hover:text-white font-extrabold text-xs sm:text-sm text-center shadow-2xs"
                       style="border: 1.5px solid #FF2E3A;">
                        Dapatkan Sekarang
                    </a>
                </div>
            </div>
            </div>

            <!-- CARD 3: Add-On Paket Basic 2 (Rp25.000) -->
            <div class="playful-card-wrap reveal-init reveal-up delay-300 flex">
            <div class="playful-card-pop relative w-full rounded-2xl sm:rounded-3xl p-3 sm:p-5 flex flex-col justify-between" style="background-color: #FFFFFF; border: 1.5px solid #DDD6FE; box-shadow: 0 7px 0 #DDD6FE;">
                <div class="space-y-2 sm:space-y-3">
                    <div>
                        <h3 class="playful-display text-sm sm:text-lg font-bold" style="color: #1E407A;">Add-On Paket Basic 2</h3>
                        <div class="mt-0.5 sm:mt-1">
                            <span class="playful-display text-xl sm:text-3xl font-bold" style="color: #FF2E3A;">Rp25.000</span>
                        </div>
                        <p class="text-[10px] sm:text-xs font-bold text-slate-600 mt-0.5">Sekali bayar</p>
                    </div>

                    <div class="pt-2 sm:pt-3" style="border-top: 2px dashed #DDD6FE;">
                        <ul class="space-y-1.5 sm:space-y-2 text-[10.5px] sm:text-xs font-bold text-slate-700">
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full text-[#FF2E3A] flex items-center justify-center shrink-0 mt-0.5" style="background-color: #EDE9FE;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Tambahan 12 Nama Tamu (total 17)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full text-[#FF2E3A] flex items-center justify-center shrink-0 mt-0.5" style="background-color: #EDE9FE;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Akses 20 Lagu + Upload Musik Sendiri</span>
                            </li>
                            <li class="flex items-start gap-2 text-slate-600">
                                <span class="w-4 h-4 rounded-full text-slate-600 flex items-center justify-center shrink-0 mt-0.5" style="background-color: #EDE9FE;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Berlaku untuk satu undangan</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6 pt-2">
                    <a href="{{ auth()->check() ? route('dashboard.invitations.create') : route('register') }}"
                       class="playful-btn-pop block w-full py-2.5 px-4 rounded-full bg-white text-[#FF2E3A] hover:bg-[#FF2E3A] hover:text-white font-extrabold text-xs sm:text-sm text-center shadow-2xs"
                       style="border: 1.5px solid #FF2E3A;">
                        Dapatkan Sekarang
                    </a>
                </div>
            </div>
            </div>

            <!-- CARD 4: Premium (Rp59.000) - RED PLAYFUL CARD -->
            <div class="playful-card-wrap reveal-init reveal-up delay-400 flex">
            <div class="playful-card-pop relative w-full text-white rounded-2xl sm:rounded-3xl p-3 sm:p-5 flex flex-col justify-between" style="background-color: #FF2E3A; border: 1.5px solid #D81B2A; box-shadow: 0 7px 0 #D81B2A;">
                <!-- Paling Laris Badge -->
                <span class="absolute -top-2.5 right-3 sm:-top-3 sm:right-4 px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-[11px] font-extrabold shadow-sm" style="background-color: #FDE047; color: #1E407A; transform: rotate(2deg);">
                    Paling laris
                </span>

                <div class="space-y-2 sm:space-y-3">
                    <div>
                        <h3 class="playful-display text-sm sm:text-lg font-bold text-white">Premium</h3>
                        <div class="mt-0.5 sm:mt-1">
                            <span class="playful-display text-xl sm:text-3xl font-bold text-white">Rp59.000</span>
                        </div>
                        <p class="text-[10px] sm:text-xs font-bold text-white/85 mt-0.5">Berlaku untuk satu undangan</p>
                    </div>

                    <div class="border-t border-white/20 pt-2 sm:pt-3">
                        <ul class="space-y-1.5 sm:space-y-2 text-[10.5px] sm:text-xs font-bold text-white">
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full bg-white flex items-center justify-center shrink-0 mt-0.5" style="color: #FF2E3A;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Nama Tamu Tak Terbatas</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full bg-white flex items-center justify-center shrink-0 mt-0.5" style="color: #FF2E3A;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Lagu Tak Terbatas + Upload Musik Sendiri</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full bg-white flex items-center justify-center shrink-0 mt-0.5" style="color: #FF2E3A;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Pilih 1 dari 10 Tema Premium Eksklusif</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded-full bg-white flex items-center justify-center shrink-0 mt-0.5" style="color: #FF2E3A;">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                <span>Akses Seluruh Fitur Premium</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6 pt-2">
                    <a href="{{ auth()->check() ? route('dashboard.invitations.create') : route('register') }}"
                       class="btn-3d-yellow block w-full py-2.5 px-4 rounded-full font-extrabold text-xs sm:text-sm text-center"
                       style="background-color: #FDE047; color: #1E407A;">
                        Dapatkan Sekarang
                    </a>
                </div>
            </div>
            </div>
        </div>

        <!-- Bottom 2 Info Cards Side-by-Side (Persis Referensi) -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-5 items-stretch">
            <!-- Left Card: Undangan Kedua & Seterusnya -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-xs border border-sky-100 flex flex-col justify-between space-y-4">
                <div class="space-y-2.5">
                    <span class="inline-block px-3.5 py-1 rounded-full text-xs font-extrabold" style="background-color: #FDE2E7; color: #FF2E3A;">
                        Undangan kedua &amp; seterusnya - Rp10.000
                    </span>
                    <h2 class="playful-display text-xl sm:text-2xl font-bold leading-snug" style="color: #1E407A;">
                        Butuh Membuat Lebih dari 1 Undangan dalam Satu Akun?
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-semibold">
                        Paket Basic gratis hanya berlaku untuk 1 undangan pertama per akun. Untuk undangan kedua dan seterusnya, cukup bayar <strong class="text-[#1E407A]">Rp10.000 per undangan</strong> dengan 5 Nama Tamu, 5 Pilihan Lagu, dan akses 10 Tema Basic. Add-On dan Premium berlaku khusus untuk undangan yang dibeli saja.
                    </p>
                </div>
                <div>
                    @auth
                        @if(auth()->user()->canStartNewInvitation())
                            <a href="{{ route('dashboard.invitations.create') }}" class="btn-3d-red inline-flex items-center justify-center px-6 py-3 rounded-full text-white font-extrabold text-xs sm:text-sm" style="background-color: #FF2E3A;">
                                Buat Undangan Sekarang
                            </a>
                        @else
                            <button type="button" onclick="openNewInvitationModal()" class="btn-3d-red inline-flex items-center justify-center px-6 py-3 rounded-full text-white font-extrabold text-xs sm:text-sm cursor-pointer" style="background-color: #FF2E3A;">
                                Beli Slot Undangan Baru (Rp10.000)
                            </button>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn-3d-red inline-flex items-center justify-center px-6 py-3 rounded-full text-white font-extrabold text-xs sm:text-sm" style="background-color: #FF2E3A;">
                            Daftar &amp; Buat Undangan
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right Card: Metode Pembayaran yang Didukung -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-xs border border-sky-100 flex flex-col justify-between space-y-4">
                <div class="space-y-2.5">
                    <span class="inline-block px-3.5 py-1 rounded-full text-xs font-extrabold" style="background-color: #D1F4E3; color: #059669;">
                        Pembayaran otomatis
                    </span>
                    <h2 class="playful-display text-xl sm:text-2xl font-bold leading-snug" style="color: #1E407A;">
                        Metode Pembayaran yang Didukung
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-semibold">
                        Transaksi aman, terverifikasi otomatis, dan langsung aktif lewat Midtrans.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <div class="flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F8FBFF] border border-slate-200/80 shadow-2xs">
                        <img src="{{ asset('images/payments/gopay.png') }}" alt="GoPay" class="h-5 sm:h-6 w-auto object-contain">
                    </div>
                    <div class="flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F8FBFF] border border-slate-200/80 shadow-2xs">
                        <img src="{{ asset('images/payments/dana.png') }}" alt="DANA" class="h-5 sm:h-6 w-auto object-contain">
                    </div>
                    <div class="flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F8FBFF] border border-slate-200/80 shadow-2xs">
                        <img src="{{ asset('images/payments/shopeepay.png') }}" alt="ShopeePay" class="h-5 sm:h-6 w-auto object-contain">
                    </div>
                    <div class="flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F8FBFF] border border-slate-200/80 shadow-2xs">
                        <img src="{{ asset('images/payments/qris.png') }}" alt="QRIS" class="h-5 sm:h-6 w-auto object-contain">
                    </div>
                    <div class="flex items-center justify-center px-4 py-2.5 rounded-2xl bg-[#F8FBFF] border border-slate-200/80 shadow-2xs">
                        <img src="{{ asset('images/payments/briva.png') }}" alt="BRIVA - BRI Virtual Account" class="h-6 sm:h-7 w-auto object-contain">
                    </div>
                </div>
            </div>
        </div>

        <!-- Login Prompt & FAQ Footer -->
        <div class="mt-10 text-center space-y-1.5">
            @guest
            <p class="text-xs sm:text-sm text-slate-600 font-semibold">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-extrabold text-[#FF2E3A] hover:underline">Masuk di sini</a>
                &middot;
                Ada pertanyaan? <a href="{{ route('faq') }}" class="font-extrabold text-[#FF2E3A] hover:underline">Baca FAQ kami</a>
            </p>
            @else
            <p class="text-xs sm:text-sm text-slate-600 font-semibold">
                Ada pertanyaan seputar paket atau fitur undangan? <a href="{{ route('faq') }}" class="font-extrabold text-[#FF2E3A] hover:underline">Baca FAQ kami</a>
            </p>
            @endguest
        </div>
    </div>
</div>

@include('partials.upgrade-modal')
@include('partials.new-invitation-modal')
@endsection
