<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EWS Department / TCP Login | Housing for All Haryana</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts & Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen flex overflow-x-hidden">
    @include('partials.login-home-button')

    <!-- Split Screen Container -->
    <div class="w-full min-h-screen flex">
        
        <!-- Left Side: Hero Banner (Dusk Housing Background) -->
        <div class="hidden lg:flex lg:w-[55%] relative flex-col justify-between p-16 overflow-hidden">
            <!-- Background Image with Cover -->
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[10000ms] hover:scale-105" style="background-image: url('{{ asset('images/ews_bg.png') }}');"></div>
            <!-- High-quality Dark Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-950 via-slate-950/70 to-slate-900/35"></div>

            <!-- Top Brand -->
            <div class="relative z-10 flex items-center gap-3">
                <img src="{{ asset('Haryana_emblem.png') }}" class="w-10 h-10 object-contain drop-shadow" alt="Haryana Govt Emblem">
                <div>
                    <h3 class="text-xs font-extrabold tracking-widest uppercase text-emerald-300 notranslate" translate="no">
                        <span class="lang-show-en">Department of Housing For All</span>
                        <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग</span>
                    </h3>
                    <p class="text-[10px] uppercase tracking-wider text-slate-300 font-semibold notranslate" translate="no">
                        <span class="lang-show-en">Government of Haryana</span>
                        <span class="lang-show-hi">हरियाणा सरकार</span>
                    </p>
                </div>
            </div>

            <!-- Central Callout -->
            <div class="relative z-10 my-auto max-w-xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-[10px] font-bold uppercase text-emerald-300 tracking-wider mb-6 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    EWS Housing Scheme
                </span>
                <h1 class="text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight">
                    Affordable Homes for <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 to-teal-200">Every Family.</span>
                </h1>
                <p class="text-sm text-slate-200/85 font-normal mt-4 leading-relaxed max-w-md">
                    Online tracking and registry system for Economically Weaker Section (EWS) residential allocations under Haryana's state housing framework.
                </p>
            </div>

            <!-- Footer Details -->
            <div class="relative z-10 flex items-center gap-6 border-t border-slate-800/60 pt-6">
                <div>
                    <p class="text-[10px] uppercase font-bold text-slate-500">Assistance</p>
                    <p class="text-xs font-extrabold text-slate-300 mt-0.5">support-housing@hry.gov.in</p>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-[45%] min-h-screen flex items-center justify-center px-5 sm:px-8 pt-20 pb-8 lg:pt-20 relative overflow-hidden"
             style="background: radial-gradient(circle at 88% 10%, rgba(16, 185, 129, 0.2), transparent 44%), radial-gradient(circle at 12% 90%, rgba(14, 165, 233, 0.18), transparent 46%), linear-gradient(155deg, #e8f1f3 0%, #e4eff0 50%, #dfeaf2 100%);">

            <!-- Subtle Dot Texture -->
            <div class="pointer-events-none absolute inset-0 opacity-[0.4]"
                 style="background-image: radial-gradient(#94a3b8 1px, transparent 1px); background-size: 22px 22px;"></div>

            <!-- Form Wrapper Card -->
            <div class="w-full max-w-md relative z-10">
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-[0_28px_70px_-20px_rgba(15,23,42,0.22),0_4px_16px_-4px_rgba(15,23,42,0.06)] overflow-hidden">

                    <!-- Top Accent Strip -->
                    <div class="h-1 w-full bg-gradient-to-r from-emerald-500 via-teal-500 to-sky-500"></div>

                    <div class="p-7 sm:p-8">
                        <!-- Mobile Brand Context (shown below lg) -->
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 mx-auto mb-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-sm flex items-center justify-center p-2">
                                <img src="{{ asset('Haryana_emblem.png') }}" class="w-full h-full object-contain" alt="Haryana Govt Emblem">
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold uppercase tracking-wider mb-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Authorized Access
                            </span>

                            <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                                {{ request()->routeIs('ews.tcp.*') ? 'EWS TCP Portal' : 'EWS Department / TCP Portal' }}
                            </h2>
                            <p class="text-xs text-slate-500 font-medium mt-1">
                                Sign in with your official department credentials
                            </p>
                        </div>

                        <!-- Alert Messages -->
                        @if(session('success'))
                            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold p-3.5 rounded-xl mb-5 flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-emerald-600 text-lg shrink-0">check_circle</span>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold p-3.5 rounded-xl mb-5 flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-rose-500 text-lg shrink-0">error</span>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        @if(isset($errors) && $errors->any())
                            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold p-3.5 rounded-xl mb-5">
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
                        <form id="loginForm" action="{{ route('ews.department.login.submit') }}" method="POST" class="space-y-4" autocomplete="off" onsubmit="handleLoginSubmit(this)">
                            @csrf

                            <!-- Email / Mobile Input -->
                            <div>
                                <label for="email" class="block text-[11px] font-bold uppercase text-slate-600 tracking-wider mb-1.5">
                                    Email Address / Mobile Number <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative group">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-600/75 group-focus-within:text-emerald-600 transition-colors text-[20px]">person</span>
                                    <input type="text" name="email" id="email" required value="{{ old('email') }}" autocomplete="off" placeholder="Email address or 10-digit mobile"
                                        class="w-full text-sm bg-slate-50/70 border border-slate-300/80 hover:border-slate-400/70 focus:bg-white focus:border-emerald-500 rounded-xl pl-11 pr-3.5 py-3 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-500/15 transition font-medium">
                                </div>
                            </div>

                            <!-- Password Input -->
                            <div>
                                <label for="password" class="block text-[11px] font-bold uppercase text-slate-600 tracking-wider mb-1.5">
                                    Password <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative group">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-600/75 group-focus-within:text-emerald-600 transition-colors text-[20px]">lock</span>
                                    <input type="password" name="password" id="password" required autocomplete="new-password" placeholder="Enter your password"
                                        class="w-full text-sm bg-slate-50/70 border border-slate-300/80 hover:border-slate-400/70 focus:bg-white focus:border-emerald-500 rounded-xl pl-11 pr-11 py-3 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-500/15 transition font-medium">
                                    <button type="button" onclick="toggleDeptPassword()" aria-label="Toggle password visibility"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1 rounded-lg transition cursor-pointer">
                                        <span id="pwdEyeIcon" class="material-symbols-outlined text-[19px]">visibility</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Submit Button with Spinner -->
                            <button type="submit" id="submitBtn"
                                class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 active:scale-[0.99] text-white font-bold uppercase py-3.5 rounded-xl text-xs tracking-widest shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 flex items-center justify-center gap-2 transition-all mt-2 disabled:opacity-75 disabled:cursor-not-allowed cursor-pointer">
                                <span id="btnIcon" class="material-symbols-outlined text-[18px]">login</span>
                                <svg id="btnSpinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span id="btnText">Sign In</span>
                            </button>
                        </form>

                        <!-- Card Footer -->
                        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px] text-slate-500">
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-[15px] text-emerald-600">verified_user</span>
                                Secure Govt Gateway
                            </span>
                            <span class="inline-flex items-center gap-1 font-semibold text-slate-500 uppercase tracking-wider text-[10px]">
                                <span class="material-symbols-outlined text-[14px] text-slate-400">shield</span>
                                Official Use Only
                            </span>
                        </div>
                    </div>
                </div>

                <p class="text-center text-[11px] text-slate-500 font-medium mt-4">
                    Housing For All Department &bull; Government of Haryana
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
                    }
                </script>
            </div>
        </div>

    </div>

    @include('partials.global-toast')
</body>
</html>
