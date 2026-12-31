@extends('layouts.app')

@section('title', 'About Us - Department of Housing For All')

@section('content')
<main class="lg:col-span-2">
    <section class="bg-[#eef3f9] py-4">
        <div class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 space-y-4">

            {{-- English content --}}
            <div data-about-language="en" class="space-y-4">

                {{-- Showstopper Architectural Hero Banner --}}
                <div class="relative overflow-hidden rounded-2xl shadow-xl border border-blue-950/30 text-white bg-[#071a34]">
                    {{-- Architectural backdrop photo + multi-stop navy overlay --}}
                    <div class="absolute inset-0 bg-cover bg-center opacity-30 scale-105"
                         style="background-image: url('{{ asset('images/ews_stp_govt_bg.jpg') }}');"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-[#06162d]/95 via-[#0b2d59]/88 to-[#0c4a8c]/80"></div>
                    <div class="h-[3.5px] w-full bg-gradient-to-r from-amber-400 via-sky-300 to-emerald-400 relative z-10"></div>

                    <div class="relative z-10 p-5 sm:p-6 space-y-4">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <div class="flex items-start gap-4 max-w-2xl">
                                <div class="hidden sm:flex relative w-14 h-14 rounded-2xl bg-white p-2 shadow-lg ring-4 ring-amber-400/25 items-center justify-center shrink-0">
                                    <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana" class="w-full h-full object-contain">
                                </div>
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-400/15 border border-amber-300/35 text-[10px] font-bold tracking-wider uppercase text-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                            Official Profile
                                        </span>
                                        <span class="text-[11px] font-medium text-sky-200/90">
                                            Nodal Department &bull; Est. 15 Dec 2020
                                        </span>
                                    </div>
                                    <h1 class="text-lg sm:text-2xl font-extrabold tracking-tight text-white leading-tight">
                                        Department of Housing For All
                                    </h1>
                                    <p class="text-xs text-slate-200/90 leading-relaxed">
                                        Government of Haryana&rsquo;s nodal agency driving urban &amp; rural housing initiatives with transparent digital governance for economically weaker and disadvantaged families.
                                    </p>
                                </div>
                            </div>

                            {{-- Frosted Quick Facts Panel --}}
                            <div class="grid grid-cols-3 lg:grid-cols-1 gap-2 shrink-0 lg:w-52">
                                <div class="flex items-center gap-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 px-3 py-2">
                                    <div class="w-7 h-7 rounded-lg bg-amber-400/20 text-amber-300 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[9px] uppercase tracking-wider text-slate-300 font-semibold">Established</div>
                                        <div class="text-xs font-bold text-white truncate">15 Dec 2020</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 px-3 py-2">
                                    <div class="w-7 h-7 rounded-lg bg-sky-400/20 text-sky-300 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[16px]">public</span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[9px] uppercase tracking-wider text-slate-300 font-semibold">Jurisdiction</div>
                                        <div class="text-xs font-bold text-white truncate">Urban &amp; Rural</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 px-3 py-2">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-400/20 text-emerald-300 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[16px]">verified_user</span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[9px] uppercase tracking-wider text-slate-300 font-semibold">Delivery</div>
                                        <div class="text-xs font-bold text-white truncate">100% Digital &amp; e-Draw</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Scheme Pill Strip inside Hero --}}
                        <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-slate-300 font-medium mr-1">Flagship Initiatives:</span>
                                <span class="px-2.5 py-0.5 rounded-md bg-white/10 border border-white/15 font-semibold text-white">MMSAY (Urban)</span>
                                <span class="px-2.5 py-0.5 rounded-md bg-white/10 border border-white/15 font-semibold text-white">MMGAY (Rural)</span>
                                <span class="px-2.5 py-0.5 rounded-md bg-white/10 border border-white/15 font-semibold text-white">EWS Flats</span>
                                <span class="px-2.5 py-0.5 rounded-md bg-white/10 border border-white/15 font-semibold text-white">PMAY-U 2.0 &amp; PMAY-G</span>
                            </div>
                            <a href="{{ route('vision') }}" class="inline-flex items-center gap-1 text-amber-300 hover:text-amber-200 font-semibold transition">
                                Explore Vision <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Balanced 2-Column Content Grid --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

                    {{-- Left: Core Schemes & Mandate --}}
                    <div class="lg:col-span-7">
                        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 h-full flex flex-col justify-between space-y-4">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#0f75c8] border border-blue-100 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[19px]">foundation</span>
                                        </div>
                                        <div>
                                            <h2 class="text-sm font-bold text-[#0b3c74]">Key Housing Schemes &amp; Initiatives</h2>
                                            <p class="text-[11px] text-slate-400">Safe, affordable &amp; transparent housing delivery</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-2.5 text-xs text-slate-600 leading-5">
                                    <div class="rounded-xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/80 border-l-4 border-l-blue-600 p-3 transition">
                                        <div class="flex items-center justify-between gap-2 mb-0.5">
                                            <span class="font-bold text-[#0b3c74]">Mukhya Mantri Shehri Awas Yojana (MMSAY)</span>
                                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold shrink-0">30 Sq. Yards</span>
                                        </div>
                                        <p>Facilitates allotment of <strong>one-marla (30 sq. yards)</strong> residential plots to eligible economically weaker families in urban areas.</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50/80 hover:bg-emerald-50/40 border border-slate-200/80 border-l-4 border-l-emerald-600 p-3 transition">
                                        <div class="flex items-center justify-between gap-2 mb-0.5">
                                            <span class="font-bold text-[#0b3c74]">Mukhya Mantri Gramin Awas Yojana (MMGAY)</span>
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold shrink-0">50 / 100 Sq. Yds</span>
                                        </div>
                                        <p>Provides <strong>50 sq. yards</strong> plots in Mahagram Panchayats and <strong>100 sq. yards</strong> plots in regular Gram Panchayats for eligible rural families.</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50/80 hover:bg-amber-50/40 border border-slate-200/80 border-l-4 border-l-amber-500 p-3 transition">
                                        <div class="flex items-center justify-between gap-2 mb-0.5">
                                            <span class="font-bold text-[#0b3c74]">Financial Assistance (PMAY-U 2.0 &amp; PMAY-G)</span>
                                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold shrink-0">Up to ₹2.50L</span>
                                        </div>
                                        <p>Pucca house construction assistance of up to <strong>₹2.50 lakh</strong> under <strong>PMAY-U 2.0</strong> and <strong>₹1.38 lakh</strong> under <strong>PMAY-G</strong> as per guidelines.</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50/80 hover:bg-indigo-50/40 border border-slate-200/80 border-l-4 border-l-indigo-600 p-3 transition">
                                        <div class="flex items-center justify-between gap-2 mb-0.5">
                                            <span class="font-bold text-[#0b3c74]">EWS Flats Allotment (TCP Licensed Colonies)</span>
                                            <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-bold shrink-0">EWS Reserved</span>
                                        </div>
                                        <p>Transparent allotment of residential flats reserved for Economically Weaker Sections (EWS) in licensed residential colonies across Haryana.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl bg-gradient-to-r from-blue-50 to-slate-50 border border-blue-200/70 px-3.5 py-2.5 text-xs font-semibold text-[#0b3c74] flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-[#0f75c8] shrink-0">verified</span>
                                <span>Our Commitment: Affordable Homes, Dignified Living and a Better Future for Every Eligible Family in Haryana.</span>
                            </div>
                        </article>
                    </div>

                    {{-- Right: Vision & Governance Approach --}}
                    <aside class="lg:col-span-5 space-y-4">
                        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
                            <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[19px]">visibility</span>
                                    </div>
                                    <div>
                                        <h2 class="text-sm font-bold text-[#0b3c74]">Our Vision</h2>
                                        <p class="text-[11px] text-slate-400">Affordable Homes &bull; Dignified Lives</p>
                                    </div>
                                </div>
                                <a href="{{ route('vision') }}" class="text-[11px] font-semibold text-[#0f75c8] hover:underline inline-flex items-center gap-0.5">
                                    Full Vision <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                </a>
                            </div>

                            <p class="text-xs text-slate-700 leading-6 italic bg-gradient-to-br from-slate-50 to-blue-50/50 border border-slate-200/70 rounded-xl p-3.5">
                                &ldquo;To build an inclusive and sustainable Haryana where every eligible family has access to safe, secure, affordable and dignified housing, supported by essential infrastructure and opportunities for a better quality of life.&rdquo;
                            </p>
                        </article>

                        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
                            <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[19px]">hub</span>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#0b3c74]">Governance &amp; Approach</h3>
                                    <p class="text-[11px] text-slate-400">How we deliver housing across Haryana</p>
                                </div>
                            </div>
                            <ul class="space-y-2.5 text-xs text-slate-600 leading-5">
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600 mt-0.5 shrink-0">check_circle</span>
                                    <span><strong>Dignity &amp; Security:</strong> Housing as a foundation for social empowerment and economic well-being.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600 mt-0.5 shrink-0">check_circle</span>
                                    <span><strong>Inclusive Policies:</strong> Bridging affordability gaps through Central and State housing initiatives.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600 mt-0.5 shrink-0">check_circle</span>
                                    <span><strong>Sustainable Communities:</strong> Essential civic amenities, transport, education &amp; healthcare access.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600 mt-0.5 shrink-0">check_circle</span>
                                    <span><strong>Technology-Driven Delivery:</strong> Transparent online applications, e-draws and physical possession tracking.</span>
                                </li>
                            </ul>
                        </article>
                    </aside>

                </div>
            </div>

            {{-- Hindi content --}}
            <div data-about-language="hi" hidden class="space-y-4">

                {{-- Showstopper Architectural Hero Banner --}}
                <div class="relative overflow-hidden rounded-2xl shadow-xl border border-blue-950/30 text-white bg-[#071a34]">
                    <div class="absolute inset-0 bg-cover bg-center opacity-30 scale-105"
                         style="background-image: url('{{ asset('images/ews_stp_govt_bg.jpg') }}');"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-[#06162d]/95 via-[#0b2d59]/88 to-[#0c4a8c]/80"></div>
                    <div class="h-[3.5px] w-full bg-gradient-to-r from-amber-400 via-sky-300 to-emerald-400 relative z-10"></div>

                    <div class="relative z-10 p-5 sm:p-6 space-y-4">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <div class="flex items-start gap-4 max-w-2xl">
                                <div class="hidden sm:flex relative w-14 h-14 rounded-2xl bg-white p-2 shadow-lg ring-4 ring-amber-400/25 items-center justify-center shrink-0">
                                    <img src="{{ asset('Haryana_emblem.png') }}" alt="हरियाणा सरकार" class="w-full h-full object-contain">
                                </div>
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-400/15 border border-amber-300/35 text-[10px] font-bold tracking-wider text-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                            आधिकारिक परिचय
                                        </span>
                                        <span class="text-[11px] font-medium text-sky-200/90">
                                            नोडल विभाग &bull; स्थापना 15 दिसम्बर 2020
                                        </span>
                                    </div>
                                    <h1 class="text-lg sm:text-2xl font-extrabold tracking-tight text-white leading-tight">
                                        हाउसिंग फॉर ऑल विभाग, हरियाणा सरकार
                                    </h1>
                                    <p class="text-xs text-slate-200/90 leading-relaxed">
                                        हरियाणा के शहरी और ग्रामीण क्षेत्रों में आर्थिक रूप से कमजोर एवं जरूरतमंद परिवारों के लिए पारदर्शी और डिजिटल आवास योजनाओं का नोडल विभाग।
                                    </p>
                                </div>
                            </div>

                            {{-- Frosted Quick Facts Panel --}}
                            <div class="grid grid-cols-3 lg:grid-cols-1 gap-2 shrink-0 lg:w-52">
                                <div class="flex items-center gap-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 px-3 py-2">
                                    <div class="w-7 h-7 rounded-lg bg-amber-400/20 text-amber-300 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[9px] uppercase tracking-wider text-slate-300 font-semibold">स्थापना</div>
                                        <div class="text-xs font-bold text-white truncate">15 दिसम्बर 2020</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 px-3 py-2">
                                    <div class="w-7 h-7 rounded-lg bg-sky-400/20 text-sky-300 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[16px]">public</span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[9px] uppercase tracking-wider text-slate-300 font-semibold">कार्यक्षेत्र</div>
                                        <div class="text-xs font-bold text-white truncate">शहरी एवं ग्रामीण</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 px-3 py-2">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-400/20 text-emerald-300 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[16px]">verified_user</span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[9px] uppercase tracking-wider text-slate-300 font-semibold">प्रणाली</div>
                                        <div class="text-xs font-bold text-white truncate">100% डिजिटल एवं ई-ड्रॉ</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Scheme Pill Strip inside Hero --}}
                        <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-slate-300 font-medium mr-1">प्रमुख योजनाएँ:</span>
                                <span class="px-2.5 py-0.5 rounded-md bg-white/10 border border-white/15 font-semibold text-white">MMSAY (शहरी)</span>
                                <span class="px-2.5 py-0.5 rounded-md bg-white/10 border border-white/15 font-semibold text-white">MMGAY (ग्रामीण)</span>
                                <span class="px-2.5 py-0.5 rounded-md bg-white/10 border border-white/15 font-semibold text-white">EWS फ्लैट</span>
                                <span class="px-2.5 py-0.5 rounded-md bg-white/10 border border-white/15 font-semibold text-white">PMAY-U 2.0 व PMAY-G</span>
                            </div>
                            <a href="{{ route('vision') }}" class="inline-flex items-center gap-1 text-amber-300 hover:text-amber-200 font-semibold transition">
                                हमारा विजन देखें <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Balanced 2-Column Content Grid --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

                    {{-- Left: Core Schemes & Mandate --}}
                    <div class="lg:col-span-7">
                        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 h-full flex flex-col justify-between space-y-4">
                            <div class="space-y-3">
                                <div class="flex items-center gap-2.5 pb-2.5 border-b border-slate-100">
                                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#0f75c8] border border-blue-100 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[19px]">foundation</span>
                                    </div>
                                    <div>
                                        <h2 class="text-sm font-bold text-[#0b3c74]">प्रमुख आवास योजनाएँ एवं पहल</h2>
                                        <p class="text-[11px] text-slate-400">सुरक्षित, किफायती एवं पारदर्शी आवास व्यवस्था</p>
                                    </div>
                                </div>

                                <div class="space-y-2.5 text-xs text-slate-600 leading-5">
                                    <div class="rounded-xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/80 border-l-4 border-l-blue-600 p-3 transition">
                                        <div class="flex items-center justify-between gap-2 mb-0.5">
                                            <span class="font-bold text-[#0b3c74]">मुख्यमंत्री शहरी आवास योजना (MMSAY)</span>
                                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold shrink-0">30 वर्ग गज</span>
                                        </div>
                                        <p>शहरी क्षेत्रों में आर्थिक रूप से कमजोर पात्र परिवारों को <strong>एक मरला (30 वर्ग गज)</strong> के आवासीय प्लॉट उपलब्ध करवाए जाते हैं।</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50/80 hover:bg-emerald-50/40 border border-slate-200/80 border-l-4 border-l-emerald-600 p-3 transition">
                                        <div class="flex items-center justify-between gap-2 mb-0.5">
                                            <span class="font-bold text-[#0b3c74]">मुख्यमंत्री ग्रामीण आवास योजना (MMGAY)</span>
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold shrink-0">50 / 100 वर्ग गज</span>
                                        </div>
                                        <p>ग्रामीण क्षेत्रों के पात्र परिवारों को महाग्राम पंचायतों में <strong>50 वर्ग गज</strong> और सामान्य ग्राम पंचायतों में <strong>100 वर्ग गज</strong> के आवासीय प्लॉट दिए जाते हैं।</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50/80 hover:bg-amber-50/40 border border-slate-200/80 border-l-4 border-l-amber-500 p-3 transition">
                                        <div class="flex items-center justify-between gap-2 mb-0.5">
                                            <span class="font-bold text-[#0b3c74]">वित्तीय सहायता (PMAY-U 2.0 एवं PMAY-G)</span>
                                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold shrink-0">₹2.50 लाख तक</span>
                                        </div>
                                        <p>पक्का मकान बनाने के लिए पात्र लाभार्थियों को <strong>PMAY-U 2.0</strong> के तहत <strong>₹2.50 लाख तक</strong> और <strong>PMAY-G</strong> के तहत <strong>₹1.38 लाख</strong> की सहायता दी जाती है।</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50/80 hover:bg-indigo-50/40 border border-slate-200/80 border-l-4 border-l-indigo-600 p-3 transition">
                                        <div class="flex items-center justify-between gap-2 mb-0.5">
                                            <span class="font-bold text-[#0b3c74]">EWS फ्लैट आवंटन (लाइसेंस प्राप्त कॉलोनियाँ)</span>
                                            <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-bold shrink-0">EWS आरक्षित</span>
                                        </div>
                                        <p>नगर एवं ग्राम आयोजना विभाग, हरियाणा की नीतियों के तहत निजी बिल्डरों की कॉलोनियों में EWS श्रेणी के आरक्षित फ्लैटों का पारदर्शी आवंटन।</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl bg-gradient-to-r from-blue-50 to-slate-50 border border-blue-200/70 px-3.5 py-2.5 text-xs font-semibold text-[#0b3c74] flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-[#0f75c8] shrink-0">verified</span>
                                <span>हमारा संकल्प: हर पात्र परिवार को किफायती आवास, सम्मानजनक जीवन और बेहतर भविष्य का अवसर प्रदान करना।</span>
                            </div>
                        </article>
                    </div>

                    {{-- Right: Vision & Governance Approach --}}
                    <aside class="lg:col-span-5 space-y-4">
                        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
                            <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[19px]">visibility</span>
                                    </div>
                                    <div>
                                        <h2 class="text-sm font-bold text-[#0b3c74]">हमारा लक्ष्य</h2>
                                        <p class="text-[11px] text-slate-400">किफायती आवास &bull; सम्मानजनक जीवन</p>
                                    </div>
                                </div>
                                <a href="{{ route('vision') }}" class="text-[11px] font-semibold text-[#0f75c8] hover:underline inline-flex items-center gap-0.5">
                                    पूरा देखें <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                </a>
                            </div>

                            <p class="text-xs text-slate-700 leading-6 italic bg-gradient-to-br from-slate-50 to-blue-50/50 border border-slate-200/70 rounded-xl p-3.5">
                                &ldquo;एक ऐसे विकसित और खुशहाल हरियाणा का निर्माण करना, जहाँ हर पात्र परिवार को सुरक्षित, किफायती और सम्मानजनक आवास मिल सके तथा बेहतर जीवन जीने के लिए सभी जरूरी सुविधाएँ और अवसर उपलब्ध हों।&rdquo;
                            </p>
                        </article>

                        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
                            <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[19px]">hub</span>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#0b3c74]">सुशासन एवं दृष्टिकोण</h3>
                                    <p class="text-[11px] text-slate-400">योजनाओं का पारदर्शी क्रियान्वयन</p>
                                </div>
                            </div>
                            <ul class="space-y-2.5 text-xs text-slate-600 leading-5">
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600 mt-0.5 shrink-0">check_circle</span>
                                    <span><strong>सुरक्षा एवं सम्मान:</strong> घर केवल चार दीवारें नहीं, बल्कि परिवार के सम्मान और खुशहाली की नींव है।</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600 mt-0.5 shrink-0">check_circle</span>
                                    <span><strong>पारदर्शी नीतियाँ:</strong> केंद्र और राज्य सरकार की योजनाओं से हर जरूरतमंद तक आवास सुविधा।</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600 mt-0.5 shrink-0">check_circle</span>
                                    <span><strong>सुव्यवस्थित क्षेत्र:</strong> सड़क, बिजली, पानी, शिक्षा, स्वास्थ्य व परिवहन जैसी मूलभूत सुविधाएँ।</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600 mt-0.5 shrink-0">check_circle</span>
                                    <span><strong>डिजिटल सुशासन:</strong> ऑनलाइन आवेदन, पात्रता जाँच और पारदर्शी ई-ड्रॉ प्रणाली।</span>
                                </li>
                            </ul>
                        </article>
                    </aside>

                </div>
            </div>

        </div>
    </section>
</main>
@include('partials.rightSidebar')
@endsection
