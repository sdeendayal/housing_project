<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Department of Housing For All')</title>
    <link rel="icon" type="image/png" href="favicon.png">
    {{-- Preconnect to external CDNs for faster DNS + TLS handshake --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://code.jquery.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://translate.google.com" crossorigin>
    {{-- Precompiled static Tailwind CSS (replaces ~400KB cdn.tailwindcss.com live JS compiler) --}}
    <link rel="stylesheet" href="{{ asset('css/hfa-tailwind.min.css') }}?v={{ filemtime(public_path('css/hfa-tailwind.min.css')) }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"> 
    @unless(request()->routeIs('home'))
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    @endunless
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    {{-- Anti-flash: apply saved A- / A / A+ font size & High Contrast mode before page renders --}}
    <script>
        (function () {
            try {
                var sizes = { '-2': '87.5%', '-1': '93.75%', '0': '100%', '1': '106.25%', '2': '112.5%' };
                var step = parseInt(localStorage.getItem('hfa_font_scale_step') || '0', 10);
                if (isNaN(step) || step < -2 || step > 2) step = 0;
                if (step !== 0 && sizes[String(step)]) {
                    document.documentElement.style.fontSize = sizes[String(step)];
                }
                if (localStorage.getItem('hfa_high_contrast') === '1') {
                    document.documentElement.classList.add('hfa-high-contrast');
                }
            } catch (e) {}
        })();
    </script>
    @if(request()->routeIs('home'))
        {{-- Instant Frame-0 Pure White Minimal Star Loader CSS (blocks page flash completely) --}}
        <style>
            html.hfa-wl-lock, html.hfa-wl-lock body { overflow: hidden !important; }
            .hfa-wl {
                position: fixed;
                inset: 0;
                z-index: 2147483647;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #ffffff;
                contain: strict;
                transform: translateZ(0);
                opacity: 1;
                visibility: visible;
                transition: opacity 0.52s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.52s ease;
            }
            .hfa-wl.is-leaving {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.16s, visibility 0.45s ease 0.16s;
            }
            /* Staggered joyful dash-to-right exit when site opens */
            .hfa-wl.is-leaving .hfa-wl-dot-wrap:nth-child(3) {
                animation: hfaBallDashOut 0.42s cubic-bezier(0.55, 0, 0.85, 0.25) 0s forwards;
            }
            .hfa-wl.is-leaving .hfa-wl-dot-wrap:nth-child(2) {
                animation: hfaBallDashOut 0.44s cubic-bezier(0.55, 0, 0.85, 0.25) 0.06s forwards;
            }
            .hfa-wl.is-leaving .hfa-wl-dot-wrap:nth-child(1) {
                animation: hfaBallDashOut 0.46s cubic-bezier(0.55, 0, 0.85, 0.25) 0.12s forwards;
            }
            .hfa-wl.is-leaving .hfa-wl-dot {
                animation: none !important;
                transform: scaleX(1.22) scaleY(0.84);
            }
            .hfa-wl.is-leaving .hfa-wl-shadow {
                animation: none !important;
                opacity: 0.12;
                transform: scaleX(1.4);
            }
            @keyframes hfaBallDashOut {
                0% {
                    transform: translateX(0) translateY(0) scale(1);
                    opacity: 1;
                }
                100% {
                    transform: translateX(55vw) translateY(-6px) scale(0.75);
                    opacity: 0;
                }
            }
            .hfa-wl-stage {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 14px;
                height: 60px;
                transition: opacity 0.24s ease-out;
            }
            /* Pure GPU-composited 3-Ball Tiranga Bouncing Wave (zero stutter, 60fps everywhere) */
            .hfa-wl-dot-wrap {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
            }
            .hfa-wl-dot {
                width: 16px;
                height: 16px;
                border-radius: 50%;
                will-change: transform;
                animation: hfaBallBounce 0.72s cubic-bezier(0.28, 0.84, 0.42, 1) infinite;
            }
            .hfa-wl-dot--saffron {
                background: #FF9933;
                animation-delay: 0s;
            }
            .hfa-wl-dot--navy {
                background: #000080;
                animation-delay: 0.14s;
            }
            .hfa-wl-dot--green {
                background: #138808;
                animation-delay: 0.28s;
            }
            .hfa-wl-shadow {
                width: 14px;
                height: 4px;
                border-radius: 50%;
                background: rgba(15, 23, 42, 0.14);
                will-change: transform, opacity;
                animation: hfaBallShadow 0.72s cubic-bezier(0.28, 0.84, 0.42, 1) infinite;
            }
            .hfa-wl-shadow--navy { animation-delay: 0.14s; }
            .hfa-wl-shadow--green { animation-delay: 0.28s; }
            @keyframes hfaBallBounce {
                0%, 100% {
                    transform: translateY(0) scaleX(1.08) scaleY(0.92);
                }
                50% {
                    transform: translateY(-22px) scaleX(0.96) scaleY(1.04);
                }
            }
            @keyframes hfaBallShadow {
                0%, 100% {
                    transform: scaleX(1.05);
                    opacity: 0.35;
                }
                50% {
                    transform: scaleX(0.5);
                    opacity: 0.1;
                }
            }
            @media (prefers-reduced-motion: reduce) {
                .hfa-wl-dot, .hfa-wl-shadow {
                    animation: none !important;
                }
            }
        </style>
        <script>document.documentElement.classList.add('hfa-wl-lock');</script>
    @endif
</head>

<body class="bg-slate-50 text-slate-800 antialiased font-[Poppins] overflow-x-clip">
    @if(request()->routeIs('home'))
        {{-- Instant Frame-0 Pure White 3-Ball Tiranga Bouncing Loader (zero text, zero flash) --}}
        <div id="hfaWhiteLoader" class="hfa-wl notranslate" translate="no" aria-label="Loading" role="status">
            <div class="hfa-wl-stage" aria-hidden="true">
                <div class="hfa-wl-dot-wrap">
                    <span class="hfa-wl-dot hfa-wl-dot--saffron"></span>
                    <span class="hfa-wl-shadow"></span>
                </div>
                <div class="hfa-wl-dot-wrap">
                    <span class="hfa-wl-dot hfa-wl-dot--navy"></span>
                    <span class="hfa-wl-shadow hfa-wl-shadow--navy"></span>
                </div>
                <div class="hfa-wl-dot-wrap">
                    <span class="hfa-wl-dot hfa-wl-dot--green"></span>
                    <span class="hfa-wl-shadow hfa-wl-shadow--green"></span>
                </div>
            </div>
        </div>
        <script>
            (function () {
                var loader = document.getElementById('hfaWhiteLoader');
                if (!loader) return;
                var startAt = Date.now();
                var minDelay = 820;
                var maxDelay = 1400;
                var done = false;

                function hideLoader() {
                    if (done) return;
                    done = true;
                    var wait = Math.max(0, minDelay - (Date.now() - startAt));
                    setTimeout(function () {
                        loader.classList.add('is-leaving');
                        document.documentElement.classList.remove('hfa-wl-lock');
                        setTimeout(function () {
                            if (loader && loader.parentNode) loader.parentNode.removeChild(loader);
                        }, 600);
                    }, wait);
                }

                // Dismiss as soon as DOM is ready (don't block on slow external Google Translate / Fonts CDNs)
                if (document.readyState === 'interactive' || document.readyState === 'complete') {
                    hideLoader();
                } else {
                    document.addEventListener('DOMContentLoaded', hideLoader, { once: true });
                    window.addEventListener('load', hideLoader, { once: true });
                    setTimeout(hideLoader, maxDelay);
                }

                window.addEventListener('pageshow', function (ev) {
                    if (ev.persisted && loader && loader.parentNode) {
                        document.documentElement.classList.remove('hfa-wl-lock');
                        loader.parentNode.removeChild(loader);
                    }
                });
            })();
        </script>
    @endif

    {{-- Header --}}
    @include('partials.header')

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Top Announcement Marquee --}}
    @include('partials.newsSidebar')

    {{-- Main Content --}}
    @yield('content')

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    @include('partials.scripts')

    @stack('scripts')

    @include('partials.global-loader')
    @include('partials.executive-auth-loader', [
        'loaderAccent' => 'sapphire',
        'loaderBadge' => 'Housing For All • Haryana',
        'showOnLoad' => false,
    ])

    {{-- Floating Quick Helpdesk & Live Status Widget (public portal) --}}
    <button type="button" id="hfaHelpFab" class="hfa-help-fab notranslate" translate="no"
        aria-label="Quick Helpdesk" aria-expanded="false" aria-controls="hfaHelpCard" title="Helpdesk & Quick FAQ">
        <span class="hfa-help-dot" data-help-dot aria-hidden="true"></span>
        <span class="material-symbols-outlined notranslate" translate="no">support_agent</span>
    </button>

    <div id="hfaHelpCard" class="hfa-help-card notranslate" translate="no" role="dialog" aria-label="Quick Helpdesk" hidden>
        <div class="hfa-help-head">
            <div>
                <div class="hfa-help-title">
                    <span class="lang-show-en">Housing Helpdesk</span>
                    <span class="lang-show-hi">हाउसिंग हेल्पडेस्क</span>
                </div>
                <div class="hfa-help-status" data-help-status>Mon–Fri • 9:00 AM – 5:00 PM</div>
            </div>
            <button type="button" class="hfa-help-close" id="hfaHelpClose" aria-label="Close helpdesk">&times;</button>
        </div>

        <div class="hfa-help-body">
            <!-- Direct Helpline Numbers (exact footer numbers) -->
            <div class="hfa-help-sec">
                <div class="hfa-help-sec-lbl">
                    <span class="lang-show-en">Helpline Numbers</span>
                    <span class="lang-show-hi">हेल्पलाइन नंबर</span>
                </div>
                <div class="hfa-help-phones">
                    <a href="tel:01722585852">0172-2585852</a>
                    <a href="tel:01722568687">0172-2568687</a>
                    <a href="tel:01722567233">0172-2567233</a>
                </div>
                <button type="button" class="hfa-help-email" data-copy-email="director-hfa@hry.gov.in">
                    <span class="material-symbols-outlined notranslate" translate="no" style="font-size:15px;">mail</span>
                    <span>director-hfa@hry.gov.in</span>
                    <span class="hfa-help-copy-tag" data-copy-tag>Copy</span>
                </button>
            </div>

            <!-- Instant Mini-FAQ Accordion -->
            <div class="hfa-help-sec">
                <div class="hfa-help-sec-lbl">
                    <span class="lang-show-en">Quick FAQ</span>
                    <span class="lang-show-hi">सामान्य प्रश्न</span>
                </div>
                <details class="hfa-help-faq">
                    <summary>
                        <span class="lang-show-en">OTP not received / login issue?</span>
                        <span class="lang-show-hi">OTP नहीं आ रहा / लॉगिन समस्या?</span>
                    </summary>
                    <p>
                        <span class="lang-show-en">Use your registered mobile number, wait 60 seconds before resending OTP, or call the helpdesk with your Application ID.</span>
                        <span class="lang-show-hi">रजिस्टर्ड मोबाइल नंबर उपयोग करें, OTP दोबारा भेजने से पहले 60 सेकंड प्रतीक्षा करें, या अपनी Application ID के साथ हेल्पडेस्क पर कॉल करें।</span>
                    </p>
                </details>
                <details class="hfa-help-faq">
                    <summary>
                        <span class="lang-show-en">Amount deducted, receipt not generated?</span>
                        <span class="lang-show-hi">पैसे कट गए, रसीद नहीं मिली?</span>
                    </summary>
                    <p>
                        <span class="lang-show-en">Wait for bank confirmation / check Payment Status after logging in. Do not pay twice immediately. For disputes, see Chargeback Policy.</span>
                        <span class="lang-show-hi">लॉगिन के बाद Payment Status देखें और तुरंत दोबारा भुगतान न करें। विवाद हेतु Chargeback &amp; Dispute Policy देखें।</span>
                    </p>
                </details>
                <details class="hfa-help-faq">
                    <summary>
                        <span class="lang-show-en">How to apply for Physical Possession?</span>
                        <span class="lang-show-hi">कब्ज़ा (Physical Possession) आवेदन कैसे करें?</span>
                    </summary>
                    <p>
                        <span class="lang-show-en">Log in via MMSAY User Login, download the pre-filled form, upload signed documents, and download the acknowledgement slip.</span>
                        <span class="lang-show-hi">MMSAY User Login से लॉगिन करें, फॉर्म डाउनलोड व साइन कर अपलोड करें और पावती पर्ची प्राप्त करें।</span>
                    </p>
                </details>
            </div>

            <div class="hfa-help-foot">
                <a href="{{ route('help') }}" class="hfa-help-link">
                    <span class="lang-show-en">Full Help Page</span>
                    <span class="lang-show-hi">संपूर्ण सहायता पेज</span>
                    <span class="material-symbols-outlined notranslate" translate="no" style="font-size:15px;">arrow_forward</span>
                </a>
                <a href="{{ route('refund.policy') }}" class="hfa-help-link hfa-help-link--alt">
                    <span class="lang-show-en">Dispute Policy</span>
                    <span class="lang-show-hi">विवाद नीति</span>
                </a>
            </div>
        </div>
    </div>

    <style>
        .hfa-help-fab {
            position: fixed;
            right: 18px;
            bottom: 66px;
            z-index: 998;
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            border: 1.5px solid #ffffff;
            background: linear-gradient(135deg, #067fd0 0%, #003358 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 22px rgba(0, 51, 88, 0.28);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hfa-help-fab:hover {
            transform: translateY(-2px) scale(1.06);
            box-shadow: 0 12px 26px rgba(6, 127, 208, 0.4);
        }
        .hfa-help-fab .material-symbols-outlined {
            font-size: 20px !important;
            line-height: 1;
        }
        .hfa-help-dot {
            position: absolute;
            top: -1px;
            right: -1px;
            width: 11px;
            height: 11px;
            border-radius: 9999px;
            border: 2px solid #ffffff;
            background: #f59e0b;
        }
        .hfa-help-dot.is-open-now {
            background: #22c55e;
        }

        .hfa-help-card {
            position: fixed;
            right: 18px;
            bottom: 114px;
            z-index: 1001;
            width: 324px;
            max-width: calc(100vw - 24px);
            max-height: calc(100vh - 135px);
            overflow-y: auto;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            box-shadow: 0 22px 50px rgba(15, 23, 42, 0.24);
            font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            opacity: 0;
            transform: translateY(10px) scale(0.97);
            pointer-events: none;
            transition: opacity 0.18s ease, transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .hfa-help-card.is-show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .hfa-help-card[hidden] { display: none !important; }
        .hfa-help-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 14px;
            background: linear-gradient(135deg, #002b4d 0%, #067fd0 100%);
            color: #ffffff;
        }
        .hfa-help-title {
            font-size: 13.5px;
            font-weight: 800;
            line-height: 1.25;
        }
        .hfa-help-status {
            font-size: 10.5px;
            font-weight: 600;
            opacity: 0.92;
            margin-top: 2px;
        }
        .hfa-help-close {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
        }
        .hfa-help-close:hover { background: rgba(255, 255, 255, 0.26); }
        .hfa-help-body { padding: 12px 13px; }
        .hfa-help-sec + .hfa-help-sec {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
        }
        .hfa-help-sec-lbl {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 6px;
        }
        .hfa-help-phones {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 7px;
        }
        .hfa-help-phones a {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 7px;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            color: #0369a1;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            font-variant-numeric: tabular-nums;
        }
        .hfa-help-phones a:hover { background: #0284c7; color: #ffffff; border-color: #0284c7; }
        .hfa-help-email {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
        }
        .hfa-help-email:hover { border-color: #93c5fd; background: #eff6ff; }
        .hfa-help-copy-tag {
            margin-left: auto;
            font-size: 9.5px;
            font-weight: 800;
            text-transform: uppercase;
            color: #0369a1;
            background: #e0f2fe;
            padding: 2px 6px;
            border-radius: 9999px;
        }
        .hfa-help-faq {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 9px;
            background: #ffffff;
        }
        .hfa-help-faq + .hfa-help-faq { margin-top: 5px; }
        .hfa-help-faq summary {
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
            cursor: pointer;
            line-height: 1.3;
        }
        .hfa-help-faq p {
            margin: 5px 0 1px;
            font-size: 11px;
            color: #475569;
            line-height: 1.45;
        }
        .hfa-help-foot {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding-top: 9px;
            border-top: 1px solid #f1f5f9;
        }
        .hfa-help-link {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 6px 8px;
            border-radius: 8px;
            background: #003358;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }
        .hfa-help-link:hover { background: #067fd0; }
        .hfa-help-link--alt {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .hfa-help-link--alt:hover { background: #e2e8f0; color: #0f172a; }
        html.hfa-high-contrast .hfa-help-fab,
        html.hfa-high-contrast .hfa-help-card,
        html.hfa-high-contrast .hfa-help-head,
        html.hfa-high-contrast .hfa-help-faq {
            background: #000000 !important;
            border-color: #ffea00 !important;
            color: #ffea00 !important;
        }
        @media (max-width: 640px) {
            .hfa-help-fab { right: 12px; bottom: 54px; width: 34px; height: 34px; }
            .hfa-help-fab .material-symbols-outlined { font-size: 18px !important; }
            .hfa-help-card { right: 12px; bottom: 96px; }
        }
        @media print {
            .hfa-help-fab, .hfa-help-card { display: none !important; }
        }
    </style>

    <script>
        (function () {
            var fab = document.getElementById('hfaHelpFab');
            var card = document.getElementById('hfaHelpCard');
            var closeBtn = document.getElementById('hfaHelpClose');
            if (!fab || !card) return;

            // Compute live IST office status (Mon–Fri, 9:00 AM – 5:00 PM IST)
            function updateOfficeStatus() {
                var now = new Date();
                var utcMs = now.getTime() + now.getTimezoneOffset() * 60000;
                var ist = new Date(utcMs + 5.5 * 3600000);
                var day = ist.getDay(); // 0=Sun..6=Sat
                var hour = ist.getHours() + ist.getMinutes() / 60;
                var isOpen = (day >= 1 && day <= 5 && hour >= 9 && hour < 17);
                var isHi = document.documentElement.classList.contains('lang-hi');

                var dot = fab.querySelector('[data-help-dot]');
                var status = card.querySelector('[data-help-status]');
                if (dot) dot.classList.toggle('is-open-now', isOpen);
                if (status) {
                    status.textContent = isOpen
                        ? (isHi ? '● अभी खुला है • सोम–शुक्र, 9 AM – 5 PM' : '● Open Now • Mon–Fri, 9 AM – 5 PM IST')
                        : (isHi ? '● बंद • सोम–शुक्र, सुबह 9 – शाम 5 बजे' : '● Closed • Opens Mon–Fri, 9 AM IST');
                }
            }

            function openHelp() {
                updateOfficeStatus();
                card.hidden = false;
                void card.offsetWidth;
                card.classList.add('is-show');
                fab.setAttribute('aria-expanded', 'true');
            }
            function closeHelp() {
                card.classList.remove('is-show');
                fab.setAttribute('aria-expanded', 'false');
                setTimeout(function () {
                    if (!card.classList.contains('is-show')) card.hidden = true;
                }, 180);
            }

            fab.addEventListener('click', function (e) {
                e.stopPropagation();
                if (card.hidden) openHelp(); else closeHelp();
            });
            if (closeBtn) closeBtn.addEventListener('click', closeHelp);

            document.addEventListener('click', function (e) {
                if (!card.hidden && !card.contains(e.target) && !fab.contains(e.target)) {
                    closeHelp();
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !card.hidden) closeHelp();
            });

            var copyBtn = card.querySelector('[data-copy-email]');
            if (copyBtn) {
                copyBtn.addEventListener('click', function () {
                    var email = copyBtn.getAttribute('data-copy-email');
                    var tag = copyBtn.querySelector('[data-copy-tag]');
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(email).catch(function () {});
                    }
                    if (tag) {
                        tag.textContent = 'Copied!';
                        setTimeout(function () { tag.textContent = 'Copy'; }, 1600);
                    }
                });
            }

            updateOfficeStatus();
        })();
    </script>

    {{-- Floating Back-to-Top Circular Button with Gradient Scroll Ring --}}
    <button type="button" id="hfaBackToTop" aria-label="Back to top" title="Back to top" class="hfa-btt notranslate" translate="no">
        <svg viewBox="0 0 38 38" aria-hidden="true">
            <defs>
                <linearGradient id="hfaBttGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#38bdf8" />
                    <stop offset="50%" stop-color="#067fd0" />
                    <stop offset="100%" stop-color="#10b981" />
                </linearGradient>
            </defs>
            <circle class="hfa-btt-track" cx="19" cy="19" r="16.5" />
            <circle class="hfa-btt-ring" cx="19" cy="19" r="16.5" />
        </svg>
        <span class="material-symbols-outlined notranslate" translate="no">keyboard_arrow_up</span>
    </button>

    <style>
        .hfa-btt {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 999;
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            border: 0;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #003358;
            box-shadow: 0 6px 20px rgba(6, 127, 208, 0.22), 0 2px 6px rgba(0, 51, 88, 0.12);
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            transform: translateY(16px) scale(0.75);
            transition:
                opacity 0.28s ease,
                transform 0.42s cubic-bezier(0.34, 1.56, 0.64, 1),
                background 0.25s ease,
                color 0.2s ease,
                box-shadow 0.25s ease;
        }
        /* Subtle diagonal glass sheen sweep on hover */
        .hfa-btt::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent 25%, rgba(255, 255, 255, 0.55) 50%, transparent 75%);
            transform: translateX(-120%);
            transition: transform 0.55s ease;
            pointer-events: none;
            z-index: 2;
        }
        .hfa-btt:hover::before {
            transform: translateX(120%);
        }
        .hfa-btt.is-visible {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0) scale(1);
            animation: hfaBttGlow 2.8s ease-in-out infinite;
        }
        .hfa-btt:hover {
            background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 55%, #003358 100%);
            color: #ffffff;
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 12px 28px rgba(6, 127, 208, 0.42), 0 0 0 4px rgba(56, 189, 248, 0.18);
            animation: none;
        }
        .hfa-btt:active,
        .hfa-btt.is-launching {
            transform: translateY(-6px) scale(0.92);
            box-shadow: 0 16px 32px rgba(6, 127, 208, 0.48);
        }
        .hfa-btt:focus-visible {
            outline: 2px solid #fbbf24;
            outline-offset: 2px;
        }
        .hfa-btt svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
            pointer-events: none;
            z-index: 1;
        }
        .hfa-btt-track {
            fill: none;
            stroke: rgba(148, 163, 184, 0.25);
            stroke-width: 2.5;
        }
        .hfa-btt-ring {
            fill: none;
            stroke: url(#hfaBttGrad);
            stroke-width: 2.6;
            stroke-linecap: round;
            stroke-dasharray: 103.67;
            stroke-dashoffset: 103.67;
            transition: stroke-dashoffset 0.12s ease-out;
        }
        .hfa-btt:hover .hfa-btt-track {
            stroke: rgba(255, 255, 255, 0.24);
        }
        .hfa-btt:hover .hfa-btt-ring {
            stroke: #fde047;
        }
        .hfa-btt .material-symbols-outlined {
            font-size: 20px !important;
            font-weight: 700;
            line-height: 1;
            position: relative;
            z-index: 3;
            transition: transform 0.22s ease;
        }
        .hfa-btt:hover .material-symbols-outlined {
            animation: hfaBttArrowBounce 0.75s ease-in-out infinite;
        }
        .hfa-btt.is-launching .material-symbols-outlined {
            transform: translateY(-4px);
        }
        @keyframes hfaBttGlow {
            0%, 100% {
                box-shadow: 0 6px 18px rgba(6, 127, 208, 0.2), 0 0 0 0 rgba(56, 189, 248, 0.35);
            }
            50% {
                box-shadow: 0 8px 22px rgba(6, 127, 208, 0.32), 0 0 0 6px rgba(56, 189, 248, 0);
            }
        }
        @keyframes hfaBttArrowBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }
        html.hfa-high-contrast .hfa-btt {
            background: #000000 !important;
            color: #ffea00 !important;
            box-shadow: 0 0 0 1px #ffea00 !important;
            animation: none !important;
        }
        html.hfa-high-contrast .hfa-btt::before {
            display: none !important;
        }
        html.hfa-high-contrast .hfa-btt .hfa-btt-track {
            stroke: #444444 !important;
        }
        html.hfa-high-contrast .hfa-btt .hfa-btt-ring {
            stroke: #ffea00 !important;
        }
        html.hfa-high-contrast .hfa-btt:hover {
            background: #ffea00 !important;
            color: #000000 !important;
        }
        html.hfa-high-contrast .hfa-btt:hover .material-symbols-outlined {
            color: #000000 !important;
        }
        @media (prefers-reduced-motion: reduce) {
            .hfa-btt,
            .hfa-btt.is-visible,
            .hfa-btt:hover .material-symbols-outlined {
                animation: none !important;
                transition: opacity 0.15s ease !important;
            }
        }
        @media (max-width: 640px) {
            .hfa-btt {
                right: 12px;
                bottom: 12px;
                width: 34px;
                height: 34px;
            }
            .hfa-btt .material-symbols-outlined {
                font-size: 18px !important;
            }
        }
        @media print {
            .hfa-btt { display: none !important; }
        }
    </style>

    <script>
        (function () {
            var btn = document.getElementById('hfaBackToTop');
            if (!btn) return;
            var ring = btn.querySelector('.hfa-btt-ring');
            var circumference = 103.67;
            var ticking = false;

            function update() {
                ticking = false;
                var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
                var docHeight = Math.max(
                    document.documentElement.scrollHeight - window.innerHeight,
                    1
                );
                var progress = Math.min(Math.max(scrollTop / docHeight, 0), 1);

                btn.classList.toggle('is-visible', scrollTop > 220);
                if (ring) {
                    ring.style.strokeDashoffset = String(circumference * (1 - progress));
                }
            }

            window.addEventListener('scroll', function () {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(update);
                }
            }, { passive: true });

            btn.addEventListener('click', function () {
                btn.classList.add('is-launching');
                window.scrollTo({ top: 0, behavior: 'smooth' });
                setTimeout(function () {
                    btn.classList.remove('is-launching');
                }, 420);
            });

            update();
        })();

        // Disable right-click context menu & common DevTools / Inspect shortcuts
        (function () {
            document.addEventListener('contextmenu', function (e) {
                e.preventDefault();
            });

            document.addEventListener('keydown', function (e) {
                var key = (e.key || '').toUpperCase();
                var isCtrlOrCmd = e.ctrlKey || e.metaKey;

                // F12
                if (e.keyCode === 123 || key === 'F12') {
                    e.preventDefault();
                    return false;
                }
                // Ctrl+Shift+I / J / C (or Cmd+Option+I / J / C on macOS)
                if ((isCtrlOrCmd && e.shiftKey && ['I', 'J', 'C'].indexOf(key) !== -1) ||
                    (e.metaKey && e.altKey && ['I', 'J', 'C'].indexOf(key) !== -1)) {
                    e.preventDefault();
                    return false;
                }
                // Ctrl+U (View Source) or Ctrl+S (Save Page)
                if (isCtrlOrCmd && ['U', 'S'].indexOf(key) !== -1) {
                    e.preventDefault();
                    return false;
                }
            });
        })();
    </script>
</body>
</html>
