<style>
    .dev-auth-loader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.25rem;
        background:
            radial-gradient(ellipse 75% 60% at 50% 0%, rgba(99, 102, 241, 0.24), transparent 60%),
            radial-gradient(circle at 85% 88%, rgba(16, 185, 129, 0.20), transparent 50%),
            rgba(6, 10, 20, 0.88);
        backdrop-filter: blur(14px) saturate(160%);
        -webkit-backdrop-filter: blur(14px) saturate(160%);
        overflow: hidden;
        animation: devLoaderFadeIn 0.14s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .dev-auth-loader[hidden] {
        display: none !important;
    }

    /* Isometric Architectural Perspective Grid */
    .dev-auth-loader__grid {
        position: absolute;
        inset: -80px;
        background-image:
            linear-gradient(rgba(99, 102, 241, 0.09) 1px, transparent 1px),
            linear-gradient(90deg, rgba(16, 185, 129, 0.07) 1px, transparent 1px);
        background-size: 44px 44px;
        transform: perspective(600px) rotateX(28deg) scale(1.15);
        mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.95) 20%, transparent 75%);
        -webkit-mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.95) 20%, transparent 75%);
        animation: devGridSlide 8s linear infinite;
        pointer-events: none;
    }

    /* Ambient Corner Glows */
    .dev-auth-loader__aura {
        position: absolute;
        border-radius: 9999px;
        filter: blur(75px);
        opacity: 0.38;
        pointer-events: none;
        animation: devAuraPulse 3s ease-in-out infinite;
    }

    .dev-auth-loader__aura--indigo {
        width: 320px;
        height: 320px;
        background: #4f46e5;
        top: 8%;
        left: 12%;
    }

    .dev-auth-loader__aura--emerald {
        width: 300px;
        height: 300px;
        background: #10b981;
        bottom: 8%;
        right: 12%;
        animation-delay: -1.5s;
    }

    /* Command Glass Card */
    .dev-auth-loader__card {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 425px;
        padding: 2rem 1.85rem 1.65rem;
        border-radius: 26px;
        text-align: center;
        background: linear-gradient(160deg, rgba(15, 23, 42, 0.92) 0%, rgba(9, 13, 24, 0.97) 100%);
        border: 1px solid rgba(99, 102, 241, 0.32);
        box-shadow:
            0 32px 90px -12px rgba(2, 6, 23, 0.88),
            0 0 0 1px rgba(16, 185, 129, 0.14),
            inset 0 1px 0 rgba(255, 255, 255, 0.16);
        overflow: hidden;
        animation: devCardIn 0.18s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    /* Top Dual-Neon Edge Bar */
    .dev-auth-loader__card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #6366f1 0%, #22d3ee 48%, #10b981 100%);
    }

    /* HUD Corner Framing Brackets inside card */
    .dev-auth-loader__bracket {
        position: absolute;
        width: 16px;
        height: 16px;
        border-color: rgba(16, 185, 129, 0.45);
        pointer-events: none;
    }
    .dev-auth-loader__bracket--tl { top: 14px; left: 14px; border-top: 2px solid rgba(99, 102, 241, 0.65); border-left: 2px solid rgba(99, 102, 241, 0.65); border-top-left-radius: 6px; }
    .dev-auth-loader__bracket--tr { top: 14px; right: 14px; border-top: 2px solid rgba(16, 185, 129, 0.65); border-right: 2px solid rgba(16, 185, 129, 0.65); border-top-right-radius: 6px; }
    .dev-auth-loader__bracket--bl { bottom: 14px; left: 14px; border-bottom: 2px solid rgba(16, 185, 129, 0.65); border-left: 2px solid rgba(16, 185, 129, 0.65); border-bottom-left-radius: 6px; }
    .dev-auth-loader__bracket--br { bottom: 14px; right: 14px; border-bottom: 2px solid rgba(99, 102, 241, 0.65); border-right: 2px solid rgba(99, 102, 241, 0.65); border-bottom-right-radius: 6px; }

    /* Centerpiece: Architectural Tower Hologram + Rotating Hex Radar */
    .dev-auth-loader__holo {
        position: relative;
        width: 112px;
        height: 112px;
        margin: 0 auto 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dev-auth-loader__hex-ring {
        position: absolute;
        inset: 2px;
        border-radius: 22px;
        border: 1.5px dashed rgba(99, 102, 241, 0.55);
        transform: rotate(45deg);
        animation: devHexSpin 5.5s linear infinite;
    }

    .dev-auth-loader__hex-ring--alt {
        position: absolute;
        inset: 10px;
        border-radius: 18px;
        border: 1.5px solid rgba(16, 185, 129, 0.4);
        animation: devHexSpinReverse 4.2s linear infinite;
    }

    .dev-auth-loader__core {
        position: relative;
        width: 68px;
        height: 68px;
        border-radius: 18px;
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.96), rgba(15, 23, 42, 0.98));
        border: 1px solid rgba(148, 163, 184, 0.25);
        box-shadow:
            0 12px 30px rgba(79, 70, 229, 0.35),
            inset 0 1px 0 rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 4px;
        padding: 14px 12px;
        overflow: hidden;
    }

    /* Animated Blueprint Tower Bars inside core */
    .dev-auth-loader__tower {
        width: 9px;
        border-radius: 3px 3px 1px 1px;
        background: linear-gradient(180deg, #34d399 0%, #6366f1 100%);
        box-shadow: 0 0 10px rgba(52, 211, 153, 0.45);
        transform-origin: bottom;
    }
    .dev-auth-loader__tower--1 { height: 22px; animation: devTowerPulse 1.1s ease-in-out infinite 0s; opacity: 0.82; }
    .dev-auth-loader__tower--2 { height: 36px; animation: devTowerPulse 1.1s ease-in-out infinite 0.18s; background: linear-gradient(180deg, #a5b4fc 0%, #4f46e5 100%); }
    .dev-auth-loader__tower--3 { height: 28px; animation: devTowerPulse 1.1s ease-in-out infinite 0.36s; }

    /* Horizontal Holographic Laser Scanner */
    .dev-auth-loader__laser {
        position: absolute;
        left: 4px;
        right: 4px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #34d399, #a5f3fc, transparent);
        box-shadow: 0 0 12px 2px rgba(52, 211, 153, 0.75);
        animation: devLaserSweep 1.35s ease-in-out infinite;
    }

    /* Eyebrow Pill */
    .dev-auth-loader__badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.28rem 0.72rem;
        border-radius: 9999px;
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(52, 211, 153, 0.32);
        color: #6ee7b7;
        font-family: 'Fira Code', monospace;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.11em;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
    }

    .dev-auth-loader__dot {
        width: 7px;
        height: 7px;
        border-radius: 9999px;
        background: #34d399;
        box-shadow: 0 0 10px #10b981;
        animation: devDotPing 1.1s ease-in-out infinite;
    }

    .dev-auth-loader__title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.12rem;
        font-weight: 800;
        color: #f8fafc;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        margin: 0 0 0.38rem;
    }

    .dev-auth-loader__subtitle {
        font-family: 'Inter', sans-serif;
        font-size: 0.76rem;
        line-height: 1.48;
        color: #94a3b8;
        margin: 0 0 1.15rem;
        min-height: 2.2em;
    }

    /* Security Telemetry Track */
    .dev-auth-loader__track {
        position: relative;
        width: 100%;
        height: 5px;
        border-radius: 9999px;
        background: rgba(30, 41, 59, 0.95);
        border: 1px solid rgba(148, 163, 184, 0.14);
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .dev-auth-loader__bar {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 42%;
        border-radius: 9999px;
        background: linear-gradient(90deg, #6366f1 0%, #22d3ee 55%, #10b981 100%);
        box-shadow: 0 0 14px rgba(34, 211, 238, 0.65);
        animation: devBarSweep 1.15s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    /* 3-Stage Command Pipeline */
    .dev-auth-loader__stages {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.45rem;
    }

    .dev-auth-loader__stage {
        padding: 0.42rem 0.35rem;
        border-radius: 10px;
        background: rgba(15, 23, 42, 0.72);
        border: 1px solid rgba(71, 85, 105, 0.38);
        font-family: 'Fira Code', monospace;
        font-size: 8.5px;
        font-weight: 600;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.3rem;
        transition: all 0.25s ease;
    }

    .dev-auth-loader__stage.is-active {
        color: #e2e8f0;
        background: rgba(99, 102, 241, 0.18);
        border-color: rgba(129, 140, 248, 0.55);
        box-shadow: 0 0 14px rgba(99, 102, 241, 0.22);
    }

    .dev-auth-loader__stage.is-done {
        color: #6ee7b7;
        background: rgba(16, 185, 129, 0.14);
        border-color: rgba(52, 211, 153, 0.45);
    }

    @keyframes devLoaderFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes devCardIn {
        from { opacity: 0; transform: scale(0.95) translateY(6px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    @keyframes devGridSlide {
        from { background-position: 0 0; }
        to { background-position: 44px 44px; }
    }
    @keyframes devAuraPulse {
        0%, 100% { transform: scale(1); opacity: 0.34; }
        50% { transform: scale(1.1); opacity: 0.52; }
    }
    @keyframes devHexSpin {
        0% { transform: rotate(45deg); }
        100% { transform: rotate(405deg); }
    }
    @keyframes devHexSpinReverse {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(-360deg); }
    }
    @keyframes devTowerPulse {
        0%, 100% { transform: scaleY(0.72); opacity: 0.78; }
        50% { transform: scaleY(1.06); opacity: 1; }
    }
    @keyframes devLaserSweep {
        0%, 100% { top: 10px; opacity: 0.4; }
        50% { top: 56px; opacity: 1; }
    }
    @keyframes devDotPing {
        0%, 100% { transform: scale(0.9); opacity: 0.75; }
        50% { transform: scale(1.25); opacity: 1; }
    }
    @keyframes devBarSweep {
        0% { left: -45%; }
        100% { left: 105%; }
    }
</style>

<div id="themeLoader" class="dev-auth-loader notranslate" translate="no" hidden aria-live="polite" role="status">
    <div class="dev-auth-loader__grid" aria-hidden="true"></div>
    <div class="dev-auth-loader__aura dev-auth-loader__aura--indigo" aria-hidden="true"></div>
    <div class="dev-auth-loader__aura dev-auth-loader__aura--emerald" aria-hidden="true"></div>

    <div class="dev-auth-loader__card">
        <span class="dev-auth-loader__bracket dev-auth-loader__bracket--tl" aria-hidden="true"></span>
        <span class="dev-auth-loader__bracket dev-auth-loader__bracket--tr" aria-hidden="true"></span>
        <span class="dev-auth-loader__bracket dev-auth-loader__bracket--bl" aria-hidden="true"></span>
        <span class="dev-auth-loader__bracket dev-auth-loader__bracket--br" aria-hidden="true"></span>

        <div class="dev-auth-loader__holo" aria-hidden="true">
            <div class="dev-auth-loader__hex-ring"></div>
            <div class="dev-auth-loader__hex-ring--alt"></div>
            <div class="dev-auth-loader__core">
                <span class="dev-auth-loader__tower dev-auth-loader__tower--1"></span>
                <span class="dev-auth-loader__tower dev-auth-loader__tower--2"></span>
                <span class="dev-auth-loader__tower dev-auth-loader__tower--3"></span>
                <span class="dev-auth-loader__laser"></span>
            </div>
        </div>

        <div class="dev-auth-loader__badge">
            <span class="dev-auth-loader__dot"></span>
            <span>EWS Developer Portal • Haryana</span>
        </div>

        <h4 class="dev-auth-loader__title" id="loaderTitle">
            {{ $defaultTitle ?? 'Authorizing Developer Gateway' }}
        </h4>
        <p class="dev-auth-loader__subtitle" id="loaderSubtitle">
            {{ $defaultSubtitle ?? 'Establishing 256-bit encrypted builder registry session...' }}
        </p>

        <div class="dev-auth-loader__track" aria-hidden="true">
            <div class="dev-auth-loader__bar"></div>
        </div>

        <div class="dev-auth-loader__stages" aria-hidden="true">
            <div class="dev-auth-loader__stage is-done" data-dev-stage="0">
                <i class="bi bi-lock-fill"></i>
                <span>Mobile Auth</span>
            </div>
            <div class="dev-auth-loader__stage is-active" data-dev-stage="1">
                <i class="bi bi-buildings"></i>
                <span>Registry</span>
            </div>
            <div class="dev-auth-loader__stage" data-dev-stage="2">
                <i class="bi bi-speedometer2"></i>
                <span>Console</span>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        let stageInterval = null;

        window.showThemeLoader = function (subtitleText = null, titleText = null) {
            const loader = document.getElementById('themeLoader');
            if (!loader) return;

            if (titleText) {
                const titleEl = document.getElementById('loaderTitle');
                if (titleEl) titleEl.textContent = titleText;
            }
            if (subtitleText) {
                const subEl = document.getElementById('loaderSubtitle');
                if (subEl) subEl.textContent = subtitleText;
            }

            loader.hidden = false;

            const stages = loader.querySelectorAll('[data-dev-stage]');
            let step = 1;
            const paintStages = (current) => {
                stages.forEach((el, idx) => {
                    el.classList.remove('is-done', 'is-active');
                    if (idx < current) el.classList.add('is-done');
                    else if (idx === current) el.classList.add('is-active');
                });
            };

            paintStages(step);
            if (stageInterval) clearInterval(stageInterval);
            stageInterval = setInterval(() => {
                step = step >= 2 ? 2 : step + 1;
                paintStages(step);
            }, 650);
        };

        window.hideThemeLoader = function () {
            const loader = document.getElementById('themeLoader');
            if (loader) loader.hidden = true;
            if (stageInterval) {
                clearInterval(stageInterval);
                stageInterval = null;
            }
        };

        window.addEventListener('pageshow', window.hideThemeLoader);
    })();
</script>
