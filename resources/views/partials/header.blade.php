<header class="hfa-main-header w-full text-on-primary relative lg:sticky lg:top-0 shadow-lg z-50 overflow-visible">
    <!-- Subtle animated ambient lighting & architectural texture (pure CSS, zero network cost) -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute inset-0 opacity-[0.07]" style="background-image: linear-gradient(rgba(255,255,255,0.75) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.75) 1px, transparent 1px); background-size: 26px 26px;"></div>
        <div class="hfa-hdr-orb hfa-hdr-orb-1 absolute -left-20 -top-28 h-72 w-72 rounded-full bg-sky-300/30 blur-3xl"></div>
        <div class="hfa-hdr-orb hfa-hdr-orb-2 absolute left-1/3 -bottom-28 h-64 w-64 rounded-full bg-amber-300/15 blur-3xl"></div>
        <div class="hfa-hdr-orb hfa-hdr-orb-3 absolute -right-16 -top-20 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>
        <div class="hfa-hdr-shimmer absolute inset-y-0 w-1/3 bg-gradient-to-r from-transparent via-white/[0.06] to-transparent"></div>
    </div>

    <div class="relative w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 py-2 lg:py-2.5 flex flex-wrap lg:flex-nowrap items-center justify-between gap-x-3 gap-y-2 lg:gap-4">

        <!-- Single Google Translate Control: slim top strip on mobile/tablet, far-right on desktop -->
        <div class="order-1 lg:order-3 w-full lg:w-auto flex items-center justify-between lg:justify-end pb-1.5 lg:pb-0 border-b border-white/15 lg:border-0 lg:gap-3 shrink-0">
            <span class="lg:hidden inline-flex items-center gap-1.5 text-[10.5px] font-medium text-sky-100/95 tracking-wide notranslate" translate="no">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span class="lang-show-en">Government of Haryana</span>
                <span class="lang-show-hi">हरियाणा सरकार</span>
            </span>
            <span class="hidden lg:block h-7 w-px bg-white/25 shrink-0" aria-hidden="true"></span>
            <div id="google_translate_element" class="shrink-0"></div>
        </div>

        <!-- Brand: Rotating Tricolor-Ring Emblem Badge + Department Title -->
        <a href="{{ route('home') }}" class="order-2 lg:order-1 flex items-center gap-2.5 sm:gap-3.5 min-w-0 flex-1 lg:flex-initial no-underline group">
            <div class="hfa-emblem-wrap relative h-11 w-11 sm:h-13 sm:w-13 lg:h-[60px] lg:w-[60px] shrink-0 rounded-full p-[2.5px] shadow-[0_6px_22px_rgba(0,0,0,0.3)] transition-transform duration-300 group-hover:scale-105">
                <div class="hfa-emblem-ring absolute inset-0 rounded-full" aria-hidden="true"></div>
                <div class="relative z-10 h-full w-full rounded-full bg-white p-1 flex items-center justify-center shadow-inner">
                    <img alt="Department Logo" class="h-full w-full object-contain" src="{{ asset('Haryana_emblem.png') }}" />
                </div>
            </div>
            <div class="min-w-0">
                <h1 class="hfa-header-title text-[14px] sm:text-lg lg:text-[22px] xl:text-[24px] font-extrabold leading-[1.38] pt-1 pb-0.5 notranslate tracking-tight truncate lg:overflow-visible lg:whitespace-nowrap" translate="no">
                    <span class="lang-show-en">Department of Housing For All</span>
                    <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग</span>
                </h1>
                <div class="hidden lg:flex items-center gap-2 mt-1">
                    <p class="text-xs xl:text-[13px] text-sky-100/95 font-medium leading-tight notranslate" translate="no">
                        <span class="lang-show-en">Government of Haryana</span>
                        <span class="lang-show-hi">हरियाणा सरकार</span>
                    </p>
                    <span class="h-3 w-px bg-white/30"></span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/[0.12] border border-white/25 backdrop-blur-sm px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-white leading-none shadow-sm notranslate" translate="no">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-400"></span>
                        </span>
                        <span class="lang-show-en">Official Portal</span>
                        <span class="lang-show-hi">आधिकारिक पोर्टल</span>
                    </span>
                </div>
                <p class="lg:hidden text-[10.5px] text-sky-100/90 font-medium leading-tight truncate notranslate" translate="no">
                    <span class="lang-show-en">Official Housing Portal</span>
                    <span class="lang-show-hi">आधिकारिक आवास पोर्टल</span>
                </p>
            </div>
        </a>

        <!-- Desktop PMAY Links + Mobile Menu Toggle -->
        <div class="order-3 lg:order-2 flex items-center gap-2 lg:gap-2.5 shrink-0 lg:ml-auto">
            <!-- PMAY - Urban (Desktop) -->
            <a href="https://pmaymis.gov.in/pmaymis2_2024/PMAY_SURVEY/Applicant_Login.aspx"
                target="_blank"
                rel="noopener noreferrer"
                title="PMAY - Urban 2.0: Citizen Survey & Applicant Login"
                class="hfa-pmay-card hidden lg:flex group relative overflow-hidden items-center gap-2 bg-white/[0.11] hover:bg-white/[0.18] active:scale-[0.98] border border-sky-300/35 hover:border-sky-200/75 backdrop-blur-md rounded-xl px-2.5 text-white shadow-[0_4px_14px_rgba(0,0,0,0.16)] hover:shadow-[0_8px_22px_rgba(14,165,233,0.3)] hover:-translate-y-0.5 transition-all duration-200">

                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-sky-400/35 to-blue-500/35 border border-sky-300/45 flex items-center justify-center text-sky-100 group-hover:from-sky-300 group-hover:to-sky-400 group-hover:text-slate-900 transition-all duration-200 shrink-0 shadow-inner">
                    <span class="material-symbols-outlined hfa-pmay-icon notranslate" translate="no">apartment</span>
                </div>

                <div class="text-left leading-none">
                    <div class="flex items-center gap-1.5">
                        <span class="text-[12px] font-bold text-white tracking-wide group-hover:text-amber-200 transition-colors whitespace-nowrap notranslate" translate="no">
                            PMAY - Urban
                        </span>
                        <span class="text-[8.5px] font-black uppercase bg-sky-400 text-slate-900 px-1.5 py-0.5 rounded leading-none shadow-xs notranslate" translate="no">
                            2.0
                        </span>
                    </div>
                    <div class="text-[10px] text-sky-100/90 font-medium flex items-center gap-1 mt-1 whitespace-nowrap">
                        <span>Applicant Login / Survey</span>
                        <span class="material-symbols-outlined hfa-pmay-ext opacity-75 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all notranslate" translate="no">open_in_new</span>
                    </div>
                </div>
            </a>

            <!-- PMAY - Gramin (Desktop) -->
            <a href="https://pmayg.dord.gov.in/"
                target="_blank"
                rel="noopener noreferrer"
                title="PMAY - Gramin: Department of Rural Development Official Portal"
                class="hfa-pmay-card hidden lg:flex group relative overflow-hidden items-center gap-2 bg-white/[0.11] hover:bg-white/[0.18] active:scale-[0.98] border border-emerald-300/35 hover:border-emerald-200/75 backdrop-blur-md rounded-xl px-2.5 text-white shadow-[0_4px_14px_rgba(0,0,0,0.16)] hover:shadow-[0_8px_22px_rgba(16,185,129,0.28)] hover:-translate-y-0.5 transition-all duration-200">

                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-emerald-400/35 to-teal-500/35 border border-emerald-300/45 flex items-center justify-center text-emerald-100 group-hover:from-emerald-300 group-hover:to-emerald-400 group-hover:text-slate-900 transition-all duration-200 shrink-0 shadow-inner">
                    <span class="material-symbols-outlined hfa-pmay-icon notranslate" translate="no">cottage</span>
                </div>

                <div class="text-left leading-none">
                    <div class="flex items-center gap-1.5">
                        <span class="text-[12px] font-bold text-white tracking-wide group-hover:text-emerald-200 transition-colors whitespace-nowrap notranslate" translate="no">
                            PMAY - Gramin
                        </span>
                        <span class="text-[8.5px] font-black uppercase bg-emerald-400 text-slate-900 px-1.5 py-0.5 rounded leading-none shadow-xs notranslate" translate="no">
                            PMAY-G
                        </span>
                    </div>
                    <div class="text-[10px] text-emerald-100/90 font-medium flex items-center gap-1 mt-1 whitespace-nowrap">
                        <span>Official Portal (DoRD)</span>
                        <span class="material-symbols-outlined hfa-pmay-ext opacity-75 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all notranslate" translate="no">open_in_new</span>
                    </div>
                </div>
            </a>

            <!-- Mobile / Tablet Hamburger Button -->
            <button type="button"
                id="mobileNavToggle"
                aria-label="Toggle navigation menu"
                aria-expanded="false"
                aria-controls="mobileNavDrawer"
                onclick="toggleMobileNavDrawer()"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/15 hover:bg-white/25 active:scale-95 border border-white/25 text-white transition cursor-pointer shrink-0">
                <span id="mobileNavIcon" class="material-symbols-outlined notranslate text-[22px]" translate="no">menu</span>
            </button>
        </div>

    </div>

    <!-- Animated Tricolor Accent Strip -->
    <div class="hfa-tricolor-bar relative h-[3.5px] w-full overflow-hidden" style="background: linear-gradient(90deg, #f97316 0%, #fb923c 30%, #ffffff 36%, #ffffff 64%, #16a34a 70%, #15803d 100%);">
        <span class="hfa-tricolor-gleam" aria-hidden="true"></span>
    </div>

    <!-- Collapsible Mobile / Tablet Navigation Drawer -->
    <div id="mobileNavDrawer" class="hidden lg:hidden w-full bg-white text-slate-800 border-t border-slate-200 shadow-2xl">
        <div class="px-3 sm:px-5 py-3 space-y-1.5">
            <!-- Mobile Accessibility Tools Trigger -->
            <div class="flex items-center justify-between gap-2 pb-2 mb-1 border-b border-slate-100">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 notranslate" translate="no">
                    <span class="lang-show-en">Accessibility</span>
                    <span class="lang-show-hi">एक्सेसिबिलिटी</span>
                </span>
                <button type="button"
                    class="hfa-a11y-nav-btn notranslate"
                    translate="no"
                    data-hfa-a11y-trigger
                    aria-label="Accessibility Tools"
                    aria-expanded="false"
                    aria-controls="hfaA11yPanel"
                    title="Accessibility Tools">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4Zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2Z"/>
                    </svg>
                    <span class="lang-show-en">Open Tools</span>
                    <span class="lang-show-hi">टूल्स खोलें</span>
                </button>
            </div>
            <a href="{{ route('home') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition
                {{ request()->routeIs('home') ? 'bg-sky-50 text-civic-blue border border-sky-200' : 'text-slate-700 hover:bg-slate-50' }}">
                <span class="material-symbols-outlined notranslate text-[19px] text-sky-600" translate="no">home</span>
                <span class="nav-home-text">Home</span>
            </a>

            <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 p-2 space-y-1">
                <div class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5 notranslate" translate="no">
                    <span class="material-symbols-outlined text-[14px]">info</span>
                    <span class="lang-show-en">About Us</span>
                    <span class="lang-show-hi">हमारे बारे में</span>
                </div>
                <a href="{{ route('introduction') }}"
                    class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm font-medium transition notranslate
                    {{ request()->routeIs('introduction') ? 'bg-white text-civic-blue shadow-sm' : 'text-slate-700 hover:bg-white' }}" translate="no">
                    <span class="material-symbols-outlined text-[18px] text-sky-600">description</span>
                    <span class="lang-show-en">Introduction</span>
                    <span class="lang-show-hi">परिचय</span>
                </a>
                <a href="{{ route('organisation.chart') }}"
                    class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm font-medium transition notranslate
                    {{ request()->routeIs('organisation.chart') ? 'bg-white text-civic-blue shadow-sm' : 'text-slate-700 hover:bg-white' }}" translate="no">
                    <span class="material-symbols-outlined text-[18px] text-sky-600">account_tree</span>
                    <span class="lang-show-en">Organisation Chart</span>
                    <span class="lang-show-hi">विभागीय संरचना</span>
                </a>
                <a href="{{ route('whos.who') }}"
                    class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm font-medium transition notranslate
                    {{ request()->routeIs('whos.who') ? 'bg-white text-civic-blue shadow-sm' : 'text-slate-700 hover:bg-white' }}" translate="no">
                    <span class="material-symbols-outlined text-[18px] text-sky-600">groups</span>
                    <span class="lang-show-en">Who's Who</span>
                    <span class="lang-show-hi">कौन क्या है</span>
                </a>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-0.5">
                <a href="{{ route('vision') }}"
                    class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-sky-50 hover:text-civic-blue transition notranslate" translate="no">
                    <span class="material-symbols-outlined text-[18px] text-sky-600">visibility</span>
                    <span class="lang-show-en">Our Vision</span>
                    <span class="lang-show-hi">हमारा लक्ष्य</span>
                </a>
                <a href="{{ route('help') }}"
                    class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-sky-50 border border-sky-200 text-xs sm:text-sm font-bold text-civic-blue hover:bg-sky-100 transition notranslate" translate="no">
                    <span class="material-symbols-outlined text-[18px]">help</span>
                    <span class="lang-show-en">Help</span>
                    <span class="lang-show-hi">सहायता</span>
                </a>
            </div>

            <!-- PMAY Central Portals -->
            <div class="pt-1.5 border-t border-slate-100">
                <div class="px-1 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    PMAY Central Portals
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <a href="https://pmaymis.gov.in/pmaymis2_2024/PMAY_SURVEY/Applicant_Login.aspx"
                        target="_blank" rel="noopener noreferrer"
                        class="flex items-center gap-2 p-2.5 rounded-xl bg-sky-50/80 border border-sky-200/80 text-sky-900 hover:bg-sky-100 transition min-w-0">
                        <span class="material-symbols-outlined notranslate text-[18px] text-sky-600 shrink-0" translate="no">apartment</span>
                        <div class="min-w-0 leading-tight">
                            <div class="text-[11px] font-bold truncate notranslate" translate="no">PMAY - Urban</div>
                            <div class="text-[9.5px] text-sky-700 truncate">Applicant 2.0</div>
                        </div>
                    </a>
                    <a href="https://pmayg.dord.gov.in/"
                        target="_blank" rel="noopener noreferrer"
                        class="flex items-center gap-2 p-2.5 rounded-xl bg-emerald-50/80 border border-emerald-200/80 text-emerald-900 hover:bg-emerald-100 transition min-w-0">
                        <span class="material-symbols-outlined notranslate text-[18px] text-emerald-600 shrink-0" translate="no">cottage</span>
                        <div class="min-w-0 leading-tight">
                            <div class="text-[11px] font-bold truncate notranslate" translate="no">PMAY - Gramin</div>
                            <div class="text-[9.5px] text-emerald-700 truncate">Official Portal</div>
                        </div>
                    </a>
                </div>
            </div>

            @if(Auth::check())
                <a href="{{ route('citizen.logout', ['redirect_to' => route('home')]) }}"
                    class="flex items-center justify-center gap-2 w-full px-3 py-2.5 mt-1 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm font-bold hover:bg-red-100 transition">
                    <span class="material-symbols-outlined notranslate text-[18px]" translate="no">logout</span>
                    Logout
                </a>
            @endif
        </div>
    </div>
