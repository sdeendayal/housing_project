<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EWS Department / TCP Login | Housing for All Haryana</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts & Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <style>
        html, body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            min-height: 100%;
        }
        .hfa-login-shell {
            min-height: 100vh;
            min-height: 100dvh;
        }
        @media (min-width: 1024px) and (min-height: 580px) {
            html, body {
                height: 100dvh;
                overflow: hidden;
            }
            .hfa-login-shell {
                height: 100vh;
                height: 100dvh;
                overflow: hidden;
            }
        }
        @media (min-width: 1024px) {
            .hfa-diagonal-panel {
                clip-path: polygon(0 0, 100% 0, 91% 100%, 0 100%);
            }
        }
    </style>
</head>
<body class="hfa-login-shell overflow-x-hidden text-slate-800 relative"
      style="background: radial-gradient(circle at 86% 12%, rgba(6, 127, 208, 0.14), transparent 44%), radial-gradient(circle at 75% 88%, rgba(22, 163, 74, 0.10), transparent 42%), linear-gradient(155deg, #f4f8fc 0%, #eef3f9 55%, #e7eff8 100%);">
    @include('partials.login-home-button')

    <!-- Subtle Dot Grid on Right / Mobile Background -->
    <div class="pointer-events-none fixed inset-0 opacity-[0.38]"
         style="background-image: radial-gradient(#94a3b8 1px, transparent 1px); background-size: 24px 24px;"></div>

    <!-- Split Screen Container -->
    <div class="relative z-10 w-full hfa-login-shell flex flex-col lg:flex-row">

        <!-- Left Side: Haryana Flagship Blue Diagonal Hero -->
        <div class="hidden lg:flex lg:w-[53%] xl:w-[54%] h-full relative flex-col justify-between p-8 lg:p-10 xl:p-14 2xl:px-20 pr-16 lg:pr-20 xl:pr-28 text-white overflow-hidden hfa-diagonal-panel shadow-2xl">
            <!-- Real Housing Photo Layer -->
            <div class="absolute inset-0 bg-cover bg-center scale-105 transition-transform duration-[12000ms] hover:scale-110"
                 style="background-image: url('{{ asset('images/ews_bg.png') }}');"></div>

            <!-- Royal Flagship Blue Overlay -->
            <div class="absolute inset-0"
                 style="background: radial-gradient(circle at 18% 18%, rgba(125, 211, 252, 0.30), transparent 46%), linear-gradient(140deg, rgba(6, 127, 208, 0.90) 0%, rgba(8, 75, 138, 0.92) 52%, rgba(0, 51, 88, 0.96) 100%);"></div>

            <!-- Subtle Blueprint Lines -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.08]"
                 style="background-image: linear-gradient(rgba(255,255,255,0.7) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.7) 1px, transparent 1px); background-size: 40px 40px;"></div>

            <!-- Top Brand -->
            <div class="relative z-10 flex items-center gap-3 shrink-0">
                <div class="w-11 h-11 xl:w-12 xl:h-12 rounded-full bg-white p-1.5 shadow-lg ring-2 ring-white/30 shrink-0 flex items-center justify-center">
                    <img src="{{ asset('Haryana_emblem.png') }}" class="w-full h-full object-contain" alt="Haryana Govt Emblem">
                </div>
                <div>
                    <h3 class="text-sm font-bold tracking-wide text-white leading-tight notranslate" translate="no">
                        <span class="lang-show-en">Department of Housing For All</span>
                        <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग</span>
                    </h3>
                    <p class="text-[11px] font-medium text-sky-200 tracking-wide notranslate" translate="no">
                        <span class="lang-show-en">Government of Haryana</span>
                        <span class="lang-show-hi">हरियाणा सरकार</span>
                    </p>
                </div>
            </div>

            <!-- Central Callout -->
            <div class="relative z-10 my-auto max-w-lg py-4">
                <!-- Tricolor Accent Pill Bars -->
                <div class="flex items-center gap-1.5 mb-4" aria-hidden="true">
                    <span class="w-7 h-1.5 rounded-full bg-orange-400"></span>
                    <span class="w-7 h-1.5 rounded-full bg-white"></span>
                    <span class="w-7 h-1.5 rounded-full bg-emerald-400"></span>
                </div>

                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 backdrop-blur-sm text-[10.5px] font-semibold uppercase text-sky-100 tracking-wider mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    EWS Housing Scheme
                </span>

                <h1 class="font-extrabold text-white leading-[1.12] tracking-tight"
                    style="font-size: clamp(2rem, 3.2vw, 3rem);">
                    {{ request()->routeIs('ews.tcp.*') ? 'EWS TCP' : 'EWS Department' }}<br>
                    <span class="text-sky-200">&amp; TCP Portal</span>
                </h1>

                <p class="text-sm xl:text-[15px] text-sky-100/90 mt-3.5 leading-relaxed max-w-md font-normal">
                    Unified digital registry and tracking platform for Economically Weaker Section (EWS) residential allocations across Haryana.
                </p>

                <!-- Feature Highlights -->
                <div class="flex flex-wrap items-center gap-2 mt-5 xl:mt-6">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 border border-white/20 backdrop-blur-sm text-xs font-medium text-white">
                        <span class="material-symbols-outlined text-[16px] text-sky-200">verified_user</span>
                        Authorized Access
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 border border-white/20 backdrop-blur-sm text-xs font-medium text-white">
                        <span class="material-symbols-outlined text-[16px] text-emerald-300">apartment</span>
                        Flat Allocation &amp; Tracking
                    </span>
                </div>
            </div>

            <!-- Left Footer -->
            <div class="relative z-10 flex items-center justify-between gap-4 border-t border-white/20 pt-4 max-w-md shrink-0">
                <div>
                    <p class="text-[10px] uppercase font-semibold tracking-widest text-sky-200/80">Official Assistance</p>
                    <a href="mailto:support-housing@hry.gov.in" class="text-xs font-semibold text-white hover:text-sky-200 transition mt-0.5 inline-block">
                        support-housing@hry.gov.in
                    </a>
                </div>
                <span class="text-[10px] uppercase font-semibold tracking-widest text-sky-200/80">
                    State Portal
                </span>
            </div>
        </div>

        <!-- Right Side: Crisp Flagship Login Card -->
        <div class="w-full lg:w-[47%] xl:w-[46%] flex-1 lg:h-full flex items-center justify-center px-4 sm:px-8 pt-16 pb-6 sm:pt-[70px] lg:pt-16 lg:pb-6 lg:pl-4 lg:pr-10 xl:pr-14 2xl:pr-20 lg:overflow-y-auto">
            <div class="w-full max-w-[410px] xl:max-w-[430px] my-auto">

                <!-- Mobile Header Brand (hidden on desktop) -->
                <div class="flex lg:hidden items-center justify-center gap-3 mb-4 text-center">
                    <div class="w-10 h-10 rounded-full bg-white p-1.5 shadow-md border border-slate-200 shrink-0 flex items-center justify-center">
                        <img src="{{ asset('Haryana_emblem.png') }}" class="w-full h-full object-contain" alt="Haryana Govt Emblem">
                    </div>
                    <div class="text-left leading-tight">
                        <p class="text-sm font-bold text-[#003358] notranslate" translate="no">
                            <span class="lang-show-en">Housing For All, Haryana</span>
                            <span class="lang-show-hi">हाउसिंग फॉर ऑल, हरियाणा</span>
                        </p>
                        <p class="text-[11px] font-medium text-slate-500">EWS Department / TCP Portal</p>
                    </div>
                </div>

                <!-- Elevated White Login Card -->
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-[0_28px_70px_-20px_rgba(0,51,88,0.18),0_4px_14px_-2px_rgba(15,23,42,0.05)] overflow-hidden">

                    <!-- Slim Tricolor Top Bar -->
                    <div class="h-1.5 w-full"
                         style="background: linear-gradient(90deg, #f97316 0%, #f97316 33.33%, #e2e8f0 33.33%, #e2e8f0 66.66%, #16a34a 66.66%, #16a34a 100%);"></div>

                    <div class="p-5 sm:p-6 xl:p-7">
                        <!-- Card Header -->
                        <div class="mb-4 xl:mb-5">
                            <div class="flex items-center justify-between gap-3 mb-2.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 border border-sky-200 text-[#067fd0] text-[10px] font-bold uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#067fd0]"></span>
                                    Department Sign In
                                </span>
                                <div class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/80 p-1.5 hidden lg:flex items-center justify-center shrink-0">
                                    <img src="{{ asset('Haryana_emblem.png') }}" class="w-full h-full object-contain" alt="Haryana Govt Emblem">
                                </div>
                            </div>

                            <h2 class="text-xl sm:text-2xl font-extrabold text-[#003358] tracking-tight">
                                Sign In
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Enter your official email or mobile number and password
                            </p>
                        </div>

                        <!-- Alert Messages -->
                        @if(session('success'))
                            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold p-3 rounded-xl mb-4 flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-600 text-lg shrink-0">check_circle</span>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold p-3 rounded-xl mb-4 flex items-center gap-2">
                                <span class="material-symbols-outlined text-rose-500 text-lg shrink-0">error</span>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        @if(isset($errors) && $errors->any())
                            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold p-3 rounded-xl mb-4">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="material-symbols-outlined text-rose-500 text-lg shrink-0">warning</span>
                                    <span>Validation errors:</span>
                                </div>
                                <ul class="list-disc pl-6 space-y-0.5 font-medium">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Login Form -->
                        <form id="loginForm" action="{{ route('ews.department.login.submit') }}" method="POST" class="space-y-3.5" autocomplete="off" onsubmit="handleLoginSubmit(this)">
                            @csrf

                            <!-- Email / Mobile Input -->
                            <div>
                                <label for="email" class="block text-[10.5px] font-bold uppercase text-slate-600 tracking-wider mb-1">
                                    Email Address / Mobile Number <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative group">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#067fd0]/80 group-focus-within:text-[#003358] transition-colors text-[19px]">person</span>
                                    <input type="text" name="email" id="email" required value="{{ old('email') }}" autocomplete="off" placeholder="Email address or 10-digit mobile"
                                        class="w-full text-sm bg-slate-50/70 border border-slate-300/80 hover:border-sky-400/70 focus:bg-white focus:border-[#067fd0] rounded-xl pl-10 pr-3.5 py-2.5 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-sky-500/15 transition font-medium">
                                </div>
                            </div>

                            <!-- Password Input -->
                            <div>
                                <label for="password" class="block text-[10.5px] font-bold uppercase text-slate-600 tracking-wider mb-1">
                                    Password <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative group">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#067fd0]/80 group-focus-within:text-[#003358] transition-colors text-[19px]">lock</span>
                                    <input type="password" name="password" id="password" required autocomplete="new-password" placeholder="Enter your password"
                                        class="w-full text-sm bg-slate-50/70 border border-slate-300/80 hover:border-sky-400/70 focus:bg-white focus:border-[#067fd0] rounded-xl pl-10 pr-11 py-2.5 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-sky-500/15 transition font-medium">
                                    <button type="button" onclick="toggleDeptPassword()" aria-label="Toggle password visibility"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[#003358] p-1 rounded-lg transition cursor-pointer">
                                        <span id="pwdEyeIcon" class="material-symbols-outlined text-[19px]">visibility</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Submit Button with Spinner -->
                            <button type="submit" id="submitBtn"
                                class="w-full bg-gradient-to-r from-[#067fd0] to-[#003358] hover:from-[#056fb7] hover:to-[#002847] active:scale-[0.99] text-white font-bold uppercase py-3 rounded-xl text-xs tracking-widest shadow-lg shadow-[#067fd0]/25 hover:shadow-[#003358]/30 flex items-center justify-center gap-2 transition-all mt-1.5 disabled:opacity-75 disabled:cursor-not-allowed cursor-pointer">
                                <span id="btnIcon" class="material-symbols-outlined text-[18px]">login</span>
                                <svg id="btnSpinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span id="btnText">Sign In</span>
                            </button>
                        </form>

                        <!-- Card Footer -->
                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px] text-slate-500">
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-[15px] text-emerald-600">verified_user</span>
                                Secure Govt Gateway
                            </span>
                            <span class="inline-flex items-center gap-1 font-semibold text-slate-500 uppercase tracking-wider text-[10px]">
                                <span class="material-symbols-outlined text-[14px] text-[#067fd0]">shield</span>
                                Official Use Only
                            </span>
                        </div>
                    </div>
                </div>

                <p class="text-center text-[11px] text-slate-500 font-medium mt-3">
                    &copy; 2026 Housing For All Department &bull; Government of Haryana
                </p>

                <script>
                    function toggleDeptPassword() {
                        const input = document.getElementById('password');
                        const icon = document.getElementById('pwdEyeIcon');
                        if (!input || !icon) return;
                        const isPwd = input.type === 'password';
                        input.type = isPwd ? 'text' : 'password';
                        icon.textContent = isPwd ? 'visibility_off' : 'visibility';
                    }

                    function handleLoginSubmit(form) {
                        const btn = document.getElementById('submitBtn');
                        const icon = document.getElementById('btnIcon');
                        const spinner = document.getElementById('btnSpinner');
                        const btnText = document.getElementById('btnText');
                        if (btn) {
                            btn.disabled = true;
                            if (icon) icon.classList.add('hidden');
                            if (spinner) spinner.classList.remove('hidden');
                            if (btnText) btnText.innerText = 'Signing In...';
                        }
                        if (typeof window.execShowLoader === 'function') {
                            window.execShowLoader(
                                @json(request()->routeIs('ews.tcp.*') ? 'Authenticating TCP Account' : 'Authenticating Department Account'),
                                @json(request()->routeIs('ews.tcp.*') ? 'Verifying official credentials & loading EWS TCP Portal...' : 'Verifying official credentials & loading EWS Department Portal...')
                            );
                        }
                    }

                    window.addEventListener('pageshow', function (event) {
                        if (event.persisted) {
                            const btn = document.getElementById('submitBtn');
                            const icon = document.getElementById('btnIcon');
                            const spinner = document.getElementById('btnSpinner');
                            const btnText = document.getElementById('btnText');
                            if (btn) btn.disabled = false;
                            if (icon) icon.classList.remove('hidden');
                            if (spinner) spinner.classList.add('hidden');
                            if (btnText) btnText.innerText = 'Sign In';
                        }
                    });
                </script>
            </div>
        </div>

    </div>

    @include('partials.executive-auth-loader', [
        'loaderAccent' => 'emerald',
        'loaderBadge' => request()->routeIs('ews.tcp.*') ? 'EWS • TCP Official Portal' : 'EWS • Department Official Portal',
        'openTitle' => request()->routeIs('ews.tcp.*') ? 'TCP Official Gateway' : 'EWS Department Gateway',
        'openSubtitle' => request()->routeIs('ews.tcp.*') ? 'Preparing Town & Country Planning portal...' : 'Initializing Housing Department console...',
        'submitTitle' => request()->routeIs('ews.tcp.*') ? 'Authenticating TCP Account' : 'Authenticating Department Account',
        'submitSubtitle' => request()->routeIs('ews.tcp.*') ? 'Verifying official credentials & loading EWS TCP Portal...' : 'Verifying official credentials & loading EWS Department Portal...',
        'step1' => 'Verify',
        'step2' => 'Encrypt',
        'step3' => 'Launch',
        'showOnLoad' => true,
        'openMinMs' => 950,
        'openMaxMs' => 1500,
    ])

    @include('partials.global-toast')
</body>
</html>
