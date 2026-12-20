@extends('layouts.dashboard')

@section('title', 'Bantuan & Panduan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" style="border: 1.5px solid #BAE6FD; box-shadow: 0 6px 0 #BAE6FD;">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider mb-1.5 shadow-2xs" style="background-color: #FDE047; color: #1E407A;">
                Pusat Bantuan Pengguna
            </span>
            <h1 class="playful-display text-xl sm:text-2xl font-bold" style="color: #1E407A;">
                Panduan &amp; Bantuan SimpulTemu
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 font-semibold mt-1 max-w-2xl">
                Temukan panduan cepat membuat undangan, aturan kuota &amp; paket, serta kontak dukungan langsung jika Anda membutuhkan bantuan.
            </p>
        </div>
        <div class="mascot-pop-stage reveal-active shrink-0 relative inline-flex items-center justify-center mx-auto sm:mx-0 p-1.5" data-mascot-msg="Butuh bantuan? Kami siap bantu! 💕">
            <div class="mascot-pop-circle w-24 h-24 sm:w-28 sm:h-28 md:w-32 md:h-32 rounded-full pointer-events-none" style="background-color: #CFEAFF; box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.9), 0 8px 18px rgba(30, 64, 122, 0.08);"></div>
            <img
                src="{{ asset('images/mascots/mascot-bantuan.png') }}?v=2"
                alt="Maskot SimpulTemu Bantuan"
                class="mascot-pop-char absolute z-10 w-24 sm:w-28 md:w-32 h-auto object-contain pointer-events-none select-none drop-shadow-sm"
            >
        </div>
    </div>

    <!-- Panduan 6 Langkah -->
    <div class="bg-white rounded-3xl p-4 sm:p-6 space-y-3 sm:space-y-4" style="border: 1.5px solid #A7F3D0; box-shadow: 0 6px 0 #A7F3D0;">
        <h2 class="playful-display text-base sm:text-lg font-bold" style="color: #1E407A;">Cara Membuat Undangan dalam 6 Langkah</h2>
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-4">
            @php
                $guideSteps = [
                    ['no' => '1', 'bg' => '#E0F2FE', 'title' => 'Pilih Tema', 'desc' => 'Pilih salah satu dari 10 tema Basic atau 10 tema Premium di menu Tema Undangan atau Wizard Langkah 1.'],
                    ['no' => '2', 'bg' => '#D1FAE5', 'title' => 'Header & Foto Tema', 'desc' => 'Tentukan judul undangan, link unik (slug), serta unggah foto cover & galeri sesuai tema yang dipilih.'],
                    ['no' => '3', 'bg' => '#EDE9FE', 'title' => 'Data Mempelai', 'desc' => 'Isi nama lengkap, nama panggilan, data orang tua kedua mempelai, dan foto profil.'],
                    ['no' => '4', 'bg' => '#FCE7F3', 'title' => 'Jadwal Acara', 'desc' => 'Atur tanggal, jam akad nikah & resepsi, lokasi gedung, dan tautan Google Maps.'],
                    ['no' => '5', 'bg' => '#FEF3C7', 'title' => 'Fitur & Kado', 'desc' => 'Pilih musik latar sesuai kuota paket, aktifkan amplop digital (rekening/QRIS), dan kutipan doa.'],
                    ['no' => '6', 'bg' => '#E0F2FE', 'title' => 'Sebar & Tamu', 'desc' => 'Tambahkan daftar nama tamu lalu publikasikan dan bagikan tautan personal 1-klik via WhatsApp.'],
                ];
            @endphp
            @foreach($guideSteps as $g)
                <div class="p-3 sm:p-4 rounded-2xl border border-slate-200/70 space-y-1 sm:space-y-1.5" style="background-color: {{ $g['bg'] }};">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[9.5px] sm:text-[10px] font-extrabold bg-white text-[#1E407A]">Langkah {{ $g['no'] }}</span>
                    <h3 class="playful-display font-bold text-xs sm:text-sm" style="color: #1E407A;">{{ $g['title'] }}</h3>
                    <p class="text-[11px] sm:text-xs text-slate-700 font-semibold leading-snug sm:leading-relaxed">{{ $g['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Pertanyaan yang Sering Diajukan -->
    <div class="bg-white rounded-3xl p-4 sm:p-6 space-y-3 sm:space-y-4" style="border: 1.5px solid #DDD6FE; box-shadow: 0 6px 0 #DDD6FE;">
        <h2 class="playful-display text-base sm:text-lg font-bold" style="color: #1E407A;">Informasi Penting Seputar Paket &amp; Kuota</h2>
        <div class="grid grid-cols-2 gap-2.5 sm:gap-3 text-[11px] sm:text-sm">
            <div class="p-3 sm:p-4 rounded-2xl bg-[#F8FBFF] border border-sky-100">
                <h3 class="font-extrabold text-[#1E407A] leading-snug">1. Mengapa undangan kedua berbayar Rp10.000?</h3>
                <p class="text-slate-600 font-semibold mt-1 leading-snug sm:leading-relaxed">Paket Basic Gratis hanya berlaku khusus untuk <strong>1 undangan pertama</strong> per akun. Setelah undangan pertama selesai diterbitkan, kuota gratis dianggap terpakai (tidak reset meskipun undangan dihapus). Undangan ke-2 dan seterusnya dikenakan biaya <strong>Rp10.000/undangan</strong>.</p>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-[#F8FBFF] border border-sky-100">
                <h3 class="font-extrabold text-[#1E407A] leading-snug">2. Apakah paket Add-On atau Premium berlaku untuk semua undangan saya?</h3>
                <p class="text-slate-600 font-semibold mt-1 leading-snug sm:leading-relaxed">Tidak. Setiap undangan memiliki paket dan status pembayaran masing-masing. Pembelian Add-On Basic 1 (Rp17.000), Add-On Basic 2 (Rp25.000), maupun Premium (Rp59.000) hanya berlaku untuk <strong>satu undangan yang dibeli</strong>.</p>
            </div>
            <div class="col-span-2 p-3 sm:p-4 rounded-2xl bg-[#F8FBFF] border border-sky-100">
                <h3 class="font-extrabold text-[#1E407A] leading-snug">3. Bisakah saya mengedit undangan setelah dipublikasikan?</h3>
                <p class="text-slate-600 font-semibold mt-1 leading-snug sm:leading-relaxed">Bisa dan bebas revisi kapan saja melalui menu <strong>Undangan Saya &gt; Editor</strong>. Perubahan data akan langsung tampil pada link undangan Anda.</p>
            </div>
        </div>
    </div>

    <!-- Kontak Dukungan Langsung -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" style="border: 1.5px solid #FBCFE8; box-shadow: 0 6px 0 #FBCFE8;">
        <div>
            <h2 class="playful-display text-base sm:text-lg font-bold" style="color: #1E407A;">Butuh Bantuan Langsung?</h2>
            <p class="text-xs sm:text-sm text-slate-600 font-semibold mt-1">Tim SimpulTemu siap membantu kendala pembuatan undangan atau verifikasi pembayaran Anda.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="https://wa.me/6285113272182" target="_blank" rel="noopener noreferrer" class="btn-3d-emerald inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs sm:text-sm font-extrabold">
                <span>Chat WhatsApp (+6285113272182)</span>
            </a>
            <a href="mailto:simpultemu2026@gmail.com" class="btn-3d-white inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white border border-slate-300 hover:bg-slate-50 text-[#1E407A] text-xs sm:text-sm font-extrabold">
                <span>Email Dukungan</span>
            </a>
        </div>
    </div>
</div>
@endsection