</header>

<style>
    /* Flagship Animated Header Surface */
    .hfa-main-header {
        background: linear-gradient(105deg, #0671be 0%, #05508f 38%, #02365e 72%, #002340 100%);
    }
    .hfa-header-title {
        background: linear-gradient(180deg, #ffffff 0%, #e0f2fe 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.25));
    }
    .hfa-emblem-ring {
        background: conic-gradient(from 0deg, #f97316, #fbbf24, #ffffff, #10b981, #38bdf8, #f97316);
        animation: hfaRingSpin 8s linear infinite;
    }
    .hfa-hdr-orb-1 { animation: hfaOrbFloat 9s ease-in-out infinite; }
    .hfa-hdr-orb-2 { animation: hfaOrbFloat 11s ease-in-out infinite reverse; }
    .hfa-hdr-orb-3 { animation: hfaOrbFloat 10s ease-in-out infinite 1.5s; }
    .hfa-hdr-shimmer {
        animation: hfaHdrSweep 9s ease-in-out infinite;
    }
    .hfa-tricolor-gleam {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.85) 50%, transparent 100%);
        width: 28%;
        animation: hfaTricolorSweep 4.5s ease-in-out infinite;
    }
    .hfa-pmay-card {
        height: 44px;
    }
    .hfa-pmay-card .hfa-pmay-icon {
        font-size: 17px !important;
        line-height: 1 !important;
    }
    .hfa-pmay-card .hfa-pmay-ext {
        font-size: 12px !important;
        line-height: 1 !important;
    }
    .hfa-pmay-card::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(115deg, transparent 25%, rgba(255, 255, 255, 0.28) 50%, transparent 75%);
        transform: translateX(-130%);
        transition: transform 0.6s ease;
        pointer-events: none;
    }
    .hfa-pmay-card:hover::after {
        transform: translateX(130%);
    }
    @keyframes hfaRingSpin {
        to { transform: rotate(360deg); }
    }
    @keyframes hfaOrbFloat {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(18px, 10px) scale(1.08); }
    }
    @keyframes hfaHdrSweep {
        0% { transform: translateX(-120%) skewX(-18deg); }
        55%, 100% { transform: translateX(420%) skewX(-18deg); }
    }
    @keyframes hfaTricolorSweep {
        0% { transform: translateX(-120%); }
        60%, 100% { transform: translateX(420%); }
    }
    @media (prefers-reduced-motion: reduce) {
        .hfa-emblem-ring,
        .hfa-hdr-orb-1,
        .hfa-hdr-orb-2,
        .hfa-hdr-orb-3,
        .hfa-hdr-shimmer,
        .hfa-tricolor-gleam {
            animation: none !important;
        }
    }
    html.hfa-high-contrast .hfa-header-title {
        background: none !important;
        color: #ffffff !important;
        filter: none !important;
    }
    html.hfa-high-contrast .hfa-emblem-ring {
        background: #ffea00 !important;
        animation: none !important;
    }
    html.hfa-high-contrast .hfa-hdr-orb,
    html.hfa-high-contrast .hfa-hdr-shimmer,
    html.hfa-high-contrast .hfa-tricolor-gleam,
    html.hfa-high-contrast .hfa-pmay-card::after {
        display: none !important;
    }
    html.hfa-high-contrast .hfa-tricolor-bar {
        background: #ffea00 !important;
    }

    /* Fixed pixel sizing (light theme for white navbar & mobile drawer) */
    .hfa-font-controls {
        display: inline-flex;
        align-items: center;
        height: 28px;
        border-radius: 6px;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
    }
    .hfa-font-controls button {
        height: 100%;
        min-width: 28px;
        padding: 0 7px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        color: #334155;
        background: transparent;
        border: 0;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .hfa-font-controls button + button {
        border-left: 1px solid #cbd5e1;
    }
    .hfa-font-controls button:hover:not(:disabled) {
        background: #e2e8f0;
        color: #0f172a;
    }
    .hfa-font-controls button.is-active {
        background: #1a365d;
        color: #ffffff;
    }
    .hfa-font-controls button:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
    .hfa-font-controls button:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: -2px;
    }

    /* High Contrast Toggle Button (light theme for white navbar & mobile drawer) */
    .hfa-contrast-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: 28px;
        padding: 0 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        color: #334155;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .hfa-contrast-btn .material-symbols-outlined {
        font-size: 15px !important;
        line-height: 1;
    }
    .hfa-contrast-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .hfa-contrast-btn.is-active {
        background: #ffea00 !important;
        color: #000000 !important;
        border-color: #eab308 !important;
    }
    .hfa-contrast-btn:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: 1px;
    }

    /* =====================================================================
       GIGW High Contrast Mode (Black BG + White Text + Yellow Links/Borders)
       Images & emblems keep their original natural colors.
       ===================================================================== */
    html.hfa-high-contrast,
    html.hfa-high-contrast body {
        background: #000000 !important;
        background-image: none !important;
        color: #ffffff !important;
    }
    html.hfa-high-contrast header {
        background: #000000 !important;
        background-image: none !important;
        border-bottom: 2px solid #ffea00 !important;
        box-shadow: none !important;
    }
    html.hfa-high-contrast footer {
        background: #000000 !important;
        background-image: none !important;
        border-top: 2px solid #ffea00 !important;
    }
    html.hfa-high-contrast nav,
    html.hfa-high-contrast main,
    html.hfa-high-contrast section,
    html.hfa-high-contrast aside,
    html.hfa-high-contrast article,
    html.hfa-high-contrast .bg-white,
    html.hfa-high-contrast .bg-slate-50,
    html.hfa-high-contrast .bg-slate-100,
    html.hfa-high-contrast .bg-slate-200,
    html.hfa-high-contrast .bg-gray-50,
    html.hfa-high-contrast .bg-gray-100,
    html.hfa-high-contrast .bg-sky-50,
    html.hfa-high-contrast .bg-sky-100,
    html.hfa-high-contrast .bg-blue-50,
    html.hfa-high-contrast .bg-blue-100,
    html.hfa-high-contrast .bg-emerald-50,
    html.hfa-high-contrast .bg-emerald-100,
    html.hfa-high-contrast .bg-amber-50,
    html.hfa-high-contrast .bg-red-50,
    html.hfa-high-contrast .bg-indigo-50,
    html.hfa-high-contrast .bg-orange-50,
    html.hfa-high-contrast .bg-yellow-50,
    html.hfa-high-contrast .bg-violet-50,
    html.hfa-high-contrast .bg-black\/45 {
        background-color: #0d0d0d !important;
        background-image: none !important;
        color: #ffffff !important;
        border-color: #666666 !important;
        box-shadow: none !important;
    }
    html.hfa-high-contrast [class*="bg-gradient-"] {
        background: #111111 !important;
        background-image: none !important;
        border-color: #ffea00 !important;
    }
    html.hfa-high-contrast h1,
    html.hfa-high-contrast h2,
    html.hfa-high-contrast h3,
    html.hfa-high-contrast h4,
    html.hfa-high-contrast h5,
    html.hfa-high-contrast h6,
    html.hfa-high-contrast p,
    html.hfa-high-contrast li,
    html.hfa-high-contrast label,
    html.hfa-high-contrast th,
    html.hfa-high-contrast td,
    html.hfa-high-contrast span,
    html.hfa-high-contrast strong {
        color: #ffffff !important;
    }
    html.hfa-high-contrast a,
    html.hfa-high-contrast a span {
        color: #ffea00 !important;
    }
    html.hfa-high-contrast a:hover,
    html.hfa-high-contrast a:focus-visible {
        text-decoration: underline !important;
        outline-color: #ffea00 !important;
    }
    html.hfa-high-contrast button:not(.hfa-contrast-btn),
    html.hfa-high-contrast input,
    html.hfa-high-contrast select,
    html.hfa-high-contrast textarea {
        background-color: #000000 !important;
        color: #ffea00 !important;
        border-color: #ffea00 !important;
    }
    html.hfa-high-contrast input::placeholder,
    html.hfa-high-contrast textarea::placeholder {
        color: #d4d4d4 !important;
    }
    html.hfa-high-contrast button:not(.hfa-contrast-btn):hover {
        background-color: #ffea00 !important;
        color: #000000 !important;
    }
    html.hfa-high-contrast button:not(.hfa-contrast-btn):hover span {
        color: #000000 !important;
    }
    html.hfa-high-contrast .hfa-contrast-btn.is-active,
    html.hfa-high-contrast .hfa-contrast-btn.is-active span {
        background: #ffea00 !important;
        color: #000000 !important;
        border-color: #ffea00 !important;
    }
    html.hfa-high-contrast .hfa-font-controls {
        background: #000000 !important;
        border-color: #ffea00 !important;
    }
    html.hfa-high-contrast .hfa-font-controls button.is-active {
        background: #ffea00 !important;
        color: #000000 !important;
    }
    html.hfa-high-contrast #google_translate_element select,
    html.hfa-high-contrast #google_translate_element .goog-te-combo {
        background-color: #000000 !important;
        color: #ffea00 !important;
        border-color: #ffea00 !important;
    }
    html.hfa-high-contrast table,
    html.hfa-high-contrast th,
    html.hfa-high-contrast td {
        border-color: #888888 !important;
    }
    html.hfa-high-contrast :focus-visible {
        outline: 2px solid #ffea00 !important;
        outline-offset: 2px !important;
    }
