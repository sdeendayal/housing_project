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
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    <link rel="preconnect" href="https://code.jquery.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://translate.google.com" crossorigin>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        civic: {
                            blue: '#1a365d',
                            light: '#f8fafc',
                            accent: '#3b82f6',
                            highlight: '#fbbf24'
                        },
                        "tertiary": "#002713",
                        "surface": "#f7fafc",
                        "inverse-primary": "#adc7f7",
                        "primary": "#002045",
                        "surface-dim": "#d7dadc",
                        "primary-container": "#1a365d",
                        "surface-container-low": "#f1f4f6",
                        "on-surface": "#181c1e",
                        "tertiary-container": "#003f23",
                        "on-tertiary-container": "#4bb278",
                        "inverse-on-surface": "#eef1f3",
                        "on-surface-variant": "#43474e",
                        "on-error-container": "#93000a",
                        "surface-container-high": "#e5e9eb",
                        "surface-variant": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#74777f",
                        "on-primary-fixed-variant": "#2d476f",
                        "secondary-fixed": "#d3e4ff",
                        "primary-fixed": "#d6e3ff",
                        "inverse-surface": "#2d3133",
                        "on-error": "#ffffff",
                        "surface-bright": "#f7fafc",
                        "on-background": "#181c1e",
                        "on-secondary-container": "#00477f",
                        "on-primary-container": "#86a0cd",
                        "on-tertiary-fixed": "#002110",
                        "on-tertiary": "#ffffff",
                        "surface-tint": "#455f88",
                        "on-secondary-fixed": "#001c38",
                        "secondary": "#1960a3",
                        "tertiary-fixed": "#91f8b8",
                        "secondary-fixed-dim": "#a2c9ff",
                        "on-secondary": "#ffffff",
                        "background": "#f7fafc",
                        "on-secondary-fixed-variant": "#004881",
                        "on-primary": "#ffffff",
                        "on-tertiary-fixed-variant": "#00522f",
                        "tertiary-fixed-dim": "#74db9d",
                        "secondary-container": "#7db6ff",
                        "error-container": "#ffdad6",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container": "#ebeef0",
                        "primary-fixed-dim": "#adc7f7",
                        "error": "#ba1a1a",
                        "outline-variant": "#c4c6cf",
                        "on-primary-fixed": "#001b3c"
                    }
                }
            }
        }
    </script>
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
                background:
                    radial-gradient(circle at 50% 50%, #f8fafc 0%, #eef2f6 55%, #e2e8f0 100%);
                opacity: 1;
                visibility: visible;
                transition: opacity 0.25s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.25s ease;
            }
            .hfa-wl.is-leaving {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }
            .hfa-wl.is-leaving .hfa-wl-stage {
                transform: scale(1.18);
                opacity: 0;
            }
            .hfa-wl-stage {
                position: relative;
                width: 112px;
                height: 112px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.4s ease;
            }
            /* Subtle crisp ripples */
            .hfa-wl-ripple {
                position: absolute;
                inset: 6px;
                border-radius: 9999px;
                border: 1.5px solid rgba(100, 116, 139, 0.25);
                animation: hfaWlRipple 1.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
            }
            .hfa-wl-ripple--2 {
                animation-delay: 0.9s;
            }
            /* Crisp spinning metallic-silver arc */
            .hfa-wl-arc {
                position: absolute;
                inset: 10px;
                border-radius: 9999px;
                padding: 2.5px;
                background: conic-gradient(from 0deg, transparent 0%, rgba(148, 163, 184, 0.22) 32%, #64748b 70%, #94a3b8 85%, #ffffff 100%);
                -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                animation: hfaWlSpin 1.25s linear infinite;
            }
            /* Subtle glass cushion behind the shining white star */
            .hfa-wl-disc {
                position: relative;
                z-index: 2;
                width: 72px;
                height: 72px;
                border-radius: 9999px;
                background: radial-gradient(circle, rgba(255, 255, 255, 0.95) 0%, rgba(226, 232, 240, 0.35) 65%, transparent 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                animation: hfaWlSpin 2.8s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
            }
            /* Crisp glowing WHITE 4-point star (pops clearly on soft off-white!) */
            .hfa-wl-star {
                width: 56px;
                height: 56px;
                filter:
                    drop-shadow(0 0 8px rgba(255, 255, 255, 1))
                    drop-shadow(0 4px 10px rgba(51, 65, 85, 0.30))
                    drop-shadow(0 1px 2px rgba(15, 23, 42, 0.20));
                animation: hfaWlPulse 1.3s ease-in-out infinite;
            }
            /* Orbiting crisp diamond sparkle */
            .hfa-wl-orbit {
                position: absolute;
                inset: 2px;
                animation: hfaWlSpin 1.85s linear infinite reverse;
            }
            .hfa-wl-orbit::before {
                content: '';
                position: absolute;
                top: -4px;
                left: 50%;
                width: 7px;
                height: 7px;
                transform: translateX(-50%) rotate(45deg);
                border-radius: 1.5px;
                background: #ffffff;
                box-shadow:
                    0 0 0 1px rgba(71, 85, 105, 0.55),
                    0 2px 6px rgba(51, 65, 85, 0.35);
            }
            @keyframes hfaWlSpin {
                to { transform: rotate(360deg); }
            }
            @keyframes hfaWlPulse {
                0%, 100% { transform: scale(0.92); opacity: 0.92; }
                50% { transform: scale(1.10); opacity: 1; }
            }
            @keyframes hfaWlRipple {
                0% { transform: scale(0.65); opacity: 0.8; }
                100% { transform: scale(1.38); opacity: 0; }
            }
            @media (prefers-reduced-motion: reduce) {
                .hfa-wl-ripple, .hfa-wl-arc, .hfa-wl-disc, .hfa-wl-star, .hfa-wl-orbit {
                    animation: none !important;
                }
            }
        </style>
        <script>document.documentElement.classList.add('hfa-wl-lock');</script>
    @endif
</head>

<body class="bg-slate-50 text-slate-800 antialiased font-[Poppins] overflow-x-clip">
    @if(request()->routeIs('home'))
        {{-- Instant Frame-0 Pure White Minimal Star Loader (zero text, zero page flash) --}}
        <div id="hfaWhiteLoader" class="hfa-wl notranslate" translate="no" aria-label="Loading" role="status">
            <div class="hfa-wl-stage" aria-hidden="true">
                <div class="hfa-wl-ripple"></div>
                <div class="hfa-wl-ripple hfa-wl-ripple--2"></div>
                <div class="hfa-wl-arc"></div>
                <div class="hfa-wl-orbit"></div>
                <div class="hfa-wl-disc">
                    <svg class="hfa-wl-star" viewBox="0 0 40 40" fill="none">
                        <path d="M20 1.5L24.4 15.6L38.5 20L24.4 24.4L20 38.5L15.6 24.4L1.5 20L15.6 15.6L20 1.5Z"
                            fill="#ffffff" stroke="#64748b" stroke-width="1.15" stroke-linejoin="round" />
                        <circle cx="20" cy="20" r="2.6" fill="#cbd5e1" opacity="0.55" />
                    </svg>
                </div>
            </div>
        </div>
        <script>
            (function () {
                var loader = document.getElementById('hfaWhiteLoader');
                if (!loader) return;
                var startAt = Date.now();
                var minDelay = 150;
                var maxDelay = 950;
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
                        }, 280);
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