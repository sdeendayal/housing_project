<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50 text-slate-800">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EWS STP Portal - OTP Verification</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        .code-font {
            font-family: 'Fira Code', monospace;
        }
        .dev-shadow {
            box-shadow: 0 25px 60px -12px rgba(2, 6, 23, 0.55);
        }
        .stp-govt-bg {
            background-image:
                linear-gradient(135deg, rgba(10, 22, 46, 0.58) 0%, rgba(15, 23, 42, 0.44) 50%, rgba(11, 31, 58, 0.62) 100%),
                url('{{ asset('images/ews_stp_govt_bg.jpg') }}');
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-2 sm:p-4 overflow-hidden relative stp-govt-bg">
    
    <!-- Subtle vignette overlay for institutional contrast -->
    <div class="absolute inset-0 bg-slate-950/20 backdrop-blur-[1.5px] pointer-events-none"></div>

    <!-- Main Container -->
    <div class="w-full max-w-5xl h-full max-h-[85vh] bg-white/95 backdrop-blur-md border border-white/30 rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-2xl dev-shadow z-10">
        
        <!-- Left Side: STP Verification Banner (5/12 width) -->
        <div class="hidden md:flex md:w-5/12 h-full flex-col justify-between p-7 text-slate-300 relative overflow-hidden">
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[8000ms] hover:scale-110" 
                 style="background-image: url('{{ asset('developer_login_banner.png') }}');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/80 to-transparent"></div>
            
            <!-- Branding Header -->
            <div class="relative z-10 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-violet-500/20 border border-violet-500/40 backdrop-blur-md flex items-center justify-center shadow-lg">
                    <i class="bi bi-shield-fill-check text-violet-400 text-sm"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black tracking-wider text-violet-400 uppercase">EWS STP Hub</h4>
                    <div class="text-[8px] text-slate-400 tracking-widest font-extrabold uppercase font-mono">AUTH CONSOLE</div>
                </div>
            </div>

            <!-- Central Content Display -->
            <div class="relative z-10 space-y-3 my-auto">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-violet-500/20 border border-violet-400/30 text-[9px] font-bold text-violet-200 tracking-wider uppercase backdrop-blur-md">
                    <i class="bi bi-key-fill"></i> Two-Step Verification
                </span>
                <h2 class="text-xl font-bold leading-snug tracking-tight text-white uppercase">
                    Senior Town Planner<br>Verification Gate
                </h2>
                <p class="text-slate-200 text-[11px] font-normal leading-relaxed max-w-xs">
                    Confirm your one-time password to access EWS flat approvals, TCP licence checks, and physical possession records.
                </p>
            </div>

            <!-- Left Footer guidelines -->
            <div class="relative z-10 flex items-center justify-between text-[8px] text-slate-400 border-t border-slate-800/80 pt-3">
                <span>Housing For All, Haryana.</span>
            </div>
        </div>

        <!-- Right Side: STP OTP Verify Form (7/12 width) -->
        <div class="w-full md:w-7/12 h-full flex flex-col justify-between p-6 sm:p-10 bg-white relative overflow-y-auto custom-scroll">
            
            <!-- Mobile Header logo -->
            <div class="flex md:hidden items-center justify-between border-b border-slate-200 pb-3">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('Haryana_emblem.png') }}" alt="Haryana Emblem" class="w-7 h-7 object-contain">
                    <span class="font-bold text-slate-800 text-xs tracking-wide">EWS STP Verification</span>
                </div>
                <span class="text-[9px] text-blue-900 bg-blue-50 px-2.5 py-0.5 rounded-full border border-blue-200 font-semibold">OTP Check</span>
            </div>

            <!-- Spacer -->
            <div class="hidden md:block h-1"></div>

            <!-- STP OTP Form Container (Centered & Clean) -->
            <div class="w-full max-w-sm mx-auto space-y-5 my-auto">
                <div class="space-y-2 text-center md:text-left">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200/80 text-[10px] font-semibold text-slate-600 tracking-wide">
                        <img src="{{ asset('Haryana_emblem.png') }}" alt="Haryana" class="w-3.5 h-3.5 object-contain">
                        <span>Department of Housing For All &bull; Haryana</span>
                    </div>
                    <h3 class="text-2xl font-bold tracking-tight text-slate-900">OTP Verification</h3>
                    <p class="text-slate-500 text-xs leading-relaxed">Enter the 6-digit OTP sent to <span class="font-semibold text-slate-700">+91 ******{{ substr($mobile, -4) }}</span>.</p>
                </div>

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-xl text-xs flex items-start gap-2 font-medium">
                        <i class="bi bi-exclamation-triangle-fill text-xs shrink-0 mt-0.5"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-3 rounded-xl text-xs flex items-start gap-2 font-medium">
                        <i class="bi bi-check-circle-fill text-xs shrink-0 mt-0.5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('ews.stp.login.verify') }}" class="space-y-4" id="devOtpForm">
                    @csrf

                    <!-- OTP Input -->
                    <div class="space-y-1.5">
                        <label for="otp" class="block text-[11px] font-semibold uppercase text-slate-600 tracking-wider">Verification OTP Code <span class="text-red-500">*</span></label>
                        <input type="text" id="otp" name="otp" maxlength="6" inputmode="numeric" placeholder="······" value="{{ old('otp') }}" autocomplete="one-time-code"
                            class="w-full h-11 bg-slate-50/80 focus:bg-white border border-slate-300 focus:border-blue-800 focus:ring-2 focus:ring-blue-800/15 focus:outline-none rounded-xl px-4 text-base text-slate-900 placeholder-slate-400 text-center tracking-[0.35em] font-bold tabular-nums transition-all" required autofocus>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full h-11 bg-gradient-to-r from-[#0f294a] via-[#163a68] to-[#1e40af] hover:from-[#0b1f3a] hover:to-[#1d4ed8] text-white font-semibold tracking-wide rounded-xl text-sm shadow-lg shadow-blue-950/20 active:scale-[0.99] transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span>Verify &amp; Sign In</span>
                        <i class="bi bi-shield-check-fill text-sm"></i>
                    </button>
                </form>

                <!-- Resend OTP and Change Number -->
                <div class="flex items-center justify-between text-xs text-slate-500 pt-1 font-medium">
                    <form method="POST" action="{{ route('ews.stp.login.resend-otp') }}" class="m-0" id="stpResendForm">
                        @csrf
                        <button type="submit" class="text-blue-800 hover:text-blue-900 font-semibold transition cursor-pointer">
                            <i class="bi bi-arrow-clockwise text-xs"></i> Resend OTP
                        </button>
                    </form>
                    <a href="{{ route('ews.stp.login') }}" class="text-slate-500 hover:text-slate-700 transition">
                        <i class="bi bi-arrow-left text-xs"></i> Change Mobile
                    </a>
                </div>
            </div>

            <!-- Mobile/Desktop Footer guidelines -->
            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-3 border-t border-slate-200">
                <span>© 2026 Housing For All, Haryana.</span>
                <span class="font-medium text-slate-500">Secured OTP Access</span>
            </div>

            <div class="hidden md:block h-1"></div>
        </div>
    </div>

    @include('partials.ews.stp-auth-loader', [
        'loaderBadge' => 'EWS • Senior Town Planner',
        'loaderTitle' => 'Verifying Security Code',
        'loaderSubtitle' => 'Authenticating your 6-digit OTP & loading STP dashboard...',
        'step1' => '1. Verifying OTP',
        'step2' => '2. STP Role Auth',
        'step3' => '3. Loading Portal',
    ])

    <script>
        var otpEl = document.getElementById('otp');
        if (otpEl) {
            otpEl.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 6);
            });
        }

        document.getElementById('devOtpForm').addEventListener('submit', function () {
            if (this.checkValidity && !this.checkValidity()) {
                return;
            }
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.dataset.originalHtml = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="flex items-center justify-center gap-1.5"><i class="bi bi-arrow-repeat animate-spin"></i> Verifying OTP...</span>';
                btn.classList.add('opacity-75', 'cursor-not-allowed');
            }
            if (typeof window.stpShowLoader === 'function') {
                window.stpShowLoader(
                    'Verifying Security Code',
                    'Authenticating your 6-digit OTP & loading STP dashboard...'
                );
            }
        });

        var stpResendForm = document.getElementById('stpResendForm');
        if (stpResendForm) {
            stpResendForm.addEventListener('submit', function () {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.dataset.originalHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.classList.add('opacity-75', 'cursor-not-allowed');
                }
                if (typeof window.stpShowLoader === 'function') {
                    window.stpShowLoader(
                        'Resending Verification OTP',
                        'Generating a fresh 6-digit OTP for your STP mobile...'
                    );
                }
            });
        }
    </script>
</body>
</html>