</style>

<script>
    function toggleMobileNavDrawer() {
        const drawer = document.getElementById('mobileNavDrawer');
        const btn = document.getElementById('mobileNavToggle');
        const icon = document.getElementById('mobileNavIcon');
        if (!drawer || !btn || !icon) return;

        const isHidden = drawer.classList.contains('hidden');
        if (isHidden) {
            drawer.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
            icon.textContent = 'close';
        } else {
            drawer.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
            icon.textContent = 'menu';
        }
    }

    // Persistent A- / A / A+ Font Size Controller (saved in localStorage)
    (function () {
        var STORAGE_KEY = 'hfa_font_scale_step';
        var MIN_STEP = -2;
        var MAX_STEP = 2;
        var SIZES = {
            '-2': '87.5%',
            '-1': '93.75%',
            '0': '100%',
            '1': '106.25%',
            '2': '112.5%'
        };

        function readStep() {
            try {
                var val = parseInt(localStorage.getItem(STORAGE_KEY) || '0', 10);
                if (isNaN(val)) return 0;
                return Math.max(MIN_STEP, Math.min(MAX_STEP, val));
            } catch (e) {
                return 0;
            }
        }

        function saveStep(step) {
            try {
                localStorage.setItem(STORAGE_KEY, String(step));
            } catch (e) {}
        }

        function applyStep(step) {
            var clamped = Math.max(MIN_STEP, Math.min(MAX_STEP, step));
            document.documentElement.style.fontSize = SIZES[String(clamped)] || '100%';
            saveStep(clamped);

            document.querySelectorAll('.hfa-font-controls').forEach(function (group) {
                var decBtn = group.querySelector('[data-font-action="dec"]');
                var resetBtn = group.querySelector('[data-font-action="reset"]');
                var incBtn = group.querySelector('[data-font-action="inc"]');

                if (decBtn) {
                    decBtn.disabled = clamped <= MIN_STEP;
                    decBtn.classList.toggle('is-active', clamped < 0);
                    decBtn.setAttribute('aria-pressed', clamped < 0 ? 'true' : 'false');
                }
                if (resetBtn) {
                    resetBtn.classList.toggle('is-active', clamped === 0);
                    resetBtn.setAttribute('aria-pressed', clamped === 0 ? 'true' : 'false');
                }
                if (incBtn) {
                    incBtn.disabled = clamped >= MAX_STEP;
                    incBtn.classList.toggle('is-active', clamped > 0);
                    incBtn.setAttribute('aria-pressed', clamped > 0 ? 'true' : 'false');
                }
            });
        }

        function bindControls() {
            applyStep(readStep());

            document.querySelectorAll('.hfa-font-controls button[data-font-action]').forEach(function (btn) {
                if (btn.dataset.hfaBound === '1') return;
                btn.dataset.hfaBound = '1';

                btn.addEventListener('click', function () {
                    var action = btn.getAttribute('data-font-action');
                    var current = readStep();
                    if (action === 'dec') {
                        applyStep(current - 1);
                    } else if (action === 'inc') {
                        applyStep(current + 1);
                    } else {
                        applyStep(0);
                    }
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindControls);
        } else {
            bindControls();
        }
    })();

    // Persistent High Contrast Mode Toggle (saved in localStorage)
    (function () {
        var CONTRAST_KEY = 'hfa_high_contrast';

        function isEnabled() {
            try {
                return localStorage.getItem(CONTRAST_KEY) === '1';
            } catch (e) {
                return false;
            }
        }

        function applyContrast(enabled) {
            document.documentElement.classList.toggle('hfa-high-contrast', enabled);
            try {
                localStorage.setItem(CONTRAST_KEY, enabled ? '1' : '0');
            } catch (e) {}

            document.querySelectorAll('[data-contrast-toggle]').forEach(function (btn) {
                btn.classList.toggle('is-active', enabled);
                btn.setAttribute('aria-pressed', enabled ? 'true' : 'false');
                btn.title = enabled ? 'Disable High Contrast Mode' : 'Enable High Contrast Mode';
            });
        }

        function bindContrast() {
            applyContrast(isEnabled());

            document.querySelectorAll('[data-contrast-toggle]').forEach(function (btn) {
                if (btn.dataset.hfaContrastBound === '1') return;
                btn.dataset.hfaContrastBound = '1';

                btn.addEventListener('click', function () {
                    applyContrast(!document.documentElement.classList.contains('hfa-high-contrast'));
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindContrast);
        } else {
            bindContrast();
        }
    })();
</script>
