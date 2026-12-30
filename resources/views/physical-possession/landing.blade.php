@extends('physical-possession.layouts.app')

@section('title', 'Physical Possession Management System | Housing For All, Haryana')

@section('content')
<div class="pp-landing">
    {{-- Compact Sticky Navbar with Inline Language Switcher --}}
    <header class="pp-navbar">
        <div class="container d-flex align-items-center justify-content-between gap-2 flex-wrap">
            <a href="{{ route('pp.landing') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana" class="pp-brand-logo">
                <div>
                    <div class="pp-brand-title">Housing For All, Haryana</div>
                    <div class="pp-brand-sub">Physical Possession Portal</div>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2 ms-auto">
                <a href="{{ route('pp.department.login') }}" class="btn btn-sm pp-nav-ghost d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-shield-lock"></i> Officer Login
                </a>
                <a href="{{ route('citizen.login') }}" class="btn btn-sm pp-nav-cta d-inline-flex align-items-center gap-1">
                    <i class="bi bi-box-arrow-in-right"></i> Citizen Login
                </a>
                <div class="pp-lang-pill notranslate" translate="no">
                    <div id="google_translate_element"></div>
                </div>
            </div>
        </div>
    </header>

    {{-- Compact Hero Section --}}
    <section class="pp-hero-v2">
        <div class="pp-grid-overlay"></div>
        <div class="pp-glow pp-glow-1"></div>
        <div class="pp-glow pp-glow-2"></div>

        <div class="container position-relative">
            <div class="row align-items-center g-3 g-lg-4">
                {{-- Left: Headline, Real Notice & CTAs --}}
                <div class="col-lg-6 text-white text-center text-lg-start">
                    <div class="pp-eyebrow mb-2">
                        <span class="pp-live-dot"></span>
                        Housing For All, Haryana &middot; MMSAY
                    </div>

                    <h1 class="pp-hero-title mb-2">
                        Physical Possession <span class="pp-text-accent">Management System</span>
                    </h1>

                    <p class="pp-hero-lead mb-3 mx-auto mx-lg-0">
                        Manage visit slot scheduling, citizen confirmation, on-site verification, and possession certificate downloads for eligible MMSAY allottees.
                    </p>

                    <div class="pp-notice-bar mb-3 mx-auto mx-lg-0">
                        <i class="bi bi-info-circle-fill text-warning flex-shrink-0"></i>
                        <span><strong>Note:</strong> Direct citizen application is disabled. Possession visit is initiated &amp; scheduled by the Department Officer / Site Engineer.</span>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                        <a href="{{ route('citizen.login') }}" class="btn pp-cta-primary">
                            <i class="bi bi-person-fill"></i>
                            <span>Citizen Login</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('pp.department.login') }}" class="btn pp-cta-secondary">
                            <i class="bi bi-shield-lock-fill"></i>
                            <span>Department Officer Login</span>
                        </a>
                    </div>
                </div>

                {{-- Right: Compact 2x2 Real Features Grid --}}
                <div class="col-lg-6">
                    <div class="pp-glass-card">
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom border-white border-opacity-10">
                            <div class="d-flex align-items-center gap-2">
                                <span class="pp-card-badge"><i class="bi bi-patch-check-fill"></i></span>
                                <div>
                                    <div class="pp-mini-label">WHAT THIS PORTAL DOES</div>
                                    <h2 class="pp-card-heading mb-0">Actual Process Features</h2>
                                </div>
                            </div>
                            <span class="pp-online-chip">MMSAY</span>
                        </div>

                        <div class="row g-2">
                            @foreach([
                                ['icon' => 'bi-phone-fill', 'bg' => 'rgba(56,189,248,0.2)', 'color' => '#38bdf8', 'title' => 'OTP-Based Login', 'desc' => 'Registered mobile OTP login for Citizens & Officers'],
                                ['icon' => 'bi-calendar2-check-fill', 'bg' => 'rgba(251,191,36,0.2)', 'color' => '#fbbf24', 'title' => 'Visit Slot Selection', 'desc' => 'Officer assigns dates; citizen confirms preferred slot'],
                                ['icon' => 'bi-geo-alt-fill', 'bg' => 'rgba(52,211,153,0.2)', 'color' => '#34d399', 'title' => 'Site Verification', 'desc' => 'Plot photo, GPS & site engineer file upload by officer'],
                                ['icon' => 'bi-file-earmark-check-fill', 'bg' => 'rgba(129,140,248,0.25)', 'color' => '#a5b4fc', 'title' => 'Certificate & Performa', 'desc' => 'Download visit performa, slip & verified certificate'],
                            ] as $feat)
                            <div class="col-6">
                                <div class="pp-feature-box h-100">
                                    <div class="pp-feature-icon mb-2" style="background:{{ $feat['bg'] }};color:{{ $feat['color'] }};">
                                        <i class="bi {{ $feat['icon'] }}"></i>
                                    </div>
                                    <div class="pp-feature-title">{{ $feat['title'] }}</div>
                                    <div class="pp-feature-desc">{{ $feat['desc'] }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Compact How It Works Section --}}
    <section class="pp-steps-section">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold text-dark mb-0">
                        <span class="pp-section-tag me-2">Workflow</span>How It Works
                    </h2>
                </div>
                <span class="text-muted" style="font-size:0.78rem;">Complete your application in 4 simple steps</span>
            </div>

            <div class="row g-2 g-md-3">
                @foreach([
                    ['icon' => 'bi-calendar2-week-fill', 'color' => '#2563eb', 'bg' => '#eff6ff', 'title' => 'Officer Schedules Visit', 'desc' => 'Eligible allottees are checked and visit slots are assigned by officer.'],
                    ['icon' => 'bi-phone-vibrate-fill', 'color' => '#7c3aed', 'bg' => '#f5f3ff', 'title' => 'Citizen Confirms Slot', 'desc' => 'Allottee logs in via OTP, selects a visit slot & submits details.'],
                    ['icon' => 'bi-camera-fill', 'color' => '#0891b2', 'bg' => '#ecfeff', 'title' => 'Site Verification', 'desc' => 'Officer uploads plot photo, GPS location & verification report.'],
                    ['icon' => 'bi-patch-check-fill', 'color' => '#059669', 'bg' => '#ecfdf5', 'title' => 'Certificate Download', 'desc' => 'After approval, download the possession certificate online.'],
                ] as $i => $step)
                <div class="col-6 col-lg-3">
                    <div class="pp-step-card h-100">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="pp-step-icon" style="background:{{ $step['bg'] }};color:{{ $step['color'] }};">
                                <i class="bi {{ $step['icon'] }}"></i>
                            </div>
                            <span class="pp-step-num">0{{ $i + 1 }}</span>
                        </div>
                        <h3 class="pp-step-title mb-1">{{ $step['title'] }}</h3>
                        <p class="pp-step-desc mb-0">{{ $step['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Compact Bottom Action Bar --}}
            <div class="pp-bottom-cta mt-3">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                    <div class="text-center text-md-start">
                        <span class="fw-bold text-white" style="font-size:0.9rem;">Check status or verify your visit slot</span>
                        <span class="text-white-50 ms-md-2 d-block d-md-inline" style="font-size:0.78rem;">Sign in with your registered mobile number (OTP) — DTP officers can use the officer portal.</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-center shrink-0">
                        <a href="{{ route('citizen.login') }}" class="btn btn-sm pp-bottom-btn">
                            <i class="bi bi-person-fill me-1"></i> Citizen Login
                        </a>
                        <a href="{{ route('pp.department.login') }}" class="btn btn-sm pp-bottom-btn-outline">
                            <i class="bi bi-shield-lock me-1"></i> Officer Login
                        </a>
                        <a href="{{ route('pp.dtp.login') }}" class="btn btn-sm pp-bottom-btn-outline">
                            <i class="bi bi-person-badge me-1"></i> DTP Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Slim Footer --}}
    <footer class="pp-footer">
        <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-1 text-muted" style="font-size:0.75rem;">
            <p class="mb-0">&copy; {{ date('Y') }} Physical Possession Management System &middot; Housing For All, Haryana</p>
            <p class="mb-0"><i class="bi bi-shield-check text-success me-1"></i>Secure Government Digital Service</p>
        </div>
    </footer>
</div>
@endsection

@push('styles')
<style>
.pp-landing {
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    background: #f8fafc;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Navbar */
.pp-navbar {
    background: rgba(15, 23, 42, 0.96);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding: 0.55rem 0;
    position: sticky;
    top: 0;
    z-index: 1020;
}
.pp-brand-logo {
    width: 34px;
    height: 34px;
    object-fit: contain;
    background: #fff;
    border-radius: 50%;
    padding: 2px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
}
.pp-brand-title {
    color: #fff;
    font-weight: 700;
    font-size: 0.86rem;
    line-height: 1.15;
}
.pp-brand-sub {
    color: rgba(255, 255, 255, 0.65);
    font-size: 0.68rem;
    line-height: 1.15;
}
.pp-nav-ghost {
    color: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 8px;
    padding: 0.34rem 0.72rem;
    font-size: 0.76rem;
    font-weight: 600;
    white-space: nowrap;
}
.pp-nav-ghost:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
}
.pp-nav-cta {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0.36rem 0.8rem;
    font-size: 0.76rem;
    font-weight: 700;
    white-space: nowrap;
}
.pp-nav-cta:hover {
    color: #fff;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
}
.pp-lang-pill {
    display: inline-flex;
    align-items: center;
    background: #fff;
    border-radius: 8px;
    padding: 2px 6px;
    min-height: 30px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}
.pp-lang-pill #google_translate_element,
.pp-lang-pill .goog-te-gadget {
    margin: 0 !important;
    line-height: 1 !important;
}
.pp-lang-pill select,
.pp-lang-pill .goog-te-combo {
    margin: 0 !important;
    border: none !important;
    background: transparent !important;
    font-size: 0.75rem !important;
    font-weight: 600 !important;
    color: #0f172a !important;
    padding: 2px 4px !important;
    outline: none !important;
    cursor: pointer;
}

/* Compact Hero */
.pp-hero-v2 {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1d4ed8 100%);
    padding: 2rem 0 2.15rem;
}
.pp-grid-overlay {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 24px 24px;
    pointer-events: none;
}
.pp-glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(70px);
    opacity: 0.3;
    pointer-events: none;
}
.pp-glow-1 { width: 260px; height: 260px; background: #38bdf8; top: -110px; left: -60px; }
.pp-glow-2 { width: 280px; height: 280px; background: #f59e0b; bottom: -140px; right: -80px; opacity: 0.2; }

.pp-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #fde68a;
    padding: 0.24rem 0.75rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 600;
}
.pp-live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #4ade80;
    box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.25);
}
.pp-hero-title {
    font-size: clamp(1.65rem, 3.1vw, 2.3rem);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.02em;
}
.pp-text-accent {
    background: linear-gradient(90deg, #fde047, #f59e0b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.pp-hero-lead {
    color: rgba(226, 232, 240, 0.92);
    font-size: 0.88rem;
    line-height: 1.5;
    max-width: 510px;
}
.pp-notice-bar {
    display: flex;
    align-items: center;
    gap: 9px;
    text-align: left;
    max-width: 510px;
    padding: 0.5rem 0.8rem;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-left: 3px solid #f59e0b;
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.9);
}
.pp-cta-primary {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(135deg, #f59e0b, #ea580c);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 0.6rem 1.15rem;
    font-weight: 700;
    font-size: 0.85rem;
    box-shadow: 0 8px 20px rgba(234, 88, 12, 0.35);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.pp-cta-primary:hover {
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 12px 24px rgba(234, 88, 12, 0.45);
}
.pp-cta-secondary {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.32);
    border-radius: 10px;
    padding: 0.6rem 1.1rem;
    font-weight: 600;
    font-size: 0.85rem;
    backdrop-filter: blur(8px);
    transition: all 0.2s ease;
}
.pp-cta-secondary:hover {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
    transform: translateY(-1px);
}

/* Compact 2x2 Glass Card */
.pp-glass-card {
    background: rgba(15, 23, 42, 0.44);
    border: 1px solid rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(16px);
    border-radius: 16px;
    padding: 1rem 1.1rem;
    box-shadow: 0 18px 42px rgba(0, 0, 0, 0.25);
}
.pp-card-badge {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: linear-gradient(135deg, #38bdf8, #2563eb);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    flex-shrink: 0;
}
.pp-mini-label {
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: #93c5fd;
    line-height: 1.1;
}
.pp-card-heading {
    color: #fff;
    font-weight: 700;
    font-size: 0.86rem;
    line-height: 1.2;
}
.pp-online-chip {
    background: rgba(74, 222, 128, 0.16);
    border: 1px solid rgba(74, 222, 128, 0.35);
    color: #86efac;
    border-radius: 999px;
    padding: 0.18rem 0.58rem;
    font-size: 0.65rem;
    font-weight: 700;
    white-space: nowrap;
}
.pp-feature-box {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 11px;
    padding: 0.68rem 0.72rem;
    transition: background 0.2s ease, border-color 0.2s ease;
}
.pp-feature-box:hover {
    background: rgba(255, 255, 255, 0.11);
    border-color: rgba(255, 255, 255, 0.22);
}
.pp-feature-icon {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
}
.pp-feature-title {
    color: #fff;
    font-weight: 700;
    font-size: 0.79rem;
    line-height: 1.25;
}
.pp-feature-desc {
    color: rgba(226, 232, 240, 0.74);
    font-size: 0.69rem;
    line-height: 1.3;
    margin-top: 2px;
}

/* Compact Steps Section */
.pp-steps-section {
    background: #f8fafc;
    padding: 1.5rem 0 1.4rem;
    flex: 1;
}
.pp-section-tag {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 999px;
    padding: 0.16rem 0.58rem;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    vertical-align: middle;
}
.pp-step-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 0.9rem 0.95rem;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}
.pp-step-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(30, 58, 138, 0.08);
    border-color: #cbd5e1;
}
.pp-step-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.05rem;
}
.pp-step-num {
    font-size: 1.15rem;
    font-weight: 800;
    color: #e2e8f0;
    line-height: 1;
}
.pp-step-title {
    font-size: 0.84rem;
    font-weight: 700;
    color: #0f172a;
}
.pp-step-desc {
    font-size: 0.72rem;
    color: #64748b;
    line-height: 1.35;
}

/* Compact Bottom Bar */
.pp-bottom-cta {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    border-radius: 14px;
    padding: 0.95rem 1.35rem;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
}
.pp-bottom-btn {
    background: #fff;
    color: #1e3a8a;
    border: none;
    border-radius: 8px;
    padding: 0.42rem 0.95rem;
    font-weight: 700;
    font-size: 0.78rem;
}
.pp-bottom-btn:hover { background: #f1f5f9; color: #1e3a8a; }
.pp-bottom-btn-outline {
    background: transparent;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 8px;
    padding: 0.42rem 0.9rem;
    font-weight: 600;
    font-size: 0.78rem;
}
.pp-bottom-btn-outline:hover { background: rgba(255, 255, 255, 0.12); color: #fff; }

/* Slim Footer */
.pp-footer {
    background: #fff;
    border-top: 1px solid #e2e8f0;
    padding: 0.7rem 0;
}

@media (max-width: 767.98px) {
    .pp-hero-v2 { padding: 1.5rem 0 1.65rem; }
    .pp-steps-section { padding: 1.25rem 0; }
    .pp-bottom-cta { padding: 0.95rem 1rem; }
}
</style>
@endpush
