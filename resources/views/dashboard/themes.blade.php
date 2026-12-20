@extends('layouts.dashboard')

@section('title', 'Tema Undangan')

@section('content')
<div class="space-y-6">
    <!-- Header & Filter -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4" style="border: 1.5px solid #BAE6FD; box-shadow: 0 6px 0 #BAE6FD;">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider mb-1.5 shadow-2xs" style="background-color: #FDE047; color: #1E407A;">
                Koleksi Desain Eksklusif
            </span>
            <h1 class="playful-display text-xl sm:text-2xl font-bold" style="color: #1E407A;">
                20 Tema Undangan Pernikahan
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 font-semibold mt-1">
                Pilih desain favorit Anda: 10 tema Basic (gratis untuk undangan pertama) dan 10 tema Premium (Rp59.000/undangan).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button type="button" onclick="filterDashThemes('all')" id="dash-filter-all" class="dash-theme-tab btn-3d-red px-4 py-2 rounded-full text-xs font-extrabold bg-[#FF2E3A] text-white cursor-pointer">
                Semua ({{ $themes->count() }})
            </button>
            <button type="button" onclick="filterDashThemes('basic')" id="dash-filter-basic" class="dash-theme-tab btn-3d-white px-4 py-2 rounded-full text-xs font-bold bg-white border border-slate-300 text-[#1E407A] hover:bg-slate-50 cursor-pointer">
                Basic ({{ $themes->where('is_premium', false)->count() }})
            </button>
            <button type="button" onclick="filterDashThemes('premium')" id="dash-filter-premium" class="dash-theme-tab btn-3d-white px-4 py-2 rounded-full text-xs font-bold bg-white border border-slate-300 text-[#1E407A] hover:bg-slate-50 cursor-pointer">
                Premium ({{ $themes->where('is_premium', true)->count() }})
            </button>
        </div>
    </div>

    <!-- 20 Themes Grid -->
    <style>
        .dash-theme-mockup-wrap {
            transform: scale(0.56);
            transform-origin: center;
            margin-top: -3.2rem;
            margin-bottom: -3.2rem;
        }
        @media (min-width: 640px) {
            .dash-theme-mockup-wrap {
                transform: scale(0.84);
                margin-top: -1rem;
                margin-bottom: -1rem;
            }
        }
    </style>
    @php
        $dashThemePastels = [
            ['bg' => '#FCE7F3', 'shadow' => '#FBCFE8'],
            ['bg' => '#E0F2FE', 'shadow' => '#BAE6FD'],
            ['bg' => '#EDE9FE', 'shadow' => '#DDD6FE'],
            ['bg' => '#D1FAE5', 'shadow' => '#A7F3D0'],
            ['bg' => '#FEF3C7', 'shadow' => '#FDE68A'],
        ];
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
        @foreach($themes as $tIdx => $theme)
            @php
                $isPremium = !empty($theme['is_premium']) || ($theme['tier'] ?? '') === 'premium';
                $priceFormatted = ($theme['price'] ?? 0) > 0 ? 'Rp ' . number_format($theme['price'], 0, ',', '.') : 'Gratis';
                $tPastel = $dashThemePastels[$tIdx % count($dashThemePastels)];
            @endphp
            <div class="dash-theme-card playful-dash-card bg-white rounded-2xl sm:rounded-3xl overflow-hidden flex flex-col justify-between group p-1.5" data-tier="{{ $isPremium ? 'premium' : 'basic' }}" style="--card-shadow: {{ $tPastel['shadow'] }}; border: 1.5px solid {{ $tPastel['shadow'] }};">
                <!-- Top Section with Phone Mockup -->
                <div class="p-2 sm:p-3 rounded-xl sm:rounded-2xl flex flex-col items-center justify-center relative overflow-hidden" style="background-color: {{ $tPastel['bg'] }};">
                    <div class="w-full flex items-center justify-between mb-1 sm:mb-1.5 z-10">
                        <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[8px] sm:text-[9px] font-semibold uppercase tracking-wider bg-white/90 text-stone-700 border border-stone-200">
                            {{ $isPremium ? 'Premium' : 'Basic' }}
                        </span>
                        <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[8px] sm:text-[9px] font-semibold uppercase tracking-wider {{ $isPremium ? 'bg-amber-500 text-stone-950 font-bold' : 'bg-emerald-600 text-white' }}">
                            {{ $priceFormatted }}
                        </span>
                    </div>

                    <div class="dash-theme-mockup-wrap">
                        {!! $theme['mockup_html'] !!}
                    </div>
                </div>

                <!-- Details & Actions -->
                <div class="p-2.5 sm:p-4 flex-1 flex flex-col justify-between space-y-2 sm:space-y-2.5 bg-white">
                    <div>
                        <div class="flex items-center justify-between gap-1">
                            <h3 class="font-heading font-serif text-xs sm:text-sm font-bold text-slate-900 group-hover:text-[#FF2E3A] transition-colors truncate" title="{{ $theme['name'] }}">
                                {{ $theme['name'] }}
                            </h3>
                            @if(!empty($theme['layout']))
                                <span class="hidden sm:inline-block text-[8px] uppercase font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 shrink-0">
                                    {{ $theme['layout'] }}
                                </span>
                            @endif
                        </div>
                        <p class="text-[10.5px] sm:text-xs text-slate-600 line-clamp-2 mt-0.5 sm:mt-1 leading-snug sm:leading-relaxed">
                            {{ $theme['description'] }}
                        </p>
                    </div>

                    <div class="pt-2 sm:pt-2.5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                        <a href="{{ route('themes.demo', $theme['id']) }}" target="_blank" rel="noopener noreferrer" class="btn-3d-white btn-heartbeat-pulse btn-demo-outline py-1.5 px-2 rounded-full text-[11px] sm:text-xs font-extrabold text-center transition-colors">
                            Lihat Demo
                        </a>
                        @if($canStartNew)
                            <a href="{{ route('dashboard.invitations.create', ['theme_id' => $theme['id']]) }}" class="btn-3d-red py-1.5 px-2 rounded-full text-[11px] sm:text-xs font-extrabold text-center bg-[#FF2E3A] text-white">
                                Pakai Tema
                            </a>
                        @else
                            <button type="button" onclick="openNewInvitationModal(null, 'Kuota undangan gratis pertama sudah digunakan. Beli slot undangan baru untuk memakai tema ini.')" class="btn-3d-red py-1.5 px-2 rounded-full text-[11px] sm:text-xs font-extrabold text-center bg-[#FF2E3A] text-white cursor-pointer">
                                Pakai Tema
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
function filterDashThemes(tier) {
    const cards = document.querySelectorAll('.dash-theme-card');
    const tabs = document.querySelectorAll('.dash-theme-tab');

    tabs.forEach(function(tab) {
        tab.classList.remove('btn-3d-red', 'bg-[#FF2E3A]', 'text-white', 'font-extrabold');
        tab.classList.add('btn-3d-white', 'bg-white', 'border', 'border-slate-300', 'text-[#1E407A]', 'font-bold');
    });

    const activeBtn = document.getElementById('dash-filter-' + tier);
    if (activeBtn) {
        activeBtn.classList.remove('btn-3d-white', 'bg-white', 'border', 'border-slate-300', 'text-[#1E407A]', 'font-bold');
        activeBtn.classList.add('btn-3d-red', 'bg-[#FF2E3A]', 'text-white', 'font-extrabold');
    }

    cards.forEach(function(card) {
        const cardTier = card.getAttribute('data-tier');
        if (tier === 'all' || cardTier === tier) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}
window.filterDashThemes = filterDashThemes;
</script>
@endpush
