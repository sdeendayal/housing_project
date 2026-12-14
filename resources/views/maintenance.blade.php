<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Under Maintenance | Department of Housing For All, Haryana</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        html, body {
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
        }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .heading-font { font-family: 'Outfit', sans-serif; }
        @keyframes gearSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes gearSpinReverse {
            0% { transform: rotate(360deg); }
            100% { transform: rotate(0deg); }
        }
        .gear-spin { animation: gearSpin 7s linear infinite; }
        .gear-spin-reverse { animation: gearSpinReverse 5s linear infinite; }
    </style>
</head>
<body class="h-screen max-h-screen overflow-hidden bg-gradient-to-br from-[#071126] via-[#0d1d3d] to-[#082238] text-slate-100 flex flex-col justify-between relative select-none">

    <!-- Subtle Blueprint Grid & Glow Orbs -->
    <div class="fixed inset-0 pointer-events-none opacity-20 bg-[linear-gradient(to_right,rgba(148,163,184,0.14)_1px,transparent_1px),linear-gradient(to_bottom,rgba(148,163,184,0.14)_1px,transparent_1px)] bg-[size:42px_42px]"></div>
    <div class="fixed -top-24 -left-24 w-80 h-80 rounded-full bg-blue-600/20 blur-[110px] pointer-events-none"></div>
    <div class="fixed -bottom-24 -right-24 w-80 h-80 rounded-full bg-amber-500/15 blur-[110px] pointer-events-none"></div>

    <!-- Top Govt Header Bar -->
    <header class="relative z-10 w-full max-w-6xl mx-auto px-5 sm:px-8 pt-3.5 flex items-center justify-between gap-4 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/95 p-1 shadow-lg flex items-center justify-center shrink-0">
                <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana" class="w-full h-full object-contain">
            </div>
            <div>
                <div class="text-xs sm:text-sm font-black tracking-wide text-white uppercase heading-font leading-tight">Department of Housing For All</div>
                <div class="text-[11px] text-sky-300 font-semibold leading-tight">Government of Haryana</div>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <div id="google_translate_element" class="notranslate shrink-0" translate="no"></div>
        </div>
    </header>

    <!-- Center Maintenance Showcase (Fits 100% inside single viewport) -->
    <main class="relative z-10 flex-1 min-h-0 flex items-center justify-center px-4 sm:px-6 py-2">
        <div class="w-full max-w-3xl rounded-3xl bg-white/[0.06] backdrop-blur-xl border border-white/15 shadow-[0_28px_80px_rgba(2,6,23,0.65)] px-6 py-6 sm:px-9 sm:py-7 text-center relative overflow-hidden">
            <!-- Top Amber-Blue Accent Bar -->
            <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-amber-400 via-sky-400 to-emerald-400"></div>

            <!-- Live Maintenance Status Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-400/15 border border-amber-300/35 text-amber-200 text-[11px] font-extrabold uppercase tracking-widest mb-3.5">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                <span>Scheduled Maintenance Mode</span>
            </div>

            <!-- Dual Animated Engineering Gears Icon -->
            <div class="relative w-16 h-14 mx-auto mb-3 flex items-center justify-center">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-sky-500/25 to-blue-600/25 border border-sky-400/35 flex items-center justify-center shadow-lg">
                    <i class="bi bi-gear-fill text-2xl text-sky-300 gear-spin"></i>
                </div>
                <div class="absolute -bottom-0.5 right-0 w-7 h-7 rounded-lg bg-amber-500/25 border border-amber-300/40 flex items-center justify-center shadow-md">
                    <i class="bi bi-gear-fill text-xs text-amber-300 gear-spin-reverse"></i>
                </div>
            </div>

            <!-- BIG BOLD HEADLINE -->
            <h1 class="text-2xl sm:text-4xl font-black tracking-tight text-white uppercase leading-tight mb-1.5 heading-font">
                Website Under <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 via-sky-200 to-emerald-300">Maintenance</span>
            </h1>

            <p class="text-sm sm:text-lg font-extrabold text-amber-200 mb-4">
                वेबसाइट अस्थायी रूप से रखरखाव (Maintenance) पर है
            </p>

            <!-- Bilingual Meaningful Message Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-left mb-4">
                <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-3.5">
                    <div class="flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider text-sky-300 mb-1">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Notice (English)</span>
                    </div>
                    <p class="text-xs text-slate-200 leading-relaxed">
                        Our portal is undergoing scheduled upgrades to improve performance and security. Your records remain completely safe.
                        <strong class="block text-amber-200 mt-1">Please try again after some time.</strong>
                    </p>
                </div>

                <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-3.5">
                    <div class="flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider text-emerald-300 mb-1">
                        <i class="bi bi-translate"></i>
                        <span>सूचना (हिंदी)</span>
                    </div>
                    <p class="text-xs text-slate-200 leading-relaxed">
                        सेवाओं को बेहतर और सुरक्षित बनाने के लिए पोर्टल पर तकनीकी रखरखाव कार्य चल रहा है। आपका सभी डेटा सुरक्षित है।
                        <strong class="block text-amber-200 mt-1">कृपया थोड़ी देर बाद पुनः प्रयास करें।</strong>
                    </p>
                </div>
            </div>

            <!-- 3 Compact Status Pills -->
            <div class="grid grid-cols-3 gap-2.5 max-w-lg mx-auto mb-5 text-[11px]">
                <div class="flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-xl bg-white/[0.05] border border-white/10 text-slate-200 font-semibold">
                    <i class="bi bi-arrow-repeat text-sky-400"></i>
                    <span>Upgrading</span>
                </div>
                <div class="flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-xl bg-white/[0.05] border border-white/10 text-slate-200 font-semibold">
                    <i class="bi bi-shield-check text-emerald-400"></i>
                    <span>Data Safe</span>
                </div>
                <div class="flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-xl bg-white/[0.05] border border-white/10 text-slate-200 font-semibold">
                    <i class="bi bi-clock-history text-amber-400"></i>
                    <span>Back Soon</span>
                </div>
            </div>

            <!-- Refresh Action & Support -->
            <div class="flex flex-wrap items-center justify-center gap-3">
                <button type="button" onclick="window.location.reload()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-xs font-black uppercase tracking-wider shadow-lg shadow-sky-500/25 transition-all cursor-pointer">
                    <i class="bi bi-arrow-clockwise text-sm"></i>
                    <span>Refresh &amp; Check Again</span>
                </button>
                <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/[0.05] border border-white/10 text-xs text-slate-300 font-medium">
                    <i class="bi bi-telephone-fill text-emerald-400"></i>
                    <span>Helpline: <strong class="text-white">1800-180-2122</strong></span>
                </div>
            </div>
        </div>
    </main>

    <!-- Bottom Slim Footer -->
    <footer class="relative z-10 w-full border-t border-white/10 bg-slate-950/40 backdrop-blur-sm shrink-0">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-2.5 flex flex-col sm:flex-row items-center justify-between gap-1 text-[11px] text-slate-400">
            <span>© {{ date('Y') }} Department of Housing For All, Haryana</span>
            <span>Designed &amp; Developed by <strong class="text-sky-300 font-bold">DITECH</strong></span>
        </div>
    </footer>

</body>
</html>
