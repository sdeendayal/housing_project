{{-- Global Accessibility Tools: Head Anti-Flash Script + Self-Contained CSS (Works on ALL pages) --}}
<script>
    (function () {
        if (window.__hfaA11yHeadInit) return;
        window.__hfaA11yHeadInit = true;
        try {
            var raw = localStorage.getItem('hfa_a11y_settings');
            var s = raw ? JSON.parse(raw) : {};
            var html = document.documentElement;

            // Backward-compatible font step sync with existing hfa_font_scale_step
            var step = typeof s.fontStep === 'number'
                ? s.fontStep
                : parseInt(localStorage.getItem('hfa_font_scale_step') || '0', 10);
            if (isNaN(step) || step < -2 || step > 3) step = 0;
            var fontMap = { '-2': '87.5%', '-1': '93.75%', '0': '100%', '1': '106.25%', '2': '112.5%', '3': '120%' };
            if (step !== 0 && fontMap[String(step)]) {
                html.style.fontSize = fontMap[String(step)];
            }

            // Backward-compatible high contrast sync
            var hc = s.contrast === 'high' || (s.contrast === undefined && localStorage.getItem('hfa_high_contrast') === '1');
            if (hc) html.classList.add('hfa-high-contrast');

            if (s.highlightLinks) html.classList.add('hfa-a11y-links');
            if (s.invert) html.classList.add('hfa-a11y-invert');
            if (s.saturation === 'low') html.classList.add('hfa-a11y-sat-low');
            if (s.saturation === 'gray') html.classList.add('hfa-a11y-sat-gray');
            if (s.saturation === 'high') html.classList.add('hfa-a11y-sat-high');
            if (s.textSpacing) html.classList.add('hfa-a11y-spacing');
            if (s.lineHeight) html.classList.add('hfa-a11y-lineheight');
            if (s.hideImages) html.classList.add('hfa-a11y-hide-images');
            if (s.bigCursor) html.classList.add('hfa-a11y-cursor');
            if (s.readingGuide) html.classList.add('hfa-a11y-reading-guide');
        } catch (e) {}
    })();
</script>

