@extends('layouts.app')

@section('title', 'Cara Membuat Undangan Pernikahan Digital Praktis 6 Langkah - SimpulTemu')
@section('description', 'Panduan cara membuat undangan pernikahan digital online dalam hitungan menit: pilih tema, isi data mempelai & acara, unggah foto & musik, lalu bagikan link personal ke tamu via WhatsApp.')
@section('keywords', 'cara membuat undangan pernikahan digital, tutorial buat undangan online gratis, langkah membuat undangan nikah digital, sebar undangan whatsapp, simpultemu')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    .playful-how-scope {
        font-family: 'Nunito', var(--font-sans), sans-serif;
    }
    .playful-display {
        font-family: 'Fredoka', 'Outfit', sans-serif !important;
        letter-spacing: -0.015em !important;
    }
    .playful-step-card {
        transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
    }
    .playful-step-card:hover {
        transform: translate3d(0, -6px, 0) scale(1.04) rotate(2deg);
        z-index: 20;
    }
    .playful-card-wrap:nth-child(even) .playful-step-card:hover {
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
<div class="playful-how-scope relative pt-24 sm:pt-28 pb-14 sm:pb-20 min-h-screen overflow-hidden" style="background-color: #DFF3FF;">
    <!-- Pastel Decorative Circles & 3 Dots -->
    <div class="absolute inset-0 z-0 pointer-events-none select-none overflow-hidden" aria-hidden="true">
        <div class="absolute rounded-full" style="width: 460px; height: 460px; top: -120px; right: -100px; background-color: #BFE8FF;"></div>
        <div class="absolute rounded-full" style="width: 240px; height: 240px; top: 45%; left: -90px; background-color: #BFE8FF;"></div>
        <!-- Ornamen 2D Minimal (Melengkapi Ornamen 3D) -->
        <svg class="playful-spin absolute" style="top: 108px; left: 5%; width: 18px; height: 18px;" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
        </svg>
        <svg class="playful-float-ornament absolute" style="bottom: 8%; right: 6%; width: 16px; height: 16px; animation-delay: -2.4s;" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#FB7185" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <!-- Header (Seimbang Kiri-Kanan) -->
        <div class="max-w-5xl mx-auto mb-10 sm:mb-12 flex flex-col lg:flex-row items-center justify-between gap-6 lg:gap-10">
            <div class="text-center lg:text-left max-w-2xl space-y-2.5 sm:space-y-3">
                <div class="reveal-init reveal-down delay-100 inline-block">
                    <span class="inline-block px-4 py-1.5 rounded-full text-xs font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                        Alur praktis, cuma 6 langkah!
                    </span>
                </div>
                <h1 class="playful-display reveal-init reveal-up delay-200 text-2xl sm:text-4xl lg:text-[42px] font-bold tracking-tight leading-tight" style="color: #1E407A;">
                    Cara Kerja Membuat
                    <span class="relative inline-block" style="color: #FF2E3A;">
                        Undangan Impian
                        <svg class="block absolute left-0 right-0 w-full pointer-events-none" style="bottom: -6px; height: 10px;" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M1 7.5 C 34 2, 76 1.5, 119 4.5 C 76 7.5, 34 7, 1 7.5 Z" fill="#FACC15"/></svg>
                    </span>
                </h1>
                <p class="reveal-init reveal-up delay-300 text-slate-600 text-xs sm:text-sm md:text-base font-semibold max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Tanpa ribet instal aplikasi, tanpa koding. Undangan pernikahan digitalmu siap dibagikan dalam 6 langkah terstruktur.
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
                <div class="reveal-init mascot-pop-stage shrink-0 relative inline-flex items-center justify-center p-2" data-mascot-msg="Cuma 6 langkah langsung jadi! 💡">
                    <div class="mascot-pop-circle w-28 h-28 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-full pointer-events-none" style="background-color: #B5E2FF; box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.85), 0 10px 22px rgba(30, 64, 122, 0.10);"></div>
                    <img
                        src="{{ asset('images/mascots/mascot-cara-kerja.png') }}?v=2"
                        alt="Maskot SimpulTemu Cara Kerja"
                        class="mascot-pop-char absolute z-10 w-32 sm:w-36 lg:w-44 h-auto object-contain pointer-events-none select-none drop-shadow-[0_10px_18px_rgba(30,64,122,0.14)]"
                    >
                </div>
            </div>
        </div>

        @php
            $stepsData = [
                [
                    'num' => '1',
                    'badge' => 'Langkah 1 • Bebas pilih',
                    'title' => 'Pilih Desain & Tema Undangan',
                    'desc' => 'Pilih dari koleksi 20 tema pernikahan yang dirancang profesional. Tersedia 10 tema Basic gratis serta 10 tema Premium dengan musik latar.',
                    'tags' => ['20 Tema Visual', 'Basic & Premium'],
                    'bg' => '#E0F2FE',
                    'border' => '#BAE6FD',
                    'delay' => 'delay-100',
                ],
                [
                    'num' => '2',
                    'badge' => 'Langkah 2 • Studio foto khusus',
                    'title' => 'Header & Studio Foto Tema',
                    'desc' => 'Tentukan judul, buat tautan unik, dan unggah foto sesuai tema: Cover Buka Undangan, Countdown, Galeri Foto, hingga Love Story.',
                    'tags' => ['Custom Slug URL', 'Foto Tema'],
                    'bg' => '#D1FAE5',
                    'border' => '#A7F3D0',
                    'delay' => 'delay-200',
                ],
                [
                    'num' => '3',
                    'badge' => 'Langkah 3 • Isi data',
                    'title' => 'Data Mempelai',
                    'desc' => 'Isi nama kalian berdua, nama panggilan, data orang tua, tautan media sosial, serta foto profil pengantin dan cerita singkat.',
                    'tags' => ['Nama & Foto', 'Cerita Cinta'],
                    'bg' => '#DCFCE7',
                    'border' => '#BBF7D0',
                    'delay' => 'delay-300',
                ],
                [
                    'num' => '4',
                    'badge' => 'Langkah 4 • Atur jadwal',
                    'title' => 'Acara Akad & Resepsi',
                    'desc' => 'Atur tanggal, waktu, dan alamat lengkap pelaksanaan akad & resepsi, lengkap dengan navigasi Google Maps dan countdown otomatis.',
                    'tags' => ['Countdown', 'Navigasi Maps'],
                    'bg' => '#EDE9FE',
                    'border' => '#DDD6FE',
                    'delay' => 'delay-400',
                ],
                [
                    'num' => '5',
                    'badge' => 'Langkah 5 • Pilih fitur',
                    'title' => 'Fitur & Kado Digital',
                    'desc' => 'Aktifkan galeri foto, pemutar musik latar romantis, kutipan ayat/doa, serta amplop digital (transfer bank & QRIS) dan alamat kado.',
                    'tags' => ['Amplop & QRIS', 'Musik Romantis'],
                    'bg' => '#FCE7F3',
                    'border' => '#FBCFE8',
                    'delay' => 'delay-500',
                ],
                [
                    'num' => '6',
                    'badge' => 'Langkah 6 • Siap dibagikan',
                    'title' => 'Sebar & Kelola Tamu',
                    'desc' => 'Kelola daftar tamu dan hasilkan tautan personal (?to=Nama). Bagikan lewat WhatsApp sekali klik dan pantau RSVP tamu.',
                    'tags' => ['Sebar WA 1-Klik', 'RSVP & Buku Tamu'],
                    'bg' => '#E0F2FE',
                    'border' => '#BAE6FD',
                    'delay' => 'delay-600',
                ],
            ];
        @endphp

        <!-- 6-Step Visual Timeline Stepper (Playful Style) -->
        <style>
            .how-stepper-halves {
                display: grid;
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }
            .how-stepper-triple {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 0.5rem;
            }
            .how-step-icon {
                width: 46px;
                height: 46px;
            }
            @media (min-width: 768px) {
                .how-stepper-halves {
                    grid-template-columns: 1fr 1fr;
                    gap: 0.75rem;
                }
                .how-stepper-triple {
                    gap: 0.75rem;
                }
                .how-step-icon {
                    width: 56px;
                    height: 56px;
                }
            }
            @keyframes howLineProgress {
                0% { transform: scaleX(0); opacity: 0.3; }
                100% { transform: scaleX(1); opacity: 1; }
            }
            @keyframes howStepPop {
                0% { opacity: 0; transform: translateX(-14px) scale(0.82); }
                70% { opacity: 1; transform: translateX(2px) scale(1.06); }
                100% { opacity: 1; transform: translateX(0) scale(1); }
            }
            .how-line-animate {
                transform-origin: left center;
                transform: scaleX(0);
                animation: howLineProgress 1.10s linear 0.15s forwards;
            }
            .how-line-mob-1 {
                transform-origin: left center;
                transform: scaleX(0);
                animation: howLineProgress 0.45s linear 0.15s forwards;
            }
            .how-line-mob-2 {
                transform-origin: left center;
                transform: scaleX(0);
                animation: howLineProgress 0.45s linear 0.78s forwards;
            }
            .how-step-animate {
                opacity: 0;
                animation: howStepPop 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            }
        </style>
        @php
            $timelineSteps = [
                ['num' => '1', 'label' => 'Pilih Tema', 'svg' => '<svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>'],
                ['num' => '2', 'label' => 'Header &amp; Foto Tema', 'svg' => '<svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>'],
                ['num' => '3', 'label' => 'Data Mempelai', 'svg' => '<svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'],
                ['num' => '4', 'label' => 'Acara', 'svg' => '<svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/></svg>'],
                ['num' => '5', 'label' => 'Fitur &amp; Kado', 'svg' => '<svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="4" rx="1"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/></svg>'],
                ['num' => '6', 'label' => 'Sebar &amp; Tamu', 'svg' => '<svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13"/></svg>'],
            ];
            $timelineHalves = [array_slice($timelineSteps, 0, 3), array_slice($timelineSteps, 3, 3)];
        @endphp
        <div class="relative mb-10 sm:mb-12">
            <!-- Connector Line (Desktop Progressive Left-to-Right across all 6) -->
            <div class="how-line-animate hidden md:block absolute z-0 pointer-events-none" style="left: 8%; right: 8%; top: 28px; border-top: 2.5px dashed #FDA4AF;"></div>

            <div class="how-stepper-halves relative z-10">
                @foreach($timelineHalves as $halfIdx => $halfSteps)
                    <div class="relative">
                        <!-- Connector Line (Mobile per row of 3) -->
                        <div class="{{ $halfIdx === 0 ? 'how-line-mob-1' : 'how-line-mob-2' }} md:hidden absolute z-0 pointer-events-none" style="left: 16.6%; right: 16.6%; top: 23px; border-top: 2px dashed #FDA4AF;"></div>
                        <div class="how-stepper-triple relative z-10">
                            @foreach($halfSteps as $sIdx => $ts)
                                @php $globalIdx = ($halfIdx * 3) + $sIdx; @endphp
                                <div class="how-step-animate flex flex-col items-center text-center group" style="animation-delay: {{ number_format(0.10 + ($globalIdx * 0.22), 2, '.', '') }}s;">
                                    <div class="how-step-icon rounded-2xl bg-[#FF2E3A] text-white flex items-center justify-center transition-transform duration-300 group-hover:-translate-y-1" style="border: 3px solid #FFFFFF; box-shadow: 0 5px 0 #C41420, 0 8px 18px rgba(255, 46, 58, 0.22);">
                                        {!! $ts['svg'] !!}
                                    </div>
                                    <span class="mt-2 text-[11px] sm:text-xs md:text-sm font-extrabold leading-tight" style="color: #1E407A;">{!! $ts['label'] !!}</span>
                                    <span class="mt-0.5 text-[9.5px] md:text-[10px] font-extrabold text-[#FF2E3A]">Langkah {{ $ts['num'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 6 Pastel Step Cards Grid (2 Kolom di Smartphone, 3 Kolom di Desktop) -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-5 lg:gap-6 items-stretch pt-3">
            @foreach($stepsData as $step)
                <div class="playful-card-wrap reveal-init reveal-up {{ $step['delay'] }} flex">
                    <div class="playful-step-card relative w-full rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 flex flex-col justify-between mt-2" style="background-color: #FFFFFF; border: 1.5px solid {{ $step['border'] }}; box-shadow: 0 7px 0 {{ $step['border'] }};">
                        <!-- Floating Red Number Badge -->
                        <span class="absolute -top-3 left-3.5 sm:-top-3.5 sm:left-6 w-6 h-6 sm:w-8 sm:h-8 rounded-full text-white font-extrabold text-xs sm:text-sm flex items-center justify-center shadow-sm" style="background-color: #FF2E3A;">
                            {{ $step['num'] }}
                        </span>

                        <div class="pt-1.5 sm:pt-2 space-y-1.5 sm:space-y-2.5">
                            <span class="inline-block px-2 sm:px-3 py-0.5 sm:py-1 rounded-full text-[9px] sm:text-[11px] font-extrabold shadow-2xs" style="background-color: {{ $step['bg'] }}; color: #FF2E3A;">
                                {{ $step['badge'] }}
                            </span>
                            <h3 class="playful-display text-xs sm:text-lg lg:text-xl font-bold leading-snug" style="color: #1E407A;">
                                {{ $step['title'] }}
                            </h3>
                            <p class="text-slate-600 text-[10.5px] sm:text-sm font-semibold leading-relaxed">
                                {{ $step['desc'] }}
                            </p>
                        </div>

                        <div class="pt-2.5 sm:pt-4 mt-2.5 sm:mt-4 flex flex-wrap gap-1 sm:gap-2" style="border-top: 2px dashed {{ $step['border'] }};">
                            @foreach($step['tags'] as $tag)
                                <span class="px-2 sm:px-3 py-0.5 sm:py-1 rounded-full text-[9px] sm:text-[11px] font-bold shadow-2xs" style="background-color: {{ $step['bg'] }}; color: #1E407A;">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Bottom Red Action Card (Persis Referensi) -->
        <div class="reveal-init reveal-scale delay-200 mt-12 sm:mt-14 relative rounded-3xl px-6 py-10 sm:px-12 sm:py-12 text-center overflow-hidden shadow-[0_18px_40px_rgba(217,32,47,0.28)]" style="background-color: #FF2E3A;">
            <div class="absolute -top-12 -left-12 w-40 h-40 rounded-full bg-white/10 pointer-events-none"></div>
            <div class="absolute -bottom-14 -right-10 w-48 h-48 rounded-full bg-white/10 pointer-events-none"></div>

            <div class="relative z-10 max-w-2xl mx-auto space-y-4">
                <h2 class="playful-display text-2xl sm:text-4xl font-bold text-white leading-tight">
                    Siap Membuat Undangan Pernikahanmu?
                </h2>
                <p class="text-xs sm:text-base text-white/90 font-semibold">
                    Hanya butuh beberapa menit untuk menyusun undangan yang indah dan berkesan.
                </p>
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                    <a
                        href="{{ route('register') }}"
                        class="btn-3d-yellow w-full sm:w-auto px-8 py-3.5 rounded-full text-xs sm:text-sm font-extrabold cursor-pointer"
                        style="background-color: #FDE047; color: #1E407A;"
                    >
                        Daftar &amp; Buat Sekarang
                    </a>
                    <a
                        href="{{ route('themes.index') }}"
                        class="btn-3d-white w-full sm:w-auto px-8 py-3.5 rounded-full text-xs sm:text-sm font-extrabold bg-white text-[#FF2E3A] cursor-pointer"
                    >
                        Lihat 20 Tema Pilihan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
