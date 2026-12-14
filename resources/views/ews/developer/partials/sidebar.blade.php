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

<!-- AIRY ICE-FROST LIGHT EXECUTIVE SIDEBAR -->
<aside class="hidden md:flex flex-col w-64 bg-gradient-to-b from-white via-[#f7fafe] to-[#edf4fc] text-slate-700 shrink-0 h-full border-r border-slate-200/90 shadow-sm z-20 select-none relative overflow-hidden">
    <!-- Subtle top-right ambient tint -->
    <div class="pointer-events-none absolute -top-14 -right-14 w-40 h-40 rounded-full bg-blue-100/70 blur-2xl"></div>

    <!-- Brand logo -->
    <div class="h-16 px-5 border-b border-slate-200/80 flex items-center gap-3 shrink-0 bg-white/95 backdrop-blur-md relative z-10">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-slate-100 border border-slate-200 p-1 flex items-center justify-center shadow-2xs shrink-0">
            <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana" class="w-full h-full object-contain">
        </div>
        <div class="min-w-0">
            <h1 class="text-sm font-black tracking-wide text-slate-900 uppercase leading-none">Dashboard</h1>
        </div>
    </div>

    <!-- Menu Navigation -->
    <div class="flex-1 px-3.5 py-5 space-y-5 overflow-y-auto custom-scroll relative z-10 flex flex-col justify-between">
        <div>
            <div class="space-y-1.5">
                <!-- 1. Dashboard -->
                <a href="{{ route('ews.developer.dashboard') }}" id="nav-dashboard"
                    class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ $isDashboardActive ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-700 hover:bg-blue-50/80 hover:text-blue-700 border border-transparent' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-all {{ $isDashboardActive ? 'bg-white/20 text-white' : 'bg-white text-blue-600 border border-slate-200/90 shadow-2xs group-hover:border-blue-200' }}">
                        <i class="bi bi-speedometer2 text-sm"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block text-xs {{ $isDashboardActive ? 'font-bold text-white' : 'font-semibold text-slate-800 group-hover:text-blue-700' }} leading-tight">Dashboard</span>
                    </div>
                    <i class="bi bi-chevron-right text-[10px] {{ $isDashboardActive ? 'text-white/80' : 'text-slate-400 opacity-0 group-hover:opacity-100' }} transition-opacity"></i>
                </a>

                <!-- 2. Register Flat -->
                <a href="{{ route('ews.developer.flats.create') }}" id="nav-register-flat"
                    class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ $isRegisterFlatActive ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-md shadow-emerald-500/20' : 'text-slate-700 hover:bg-emerald-50/70 hover:text-emerald-700 border border-transparent' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-all {{ $isRegisterFlatActive ? 'bg-white/20 text-white' : 'bg-white text-emerald-600 border border-slate-200/90 shadow-2xs group-hover:border-emerald-200' }}">
                        <i class="bi bi-plus-circle-fill text-sm"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block text-xs {{ $isRegisterFlatActive ? 'font-bold text-white' : 'font-semibold text-slate-800 group-hover:text-emerald-700' }} leading-tight">Register Flat</span>
                    </div>
                    <i class="bi bi-chevron-right text-[10px] {{ $isRegisterFlatActive ? 'text-white/80' : 'text-slate-400 opacity-0 group-hover:opacity-100' }} transition-opacity"></i>
                </a>
            </div>
        </div>

        <!-- Audit & Activity (Hidden for now) -->
        <div class="d-none hidden" style="display: none;">
            <span class="block px-3 text-[9px] font-black uppercase tracking-wider text-slate-400 mb-2">Audit & Activity</span>
            <div class="space-y-1">
                <a href="{{ route('ews.developer.logs') }}" id="nav-developer-logs"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs {{ $isDeveloperLogsActive ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:bg-slate-100 font-medium' }} transition-all">
                    <i class="bi bi-journal-text"></i>
                    <span>Developer Logs</span>
                </a>
            </div>
        </div>

        <!-- Active Account Card -->
        <div class="rounded-2xl bg-white/95 border border-slate-200/90 p-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <div class="relative shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-black text-xs flex items-center justify-center shadow-sm">
                        {{ strtoupper(substr($sidebarUser->name ?? 'DV', 0, 2)) }}
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 border-2 border-white"></span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-extrabold text-slate-900 truncate leading-tight">{{ ucfirst($sidebarUser->name ?? 'Developer') }}</p>
                    <p class="text-[9.5px] text-slate-500 font-mono truncate mt-0.5">+91 {{ $sidebarUser->mobile ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Session Details -->
    <div class="p-3.5 border-t border-slate-200/80 bg-white/90 shrink-0 relative z-10">
        <a href="{{ route('ews.developer.logout') }}"
            class="group w-full py-2.5 px-3 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white rounded-xl text-[10px] font-black uppercase tracking-wider transition-all duration-200 flex items-center justify-center gap-2 border border-rose-200 hover:border-rose-600 shadow-2xs">
            <i class="bi bi-power text-xs group-hover:scale-110 transition-transform"></i>
            <span>Logout Session</span>
        </a>
    </div>
</aside>
