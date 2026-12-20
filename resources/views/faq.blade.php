@extends('layouts.app')

@section('title', 'Pertanyaan Umum (FAQ) Undangan Pernikahan Digital - SimpulTemu')
@section('description', 'Jawaban lengkap cara membuat undangan pernikahan digital gratis, pembagian link nama tamu via WhatsApp, sistem RSVP, musik latar, amplop digital, dan pembayaran di SimpulTemu.')
@section('keywords', 'faq undangan pernikahan digital, cara buat undangan pernikahan online, tanya jawab undangan digital gratis, cara kirim undangan whatsapp, rsvp undangan nikah, simpultemu')

@php
$faqs = [
    [
        'q' => 'Apakah SimpulTemu benar-benar gratis?',
        'a' => 'Ya, paket Basic Gratis berlaku untuk undangan pertama setiap akun dengan 10 pilihan tema Basic, kuota 5 nama tamu, dan 5 pilihan lagu beserta fitur lengkap RSVP, ucapan doa, hitung mundur, Google Maps, dan amplop digital. Setelah undangan pertama selesai dibuat dan diterbitkan, pembuatan undangan kedua dan seterusnya dikenakan biaya Rp 10.000 per undangan (penghapusan undangan sebelumnya tidak mengembalikan kuota gratis).'
    ],
    [
        'q' => 'Apa perbedaan paket Basic, Add-On, dan Premium?',
        'a' => 'Paket Basic (Gratis untuk 1 undangan pertama, lalu Rp 10.000/undangan untuk undangan kedua dst) memberikan 10 tema estetik dengan kuota 5 nama tamu dan 5 pilihan lagu. Paket Add-On berlaku per satu undangan tema Basic untuk menambah kuota (Add-On 1: total 12 tamu & 10 lagu seharga Rp 17.000; Add-On 2: total 17 tamu & 20 lagu seharga Rp 25.000). Paket Premium (Rp 59.000 per undangan) membuka seluruh 20 tema eksklusif, nama tamu tak terbatas, lagu tak terbatas termasuk upload musik sendiri, dan seluruh fitur Premium untuk undangan tersebut.'
    ],
    [
        'q' => 'Bagaimana cara mengirimkan undangan ke para tamu?',
        'a' => 'Cukup tambahkan daftar nama tamu di dashboard. Sistem akan secara otomatis mengenerate tautan personal unik untuk masing-masing tamu (misal: simpultemu.my.id/undangan/nama-mempelai/t/token?to=Nama+Tamu). Anda dapat langsung mengklik tombol bagikan via WhatsApp dengan draft pesan otomatis yang sudah tersusun rapi.'
    ],
    [
        'q' => 'Apakah setiap tamu mendapatkan link dengan nama mereka sendiri?',
        'a' => 'Tentu! Setiap tamu memiliki tautan personal yang menampilkan nama mereka secara eksklusif di layar pembuka undangan ("Kepada Yth: Bpk/Ibu [Nama Tamu]"). Hal ini memberikan kesan hangat, formal, dan sangat menghargai tamu yang Anda undang.'
    ],
    [
        'q' => 'Berapa lama masa aktif undangan digital saya?',
        'a' => 'Undangan digital Anda aktif selamanya tanpa batasan durasi atau biaya langganan bulanan. Anda dan keluarga dapat membuka kembali undangan ini kapan pun sebagai kenang-kenangan digital yang abadi.'
    ],
    [
        'q' => 'Bisakah saya mengedit data undangan setelah dipublikasikan?',
        'a' => 'Bisa dan bebas revisi kapan saja! Jika terdapat perubahan jam acara, lokasi gedung, atau nomor rekening hadiah, Anda cukup mengupdate data dari dashboard dan seluruh perubahan akan langsung sinkron secara real-time.'
    ],
    [
        'q' => 'Bagaimana sistem konfirmasi kehadiran (RSVP) bekerja?',
        'a' => 'Di halaman undangan terdapat formulir RSVP interaktif. Tamu dapat memilih konfirmasi "Hadir" atau "Tidak Hadir", memasukkan jumlah tamu yang mendampingi, serta menuliskan doa restu. Seluruh rekapitulasi RSVP masuk otomatis ke dashboard admin Anda.'
    ],
    [
        'q' => 'Apakah undangan nyaman dibuka di berbagai tipe smartphone?',
        'a' => 'Sangat nyaman. Seluruh tema SimpulTemu dirancang mobile-first dan responsif dengan rasio layar optimal untuk smartphone Android maupun iPhone, serta tetap tampil anggun di tablet dan laptop.'
    ],
    [
        'q' => 'Bisakah saya menambahkan lagu latar (background music) favorit?',
        'a' => 'Tentu bisa! Pada tema Basic gratis Anda dapat memilih dari 5 lagu romantis (dan hingga 20 lagu lewat paket Add-On). Sedangkan pada Paket Premium, Anda bebas memilih dari seluruh pustaka lagu atau mengunggah lagu kustom favorit Anda sendiri.'
    ],
    [
        'q' => 'Bagaimana alur pembayaran untuk paket Add-On atau Premium?',
        'a' => 'Pembayaran dilakukan sekali bayar per undangan tanpa biaya langganan bulanan. Didukung oleh integrasi gateway pembayaran Midtrans Snap instan via QRIS, GoPay, Virtual Account bank, dan e-wallet yang langsung aktif otomatis seketika setelah pembayaran terverifikasi.'
    ],
];

