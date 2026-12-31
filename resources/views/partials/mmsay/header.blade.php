<header class="w-full text-on-primary docked full-width top-0 sticky border-b border-outline-variant shadow-md z-50 bg-no-repeat bg-right bg-cover" style="background-image: linear-gradient(90deg, rgba(6,127,208,1) 0%, rgba(0,51,88,1) 100%), url('{{ asset('header-tp-bg.png') }}');">
    <div class="w-full px-3 sm:px-5 lg:px-8 xl:px-10 2xl:px-12 py-3 flex items-center justify-between gap-3 flex-wrap sm:flex-nowrap">
        <div class="flex items-center space-x-4">
            <!-- Placeholder for Department Logo -->
            <img alt="Department Logo" class="h-16 w-16 object-contain" src="{{ asset('Haryana_emblem.png') }}" />
            <div>
                <h1 class="text-2xl font-bold leading-tight notranslate" translate="no">
                    <span class="lang-show-en">Department of Housing For All</span>
                    <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग</span>
                </h1>
                <p class="text-sm opacity-90 notranslate" translate="no">
                    <span class="lang-show-en">Government of Haryana</span>
                    <span class="lang-show-hi">हरियाणा सरकार</span>
                </p>
            </div>
        </div>
        <!-- Home Button & Google Translate Element -->
        <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
            @include('partials.login-home-button', ['variant' => 'inline'])
            <div id="google_translate_element"></div>
        </div>
    </div>
</header>
