@php
    $sidebarUser = $user ?? auth()->user();
    
    // Resolve Zone Title
    $rawZone = $displayZoneName ?? (!empty($sidebarUser->district_name) ? $sidebarUser->district_name : (!empty($sidebarUser->zone_name) ? $sidebarUser->zone_name : 'Zone'));
    $zoneTitle = str_contains(strtoupper($rawZone), 'ZONE') ? strtoupper($rawZone) : strtoupper($rawZone) . ' Zone';

    // Current route & view checks
    $isDashboardRoute = request()->routeIs('ews.developer.dashboard') || request()->routeIs('ews.developer.flats.show');
    $currentViewParam = request('view') ?? ($currentView ?? null);
    $ownershipScopeParam = request('ownership_scope') ?? null;

    $isDashboardActive = $isDashboardRoute && (!$currentViewParam || $currentViewParam === 'dashboard');
    $isDistrictActive = ($isDashboardRoute && $currentViewParam === 'district') || request()->routeIs('ews.developer.districts-stats');
    $isMyFlatsActive = $isDashboardRoute && ($currentViewParam === 'my_flats' || $ownershipScopeParam === 'my_flats');
    $isRegisterFlatActive = request()->routeIs('ews.developer.flats.create');
    $isDeveloperLogsActive = request()->routeIs('ews.developer.logs');
@endphp

