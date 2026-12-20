@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('container_max_width', 'max-w-[1720px] w-full')

@section('content')
<div class="space-y-6">
    <!-- Header Title -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider mb-1.5 shadow-2xs" style="background-color: #FDE047; color: #1E407A;">
                Panel Kontrol Administrator
            </span>
            <h1 class="playful-display text-2xl sm:text-3xl font-bold" style="color: #1E407A;">Admin Dashboard</h1>
            <p class="text-sm text-slate-600 font-semibold mt-1">Kelola seluruh pengguna, katalog tema, undangan, dan moderasi komentar dalam satu kendali.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300 shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Sistem Aktif
            </span>
        </div>
    </div>

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5">
        <!-- 1. Total Users -->
        <a href="{{ route('admin.users.index') }}" class="admin-enter group playful-dash-card bg-white p-5 rounded-3xl block" style="--card-shadow: #BAE6FD; border: 1.5px solid #BAE6FD; animation-delay: 40ms;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Total Pengguna</p>
                    <h3 class="playful-display text-2xl font-bold mt-1 group-hover:text-[#FF2E3A] transition-colors" style="color: #1E407A;" data-count-to="{{ (int) $totalUsers }}">{{ number_format($totalUsers) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#E0F2FE] text-[#0284C7] border border-[#BAE6FD] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-[#0284C7] font-extrabold">
                <span>Kelola pengguna</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- 2. Total Invitations -->
        <a href="{{ route('admin.invitations.index') }}" class="admin-enter group playful-dash-card bg-white p-5 rounded-3xl block" style="--card-shadow: #DDD6FE; border: 1.5px solid #DDD6FE; animation-delay: 100ms;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Total Undangan</p>
                    <h3 class="playful-display text-2xl font-bold mt-1 group-hover:text-[#FF2E3A] transition-colors" style="color: #1E407A;" data-count-to="{{ (int) $totalInvitations }}">{{ number_format($totalInvitations) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#EDE9FE] text-violet-600 border border-[#DDD6FE] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-violet-600 font-extrabold">
                <span>Lihat semua undangan</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- 3. Active Themes -->
        <a href="{{ route('admin.themes.index') }}" class="admin-enter group playful-dash-card bg-white p-5 rounded-3xl block" style="--card-shadow: #A7F3D0; border: 1.5px solid #A7F3D0; animation-delay: 160ms;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Tema Aktif</p>
                    <h3 class="playful-display text-2xl font-bold mt-1 group-hover:text-[#FF2E3A] transition-colors" style="color: #1E407A;" data-count-to="{{ (int) $activeThemes }}">{{ number_format($activeThemes) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#D1FAE5] text-emerald-600 border border-[#A7F3D0] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-emerald-700 font-extrabold">
                <span>Kelola katalog tema</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- 4. Total Comments -->
        <a href="{{ route('admin.comments.index') }}" class="admin-enter group playful-dash-card bg-white p-5 rounded-3xl block" style="--card-shadow: #FDE68A; border: 1.5px solid #FDE68A; animation-delay: 220ms;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Total Ucapan</p>
                    <h3 class="playful-display text-2xl font-bold mt-1 group-hover:text-[#FF2E3A] transition-colors" style="color: #1E407A;" data-count-to="{{ (int) $totalComments }}">{{ number_format($totalComments) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#FEF3C7] text-amber-600 border border-[#FDE68A] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-amber-700 font-extrabold">
                <span>Moderasi ucapan</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- 5. Total Music -->
        <a href="{{ route('admin.music.index') }}" class="admin-enter group playful-dash-card bg-white p-5 rounded-3xl block" style="--card-shadow: #FBCFE8; border: 1.5px solid #FBCFE8; animation-delay: 280ms;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Pustaka Lagu</p>
                    <h3 class="playful-display text-2xl font-bold mt-1 group-hover:text-[#FF2E3A] transition-colors" style="color: #1E407A;" data-count-to="{{ (int) ($totalMusic ?? 0) }}">{{ number_format($totalMusic ?? 0) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#FCE7F3] text-[#FF2E3A] border border-[#FBCFE8] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-[#FF2E3A] font-extrabold">
                <span>Kelola musik</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>
    </div>

    <!-- Analytics Charts Row: Pendapatan 6 Bulan Terakhir & Tema Terpopuler -->
    <style>
        .admin-charts-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media (min-width: 1024px) {
            .admin-charts-grid {
                grid-template-columns: 7fr 5fr;
            }
        }
        .admin-revenue-bars {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 0.75rem;
            align-items: end;
            padding-top: 1rem;
        }
        @keyframes adminCardUp {
            0% {
                opacity: 0;
                transform: translateY(16px) scale(0.98);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        @keyframes adminBarRise {
            0% {
                opacity: 0.2;
                transform: scaleY(0);
            }
            100% {
                opacity: 1;
                transform: scaleY(1);
            }
        }
        @keyframes adminProgressGrow {
            0% {
                opacity: 0.2;
                transform: scaleX(0);
            }
            100% {
                opacity: 1;
                transform: scaleX(1);
            }
        }
        .admin-enter {
            opacity: 0;
            animation: adminCardUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            will-change: transform, opacity;
        }
        .admin-bar-rise {
            transform-origin: bottom center;
            transform: scaleY(0);
            animation: adminBarRise 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            will-change: transform, opacity;
        }
        .admin-progress-grow {
            transform-origin: left center;
            transform: scaleX(0);
            animation: adminProgressGrow 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            will-change: transform, opacity;
        }
    </style>
    <div class="admin-charts-grid">
        <!-- Chart 1: Pendapatan 6 Bulan Terakhir -->
        <div class="admin-enter bg-white rounded-3xl p-5 sm:p-6 flex flex-col justify-between" style="border: 1.5px solid #BAE6FD; box-shadow: 0 6px 0 #BAE6FD; animation-delay: 240ms;">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="playful-display text-base sm:text-lg font-bold" style="color: #1E407A;">Pendapatan 6 Bulan Terakhir</h3>
                    <p class="text-xs text-slate-500 font-semibold mt-0.5">Total transaksi sukses per bulan</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold" style="background-color: #E0F2FE; color: #1E407A;" data-count-to="{{ (int) collect($revenueChart ?? [])->sum('amount') }}" data-count-prefix="Total: Rp ">
                    Total: Rp {{ number_format(collect($revenueChart ?? [])->sum('amount'), 0, ',', '.') }}
                </span>
            </div>

            <div class="admin-revenue-bars">
                @foreach(($revenueChart ?? []) as $barIdx => $bar)
                @php
                    $barPx = max(12, (int) round(($bar['height_pct'] / 100) * 145));
                    $barDelay = 280 + ($barIdx * 90);
                @endphp
                <div class="flex flex-col items-center justify-end group">
                    <div class="text-[10px] font-extrabold text-slate-500 mb-1.5 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                        {{ $bar['formatted'] }}
                    </div>
                    <div
                        class="admin-bar-rise w-full transition-all duration-300 group-hover:brightness-95"
                        style="max-width: 68px; height: {{ $barPx }}px; border-radius: 14px 14px 6px 6px; background-color: {{ $bar['is_current'] ? '#FF2E3A' : '#CCE8FF' }}; animation-delay: {{ $barDelay }}ms;"
                        title="{{ $bar['label'] }}: {{ $bar['formatted'] }}"
                    ></div>
                    <span class="mt-2.5 text-xs font-bold {{ $bar['is_current'] ? 'text-[#FF2E3A]' : 'text-slate-500' }}">
                        {{ $bar['label'] }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Chart 2: Tema Terpopuler -->
        <div class="admin-enter bg-white rounded-3xl p-5 sm:p-6 flex flex-col justify-between" style="border: 1.5px solid #FBCFE8; box-shadow: 0 6px 0 #FBCFE8; animation-delay: 320ms;">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h3 class="playful-display text-base sm:text-lg font-bold" style="color: #1E407A;">Tema Terpopuler</h3>
                <a href="{{ route('admin.themes.index') }}" class="text-xs font-extrabold text-[#FF2E3A] hover:underline">Kelola &rarr;</a>
            </div>

            @php
                $themeBarColors = ['#FF2E3A', '#FB7185', '#FACC15', '#60A5FA', '#7DD3FC'];
                $maxThemeCount = max(1, (int) ($popularThemes->max('invitations_count') ?? 1));
            @endphp
            <div class="space-y-3.5 my-auto">
                @forelse(($popularThemes ?? []) as $ptIdx => $pt)
                @php
                    $barPct = $pt->invitations_count > 0
                        ? max(10, (int) round(($pt->invitations_count / $maxThemeCount) * 100))
                        : 4;
                    $barColor = $themeBarColors[$ptIdx % count($themeBarColors)];
                    $ptDelay = 360 + ($ptIdx * 100);
                @endphp
                <div>
                    <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                        <span class="truncate pr-2" style="color: #1E407A;">{{ $pt->name }}</span>
                        <span class="text-slate-500 font-extrabold shrink-0" data-count-to="{{ (int) $pt->invitations_count }}" data-count-suffix="x">{{ $pt->invitations_count }}x</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full overflow-hidden" style="background-color: #EEF6FF;">
                        <div class="admin-progress-grow h-full rounded-full" style="width: {{ $barPct }}%; background-color: {{ $barColor }}; animation-delay: {{ $ptDelay }}ms;"></div>
                    </div>
                </div>
                @empty
                <p class="text-xs text-slate-400 text-center py-6">Belum ada data penggunaan tema.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Activity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users Table -->
        <div class="admin-enter bg-white rounded-3xl p-5 sm:p-6" style="border: 1.5px solid #BAE6FD; box-shadow: 0 6px 0 #BAE6FD; animation-delay: 380ms;">
            <div class="flex items-center justify-between mb-4 pb-3" style="border-bottom: 2px dashed #BAE6FD;">
                <h3 class="playful-display text-base sm:text-lg font-bold" style="color: #1E407A;">Pengguna Terbaru</h3>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-extrabold text-[#FF2E3A] hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-semibold uppercase">
                            <th class="py-2.5">User</th>
                            <th class="py-2.5">Role</th>
                            <th class="py-2.5">Paket</th>
                            <th class="py-2.5 text-right">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentUsers as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3">
                                <div class="font-bold text-slate-800">{{ $u->name }}</div>
                                <div class="text-slate-400 text-[11px]">{{ $u->email }}</div>
                            </td>
                            <td class="py-3">
                                @if($u->role === 'admin')
                                <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-[10px] font-bold">Admin</span>
                                @else
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-medium">User</span>
                                @endif
                            </td>
                            <td class="py-3">
                                @if($u->is_premium)
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Premium</span>
                                @else
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px]">Basic</span>
                                @endif
                            </td>
                            <td class="py-3 text-right text-slate-400">
                                {{ $u->created_at ? $u->created_at->diffForHumans() : '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-slate-400">Belum ada pengguna.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Comments Table -->
        <div class="admin-enter bg-white rounded-3xl p-5 sm:p-6" style="border: 1.5px solid #DDD6FE; box-shadow: 0 6px 0 #DDD6FE; animation-delay: 460ms;">
            <div class="flex items-center justify-between mb-4 pb-3" style="border-bottom: 2px dashed #DDD6FE;">
                <h3 class="playful-display text-base sm:text-lg font-bold" style="color: #1E407A;">Ucapan &amp; Doa Terbaru</h3>
                <a href="{{ route('admin.comments.index') }}" class="text-xs font-extrabold text-[#FF2E3A] hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentComments as $c)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100/80 flex flex-col gap-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-800">{{ $c->name }}</span>
                        <span class="text-[10px] text-slate-400">{{ $c->created_at ? $c->created_at->diffForHumans() : '-' }}</span>
                    </div>
                    <p class="text-slate-600 line-clamp-2 italic">"{{ $c->message }}"</p>
                    <div class="flex items-center justify-between pt-1 border-t border-slate-200/60 text-[11px]">
                        <span class="text-slate-500">Undangan: <strong class="text-slate-700">{{ $c->invitation->title ?? 'Undangan #' . $c->invitation_id }}</strong></span>
                        @if($c->status === 'approved')
                        <span class="text-emerald-600 font-semibold">Disetujui</span>
                        @elseif($c->status === 'rejected')
                        <span class="text-red-500 font-semibold">Ditolak</span>
                        @else
                        <span class="text-amber-600 font-semibold">Pending</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-slate-400 text-xs">Belum ada ucapan yang masuk.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('[data-count-to]');
    counters.forEach(function (el, idx) {
        const target = parseInt(el.getAttribute('data-count-to') || '0', 10);
        const prefix = el.getAttribute('data-count-prefix') || '';
        const suffix = el.getAttribute('data-count-suffix') || '';
        if (isNaN(target) || target <= 0) {
            el.textContent = prefix + '0' + suffix;
            return;
        }

        const duration = 1050;
        const startDelay = idx * 60;

        el.textContent = prefix + '0' + suffix;

        setTimeout(function () {
            const startTime = performance.now();
            function tick(now) {
                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(eased * target);
                el.textContent = prefix + current.toLocaleString('id-ID') + suffix;
                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = prefix + target.toLocaleString('id-ID') + suffix;
                }
            }
            requestAnimationFrame(tick);
        }, startDelay);
    });
});
</script>
@endpush
