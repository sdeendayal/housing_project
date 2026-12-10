<style>
    .stp-auth-loader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.25rem;
        background:
            radial-gradient(circle at 20% 20%, rgba(30, 64, 175, 0.28), transparent 46%),
            radial-gradient(circle at 82% 80%, rgba(217, 119, 6, 0.20), transparent 46%),
            radial-gradient(circle at 50% 50%, rgba(14, 165, 233, 0.14), transparent 58%),
            rgba(7, 14, 30, 0.84);
        backdrop-filter: blur(12px) saturate(155%);
        -webkit-backdrop-filter: blur(12px) saturate(155%);
        overflow: hidden;
        animation: stpLoaderFadeIn 0.14s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .stp-auth-loader[hidden] {
        display: none !important;
    }

    .stp-auth-loader__blueprint {
        position: absolute;
        inset: -42px;
        background-image:
            linear-gradient(rgba(147, 197, 253, 0.065) 1px, transparent 1px),
            linear-gradient(90deg, rgba(147, 197, 253, 0.065) 1px, transparent 1px);
        background-size: 36px 36px;
        mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.92) 18%, transparent 78%);
        -webkit-mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.92) 18%, transparent 78%);
        animation: stpGridDrift 9s linear infinite;
        pointer-events: none;
    }

    .stp-auth-loader__glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(50px);
        opacity: 0.42;
        pointer-events: none;
        animation: stpGlowBreath 3.2s ease-in-out infinite;
    }

    .stp-auth-loader__glow--sapphire {
        width: 340px;
        height: 340px;
        background: #1d4ed8;
        top: 10%;
        left: 14%;
    }

    .stp-auth-loader__glow--gold {
        width: 300px;
        height: 300px;
        background: #d97706;
        bottom: 10%;
        right: 14%;
        animation-delay: -1.6s;
    }

    .stp-auth-loader__card {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 405px;
        padding: 2rem 1.8rem 1.55rem;
        border-radius: 26px;
        text-align: center;
        background: linear-gradient(155deg, rgba(255, 255, 255, 0.14) 0%, rgba(11, 23, 46, 0.82) 100%);
        border: 1px solid rgba(147, 197, 253, 0.24);
        box-shadow:
            0 28px 75px rgba(2, 6, 23, 0.72),
            0 0 0 1px rgba(59, 130, 246, 0.18),
            inset 0 1px 0 rgba(255, 255, 255, 0.28);
        overflow: hidden;
        animation: stpCardIn 0.18s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .stp-auth-loader__card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3.5px;
        background: linear-gradient(90deg, #38bdf8 0%, #2563eb 50%, #f59e0b 100%);
    }

    .stp-auth-loader__orbit {
        position: relative;
        width: 114px;
        height: 114px;
        margin: 0 auto 1.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stp-auth-loader__ring {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .stp-auth-loader__ring--outer {
        inset: 0;
        padding: 2.5px;
        background: conic-gradient(from 0deg, #60a5fa, #38bdf8, #fbbf24, transparent 70%);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        animation: stpSpin 0.78s linear infinite;
    }

    .stp-auth-loader__ring--inner {
        inset: 10px;
        border: 2px dashed rgba(191, 219, 254, 0.28);
        border-top-color: #fbbf24;
        border-bottom-color: #38bdf8;
        animation: stpSpinReverse 1.45s linear infinite;
    }

    .stp-auth-loader__ring--halo {
        inset: 18px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.30) 0%, transparent 72%);
        animation: stpPulse 1.3s ease-in-out infinite;
    }

    .stp-auth-loader__emblem {
        position: relative;
        z-index: 2;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #ffffff 0%, #eff6ff 100%);
        padding: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow:
            0 10px 26px rgba(2, 6, 23, 0.52),
            0 0 0 3px rgba(96, 165, 250, 0.28);
        animation: stpFloat 1.6s ease-in-out infinite;
    }

    .stp-auth-loader__emblem::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, transparent 30%, rgba(255, 255, 255, 0.65) 50%, transparent 70%);
        transform: translateX(-130%);
        animation: stpSheen 1.6s ease-in-out infinite;
    }

    .stp-auth-loader__emblem img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        position: relative;
        z-index: 1;
    }

    .stp-auth-loader__badge {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        padding: 0.24rem 0.78rem;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #dbeafe;
        background: rgba(37, 99, 235, 0.24);
        border: 1px solid rgba(96, 165, 250, 0.38);
        margin-bottom: 0.68rem;
    }

    .stp-auth-loader__live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #fbbf24;
        box-shadow: 0 0 10px #fbbf24;
        animation: stpPulse 1.3s ease-in-out infinite;
    }

    .stp-auth-loader__title {
        margin: 0 0 0.32rem;
        font-size: 1.1rem;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.01em;
    }

    .stp-auth-loader__sub {
        margin: 0 0 0.95rem;
        font-size: 0.8rem;
        color: rgba(219, 234, 254, 0.86);
        line-height: 1.45;
        min-height: 1.2em;
    }

    .stp-auth-loader__steps {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        flex-wrap: wrap;
        margin-bottom: 0.9rem;
    }

    .stp-auth-loader__step {
        font-size: 0.66rem;
        font-weight: 600;
        color: rgba(226, 232, 240, 0.72);
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.11);
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        animation: stpStepGlow 1.5s ease-in-out infinite;
    }

    .stp-auth-loader__step:nth-child(2) { animation-delay: 0.5s; }
    .stp-auth-loader__step:nth-child(3) { animation-delay: 1.0s; }

    .stp-auth-loader__track {
        position: relative;
        width: 100%;
        height: 5px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        overflow: hidden;
        margin-bottom: 0.75rem;
    }

    .stp-auth-loader__bar {
        position: absolute;
        top: 0;
        left: -48%;
        width: 48%;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, transparent 0%, #38bdf8 35%, #60a5fa 68%, #fbbf24 100%);
        box-shadow: 0 0 14px rgba(56, 189, 248, 0.85);
        animation: stpProgress 0.85s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    .stp-auth-loader__foot {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.42rem;
        font-size: 0.71rem;
        color: rgba(148, 163, 184, 0.95);
        font-weight: 500;
    }

    .stp-auth-loader__dots span {
        display: inline-block;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #93c5fd;
        margin: 0 1.5px;
        animation: stpDot 0.8s ease-in-out infinite;
    }

    .stp-auth-loader__dots span:nth-child(2) { animation-delay: 0.14s; }
    .stp-auth-loader__dots span:nth-child(3) { animation-delay: 0.28s; }

    @keyframes stpLoaderFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes stpCardIn {
        from { opacity: 0; transform: translateY(14px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes stpSpin {
        to { transform: rotate(360deg); }
    }

    @keyframes stpSpinReverse {
        to { transform: rotate(-360deg); }
    }

    @keyframes stpPulse {
        0%, 100% { transform: scale(1); opacity: 0.72; }
        50% { transform: scale(1.1); opacity: 1; }
    }

    @keyframes stpGlowBreath {
        0%, 100% { transform: scale(1); opacity: 0.38; }
        50% { transform: scale(1.1); opacity: 0.54; }
    }

    @keyframes stpFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    @keyframes stpSheen {
        0%, 60% { transform: translateX(-130%); }
        100% { transform: translateX(130%); }
    }

    @keyframes stpProgress {
        0% { left: -48%; }
        100% { left: 105%; }
    }

    @keyframes stpGridDrift {
        0% { transform: translate3d(0, 0, 0); }
        100% { transform: translate3d(36px, 36px, 0); }
    }

    @keyframes stpStepGlow {
        0%, 100% {
            color: rgba(226, 232, 240, 0.65);
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.10);
        }
        30%, 50% {
            color: #ffffff;
            background: rgba(37, 99, 235, 0.32);
            border-color: rgba(96, 165, 250, 0.62);
        }
    }

    @keyframes stpDot {
        0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
        40% { opacity: 1; transform: scale(1.25); }
    }

    @media (prefers-reduced-motion: reduce) {
        .stp-auth-loader,
        .stp-auth-loader__card,
        .stp-auth-loader__blueprint,
        .stp-auth-loader__glow,
        .stp-auth-loader__ring--outer,
        .stp-auth-loader__ring--inner,
        .stp-auth-loader__ring--halo,
        .stp-auth-loader__emblem,
        .stp-auth-loader__emblem::after,
        .stp-auth-loader__step,
        .stp-auth-loader__bar,
        .stp-auth-loader__dots span {
            animation: none !important;
        }
    }
</style>

<div id="stpAuthLoader"
     class="stp-auth-loader notranslate"
     translate="no"
     hidden
     role="dialog"
     aria-modal="true"
     aria-labelledby="stpAuthLoaderTitle"
     aria-describedby="stpAuthLoaderSub"
     aria-live="polite"
     aria-busy="true">
    <div class="stp-auth-loader__blueprint" aria-hidden="true"></div>
    <div class="stp-auth-loader__glow stp-auth-loader__glow--sapphire" aria-hidden="true"></div>
    <div class="stp-auth-loader__glow stp-auth-loader__glow--gold" aria-hidden="true"></div>

    <div class="stp-auth-loader__card">
        <div class="stp-auth-loader__orbit" aria-hidden="true">
            <div class="stp-auth-loader__ring stp-auth-loader__ring--outer"></div>
            <div class="stp-auth-loader__ring stp-auth-loader__ring--inner"></div>
            <div class="stp-auth-loader__ring stp-auth-loader__ring--halo"></div>
            <div class="stp-auth-loader__emblem">
                <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana">
            </div>
        </div>

        <div class="stp-auth-loader__badge">
            <span class="stp-auth-loader__live-dot"></span>
            <span>{{ $loaderBadge ?? 'EWS • Senior Town Planner' }}</span>
        </div>

        <h5 id="stpAuthLoaderTitle" class="stp-auth-loader__title">{{ $loaderTitle ?? 'Processing Request' }}</h5>
        <p id="stpAuthLoaderSub" class="stp-auth-loader__sub">{{ $loaderSubtitle ?? 'Securing your STP session, please wait...' }}</p>

        <div class="stp-auth-loader__steps" aria-hidden="true">
            <span class="stp-auth-loader__step">{{ $step1 ?? '1. Validating' }}</span>
            <span class="stp-auth-loader__step">{{ $step2 ?? '2. Securing' }}</span>
            <span class="stp-auth-loader__step">{{ $step3 ?? '3. Loading Portal' }}</span>
        </div>

        <div class="stp-auth-loader__track" aria-hidden="true">
            <div class="stp-auth-loader__bar"></div>
        </div>

        <div class="stp-auth-loader__foot">
            <span>Housing For All Haryana &bull; Do not refresh</span>
            <span class="stp-auth-loader__dots" aria-hidden="true"><span></span><span></span><span></span></span>
        </div>
    </div>
</div>

<script>
    window.stpShowLoader = function (title, subtitle) {
        var loader = document.getElementById('stpAuthLoader');
        var titleEl = document.getElementById('stpAuthLoaderTitle');
        var subEl = document.getElementById('stpAuthLoaderSub');
        if (titleEl && title) titleEl.textContent = title;
        if (subEl && subtitle) subEl.textContent = subtitle;
        if (loader) {
            loader.removeAttribute('hidden');
            document.body.style.overflow = 'hidden';
        }
    };

    window.stpHideLoader = function () {
        var loader = document.getElementById('stpAuthLoader');
        if (loader) {
            loader.setAttribute('hidden', '');
        }
        document.body.style.overflow = '';
    };

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.stpHideLoader();
            document.querySelectorAll('form button[type="submit"]').forEach(function (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
                if (btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                }
            });
        }
    });
</script>