<!-- SOFT SLATE-NAVY EXECUTIVE SIDEBAR -->
<aside class="hidden md:flex flex-col w-64 bg-gradient-to-b from-[#233047] via-[#2a3954] to-[#202d42] text-slate-200 shrink-0 h-full border-r border-slate-700/60 shadow-xl z-20 select-none relative overflow-hidden">
    <!-- Ambient Top Accent -->
    <div class="pointer-events-none absolute -top-16 -left-16 w-48 h-48 rounded-full bg-sky-400/12 blur-3xl"></div>

    <!-- Brand logo -->
    <div class="h-16 px-5 border-b border-white/10 flex items-center gap-3 shrink-0 bg-[#1c273b]/80 backdrop-blur-md relative z-10">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-400 via-sky-400 to-emerald-400 p-[1px] shadow-md shadow-sky-500/20 shrink-0">
            <div class="w-full h-full rounded-[11px] bg-[#1e2a3f] flex items-center justify-center">
                <i class="bi bi-buildings-fill text-transparent bg-clip-text bg-gradient-to-tr from-sky-200 to-emerald-200 text-base"></i>
            </div>
        </div>
        <div class="min-w-0">
            <div class="flex items-center gap-1.5">
                <h1 class="text-xs font-black tracking-wide text-white uppercase leading-none">EWS Portal</h1>
                <span class="px-1.5 py-0.5 rounded bg-indigo-400/20 border border-indigo-300/35 text-[7.5px] font-extrabold text-indigo-200 uppercase tracking-wider leading-none">Pro</span>
            </div>
            <p class="text-[8.5px] text-slate-300/80 font-mono tracking-widest uppercase mt-1 truncate">Developer Hub • Haryana</p>
        </div>
    </div>

    <!-- Menu Navigation -->
    <div class="flex-1 px-3.5 py-5 space-y-5 overflow-y-auto custom-scroll relative z-10 flex flex-col justify-between">
        <div>
            <div class="px-2.5 flex items-center justify-between mb-2.5">
                <span class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-500">Navigation</span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399]"></span>
            </div>

            <div class="space-y-1.5">
                <!-- 1. Dashboard -->
                <a href="{{ route('ews.developer.dashboard') }}" id="nav-dashboard"
                    class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ $isDashboardActive ? 'bg-gradient-to-r from-indigo-600/25 via-sky-500/15 to-transparent text-white border border-indigo-400/30 shadow-md shadow-indigo-950/40' : 'text-slate-300 hover:bg-white/[0.04] hover:text-white border border-transparent' }}">
                    @if($isDashboardActive)
                        <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-gradient-to-b from-sky-400 to-indigo-400 shadow-[0_0_10px_#38bdf8]"></span>
                    @endif
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-all {{ $isDashboardActive ? 'bg-gradient-to-br from-sky-500 to-indigo-600 text-white shadow-sm shadow-sky-500/30' : 'bg-slate-800/90 text-slate-400 group-hover:text-sky-300 group-hover:bg-slate-800 border border-slate-700/60' }}">
                        <i class="bi bi-speedometer2 text-sm"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block text-xs {{ $isDashboardActive ? 'font-bold text-white' : 'font-semibold text-slate-200' }} leading-tight">Dashboard</span>
                        <span class="block text-[9px] {{ $isDashboardActive ? 'text-sky-200/80' : 'text-slate-500 group-hover:text-slate-400' }} truncate mt-0.5">Command & Matrix</span>
                    </div>
                    <i class="bi bi-chevron-right text-[10px] {{ $isDashboardActive ? 'text-sky-300' : 'text-slate-600 opacity-0 group-hover:opacity-100' }} transition-opacity"></i>
                </a>

                <!-- 2. Register Flat -->
                <a href="{{ route('ews.developer.flats.create') }}" id="nav-register-flat"
                    class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ $isRegisterFlatActive ? 'bg-gradient-to-r from-emerald-600/25 via-teal-500/15 to-transparent text-white border border-emerald-400/30 shadow-md shadow-emerald-950/40' : 'text-slate-300 hover:bg-white/[0.04] hover:text-white border border-transparent' }}">
                    @if($isRegisterFlatActive)
                        <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-gradient-to-b from-emerald-400 to-teal-400 shadow-[0_0_10px_#34d399]"></span>
                    @endif
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-all {{ $isRegisterFlatActive ? 'bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-sm shadow-emerald-500/30' : 'bg-slate-800/90 text-slate-400 group-hover:text-emerald-300 group-hover:bg-slate-800 border border-slate-700/60' }}">
                        <i class="bi bi-plus-circle-fill text-sm"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block text-xs {{ $isRegisterFlatActive ? 'font-bold text-white' : 'font-semibold text-slate-200' }} leading-tight">Register Flat</span>
                        <span class="block text-[9px] {{ $isRegisterFlatActive ? 'text-emerald-200/80' : 'text-slate-500 group-hover:text-slate-400' }} truncate mt-0.5">Add New EWS Unit</span>
                    </div>
                    <span class="px-1.5 py-0.5 rounded bg-emerald-500/15 border border-emerald-400/25 text-[8px] font-bold text-emerald-300 uppercase">New</span>
                </a>
            </div>
        </div>

        <!-- Audit & Activity (Hidden for now) -->
        <div class="d-none hidden" style="display: none;">
            <span class="block px-3 text-[9px] font-black uppercase tracking-wider text-slate-400 mb-2">Audit & Activity</span>
            <div class="space-y-1">
                <a href="{{ route('ews.developer.logs') }}" id="nav-developer-logs"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs {{ $isDeveloperLogsActive ? 'bg-slate-800 text-white font-bold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white font-medium' }} transition-all">
                    <i class="bi bi-journal-text {{ $isDeveloperLogsActive ? 'text-sky-400' : 'text-slate-400' }}"></i>
                    <span>Developer Logs</span>
                </a>
            </div>
        </div>

        <!-- Active Account & Workflow Status Card -->
        <div class="rounded-2xl bg-white/[0.08] border border-white/[0.12] p-3.5 space-y-3 backdrop-blur-sm shadow-inner">
            <div class="flex items-center gap-2.5">
                <div class="relative shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-400 to-sky-400 text-white font-black text-xs flex items-center justify-center shadow-md">
                        {{ strtoupper(substr($sidebarUser->name ?? 'DV', 0, 2)) }}
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-[#233047]"></span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold text-white truncate leading-tight">{{ $sidebarUser->name ?? 'Developer' }}</p>
                    <p class="text-[9px] text-slate-300 font-mono truncate mt-0.5">+91 {{ $sidebarUser->mobile ?? 'N/A' }}</p>
                </div>
            </div>
            <div class="pt-2 border-t border-white/[0.1] flex items-center justify-between text-[9px]">
                <span class="text-slate-300 flex items-center gap-1">
                    <i class="bi bi-patch-check-fill text-emerald-300"></i> Verified Builder
                </span>
                <span class="px-1.5 py-0.5 rounded bg-sky-400/15 text-sky-200 font-mono font-bold border border-sky-300/25">STP Linked</span>
            </div>
        </div>
    </div>

    <!-- Bottom Session Details -->
    <div class="p-3.5 border-t border-white/10 bg-[#1c273b]/80 shrink-0 relative z-10">
        <a href="{{ route('ews.developer.logout') }}"
            class="group w-full py-2.5 px-3 bg-gradient-to-r from-rose-500/20 to-red-500/15 hover:from-rose-600 hover:to-red-600 text-rose-200 hover:text-white rounded-xl text-[10px] font-black uppercase tracking-wider transition-all duration-200 flex items-center justify-center gap-2 border border-rose-400/35 hover:border-rose-500 shadow-sm hover:shadow-rose-600/25">
            <i class="bi bi-power text-xs group-hover:scale-110 transition-transform"></i>
            <span>Logout Session</span>
        </a>
    </div>
</aside>
