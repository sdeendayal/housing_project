<!-- BEGIN: Footer -->
<footer class="relative overflow-hidden text-slate-300"
    style="background: radial-gradient(circle at 10% 15%, rgba(251, 146, 60, 0.14), transparent 36%), radial-gradient(circle at 90% 85%, rgba(16, 185, 129, 0.14), transparent 38%), linear-gradient(135deg, #1e293b 0%, #111827 55%, #0a0f1d 100%);">
    <!-- Subtle Architectural Grid Texture -->
    <div class="pointer-events-none absolute inset-0 opacity-[0.06]"
        style="background-image: linear-gradient(rgba(255,255,255,0.6) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.6) 1px, transparent 1px); background-size: 36px 36px;"></div>

    <!-- Top Tricolor Accent Strip -->
    <div class="relative h-1.5 w-full"
        style="background: linear-gradient(90deg, #f97316 0%, #f97316 33.33%, #ffffff 33.33%, #ffffff 66.66%, #16a34a 66.66%, #16a34a 100%);"></div>

    <!-- Main Footer Grid -->
    <div class="relative w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 pt-12 pb-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">

            <!-- Brand & Official Tag -->
            <div class="sm:col-span-2 lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3.5 group">
                    <div class="h-14 w-14 rounded-2xl bg-white p-1.5 shadow-lg ring-2 ring-white/25 shrink-0 flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                        <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana"
                            class="h-full w-full object-contain">
                    </div>
                    <div class="leading-tight">
                        <p class="text-base sm:text-lg font-bold text-white tracking-tight notranslate" translate="no">
                            <span class="lang-show-en">Department of Housing For All</span>
                            <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग</span>
                        </p>
                        <p class="text-xs font-medium text-orange-200 mt-0.5 notranslate" translate="no">
                            <span class="lang-show-en">Government of Haryana</span>
                            <span class="lang-show-hi">हरियाणा सरकार</span>
                        </p>
                    </div>
                </a>

                <p class="text-xs sm:text-[13px] leading-relaxed text-slate-400 max-w-sm">
                    Empowering citizens across Haryana with transparent, affordable, and dignified housing schemes through integrated digital services.
                </p>

                <!-- Official Portal Trust Badge -->
                <div class="inline-flex items-center gap-2.5 rounded-xl bg-white/[0.08] border border-white/15 px-3.5 py-2 backdrop-blur-sm text-xs font-semibold text-white">
                    <span class="material-symbols-outlined notranslate text-[18px] text-emerald-400" translate="no">verified_user</span>
                    <span class="lang-show-en">Official State Government Portal</span>
                    <span class="lang-show-hi notranslate" translate="no">आधिकारिक राज्य सरकार पोर्टल</span>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="lg:col-span-2">
                <h3 class="text-xs font-bold uppercase tracking-widest text-white flex items-center gap-2 mb-4">
                    <span class="h-4 w-1 rounded-full bg-orange-400"></span>
                    Quick Links
                </h3>
                <ul class="space-y-2.5 text-xs sm:text-[13px]">
                    <li>
                        <a href="{{ route('home') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[15px] text-orange-300/90 group-hover:translate-x-0.5 transition-transform" translate="no">chevron_right</span>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('introduction') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[15px] text-orange-300/90 group-hover:translate-x-0.5 transition-transform" translate="no">chevron_right</span>
                            <span>Introduction</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('organisation.chart') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[15px] text-orange-300/90 group-hover:translate-x-0.5 transition-transform" translate="no">chevron_right</span>
                            <span>Organisation Chart</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('whos.who') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[15px] text-orange-300/90 group-hover:translate-x-0.5 transition-transform" translate="no">chevron_right</span>
                            <span>Who's Who</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('vision') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[15px] text-orange-300/90 group-hover:translate-x-0.5 transition-transform" translate="no">chevron_right</span>
                            <span>Our Vision</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('help') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[15px] text-orange-300/90 group-hover:translate-x-0.5 transition-transform" translate="no">chevron_right</span>
                            <span>Help &amp; Support</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Scheme Portals -->
            <div class="lg:col-span-3">
                <h3 class="text-xs font-bold uppercase tracking-widest text-white flex items-center gap-2 mb-4">
                    <span class="h-4 w-1 rounded-full bg-white"></span>
                    Scheme Portals
                </h3>
                <ul class="space-y-2.5 text-xs sm:text-[13px]">
                    <li>
                        <a href="{{ route('citizen.login') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[16px] text-orange-300" translate="no">apartment</span>
                            <span class="notranslate" translate="no">MMSAY Citizen Login</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('mmgav.villager.login') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[16px] text-emerald-400" translate="no">domain</span>
                            <span class="notranslate" translate="no">MMGAY Applicant Login</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pp.landing') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[16px] text-sky-300" translate="no">verified</span>
                            <span>Physical Possession Portal</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ews.citizen.login') }}" class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[16px] text-amber-300" translate="no">foundation</span>
                            <span class="notranslate" translate="no">EWS Citizen Login</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://pmaymis.gov.in/pmaymis2_2024/PMAY_SURVEY/Applicant_Login.aspx" target="_blank" rel="noopener noreferrer"
                            class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[15px] text-slate-400 group-hover:text-orange-300 transition-colors" translate="no">open_in_new</span>
                            <span class="notranslate" translate="no">PMAY - Urban 2.0</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://pmayg.dord.gov.in/" target="_blank" rel="noopener noreferrer"
                            class="group inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors">
                            <span class="material-symbols-outlined notranslate text-[15px] text-slate-400 group-hover:text-emerald-400 transition-colors" translate="no">open_in_new</span>
                            <span class="notranslate" translate="no">PMAY - Gramin</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact & Helpdesk -->
            <div class="sm:col-span-2 lg:col-span-3">
                <h3 class="text-xs font-bold uppercase tracking-widest text-white flex items-center gap-2 mb-4">
                    <span class="h-4 w-1 rounded-full bg-green-500"></span>
                    Contact &amp; Helpdesk
                </h3>
                <div class="rounded-2xl bg-white/[0.06] border border-white/15 backdrop-blur-md p-4 space-y-3 text-xs shadow-lg">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined notranslate text-[18px] text-orange-300 shrink-0 mt-0.5" translate="no">location_on</span>
                        <span class="text-slate-200 leading-relaxed">
                            C-15, Awas Bhawan, Sector 6,<br>
                            Panchkula, Haryana
                        </span>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined notranslate text-[18px] text-emerald-400 shrink-0 mt-0.5" translate="no">call</span>
                        <div class="flex flex-wrap gap-x-2.5 gap-y-1 tabular-nums">
                            <a href="tel:01722585852" class="text-slate-200 hover:text-white transition-colors">0172-2585852</a>
                            <a href="tel:01722568687" class="text-slate-200 hover:text-white transition-colors">0172-2568687</a>
                            <a href="tel:01722567233" class="text-slate-200 hover:text-white transition-colors">0172-2567233</a>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined notranslate text-[18px] text-slate-200 shrink-0" translate="no">mail</span>
                        <a href="mailto:director-hfa@hry.gov.in" class="text-slate-200 hover:text-white transition-colors break-all">
                            director-hfa@hry.gov.in
                        </a>
                    </div>

                    <div class="pt-2 border-t border-white/10 flex items-center gap-2 text-[11px] text-slate-400">
                        <span class="material-symbols-outlined notranslate text-[15px] text-emerald-400" translate="no">schedule</span>
                        <span>Mon – Fri &bull; 9:00 AM – 5:00 PM</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Policy Links Strip -->
        <div class="mt-10 pt-6 border-t border-white/10 flex flex-wrap items-center justify-center gap-x-6 gap-y-2.5 text-xs text-slate-400">
            <a href="#" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined notranslate text-[15px] text-orange-300/90" translate="no">language</span>
                Web Information Manager
            </a>
            <a href="#" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined notranslate text-[15px] text-orange-300/90" translate="no">feedback</span>
                Feedback
            </a>
            <a href="#" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined notranslate text-[15px] text-white/80" translate="no">privacy_tip</span>
                Privacy Policy
            </a>
            <a href="#" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined notranslate text-[15px] text-emerald-400/90" translate="no">copyright</span>
                Copyright Policy
            </a>
            <a href="#" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined notranslate text-[15px] text-emerald-400/90" translate="no">gavel</span>
                Terms &amp; Conditions
            </a>
            <a href="{{ route('refund.policy') }}" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined notranslate text-[15px] text-emerald-400/90" translate="no">currency_rupee</span>
                Chargeback &amp; Dispute Policy
            </a>
        </div>
    </div>

    <!-- Bottom Copyright Bar -->
    <div class="relative bg-black/45 border-t border-white/10">
        <div class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 py-4 flex flex-col md:flex-row items-center justify-between gap-3 text-center md:text-left">
            <p class="text-xs text-slate-400 notranslate" translate="no">
                &copy; 2026
                <span class="text-white font-semibold">
                    <span class="lang-show-en">Department of Housing For All, Government of Haryana</span>
                    <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग, हरियाणा सरकार</span>
                </span>. All rights reserved.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 text-xs">
                <span class="text-slate-400">
                    Designed &amp; Developed by <span class="text-orange-300 font-semibold">DITECH, Haryana</span>
                </span>
                <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    title="Back to top"
                    class="inline-flex items-center gap-1 rounded-lg bg-white/10 hover:bg-orange-500/90 text-white px-2.5 py-1.5 text-[11px] font-semibold border border-white/15 transition-all cursor-pointer">
                    <span class="material-symbols-outlined notranslate text-[15px]" translate="no">arrow_upward</span>
                    <span class="hidden sm:inline">Top</span>
                </button>
            </div>
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('loginForm');

            if (form) {

                form.addEventListener('submit', function() {

                    document.getElementById('btnText').style.display = 'none';
                    document.getElementById('btnLoader').style.display = 'inline-block';

                    document.getElementById('loginBtn').disabled = true;

                    document.getElementById('pageLoader').style.display = 'flex';
                });

            }

        });
    </script>
