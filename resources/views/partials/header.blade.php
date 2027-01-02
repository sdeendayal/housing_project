<header class="w-full text-on-primary relative lg:sticky lg:top-0 border-b border-white/15 shadow-md z-50 bg-no-repeat bg-right bg-cover" style="background-image: linear-gradient(90deg, rgba(6,127,208,1) 0%, rgba(0,51,88,1) 100%), url('{{ asset('header-tp-bg.png') }}');">
    <div class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 py-2 lg:py-2.5 flex flex-wrap lg:flex-nowrap items-center justify-between gap-x-3 gap-y-2 lg:gap-4">

        <!-- Single Google Translate Control: slim top strip on mobile/tablet, far-right on desktop -->
        <div class="order-1 lg:order-3 w-full lg:w-auto flex items-center justify-between lg:justify-end pb-1.5 lg:pb-0 border-b border-white/15 lg:border-0 shrink-0">
            <span class="lg:hidden inline-flex items-center gap-1.5 text-[10.5px] font-medium text-sky-100/95 tracking-wide notranslate" translate="no">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span class="lang-show-en">Government of Haryana</span>
                <span class="lang-show-hi">हरियाणा सरकार</span>
            </span>
            <div id="google_translate_element" class="shrink-0"></div>
        </div>

        <!-- Brand: Emblem + Department Title -->
        <a href="{{ route('home') }}" class="order-2 lg:order-1 flex items-center gap-2.5 sm:gap-3.5 min-w-0 flex-1 lg:flex-initial no-underline group">
            <img alt="Department Logo" class="h-10 w-10 sm:h-12 sm:w-12 lg:h-14 lg:w-14 object-contain drop-shadow shrink-0 transition-transform duration-200 group-hover:scale-105" src="{{ asset('Haryana_emblem.png') }}" />
            <div class="min-w-0">
                <h1 class="text-[14px] sm:text-lg lg:text-[22px] xl:text-2xl font-bold leading-snug notranslate text-white tracking-tight truncate lg:whitespace-nowrap" translate="no">
                    <span class="lang-show-en">Department of Housing For All</span>
                    <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग</span>
                </h1>
                <p class="hidden lg:block text-xs xl:text-sm text-sky-100 font-medium leading-tight mt-0.5 notranslate" translate="no">
                    <span class="lang-show-en">Government of Haryana</span>
                    <span class="lang-show-hi">हरियाणा सरकार</span>
                </p>
                <p class="lg:hidden text-[10.5px] text-sky-100/90 font-medium leading-tight truncate notranslate" translate="no">
                    <span class="lang-show-en">Official Housing Portal</span>
                    <span class="lang-show-hi">आधिकारिक आवास पोर्टल</span>
                </p>
            </div>
        </a>

        <!-- Desktop PMAY Links + Mobile Menu Toggle -->
        <div class="order-3 lg:order-2 flex items-center gap-2.5 lg:gap-3 shrink-0 lg:ml-auto">
            <!-- PMAY - Urban (Desktop) -->
            <a href="https://pmaymis.gov.in/pmaymis2_2024/PMAY_SURVEY/Applicant_Login.aspx"
                target="_blank"
                rel="noopener noreferrer"
                title="PMAY - Urban 2.0: Citizen Survey & Applicant Login"
                class="hidden lg:flex group relative items-center gap-2.5 bg-white/10 hover:bg-white/20 active:scale-95 border border-white/25 hover:border-white/50 backdrop-blur-md rounded-xl px-3 py-2 text-white shadow-sm hover:shadow-lg transition-all duration-200">

                <div class="w-8 h-8 rounded-lg bg-sky-400/25 border border-sky-300/40 flex items-center justify-center text-sky-200 group-hover:bg-sky-400 group-hover:text-slate-900 transition-all duration-200 shrink-0">
                    <span class="material-symbols-outlined text-[19px] notranslate" translate="no">apartment</span>
                </div>

                <div class="text-left leading-tight">
                    <div class="flex items-center gap-1.5">
                        <span class="text-[12px] font-bold text-white tracking-wide group-hover:text-yellow-200 transition-colors notranslate" translate="no">
                            PMAY - Urban
                        </span>
                        <span class="text-[8.5px] font-black uppercase bg-sky-500/80 text-white px-1.5 py-0.5 rounded shadow-xs notranslate" translate="no">
                            2.0
                        </span>
                    </div>
                    <div class="text-[10px] text-sky-100/90 font-medium flex items-center gap-1 mt-0.5">
                        <span>Applicant Login / Survey</span>
                        <span class="material-symbols-outlined text-[11px] opacity-75 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all notranslate" translate="no">open_in_new</span>
                    </div>
                </div>
            </a>

            <!-- PMAY - Gramin (Desktop) -->
            <a href="https://pmayg.dord.gov.in/"
                target="_blank"
                rel="noopener noreferrer"
                title="PMAY - Gramin: Department of Rural Development Official Portal"
                class="hidden lg:flex group relative items-center gap-2.5 bg-white/10 hover:bg-white/20 active:scale-95 border border-white/25 hover:border-white/50 backdrop-blur-md rounded-xl px-3 py-2 text-white shadow-sm hover:shadow-lg transition-all duration-200">

                <div class="w-8 h-8 rounded-lg bg-emerald-400/25 border border-emerald-300/40 flex items-center justify-center text-emerald-200 group-hover:bg-emerald-400 group-hover:text-slate-900 transition-all duration-200 shrink-0">
                    <span class="material-symbols-outlined text-[19px] notranslate" translate="no">cottage</span>
                </div>

                <div class="text-left leading-tight">
                    <div class="flex items-center gap-1.5">
                        <span class="text-[12px] font-bold text-white tracking-wide group-hover:text-emerald-200 transition-colors notranslate" translate="no">
                            PMAY - Gramin
                        </span>
                        <span class="text-[8.5px] font-black uppercase bg-emerald-500/80 text-white px-1.5 py-0.5 rounded shadow-xs notranslate" translate="no">
                            PMAY-G
                        </span>
                    </div>
                    <div class="text-[10px] text-emerald-100/90 font-medium flex items-center gap-1 mt-0.5">
                        <span>Official Portal (DoRD)</span>
                        <span class="material-symbols-outlined text-[11px] opacity-75 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all notranslate" translate="no">open_in_new</span>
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

    <!-- Collapsible Mobile / Tablet Navigation Drawer -->
    <div id="mobileNavDrawer" class="hidden lg:hidden w-full bg-white text-slate-800 border-t border-slate-200 shadow-2xl">
        <div class="px-3 sm:px-5 py-3 space-y-1.5">
            <!-- Mobile Accessibility Row -->
            <div class="flex items-center justify-between gap-2 pb-2 mb-1 border-b border-slate-100">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 notranslate" translate="no">Accessibility</span>
                <div class="flex items-center gap-1.5">
                    <div class="hfa-font-controls notranslate" translate="no" role="group" aria-label="Text size controls">
                        <button type="button" data-font-action="dec" title="Decrease font size (A-)" aria-label="Decrease font size">A-</button>
                        <button type="button" data-font-action="reset" title="Normal font size (A)" aria-label="Reset font size to default">A</button>
                        <button type="button" data-font-action="inc" title="Increase font size (A+)" aria-label="Increase font size">A+</button>
                    </div>
                    <button type="button" class="hfa-contrast-btn notranslate" translate="no" data-contrast-toggle
                        title="High Contrast Mode (ON/OFF)" aria-label="Toggle high contrast mode" aria-pressed="false">
                        <span class="material-symbols-outlined notranslate" translate="no">contrast</span>
                        <span>Contrast</span>
                    </button>
                </div>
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
