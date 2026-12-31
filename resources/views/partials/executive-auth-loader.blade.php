@php
    $execBadge = $loaderBadge ?? 'Government of Haryana';
    $execOpenTitle = $openTitle ?? 'Preparing Secure Portal';
    $execOpenSubtitle = $openSubtitle ?? 'Initializing encrypted executive console...';
    $execSubmitTitle = $submitTitle ?? 'Authenticating Credentials';
    $execSubmitSubtitle = $submitSubtitle ?? 'Verifying identity & launching your dashboard...';
    $execStep1 = $step1 ?? 'Verify';
    $execStep2 = $step2 ?? 'Encrypt';
    $execStep3 = $step3 ?? 'Authorize';
    $execAccent = $loaderAccent ?? 'royal'; // royal | emerald | sapphire
    $execShowOnLoad = $showOnLoad ?? true;
    $execMinMs = (int) ($openMinMs ?? 700);
    $execMaxMs = (int) ($openMaxMs ?? 1600);
@endphp

@once
<style>
    .exec-loader {
        --exec-c1: #38bdf8;
        --exec-c2: #6366f1;
        --exec-c3: #f59e0b;
        --exec-c4: #10b981;
        --exec-glow-1: rgba(56, 189, 248, 0.34);
        --exec-glow-2: rgba(99, 102, 241, 0.30);
        --exec-glow-3: rgba(245, 158, 11, 0.22);

        position: fixed;
        inset: 0;
        z-index: 2147483000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.25rem;
        background: #020617;
        overflow: hidden;
        opacity: 1;
        visibility: visible;
        transition: opacity 0.5s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.5s ease;
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .exec-loader[data-accent="emerald"] {
        --exec-c1: #34d399;
        --exec-c2: #06b6d4;
        --exec-c3: #fbbf24;
        --exec-glow-1: rgba(16, 185, 129, 0.36);
        --exec-glow-2: rgba(6, 182, 212, 0.28);
        --exec-glow-3: rgba(245, 158, 11, 0.20);
    }

    .exec-loader[data-accent="sapphire"] {
        --exec-c1: #60a5fa;
        --exec-c2: #0ea5e9;
        --exec-c3: #f97316;
        --exec-glow-1: rgba(14, 165, 233, 0.38);
        --exec-glow-2: rgba(37, 99, 235, 0.30);
        --exec-glow-3: rgba(249, 115, 22, 0.22);
    }

    .exec-loader[hidden] {
        display: none !important;
    }

    .exec-loader.is-leaving {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }

    .exec-loader.is-leaving .exec-loader__card {
        transform: translate3d(0, -10px, 0) scale(1.03);
        opacity: 0;
    }

    /* Seamless zero-jhatka handoff when coming from a clicked login link */
    .exec-loader.is-handoff .exec-loader__card {
        animation: none !important;
        opacity: 1 !important;
        transform: translate3d(0, 0, 0) scale(1) !important;
    }

    /* Deep volumetric aurora canvas */
    .exec-loader__aurora {
        position: absolute;
        inset: -25%;
        background:
            radial-gradient(ellipse 46% 42% at 22% 24%, var(--exec-glow-1), transparent 65%),
            radial-gradient(ellipse 48% 44% at 78% 76%, var(--exec-glow-2), transparent 65%),
            radial-gradient(ellipse 36% 32% at 54% 44%, var(--exec-glow-3), transparent 70%);
        filter: blur(36px);
        animation: execAuroraFloat 8s ease-in-out infinite alternate;
        pointer-events: none;
    }

    /* Perspective architectural blueprint grid */
    .exec-loader__grid {
        position: absolute;
        inset: -40px;
        background-image:
            linear-gradient(rgba(148, 163, 184, 0.085) 1px, transparent 1px),
            linear-gradient(90deg, rgba(148, 163, 184, 0.085) 1px, transparent 1px);
        background-size: 46px 46px;
        mask-image: radial-gradient(ellipse 62% 58% at 50% 50%, rgba(0, 0, 0, 0.95) 10%, transparent 78%);
        -webkit-mask-image: radial-gradient(ellipse 62% 58% at 50% 50%, rgba(0, 0, 0, 0.95) 10%, transparent 78%);
        animation: execGridDrift 12s linear infinite;
        pointer-events: none;
    }

    /* Diagonal ambient light sweep */
    .exec-loader__sweep {
        position: absolute;
        inset: 0;
        background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.045) 50%, transparent 65%);
        transform: translateX(-100%);
        animation: execBackdropSweep 4.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        pointer-events: none;
    }

    /* Floating champagne & ice dust */
    .exec-loader__particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .exec-loader__particles span {
        position: absolute;
        bottom: -10px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.7);
        box-shadow: 0 0 12px var(--exec-c1);
        animation: execDustRise linear infinite;
    }

    .exec-loader__particles span:nth-child(1) { left: 12%; width: 3px; height: 3px; animation-duration: 5.2s; animation-delay: 0s; }
    .exec-loader__particles span:nth-child(2) { left: 26%; width: 4px; height: 4px; animation-duration: 6.4s; animation-delay: 0.8s; box-shadow: 0 0 12px var(--exec-c3); }
    .exec-loader__particles span:nth-child(3) { left: 41%; width: 2.5px; height: 2.5px; animation-duration: 4.8s; animation-delay: 0.3s; }
    .exec-loader__particles span:nth-child(4) { left: 58%; width: 3.5px; height: 3.5px; animation-duration: 6.1s; animation-delay: 1.2s; box-shadow: 0 0 14px var(--exec-c4); }
    .exec-loader__particles span:nth-child(5) { left: 73%; width: 3px; height: 3px; animation-duration: 5.6s; animation-delay: 0.5s; }
    .exec-loader__particles span:nth-child(6) { left: 86%; width: 4px; height: 4px; animation-duration: 6.8s; animation-delay: 1.6s; box-shadow: 0 0 12px var(--exec-c3); }
    .exec-loader__particles span:nth-child(7) { left: 93%; width: 2.5px; height: 2.5px; animation-duration: 5.0s; animation-delay: 0.9s; }

    /* Luxury frosted obsidian capsule */
    .exec-loader__card {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 440px;
        padding: 2.25rem 2rem 1.8rem;
        border-radius: 30px;
        text-align: center;
        color: #ffffff;
        background:
            linear-gradient(155deg, rgba(255, 255, 255, 0.10) 0%, rgba(15, 23, 42, 0.78) 46%, rgba(2, 6, 23, 0.92) 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(26px) saturate(160%);
        -webkit-backdrop-filter: blur(26px) saturate(160%);
        box-shadow:
            0 40px 100px -20px rgba(0, 0, 0, 0.85),
            0 0 0 1px rgba(255, 255, 255, 0.06),
            inset 0 1px 0 rgba(255, 255, 255, 0.28),
            inset 0 -1px 0 rgba(255, 255, 255, 0.04);
        overflow: hidden;
        transition: transform 0.38s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.32s ease;
        animation: execCardEnter 0.32s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    /* Animated tricolor top light-rail */
    .exec-loader__top-rail {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3.5px;
        background: linear-gradient(90deg, #f97316 0% 33.3%, #ffffff 33.3% 66.6%, #16a34a 66.6% 100%);
        opacity: 0.95;
    }

    .exec-loader__top-rail::after {
        content: '';
        position: absolute;
        top: -2px;
        left: -30%;
        width: 34%;
        height: 7px;
        border-radius: 999px;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.95), transparent);
        filter: blur(2px);
        animation: execRailGlint 2.2s ease-in-out infinite;
    }

    /* Fine hairline corner marks */
    .exec-loader__corner {
        position: absolute;
        width: 16px;
        height: 16px;
        pointer-events: none;
        opacity: 0.42;
    }
    .exec-loader__corner--tl { top: 14px; left: 14px; border-top: 1.5px solid var(--exec-c1); border-left: 1.5px solid var(--exec-c1); border-top-left-radius: 6px; }
    .exec-loader__corner--tr { top: 14px; right: 14px; border-top: 1.5px solid var(--exec-c3); border-right: 1.5px solid var(--exec-c3); border-top-right-radius: 6px; }
    .exec-loader__corner--bl { bottom: 14px; left: 14px; border-bottom: 1.5px solid var(--exec-c4); border-left: 1.5px solid var(--exec-c4); border-bottom-left-radius: 6px; }
    .exec-loader__corner--br { bottom: 14px; right: 14px; border-bottom: 1.5px solid var(--exec-c1); border-right: 1.5px solid var(--exec-c1); border-bottom-right-radius: 6px; }

    /* Sovereign 3D Gyroscope Emblem Stage */
    .exec-loader__stage {
        position: relative;
        width: 142px;
        height: 142px;
        margin: 0 auto 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        perspective: 600px;
    }

    .exec-loader__pulse {
        position: absolute;
        inset: 14px;
        border-radius: 50%;
        border: 1px solid var(--exec-c1);
        opacity: 0;
        animation: execRadarPulse 2.4s cubic-bezier(0.16, 1, 0.3, 1) infinite;
    }
    .exec-loader__pulse--b {
        animation-delay: 1.2s;
        border-color: var(--exec-c3);
    }

    .exec-loader__ring {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    /* Outer razor conic gradient ring */
    .exec-loader__ring--outer {
        inset: 0;
        padding: 2.5px;
        background: conic-gradient(from 0deg, #f97316, #fbbf24, var(--exec-c1), var(--exec-c2), #10b981, transparent 78%);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        animation: execSpin 1.15s linear infinite;
        filter: drop-shadow(0 0 10px rgba(56, 189, 248, 0.45));
    }

    /* Middle orbital ring with glowing satellite */
    .exec-loader__ring--mid {
        inset: 11px;
        border: 1.5px dashed rgba(226, 232, 240, 0.25);
        border-top-color: var(--exec-c3);
        border-bottom-color: var(--exec-c1);
        animation: execSpinReverse 2.2s linear infinite;
    }

    .exec-loader__ring--mid::after {
        content: '';
        position: absolute;
        top: -4px;
        left: 50%;
        transform: translateX(-50%);
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #fef08a;
        box-shadow: 0 0 12px #fbbf24, 0 0 22px var(--exec-c1);
    }

    /* Inner 3D tilted gyroscope ring */
    .exec-loader__ring--gyro {
        inset: 22px;
        border: 1.5px solid rgba(56, 189, 248, 0.48);
        box-shadow: 0 0 18px rgba(56, 189, 248, 0.25), inset 0 0 12px rgba(245, 158, 11, 0.14);
        animation: execGyro 3.2s linear infinite;
    }

    .exec-loader__core-glow {
        position: absolute;
        inset: 28px;
        border-radius: 50%;
        background: radial-gradient(circle, var(--exec-glow-1) 0%, var(--exec-glow-3) 45%, transparent 72%);
        animation: execCoreBreath 2s ease-in-out infinite;
    }

    /* Official Emblem Medallion */
    .exec-loader__emblem {
        position: relative;
        z-index: 3;
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 25%, #ffffff 0%, #f1f5f9 70%, #e2e8f0 100%);
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow:
            0 14px 36px rgba(0, 0, 0, 0.6),
            0 0 0 3px rgba(255, 255, 255, 0.22),
            0 0 28px var(--exec-glow-1);
        animation: execEmblemFloat 2.4s ease-in-out infinite;
    }

    .exec-loader__emblem::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, transparent 28%, rgba(255, 255, 255, 0.85) 50%, transparent 72%);
        transform: translateX(-130%);
        animation: execSheen 2.4s ease-in-out infinite;
    }

    .exec-loader__emblem img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        position: relative;
        z-index: 1;
    }

    /* Executive Badge */
    .exec-loader__badge {
        display: inline-flex;
        align-items: center;
        gap: 0.48rem;
        padding: 0.28rem 0.85rem;
        border-radius: 999px;
        font-size: 0.67rem;
        font-weight: 700;
        letter-spacing: 0.11em;
        text-transform: uppercase;
        color: #f8fafc;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18);
        margin-bottom: 0.85rem;
    }

    .exec-loader__live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 10px #34d399, 0 0 18px rgba(52, 211, 153, 0.7);
        animation: execCoreBreath 1.4s ease-in-out infinite;
    }

    /* Metallic gradient title */
    .exec-loader__title {
        margin: 0 0 0.36rem;
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.25;
        background: linear-gradient(180deg, #ffffff 15%, #cbd5e1 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .exec-loader__sub {
        margin: 0 0 1.2rem;
        font-size: 0.8rem;
        color: rgba(203, 213, 225, 0.88);
        line-height: 1.45;
        min-height: 1.3em;
        transition: opacity 0.25s ease;
    }

    /* Connected 3-Node Executive Stepper */
    .exec-loader__stepper {
        position: relative;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        align-items: center;
        margin: 0 auto 1.15rem;
        padding: 0 0.25rem;
    }

    .exec-loader__stepper::before {
        content: '';
        position: absolute;
        top: 11px;
        left: 16%;
        right: 16%;
        height: 2px;
        background: rgba(255, 255, 255, 0.14);
        border-radius: 999px;
    }

    .exec-loader__step {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.36rem;
        font-size: 0.64rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: rgba(148, 163, 184, 0.8);
        transition: color 0.3s ease;
    }

    .exec-loader__step-dot {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.65rem;
        font-weight: 800;
        color: rgba(226, 232, 240, 0.72);
        background: #0f172a;
        border: 1.5px solid rgba(255, 255, 255, 0.22);
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .exec-loader__step.is-active {
        color: #ffffff;
    }

    .exec-loader__step.is-active .exec-loader__step-dot {
        color: #020617;
        background: linear-gradient(135deg, #fbbf24 0%, #38bdf8 100%);
        border-color: rgba(255, 255, 255, 0.85);
        box-shadow: 0 0 18px rgba(56, 189, 248, 0.72);
        transform: scale(1.1);
    }

    .exec-loader__step.is-done {
        color: #6ee7b7;
    }

    .exec-loader__step.is-done .exec-loader__step-dot {
        color: #022c22;
        background: #34d399;
        border-color: #6ee7b7;
        box-shadow: 0 0 12px rgba(52, 211, 153, 0.55);
    }

    /* Liquid Comet Progress Track */
    .exec-loader__track {
        position: relative;
        width: 100%;
        height: 5px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.10);
        overflow: hidden;
        margin-bottom: 0.95rem;
    }

    .exec-loader__bar {
        position: absolute;
        top: 0;
        left: -46%;
        width: 46%;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, transparent 0%, #f97316 20%, #fbbf24 42%, var(--exec-c1) 76%, #ffffff 100%);
        box-shadow: 0 0 18px var(--exec-c1), 0 0 8px #ffffff;
        animation: execComet 1.25s cubic-bezier(0.42, 0, 0.25, 1) infinite;
    }

    /* Micro footer */
    .exec-loader__foot {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.48rem;
        font-size: 0.69rem;
        font-weight: 500;
        color: rgba(148, 163, 184, 0.92);
        letter-spacing: 0.02em;
    }

    .exec-loader__shield {
        width: 13px;
        height: 13px;
        color: #34d399;
        flex-shrink: 0;
    }

    .exec-loader__wave {
        display: inline-flex;
        align-items: center;
        gap: 2.5px;
        margin-left: 2px;
    }

    .exec-loader__wave span {
        display: inline-block;
        width: 3px;
        height: 9px;
        border-radius: 999px;
        background: var(--exec-c1);
        animation: execWave 0.95s ease-in-out infinite;
    }

    .exec-loader__wave span:nth-child(2) { animation-delay: 0.14s; background: var(--exec-c3); }
    .exec-loader__wave span:nth-child(3) { animation-delay: 0.28s; background: var(--exec-c4); }

    /* Keyframes */
    @keyframes execCardEnter {
        from { opacity: 0; transform: translate3d(0, 14px, 0) scale(0.965); }
        to { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
    }
    @keyframes execAuroraFloat {
        0% { transform: translate3d(-2%, -1%, 0) scale(1); }
        100% { transform: translate3d(3%, 2%, 0) scale(1.08); }
    }
    @keyframes execGridDrift {
        0% { transform: translate3d(0, 0, 0); }
        100% { transform: translate3d(46px, 46px, 0); }
    }
    @keyframes execBackdropSweep {
        0% { transform: translateX(-110%); }
        60%, 100% { transform: translateX(110%); }
    }
    @keyframes execRailGlint {
        0% { left: -34%; }
        100% { left: 104%; }
    }
    @keyframes execDustRise {
        0% { transform: translateY(0) scale(0.7); opacity: 0; }
        18% { opacity: 0.78; }
        82% { opacity: 0.45; }
        100% { transform: translateY(-102vh) scale(1.15); opacity: 0; }
    }
    @keyframes execSpin {
        to { transform: rotate(360deg); }
    }
    @keyframes execSpinReverse {
        to { transform: rotate(-360deg); }
    }
    @keyframes execGyro {
        0% { transform: rotateX(68deg) rotateY(0deg) rotateZ(0deg); }
        50% { transform: rotateX(68deg) rotateY(18deg) rotateZ(180deg); }
        100% { transform: rotateX(68deg) rotateY(0deg) rotateZ(360deg); }
    }
    @keyframes execRadarPulse {
        0% { transform: scale(0.68); opacity: 0.65; }
        100% { transform: scale(1.42); opacity: 0; }
    }
    @keyframes execCoreBreath {
        0%, 100% { transform: scale(0.95); opacity: 0.72; }
        50% { transform: scale(1.08); opacity: 1; }
    }
    @keyframes execEmblemFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }
    @keyframes execSheen {
        0%, 55% { transform: translateX(-135%); }
        100% { transform: translateX(135%); }
    }
    @keyframes execComet {
        0% { left: -46%; }
        100% { left: 108%; }
    }
    @keyframes execWave {
        0%, 100% { transform: scaleY(0.42); opacity: 0.5; }
        50% { transform: scaleY(1.1); opacity: 1; }
    }

    @media (max-width: 480px) {
        .exec-loader__card {
            padding: 1.75rem 1.25rem 1.45rem;
            border-radius: 24px;
        }
        .exec-loader__stage {
            width: 118px;
            height: 118px;
        }
        .exec-loader__emblem {
            width: 58px;
            height: 58px;
        }
        .exec-loader__title {
            font-size: 1.08rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .exec-loader *,
        .exec-loader *::before,
        .exec-loader *::after {
            animation: none !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
@endonce

<div id="execAuthLoader"
     class="exec-loader notranslate"
     translate="no"
     data-accent="{{ $execAccent }}"
     @if(!$execShowOnLoad) hidden @endif
     role="dialog"
     aria-modal="true"
     aria-labelledby="execAuthLoaderTitle"
     aria-describedby="execAuthLoaderSub"
     aria-live="polite"
     aria-busy="true">

    <div class="exec-loader__aurora" aria-hidden="true"></div>
    <div class="exec-loader__grid" aria-hidden="true"></div>
    <div class="exec-loader__sweep" aria-hidden="true"></div>
    <div class="exec-loader__particles" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
    </div>

    <div class="exec-loader__card">
        <div class="exec-loader__top-rail" aria-hidden="true"></div>
        <span class="exec-loader__corner exec-loader__corner--tl" aria-hidden="true"></span>
        <span class="exec-loader__corner exec-loader__corner--tr" aria-hidden="true"></span>
        <span class="exec-loader__corner exec-loader__corner--bl" aria-hidden="true"></span>
        <span class="exec-loader__corner exec-loader__corner--br" aria-hidden="true"></span>

        <div class="exec-loader__stage" aria-hidden="true">
            <div class="exec-loader__pulse"></div>
            <div class="exec-loader__pulse exec-loader__pulse--b"></div>
            <div class="exec-loader__ring exec-loader__ring--outer"></div>
            <div class="exec-loader__ring exec-loader__ring--mid"></div>
            <div class="exec-loader__ring exec-loader__ring--gyro"></div>
            <div class="exec-loader__core-glow"></div>
            <div class="exec-loader__emblem">
                <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana" loading="eager" decoding="sync">
            </div>
        </div>

        <div class="exec-loader__badge">
            <span class="exec-loader__live-dot"></span>
            <span id="execAuthLoaderBadge">{{ $execBadge }}</span>
        </div>

        <h5 id="execAuthLoaderTitle" class="exec-loader__title">{{ $execOpenTitle }}</h5>
        <p id="execAuthLoaderSub" class="exec-loader__sub">{{ $execOpenSubtitle }}</p>

        <div class="exec-loader__stepper" aria-hidden="true">
            <div class="exec-loader__step is-active" data-exec-step="0">
                <span class="exec-loader__step-dot">1</span>
                <span>{{ $execStep1 }}</span>
            </div>
            <div class="exec-loader__step" data-exec-step="1">
                <span class="exec-loader__step-dot">2</span>
                <span>{{ $execStep2 }}</span>
            </div>
            <div class="exec-loader__step" data-exec-step="2">
                <span class="exec-loader__step-dot">3</span>
                <span>{{ $execStep3 }}</span>
            </div>
        </div>

        <div class="exec-loader__track" aria-hidden="true">
            <div class="exec-loader__bar"></div>
        </div>

        <div class="exec-loader__foot">
            <svg class="exec-loader__shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <path d="m9 12 2 2 4-4"></path>
            </svg>
            <span>Encrypted Haryana Portal &bull; Housing For All</span>
            <span class="exec-loader__wave" aria-hidden="true"><span></span><span></span><span></span></span>
        </div>
    </div>
</div>

<script>
    (function () {
        var loader = document.getElementById('execAuthLoader');
        if (!loader) return;

        var titleEl = document.getElementById('execAuthLoaderTitle');
        var subEl = document.getElementById('execAuthLoaderSub');
        var badgeElRef = document.getElementById('execAuthLoaderBadge');
        var steps = Array.from(loader.querySelectorAll('[data-exec-step]'));
        var stepTimer = null;
        var hideTimer = null;
        var currentStep = 0;
        var HANDOFF_KEY = 'hfa_exec_loader_handoff';

        function readHandoff() {
            try {
                var raw = sessionStorage.getItem(HANDOFF_KEY);
                sessionStorage.removeItem(HANDOFF_KEY);
                if (!raw) return null;
                var data = JSON.parse(raw);
                if (!data || !data.at) return null;
                if (Date.now() - data.at > 10000) return null;
                return data;
            } catch (_) {
                return null;
            }
        }

        function saveHandoff(title, subtitle, badge) {
            try {
                sessionStorage.setItem(HANDOFF_KEY, JSON.stringify({
                    at: Date.now(),
                    title: title || '',
                    subtitle: subtitle || '',
                    badge: badge || ''
                }));
            } catch (_) {}
        }

        function syncRingPhase(elapsedMs) {
            var ringOuter = loader.querySelector('.exec-loader__ring--outer');
            var ringMid = loader.querySelector('.exec-loader__ring--mid');
            var ringGyro = loader.querySelector('.exec-loader__ring--gyro');
            var bar = loader.querySelector('.exec-loader__bar');
            if (ringOuter) ringOuter.style.animationDelay = '-' + (elapsedMs % 1150) + 'ms';
            if (ringMid) ringMid.style.animationDelay = '-' + (elapsedMs % 2200) + 'ms';
            if (ringGyro) ringGyro.style.animationDelay = '-' + (elapsedMs % 3200) + 'ms';
            if (bar) bar.style.animationDelay = '-' + (elapsedMs % 1250) + 'ms';
        }

        function paintStep(idx) {
            steps.forEach(function (el, i) {
                el.classList.remove('is-active', 'is-done');
                var dot = el.querySelector('.exec-loader__step-dot');
                if (i < idx) {
                    el.classList.add('is-done');
                    if (dot) dot.textContent = '✓';
                } else if (i === idx) {
                    el.classList.add('is-active');
                    if (dot) dot.textContent = String(i + 1);
                } else {
                    if (dot) dot.textContent = String(i + 1);
                }
            });
        }

        function startStepCycle(intervalMs) {
            clearInterval(stepTimer);
            currentStep = 0;
            paintStep(0);
            stepTimer = setInterval(function () {
                currentStep = (currentStep + 1) % steps.length;
                if (currentStep === 0) {
                    paintStep(0);
                } else {
                    paintStep(currentStep);
                }
            }, intervalMs || 380);
        }

        function stopTimers() {
            clearInterval(stepTimer);
            clearTimeout(hideTimer);
            stepTimer = null;
            hideTimer = null;
        }

        window.execShowLoader = function (title, subtitle) {
            stopTimers();
            if (titleEl) titleEl.textContent = title || @json($execSubmitTitle);
            if (subEl) subEl.textContent = subtitle || @json($execSubmitSubtitle);
            loader.classList.remove('is-leaving');
            loader.removeAttribute('hidden');
            document.body.style.overflow = 'hidden';
            startStepCycle(520);
        };

        window.execHideLoader = function () {
            stopTimers();
            if (loader.hasAttribute('hidden')) return;
            paintStep(steps.length); // Flash all checkmarks complete
            hideTimer = setTimeout(function () {
                loader.classList.add('is-leaving');
                setTimeout(function () {
                    loader.setAttribute('hidden', '');
                    loader.classList.remove('is-leaving');
                    document.body.style.overflow = '';
                }, 480);
            }, 140);
        };

        // Graceful signature reveal when opening the login page
        @if($execShowOnLoad)
            var handoff = readHandoff();
            var startAt = Date.now();
            var minDelay = {{ $execMinMs }};
            var maxDelay = {{ $execMaxMs }};
            var finished = false;
            document.body.style.overflow = 'hidden';

            if (handoff) {
                // Seamless continuation from clicked login link — ZERO blink/restart/jhatka!
                var prevElapsed = Math.max(0, startAt - handoff.at);
                loader.classList.add('is-handoff');
                if (badgeElRef && handoff.badge) badgeElRef.textContent = handoff.badge;
                if (titleEl && handoff.title) titleEl.textContent = handoff.title;
                if (subEl && handoff.subtitle) subEl.textContent = handoff.subtitle;
                syncRingPhase(prevElapsed);
                paintStep(1);
                minDelay = Math.max(160, Math.min(480, 900 - prevElapsed));
                maxDelay = 1200;
                stepTimer = setTimeout(function () {
                    if (!finished) paintStep(2);
                }, Math.max(80, Math.floor(minDelay * 0.5)));
            } else {
                startStepCycle(Math.max(240, Math.floor(minDelay / 3)));
            }

            function dismissOnOpen() {
                if (finished) return;
                finished = true;
                var elapsed = Date.now() - startAt;
                var wait = Math.max(0, minDelay - elapsed);
                setTimeout(function () {
                    window.execHideLoader();
                }, wait);
            }

            if (document.readyState === 'complete') {
                dismissOnOpen();
            } else {
                window.addEventListener('load', dismissOnOpen, { once: true });
                setTimeout(dismissOnOpen, maxDelay);
            }
        @endif

        // Instant loader on clicking ANY login portal link (stays visible until new login page loads)
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (!link) return;
            if (link.target && link.target.toLowerCase() === '_blank') return;
            if (link.hasAttribute('download')) return;

            var rawHref = (link.getAttribute('href') || '').trim();
            if (!rawHref || rawHref.charAt(0) === '#' || rawHref.toLowerCase().indexOf('javascript:') === 0) return;

            var url;
            try {
                url = new URL(link.href, window.location.href);
            } catch (_) {
                return;
            }
            if (url.origin !== window.location.origin) return;
            if (url.pathname.toLowerCase().indexOf('login') === -1) return;
            // Ignore same-page anchor jumps
            if (url.pathname === window.location.pathname && url.hash) return;

            var rawLabel = (link.textContent || '').replace(/\s+/g, ' ').trim();
            var label = rawLabel.replace(/arrow_forward|open_in_new|login|person|badge|apartment|developer_mode|shield_person|admin_panel_settings/gi, '').trim();
            var title = label && label.length <= 42 ? 'Opening ' + label : 'Opening Login Portal';
            var subtitle = 'Connecting securely, please wait until the page loads...';
            var badgeEl = document.getElementById('execAuthLoaderBadge');
            if (badgeEl) {
                var p = url.pathname.toLowerCase();
                if (p.indexOf('mmgay/bdo') !== -1) badgeEl.textContent = 'MMGAY • BDPO Portal';
                else if (p.indexOf('mmgay/login') !== -1) badgeEl.textContent = 'MMGAY • CEO & Officer Portal';
                else if (p.indexOf('mmgav') !== -1) badgeEl.textContent = 'MMGAY • Villager Portal';
                else if (p.indexOf('mmsay-department') !== -1) badgeEl.textContent = 'MMSAY • Department Portal';
                else if (p.indexOf('mmsay-citizen') !== -1) badgeEl.textContent = 'MMSAY • Citizen Portal';
                else if (p.indexOf('ews/tcp') !== -1) badgeEl.textContent = 'EWS • TCP Official Portal';
                else if (p.indexOf('ews/department') !== -1) badgeEl.textContent = 'EWS • Department Portal';
                else if (p.indexOf('ews/developer') !== -1) badgeEl.textContent = 'EWS • Developer Portal';
                else if (p.indexOf('ews/stp') !== -1) badgeEl.textContent = 'EWS • STP Portal';
                else if (p.indexOf('ews/citizen') !== -1) badgeEl.textContent = 'EWS • Citizen Portal';
                else if (p.indexOf('dtp') !== -1) badgeEl.textContent = 'DTP • Officer Portal';
                else if (p.indexOf('physical-possession') !== -1) badgeEl.textContent = 'Site Engineer • Officer Portal';
            }

            saveHandoff(title, subtitle, badgeEl ? badgeEl.textContent : '');
            window.execShowLoader(title, subtitle);
        });

        // Back/forward cache (bfcache) safety
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                stopTimers();
                loader.setAttribute('hidden', '');
                loader.classList.remove('is-leaving');
                document.body.style.overflow = '';
            }
        });
    })();
</script>