<style id="hfa-a11y-styles">
    /* =========================================================================
       HFA Global Accessibility Tools — Trigger, Popup Panel & Effects
       Self-contained CSS (zero Tailwind/Bootstrap dependency)
       ========================================================================= */

    /* Navbar & Drawer Trigger Button */
    .hfa-a11y-nav-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 32px;
        padding: 0 11px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f1f5f9;
        color: #1e293b;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }
    .hfa-a11y-nav-btn:hover {
        background: #e0f2fe;
        border-color: #7dd3fc;
        color: #003358;
    }
    .hfa-a11y-nav-btn.is-open,
    .hfa-a11y-nav-btn[aria-expanded="true"] {
        background: #003358;
        border-color: #003358;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 51, 88, 0.22);
    }
    .hfa-a11y-nav-btn svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    /* Floating Fallback Trigger (shown on pages without navbar button: dashboards, logins, etc.) */
    .hfa-a11y-fab {
        position: fixed;
        left: 16px;
        bottom: 16px;
        z-index: 2147482500;
        width: 44px;
        height: 44px;
        border-radius: 9999px;
        border: 2px solid #ffffff;
        background: linear-gradient(135deg, #067fd0 0%, #003358 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(0, 51, 88, 0.32);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hfa-a11y-fab:hover {
        transform: translateY(-2px) scale(1.06);
        box-shadow: 0 12px 28px rgba(6, 127, 208, 0.42);
    }
    .hfa-a11y-fab svg {
        width: 24px;
        height: 24px;
    }
    .hfa-a11y-fab[hidden] {
        display: none !important;
    }

    /* Accessibility Tools Popup Panel (fixed px sizing so font scaling doesn't break it) */
    .hfa-a11y-panel {
        position: fixed;
        z-index: 2147483100;
        width: 348px;
        max-width: calc(100vw - 24px);
        max-height: calc(100vh - 32px);
        overflow-y: auto;
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        box-shadow: 0 22px 55px rgba(15, 23, 42, 0.26), 0 4px 12px rgba(15, 23, 42, 0.1);
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        font-size: 13px !important;
        line-height: 1.35 !important;
        letter-spacing: normal !important;
        word-spacing: normal !important;
        opacity: 0;
        transform: translateY(-8px) scale(0.98);
        pointer-events: none;
        transition: opacity 0.18s ease, transform 0.18s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .hfa-a11y-panel.is-open {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }
    .hfa-a11y-panel[hidden] {
        display: none !important;
    }
    .hfa-a11y-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 12px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 14px 14px 0 0;
    }
    .hfa-a11y-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        margin: 0 !important;
    }
    .hfa-a11y-title svg {
        width: 19px;
        height: 19px;
        color: #067fd0;
    }
    .hfa-a11y-close {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px !important;
        line-height: 1 !important;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .hfa-a11y-close:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .hfa-a11y-body {
        padding: 9px 12px 10px;
    }
    .hfa-a11y-group + .hfa-a11y-group {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid #f1f5f9;
    }
    .hfa-a11y-group-lbl {
        font-size: 10px !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b !important;
        margin: 0 0 6px 0 !important;
    }
    .hfa-a11y-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px;
    }
    .hfa-a11y-tile {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        min-height: 54px;
        padding: 6px 4px;
        border-radius: 9px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        text-align: center;
        font-size: 10px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.12s ease, box-shadow 0.15s ease;
    }
    .hfa-a11y-tile:hover {
        border-color: #067fd0;
        background: #f0f9ff;
        transform: translateY(-1px);
    }
    .hfa-a11y-tile:focus-visible {
        outline: 2px solid #067fd0;
        outline-offset: 1px;
    }
    .hfa-a11y-tile.is-active {
        border-color: #15803d;
        background: #f0fdf4;
        color: #14532d;
        box-shadow: 0 0 0 1px rgba(21, 128, 61, 0.25);
    }
    .hfa-a11y-tile:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        transform: none;
    }
    /* Crisp green check badge on active tile (matches haryana.gov.in) */
    .hfa-a11y-tile.is-active::after {
        content: '✓';
        position: absolute;
        top: 4px;
        right: 4px;
        width: 16px;
        height: 16px;
        border-radius: 9999px;
        background: #15803d;
        color: #ffffff;
        font-size: 10px !important;
        font-weight: 800 !important;
        line-height: 16px;
        text-align: center;
    }
    .hfa-a11y-tile-ico {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 22px;
        color: #003358;
        font-size: 17px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
    }
    .hfa-a11y-tile-ico svg {
        width: 21px;
        height: 21px;
    }
    .hfa-a11y-tile.is-active .hfa-a11y-tile-ico {
        color: #15803d;
    }
    .hfa-a11y-subtag {
        display: block;
        font-size: 9px !important;
        font-weight: 700 !important;
        color: #0369a1;
        line-height: 1.1;
    }

    .hfa-a11y-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 7px 12px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 0 0 14px 14px;
    }
    .hfa-a11y-reset {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .hfa-a11y-reset:hover {
        background: #fef2f2;
        border-color: #fca5a5;
        color: #b91c1c;
    }
    .hfa-a11y-status {
        font-size: 10.5px !important;
        color: #64748b !important;
        font-weight: 600 !important;
    }

    /* Compact Toast Notification (shown on Reset All) */
    .hfa-a11y-toast {
        position: fixed;
        left: 50%;
        bottom: 22px;
        z-index: 2147483200;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 9999px;
        background: #0f172a;
        color: #ffffff;
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.14);
        transform: translate(-50%, 16px) scale(0.95);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.22s ease, transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .hfa-a11y-toast.is-show {
        opacity: 1;
        transform: translate(-50%, 0) scale(1);
    }
    .hfa-a11y-toast-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 17px;
        height: 17px;
        border-radius: 9999px;
        background: #16a34a;
        color: #ffffff;
        font-size: 11px !important;
        font-weight: 800 !important;
        line-height: 1;
    }
    html.hfa-high-contrast .hfa-a11y-toast {
        background: #000000 !important;
        border-color: #ffea00 !important;
        color: #ffea00 !important;
    }

    /* Compact Floating Read-Aloud Mini Player (shown only while speaking) */
    .hfa-a11y-reader-bar {
        position: fixed;
        left: 50%;
        bottom: 22px;
        z-index: 2147483150;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 10px 7px 13px;
        border-radius: 9999px;
        background: #003358;
        color: #ffffff;
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        box-shadow: 0 12px 30px rgba(0, 51, 88, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transform: translateX(-50%);
    }
    .hfa-a11y-reader-bar[hidden] { display: none !important; }
    .hfa-a11y-reader-dot {
        width: 8px;
        height: 8px;
        border-radius: 9999px;
        background: #4ade80;
        animation: hfaReaderPulse 1s ease-in-out infinite;
    }
    .hfa-a11y-reader-bar.is-paused .hfa-a11y-reader-dot { background: #fbbf24; animation: none; }
    .hfa-a11y-reader-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 26px;
        padding: 0 10px;
        border-radius: 9999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        font-size: 11px !important;
        font-weight: 700 !important;
        cursor: pointer;
    }
    .hfa-a11y-reader-btn:hover { background: rgba(255, 255, 255, 0.26); }
    .hfa-a11y-reader-btn--stop { background: #e11d48; border-color: #fb7185; }
    .hfa-a11y-reader-btn--stop:hover { background: #be123c; }
    @keyframes hfaReaderPulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.35); opacity: 0.6; }
    }
    html.hfa-high-contrast .hfa-a11y-reader-bar {
        background: #000000 !important;
        border-color: #ffea00 !important;
        color: #ffea00 !important;
    }
    @media print {
        .hfa-a11y-reader-bar, .hfa-a11y-toast { display: none !important; }
    }

    /* =========================================================================
       ACTIVE ACCESSIBILITY MODES (Global across ALL pages)
       ========================================================================= */

    /* 1. Highlight Links */
    html.hfa-a11y-links a {
        background-color: #fef08a !important;
        color: #0f172a !important;
        text-decoration: underline !important;
        text-decoration-thickness: 2px !important;
        text-underline-offset: 2px !important;
        border-radius: 3px !important;
        outline: 1px solid #ca8a04 !important;
    }

    /* 2. Invert Colors (double-invert images so photos remain natural) */
    html.hfa-a11y-invert {
        filter: invert(1) hue-rotate(180deg);
        background: #111111;
    }
    html.hfa-a11y-invert img,
    html.hfa-a11y-invert video,
    html.hfa-a11y-invert picture,
    html.hfa-a11y-invert iframe,
    html.hfa-a11y-invert .hfa-a11y-panel {
        filter: invert(1) hue-rotate(180deg);
    }

    /* 3. Saturation Modes (applied cleanly to body children via filter on html) */
    html.hfa-a11y-sat-low body { filter: saturate(0.35); }
    html.hfa-a11y-sat-gray body { filter: grayscale(1); }
    html.hfa-a11y-sat-high body { filter: saturate(2.1); }
    /* Keep panel visually crisp even in saturation modes */
    .hfa-a11y-panel,
    .hfa-a11y-fab {
        filter: none !important;
    }

    /* 4. Text Spacing */
    html.hfa-a11y-spacing body,
    html.hfa-a11y-spacing p,
    html.hfa-a11y-spacing a,
    html.hfa-a11y-spacing li,
    html.hfa-a11y-spacing td,
    html.hfa-a11y-spacing th,
    html.hfa-a11y-spacing h1,
    html.hfa-a11y-spacing h2,
    html.hfa-a11y-spacing h3,
    html.hfa-a11y-spacing h4,
    html.hfa-a11y-spacing span,
    html.hfa-a11y-spacing label {
        letter-spacing: 0.08em !important;
        word-spacing: 0.16em !important;
    }

    /* 5. Line Height */
    html.hfa-a11y-lineheight body,
    html.hfa-a11y-lineheight p,
    html.hfa-a11y-lineheight li,
    html.hfa-a11y-lineheight td,
    html.hfa-a11y-lineheight th,
    html.hfa-a11y-lineheight a,
    html.hfa-a11y-lineheight label {
        line-height: 1.95 !important;
    }

    /* 6. Hide Images */
    html.hfa-a11y-hide-images img,
    html.hfa-a11y-hide-images picture {
        visibility: hidden !important;
    }

    /* 7. Big Cursor (crisp SVG pointer visible on light & dark screens) */
    html.hfa-a11y-cursor,
    html.hfa-a11y-cursor * {
        cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='36' height='36' viewBox='0 0 36 36'%3E%3Cpath d='M6 3L6 29L13 22L18 33L22 31L17 20L27 20L6 3Z' fill='%23000000' stroke='%23ffffff' stroke-width='2.5' stroke-linejoin='round'/%3E%3C/svg%3E") 6 3, auto !important;
    }

    /* 7B. Reading Guide Horizontal Highlight Line (follows mouse smoothly on GPU) */
    .hfa-a11y-guide-bar {
        position: fixed;
        left: 0;
        right: 0;
        top: 0;
        height: 36px;
        z-index: 2147482400;
        pointer-events: none;
        display: none;
        background: rgba(254, 240, 138, 0.22);
        border-top: 2px solid rgba(202, 138, 4, 0.72);
        border-bottom: 2px solid rgba(6, 127, 208, 0.72);
        transform: translate3d(0, 200px, 0);
        will-change: transform;
    }
    html.hfa-a11y-reading-guide .hfa-a11y-guide-bar {
        display: block;
    }
    html.hfa-high-contrast .hfa-a11y-guide-bar {
        background: rgba(255, 234, 0, 0.14) !important;
        border-top: 2px solid #ffea00 !important;
        border-bottom: 2px solid #ffea00 !important;
    }
    @media print {
        .hfa-a11y-guide-bar { display: none !important; }
    }

    /* 8. Global High Contrast Mode (clean black + white + yellow, keeps panel readable) */
    html.hfa-high-contrast,
    html.hfa-high-contrast body {
        background: #000000 !important;
        background-image: none !important;
        color: #ffffff !important;
    }
    html.hfa-high-contrast header,
    html.hfa-high-contrast footer,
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
    html.hfa-high-contrast .bg-blue-50,
    html.hfa-high-contrast .bg-emerald-50,
    html.hfa-high-contrast .bg-amber-50,
    html.hfa-high-contrast .bg-red-50 {
        background-color: #0b0b0b !important;
        background-image: none !important;
        color: #ffffff !important;
        border-color: #666666 !important;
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
    html.hfa-high-contrast input,
    html.hfa-high-contrast select,
    html.hfa-high-contrast textarea {
        background-color: #000000 !important;
        color: #ffea00 !important;
        border-color: #ffea00 !important;
    }
    /* Keep Accessibility Tools Panel itself ultra-crisp in High Contrast */
    html.hfa-high-contrast .hfa-a11y-panel,
    html.hfa-high-contrast .hfa-a11y-head,
    html.hfa-high-contrast .hfa-a11y-foot {
        background: #000000 !important;
        border-color: #ffea00 !important;
        color: #ffffff !important;
    }
    html.hfa-high-contrast .hfa-a11y-tile {
        background: #111111 !important;
        border-color: #888888 !important;
        color: #ffffff !important;
    }
    html.hfa-high-contrast .hfa-a11y-tile.is-active {
        background: #ffea00 !important;
        border-color: #ffea00 !important;
        color: #000000 !important;
    }
    html.hfa-high-contrast .hfa-a11y-tile.is-active span,
    html.hfa-high-contrast .hfa-a11y-tile.is-active .hfa-a11y-tile-ico,
    html.hfa-high-contrast .hfa-a11y-tile.is-active svg {
        color: #000000 !important;
    }
    html.hfa-high-contrast .hfa-a11y-tile.is-active::after {
        background: #000000 !important;
        color: #ffea00 !important;
    }
    html.hfa-high-contrast .hfa-a11y-fab,
    html.hfa-high-contrast .hfa-a11y-nav-btn {
        background: #000000 !important;
        border-color: #ffea00 !important;
        color: #ffea00 !important;
    }
    html.hfa-high-contrast .hfa-a11y-nav-btn span,
    html.hfa-high-contrast .hfa-a11y-nav-btn svg {
        color: #ffea00 !important;
    }

    @media print {
        .hfa-a11y-panel,
        .hfa-a11y-fab,
        .hfa-a11y-nav-btn {
            display: none !important;
        }
    }
</style>
