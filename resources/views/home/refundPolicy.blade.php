@extends('layouts.app')

@section('title', 'Chargeback and Transaction Dispute Policy - Department of Housing For All')

@section('content')
    <main class="w-full bg-slate-100/80 py-4 sm:py-5">
        <div class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 space-y-4">

            <!-- Compact Official Hero Banner -->
            <section class="relative overflow-hidden rounded-2xl shadow-md text-white"
                style="background: radial-gradient(circle at 12% 20%, rgba(125, 211, 252, 0.28), transparent 45%), radial-gradient(circle at 90% 80%, rgba(16, 185, 129, 0.20), transparent 45%), linear-gradient(135deg, #067fd0 0%, #084b8a 52%, #003358 100%);">

                <!-- Top Tricolor Accent Strip -->
                <div class="h-1 w-full"
                    style="background: linear-gradient(90deg, #f97316 0%, #f97316 33.33%, #ffffff 33.33%, #ffffff 66.66%, #16a34a 66.66%, #16a34a 100%);"></div>

                <!-- Subtle Grid Texture -->
                <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
                    style="background-image: linear-gradient(rgba(255,255,255,0.6) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.6) 1px, transparent 1px); background-size: 28px 28px;"></div>

                <div class="relative px-4 py-4 sm:px-6 sm:py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-white/15 border border-white/25 backdrop-blur-sm flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined notranslate text-[25px] text-amber-300" translate="no">gavel</span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white/15 border border-white/25 text-[10px] font-semibold uppercase tracking-wider text-sky-100">
                                    Official Policy
                                </span>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-500/30 border border-rose-300/40 text-[10px] font-semibold uppercase tracking-wider text-rose-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-300"></span>
                                    No Online Chargeback
                                </span>
                            </div>
                            <h1 class="text-lg sm:text-2xl font-extrabold tracking-tight leading-snug notranslate" translate="no">
                                <span class="lang-show-en">Chargeback and Transaction Dispute Policy</span>
                                <span class="lang-show-hi">चार्जबैक एवं लेन-देन विवाद नीति</span>
                            </h1>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0 print:hidden">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white text-[#003358] hover:bg-sky-50 text-xs font-bold shadow-sm transition cursor-pointer">
                            <span class="material-symbols-outlined notranslate text-[16px]" translate="no">print</span>
                            Print
                        </button>
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/30 text-white text-xs font-semibold transition">
                            <span class="material-symbols-outlined notranslate text-[16px]" translate="no">home</span>
                            Home
                        </a>
                    </div>
                </div>
            </section>

            <!-- Compact High-Density 2-Column Main Workspace -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

                <!-- LEFT: Official Statement + Guidelines (7 cols) -->
                <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-4">

                    <!-- Verbatim Official Statement Card -->
                    <article class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex-1 flex flex-col">
                        <div class="h-1 w-full bg-gradient-to-r from-rose-500 via-amber-400 to-sky-600"></div>

                        <div class="p-4 sm:p-5 lg:p-6 space-y-3.5 flex-1">
                            <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                                <h2 class="text-sm sm:text-base font-extrabold text-[#003358] flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-lg bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined notranslate text-[17px]" translate="no">gpp_maybe</span>
                                    </span>
                                    Chargeback and Transaction Dispute Policy
                                </h2>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 hidden sm:inline">
                                    HFA Haryana
                                </span>
                            </div>

                            <!-- Highlighted Primary Rule -->
                            <div class="rounded-xl bg-gradient-to-r from-rose-50 to-amber-50/60 border border-rose-200/80 border-l-4 border-l-rose-600 px-4 py-3">
                                <p class="text-xs sm:text-sm font-bold text-rose-900 leading-relaxed">
                                    Chargebacks and chargeback settlements are not accepted or processed through the website or online portal.
                                </p>
                            </div>

                            <!-- Core Official Paragraphs (exact requested wording) -->
                            <p class="text-xs sm:text-[13.5px] text-slate-700 leading-relaxed">
                                For any dispute, discrepancy, or concern regarding a transaction, customers are requested to contact the concerned department directly through the email address provided below or visit/reach out to the department directly for assistance and resolution.
                            </p>

                            <!-- Inline Email & Department Reference -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 rounded-xl bg-slate-50 border border-slate-200/80 p-3">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="material-symbols-outlined notranslate text-[17px] text-[#067fd0] shrink-0" translate="no">mail</span>
                                    <span class="text-xs text-slate-500 font-semibold shrink-0">Email:</span>
                                    <a href="mailto:director-hfa@hry.gov.in" class="text-xs font-bold text-[#003358] hover:underline truncate">
                                        director-hfa@hry.gov.in
                                    </a>
                                </div>
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="material-symbols-outlined notranslate text-[17px] text-emerald-600 shrink-0" translate="no">apartment</span>
                                    <span class="text-xs text-slate-500 font-semibold shrink-0">Department:</span>
                                    <span class="text-xs font-bold text-slate-900 truncate" title="Department of Housing For All, Government of Haryana">
                                        Housing For All, Haryana
                                    </span>
                                </div>
                            </div>

                            <p class="text-xs sm:text-[13.5px] font-semibold text-[#003358] leading-relaxed flex items-start gap-2">
                                <span class="material-symbols-outlined notranslate text-[18px] text-[#067fd0] shrink-0 mt-0.5" translate="no">verified</span>
                                <span>All transaction-related disputes shall be addressed through the designated grievance redressal mechanism.</span>
                            </p>

                            <!-- Compact Hindi Summary -->
                            <div class="rounded-xl bg-sky-50/70 border border-sky-200/70 px-3.5 py-2.5 text-xs text-slate-700 leading-relaxed notranslate" translate="no">
                                <strong class="text-[#003358]">हिंदी सारांश:</strong>
                                वेबसाइट या ऑनलाइन पोर्टल के माध्यम से चार्जबैक (Chargeback) और चार्जबैक निपटान स्वीकार या प्रोसेस नहीं किए जाते। किसी भी लेन-देन संबंधी विवाद या असंगति के लिए कृपया दिए गए आधिकारिक ईमेल पर अथवा सीधे विभाग कार्यालय में संपर्क करें। सभी विवाद निर्धारित शिकायत निवारण प्रणाली (Grievance Redressal Mechanism) के माध्यम से सुलझाए जाएंगे।
                            </div>
                        </div>
                    </article>

                    <!-- Compact 3-Column Mini Highlights -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="bg-white rounded-xl border border-slate-200/90 p-3.5 shadow-sm flex items-start gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined notranslate text-[18px]" translate="no">credit_card_off</span>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xs font-bold text-slate-900">Final Payment</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">
                                    Confirmed online payments cannot be reversed via bank chargeback.
                                </p>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-slate-200/90 p-3.5 shadow-sm flex items-start gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined notranslate text-[18px]" translate="no">receipt_long</span>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xs font-bold text-slate-900">Keep Proof Ready</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">
                                    Share Application No., UTR / Transaction ID, date &amp; amount.
                                </p>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-slate-200/90 p-3.5 shadow-sm flex items-start gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined notranslate text-[18px]" translate="no">support_agent</span>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xs font-bold text-slate-900">Official Resolution</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">
                                    Double debits or failed deductions are verified via department logs.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Compact Contact & Grievance Desk Card (5 cols) -->
                <aside class="lg:col-span-5 xl:col-span-4 flex flex-col">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex-1 flex flex-col">
                        <div class="px-4 py-3 bg-gradient-to-r from-[#003358] to-[#067fd0] text-white flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="material-symbols-outlined notranslate text-[19px] text-amber-300" translate="no">contact_support</span>
                                <h2 class="text-xs sm:text-sm font-bold tracking-wide truncate">Grievance &amp; Department Desk</h2>
                            </div>
                            <span class="px-2 py-0.5 rounded-full bg-white/15 text-[9.5px] font-semibold uppercase tracking-wider shrink-0">
                                Direct
                            </span>
                        </div>

                        <div class="p-4 sm:p-5 space-y-3 flex-1 flex flex-col justify-between">
                            <div class="space-y-2.5">
                                <!-- Email Card with Copy -->
                                <div class="rounded-xl bg-sky-50/75 border border-sky-200/80 p-3 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-9 h-9 rounded-lg bg-[#067fd0] text-white flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined notranslate text-[19px]" translate="no">mail</span>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-[10px] font-bold uppercase tracking-wider text-sky-700">Official Email</div>
                                            <a href="mailto:director-hfa@hry.gov.in" id="policyEmailText" class="text-xs sm:text-[13px] font-bold text-[#003358] hover:underline truncate block">
                                                director-hfa@hry.gov.in
                                            </a>
                                        </div>
                                    </div>
                                    <button type="button" onclick="copyPolicyEmail(this)"
                                        title="Copy Email"
                                        class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-white hover:bg-sky-100 border border-sky-200 text-[#067fd0] text-[10.5px] font-bold transition cursor-pointer print:hidden">
                                        <span class="material-symbols-outlined notranslate text-[14px]" translate="no">content_copy</span>
                                        <span class="copy-label">Copy</span>
                                    </button>
                                </div>

                                <!-- Department Card -->
                                <div class="rounded-xl bg-emerald-50/70 border border-emerald-200/80 p-3 flex items-start gap-2.5">
                                    <span class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined notranslate text-[19px]" translate="no">apartment</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Department</div>
                                        <p class="text-xs sm:text-[13px] font-bold text-slate-900 leading-snug mt-0.5 notranslate" translate="no">
                                            <span class="lang-show-en">Department of Housing For All, Government of Haryana</span>
                                            <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग, हरियाणा सरकार</span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Address Card -->
                                <div class="rounded-xl bg-amber-50/70 border border-amber-200/80 p-3 flex items-start gap-2.5">
                                    <span class="w-9 h-9 rounded-lg bg-amber-500 text-white flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined notranslate text-[19px]" translate="no">location_on</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Head Office</div>
                                        <p class="text-xs font-semibold text-slate-800 leading-snug mt-0.5">
                                            C-15, Awas Bhawan, Sector 6, Panchkula, Haryana
                                        </p>
                                    </div>
                                </div>

                                <!-- Helpline Pills -->
                                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3 space-y-2">
                                    <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        <span class="inline-flex items-center gap-1">
                                            <span class="material-symbols-outlined notranslate text-[14px] text-emerald-600" translate="no">call</span>
                                            Helpline Numbers
                                        </span>
                                        <span class="text-emerald-700 normal-case font-semibold">Mon–Fri &bull; 9–5</span>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach(['0172-2585852', '0172-2568687', '0172-2567233'] as $phone)
                                            <a href="tel:{{ str_replace('-', '', $phone) }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white hover:bg-sky-50 border border-slate-200 hover:border-sky-300 text-[11px] font-bold text-slate-800 tabular-nums transition">
                                                <span class="material-symbols-outlined notranslate text-[13px] text-[#067fd0]" translate="no">call</span>
                                                {{ $phone }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Compact Actions -->
                            <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-100 print:hidden">
                                <a href="mailto:director-hfa@hry.gov.in"
                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-gradient-to-r from-[#067fd0] to-[#003358] hover:from-[#056fb7] hover:to-[#002847] text-white text-xs font-bold shadow-sm transition">
                                    <span class="material-symbols-outlined notranslate text-[15px]" translate="no">send</span>
                                    Email Us
                                </a>
                                <a href="{{ route('help') }}"
                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                                    <span class="material-symbols-outlined notranslate text-[15px]" translate="no">help</span>
                                    Helpdesk
                                </a>
                            </div>
                        </div>
                    </div>
                </aside>

            </section>

            <!-- Compact Required Details Checklist Strip -->
            <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm px-4 py-3 sm:px-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div class="flex items-center gap-2 text-xs font-bold text-[#003358] shrink-0">
                    <span class="material-symbols-outlined notranslate text-[18px] text-amber-500" translate="no">checklist</span>
                    <span>Include in your email for fast resolution:</span>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold text-slate-700">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="material-symbols-outlined notranslate text-[14px] text-emerald-600" translate="no">check_circle</span>
                        Application / Asset ID
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="material-symbols-outlined notranslate text-[14px] text-emerald-600" translate="no">check_circle</span>
                        Transaction ID / UTR
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="material-symbols-outlined notranslate text-[14px] text-emerald-600" translate="no">check_circle</span>
                        Payment Date &amp; Amount
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="material-symbols-outlined notranslate text-[14px] text-emerald-600" translate="no">check_circle</span>
                        Registered Mobile No.
                    </span>
                </div>
            </section>

        </div>
    </main>

    @include('partials.rightSidebar')
@endsection

@push('scripts')
<script>
    function copyPolicyEmail(btn) {
        const email = 'director-hfa@hry.gov.in';
        const label = btn ? btn.querySelector('.copy-label') : null;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(email).then(function () {
                if (label) {
                    const prev = label.textContent;
                    label.textContent = 'Copied!';
                    setTimeout(function () { label.textContent = prev; }, 1600);
                }
            }).catch(function () {});
        }
    }
</script>
@endpush