$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($item) => [
        '@type' => 'Question',
        'name' => $item['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $item['a'],
        ],
    ], $faqs),
];
@endphp

@push('structured_data')
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    .playful-faq-scope {
        font-family: 'Nunito', var(--font-sans), sans-serif;
    }
    .playful-display {
        font-family: 'Fredoka', 'Outfit', sans-serif !important;
        letter-spacing: -0.015em !important;
    }
    .faq-reveal-item {
        opacity: 0;
        transform: translateX(-36px);
        transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1), transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        will-change: opacity, transform;
    }
    .faq-reveal-item.is-visible {
        opacity: 1;
        transform: translateX(0);
    }
    .faq-icon.is-open {
        transform: rotate(180deg);
        background-color: #FF2E3A !important;
        color: #FFFFFF !important;
        border-color: #FF2E3A !important;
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
<div class="playful-faq-scope relative pt-24 sm:pt-28 pb-14 sm:pb-20 min-h-screen overflow-hidden" style="background-color: #DFF3FF;">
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

    <div class="relative z-10 max-w-5xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <!-- Header (Seimbang Kiri-Kanan) -->
        <div class="mb-10 sm:mb-12 flex flex-col lg:flex-row items-center justify-between gap-6 lg:gap-10">
            <div class="text-center lg:text-left max-w-2xl space-y-2.5 sm:space-y-3">
                <div class="reveal-init reveal-down delay-100 inline-block">
                    <span class="inline-block px-4 py-1.5 rounded-full text-xs font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                        Pusat bantuan &amp; edukasi
                    </span>
                </div>
                <h1 class="playful-display reveal-init reveal-up delay-200 text-2xl sm:text-4xl lg:text-[42px] font-bold tracking-tight leading-tight" style="color: #1E407A;">
                    Pertanyaan yang
                    <span class="relative inline-block" style="color: #FF2E3A;">
                        Sering Diajukan
                        <svg class="block absolute left-0 right-0 w-full pointer-events-none" style="bottom: -6px; height: 10px;" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M1 7.5 C 34 2, 76 1.5, 119 4.5 C 76 7.5, 34 7, 1 7.5 Z" fill="#FACC15"/></svg>
                    </span>
                </h1>
                <p class="reveal-init reveal-up delay-300 text-slate-600 text-xs sm:text-sm md:text-base font-semibold max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Temukan jawaban lengkap seputar cara pembuatan, fitur undangan, pengelolaan tamu, dan paket SimpulTemu.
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
                <div class="reveal-init mascot-pop-stage shrink-0 relative inline-flex items-center justify-center p-2" data-mascot-msg="Ada yang bikin bingung? Cek di sini! ❓">
                    <div class="mascot-pop-circle w-28 h-28 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-full pointer-events-none" style="background-color: #B5E2FF; box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.85), 0 10px 22px rgba(30, 64, 122, 0.10);"></div>
                    <img
                        src="{{ asset('images/mascots/mascot-faq.png') }}?v=2"
                        alt="Maskot SimpulTemu FAQ"
                        class="mascot-pop-char absolute z-10 w-32 sm:w-36 lg:w-44 h-auto object-contain pointer-events-none select-none drop-shadow-[0_10px_18px_rgba(30,64,122,0.14)]"
                    >
                </div>
            </div>
        </div>

        @php
            $faqPastels = ['#FFFFFF', '#FFFFFF', '#FFFFFF'];
            $faqBadgeColors = [
                ['bg' => '#FCE7F3', 'color' => '#DB2777'],
                ['bg' => '#D6EEFF', 'color' => '#0284C7'],
                ['bg' => '#D1FAE5', 'color' => '#059669'],
                ['bg' => '#FEF3C7', 'color' => '#D97706'],
                ['bg' => '#EDE9FE', 'color' => '#7C3AED'],
            ];
        @endphp

        <!-- Interactive Accordion List -->
        <div class="space-y-3.5" id="faq-accordion">
            @foreach($faqs as $index => $faq)
            @php
                $badgeStyle = $faqBadgeColors[$index % count($faqBadgeColors)];
            @endphp
            <div class="faq-item faq-reveal-item bg-white rounded-3xl border border-sky-100 shadow-xs hover:shadow-md overflow-hidden" data-faq-index="{{ $index }}">
                <button
                    type="button"
                    class="faq-toggle w-full flex items-center justify-between p-5 sm:p-6 text-left focus:outline-none transition-colors duration-200 cursor-pointer"
                    onclick="toggleFaq({{ $index }})"
                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                >
                    <div class="flex items-center gap-3 pr-4">
                        <span class="w-7 h-7 rounded-full text-xs font-extrabold flex items-center justify-center shrink-0" style="background-color: {{ $badgeStyle['bg'] }}; color: {{ $badgeStyle['color'] }};">
                            {{ $index + 1 }}
                        </span>
                        <span class="playful-display text-base sm:text-lg font-bold" style="color: #1E407A;">
                            {{ $faq['q'] }}
                        </span>
                    </div>
                    <span class="faq-icon flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center text-sm transition-transform duration-300 {{ $index === 0 ? 'is-open' : '' }}" style="background-color: #E0F2FE; color: #0284C7;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </span>
                </button>
                <div
                    id="faq-content-{{ $index }}"
                    class="faq-content px-5 sm:px-6 pb-6 pt-2 text-sm sm:text-[15px] text-slate-600 font-semibold leading-relaxed border-t border-slate-100 {{ $index === 0 ? 'block' : 'hidden' }}"
                >
                    <p>{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Help CTA Card wrapper -->
        <div class="mt-12 p-6 sm:p-10 rounded-3xl bg-white flex flex-col lg:flex-row items-center justify-between gap-8" style="border: 1.5px solid #BAE6FD; box-shadow: 0 7px 0 #BAE6FD;">
            <div class="flex-1 text-center lg:text-left space-y-5">
                <div class="w-14 h-14 mx-auto lg:mx-0 rounded-2xl flex items-center justify-center shadow-2xs" style="background-color: #FEF3C7; color: #D97706;">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0zm4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0zm4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0-7.25-3.667L3 21l3.667-1.75A8.96 8.96 0 0 0 12 21z"/>
                    </svg>
                </div>
                <div class="space-y-2">
                    <h3 class="playful-display text-2xl sm:text-3xl font-bold" style="color: #1E407A;">
                        Masih Memiliki Pertanyaan Lain?
                    </h3>
                    <p class="text-sm sm:text-base text-slate-600 font-semibold max-w-lg mx-auto lg:mx-0">
                        Tim dukungan SimpulTemu siap membantu merencanakan undangan pernikahan impianmu kapan saja.
                    </p>
                </div>
                <div class="pt-1 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                    <a
                        href="mailto:simpultemu2026@gmail.com"
                        class="btn-3d-white px-5 py-2.5 sm:px-6 sm:py-3 rounded-full text-xs sm:text-sm font-extrabold border-2 border-slate-700 text-[#1E407A] bg-white hover:bg-slate-50 flex items-center gap-2"
                    >
                        <svg class="w-4 h-4 text-[#FF2E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Email Customer Care
                    </a>
                    <a
                        href="https://instagram.com/simpultemu.my.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-3d-white px-5 py-2.5 sm:px-6 sm:py-3 rounded-full text-xs sm:text-sm font-extrabold border-2 border-slate-700 text-[#1E407A] bg-white hover:bg-slate-50 flex items-center gap-2"
                    >
                        <svg class="w-4 h-4 text-[#E11D48]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        Instagram
                    </a>
                    <a
                        href="https://wa.me/6285113272182"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-3d-white px-5 py-2.5 sm:px-6 sm:py-3 rounded-full text-xs sm:text-sm font-extrabold border-2 border-slate-700 text-[#1E407A] bg-white hover:bg-slate-50 flex items-center gap-2"
                    >
                        <svg class="w-4 h-4 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        WhatsApp (+6285113272182)
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="btn-3d-red px-7 py-3 rounded-full text-xs sm:text-sm font-extrabold text-white"
                        style="background-color: #FF2E3A;"
                    >
                        Mulai Buat Undangan Gratis
                    </a>
                </div>
            </div>

            <!-- Maskot Ada Yang Bisa Kami Bantu di Sisi Kanan -->
            <div class="reveal-init mascot-pop-stage shrink-0 relative inline-flex items-center justify-center p-2" data-mascot-msg="Tim kami siap bantu kapan saja! 💬">
                <div class="mascot-pop-circle w-32 h-32 sm:w-36 sm:h-36 lg:w-44 lg:h-44 rounded-full pointer-events-none" style="background-color: #CFEAFF; box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.9), 0 10px 22px rgba(30, 64, 122, 0.10);"></div>
                <img
                    src="{{ asset('images/mascots/mascot-bantuan.png') }}?v=2"
                    alt="Maskot SimpulTemu Ada yang bisa kami bantu?"
                    class="mascot-pop-char absolute z-10 w-36 sm:w-40 lg:w-48 h-auto object-contain pointer-events-none select-none drop-shadow-[0_10px_18px_rgba(30,64,122,0.14)]"
                >
            </div>
        </div>
    </div>
</div>

<script>
function toggleFaq(index) {
    const targetContent = document.getElementById('faq-content-' + index);
    const targetButton = targetContent.previousElementSibling;
    const targetIcon = targetButton.querySelector('.faq-icon');

    const isCurrentlyOpen = !targetContent.classList.contains('hidden');

    if (isCurrentlyOpen) {
        targetContent.classList.add('hidden');
        targetIcon.classList.remove('is-open');
        targetButton.setAttribute('aria-expanded', 'false');
    } else {
        targetContent.classList.remove('hidden');
        targetIcon.classList.add('is-open');
        targetButton.setAttribute('aria-expanded', 'true');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const faqItems = Array.from(document.querySelectorAll('.faq-reveal-item'));
    if (!faqItems.length) return;

    if (!('IntersectionObserver' in window)) {
        faqItems.forEach(item => item.classList.add('is-visible'));
        return;
    }

    let staggerStep = 0;
    let resetTimer = null;

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            el.style.transitionDelay = (staggerStep * 95) + 'ms';
            staggerStep++;
            clearTimeout(resetTimer);
            resetTimer = setTimeout(() => { staggerStep = 0; }, 160);

            requestAnimationFrame(() => {
                el.classList.add('is-visible');
            });
            obs.unobserve(el);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    faqItems.forEach(item => observer.observe(item));
});
</script>
@endsection
