@extends('layouts.app')

@section('title', 'Help & Support')

@section('content')

    {{-- Main Content --}}
    <main class="lg:col-span-2">
        <section class="bg-[#eef3f9] py-4">
            <div class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 space-y-4">

                {{-- Compact Page Header Banner --}}
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#0f75c8] to-[#0b3c74] text-white flex items-center justify-center shadow-sm shrink-0">
                            <span class="material-symbols-outlined text-[22px]">support_agent</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-lg sm:text-xl font-bold text-[#0b3c74] tracking-tight">Get in Touch</h1>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-semibold">
                                    Helpdesk
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                We are here to help you &mdash; Department of Housing For All, Government of Haryana
                            </p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-1.5 self-start sm:self-center px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-[11px] font-medium text-slate-600 shrink-0">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Mon &ndash; Fri &bull; 9:00 AM &ndash; 5:00 PM</span>
                    </div>
                </div>

                {{-- Balanced 3-Column Contact Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    {{-- Office Address --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0f75c8] border border-blue-100 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">location_on</span>
                                </div>
                                <div>
                                    <h2 class="text-sm font-bold text-[#0b3c74]">Head Office</h2>
                                    <p class="text-[11px] text-slate-400 font-medium">Awas Bhawan, Haryana</p>
                                </div>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed bg-slate-50/80 border border-slate-100 rounded-xl p-3">
                                C-15, Awas Bhawan,<br>
                                Sector 6, Panchkula,<br>
                                Haryana
                            </p>
                        </div>
                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                            <span class="inline-flex items-center gap-1 font-medium">
                                <span class="material-symbols-outlined text-[15px] text-[#0f75c8]">apartment</span>
                                Directorate Office
                            </span>
                            <a href="{{ route('whos.who') }}" class="text-[#0f75c8] font-semibold hover:underline inline-flex items-center gap-0.5">
                                Directory <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    {{-- Official Email --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </div>
                                <div>
                                    <h2 class="text-sm font-bold text-[#0b3c74]">Official Email</h2>
                                    <p class="text-[11px] text-slate-400 font-medium">Portal &amp; Grievance Support</p>
                                </div>
                            </div>
                            <div class="bg-slate-50/80 border border-slate-100 rounded-xl p-3 space-y-1">
                                <p class="text-xs font-semibold text-slate-800 break-all">
                                    <!-- director-hfa[at]hry[dot]gov[dot]in -->
                                         director-hfa[at]hry[dot]gov[dot]in
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    Include your Application No. &amp; registered mobile when writing.
                                </p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-slate-100">
                            <a href="mailto:director-hfa@hry.gov.in"
                                class="w-full inline-flex items-center justify-center gap-1.5 bg-gradient-to-r from-[#0f75c8] to-[#0b3c74] hover:from-[#0d66b0] hover:to-[#09315f] text-white px-4 py-2 rounded-xl text-xs font-semibold shadow-sm transition">
                                <span class="material-symbols-outlined text-[16px]">send</span>
                                Email Us
                            </a>
                        </div>
                    </div>

                    {{-- Helpline Phones --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-200 transition-all p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">call</span>
                                </div>
                                <div>
                                    <h2 class="text-sm font-bold text-[#0b3c74]">Helpline Numbers</h2>
                                    <p class="text-[11px] text-slate-400 font-medium">Direct Telephone Support</p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                @foreach(['0172-2585852', '0172-2568687', '0172-2567233'] as $phone)
                                    <a href="tel:{{ str_replace('-', '', $phone) }}"
                                        class="flex items-center justify-between px-3 py-2 rounded-xl bg-slate-50/90 hover:bg-blue-50 border border-slate-200/80 hover:border-blue-200 transition group">
                                        <span class="text-xs font-semibold text-slate-700 group-hover:text-[#0b3c74] tabular-nums">
                                            {{ $phone }}
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#0f75c8]">
                                            <span class="material-symbols-outlined text-[15px]">call</span>
                                            Call
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Quick Navigation Strip --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-2 text-xs text-slate-600">
                        <span class="material-symbols-outlined text-[18px] text-[#0f75c8]">info</span>
                        <span>Looking for officer contacts or citizen portal login?</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('whos.who') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                            <span class="material-symbols-outlined text-[15px]">groups</span>
                            Who's Who
                        </a>
                        <a href="{{ route('citizen.login') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#0b3c74] border border-blue-200 text-xs font-semibold transition">
                            <span class="material-symbols-outlined text-[15px]">person</span>
                            MMSAY Citizen Login
                        </a>
                        <a href="{{ route('mmgav.villager.login') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition">
                            <span class="material-symbols-outlined text-[15px]">home</span>
                            MMGAY Applicant Login
                        </a>
                    </div>
                </div>

            </div>
        </section>
    </main>

    {{-- Right Sidebar --}}
    @include('partials.rightSidebar')
@endsection
