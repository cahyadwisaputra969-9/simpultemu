@extends('layouts.app')

@section('title', 'Daftar - SimpulTemu')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
body {
    background-color: #DFF3FF !important;
}
.playful-auth-scope {
    font-family: 'Nunito', var(--font-sans), sans-serif;
}
.playful-display {
    font-family: 'Fredoka', 'Outfit', sans-serif !important;
    letter-spacing: -0.015em !important;
}

@keyframes slide-up-smooth {
    0% {
        opacity: 0;
        transform: translateY(18px) scale(0.99);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
.animate-slide-up {
    animation: slide-up-smooth 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    will-change: transform, opacity;
}

.auth-split-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
    position: relative;
    z-index: 10;
}
.auth-left-col {
    display: none;
    width: 100%;
}
.auth-right-col {
    display: flex;
    justify-content: center;
    width: 100%;
}
.auth-card {
    width: 100%;
    max-width: 420px;
    min-width: 300px;
}
.auth-phone-back {
    transform: rotate(5deg) scale(0.60);
    transform-origin: top right;
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.auth-phone-back:hover {
    transform: rotate(5deg) scale(0.64) translateY(-4px);
    z-index: 25;
}
.auth-phone-front {
    transform: rotate(-6deg) scale(0.62);
    transform-origin: bottom left;
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.auth-phone-front:hover {
    transform: rotate(-6deg) scale(0.66) translateY(-4px);
}
@media (min-width: 1024px) {
    .auth-split-wrapper {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        gap: 3rem;
    }
    .auth-left-col {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        flex: 1 1 56%;
        max-width: 640px;
    }
    .auth-right-col {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex: 1 1 44%;
        max-width: 450px;
    }
}
</style>
@endpush

@section('content')
<div class="playful-auth-scope min-h-screen flex items-center justify-center pt-24 pb-8 sm:pt-28 sm:pb-12 lg:pt-24 lg:pb-8 px-4 sm:px-6 lg:px-8 relative overflow-hidden"
     style="min-height: 100vh; background-color: #DFF3FF;">

    <!-- Pastel Decorative Circles & Dots -->
    <div class="absolute inset-0 z-0 pointer-events-none select-none overflow-hidden" aria-hidden="true">
        <div class="absolute rounded-full" style="width: 500px; height: 500px; top: -130px; right: -110px; background-color: #BFE8FF;"></div>
        <div class="absolute rounded-full" style="width: 240px; height: 240px; bottom: 20px; left: -80px; background-color: #BFF0D9;"></div>
    </div>

    <div class="auth-split-wrapper w-full max-w-6xl mx-auto flex flex-col lg:flex-row items-center justify-center lg:justify-between gap-8 lg:gap-12 relative z-10">

        <!-- Kolom Kiri: Headline & Ilustrasi Playful (Desktop) -->
        <div class="auth-left-col hidden lg:flex flex-col justify-center items-start animate-slide-up max-w-xl">
            <div class="inline-block mb-3">
                <span class="inline-block px-4 py-1.5 rounded-full text-xs font-extrabold shadow-2xs" style="background-color: #FDE047; color: #1E407A; transform: rotate(-2deg);">
                    Mulai Buat Undangan Gratis
                </span>
            </div>

            <h1 class="playful-display font-bold mb-3" style="color: #1E407A; font-size: clamp(2.15rem, 3.1vw, 2.85rem); line-height: 1.1;">
                Mulai Undangan Digital Anda dalam
                <span class="relative inline-block" style="color: #FF2E3A;">
                    Satu Platform
                    <svg class="block absolute left-0 right-0 w-full pointer-events-none" style="bottom: -6px; height: 10px;" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M1 7.5 C 34 2, 76 1.5, 119 4.5 C 76 7.5, 34 7, 1 7.5 Z" fill="#FACC15"/></svg>
                </span>
            </h1>

            <p class="text-sm sm:text-base text-slate-600 font-semibold leading-relaxed max-w-lg mb-5">
                Daftar akun sekarang dan nikmati kemudahan mendesain undangan pernikahan eksklusif dengan 20 pilihan tema berkelas, musik latar, galeri foto, dan RSVP otomatis.
            </p>

            <!-- Real Theme Dual-Phone Mockup (Same as Beranda) -->
            <div class="relative mb-5 flex items-center justify-center overflow-visible" style="width: 250px; height: 245px;">
                <svg class="absolute pointer-events-none" style="top: 4px; left: 8px; width: 24px; height: 24px;" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#FACC15" d="M12 1.5 14.9 8.6 22.5 9.3 16.8 14.3 18.5 21.8 12 17.8 5.5 21.8 7.2 14.3 1.5 9.3 9.1 8.6Z"/>
                </svg>
                <svg class="absolute pointer-events-none" style="top: 36px; right: 6px; width: 20px; height: 20px;" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#FB7185" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>

                <div class="relative w-full h-full overflow-visible">
                    @if(!empty($heroPhones['back']))
                        <a
                            href="{{ route('themes.demo', ['theme' => $heroPhones['back']['id']]) }}"
                            title="Lihat Demo {{ $heroPhones['back']['name'] }}"
                            class="auth-phone-back block absolute"
                            style="right: 36px; top: 0;"
                        >
                            {!! $heroPhones['back']['mockup_html'] !!}
                        </a>
                    @endif

                    @if(!empty($heroPhones['front']))
                        <a
                            href="{{ route('themes.demo', ['theme' => $heroPhones['front']['id']]) }}"
                            title="Lihat Demo {{ $heroPhones['front']['name'] }}"
                            class="auth-phone-front block absolute z-10"
                            style="left: 36px; bottom: 0;"
                        >
                            {!! $heroPhones['front']['mockup_html'] !!}
                        </a>
                    @endif
                </div>
            </div>

            <!-- Pastel Feature Pills -->
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <span class="px-3.5 py-1.5 rounded-full" style="background-color: #D1F4E3; color: #1E407A;">20 Pilihan Tema</span>
                <span class="px-3.5 py-1.5 rounded-full" style="background-color: #FDE2E7; color: #1E407A;">RSVP &amp; Amplop Digital</span>
                <span class="px-3.5 py-1.5 rounded-full" style="background-color: #E8DEFE; color: #1E407A;">Kirim Sekali Klik</span>
            </div>
        </div>

        <!-- Kolom Kanan: Kartu Form Register Playful -->
        <div class="auth-right-col w-full flex justify-center lg:justify-end animate-slide-up">
            <div class="auth-card w-full max-w-[390px] sm:max-w-[420px] bg-white rounded-3xl border border-sky-100 shadow-[0_18px_45px_rgba(22,46,84,0.12)] p-5 sm:p-6">

                <!-- Logo & Judul -->
                <div class="text-center mb-3">
                    <a href="{{ route('home') }}" class="inline-block mb-1.5 transition-transform hover:scale-105 focus:outline-none" aria-label="SimpulTemu Beranda">
                        <img src="{{ asset('images/logo/logo-simpultemu.png') }}" alt="SimpulTemu" class="h-7 sm:h-8 w-auto mx-auto object-contain">
                    </a>
                    <h2 class="playful-display text-xl sm:text-2xl font-bold leading-tight" style="color: #1E407A;">Daftar SimpulTemu</h2>
                    <p class="mt-0.5 text-xs text-slate-500 font-semibold">Mulai buat undangan pernikahan digitalmu</p>
                </div>

                <!-- Tombol Daftar dengan Google -->
                <div class="mb-3">
                    <a href="{{ route('auth.google') }}" class="btn-3d-white w-full flex items-center justify-center gap-2.5 px-3.5 py-2.5 border border-slate-300 rounded-full text-[#1E407A] bg-white hover:bg-slate-50 font-bold text-xs sm:text-sm group">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        <span>Daftar dengan Google</span>
                    </a>
                </div>

                <!-- Divider Pemisah -->
                <div class="relative my-2.5">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>
                    <div class="relative flex justify-center text-[10px] sm:text-[11px] uppercase tracking-wider">
                        <span class="auth-divider-label px-2.5 bg-white text-slate-400 font-bold">atau daftar dengan email</span>
                    </div>
                </div>

                @if($errors->any())
                    <div class="mb-2.5 bg-red-50 border border-red-200 text-red-600 px-3 py-1.5 rounded-2xl text-xs font-semibold">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Register -->
                <form method="POST" action="{{ route('register') }}" class="space-y-2 sm:space-y-2.5" id="authRegisterForm">
                    @csrf
                    <div>
                        <label for="name" class="block text-xs font-bold text-[#1E407A] mb-0.5">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                            </span>
                            <input id="name" name="name" type="text" required value="{{ old('name') }}" class="w-full pl-9 pr-3.5 py-2 bg-[#F8FBFF] border border-slate-200 rounded-2xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="Nama Lengkap">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-[#1E407A] mb-0.5">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                            </span>
                            <input id="email" name="email" type="email" required value="{{ old('email') }}" class="w-full pl-9 pr-3.5 py-2 bg-[#F8FBFF] border border-slate-200 rounded-2xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="nama@email.com">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label for="password" class="block text-xs font-bold text-[#1E407A] mb-0.5">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" required class="w-full pl-3 pr-8 py-2 bg-[#F8FBFF] border border-slate-200 rounded-2xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="Min. 8 karakter">
                                <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat password">
                                    <svg class="w-3.5 h-3.5 eye-icon-show" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    <svg class="w-3.5 h-3.5 eye-icon-hide hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-[#1E407A] mb-0.5">Ulangi Password</label>
                            <div class="relative">
                                <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full pl-3 pr-8 py-2 bg-[#F8FBFF] border border-slate-200 rounded-2xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#FF2E3A] focus:ring-2 focus:ring-[#FF2E3A]/20 transition-all duration-200" placeholder="Konfirmasi">
                                <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat konfirmasi password">
                                    <svg class="w-3.5 h-3.5 eye-icon-show" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    <svg class="w-3.5 h-3.5 eye-icon-hide hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pt-1.5">
                        <button type="submit" id="btnRegisterSubmit" class="btn-3d-red w-full py-3 px-5 rounded-full font-extrabold text-white bg-[#FF2E3A] text-xs sm:text-sm flex items-center justify-center cursor-pointer">
                            Daftar
                        </button>
                    </div>
                </form>

                <!-- Switch ke Login -->
                <p class="mt-3.5 text-center text-xs text-slate-500 font-semibold">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-extrabold text-[#FF2E3A] hover:underline ml-1">Masuk sekarang</a>
                </p>

                <!-- Footer Ketentuan Layanan -->
                <p class="mt-2.5 pt-2 border-t border-slate-100 text-center text-[10px] text-slate-400 leading-tight">
                    Dengan mendaftar, Anda menyetujui Ketentuan &amp; Kebijakan Privasi SimpulTemu.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function togglePasswordVisibility(inputId, button) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const showIcon = button.querySelector('.eye-icon-show');
    const hideIcon = button.querySelector('.eye-icon-hide');
    if (input.type === 'password') {
        input.type = 'text';
        if (showIcon) showIcon.classList.add('hidden');
        if (hideIcon) hideIcon.classList.remove('hidden');
    } else {
        input.type = 'password';
        if (showIcon) showIcon.classList.remove('hidden');
        if (hideIcon) hideIcon.classList.add('hidden');
    }
}
</script>
@endsection
