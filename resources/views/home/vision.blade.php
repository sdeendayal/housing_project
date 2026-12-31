@extends('layouts.app')

@section('title', 'Our Vision - Department of Housing For All')

@section('content')

<main class="lg:col-span-2">
    <section class="bg-[#eef3f9] py-4">
        <div class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 space-y-4">

            {{-- ENGLISH CONTENT --}}
            <div data-vision-content="en" hidden class="space-y-4">

                {{-- Compact Vision Hero Banner --}}
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0b3c74] via-[#0f5499] to-[#0f75c8] text-white shadow-md p-5 sm:p-6 border border-blue-900/20">
                    <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-semibold tracking-wide uppercase">
                                <span class="material-symbols-outlined text-[15px]">visibility</span>
                                <span data-vision-lang="en" hidden>Our Vision</span>
                            </div>
                            <span class="text-[11px] font-medium text-blue-100">
                                Affordable Homes &bull; Dignified Lives &bull; Sustainable Communities
                            </span>
                        </div>

                        <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl p-4">
                            <p class="text-sm sm:text-[15px] leading-relaxed font-medium text-white">
                                &ldquo;To build an inclusive and sustainable Haryana where every eligible family has access to safe, secure, affordable and dignified housing, supported by essential infrastructure and opportunities for a better quality of life.&rdquo;
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 4 Core Pillars --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0f75c8] border border-blue-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">home</span>
                            </div>
                            <h2 class="text-sm font-bold text-[#0b3c74]">Housing with Dignity</h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-6">
                            The Department of Housing For All envisions housing as more than a physical structure &mdash; it is a foundation for dignity, security, social empowerment and economic well-being.
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">policy</span>
                            </div>
                            <h2 class="text-sm font-bold text-[#0b3c74]">Inclusive Policies</h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-6">
                            Our vision is to bridge the gap between housing needs and affordability through inclusive policies, innovative housing solutions, transparent governance and effective implementation of Central and State Government initiatives.
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">location_city</span>
                            </div>
                            <h2 class="text-sm font-bold text-[#0b3c74]">Sustainable Communities</h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-6">
                            We aspire to develop well-planned and sustainable communities with access to essential civic amenities, public transportation, employment opportunities, education, healthcare and other community services, ensuring affordable and quality living.
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">devices</span>
                            </div>
                            <h2 class="text-sm font-bold text-[#0b3c74]">Technology Driven Governance</h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-6">
                            Through technology-driven service delivery, institutional coordination and citizen-centric governance, the Department is committed to making housing opportunities accessible, equitable and sustainable for eligible households across urban and rural Haryana.
                        </p>
                    </article>

                </div>

                {{-- Closing Vision Strip --}}
                <div class="bg-white rounded-2xl border border-blue-200/80 shadow-sm px-5 py-4 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0f75c8] border border-blue-100 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">emoji_objects</span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#0f75c8]">Our Commitment</h3>
                        <p class="text-xs sm:text-sm font-semibold text-[#0b3c74] mt-0.5">
                            Beyond Housing &mdash; Creating Opportunities, Empowering Communities and Building a Better Haryana.
                        </p>
                    </div>
                </div>

            </div>

            {{-- HINDI CONTENT --}}
            <div data-vision-content="hi" class="space-y-4">

                {{-- Compact Vision Hero Banner --}}
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0b3c74] via-[#0f5499] to-[#0f75c8] text-white shadow-md p-5 sm:p-6 border border-blue-900/20">
                    <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-semibold tracking-wide">
                                <span class="material-symbols-outlined text-[15px]">visibility</span>
                                <span data-vision-lang="hi">हमारा लक्ष्य</span>
                            </div>
                            <span class="text-[11px] font-medium text-blue-100">
                                किफायती आवास &bull; सम्मानजनक जीवन &bull; बेहतर भविष्य
                            </span>
                        </div>

                        <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl p-4">
                            <p class="text-sm sm:text-[15px] leading-relaxed font-medium text-white">
                                &ldquo;एक ऐसे विकसित और खुशहाल हरियाणा का निर्माण करना, जहाँ हर पात्र परिवार को सुरक्षित, किफायती और सम्मानजनक आवास मिल सके तथा बेहतर जीवन जीने के लिए सभी जरूरी सुविधाएँ और अवसर उपलब्ध हों।&rdquo;
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 4 Core Pillars --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0f75c8] border border-blue-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">home</span>
                            </div>
                            <h2 class="text-sm font-bold text-[#0b3c74]">सम्मानजनक आवास</h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-6">
                            <strong>हाउसिंग फॉर ऑल विभाग, हरियाणा सरकार</strong> का मानना है कि घर केवल चार दीवारों और छत का नाम नहीं है, बल्कि यह हर परिवार की सुरक्षा, सम्मान, खुशहाली और बेहतर भविष्य की नींव है।
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">policy</span>
                            </div>
                            <h2 class="text-sm font-bold text-[#0b3c74]">समावेशी नीतियाँ</h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-6">
                            हमारा लक्ष्य केंद्र और राज्य सरकार की विभिन्न आवास योजनाओं के माध्यम से आर्थिक रूप से कमजोर और जरूरतमंद परिवारों के लिए घर का सपना साकार करना है। इसके लिए विभाग पारदर्शी व्यवस्था, नई तकनीक और बेहतर योजनाओं के माध्यम से पात्र परिवारों तक आवास सुविधाएँ पहुँचाने के लिए प्रतिबद्ध है।
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">location_city</span>
                            </div>
                            <h2 class="text-sm font-bold text-[#0b3c74]">सुव्यवस्थित एवं सुविधाजनक आवासीय क्षेत्र</h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-6">
                            विभाग का विजन केवल किफायती मकान या प्लॉट उपलब्ध करवाने तक सीमित नहीं है, बल्कि ऐसे <strong>सुव्यवस्थित और सुविधाजनक आवासीय क्षेत्र विकसित करना</strong> भी है, जहाँ लोगों को सड़क, बिजली, पानी, सफाई, सार्वजनिक परिवहन, रोजगार, शिक्षा, स्वास्थ्य सेवाएँ और रोजमर्रा की अन्य जरूरी सुविधाएँ आसानी से मिल सकें।
                        </p>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">devices</span>
                            </div>
                            <h2 class="text-sm font-bold text-[#0b3c74]">तकनीक आधारित सुशासन</h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-6">
                            विभाग आधुनिक तकनीक, ऑनलाइन सेवाओं और विभिन्न सरकारी संस्थाओं के आपसी सहयोग से आवास योजनाओं को अधिक सरल, पारदर्शी और लोगों की जरूरतों के अनुसार बेहतर बनाने के लिए निरंतर प्रयासरत है, ताकि हरियाणा के शहरी और ग्रामीण क्षेत्रों में पात्र परिवारों को समान अवसर मिल सकें।
                        </p>
                    </article>

                </div>

                {{-- Closing Vision Strip --}}
                <div class="bg-white rounded-2xl border border-blue-200/80 shadow-sm px-5 py-4 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0f75c8] border border-blue-100 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">emoji_objects</span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#0f75c8]">हमारा विजन</h3>
                        <p class="text-xs sm:text-sm font-semibold text-[#0b3c74] mt-0.5">
                            सिर्फ मकान नहीं, बल्कि हर परिवार के लिए सुरक्षित घर, बेहतर अवसर, खुशहाल जीवन और समृद्ध हरियाणा का निर्माण।
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>
</main>

@include('partials.rightSidebar')

@endsection