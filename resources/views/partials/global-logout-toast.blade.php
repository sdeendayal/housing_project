@php
    $ltData = is_array($logoutToast ?? null) ? $logoutToast : [];
    $ltTitle = $ltData['title'] ?? 'Logged Out Successfully';
    $ltMessage = $ltData['message'] ?? 'You have been securely signed out of your session.';
    $ltPortal = $ltData['portal'] ?? 'Housing For All • Haryana';
@endphp

<style>
    .hfa-logout-toast {
        position: fixed;
        top: 22px;
        right: 22px;
        z-index: 2147483640;
        width: min(410px, calc(100vw - 28px));
        border-radius: 20px;
        overflow: hidden;
        color: #f8fafc;
        background:
            linear-gradient(145deg, rgba(16, 185, 129, 0.16) 0%, rgba(7, 17, 29, 0.94) 38%, rgba(2, 6, 23, 0.97) 100%);
        border: 1px solid rgba(110, 231, 183, 0.30);
        backdrop-filter: blur(26px) saturate(175%);
        -webkit-backdrop-filter: blur(26px) saturate(175%);
        box-shadow:
            0 28px 65px -16px rgba(0, 0, 0, 0.72),
            0 0 0 1px rgba(255, 255, 255, 0.08),
            0 0 36px -8px rgba(16, 185, 129, 0.32),
            inset 0 1px 0 rgba(255, 255, 255, 0.24);
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        opacity: 0;
        transform: translate3d(42px, -16px, 0) scale(0.90);
        filter: blur(6px);
        pointer-events: none;
        transition:
            opacity 0.45s cubic-bezier(0.16, 1, 0.3, 1),
            transform 0.58s cubic-bezier(0.16, 1, 0.3, 1),
            filter 0.45s ease;
    }

    .hfa-logout-toast.is-visible {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
        filter: blur(0);
        pointer-events: auto;
    }

    .hfa-logout-toast.is-hiding {
        opacity: 0;
        transform: translate3d(48px, -10px, 0) scale(0.92);
        filter: blur(5px);
        pointer-events: none;
        transition:
            opacity 0.32s ease,
            transform 0.36s cubic-bezier(0.4, 0, 0.2, 1),
            filter 0.32s ease;
    }

    /* Animated tricolor top light rail */
    .hfa-lt__rail {
        position: relative;
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #f97316 0% 33.3%, #ffffff 33.3% 66.6%, #16a34a 66.6% 100%);
        overflow: hidden;
    }

    .hfa-lt__rail::after {
        content: '';
        position: absolute;
        inset: 0;
        width: 38%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.95), transparent);
        animation: hfaLtGlint 2.2s ease-in-out infinite;
    }

    /* Ambient inner emerald glow */
    .hfa-lt__aura {
        position: absolute;
        top: -38px;
        left: -26px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.38) 0%, transparent 70%);
        filter: blur(12px);
        pointer-events: none;
    }

    .hfa-lt__body {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 15px 16px 14px;
    }

    /* Animated Checkmark Ring Seal */
    .hfa-lt__icon-wrap {
        position: relative;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
    }

    .hfa-lt__ring-pulse {
        position: absolute;
        inset: -2px;
        border-radius: 50%;
        border: 1.5px solid rgba(52, 211, 153, 0.65);
        opacity: 0;
    }

    .hfa-logout-toast.is-visible .hfa-lt__ring-pulse {
        animation: hfaLtPulse 1.8s cubic-bezier(0.16, 1, 0.3, 1) 0.25s 2;
    }

    .hfa-lt__icon-bg {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 25%, rgba(52, 211, 153, 0.28), rgba(6, 78, 59, 0.55));
        border: 1px solid rgba(110, 231, 183, 0.45);
        box-shadow: 0 0 22px rgba(16, 185, 129, 0.40), inset 0 1px 0 rgba(255, 255, 255, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hfa-lt__svg {
        width: 26px;
        height: 26px;
    }

    .hfa-lt__circle {
        stroke: #34d399;
        stroke-width: 2.4;
        stroke-linecap: round;
        fill: none;
        stroke-dasharray: 66;
        stroke-dashoffset: 66;
    }

    .hfa-lt__check {
        stroke: #ecfdf5;
        stroke-width: 2.7;
        stroke-linecap: round;
        stroke-linejoin: round;
        fill: none;
        stroke-dasharray: 22;
        stroke-dashoffset: 22;
    }

    .hfa-logout-toast.is-visible .hfa-lt__circle {
        animation: hfaLtDraw 0.55s cubic-bezier(0.16, 1, 0.3, 1) 0.12s forwards;
    }

    .hfa-logout-toast.is-visible .hfa-lt__check {
        animation: hfaLtDraw 0.36s cubic-bezier(0.16, 1, 0.3, 1) 0.42s forwards;
    }

    /* Celebration sparkle dots */
    .hfa-lt__sparks {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }
    .hfa-lt__sparks span {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        opacity: 0;
    }
    .hfa-lt__sparks span:nth-child(1) { background: #6ee7b7; --sx: -26px; --sy: -20px; }
    .hfa-lt__sparks span:nth-child(2) { background: #fbbf24; --sx: 24px; --sy: -22px; }
    .hfa-lt__sparks span:nth-child(3) { background: #38bdf8; --sx: 28px; --sy: 10px; }
    .hfa-lt__sparks span:nth-child(4) { background: #f97316; --sx: -24px; --sy: 18px; }

    .hfa-logout-toast.is-visible .hfa-lt__sparks span {
        animation: hfaLtBurst 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.38s forwards;
    }

    /* Text content */
    .hfa-lt__content {
        flex: 1;
        min-width: 0;
    }

    .hfa-lt__badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: #a7f3d0;
        background: rgba(16, 185, 129, 0.16);
        border: 1px solid rgba(52, 211, 153, 0.32);
        margin-bottom: 6px;
    }

    .hfa-lt__dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 8px #34d399;
    }

    .hfa-lt__title {
        margin: 0 0 3px;
        font-size: 14.5px;
        font-weight: 800;
        letter-spacing: -0.01em;
        line-height: 1.25;
        color: #ffffff;
    }

    .hfa-lt__msg {
        margin: 0;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.42;
        color: rgba(226, 232, 240, 0.86);
    }

    /* Close Button */
    .hfa-lt__close {
        width: 28px;
        height: 28px;
        flex-shrink: 0;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: rgba(255, 255, 255, 0.07);
        color: rgba(226, 232, 240, 0.82);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.25s ease, border-color 0.2s ease;
    }

    .hfa-lt__close:hover {
        background: rgba(244, 63, 94, 0.24);
        border-color: rgba(251, 113, 133, 0.55);
        color: #ffffff;
        transform: rotate(90deg) scale(1.06);
    }

    /* Liquid Countdown Track */
    .hfa-lt__track {
        position: relative;
        height: 3.5px;
        width: 100%;
        background: rgba(255, 255, 255, 0.08);
        overflow: hidden;
    }

    .hfa-lt__progress {
        height: 100%;
        width: 100%;
        transform-origin: left center;
        background: linear-gradient(90deg, #10b981 0%, #34d399 45%, #38bdf8 80%, #fbbf24 100%);
        box-shadow: 0 0 12px rgba(52, 211, 153, 0.75);
        transform: scaleX(1);
    }

    @keyframes hfaLtDraw {
        to { stroke-dashoffset: 0; }
    }
    @keyframes hfaLtGlint {
        0% { transform: translateX(-110%); }
        100% { transform: translateX(300%); }
    }
    @keyframes hfaLtPulse {
        0% { transform: scale(0.85); opacity: 0.75; }
        100% { transform: scale(1.42); opacity: 0; }
    }
    @keyframes hfaLtBurst {
        0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; }
        25% { opacity: 1; }
        100% { transform: translate(calc(-50% + var(--sx)), calc(-50% + var(--sy))) scale(0); opacity: 0; }
    }

    @media (max-width: 520px) {
        .hfa-logout-toast {
            top: 12px;
            right: 12px;
            left: 12px;
            width: auto;
            border-radius: 18px;
        }
        .hfa-lt__body {
            padding: 13px 13px 12px;
            gap: 11px;
        }
        .hfa-lt__icon-wrap {
            width: 42px;
            height: 42px;
        }
        .hfa-lt__icon-bg {
            width: 39px;
            height: 39px;
        }
        .hfa-lt__title {
            font-size: 13.5px;
        }
        .hfa-lt__msg {
            font-size: 11.5px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .hfa-logout-toast,
        .hfa-logout-toast * {
            animation: none !important;
            transition-duration: 0.01ms !important;
        }
        .hfa-lt__circle,
        .hfa-lt__check {
            stroke-dashoffset: 0 !important;
        }
    }
</style>

<div id="hfaGlobalLogoutToast"
     class="hfa-logout-toast notranslate"
     translate="no"
     role="status"
     aria-live="polite"
     aria-atomic="true">
    <div class="hfa-lt__rail" aria-hidden="true"></div>
    <div class="hfa-lt__aura" aria-hidden="true"></div>

    <div class="hfa-lt__body">
        <div class="hfa-lt__icon-wrap" aria-hidden="true">
            <span class="hfa-lt__ring-pulse"></span>
            <div class="hfa-lt__sparks">
                <span></span><span></span><span></span><span></span>
            </div>
            <div class="hfa-lt__icon-bg">
                <svg class="hfa-lt__svg" viewBox="0 0 28 28" aria-hidden="true">
                    <circle class="hfa-lt__circle" cx="14" cy="14" r="10.5"></circle>
                    <path class="hfa-lt__check" d="M9.5 14.3l3.1 3.1 6-6.3"></path>
                </svg>
            </div>
        </div>

        <div class="hfa-lt__content">
            <div class="hfa-lt__badge">
                <span class="hfa-lt__dot"></span>
                <span>{{ $ltPortal }}</span>
            </div>
            <p class="hfa-lt__title">{{ $ltTitle }}</p>
            <p class="hfa-lt__msg">{{ $ltMessage }}</p>
        </div>

        <button type="button" id="hfaLtCloseBtn" class="hfa-lt__close" aria-label="Dismiss notification">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                <path d="M18 6 6 18M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <div class="hfa-lt__track" aria-hidden="true">
        <div id="hfaLtProgress" class="hfa-lt__progress"></div>
    </div>
</div>

<script>
    (function () {
        var toast = document.getElementById('hfaGlobalLogoutToast');
        var closeBtn = document.getElementById('hfaLtCloseBtn');
        var progress = document.getElementById('hfaLtProgress');
        if (!toast) return;

        var DURATION = 5200;
        var remaining = DURATION;
        var startedAt = 0;
        var timer = null;
        var dismissed = false;
        var paused = false;

        function dismiss() {
            if (dismissed) return;
            dismissed = true;
            clearTimeout(timer);
            toast.classList.remove('is-visible');
            toast.classList.add('is-hiding');
            setTimeout(function () {
                if (toast && toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 380);
        }

        function startCountdown() {
            if (dismissed || paused) return;
            startedAt = Date.now();
            if (progress) {
                progress.style.transition = 'transform ' + remaining + 'ms linear';
                requestAnimationFrame(function () {
                    progress.style.transform = 'scaleX(0)';
                });
            }
            clearTimeout(timer);
            timer = setTimeout(dismiss, remaining);
        }

        function pauseCountdown() {
            if (dismissed || paused) return;
            paused = true;
            clearTimeout(timer);
            var elapsed = Date.now() - startedAt;
            remaining = Math.max(400, remaining - elapsed);
            if (progress) {
                var ratio = Math.max(0, Math.min(1, remaining / DURATION));
                progress.style.transition = 'none';
                progress.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
            }
        }

        function resumeCountdown() {
            if (dismissed || !paused) return;
            paused = false;
            startCountdown();
        }

        function revealToast() {
            if (dismissed) return;
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    toast.classList.add('is-visible');
                    startCountdown();
                });
            });
        }

        // Wait cleanly if a full-screen executive loader is playing on page open
        function waitForLoaderThenReveal() {
            var execLoader = document.getElementById('execAuthLoader');
            if (execLoader && !execLoader.hasAttribute('hidden') && !execLoader.classList.contains('is-leaving')) {
                var shown = false;
                var fire = function () {
                    if (shown) return;
                    shown = true;
                    setTimeout(revealToast, 220);
                };
                var observer = new MutationObserver(function () {
                    if (execLoader.hasAttribute('hidden') || execLoader.classList.contains('is-leaving')) {
                        observer.disconnect();
                        fire();
                    }
                });
                observer.observe(execLoader, { attributes: true, attributeFilter: ['hidden', 'class'] });
                setTimeout(function () {
                    observer.disconnect();
                    fire();
                }, 2200);
            } else {
                setTimeout(revealToast, 120);
            }
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', dismiss);
        }
        toast.addEventListener('mouseenter', pauseCountdown);
        toast.addEventListener('mouseleave', resumeCountdown);

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', waitForLoaderThenReveal, { once: true });
        } else {
            waitForLoaderThenReveal();
        }
    })();
</script>
