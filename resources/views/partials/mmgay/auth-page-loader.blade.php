<style>
    .mmgay-auth-loader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.25rem;
        background:
            radial-gradient(circle at 18% 22%, rgba(16, 185, 129, 0.25), transparent 46%),
            radial-gradient(circle at 82% 78%, rgba(6, 182, 212, 0.24), transparent 46%),
            radial-gradient(circle at 52% 48%, rgba(245, 158, 11, 0.14), transparent 58%),
            rgba(4, 17, 22, 0.84);
        backdrop-filter: blur(12px) saturate(155%);
        -webkit-backdrop-filter: blur(12px) saturate(155%);
        overflow: hidden;
        animation: mmgayLoaderFadeIn 0.14s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .mmgay-auth-loader[hidden] {
        display: none !important;
    }

    /* Animated diagonal blueprint mesh */
    .mmgay-auth-loader__mesh {
        position: absolute;
        inset: -48px;
        background-image:
            linear-gradient(rgba(52, 211, 153, 0.065) 1px, transparent 1px),
            linear-gradient(90deg, rgba(34, 211, 238, 0.065) 1px, transparent 1px);
        background-size: 38px 38px;
        mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.92) 18%, transparent 78%);
        -webkit-mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.92) 18%, transparent 78%);
        animation: mmgayMeshDrift 9s linear infinite;
        pointer-events: none;
    }

    /* Floating aurora orbs */
    .mmgay-auth-loader__aurora {
        position: absolute;
        border-radius: 50%;
        filter: blur(50px);
        opacity: 0.44;
        pointer-events: none;
        animation: mmgayAuroraBreath 3.2s ease-in-out infinite;
    }

    .mmgay-auth-loader__aurora--emerald {
        width: 360px;
        height: 360px;
        background: #059669;
        top: 10%;
        left: 14%;
    }

    .mmgay-auth-loader__aurora--cyan {
        width: 320px;
        height: 320px;
        background: #0891b2;
        bottom: 10%;
        right: 14%;
        animation-delay: -2.5s;
    }

    /* Floating light particles */
    .mmgay-auth-loader__sparks {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .mmgay-auth-loader__sparks span {
        position: absolute;
        bottom: -12px;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: rgba(167, 243, 208, 0.55);
        box-shadow: 0 0 10px rgba(52, 211, 153, 0.8);
        animation: mmgaySparkRise 3.2s linear infinite;
    }

    .mmgay-auth-loader__sparks span:nth-child(1) { left: 16%; animation-duration: 2.8s; animation-delay: 0s; }
    .mmgay-auth-loader__sparks span:nth-child(2) { left: 32%; animation-duration: 3.4s; animation-delay: 0.5s; width: 4px; height: 4px; background: rgba(165, 243, 252, 0.6); }
    .mmgay-auth-loader__sparks span:nth-child(3) { left: 52%; animation-duration: 2.6s; animation-delay: 0.3s; }
    .mmgay-auth-loader__sparks span:nth-child(4) { left: 70%; animation-duration: 3.6s; animation-delay: 0.9s; background: rgba(253, 230, 138, 0.65); }
    .mmgay-auth-loader__sparks span:nth-child(5) { left: 84%; animation-duration: 3.0s; animation-delay: 0.7s; width: 4px; height: 4px; }

    /* Frosted Glass Card */
    .mmgay-auth-loader__card {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 410px;
        padding: 2rem 1.8rem 1.55rem;
        border-radius: 26px;
        text-align: center;
        background: linear-gradient(155deg, rgba(255, 255, 255, 0.14) 0%, rgba(7, 26, 34, 0.78) 100%);
        border: 1px solid rgba(167, 243, 208, 0.24);
        box-shadow:
            0 30px 80px rgba(2, 12, 16, 0.72),
            0 0 0 1px rgba(16, 185, 129, 0.18),
            inset 0 1px 0 rgba(255, 255, 255, 0.28);
        overflow: hidden;
        animation: mmgayCardIn 0.18s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .mmgay-auth-loader__card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3.5px;
        background: linear-gradient(90deg, #10b981 0%, #22d3ee 50%, #fbbf24 100%);
    }

    /* Triple-ring Orbital Emblem */
    .mmgay-auth-loader__orbit {
        position: relative;
        width: 118px;
        height: 118px;
        margin: 0 auto 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .mmgay-auth-loader__ring {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .mmgay-auth-loader__ring--conic {
        inset: 0;
        padding: 2.5px;
        background: conic-gradient(from 0deg, #34d399, #22d3ee, #fbbf24, transparent 70%);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        animation: mmgaySpin 0.78s linear infinite;
    }

    .mmgay-auth-loader__ring--dashed {
        inset: 10px;
        border: 2px dashed rgba(167, 243, 208, 0.28);
        border-top-color: #fbbf24;
        border-bottom-color: #22d3ee;
        animation: mmgaySpinReverse 1.45s linear infinite;
    }

    .mmgay-auth-loader__ring--halo {
        inset: 18px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.30) 0%, transparent 72%);
        animation: mmgayPulse 1.3s ease-in-out infinite;
    }

    .mmgay-auth-loader__emblem {
        position: relative;
        z-index: 2;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #ffffff 0%, #ecfdf5 100%);
        padding: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow:
            0 10px 26px rgba(2, 16, 20, 0.52),
            0 0 0 3px rgba(52, 211, 153, 0.28);
        animation: mmgayFloat 1.6s ease-in-out infinite;
    }

    .mmgay-auth-loader__emblem::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, transparent 30%, rgba(255, 255, 255, 0.65) 50%, transparent 70%);
        transform: translateX(-120%);
        animation: mmgaySheen 1.6s ease-in-out infinite;
    }

    .mmgay-auth-loader__emblem img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        position: relative;
        z-index: 1;
    }

    .mmgay-auth-loader__badge {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        padding: 0.24rem 0.78rem;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #d1fae5;
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(52, 211, 153, 0.38);
        margin-bottom: 0.7rem;
    }

    .mmgay-auth-loader__live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 10px #34d399;
        animation: mmgayPulse 1.3s ease-in-out infinite;
    }

    .mmgay-auth-loader__title {
        margin: 0 0 0.32rem;
        font-size: 1.1rem;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.01em;
    }

    .mmgay-auth-loader__sub {
        margin: 0 0 0.95rem;
        font-size: 0.8rem;
        color: rgba(209, 250, 229, 0.84);
        line-height: 1.45;
        min-height: 1.2em;
    }

    /* Animated 3-step live status pills */
    .mmgay-auth-loader__steps {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        flex-wrap: wrap;
        margin-bottom: 0.9rem;
    }

    .mmgay-auth-loader__step {
        font-size: 0.66rem;
        font-weight: 600;
        color: rgba(226, 232, 240, 0.72);
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.11);
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        animation: mmgayStepGlow 1.5s ease-in-out infinite;
    }

    .mmgay-auth-loader__step:nth-child(2) { animation-delay: 0.5s; }
    .mmgay-auth-loader__step:nth-child(3) { animation-delay: 1.0s; }

    /* Dual-glow progress bar */
    .mmgay-auth-loader__track {
        position: relative;
        width: 100%;
        height: 5px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        overflow: hidden;
        margin-bottom: 0.75rem;
    }

    .mmgay-auth-loader__bar {
        position: absolute;
        top: 0;
        left: -48%;
        width: 48%;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, transparent 0%, #34d399 35%, #22d3ee 68%, #fbbf24 100%);
        box-shadow: 0 0 14px rgba(52, 211, 153, 0.85);
        animation: mmgayProgress 0.85s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    .mmgay-auth-loader__foot {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.42rem;
        font-size: 0.71rem;
        color: rgba(148, 163, 184, 0.95);
        font-weight: 500;
    }

    .mmgay-auth-loader__dots span {
        display: inline-block;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #6ee7b7;
        margin: 0 1.5px;
        animation: mmgayDot 0.8s ease-in-out infinite;
    }

    .mmgay-auth-loader__dots span:nth-child(2) { animation-delay: 0.14s; }
    .mmgay-auth-loader__dots span:nth-child(3) { animation-delay: 0.28s; }

    @keyframes mmgayLoaderFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes mmgayCardIn {
        from { opacity: 0; transform: translateY(16px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes mmgaySpin {
        to { transform: rotate(360deg); }
    }

    @keyframes mmgaySpinReverse {
        to { transform: rotate(-360deg); }
    }

    @keyframes mmgayPulse {
        0%, 100% { transform: scale(1); opacity: 0.72; }
        50% { transform: scale(1.1); opacity: 1; }
    }

    @keyframes mmgayAuroraBreath {
        0%, 100% { transform: scale(1) translateY(0); opacity: 0.40; }
        50% { transform: scale(1.12) translateY(-10px); opacity: 0.56; }
    }

    @keyframes mmgayFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    @keyframes mmgaySheen {
        0%, 60% { transform: translateX(-130%); }
        100% { transform: translateX(130%); }
    }

    @keyframes mmgayProgress {
        0% { left: -48%; }
        100% { left: 105%; }
    }

    @keyframes mmgayMeshDrift {
        0% { transform: translate3d(0, 0, 0); }
        100% { transform: translate3d(38px, 38px, 0); }
    }

    @keyframes mmgaySparkRise {
        0% { transform: translateY(0) scale(0.8); opacity: 0; }
        15% { opacity: 0.75; }
        85% { opacity: 0.5; }
        100% { transform: translateY(-100vh) scale(1.1); opacity: 0; }
    }

    @keyframes mmgayStepGlow {
        0%, 100% {
            color: rgba(226, 232, 240, 0.65);
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.10);
        }
        30%, 50% {
            color: #ecfdf5;
            background: rgba(16, 185, 129, 0.25);
            border-color: rgba(52, 211, 153, 0.55);
        }
    }

    @keyframes mmgayDot {
        0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
        40% { opacity: 1; transform: scale(1.25); }
    }

    @media (max-width: 480px) {
        .mmgay-auth-loader__card {
            padding: 1.6rem 1.2rem 1.35rem;
            border-radius: 22px;
        }
        .mmgay-auth-loader__orbit {
            width: 98px;
            height: 98px;
        }
        .mmgay-auth-loader__emblem {
            width: 50px;
            height: 50px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .mmgay-auth-loader,
        .mmgay-auth-loader__card,
        .mmgay-auth-loader__mesh,
        .mmgay-auth-loader__aurora,
        .mmgay-auth-loader__sparks span,
        .mmgay-auth-loader__ring--conic,
        .mmgay-auth-loader__ring--dashed,
        .mmgay-auth-loader__ring--halo,
        .mmgay-auth-loader__emblem,
        .mmgay-auth-loader__emblem::after,
        .mmgay-auth-loader__step,
        .mmgay-auth-loader__bar,
        .mmgay-auth-loader__dots span {
            animation: none !important;
        }
    }
</style>

<div id="mmgayAuthLoader"
     class="mmgay-auth-loader notranslate"
     translate="no"
     hidden
     role="dialog"
     aria-modal="true"
     aria-labelledby="mmgayAuthLoaderTitle"
     aria-describedby="mmgayAuthLoaderSub"
     aria-live="polite"
     aria-busy="true">
    <div class="mmgay-auth-loader__mesh" aria-hidden="true"></div>
    <div class="mmgay-auth-loader__aurora mmgay-auth-loader__aurora--emerald" aria-hidden="true"></div>
    <div class="mmgay-auth-loader__aurora mmgay-auth-loader__aurora--cyan" aria-hidden="true"></div>
    <div class="mmgay-auth-loader__sparks" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span>
    </div>

    <div class="mmgay-auth-loader__card">
        <div class="mmgay-auth-loader__orbit" aria-hidden="true">
            <div class="mmgay-auth-loader__ring mmgay-auth-loader__ring--conic"></div>
            <div class="mmgay-auth-loader__ring mmgay-auth-loader__ring--dashed"></div>
            <div class="mmgay-auth-loader__ring mmgay-auth-loader__ring--halo"></div>
            <div class="mmgay-auth-loader__emblem">
                <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana">
            </div>
        </div>

        <div class="mmgay-auth-loader__badge">
            <span class="mmgay-auth-loader__live-dot"></span>
            <span>{{ $loaderBadge ?? 'MMGAY • Gramin Awas Haryana' }}</span>
        </div>

        <h5 id="mmgayAuthLoaderTitle" class="mmgay-auth-loader__title">{{ $loaderTitle ?? 'Authenticating Session' }}</h5>
        <p id="mmgayAuthLoaderSub" class="mmgay-auth-loader__sub">{{ $loaderSubtitle ?? 'Securing your connection, please wait a moment...' }}</p>

        <div class="mmgay-auth-loader__steps" aria-hidden="true">
            <span class="mmgay-auth-loader__step">{{ $step1 ?? '1. Validating' }}</span>
            <span class="mmgay-auth-loader__step">{{ $step2 ?? '2. Securing' }}</span>
            <span class="mmgay-auth-loader__step">{{ $step3 ?? '3. Redirecting' }}</span>
        </div>

        <div class="mmgay-auth-loader__track" aria-hidden="true">
            <div class="mmgay-auth-loader__bar"></div>
        </div>

        <div class="mmgay-auth-loader__foot">
            <span>Encrypted Haryana Portal &bull; Do not refresh</span>
            <span class="mmgay-auth-loader__dots" aria-hidden="true"><span></span><span></span><span></span></span>
        </div>
    </div>
</div>

<script>
    window.mmgayShowLoader = function (title, subtitle) {
        var loader = document.getElementById('mmgayAuthLoader');
        var titleEl = document.getElementById('mmgayAuthLoaderTitle');
        var subEl = document.getElementById('mmgayAuthLoaderSub');
        if (titleEl && title) titleEl.textContent = title;
        if (subEl && subtitle) subEl.textContent = subtitle;
        if (loader) {
            loader.removeAttribute('hidden');
            document.body.style.overflow = 'hidden';
        }
    };

    window.mmgayHideLoader = function () {
        var loader = document.getElementById('mmgayAuthLoader');
        if (loader) {
            loader.setAttribute('hidden', '');
        }
        document.body.style.overflow = '';
    };

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.mmgayHideLoader();
            document.querySelectorAll('.cl-btn.is-loading, .cl-btn-resend.is-loading').forEach(function (el) {
                el.classList.remove('is-loading');
                el.disabled = false;
            });
        }
    });
</script>
