<nav class="hidden lg:block w-full bg-white border-b border-slate-200 shadow-sm relative z-40">
    <div class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12">
        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-1 lg:gap-1.5 py-1.5 text-center">

            {{-- Home --}}
            <a href="{{ route('home') }}"
                class="flex items-center gap-1.5 px-3 py-1.5 text-[13.5px] font-medium rounded-lg transition-colors
                {{ request()->routeIs('home') ? 'text-civic-blue font-semibold border-b-2 border-civic-accent bg-sky-50/70' : 'text-slate-600 hover:text-civic-blue hover:bg-slate-50' }}">
                <span class="material-symbols-outlined notranslate text-[17px]" translate="no">home</span>
                <span class="nav-home-text">Home</span>
            </a>

            {{-- About Us --}}
            <div class="relative group">
                <button
                    class="flex items-center gap-1.5 px-3 py-1.5 text-[13.5px] font-medium rounded-lg transition-colors notranslate
                    {{ request()->routeIs('introduction','organisation.chart','whos.who')
                        ? 'text-civic-blue font-semibold border-b-2 border-civic-accent bg-sky-50/70'
                        : 'text-slate-600 hover:text-civic-blue hover:bg-slate-50' }}" translate="no">
                    <span class="material-symbols-outlined text-[17px]">info</span>
                    <span class="lang-show-en">About Us</span>
                    <span class="lang-show-hi">हमारे बारे में</span>
                    <span class="material-symbols-outlined text-[17px] transition-transform group-hover:rotate-180">
                        expand_more
                    </span>
                </button>

                <div class="absolute left-0 mt-1 w-64 max-w-[calc(100vw-2rem)] bg-white border border-slate-200 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 overflow-hidden notranslate text-left" translate="no">

                    <a href="{{ route('introduction') }}"
                        class="flex items-center gap-3 px-5 py-3 text-sm border-l-4 transition
                        {{ request()->routeIs('introduction')
                            ? 'bg-blue-50 text-civic-blue border-civic-accent font-medium'
                            : 'text-slate-700 border-transparent hover:bg-slate-50 hover:text-civic-blue' }}">
                        <span class="material-symbols-outlined text-[18px]">description</span>
                        <span class="lang-show-en">Introduction</span>
                        <span class="lang-show-hi">परिचय</span>
                    </a>

                    <a href="{{ route('organisation.chart') }}"
                        class="flex items-center gap-3 px-5 py-3 text-sm border-t border-slate-100 transition
                        {{ request()->routeIs('organisation.chart')
                            ? 'bg-blue-50 text-civic-blue font-medium'
                            : 'text-slate-700 hover:bg-slate-50 hover:text-civic-blue' }}">
                        <span class="material-symbols-outlined text-[18px]">account_tree</span>
                        <span class="lang-show-en">Organisation Chart</span>
                        <span class="lang-show-hi">विभागीय संरचना</span>
                    </a>

                    <a href="{{ route('whos.who') }}"
                        class="flex items-center gap-3 px-5 py-3 text-sm border-t border-slate-100 transition
                        {{ request()->routeIs('whos.who')
                            ? 'bg-blue-50 text-civic-blue font-medium'
                            : 'text-slate-700 hover:bg-slate-50 hover:text-civic-blue' }}">
                        <span class="material-symbols-outlined text-[18px]">groups</span>
                        <span class="lang-show-en">Who's Who</span>
                        <span class="lang-show-hi">कौन क्या है</span>
                    </a>
                </div>
            </div>

            {{-- Our Vision --}}
            <a href="{{ route('vision') }}"
                class="flex items-center gap-1.5 px-3 py-1.5 text-[13.5px] font-medium rounded-lg transition-colors notranslate
                {{ request()->routeIs('vision') ? 'text-civic-blue font-semibold border-b-2 border-civic-accent bg-sky-50/70' : 'text-slate-600 hover:text-civic-blue hover:bg-slate-50' }}" translate="no">
                <span class="material-symbols-outlined text-[17px]">visibility</span>
                <span class="lang-show-en">Our Vision</span>
                <span class="lang-show-hi">हमारा लक्ष्य</span>
            </a>

            {{-- Gallery --}}
            {{-- <a href="{{ route('gallery') }}"
                class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-slate-600 hover:text-civic-blue hover:bg-slate-50 rounded-md transition-colors">
                <span class="material-symbols-outlined notranslate text-[18px]" translate="no">photo_library</span>
                Gallery
            </a> --}}

            {{-- Help --}}
            <a href="{{ route('help') }}"
                class="flex items-center gap-1.5 px-3 py-1.5 text-[13.5px] font-medium rounded-lg transition-colors notranslate
                {{ request()->routeIs('help')
                    ? 'text-civic-blue font-semibold border-b-2 border-civic-accent bg-sky-50/70'
                    : 'text-slate-600 hover:text-civic-blue hover:bg-slate-50' }}" translate="no">
                <span class="material-symbols-outlined text-[17px]">help</span>
                <span class="lang-show-en">Help</span>
                <span class="lang-show-hi">सहायता</span>
            </a>

            {{-- PMAY Portals (Central Schemes) Dropdown --}}
            <div class="relative group ml-1">
                <button
                    class="flex items-center gap-1.5 px-3 py-1.5 text-[13px] font-semibold rounded-lg transition-colors text-sky-800 bg-sky-50/90 hover:bg-sky-100 border border-sky-200/90 notranslate" translate="no">
                    <span class="material-symbols-outlined text-[17px] text-sky-600">apartment</span>
                    <span class="lang-show-en">PMAY Portals</span>
                    <span class="lang-show-hi">PMAY पोर्टल</span>
                    <span class="material-symbols-outlined text-[16px] transition-transform group-hover:rotate-180 text-sky-600">
                        expand_more
                    </span>
                </button>

                <div class="absolute left-1/2 -translate-x-1/2 sm:translate-x-0 sm:left-auto sm:right-0 mt-1 w-72 max-w-[calc(100vw-1.5rem)] bg-white border border-slate-200 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 overflow-hidden text-left">
                    <div class="px-4 py-2.5 bg-gradient-to-r from-sky-600 to-blue-700 text-white text-[11px] font-bold uppercase tracking-wider flex items-center justify-between">
                        <span>PMAY Central Portals</span>
                        <span class="text-[9px] bg-white/20 px-1.5 py-0.5 rounded font-semibold">MoHUA / MoRD</span>
                    </div>

                    <a href="https://pmaymis.gov.in/pmaymis2_2024/PMAY_SURVEY/Applicant_Login.aspx"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center justify-between px-4 py-3 hover:bg-sky-50 text-slate-800 transition-colors border-b border-slate-100 group/u">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px] notranslate" translate="no">apartment</span>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-slate-800 group-hover/u:text-sky-700 notranslate" translate="no">PMAY - Urban (PMAY-U 2.0)</div>
                                <div class="text-[10.5px] text-slate-500">Applicant Login &amp; Survey</div>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-[15px] text-slate-400 group-hover/u:text-sky-600 notranslate" translate="no">open_in_new</span>
                    </a>

                    <a href="https://pmayg.dord.gov.in/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center justify-between px-4 py-3 hover:bg-emerald-50 text-slate-800 transition-colors group/g">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px] notranslate" translate="no">cottage</span>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-slate-800 group-hover/g:text-emerald-700 notranslate" translate="no">PMAY - Gramin (PMAY-G)</div>
                                <div class="text-[10.5px] text-slate-500">Official Portal (DoRD)</div>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-[15px] text-slate-400 group-hover/g:text-emerald-600 notranslate" translate="no">open_in_new</span>
                    </a>
                </div>
            </div>

            {{-- Logout --}}
            @if(Auth::check())
                <a href="{{ route('citizen.logout', ['redirect_to' => route('home')]) }}"
                    class="flex items-center gap-2 px-4 py-2 text-sm font-bold rounded-md shadow-sm transition-colors uppercase tracking-wide border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700">
                    <span class="material-symbols-outlined notranslate text-[18px]" translate="no">logout</span>
                    Logout
                </a>
            @endif

            {{-- Accessibility Controls (A- / A / A+ & High Contrast) on Right --}}
            <div class="ml-auto flex items-center gap-2 shrink-0 pl-3 border-l border-slate-200">
                <div class="hfa-font-controls notranslate" translate="no" role="group" aria-label="Text size controls">
                    <button type="button" data-font-action="dec" title="Decrease font size (A-)" aria-label="Decrease font size">A-</button>
                    <button type="button" data-font-action="reset" title="Normal font size (A)" aria-label="Reset font size to default">A</button>
                    <button type="button" data-font-action="inc" title="Increase font size (A+)" aria-label="Increase font size">A+</button>
                </div>
                <button type="button" class="hfa-contrast-btn notranslate" translate="no" data-contrast-toggle
                    title="High Contrast Mode (ON/OFF)" aria-label="Toggle high contrast mode" aria-pressed="false">
                    <span class="material-symbols-outlined notranslate" translate="no">contrast</span>
                    <span>Contrast</span>
                </button>
            </div>

        </div>
    </div>
</nav>