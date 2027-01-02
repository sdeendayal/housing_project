@extends('layouts.app')

@section('title', 'Department of Housing For All - Home')

@section('content')
    {{-- Left Sidebar --}}
    {{-- Main Content --}}
    <main class="w-full">
        <section class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 pt-5 pb-6 lg:pt-6 lg:pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 sm:gap-5 xl:gap-6 items-stretch">
            <!-- LEFT SIDEBAR -->
            <aside class="md:col-span-1 lg:col-span-3 order-2 lg:order-1 flex flex-col">
                <!-- Panel: Latest News -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden flex-1 flex flex-col">

                    <!-- Header -->
                    <div class="bg-gradient-to-r from-sky-600 to-sky-500 text-white px-4 py-2.5 font-semibold text-sm flex items-center justify-between gap-2 shrink-0">

                        <div class="flex items-center gap-2 min-w-0">
                            <span class="material-symbols-outlined notranslate text-[20px] shrink-0" translate="no">
                                campaign
                            </span>
                            <span class="lang-show-en truncate">Latest News</span>
                            <span class="lang-show-hi notranslate truncate" translate="no">नवीनतम समाचार</span>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button"
                                data-scroll-toggle="newsScroller"
                                aria-label="Pause Latest News scroll"
                                aria-pressed="false"
                                title="Pause / Play"
                                class="hfa-scroll-toggle inline-flex items-center justify-center w-6 h-6 rounded-full bg-white/20 hover:bg-white/35 text-white transition cursor-pointer notranslate"
                                translate="no">
                                <span class="material-symbols-outlined text-[15px] leading-none">pause</span>
                            </button>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold tracking-wider bg-white px-2.5 py-0.5 rounded-full text-slate-800 shadow-sm notranslate" translate="no">
                                <span class="relative flex h-2 w-2 shrink-0">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600"></span>
                                </span>
                                LIVE
                            </span>
                        </div>

                    </div>

                    <!-- Scroll Area -->
                    <div class="hfa-scroll-mask relative flex-1 min-h-[300px] lg:min-h-0 overflow-hidden">

                        <ul id="newsScroller"
                            data-seamless-scroll="news"
                            data-scroll-speed="34"
                            class="divide-y divide-slate-100 text-[12.5px] leading-snug absolute inset-x-0 top-0 animate-news-scroll hover:[animation-play-state:paused]">

                            <li class="border-l-2 border-transparent hover:border-emerald-500 hover:bg-emerald-50/40 transition-colors">
                                <a class="flex items-start gap-2.5 px-3 py-2.5 group" href="{{ route('citizen.login') }}">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-emerald-50 text-emerald-600 border border-emerald-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">bolt</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 font-medium group-hover:text-civic-blue transition-colors">
                                        <span class="lang-show-en">Physical Possession Online Apply — User Login</span>
                                        <span class="lang-show-hi notranslate" translate="no">1 मरला प्लॉट का कब्ज़ा ऑनलाइन आवेदन — यूजर लॉगिन से अप्लाई करें</span>
                                    </span>
                                    <span class="hfa-new-pill hfa-new-green mt-0.5 inline-flex items-center rounded-full bg-emerald-600 px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-white leading-none shrink-0 notranslate" translate="no">NEW</span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-start gap-2.5 px-3 py-2.5 group" href="{{ asset('docs/news/Strategy_to_Implement_AHP-PMAY_(U).pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Strategy to implement AHP-PMAY(U) in Haryana-comments/suggestions thereof</span>
                                        <span class="lang-show-hi">हरियाणा में AHP-PMAY(U) लागू करने की रणनीति — टिप्पणियाँ / सुझाव</span>
                                    </span>
                                    <span class="hfa-new-pill hfa-new-red mt-0.5 inline-flex items-center rounded-full bg-rose-600 px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-white leading-none shrink-0 notranslate" translate="no">NEW</span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-start gap-2.5 px-3 py-2.5 group" href="{{ asset('announcement_images/17193400381597606378.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Draw Results of Charki Dadri under <strong class="font-semibold text-slate-800">MMSAY</strong></span>
                                        <span class="lang-show-hi"><strong>MMSAY</strong> के तहत चरखी दादरी के ड्रॉ परिणाम</span>
                                    </span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-start gap-2.5 px-3 py-2.5 group" href="{{ asset('announcement_images/1719340119512277784.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Draw Results of Fatehabad under <strong class="font-semibold text-slate-800">MMSAY</strong></span>
                                        <span class="lang-show-hi"><strong>MMSAY</strong> के तहत फतेहाबाद के ड्रॉ परिणाम</span>
                                    </span>
                                    <span class="hfa-new-pill hfa-new-red mt-0.5 inline-flex items-center rounded-full bg-rose-600 px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-white leading-none shrink-0 notranslate" translate="no">NEW</span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-start gap-2.5 px-3 py-2.5 group" href="{{ asset('announcement_images/17193401541393039896.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Draw Results of Gohana under <strong class="font-semibold text-slate-800">MMSAY</strong></span>
                                        <span class="lang-show-hi"><strong>MMSAY</strong> के तहत गोहाना के ड्रॉ परिणाम</span>
                                    </span>
                                    <span class="hfa-new-pill hfa-new-red mt-0.5 inline-flex items-center rounded-full bg-rose-600 px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-white leading-none shrink-0 notranslate" translate="no">NEW</span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-start gap-2.5 px-3 py-2.5 group" href="{{ asset('announcement_images/17193401961697747858.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Draw Results of Jagadhri under <strong class="font-semibold text-slate-800">MMSAY</strong></span>
                                        <span class="lang-show-hi"><strong>MMSAY</strong> के तहत जगाधरी के ड्रॉ परिणाम</span>
                                    </span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-start gap-2.5 px-3 py-2.5 group" href="{{ asset('announcement_images/1719340231306711584.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Draw Results of Jhajjar under <strong class="font-semibold text-slate-800">MMSAY</strong></span>
                                        <span class="lang-show-hi"><strong>MMSAY</strong> के तहत झज्जर के ड्रॉ परिणाम</span>
                                    </span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-start gap-2.5 px-3 py-2.5 group" href="{{ asset('announcement_images/17193404852005126767.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Draw Results of Rohtak under <strong class="font-semibold text-slate-800">MMSAY</strong></span>
                                        <span class="lang-show-hi"><strong>MMSAY</strong> के तहत रोहतक के ड्रॉ परिणाम</span>
                                    </span>
                                </a>
                            </li>

                        </ul>

                    </div>

                </div>
                <!-- Panel: Data Download -->
                {{-- <div class="bg-white rounded-lg shadow-md border border-slate-200 overflow-hidden">
                    <div class="bg-green-500 text-white px-4 py-3 font-semibold text-sm flex items-center justify-between">

                        <!-- Left Side -->
                        <div class="flex items-center gap-2">

                            <span class="material-symbols-outlined text-[20px]">
                                download
                            </span>

                            <span class="tracking-wide">
                                Data Download
                            </span>

                        </div>

                        <!-- Right Icon -->
                        <span class="material-symbols-outlined text-[18px] opacity-90">
                            cloud_download
                        </span>

                    </div>
                    <ul class="divide-y divide-slate-100 text-sm">
                        <li class="p-3 hover:bg-slate-50">
                            <a class="flex items-start space-x-2" href="#">
                                <span class="text-green-500 mt-0.5">●</span>
                                <span class="text-slate-700 hover:text-civic-blue transition-colors duration-200">List of
                                    Approved <span class="notranslate" translate="no">MMSAY</span>
                                    Beneficiaries</span>
                            </a>
                        </li>
                        <li class="p-3 hover:bg-slate-50">
                            <a class="flex items-start space-x-2" href="#">
                                <span class="text-green-500 mt-0.5">●</span>
                                <span class="text-slate-700 hover:text-civic-blue transition-colors duration-200"><span class="notranslate" translate="no">MMGAY</span>
                                    Progress
                                    Reports</span>
                            </a>
                        </li>
                        <li class="p-3 hover:bg-slate-50">
                            <a class="flex items-start space-x-2" href="#">
                                <span class="text-green-500 mt-0.5">●</span>
                                <div>
                                    <span
                                        class="text-slate-700 hover:text-civic-blue transition-colors duration-200">Application
                                        Forms
                                        Download</span>
                                    <span
                                        class="inline-block bg-red-500 text-white text-[10px] px-1 rounded ml-1">NEW</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div> --}}

            </aside>
            <!-- CENTER AREA -->
            <section class="md:col-span-2 lg:col-span-6 order-1 lg:order-2 flex flex-col gap-5">
                <!-- Scheme Compact Cards -->
                <div class="relative z-30 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">

                    <!-- MMSAY -->
                    @if(Auth::check() && !in_array(Auth::user()->role, ['ews_department', 'ews_user', 'ews_developer']) && Auth::user()->scheme !== 'MMGAY')
                        <div class="relative h-full">
                            <a href="{{ Auth::user()->dashboardRoute() }}"
                                class="hfa-scheme-card hfa-scheme-blue relative h-full bg-blue-50/70 border border-blue-200 rounded-xl p-3.5 sm:p-4 flex items-center gap-3 hover:shadow-lg hover:-translate-y-0.5 hover:bg-blue-50 transition-all duration-300 overflow-hidden">
                                
                                <span class="absolute bottom-0 left-0 w-full h-1 bg-blue-600"></span>

                                <span class="material-symbols-outlined notranslate text-primary text-3xl sm:text-4xl shrink-0" translate="no" style="font-variation-settings: 'FILL' 1;">
                                    apartment
                                </span>

                                <div class="flex flex-col items-start min-w-0">
                                    <div class="text-sm font-bold text-primary leading-tight notranslate" translate="no">
                                        MMSAY
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 text-[7.5px] font-bold tracking-wider uppercase select-none mt-1">
                                        <span class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Dashboard
                                    </span>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="relative group h-full" id="mmsaySchemeGroup">
                            <a href="javascript:void(0)"
                                onclick="toggleSchemeDropdown(event, 'mmsay')"
                                aria-expanded="false"
                                aria-controls="mmsayDropdownMenu"
                                class="hfa-scheme-card hfa-scheme-blue relative h-full bg-surface-container-lowest border border-slate-200/90 rounded-xl p-3.5 sm:p-4 flex items-center gap-3 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:bg-blue-50/70 transition-all duration-300 overflow-hidden cursor-pointer select-none">

                                <!-- Bottom Line -->
                                <span
                                    class="absolute bottom-0 left-0 w-full h-1 bg-blue-200 group-hover:bg-blue-600 transition-all duration-300">
                                </span>

                                <span
                                    class="material-symbols-outlined notranslate text-primary text-3xl sm:text-4xl shrink-0 group-hover:scale-110 transition-transform duration-300"
                                    translate="no"
                                    style="font-variation-settings: 'FILL' 0;">
                                    apartment
                                </span>

                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-bold text-primary flex items-center justify-between">
                                        <span class="notranslate" translate="no">MMSAY</span>
                                        <span id="mmsayMainChevron" class="material-symbols-outlined notranslate text-slate-400 text-[18px] transition-transform duration-300 group-hover:rotate-180" translate="no">
                                            expand_more
                                        </span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 font-medium truncate">Urban Housing</div>
                                </div>

                            </a>

                            <!-- Dropdown -->
                            <div id="mmsayDropdownMenu"
                                class="hfa-scheme-dropdown absolute left-0 top-full mt-2 w-56 max-w-[calc(100vw-2rem)] bg-white rounded-xl shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible translate-y-2 group-hover:translate-y-0 transition-all duration-300 z-[60] overflow-hidden">

                                <a href="{{ route('citizen.login') }}"
                                    class="flex items-center gap-2 px-4 py-3 hover:bg-blue-50 text-sm font-medium text-gray-700 transition-all">

                                    <span class="material-symbols-outlined text-[18px]">
                                        person
                                    </span>

                                    Citizen Login
                                </a>

                                <a href="{{ route('pp.department.login') }}"
                                    class="flex items-center gap-2 px-4 py-3 hover:bg-blue-50 text-sm font-medium text-gray-700 transition-all border-t border-gray-100">

                                    <span class="material-symbols-outlined text-[18px]">
                                        shield_person
                                    </span>

                                    Site Engg Login
                                </a>

                                <a href="{{ route('login') }}"
                                    class="flex items-center gap-2 px-4 py-3 hover:bg-blue-50 text-sm font-medium text-gray-700 transition-all border-t border-gray-100">

                                    <span class="material-symbols-outlined text-[18px]">
                                        business
                                    </span>

                                    Department Login
                                </a>

                                {{-- <a href="{{ route('pp.dtp.login') }}"
                                    class="flex items-center gap-2 px-4 py-3 hover:bg-blue-50 text-sm font-medium text-gray-700 transition-all border-t border-gray-100">

                                    <span class="material-symbols-outlined text-[18px]">
                                        account_balance
                                    </span>

                                    STP Login
                                </a> --}}

                            </div>

                        </div>
                    @endif



                    <!-- MMGAY -->
                    @if(Auth::check() && (Auth::user()->scheme === 'MMGAY' || Auth::user()->role === 'villager'))
                        <div class="relative h-full">
                            <a href="{{ Auth::user()->dashboardRoute() }}"
                                class="hfa-scheme-card hfa-scheme-green relative h-full bg-green-50/70 border border-green-200 rounded-xl p-3.5 sm:p-4 flex items-center gap-3 hover:shadow-lg hover:-translate-y-0.5 hover:bg-green-50 transition-all duration-300 overflow-hidden">
                                
                                <span class="absolute bottom-0 left-0 w-full h-1 bg-green-600"></span>

                                <span class="material-symbols-outlined notranslate text-secondary text-3xl sm:text-4xl shrink-0" translate="no" style="font-variation-settings: 'FILL' 1;">
                                    domain
                                </span>

                                <div class="flex flex-col items-start min-w-0">
                                    <div class="text-sm font-bold text-primary leading-tight notranslate" translate="no">
                                        MMGAY
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 text-[7.5px] font-bold tracking-wider uppercase select-none mt-1">
                                        <span class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Dashboard
                                    </span>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="relative group h-full" id="mmgaySchemeGroup">
                            <a href="javascript:void(0)"
                                onclick="toggleSchemeDropdown(event, 'mmgay')"
                                aria-expanded="false"
                                aria-controls="mmgayDropdownMenu"
                                class="hfa-scheme-card hfa-scheme-green relative h-full bg-surface-container-lowest border border-slate-200/90 rounded-xl p-3.5 sm:p-4 flex items-center gap-3 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:bg-green-50/70 transition-all duration-300 overflow-hidden cursor-pointer select-none">

                                <!-- Bottom Line -->
                                <span
                                    class="absolute bottom-0 left-0 w-full h-1 bg-green-200 group-hover:bg-green-600 transition-all duration-300">
                                </span>

                                <span
                                    class="material-symbols-outlined notranslate text-secondary text-3xl sm:text-4xl shrink-0 group-hover:scale-110 transition-transform duration-300"
                                    translate="no"
                                    style="font-variation-settings: 'FILL' 0;">
                                    domain
                                </span>

                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-bold text-primary flex items-center justify-between">
                                        <span class="notranslate" translate="no">MMGAY</span>
                                        <span id="mmgayMainChevron" class="material-symbols-outlined notranslate text-slate-400 text-[18px] transition-transform duration-300 group-hover:rotate-180" translate="no">
                                            expand_more
                                        </span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 font-medium truncate">Gramin Awas</div>
                                </div>

                            </a>

                            <!-- Dropdown -->
                            <div id="mmgayDropdownMenu"
                                class="hfa-scheme-dropdown absolute left-0 top-full mt-2 w-56 max-w-[calc(100vw-2rem)] bg-white rounded-xl shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible translate-y-2 group-hover:translate-y-0 transition-all duration-300 z-[60] overflow-hidden">

                                <a href="{{ route('mmgav.villager.login') }}"
                                    class="flex items-center gap-2 px-4 py-3 hover:bg-green-50 text-sm font-medium text-gray-700 transition-all">

                                    <span class="material-symbols-outlined text-[18px]">
                                        person
                                    </span>

                                    Applicant Login
                                </a>

                                <a href="{{ route('mmgay.bdo.login') }}"
                                    class="flex items-center gap-2 px-4 py-3 hover:bg-green-50 text-sm font-medium text-gray-700 transition-all border-t border-gray-100">

                                    <span class="material-symbols-outlined text-[18px]">
                                        shield_person
                                    </span>

                                    BDPO Login
                                </a>

                                <a href="{{ route('mmgay.login') }}"
                                    class="flex items-center gap-2 px-4 py-3 hover:bg-green-50 text-sm font-medium text-gray-700 transition-all border-t border-gray-100">

                                    <span class="material-symbols-outlined text-[18px]">
                                        business
                                    </span>

                                    Officer Login
                                </a>

                            </div>

                        </div>
                    @endif


                    <!-- EWS -->
                    @if(Auth::check() && in_array(Auth::user()->role, ['ews_department', 'ews_user', 'ews_developer']))
                        <div class="relative h-full">
                            <a href="{{ Auth::user()->dashboardRoute() }}"
                                class="hfa-scheme-card hfa-scheme-orange relative h-full bg-orange-50/70 border border-orange-200 rounded-xl p-3.5 sm:p-4 flex items-center gap-3 hover:shadow-lg hover:-translate-y-0.5 hover:bg-orange-50 transition-all duration-300 overflow-hidden">
                                
                                <span class="absolute bottom-0 left-0 w-full h-1 bg-orange-600"></span>

                                <span class="material-symbols-outlined notranslate text-on-tertiary-container text-3xl sm:text-4xl shrink-0" translate="no" style="font-variation-settings: 'FILL' 1;">
                                    foundation
                                </span>

                                <div class="flex flex-col items-start min-w-0">
                                    <div class="text-sm font-bold text-primary leading-tight notranslate" translate="no">
                                        EWS
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 text-[7.5px] font-bold tracking-wider uppercase select-none mt-1">
                                        <span class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Dashboard
                                    </span>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="relative group h-full" id="ewsSchemeGroup">
                            <a href="javascript:void(0)"
                                id="ewsSchemeCardBtn"
                                onclick="toggleEwsDropdown(event)"
                                class="hfa-scheme-card hfa-scheme-orange relative h-full bg-surface-container-lowest border border-slate-200/90 rounded-xl p-3.5 sm:p-4 flex items-center gap-3 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:bg-orange-50/70 transition-all duration-300 overflow-hidden cursor-pointer select-none">

                                <!-- Bottom Line -->
                                <span
                                    class="absolute bottom-0 left-0 w-full h-1 bg-orange-200 group-hover:bg-orange-600 transition-all duration-300">
                                </span>

                                <span
                                    class="material-symbols-outlined notranslate text-on-tertiary-container text-3xl sm:text-4xl shrink-0 group-hover:scale-110 transition-transform duration-300"
                                    translate="no"
                                    style="font-variation-settings: 'FILL' 0;">
                                    foundation
                                </span>

                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-bold text-primary flex items-center justify-between">
                                        <span class="notranslate" translate="no">EWS</span>
                                        <span class="material-symbols-outlined notranslate text-slate-400 text-[18px] transition-transform duration-300 group-hover:rotate-180" translate="no" id="ewsMainChevron">
                                            expand_more
                                        </span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 font-medium truncate">Flats &amp; Plots</div>
                                </div>

                            </a>

                            <!-- Dropdown -->
                            <div id="ewsDropdownMenu"
                                class="ews-dropdown absolute left-0 sm:left-auto sm:right-0 top-full mt-2 w-64 max-w-[calc(100vw-2rem)] bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-200/90 opacity-0 invisible group-hover:opacity-100 group-hover:visible translate-y-2 group-hover:translate-y-0 transition-all duration-300 z-50 overflow-hidden">

                                <!-- Header Tag -->
                                <div class="px-3.5 py-2.5 bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent border-b border-orange-100 flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                                        <span class="text-[11px] font-bold tracking-wider text-orange-950 uppercase">EWS Category</span>
                                    </div>
                                    <span class="text-[9.5px] font-semibold text-orange-800 bg-orange-100/90 border border-orange-200 px-1.5 py-0.5 rounded-md">
                                        Select Type
                                    </span>
                                </div>

                                <div class="p-2 space-y-1">
                                    <!-- Option 1: Flats -->
                                    <div class="rounded-xl border border-transparent transition-all duration-200" id="ewsFlatsContainer">
                                        <button type="button"
                                            id="ewsFlatsBtn"
                                            onclick="toggleEwsFlats(event)"
                                            class="w-full flex items-center justify-between p-2.5 rounded-xl hover:bg-orange-50/80 transition-all duration-200 text-left group/flat cursor-pointer focus:outline-none">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center shrink-0 group-hover/flat:scale-105 transition-transform duration-200">
                                                    <span class="material-symbols-outlined text-[19px]">apartment</span>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-bold text-slate-800 group-hover/flat:text-orange-700 flex items-center gap-1.5">
                                                        <span>Flats</span>
                                                        <span class="text-[9px] font-semibold bg-emerald-100 text-emerald-800 px-1.5 py-0.2 rounded-full leading-tight">4 Portals</span>
                                                    </div>
                                                    <div class="text-[10.5px] text-slate-500">Citizen • Developer • STP • Dept/TCP</div>
                                                </div>
                                            </div>
                                            <span id="ewsFlatsChevron" class="material-symbols-outlined text-slate-400 group-hover/flat:text-orange-600 text-[18px] transition-transform duration-300">
                                                expand_more
                                            </span>
                                        </button>

                                        <!-- Nested Logins for Flats -->
                                        <div id="ewsFlatsSubmenu" class="hidden pl-2 pr-1 pt-1 pb-1 space-y-1 border-l-2 border-orange-300 ml-5 my-1 transition-all duration-300">
                                            <!-- Citizen Login -->
                                            <a href="{{ route('ews.citizen.login') }}"
                                                class="flex items-center justify-between px-2.5 py-2 rounded-lg hover:bg-orange-50 text-slate-700 hover:text-orange-950 transition-all text-xs font-medium group/item">
                                                <div class="flex items-center gap-2">
                                                    <span class="material-symbols-outlined text-blue-600 text-[17px]">person</span>
                                                    <span>Citizen Login</span>
                                                </div>
                                                <span class="material-symbols-outlined text-slate-300 group-hover/item:text-orange-600 text-sm group-hover/item:translate-x-0.5 transition-transform">chevron_right</span>
                                            </a>

                                            <!-- Developer Login -->
                                            <a href="{{ route('ews.developer.login') }}"
                                                class="flex items-center justify-between px-2.5 py-2 rounded-lg hover:bg-orange-50 text-slate-700 hover:text-orange-950 transition-all text-xs font-medium border-t border-slate-100/60 group/item">
                                                <div class="flex items-center gap-2">
                                                    <span class="material-symbols-outlined text-purple-600 text-[17px]">engineering</span>
                                                    <span>Developer Login</span>
                                                </div>
                                                <span class="material-symbols-outlined text-slate-300 group-hover/item:text-orange-600 text-sm group-hover/item:translate-x-0.5 transition-transform">chevron_right</span>
                                            </a>

                                            <!-- STP Login -->
                                            <a href="{{ route('ews.stp.login') }}"
                                                class="flex items-center justify-between px-2.5 py-2 rounded-lg hover:bg-orange-50 text-slate-700 hover:text-orange-950 transition-all text-xs font-medium border-t border-slate-100/60 group/item">
                                                <div class="flex items-center gap-2">
                                                    <span class="material-symbols-outlined text-amber-600 text-[17px]">account_balance</span>
                                                    <span>STP Login</span>
                                                </div>
                                                <span class="material-symbols-outlined text-slate-300 group-hover/item:text-orange-600 text-sm group-hover/item:translate-x-0.5 transition-transform">chevron_right</span>
                                            </a>

                                            <!-- Department / TCP Login -->
                                            <a href="{{ route('ews.department.login') }}"
                                                class="flex items-center justify-between px-2.5 py-2 rounded-lg hover:bg-orange-50 text-slate-700 hover:text-orange-950 transition-all text-xs font-medium border-t border-slate-100/60 group/item">
                                                <div class="flex items-center gap-2">
                                                    <span class="material-symbols-outlined text-emerald-600 text-[17px]">business</span>
                                                    <span>Department / TCP Login</span>
                                                </div>
                                                <span class="material-symbols-outlined text-slate-300 group-hover/item:text-orange-600 text-sm group-hover/item:translate-x-0.5 transition-transform">chevron_right</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Option 2: Plots -->
                                    <div class="rounded-xl border border-transparent transition-all duration-200">
                                        <button type="button"
                                            onclick="showEwsPlotsAlert(event)"
                                            class="w-full flex items-center justify-between p-2.5 rounded-xl hover:bg-amber-50/80 transition-all duration-200 text-left group/plot cursor-pointer focus:outline-none">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 group-hover/plot:scale-105 transition-transform duration-200">
                                                    <span class="material-symbols-outlined text-[19px]">landscape</span>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-bold text-slate-800 group-hover/plot:text-amber-800 flex items-center gap-1.5">
                                                        <span>Plots</span>
                                                        <span class="inline-flex items-center gap-1 text-[9px] font-semibold bg-amber-100 text-amber-800 px-1.5 py-0.2 rounded-full border border-amber-200 leading-tight">
                                                            <span class="w-1 h-1 rounded-full bg-amber-500 animate-pulse"></span>
                                                            Notice
                                                        </span>
                                                    </div>
                                                    <div class="text-[10.5px] text-slate-500">Scheme Info &amp; Status</div>
                                                </div>
                                            </div>
                                            <span class="material-symbols-outlined text-slate-400 group-hover/plot:text-amber-600 text-[18px] group-hover/plot:scale-110 transition-transform">
                                                info
                                            </span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Footer Helper -->
                                <div class="px-3 py-1.5 bg-slate-50/80 border-t border-slate-100 text-center">
                                    <span class="text-[10px] text-slate-500 font-medium flex items-center justify-center gap-1">
                                        <span class="material-symbols-outlined notranslate text-slate-400 text-[13px]" translate="no">verified_user</span>
                                        <span class="notranslate" translate="no">
                                            <span class="lang-show-en">Department of Housing For All, Haryana</span>
                                            <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग, हरियाणा</span>
                                        </span>
                                    </span>
                                </div>

                            </div>

                        </div>
                    @endif

                </div>

                <!-- Main Visual / Carousel Area -->
                <div
                    class="relative z-10 flex-1 flex flex-col bg-white rounded-2xl shadow-sm border border-slate-200/90 p-2 sm:p-3 overflow-hidden">

                    <div class="relative w-full flex-1 flex items-center overflow-hidden rounded-xl bg-slate-50 group">

                        <!-- Silky Cross-Fade Banner Stage -->
                        <div id="slider" class="relative w-full aspect-[16/9] max-h-[540px] rounded-xl overflow-hidden bg-slate-50">
                            @forelse ($banners as $banner)
                                <div class="hfa-hero-slide absolute inset-0 flex items-center justify-center bg-slate-50 {{ $loop->first ? 'is-active' : '' }}">
                                    <img src="{{ !empty($banner->image) ? asset('uploads/banner/' . $banner->image) : asset('banner.jpeg') }}"
                                        class="w-full h-full rounded-xl object-contain"
                                        @if($loop->first) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif
                                        alt="{{ $banner->title ?? 'Banner' }}">
                                </div>
                            @empty
                                <div class="hfa-hero-slide absolute inset-0 flex items-center justify-center bg-slate-50 is-active">
                                    <img src="{{ asset('banner.jpeg') }}"
                                        class="w-full h-full rounded-xl object-contain"
                                        fetchpriority="high" decoding="async"
                                        alt="Default Banner">
                                </div>
                            @endforelse
                        </div>

                        <style>
                            .hfa-hero-slide {
                                opacity: 0;
                                z-index: 0;
                                pointer-events: none;
                                transform: scale(1.03);
                                transition:
                                    opacity 1.35s cubic-bezier(0.22, 1, 0.36, 1),
                                    transform 4.2s cubic-bezier(0.22, 1, 0.36, 1);
                                will-change: opacity, transform;
                            }
                            .hfa-hero-slide.is-active {
                                opacity: 1;
                                z-index: 1;
                                pointer-events: auto;
                                transform: scale(1);
                            }
                            @media (prefers-reduced-motion: reduce) {
                                .hfa-hero-slide {
                                    transform: none !important;
                                    transition: opacity 0.35s ease !important;
                                }
                            }
                        </style>

                    </div>

                </div>
            </section>
            <!-- RIGHT SIDEBAR -->
            <aside class="md:col-span-1 lg:col-span-3 order-3 lg:order-3 flex flex-col">
                <!-- Panel: Policy / Guidelines -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden flex-1 flex flex-col">

                    <div class="bg-gradient-to-r from-sky-600 to-sky-500 text-white px-4 py-2.5 font-semibold text-sm flex items-center justify-between gap-2 shrink-0">

                        <div class="flex items-center gap-2 min-w-0">
                            <span class="material-symbols-outlined notranslate text-[20px] shrink-0" translate="no">
                                policy
                            </span>
                            <span class="truncate notranslate" translate="no">
                                <span class="lang-show-en">Policy / Guidelines</span>
                                <span class="lang-show-hi">नीतियाँ / दिशानिर्देश</span>
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button"
                                data-scroll-toggle="policyScroller"
                                aria-label="Pause Policy / Guidelines scroll"
                                aria-pressed="false"
                                title="Pause / Play"
                                class="hfa-scroll-toggle inline-flex items-center justify-center w-6 h-6 rounded-full bg-white/20 hover:bg-white/35 text-white transition cursor-pointer notranslate"
                                translate="no">
                                <span class="material-symbols-outlined text-[15px] leading-none">pause</span>
                            </button>
                            <span class="text-[10.5px] font-semibold bg-white/20 px-2 py-0.5 rounded-full notranslate" translate="no">
                                Docs
                            </span>
                        </div>

                    </div>

                    <!-- Scroll Container -->
                    <div class="hfa-scroll-mask relative flex-1 min-h-[300px] lg:min-h-0 overflow-hidden">

                        <ul id="policyScroller"
                            data-seamless-scroll="policy"
                            data-scroll-speed="30"
                            class="divide-y divide-slate-100 text-[12.5px] leading-snug absolute inset-x-0 top-0 animate-news-scroll hover:[animation-play-state:paused]">

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-center gap-2.5 px-3 py-2.5 no-underline group" href="{{ asset('docs/news/_Hindi_ARHC_Scheme_Guideline.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Redesignation of Department of Housing for All</span>
                                        <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग का पुन:नामकरण</span>
                                    </span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-emerald-500 hover:bg-emerald-50/40 transition-colors">
                                <a class="flex items-center gap-2.5 px-3 py-2.5 no-underline group" href="https://pmayg.dord.gov.in/" target="_blank" rel="noopener noreferrer">
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-emerald-50 text-emerald-600 border border-emerald-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">cottage</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 font-medium group-hover:text-emerald-700 transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Pradhan Mantri Awaas Yojana (Gramin)</span>
                                        <span class="lang-show-hi">प्रधानमंत्री आवास योजना (ग्रामीण)</span>
                                    </span>
                                    <span class="material-symbols-outlined notranslate text-slate-400 group-hover:text-emerald-600 text-[15px] shrink-0 transition-colors" translate="no">
                                        open_in_new
                                    </span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-center gap-2.5 px-3 py-2.5 no-underline group" href="{{ asset('docs/news/Final_English_ARHC_User_Guide_12Oct2020.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Affordable Rental Housing Complexes</span>
                                        <span class="lang-show-hi">किफायती किराया आवास परिसर (ARHC)</span>
                                    </span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-center gap-2.5 px-3 py-2.5 no-underline group" href="https://pmaymis.gov.in/pmaymis2_2024/PMAY_SURVEY/Applicant_Login.aspx" target="_blank" rel="noopener noreferrer">
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-sky-50 text-sky-600 border border-sky-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">apartment</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 font-medium group-hover:text-sky-700 transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Pradhan Mantri Awaas Yojana (Urban)</span>
                                        <span class="lang-show-hi">प्रधानमंत्री आवास योजना (शहरी)</span>
                                    </span>
                                    <span class="material-symbols-outlined notranslate text-slate-400 group-hover:text-sky-600 text-[15px] shrink-0 transition-colors" translate="no">
                                        open_in_new
                                    </span>
                                </a>
                            </li>

                            <li class="border-l-2 border-transparent hover:border-sky-500 hover:bg-sky-50/40 transition-colors">
                                <a class="flex items-center gap-2.5 px-3 py-2.5 no-underline group" href="https://hfa.haryana.gov.in/docs/news/MMGAY.pdf" target="_blank" rel="noopener noreferrer">
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 border border-rose-200/70">
                                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">picture_as_pdf</span>
                                    </span>
                                    <span class="flex-1 min-w-0 text-slate-700 group-hover:text-civic-blue transition-colors notranslate" translate="no">
                                        <span class="lang-show-en">Mukhya Mantri Gramin Awas Yojana</span>
                                        <span class="lang-show-hi">मुख्यमंत्री ग्रामीण आवास योजना</span>
                                    </span>
                                </a>
                            </li>

                        </ul>

                    </div>

                </div>
                <!-- Panel: Citizen Services -->
                {{-- <div class="bg-white rounded-lg shadow-md border border-slate-200 overflow-hidden">
                    <div class="bg-green-500 text-white px-4 py-3 font-semibold text-sm flex items-center justify-between">

                        <div class="flex items-center gap-2">

                            <!-- Left Icon -->
                            <span class="material-symbols-outlined text-[20px]">
                                support_agent
                            </span>

                            <span class="tracking-wide">
                                Citizen Services: Docs
                            </span>

                        </div>

                        <!-- Right Icon -->
                        <span class="material-symbols-outlined text-[18px] opacity-90">
                            description
                        </span>

                    </div>
                    <ul class="divide-y divide-slate-100 text-sm">
                        <li class="p-3 hover:bg-slate-50">
                            <a class="flex items-start space-x-2" href="#">
                                <span class="text-green-500 mt-0.5">●</span>
                                <span class="text-slate-700 hover:text-civic-blue">Citizen Charter</span>
                            </a>
                        </li>
                        <li class="p-3 hover:bg-slate-50">
                            <a class="flex items-start space-x-2" href="#">
                                <span class="text-green-500 mt-0.5">●</span>
                                <span class="text-slate-700 hover:text-civic-blue">Housing Scheme Dashboard</span>
                            </a>
                        </li>
                        <li class="p-3 hover:bg-slate-50">
                            <a class="flex items-start space-x-2" href="#">
                                <span class="text-green-500 mt-0.5">●</span>
                                <span class="text-slate-700 hover:text-civic-blue"><span
                                        class="text-red-500 font-semibold">PROCEDURE</span> for Application</span>
                            </a>
                        </li>
                        <li class="p-3 hover:bg-slate-50">
                            <a class="flex items-start space-x-2" href="#">
                                <span class="text-green-500 mt-0.5">●</span>
                                <span class="text-slate-700 hover:text-civic-blue"><span
                                        class="text-red-500 font-semibold">CHECKLIST</span> of required documents</span>
                            </a>
                        </li>
                    </ul>
                </div> --}}
            </aside>
            </div>
        </section>

        <!-- Full-Width What's New Section -->
        <section class="hfa-reveal w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 pb-8 lg:pb-10">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden">
                <div class="px-4 sm:px-6 py-3 bg-gradient-to-r from-slate-50 via-blue-50/50 to-slate-50 border-b border-slate-200/80 flex flex-wrap justify-between items-center gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-sky-100 text-sky-600">
                            <span class="material-symbols-outlined notranslate text-[19px]" translate="no">
                                notifications_active
                            </span>
                        </span>
                        <h3 class="text-sm sm:text-[15px] font-bold text-primary uppercase tracking-wide">
                            What's New
                        </h3>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-sky-700 bg-sky-50 border border-sky-200/80 px-2.5 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                        Latest Updates
                    </span>
                </div>

                <div class="divide-y divide-slate-100 max-h-56 overflow-y-auto custom-scroll">
                    <div class="p-4 sm:px-6 sm:py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-start sm:items-center gap-3 min-w-0">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-red-50 text-red-500 shrink-0 mt-0.5 sm:mt-0">
                                <span class="material-symbols-outlined notranslate text-[20px]" translate="no">campaign</span>
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="pp-scheme-new-badge-sm text-[9px] px-1.5 py-0.5">NEW</span>
                                    <span class="text-[11px] font-medium text-slate-500">{{ now()->format('d M, Y') }}</span>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-800 font-medium leading-relaxed">
                                    <span class="lang-show-en">Physical Possession Application Portal is now live.</span>
                                    <span class="lang-show-hi notranslate" translate="no">1 मरला प्लॉट का कब्ज़ा आवेदन पोर्टल अब लाइव है।</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 shrink-0 pl-12 md:pl-0">
                            <a href="{{ route('citizen.login') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold shadow-sm transition">
                                <span class="material-symbols-outlined notranslate text-[16px]" translate="no">person</span>
                                User Login
                            </a>
                            <a href="{{ route('pp.department.login') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white hover:bg-sky-50 text-sky-700 border border-sky-200 text-xs font-semibold transition">
                                <span class="material-symbols-outlined notranslate text-[16px]" translate="no">shield_person</span>
                                Site Engg Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about-department" class="hfa-reveal scroll-mt-24 relative py-6 lg:py-8 bg-gradient-to-b from-slate-100/70 via-sky-50/40 to-white border-t border-slate-200/60 overflow-hidden">
            <div class="hfa-about-deco pointer-events-none absolute -top-32 left-1/4 h-72 w-72 rounded-full bg-sky-300/20 blur-3xl" aria-hidden="true"></div>
            <div class="hfa-about-deco pointer-events-none absolute -bottom-32 right-1/4 h-72 w-72 rounded-full bg-emerald-300/15 blur-3xl" aria-hidden="true"></div>

            <div class="relative w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12">

                <!-- Luminous Gradient Outer Border Frame -->
                <div class="hfa-charter-frame relative rounded-[22px] sm:rounded-[26px] p-[1.5px] shadow-[0_18px_45px_-16px_rgba(0,43,77,0.25)] hover:shadow-[0_24px_60px_-14px_rgba(6,127,208,0.3)] transition-shadow duration-500">

                    <div class="relative overflow-hidden rounded-[21px] sm:rounded-[24.5px] bg-white">

                        <!-- Compact Royal Sapphire Executive Header Band -->
                        <div class="hfa-charter-head relative overflow-hidden px-5 pt-4 pb-8 sm:px-8 sm:pt-5 sm:pb-9 text-center"
                            style="background: linear-gradient(120deg, #001f3a 0%, #023b6b 45%, #055d9e 82%, #076fb8 100%);">

                            <!-- Subtle Blueprint Grid + Ambient Lights -->
                            <div class="hfa-about-deco pointer-events-none absolute inset-0 opacity-[0.07]"
                                style="background-image: linear-gradient(rgba(255,255,255,0.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.8) 1px, transparent 1px); background-size: 32px 32px;" aria-hidden="true"></div>
                            <div class="hfa-about-deco pointer-events-none absolute -left-20 -top-20 h-48 w-48 rounded-full bg-sky-300/30 blur-3xl" aria-hidden="true"></div>
                            <div class="hfa-about-deco pointer-events-none absolute -right-20 -bottom-20 h-48 w-48 rounded-full bg-amber-300/20 blur-3xl" aria-hidden="true"></div>
                            <div class="hfa-about-deco hfa-charter-sweep pointer-events-none absolute inset-y-0 w-1/3 bg-gradient-to-r from-transparent via-white/[0.08] to-transparent" aria-hidden="true"></div>

                            <!-- Top Badge (exact original label) -->
                            <div class="relative z-10 mb-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/[0.12] border border-white/25 backdrop-blur-md px-3.5 py-1 text-[10.5px] font-bold uppercase tracking-[0.12em] text-amber-200 shadow-sm notranslate" translate="no">
                                    <span class="material-symbols-outlined text-[13px] text-amber-300">apartment</span>
                                    <span class="lang-show-en">About Department</span>
                                    <span class="lang-show-hi">विभाग के बारे में</span>
                                </span>
                            </div>

                            <!-- Heading (metallic white, safe Hindi matra padding) -->
                            <h2 class="relative z-10 hfa-charter-title text-xl sm:text-2xl lg:text-[26px] font-extrabold leading-[1.35] pt-0.5 tracking-tight notranslate" translate="no">
                                <span class="lang-show-en">Department of Housing For All</span>
                                <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग</span>
                            </h2>

                            <!-- Ornamental Gold / Tricolor Diamond Divider -->
                            <div class="relative z-10 flex items-center justify-center gap-2.5 mt-2" aria-hidden="true">
                                <span class="h-[1.5px] w-14 sm:w-24 rounded-full bg-gradient-to-r from-transparent via-orange-400 to-amber-200"></span>
                                <span class="relative flex h-2.5 w-2.5 items-center justify-center">
                                    <span class="h-2 w-2 rotate-45 rounded-[1.5px] bg-gradient-to-br from-amber-200 via-yellow-300 to-orange-400 shadow-[0_0_10px_rgba(251,191,36,0.8)]"></span>
                                </span>
                                <span class="h-[1.5px] w-14 sm:w-24 rounded-full bg-gradient-to-l from-transparent via-emerald-400 to-amber-200"></span>
                            </div>

                            <!-- Bottom Tricolor Micro-Rim -->
                            <div class="hfa-about-deco pointer-events-none absolute bottom-0 inset-x-0 h-[3px]"
                                style="background: linear-gradient(90deg, #f97316 0%, #f97316 33.33%, #ffffff 33.33%, #ffffff 66.66%, #16a34a 66.66%, #16a34a 100%);" aria-hidden="true"></div>
                        </div>

                        <!-- Overlapping Framed Charter Content Stage -->
                        <div class="relative bg-gradient-to-b from-white via-[#fafcff] to-slate-50/80 px-4 sm:px-7 lg:px-10 pb-5 sm:pb-7">

                            <div class="relative -mt-5 max-w-6xl mx-auto rounded-2xl bg-white/95 backdrop-blur-md border border-slate-200/80 shadow-[0_12px_32px_-14px_rgba(0,43,77,0.16)] px-5 py-5 sm:px-8 sm:py-6 lg:px-10 lg:py-7 overflow-hidden">

                                <!-- Subtle Centered Official Emblem Watermark -->
                                <img src="{{ asset('Haryana_emblem.png') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="hfa-about-deco hfa-charter-seal pointer-events-none select-none absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-52 sm:w-64 opacity-[0.045] object-contain" />

                                <!-- Corner Architectural Brackets (Gazette / Charter Frame) -->
                                <span class="hfa-about-deco pointer-events-none absolute top-3 left-3 w-5 h-5 border-t-2 border-l-2 border-[#067fd0]/65 rounded-tl-md" aria-hidden="true"></span>
                                <span class="hfa-about-deco pointer-events-none absolute top-3 right-3 w-5 h-5 border-t-2 border-r-2 border-amber-500/65 rounded-tr-md" aria-hidden="true"></span>
                                <span class="hfa-about-deco pointer-events-none absolute bottom-3 left-3 w-5 h-5 border-b-2 border-l-2 border-emerald-600/65 rounded-bl-md" aria-hidden="true"></span>
                                <span class="hfa-about-deco pointer-events-none absolute bottom-3 right-3 w-5 h-5 border-b-2 border-r-2 border-[#003358]/65 rounded-br-md" aria-hidden="true"></span>

                                <!-- Exact Original Paragraph (pure EN / HI toggle) -->
                                <p class="relative z-10 text-[14.5px] sm:text-[16px] text-slate-700 leading-[1.95] sm:leading-[2.05] tracking-[0.01em] text-left sm:text-justify font-normal notranslate" translate="no">
                                    <span class="lang-show-en">
                                        Hon’ble Chief Minister-cum-Finance Minister, Haryana in the Budget
                                        Speech of the financial year 2020–2021 on 28.02.2020 had stated
                                        that there will be a department namely
                                        <strong class="font-bold text-[#003358] bg-gradient-to-r from-sky-50 to-amber-50/70 px-2 py-0.5 rounded-md border border-sky-200/80 shadow-xs">‘Department of Housing for All’</strong>
                                        by subsuming various housing schemes currently undertaken by
                                        several departments like housing scheme for BPL/EWS by Housing
                                        Board Haryana, Pradhan Mantri Awas Yojna-Urban, Rajiv Awas
                                        Yojna by Department of Urban Local Bodies, Pradhan Mantri
                                        Awas Yojna-Gramin by Department of Rural Development,
                                        Housing Advance Scheme for registered construction worker by
                                        Haryana Building and Other Construction Worker Welfare Board,
                                        Ashiana Scheme by Haryana Shehri Vikas Pradhikaran,
                                        Dr. B. R. Ambedkar Awas Navinikaran Yojna for house repair by
                                        Department of SC &amp; BC Welfare. The Legislative Assembly has
                                        accorded consent in this regard.
                                    </span>
                                    <span class="lang-show-hi">
                                        हरियाणा के माननीय मुख्यमंत्री-सह-वित्त मंत्री ने वित्तीय वर्ष 2020–2021 के बजट
                                        भाषण में दिनांक 28.02.2020 को कहा था कि विभिन्न विभागों द्वारा वर्तमान में
                                        संचालित आवास योजनाओं—जैसे हाउसिंग बोर्ड हरियाणा की BPL/EWS आवास योजना,
                                        शहरी स्थानीय निकाय विभाग की प्रधानमंत्री आवास योजना-शहरी व राजीव आवास योजना,
                                        ग्रामीण विकास विभाग की प्रधानमंत्री आवास योजना-ग्रामीण, हरियाणा भवन एवं अन्य
                                        सन्निर्माण कर्मकार कल्याण बोर्ड की पंजीकृत निर्माण श्रमिकों हेतु हाउसिंग एडवांस
                                        योजना, हरियाणा शहरी विकास प्राधिकरण की आशियाना योजना, तथा अनुसूचित जाति एवं
                                        पिछड़ा वर्ग कल्याण विभाग की मकान मरम्मत हेतु डॉ. बी. आर. अम्बेडकर आवास
                                        नवीनीकरण योजना—को समाहित कर
                                        <strong class="font-bold text-[#003358] bg-gradient-to-r from-sky-50 to-amber-50/70 px-2 py-0.5 rounded-md border border-sky-200/80 shadow-xs">‘हाउसिंग फॉर ऑल विभाग’</strong>
                                        नाम से एक विभाग बनाया जाएगा। इस संबंध में विधानसभा द्वारा सहमति प्रदान की गई है।
                                    </span>
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </section>

        <style>
            .hfa-charter-frame {
                background: linear-gradient(135deg, #f97316, #38bdf8, #003358, #10b981, #fbbf24, #f97316);
                background-size: 300% 300%;
                animation: hfaCharterBorder 10s ease infinite;
            }
            .hfa-charter-title {
                background: linear-gradient(180deg, #ffffff 0%, #e0f2fe 85%, #bae6fd 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.3));
            }
            .hfa-charter-sweep {
                animation: hfaCharterSweep 8s ease-in-out infinite;
            }
            .hfa-charter-seal {
                animation: hfaCharterSeal 7s ease-in-out infinite;
            }
            @keyframes hfaCharterBorder {
                0%, 100% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
            }
            @keyframes hfaCharterSweep {
                0% { transform: translateX(-140%) skewX(-18deg); }
                55%, 100% { transform: translateX(430%) skewX(-18deg); }
            }
            @keyframes hfaCharterSeal {
                0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.045; }
                50% { transform: translate(-50%, -50%) scale(1.04); opacity: 0.07; }
            }
            @media (prefers-reduced-motion: reduce) {
                .hfa-charter-frame,
                .hfa-charter-sweep,
                .hfa-charter-seal {
                    animation: none !important;
                }
            }
            html.hfa-high-contrast .hfa-charter-frame {
                background: #ffea00 !important;
                animation: none !important;
            }
            html.hfa-high-contrast .hfa-charter-head {
                background: #000000 !important;
                border-bottom: 2px solid #ffea00 !important;
            }
            html.hfa-high-contrast .hfa-charter-title {
                background: none !important;
                color: #ffffff !important;
                filter: none !important;
            }
            html.hfa-high-contrast .hfa-about-deco {
                display: none !important;
            }
        </style>        

        <section id="hfaGallerySection" class="relative overflow-hidden py-10 lg:py-14 bg-gradient-to-b from-slate-50 via-white to-slate-100/80 border-t border-slate-200/70">
            <!-- Subtle Animated Ambient Glows -->
            <div class="pointer-events-none absolute -top-24 left-[18%] w-80 h-80 rounded-full bg-sky-300/25 blur-3xl hfa-glow-a"></div>
            <div class="pointer-events-none absolute -bottom-24 right-[18%] w-80 h-80 rounded-full bg-emerald-300/20 blur-3xl hfa-glow-b"></div>
            <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[520px] h-[220px] rounded-full bg-orange-200/15 blur-3xl hfa-glow-a"></div>

            <div class="relative w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12">

                <!-- Editorial Section Header (no View All) -->
                <div class="text-center mb-7 sm:mb-9 hfa-gallery-header">
                    <span class="hfa-gh-item inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-sky-50 border border-sky-200/90 text-[#067fd0] text-[11px] font-bold uppercase tracking-widest mb-2.5 shadow-2xs">
                        <span class="material-symbols-outlined notranslate text-[15px]" translate="no">photo_library</span>
                        <span class="lang-show-en">Photo Showcase</span>
                        <span class="lang-show-hi">फोटो झलकियां</span>
                    </span>

                    <h2 class="hfa-gh-item text-2xl sm:text-3xl lg:text-[34px] font-extrabold text-[#003358] tracking-tight notranslate" translate="no">
                        <span class="lang-show-en">Gallery</span>
                        <span class="lang-show-hi">गैलरी</span>
                    </h2>

                    <!-- Animated Expanding Tricolor Center Accent -->
                    <div class="hfa-gh-line flex items-center justify-center gap-1.5 mt-2.5" aria-hidden="true">
                        <span class="w-9 h-1 rounded-full bg-orange-400"></span>
                        <span class="w-12 h-1 rounded-full bg-[#067fd0]"></span>
                        <span class="w-9 h-1 rounded-full bg-emerald-500"></span>
                    </div>
                </div>

                @php
                    $galleryImages = [
                        ['src' => asset('1654693046606798243.jpg'), 'alt' => 'Housing For All Haryana Showcase 1'],
                        ['src' => asset('16546930511289561504.jpg'), 'alt' => 'Housing For All Haryana Showcase 2'],
                        ['src' => asset('16546930602025626684.jpg'), 'alt' => 'Housing For All Haryana Showcase 3'],
                        ['src' => asset('1654693080605359150.jpg'), 'alt' => 'Housing For All Haryana Showcase 4'],
                    ];
                @endphp

                <!-- Double-Framed 3D Showcase Grid (exact 768x405 aspect ratio, zero crop) -->
                <div class="hfa-gallery-grid grid grid-cols-1 sm:grid-cols-2 2xl:grid-cols-4 gap-4 sm:gap-5 xl:gap-6">
                    @foreach($galleryImages as $idx => $img)
                        <button type="button"
                            onclick="openGalleryLightbox({{ $idx }}, this)"
                            data-gallery-item="{{ $idx }}"
                            data-gallery-src="{{ $img['src'] }}"
                            data-gallery-alt="{{ $img['alt'] }}"
                            aria-label="View {{ $img['alt'] }} fullscreen"
                            style="--hfa-delay: {{ $idx * 110 }}ms;"
                            class="hfa-gallery-card group relative text-left p-2 bg-white rounded-2xl border border-slate-200/85 shadow-[0_8px_28px_-14px_rgba(15,23,42,0.16)] hover:shadow-[0_28px_58px_-18px_rgba(0,51,88,0.34)] hover:border-sky-300/90 overflow-hidden cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-500/40">

                            <!-- Cursor Spotlight Glow (Desktop Hover) -->
                            <div class="hfa-card-spotlight pointer-events-none absolute inset-0 z-10 rounded-2xl"></div>

                            <!-- Image Stage -->
                            <div class="relative w-full aspect-[768/405] rounded-xl overflow-hidden bg-slate-900">
                                <img src="{{ $img['src'] }}"
                                    loading="lazy"
                                    alt="{{ $img['alt'] }}"
                                    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.08]">

                                <!-- Cinematic Hover Sheen -->
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#001d3d]/80 via-[#002045]/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                                <!-- Floating Diagonal Gloss Sweep on Hover -->
                                <div class="pointer-events-none absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-out"
                                    style="background: linear-gradient(115deg, transparent 32%, rgba(255,255,255,0.32) 50%, transparent 68%);"></div>

                                <!-- Animated Cinema Corner Brackets on Hover -->
                                <span class="hfa-corner hfa-corner-tl pointer-events-none" aria-hidden="true"></span>
                                <span class="hfa-corner hfa-corner-tr pointer-events-none" aria-hidden="true"></span>
                                <span class="hfa-corner hfa-corner-bl pointer-events-none" aria-hidden="true"></span>
                                <span class="hfa-corner hfa-corner-br pointer-events-none" aria-hidden="true"></span>

                                <!-- Hover Fullscreen Pill -->
                                <div class="absolute inset-0 flex items-center justify-center p-3 opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 ease-out">
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/95 backdrop-blur-md text-[#003358] text-xs font-bold shadow-[0_12px_30px_rgba(0,0,0,0.32)] ring-1 ring-white/70">
                                        <span class="material-symbols-outlined notranslate text-[17px] text-[#067fd0] transition-transform duration-300 group-hover:scale-110" translate="no">open_in_full</span>
                                        <span class="lang-show-en">Explore</span>
                                        <span class="lang-show-hi">बड़ा देखें</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Gliding Tricolor Bottom Accent -->
                            <span class="pointer-events-none absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500 ease-out"
                                style="background: linear-gradient(90deg, #f97316 0% 33.33%, #067fd0 33.33% 66.66%, #16a34a 66.66% 100%);"></span>
                        </button>
                    @endforeach
                </div>

            </div>

            <!-- Cinematic Animated Fullscreen Lightbox Modal -->
            <div id="hfaGalleryLightbox"
                class="hfa-lightbox fixed inset-0 hidden items-center justify-center p-3 sm:p-6"
                style="z-index: 2147483000;"
                role="dialog" aria-modal="true" aria-label="Gallery Image Preview"
                onclick="if (event.target === this) closeGalleryLightbox();">

                <!-- Ambient Solid Dark Backdrop (explicit CSS so it never bleeds header through) -->
                <div class="hfa-lb-backdrop pointer-events-none absolute inset-0"
                    style="background: rgba(2, 6, 23, 0.94); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);"></div>
                <div class="hfa-lb-aura pointer-events-none absolute w-[68vw] max-w-4xl aspect-[768/405] rounded-full bg-gradient-to-tr from-sky-500/25 via-indigo-400/15 to-emerald-400/25 blur-3xl"></div>

                <!-- Top Floating Action Bar (crisp, high-contrast, guaranteed clickable) -->
                <div class="hfa-lb-chrome hfa-lb-topbar fixed top-4 right-4 sm:top-5 sm:right-6 flex items-center gap-2.5"
                    style="z-index: 2147483020; pointer-events: auto;">
                    <button type="button" id="hfaLbZoomBtn" onclick="event.stopPropagation(); toggleGalleryZoom();" aria-label="Toggle zoom" title="Zoom In / Out"
                        class="hfa-lb-btn w-11 h-11 rounded-full text-white flex items-center justify-center cursor-pointer">
                        <span id="hfaLbZoomIcon" class="material-symbols-outlined notranslate text-[21px]" translate="no">zoom_in</span>
                    </button>
                    <button type="button" id="hfaLbPlayBtn" onclick="event.stopPropagation(); toggleGallerySlideshow();" aria-label="Toggle slideshow" title="Play / Pause Slideshow (Space)"
                        class="hfa-lb-btn w-11 h-11 rounded-full text-white flex items-center justify-center cursor-pointer">
                        <span id="hfaLbPlayIcon" class="material-symbols-outlined notranslate text-[22px]" translate="no">play_arrow</span>
                    </button>
                    <button type="button" id="hfaLbCloseBtn" onclick="event.stopPropagation(); closeGalleryLightbox();" aria-label="Close preview" title="Close (Esc)"
                        class="hfa-lb-btn hfa-lb-btn--close w-11 h-11 rounded-full text-white flex items-center justify-center cursor-pointer">
                        <span class="material-symbols-outlined notranslate text-[23px]" translate="no">close</span>
                    </button>
                </div>

                <!-- Previous Button -->
                <button type="button" onclick="event.stopPropagation(); stepGalleryLightbox(-1);" aria-label="Previous image"
                    class="hfa-lb-chrome hfa-lb-btn hfa-lb-btn--nav fixed left-2 sm:left-5 top-1/2 -translate-y-1/2 w-11 h-11 sm:w-12 sm:h-12 rounded-full text-white flex items-center justify-center cursor-pointer"
                    style="z-index: 2147483015; pointer-events: auto;">
                    <span class="material-symbols-outlined notranslate text-[26px]" translate="no">chevron_left</span>
                </button>

                <!-- Center FLIP-Animated Lightbox Stage -->
                <div class="relative z-10 w-full max-w-5xl flex flex-col items-center gap-3 sm:gap-4"
                    onclick="if (event.target === this) closeGalleryLightbox();">

                    <div id="hfaGalleryStage"
                        class="hfa-lb-stage relative w-full rounded-2xl p-[2px] shadow-[0_35px_90px_-15px_rgba(0,0,0,0.8)] overflow-hidden"
                        style="background: linear-gradient(125deg, rgba(249,115,22,0.75), rgba(56,189,248,0.9), rgba(16,185,129,0.75));">
                        <div class="relative w-full aspect-[768/405] max-h-[72vh] rounded-[14px] overflow-hidden bg-slate-950">
                            <img id="hfaGalleryLightboxImg" src="" alt="" onclick="event.stopPropagation(); toggleGalleryZoom();"
                                class="w-full h-full object-contain mx-auto block bg-slate-950 select-none cursor-zoom-in transition-transform duration-500 ease-out">

                            <!-- Slideshow Progress Track -->
                            <div id="hfaLbProgressWrap" class="pointer-events-none absolute bottom-0 left-0 right-0 h-1.5 bg-white/15 hidden">
                                <div id="hfaLbProgressBar" class="h-full w-0"
                                    style="background: linear-gradient(90deg, #f97316, #38bdf8, #10b981);"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Animated Thumbnail Filmstrip -->
                    <div class="hfa-lb-chrome flex items-center justify-center gap-2 sm:gap-3 px-3 py-2 rounded-2xl bg-slate-900/80 backdrop-blur-md border border-white/20 shadow-xl max-w-full overflow-x-auto">
                        @foreach($galleryImages as $idx => $img)
                            <button type="button"
                                onclick="event.stopPropagation(); jumpGalleryLightbox({{ $idx }});"
                                data-lb-thumb="{{ $idx }}"
                                aria-label="Show image {{ $idx + 1 }}"
                                class="hfa-lb-thumb relative w-14 sm:w-20 aspect-[768/405] rounded-lg overflow-hidden shrink-0 border-2 border-transparent opacity-55 hover:opacity-95 transition-all duration-300 cursor-pointer">
                                <img src="{{ $img['src'] }}" alt="" loading="lazy" decoding="async" class="w-full h-full object-cover pointer-events-none">
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Next Button -->
                <button type="button" onclick="event.stopPropagation(); stepGalleryLightbox(1);" aria-label="Next image"
                    class="hfa-lb-chrome hfa-lb-btn hfa-lb-btn--nav fixed right-2 sm:right-5 top-1/2 -translate-y-1/2 w-11 h-11 sm:w-12 sm:h-12 rounded-full text-white flex items-center justify-center cursor-pointer"
                    style="z-index: 2147483015; pointer-events: auto;">
                    <span class="material-symbols-outlined notranslate text-[26px]" translate="no">chevron_right</span>
                </button>
            </div>
        </section>        
        
    </main>
    {{-- Right Sidebar --}}
    @include('partials.rightSidebar')
@endsection

@push('scripts')
<style>
    /* EWS interactive states */
    .ews-dropdown.is-open {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
        pointer-events: auto !important;
    }

    .ews-custom-swal-popup {
        border-radius: 1.25rem !important;
        padding: 1.5rem 1.25rem !important;
        border: 1px solid #fed7aa !important;
        box-shadow: 0 25px 50px -12px rgba(234, 88, 12, 0.25) !important;
        font-family: 'Poppins', sans-serif !important;
    }

    .ews-custom-swal-confirm {
        background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 0.75rem !important;
        padding: 0.65rem 1.75rem !important;
        font-weight: 600 !important;
        font-size: 0.875rem !important;
        box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35) !important;
        transition: all 0.2s ease !important;
        cursor: pointer !important;
    }

    .ews-custom-swal-confirm:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 6px 20px rgba(234, 88, 12, 0.45) !important;
    }

    /* Cinematic Gallery Showcase Animations */
    @keyframes hfaGlowDriftA {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(26px, -18px, 0) scale(1.08); }
    }
    @keyframes hfaGlowDriftB {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(-24px, 16px, 0) scale(1.1); }
    }
    .hfa-glow-a { animation: hfaGlowDriftA 11s ease-in-out infinite; }
    .hfa-glow-b { animation: hfaGlowDriftB 13s ease-in-out infinite; }

    /* Header Scroll Reveal */
    .hfa-gallery-header .hfa-gh-item {
        opacity: 0;
        transform: translate3d(0, 20px, 0) scale(0.96);
        transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .hfa-gallery-header .hfa-gh-item:nth-child(2) { transition-delay: 90ms; }
    .hfa-gallery-header .hfa-gh-line {
        transform: scaleX(0);
        opacity: 0;
        transition: transform 0.75s cubic-bezier(0.16, 1, 0.3, 1) 180ms, opacity 0.4s ease 180ms;
    }
    #hfaGallerySection.is-inview .hfa-gh-item {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }
    #hfaGallerySection.is-inview .hfa-gh-line {
        transform: scaleX(1);
        opacity: 1;
    }

    /* Staggered 3D Card Reveal + Interactive Tilt */
    .hfa-gallery-grid { perspective: 1200px; }
    .hfa-gallery-card {
        opacity: 0;
        transform: translate3d(0, 44px, 0) scale(0.92) rotateX(9deg);
        filter: blur(5px);
        transition:
            opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1) var(--hfa-delay, 0ms),
            filter 0.75s cubic-bezier(0.16, 1, 0.3, 1) var(--hfa-delay, 0ms),
            transform 0.75s cubic-bezier(0.16, 1, 0.3, 1) var(--hfa-delay, 0ms),
            box-shadow 0.4s ease,
            border-color 0.4s ease;
        transform-style: preserve-3d;
        will-change: transform, opacity;
    }
    #hfaGallerySection.is-inview .hfa-gallery-card {
        opacity: 1;
        filter: blur(0);
        transform: perspective(950px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translate3d(0, var(--lift, 0px), 0) scale(var(--sc, 1));
    }
    #hfaGallerySection.is-inview .hfa-gallery-card.is-settled {
        transition:
            transform 0.22s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.4s ease,
            border-color 0.4s ease;
    }
    #hfaGallerySection.is-inview .hfa-gallery-card:hover {
        --lift: -8px;
        --sc: 1.02;
    }

    /* Cursor Spotlight Reflection */
    .hfa-card-spotlight {
        opacity: 0;
        background: radial-gradient(320px circle at var(--mx, 50%) var(--my, 50%), rgba(56, 189, 248, 0.22), rgba(255, 255, 255, 0.14) 35%, transparent 65%);
        transition: opacity 0.35s ease;
    }
    .hfa-gallery-card:hover .hfa-card-spotlight { opacity: 1; }

    /* Cinema Corner Lock-On Brackets */
    .hfa-corner {
        position: absolute;
        width: 18px;
        height: 18px;
        opacity: 0;
        border-color: rgba(255, 255, 255, 0.92);
        transition: opacity 0.3s ease, transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .hfa-corner-tl { top: 10px; left: 10px; border-top: 2.5px solid; border-left: 2.5px solid; border-top-left-radius: 5px; transform: translate(-8px, -8px); }
    .hfa-corner-tr { top: 10px; right: 10px; border-top: 2.5px solid; border-right: 2.5px solid; border-top-right-radius: 5px; transform: translate(8px, -8px); }
    .hfa-corner-bl { bottom: 10px; left: 10px; border-bottom: 2.5px solid; border-left: 2.5px solid; border-bottom-left-radius: 5px; transform: translate(-8px, 8px); }
    .hfa-corner-br { bottom: 10px; right: 10px; border-bottom: 2.5px solid; border-right: 2.5px solid; border-bottom-right-radius: 5px; transform: translate(8px, 8px); }
    .hfa-gallery-card:hover .hfa-corner { opacity: 1; transform: translate(0, 0); }

    /* Cinematic Lightbox Open / Close & Transitions */
    .hfa-lightbox .hfa-lb-backdrop,
    .hfa-lightbox .hfa-lb-aura {
        opacity: 0;
        transition: opacity 0.38s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .hfa-lightbox.is-open .hfa-lb-backdrop,
    .hfa-lightbox.is-open .hfa-lb-aura {
        opacity: 1;
    }
    .hfa-lightbox .hfa-lb-chrome {
        opacity: 0;
        transform: translate3d(0, 10px, 0) scale(0.95);
        transition: opacity 0.35s ease 0.12s, transform 0.45s cubic-bezier(0.16, 1, 0.3, 1) 0.12s;
    }
    .hfa-lightbox.is-open .hfa-lb-chrome {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }
    .hfa-lightbox .hfa-lb-stage {
        transform-origin: center center;
        will-change: transform, opacity;
    }

    @keyframes hfaSlideFromRight {
        0% { opacity: 0; transform: translate3d(42px, 0, 0) scale(0.96); filter: blur(4px); }
        100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0); }
    }
    @keyframes hfaSlideFromLeft {
        0% { opacity: 0; transform: translate3d(-42px, 0, 0) scale(0.96); filter: blur(4px); }
        100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0); }
    }
    .hfa-img-enter-next { animation: hfaSlideFromRight 0.42s cubic-bezier(0.16, 1, 0.3, 1) both; }
    .hfa-img-enter-prev { animation: hfaSlideFromLeft 0.42s cubic-bezier(0.16, 1, 0.3, 1) both; }

    /* Active Thumbnail Highlight */
    .hfa-lb-thumb.is-active {
        opacity: 1 !important;
        border-color: #38bdf8 !important;
        transform: scale(1.08);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.28), 0 8px 20px rgba(0, 0, 0, 0.45);
    }

    /* High-contrast Lightbox Control Buttons */
    .hfa-lb-btn {
        background: rgba(15, 23, 42, 0.84);
        border: 1.5px solid rgba(255, 255, 255, 0.32);
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.52);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        pointer-events: auto;
    }
    .hfa-lb-btn:hover {
        background: rgba(30, 41, 59, 0.96);
        border-color: rgba(255, 255, 255, 0.65);
        transform: scale(1.08);
    }
    .hfa-lb-btn--nav {
        transform: translateY(-50%);
    }
    .hfa-lb-btn--nav:hover {
        transform: translateY(-50%) scale(1.1);
    }
    .hfa-lightbox .hfa-lb-chrome.hfa-lb-btn--nav {
        transform: translateY(calc(-50% + 10px)) scale(0.95);
    }
    .hfa-lightbox.is-open .hfa-lb-chrome.hfa-lb-btn--nav {
        transform: translateY(-50%) scale(1);
    }
    .hfa-lightbox.is-open .hfa-lb-chrome.hfa-lb-btn--nav:hover {
        transform: translateY(-50%) scale(1.1);
    }
    .hfa-lb-btn.is-active-zoom {
        background: #0284c7;
        border-color: #7dd3fc;
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.28), 0 10px 24px rgba(2, 132, 199, 0.45);
    }
    .hfa-lb-btn.is-active-play {
        background: #059669;
        border-color: #6ee7b7;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.28), 0 10px 24px rgba(5, 150, 105, 0.45);
    }
    .hfa-lb-btn--close:hover {
        background: #e11d48;
        border-color: #fda4af;
        transform: scale(1.08) rotate(90deg);
    }

    /* Slideshow Progress Bar */
    @keyframes hfaLbProgress {
        from { width: 0%; }
        to { width: 100%; }
    }
    .hfa-progress-running {
        animation: hfaLbProgress 2.8s linear forwards;
    }

    @media (prefers-reduced-motion: reduce) {
        .hfa-glow-a, .hfa-glow-b { animation: none !important; }
        .hfa-gallery-header .hfa-gh-item,
        .hfa-gallery-header .hfa-gh-line,
        .hfa-gallery-card {
            opacity: 1 !important;
            filter: none !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>

<style>
    .hfa-scheme-dropdown.is-open {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
        pointer-events: auto !important;
    }
</style>

<script>
    // Unified mobile/desktop click toggle for MMSAY & MMGAY scheme dropdowns
    function closeAllSchemeDropdowns(except) {
        ['mmsay', 'mmgay', 'ews'].forEach(function (name) {
            if (name === except) return;
            const dd = document.getElementById(name + 'DropdownMenu');
            const ch = document.getElementById(name + 'MainChevron');
            const grp = document.getElementById(name + 'SchemeGroup');
            const btn = grp ? grp.querySelector('a') : null;
            if (dd) dd.classList.remove('is-open');
            if (ch) ch.classList.remove('rotate-180');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        });
    }

    function toggleSchemeDropdown(event, name) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const dropdown = document.getElementById(name + 'DropdownMenu');
        const chevron = document.getElementById(name + 'MainChevron');
        const trigger = event && event.currentTarget ? event.currentTarget : null;
        if (!dropdown) return;

        const willOpen = !dropdown.classList.contains('is-open');
        closeAllSchemeDropdowns(willOpen ? name : null);

        if (willOpen) {
            dropdown.classList.add('is-open');
            if (chevron) chevron.classList.add('rotate-180');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
        } else {
            dropdown.classList.remove('is-open');
            if (chevron) chevron.classList.remove('rotate-180');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }
    }

    // Toggle EWS Main Dropdown (for click on EWS card)
    function toggleEwsDropdown(event) {
        toggleSchemeDropdown(event, 'ews');
    }

    // Toggle EWS Flats Accordion (to reveal Citizen, Developer, Dept Login)
    function toggleEwsFlats(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const submenu = document.getElementById('ewsFlatsSubmenu');
        const chevron = document.getElementById('ewsFlatsChevron');
        const container = document.getElementById('ewsFlatsContainer');
        if (!submenu) return;

        const isHidden = submenu.classList.contains('hidden');
        if (isHidden) {
            submenu.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
            if (container) {
                container.classList.add('bg-orange-50/60', 'border-orange-200/80');
                container.classList.remove('border-transparent');
            }
        } else {
            submenu.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
            if (container) {
                container.classList.remove('bg-orange-50/60', 'border-orange-200/80');
                container.classList.add('border-transparent');
            }
        }
    }

    // Show SweetAlert for Plots
    function showEwsPlotsAlert(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '<div class="flex items-center justify-center gap-2 text-lg font-bold text-slate-800"><span class="material-symbols-outlined text-orange-600 text-2xl">landscape</span> ई.डब्ल्यू.एस. प्लॉट्स योजना</div><div class="text-xs font-semibold text-orange-600 tracking-wide mt-0.5">EWS Plots Scheme • Housing For All Haryana</div>',
                html: `
                    <div class="text-left text-xs md:text-sm text-slate-600 space-y-3 mt-3">
                        <div class="bg-amber-50 border-l-4 border-amber-500 p-3 rounded-r-xl">
                            <div class="font-bold text-amber-900 text-xs flex items-center gap-1.5 uppercase tracking-wide">
                                <span>📢</span> महत्वपूर्ण सूचना / Important Notice
                            </div>
                            <p class="text-amber-800 text-xs mt-1 leading-relaxed">
                                ई.डब्ल्यू.एस. योजना के अंतर्गत वर्तमान में <strong>ई.डब्ल्यू.एस. फ्लैट्स (Flats)</strong> के लिए ऑनलाइन आवेदन व लॉगिन सेवाएं सक्रिय हैं।
                            </p>
                        </div>

                        <div class="p-3 bg-slate-50/90 rounded-xl border border-slate-200/80 space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                                <span class="text-slate-800"><strong>EWS Flats:</strong> Citizen, Developer, STP और Department/TCP Login चालू हैं।</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-orange-600 text-[18px]">pending_actions</span>
                                <span class="text-orange-900 font-medium"><strong>EWS Plots:</strong> ऑनलाइन पंजीकरण व आवंटन प्रक्रिया शीघ्र उपलब्ध होगी।</span>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-500 text-center italic m-0">
                            प्लॉट्स सम्बन्धी किसी भी नवीनतम सूचना व अपडेट के लिए पोर्टल पर जुड़े रहें।
                        </p>
                    </div>
                `,
                showCloseButton: true,
                confirmButtonText: 'समझ गया (Close)',
                customClass: {
                    popup: 'ews-custom-swal-popup',
                    confirmButton: 'ews-custom-swal-confirm'
                },
                buttonsStyling: false
            });
        } else {
            alert('ई.डब्ल्यू.एस. प्लॉट्स (EWS Plots) योजना की ऑनलाइन सेवाएं शीघ्र शुरू की जाएंगी। वर्तमान में EWS Flats के लिए लॉगिन सक्रिय है।');
        }
    }

    // Close all scheme dropdowns (MMSAY / MMGAY / EWS) on outside click
    document.addEventListener('click', function(e) {
        ['mmsay', 'mmgay', 'ews'].forEach(function (name) {
            const group = document.getElementById(name + 'SchemeGroup');
            const dropdown = document.getElementById(name + 'DropdownMenu');
            const chevron = document.getElementById(name + 'MainChevron');
            const trigger = group ? group.querySelector('a') : null;

            if (group && dropdown && !group.contains(e.target)) {
                dropdown.classList.remove('is-open');
                if (chevron) chevron.classList.remove('rotate-180');
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }
        });
    });

    // Cinematic Gallery Scroll Reveal, 3D Tilt & FLIP Lightbox
    let hfaGalleryIndex = 0;
    let hfaGalleryClosing = false;
    let hfaGalleryZoomed = false;
    let hfaSlideshowTimer = null;
    let hfaTouchStartX = 0;

    function getGalleryItems() {
        return Array.from(document.querySelectorAll('[data-gallery-item]'));
    }

    function updateGalleryThumbs() {
        document.querySelectorAll('[data-lb-thumb]').forEach(function (thumb) {
            const idx = parseInt(thumb.getAttribute('data-lb-thumb'), 10);
            thumb.classList.toggle('is-active', idx === hfaGalleryIndex);
        });
    }

    function setGalleryZoom(zoomed) {
        hfaGalleryZoomed = zoomed;
        const img = document.getElementById('hfaGalleryLightboxImg');
        const icon = document.getElementById('hfaLbZoomIcon');
        const btn = document.getElementById('hfaLbZoomBtn');
        if (!img) return;
        if (zoomed) {
            img.style.transform = 'scale(1.65)';
            img.style.cursor = 'zoom-out';
            if (icon) icon.textContent = 'zoom_out';
            if (btn) btn.classList.add('is-active-zoom');
        } else {
            img.style.transform = 'scale(1)';
            img.style.cursor = 'zoom-in';
            if (icon) icon.textContent = 'zoom_in';
            if (btn) btn.classList.remove('is-active-zoom');
        }
    }

    function toggleGalleryZoom() {
        setGalleryZoom(!hfaGalleryZoomed);
    }

    function restartSlideshowProgress() {
        const wrap = document.getElementById('hfaLbProgressWrap');
        const bar = document.getElementById('hfaLbProgressBar');
        if (!wrap || !bar) return;
        if (!hfaSlideshowTimer) {
            wrap.classList.add('hidden');
            bar.classList.remove('hfa-progress-running');
            return;
        }
        wrap.classList.remove('hidden');
        bar.classList.remove('hfa-progress-running');
        void bar.offsetWidth;
        bar.classList.add('hfa-progress-running');
    }

    function stopGallerySlideshow() {
        if (hfaSlideshowTimer) {
            clearInterval(hfaSlideshowTimer);
            hfaSlideshowTimer = null;
        }
        const icon = document.getElementById('hfaLbPlayIcon');
        const btn = document.getElementById('hfaLbPlayBtn');
        if (icon) icon.textContent = 'play_arrow';
        if (btn) btn.classList.remove('is-active-play');
        restartSlideshowProgress();
    }

    function toggleGallerySlideshow() {
        const icon = document.getElementById('hfaLbPlayIcon');
        const btn = document.getElementById('hfaLbPlayBtn');
        if (hfaSlideshowTimer) {
            stopGallerySlideshow();
            return;
        }
        if (icon) icon.textContent = 'pause';
        if (btn) btn.classList.add('is-active-play');
        hfaSlideshowTimer = setInterval(function () {
            stepGalleryLightbox(1, true);
        }, 2800);
        restartSlideshowProgress();
    }

    function computeFlipTransform(sourceEl, targetEl) {
        if (!sourceEl || !targetEl) return 'translate3d(0, 28px, 0) scale(0.84)';
        const from = sourceEl.getBoundingClientRect();
        const to = targetEl.getBoundingClientRect();
        if (!to.width || !to.height || !from.width || !from.height) {
            return 'translate3d(0, 28px, 0) scale(0.84)';
        }
        const dx = (from.left + from.width / 2) - (to.left + to.width / 2);
        const dy = (from.top + from.height / 2) - (to.top + to.height / 2);
        const sx = Math.max(0.18, from.width / to.width);
        const sy = Math.max(0.18, from.height / to.height);
        return 'translate3d(' + dx.toFixed(1) + 'px, ' + dy.toFixed(1) + 'px, 0) scale(' + sx.toFixed(3) + ', ' + sy.toFixed(3) + ')';
    }

    function ensureGalleryLightboxMounted() {
        const modal = document.getElementById('hfaGalleryLightbox');
        if (modal && modal.parentNode !== document.body) {
            document.body.appendChild(modal);
        }
        return modal;
    }

    function openGalleryLightbox(index, triggerEl) {
        const items = getGalleryItems();
        const modal = ensureGalleryLightboxMounted();
        const stage = document.getElementById('hfaGalleryStage');
        const img = document.getElementById('hfaGalleryLightboxImg');
        if (!items.length || !modal || !stage || !img) return;

        hfaGalleryClosing = false;
        hfaGalleryIndex = (index + items.length) % items.length;
        const sourceCard = triggerEl || items[hfaGalleryIndex];

        setGalleryZoom(false);
        img.classList.remove('hfa-img-enter-next', 'hfa-img-enter-prev');
        img.src = items[hfaGalleryIndex].dataset.gallerySrc;
        img.alt = items[hfaGalleryIndex].dataset.galleryAlt || 'Gallery Image';
        updateGalleryThumbs();

        modal.classList.remove('hidden', 'is-open');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        // Reset stage and animate straight out from the clicked card (FLIP)
        stage.style.transition = 'none';
        stage.style.opacity = '0.25';
        stage.style.transform = computeFlipTransform(sourceCard, stage);

        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                modal.classList.add('is-open');
                stage.style.transition = 'transform 0.56s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.36s ease';
                stage.style.opacity = '1';
                stage.style.transform = 'translate3d(0, 0, 0) scale(1)';
            });
        });
    }

    function closeGalleryLightbox() {
        const modal = document.getElementById('hfaGalleryLightbox');
        const stage = document.getElementById('hfaGalleryStage');
        const items = getGalleryItems();
        if (!modal || modal.classList.contains('hidden') || hfaGalleryClosing) return;

        hfaGalleryClosing = true;
        stopGallerySlideshow();
        setGalleryZoom(false);

        const targetCard = items[hfaGalleryIndex];
        modal.classList.remove('is-open');

        if (stage) {
            stage.style.transition = 'transform 0.38s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.28s ease';
            stage.style.opacity = '0';
            stage.style.transform = computeFlipTransform(targetCard, stage);
        }

        setTimeout(function () {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            if (stage) {
                stage.style.transition = '';
                stage.style.opacity = '';
                stage.style.transform = '';
            }
            hfaGalleryClosing = false;
        }, 390);
    }

    function transitionGalleryImage(newIndex, dir) {
        const items = getGalleryItems();
        const img = document.getElementById('hfaGalleryLightboxImg');
        if (!items.length || !img) return;

        hfaGalleryIndex = (newIndex + items.length) % items.length;
        setGalleryZoom(false);
        img.classList.remove('hfa-img-enter-next', 'hfa-img-enter-prev');
        void img.offsetWidth;
        img.src = items[hfaGalleryIndex].dataset.gallerySrc;
        img.alt = items[hfaGalleryIndex].dataset.galleryAlt || 'Gallery Image';
        img.classList.add(dir < 0 ? 'hfa-img-enter-prev' : 'hfa-img-enter-next');
        updateGalleryThumbs();
        restartSlideshowProgress();
    }

    function stepGalleryLightbox(delta, fromAuto) {
        if (!fromAuto && hfaSlideshowTimer) {
            restartSlideshowProgress();
        }
        transitionGalleryImage(hfaGalleryIndex + delta, delta);
    }

    function jumpGalleryLightbox(index) {
        if (index === hfaGalleryIndex) return;
        const dir = index > hfaGalleryIndex ? 1 : -1;
        transitionGalleryImage(index, dir);
    }

    // Keyboard Controls
    document.addEventListener('keydown', function (e) {
        const modal = document.getElementById('hfaGalleryLightbox');
        if (!modal || modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeGalleryLightbox();
        if (e.key === 'ArrowRight') stepGalleryLightbox(1);
        if (e.key === 'ArrowLeft') stepGalleryLightbox(-1);
        if (e.key === ' ') {
            e.preventDefault();
            toggleGallerySlideshow();
        }
    });

    // Touch Swipe Support on Mobile Lightbox
    (function initGalleryEnhancements() {
        // Teleport lightbox to document.body immediately so no header/overflow can block clicks
        ensureGalleryLightboxMounted();

        const section = document.getElementById('hfaGallerySection');
        if (section) {
            const reveal = function () {
                section.classList.add('is-inview');
                setTimeout(function () {
                    section.querySelectorAll('.hfa-gallery-card').forEach(function (card) {
                        card.classList.add('is-settled');
                    });
                }, 1200);
            };
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver(function (entries) {
                    if (entries.some(function (en) { return en.isIntersecting; })) {
                        reveal();
                        io.disconnect();
                    }
                }, { threshold: 0.14 });
                io.observe(section);
            } else {
                reveal();
            }
        }

        // Smooth 3D Tilt + Cursor Spotlight on Desktop Fine Pointers
        if (window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            document.querySelectorAll('.hfa-gallery-card').forEach(function (card) {
                card.addEventListener('pointermove', function (e) {
                    const rect = card.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width;
                    const y = (e.clientY - rect.top) / rect.height;
                    const ry = (x - 0.5) * 9;
                    const rx = (0.5 - y) * 7;
                    card.style.setProperty('--rx', rx.toFixed(2) + 'deg');
                    card.style.setProperty('--ry', ry.toFixed(2) + 'deg');
                    card.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
                    card.style.setProperty('--my', (y * 100).toFixed(1) + '%');
                });
                card.addEventListener('pointerleave', function () {
                    card.style.setProperty('--rx', '0deg');
                    card.style.setProperty('--ry', '0deg');
                });
            });
        }

        const stage = document.getElementById('hfaGalleryStage');
        if (stage) {
            stage.addEventListener('touchstart', function (e) {
                if (e.touches && e.touches.length === 1) {
                    hfaTouchStartX = e.touches[0].clientX;
                }
            }, { passive: true });
            stage.addEventListener('touchend', function (e) {
                if (!e.changedTouches || !e.changedTouches.length || hfaGalleryZoomed) return;
                const dx = e.changedTouches[0].clientX - hfaTouchStartX;
                if (Math.abs(dx) > 45) {
                    stepGalleryLightbox(dx < 0 ? 1 : -1);
                }
            }, { passive: true });
        }
    })();
</script>

<style>
    /* 1. Soft top & bottom gradient fade masks for Latest News / Policy panels */
    .hfa-scroll-mask::before,
    .hfa-scroll-mask::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        height: 28px;
        z-index: 10;
        pointer-events: none;
    }
    .hfa-scroll-mask::before {
        top: 0;
        background: linear-gradient(to bottom, #ffffff 10%, rgba(255, 255, 255, 0));
    }
    .hfa-scroll-mask::after {
        bottom: 0;
        background: linear-gradient(to top, #ffffff 10%, rgba(255, 255, 255, 0));
    }
    html.hfa-high-contrast .hfa-scroll-mask::before {
        background: linear-gradient(to bottom, #0d0d0d 10%, rgba(13, 13, 13, 0)) !important;
    }
    html.hfa-high-contrast .hfa-scroll-mask::after {
        background: linear-gradient(to top, #0d0d0d 10%, rgba(13, 13, 13, 0)) !important;
    }
    .hfa-scroll-paused {
        animation-play-state: paused !important;
    }
    .hfa-scroll-mask:hover ul {
        animation-play-state: paused !important;
    }

    /* 2. Scheme Cards (MMSAY / MMGAY / EWS) Sheen Sweep + Top Accent Bar + Glow */
    .hfa-scheme-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        opacity: 0.9;
        transform: scaleX(0.35);
        transform-origin: left center;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.3s ease;
    }
    .hfa-scheme-blue::before { background: linear-gradient(90deg, #0284c7, #2563eb); }
    .hfa-scheme-green::before { background: linear-gradient(90deg, #10b981, #15803d); }
    .hfa-scheme-orange::before { background: linear-gradient(90deg, #f59e0b, #ea580c); }
    .hfa-scheme-card:hover::before {
        transform: scaleX(1);
        opacity: 1;
    }
    .hfa-scheme-card::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(115deg, transparent 22%, rgba(255, 255, 255, 0.58) 50%, transparent 78%);
        transform: translateX(-130%);
        transition: transform 0.65s ease;
        pointer-events: none;
    }
    .hfa-scheme-card:hover::after {
        transform: translateX(130%);
    }
    .hfa-scheme-blue:hover {
        border-color: rgba(37, 99, 235, 0.45) !important;
        box-shadow: 0 12px 26px -8px rgba(37, 99, 235, 0.24) !important;
    }
    .hfa-scheme-green:hover {
        border-color: rgba(22, 163, 74, 0.45) !important;
        box-shadow: 0 12px 26px -8px rgba(22, 163, 74, 0.24) !important;
    }
    .hfa-scheme-orange:hover {
        border-color: rgba(234, 88, 12, 0.45) !important;
        box-shadow: 0 12px 26px -8px rgba(234, 88, 12, 0.24) !important;
    }
    html.hfa-high-contrast .hfa-scheme-card::after {
        display: none !important;
    }

    /* 3. Lightweight Smooth Scroll-Reveal Animations */
    .hfa-reveal {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: opacity, transform;
    }
    .hfa-reveal.is-revealed {
        opacity: 1;
        transform: translateY(0);
    }
    /* 4. Subtle, Clean Blinking NEW Badges (sharp white text, no loud glow) */
    .hfa-new-pill {
        will-change: opacity, box-shadow;
    }
    .hfa-new-red {
        animation: hfaNewBlinkRed 1.5s ease-in-out infinite;
    }
    .hfa-new-green {
        animation: hfaNewBlinkGreen 1.5s ease-in-out infinite;
    }
    @keyframes hfaNewBlinkRed {
        0%, 100% {
            background-color: #e11d48;
            color: #ffffff;
            opacity: 1;
            box-shadow: 0 0 0 0 rgba(225, 29, 72, 0.3);
        }
        50% {
            background-color: #e11d48;
            color: #ffffff;
            opacity: 0.78;
            box-shadow: 0 0 0 3px rgba(225, 29, 72, 0);
        }
    }
    @keyframes hfaNewBlinkGreen {
        0%, 100% {
            background-color: #059669;
            color: #ffffff;
            opacity: 1;
            box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.3);
        }
        50% {
            background-color: #059669;
            color: #ffffff;
            opacity: 0.78;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0);
        }
    }
    html.hfa-high-contrast .hfa-new-pill {
        background: #ffea00 !important;
        color: #000000 !important;
        animation: none !important;
    }
    @media (prefers-reduced-motion: reduce) {
        .hfa-new-red,
        .hfa-new-green {
            animation: none !important;
        }
        .hfa-reveal {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .hfa-scheme-card::after {
            display: none !important;
        }
    }
</style>

<script>
    (function initHomepagePolish() {
        // Pause / Play toggles for Latest News & Policy scrolling panels
        document.querySelectorAll('[data-scroll-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = btn.getAttribute('data-scroll-toggle');
                var list = targetId ? document.getElementById(targetId) : null;
                if (!list) return;

                var paused = list.classList.toggle('hfa-scroll-paused');
                btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                btn.title = paused ? 'Resume scrolling' : 'Pause scrolling';
                var icon = btn.querySelector('.material-symbols-outlined');
                if (icon) icon.textContent = paused ? 'play_arrow' : 'pause';
            });
        });

        // Smooth scroll-reveal for What's New & About Department sections
        var reveals = document.querySelectorAll('.hfa-reveal');
        if (!reveals.length) return;

        if ('IntersectionObserver' in window) {
            var revObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        revObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            reveals.forEach(function (el) { revObserver.observe(el); });
        } else {
            reveals.forEach(function (el) { el.classList.add('is-revealed'); });
        }
    })();
</script>
@endpush
