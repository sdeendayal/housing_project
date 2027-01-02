<style>
    /* ==========================================================================
       Google Translate Top Banner & Layout Shift Elimination (Pure CSS - 0ms CPU)
       ========================================================================== */
    
    /* 1. Eliminate the Google Translate top banner frame completely across ALL pages */
    .goog-te-banner-frame,
    .goog-te-banner-frame.skiptranslate,
    iframe.goog-te-banner-frame,
    iframe[class*="goog-te-banner-frame"],
    iframe[id*="goog-te-banner-frame"],
    .goog-te-balloon-frame,
    #goog-gt-tt,
    .goog-tooltip,
    .goog-tooltip:hover {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        height: 0 !important;
        width: 0 !important;
        max-height: 0 !important;
        max-width: 0 !important;
        position: absolute !important;
        top: -99999px !important;
        left: -99999px !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 none !important;
        pointer-events: none !important;
        z-index: -9999 !important;
    }

    /* 2. Hide any skiptranslate banner containers injected directly into body */
    body > .skiptranslate,
    body > iframe.goog-te-banner-frame,
    body > iframe[src*="javascript:"] {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        width: 0 !important;
        position: absolute !important;
        top: -99999px !important;
        pointer-events: none !important;
    }

    /* 3. Keep the actual language switcher dropdown visible and aligned inside its container */
    #google_translate_element,
    #google_translate_element .skiptranslate,
    #google_translate_element .goog-te-gadget {
        display: inline-flex !important;
        align-items: center !important;
        visibility: visible !important;
        position: static !important;
    }

    /* 4. Permanently force html & body to top: 0px and static positioning */
    html {
        top: 0px !important;
    }
    body {
        top: 0px !important;
        position: static !important;
        min-height: 100% !important;
    }

    /* 5. Prevent Google translate text highlight and hover underlines */
    .goog-text-highlight {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }

    /* 6. Clean, compact, professional styling for the language dropdown widget */
    #google_translate_element select option[value=""] {
        display: none !important;
    }
    #google_translate_element select,
    #google_translate_element .goog-te-combo {
        display: inline-block !important;
        padding: 3px 26px 3px 10px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        line-height: 1.4 !important;
        color: #1e293b !important;
        background-color: #ffffff !important;
        background-repeat: no-repeat !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
        cursor: pointer !important;
        outline: none !important;
        height: 28px !important;
        min-width: 92px !important;
        transition: all 0.15s ease-in-out !important;
        font-family: inherit !important;
    }
    #google_translate_element select:hover,
    #google_translate_element .goog-te-combo:hover {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15) !important;
    }
    #google_translate_element select:focus,
    #google_translate_element .goog-te-combo:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2) !important;
    }

    /* Cohesive glass pill styling inside the dark blue main header */
    header.hfa-main-header #google_translate_element select,
    header.hfa-main-header #google_translate_element .goog-te-combo {
        appearance: none !important;
        -webkit-appearance: none !important;
        height: 44px !important;
        min-width: 112px !important;
        padding: 0 30px 0 34px !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.01em !important;
        line-height: 1 !important;
        color: #ffffff !important;
        background-color: rgba(255, 255, 255, 0.12) !important;
        background-image:
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23bae6fd' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cpath d='M2 12h20'/%3E%3Cpath d='M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z'/%3E%3C/svg%3E"),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23e0f2fe' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat, no-repeat !important;
        background-position: 11px center, right 10px center !important;
        background-size: 15px 15px, 13px 13px !important;
        border: 1px solid rgba(255, 255, 255, 0.30) !important;
        border-radius: 12px !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.16) !important;
        transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease !important;
    }
    header.hfa-main-header #google_translate_element select:hover,
    header.hfa-main-header #google_translate_element .goog-te-combo:hover {
        background-color: rgba(255, 255, 255, 0.20) !important;
        border-color: rgba(186, 230, 253, 0.78) !important;
        box-shadow: 0 8px 22px rgba(14, 165, 233, 0.28) !important;
        transform: translateY(-2px) !important;
    }
    header.hfa-main-header #google_translate_element select:focus,
    header.hfa-main-header #google_translate_element .goog-te-combo:focus {
        border-color: rgba(255, 255, 255, 0.85) !important;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.32) !important;
    }
    header.hfa-main-header #google_translate_element select option,
    header.hfa-main-header #google_translate_element .goog-te-combo option {
        background-color: #ffffff !important;
        color: #0f172a !important;
        font-weight: 600 !important;
    }
    @media (max-width: 1023px) {
        header.hfa-main-header #google_translate_element select,
        header.hfa-main-header #google_translate_element .goog-te-combo {
            height: 30px !important;
            min-width: 96px !important;
            padding: 0 24px 0 27px !important;
            font-size: 11.5px !important;
            border-radius: 8px !important;
            background-position: 8px center, right 7px center !important;
            background-size: 13px 13px, 11px 11px !important;
        }
    }
    html.hfa-high-contrast header.hfa-main-header #google_translate_element select,
    html.hfa-high-contrast header.hfa-main-header #google_translate_element .goog-te-combo {
        background-color: #000000 !important;
        background-image: none !important;
        color: #ffea00 !important;
        border-color: #ffea00 !important;
        box-shadow: none !important;
        appearance: auto !important;
        -webkit-appearance: auto !important;
        padding: 0 10px !important;
        transform: none !important;
    }

    /* Hide Google branding & clutter in the widget for a clean UI */
    .goog-te-gadget {
        font-size: 0px !important;
        color: transparent !important;
        line-height: 0 !important;
    }
    .goog-te-gadget .goog-te-combo {
        margin: 0 !important;
    }
    .goog-logo-link,
    .goog-te-gadget-icon {
        display: none !important;
    }

    /* 7. Fast bilingual visibility for marked elements without JS wait */
    html.lang-hi .lang-show-en,
    html.lang-hi [data-who-lang="en"],
    html.lang-hi [data-org-lang="en"],
    html.lang-hi [data-about-language="en"],
    html.lang-hi [data-vision-lang="en"],
    html.lang-hi [data-vision-content="en"] {
        display: none !important;
    }
    html.lang-hi .lang-show-hi,
    html.lang-hi span[data-who-lang="hi"],
    html.lang-hi span[data-org-lang="hi"],
    html.lang-hi span[data-about-language="hi"],
    html.lang-hi [data-vision-lang="hi"] {
        display: inline !important;
    }
    html.lang-hi div[data-who-lang="hi"],
    html.lang-hi div[data-org-lang="hi"],
    html.lang-hi div[data-about-language="hi"],
    html.lang-hi [data-vision-content="hi"],
    html.lang-en div[data-who-lang="en"],
    html.lang-en div[data-org-lang="en"],
    html.lang-en div[data-about-language="en"],
    html.lang-en [data-vision-content="en"] {
        display: block !important;
    }
    html.lang-en .lang-show-en,
    html.lang-en span[data-who-lang="en"],
    html.lang-en span[data-org-lang="en"],
    html.lang-en span[data-about-language="en"],
    html.lang-en [data-vision-lang="en"] {
        display: inline !important;
    }
    html.lang-en .lang-show-hi,
    html.lang-en [data-who-lang="hi"],
    html.lang-en [data-org-lang="hi"],
    html.lang-en [data-about-language="hi"],
    html.lang-en [data-vision-lang="hi"],
    html.lang-en [data-vision-content="hi"] {
        display: none !important;
    }
</style>

<script>
    /* Ultra-Fast, Non-Blocking Google Translate Shield */
    (function () {
        if (window.__gtHeadLoaded) return;
        window.__gtHeadLoaded = true;

        // 1. Clean single-cookie management (fixes duplicate domain=.host googtrans bug on live domains)
        function clearDomainGoogtransCookies() {
            var host = window.location.hostname;
            if (!host || /^[0-9.]+$/.test(host) || host === 'localhost') {
                return;
            }
            var parts = host.split('.');
            for (var i = 0; i < parts.length - 1; i++) {
                var dom = parts.slice(i).join('.');
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=.' + dom;
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=' + dom;
            }
        }

        function readPreferredLang() {
            try {
                var stored = localStorage.getItem('hfa_preferred_lang');
                if (stored === 'en' || stored === 'hi') {
                    return stored;
                }
            } catch (e) {}

            var cookies = document.cookie.split(';');
            var found = null;
            for (var c = 0; c < cookies.length; c++) {
                var ck = cookies[c].trim();
                if (ck.indexOf('googtrans=') === 0) {
                    var val = ck.substring('googtrans='.length);
                    if (val.indexOf('/en/en') !== -1 || val.indexOf('/auto/en') !== -1) {
                        return 'en';
                    }
                    if (val.indexOf('/en/hi') !== -1 || val.indexOf('/auto/hi') !== -1) {
                        found = 'hi';
                    }
                }
            }
            return found || 'hi';
        }

        function setPreferredLang(lang) {
            var normalized = (lang === 'en') ? 'en' : 'hi';
            try {
                localStorage.setItem('hfa_preferred_lang', normalized);
            } catch (e) {}
            clearDomainGoogtransCookies();
            var target = (normalized === 'en') ? '/en/en' : '/en/hi';
            document.cookie = 'googtrans=' + target + '; path=/; SameSite=Lax';
            // Immediately toggle html.lang-hi / html.lang-en so bilingual UI updates on first click (no delay/flicker)
            if (normalized === 'hi') {
                document.documentElement.classList.add('lang-hi');
                document.documentElement.classList.remove('lang-en');
            } else {
                document.documentElement.classList.add('lang-en');
                document.documentElement.classList.remove('lang-hi');
            }
            return normalized;
        }

        window.__gtSetLang = setPreferredLang;
        window.__gtGetLang = readPreferredLang;

        // Always wipe conflicting domain-level googtrans cookies and enforce a single host-only cookie
        var initialLang = readPreferredLang();
        setPreferredLang(initialLang);

        // Helper to check language and toggle html.lang-hi / html.lang-en immediately
        function updateLangClass() {
            var isHindi = (readPreferredLang() === 'hi');
            if (isHindi) {
                document.documentElement.classList.add('lang-hi');
                document.documentElement.classList.remove('lang-en');
            } else {
                document.documentElement.classList.add('lang-en');
                document.documentElement.classList.remove('lang-hi');
            }
            return isHindi;
        }

        // Apply class immediately in <head> before <body> renders
        updateLangClass();

        var isProtecting = false;
        var HINDI_RESTORE_REGEX = /एमएमएसवाई|एमएमजीए|एमएमजीवाय|एमएमजीएवी|ईडब्ल्यूएस|पीएमएवाई/;
        var HINDI_RESTORE_MAP = [
            { regex: /एमएमएसवाई/g, replace: 'MMSAY' },
            { regex: /एमएमजीए/g, replace: 'MMGAY' },
            { regex: /एमएमजीवाय/g, replace: 'MMGAY' },
            { regex: /एमएमजीएवी/g, replace: 'MMGAV' },
            { regex: /ईडब्ल्यूएस/g, replace: 'EWS' },
            { regex: /पीएमएवाई/g, replace: 'PMAY' }
        ];

        // Replacement maps for Department of Housing For All & Housing For All
        var HINDI_DEPT_REPLACEMENTS = [
            // Google Translate literal translations to official Hindi
            { regex: /सभी के लिए आवास विभाग,\s*हरियाणा सरकार/g, replace: 'हाउसिंग फॉर ऑल विभाग, हरियाणा सरकार' },
            { regex: /सभी के लिए आवास विभाग,\s*हरियाणा/g, replace: 'हाउसिंग फॉर ऑल विभाग, हरियाणा' },
            { regex: /सभी के लिए आवास विभाग/g, replace: 'हाउसिंग फॉर ऑल विभाग' },
            { regex: /सबके लिए आवास विभाग/g, replace: 'हाउसिंग फॉर ऑल विभाग' },
            { regex: /सभी के लिए आवास,\s*हरियाणा/g, replace: 'हाउसिंग फॉर ऑल, हरियाणा' },
            { regex: /सभी के लिए आवास/g, replace: 'हाउसिंग फॉर ऑल' },
            { regex: /सबके लिए आवास/g, replace: 'हाउसिंग फॉर ऑल' },

            // English phrases to official Hindi
            { regex: /Department of Housing [Ff]or All,\s*Government of Haryana/g, replace: 'हाउसिंग फॉर ऑल विभाग, हरियाणा सरकार' },
            { regex: /Department of Housing [Ff]or All\s*•\s*Government of Haryana/g, replace: 'हाउसिंग फॉर ऑल विभाग • हरियाणा सरकार' },
            { regex: /Department of Housing [Ff]or All,\s*Haryana/g, replace: 'हाउसिंग फॉर ऑल विभाग, हरियाणा' },
            { regex: /Department of Housing [Ff]or All/g, replace: 'हाउसिंग फॉर ऑल विभाग' },
            { regex: /DEPARTMENT OF HOUSING FOR ALL,\s*HARYANA/g, replace: 'हाउसिंग फॉर ऑल विभाग, हरियाणा' },
            { regex: /DEPARTMENT OF HOUSING FOR ALL/g, replace: 'हाउसिंग फॉर ऑल विभाग' },
            { regex: /Housing [Ff]or All Department,\s*Haryana/g, replace: 'हाउसिंग फॉर ऑल विभाग, हरियाणा' },
            { regex: /Housing [Ff]or All Department/g, replace: 'हाउसिंग फॉर ऑल विभाग' },
            { regex: /Directorate of Housing [Ff]or All/g, replace: 'हाउसिंग फॉर ऑल निदेशालय' },
            { regex: /Housing [Ff]or All,\s*Haryana/g, replace: 'हाउसिंग फॉर ऑल, हरियाणा' },
            { regex: /Housing [Ff]or All Haryana/g, replace: 'हाउसिंग फॉर ऑल, हरियाणा' },
            { regex: /Housing [Ff]or All/g, replace: 'हाउसिंग फॉर ऑल' },
            { regex: /HOUSING FOR ALL/g, replace: 'हाउसिंग फॉर ऑल' },

            // Location name corrections (Charkhi Dadri & Jagadhri)
            { regex: /चरकी[\s\-]*दादरी/g, replace: 'चरखी दादरी' },
            { regex: /जगधरी/g, replace: 'जगाधरी' },
            { regex: /Charki[\s\-]*Dadri/gi, replace: 'चरखी दादरी' },
            { regex: /Charkhi[\s\-]*Dadri/gi, replace: 'चरखी दादरी' },
            { regex: /Jagadhri/gi, replace: 'जगाधरी' },

            // Vision, Help, Org Chart & Who's Who corrections
            { regex: /गहना\s*आवास/g, replace: 'सम्मानजनक आवास' },
            { regex: /Housing with Dignity/gi, replace: 'सम्मानजनक आवास' },
            { regex: /हमारा\s+नज़रिया|हमारा\s+नजरिया/g, replace: 'हमारा लक्ष्य' },
            { regex: /(^|[^\u0900-\u097F])मदद([^\u0900-\u097F]|$)/g, replace: '$1सहायता$2' },
            { regex: /नियमावली/g, replace: 'विभागीय संरचना' },
            { regex: /संगठन चार्ट/g, replace: 'विभागीय संरचना' },
            { regex: /Organisation Chart/gi, replace: 'विभागीय संरचना' },
            { regex: /कौन कौन है/g, replace: 'कौन क्या है' },
            { regex: /Who's Who/gi, replace: 'कौन क्या है' },

            // Absolute anti-hallucination / Director General corrections
            { regex: /आख़िर|आखिर/g, replace: 'महानिदेशक' },
            { regex: /श्री\s+चन्द्र\s+शेखर\s+खरे[,\s]+आई[\.\s]*एस[\.\s]*एस/g, replace: 'श्री चन्द्र शेखर खरे, आई.ए.एस' },
            { regex: /निदेशक[\s\-]+जनरल|डायरेक्टर[\s\-]+जनरल/g, replace: 'महानिदेशक' },
            { regex: /Director[\s\-]+General/gi, replace: 'महानिदेशक' },

            // Latest News corrections
            { regex: /ताज़ा\s+खबर|ताजा\s+खबर|ताज़ा\s+ख़बर|ताजा\s+ख़बर/g, replace: 'नवीनतम समाचार' },
            { regex: /Latest News/gi, replace: 'नवीनतम समाचार' },

            // Physical Possession corrections
            { regex: /भौतिक\s+स्वामित्व\s+आवेदन\s+पोर्टल|भौतिक\s+कब्जा\s+आवेदन\s+पोर्टल|भौतिक\s+कब्ज़ा\s+आवेदन\s+पोर्टल/g, replace: '1 मरला प्लॉट का कब्ज़ा आवेदन पोर्टल' },
            { regex: /Physical Possession Application Portal/gi, replace: '1 मरला प्लॉट का कब्ज़ा आवेदन पोर्टल' },
            { regex: /भौतिक\s+स्वामित्व\s+योजना|भौतिक\s+कब्जा\s+योजना|भौतिक\s+कब्ज़ा\s+योजना/g, replace: '1 मरला प्लॉट का कब्ज़ा योजना' },
            { regex: /Physical Possession Scheme/gi, replace: '1 मरला प्लॉट का कब्ज़ा योजना' },
            { regex: /भौतिक\s+स्वामित्व|भौतिक\s+कब्जा|भौतिक\s+कब्ज़ा/g, replace: '1 मरला प्लॉट का कब्ज़ा' }
        ];

        var ENGLISH_DEPT_REPLACEMENTS = [
            { regex: /हाउसिंग फॉर ऑल विभाग,\s*हरियाणा सरकार/g, replace: 'Department of Housing For All, Government of Haryana' },
            { regex: /हाउसिंग फॉर ऑल विभाग\s*•\s*हरियाणा सरकार/g, replace: 'Department of Housing for All • Government of Haryana' },
            { regex: /हाउसिंग फॉर ऑल विभाग,\s*हरियाणा/g, replace: 'Department of Housing For All, Haryana' },
            { regex: /हाउसिंग फॉर ऑल विभाग/g, replace: 'Department of Housing For All' },
            { regex: /हाउसिंग फॉर ऑल निदेशालय/g, replace: 'Directorate of Housing For All' },
            { regex: /हाउसिंग फॉर ऑल,\s*हरियाणा/g, replace: 'Housing For All, Haryana' },
            { regex: /हाउसिंग फॉर ऑल/g, replace: 'Housing For All' },
            { regex: /चरखी दादरी/g, replace: 'Charkhi Dadri' },
            { regex: /जगाधरी/g, replace: 'Jagadhri' },
            { regex: /हमारा लक्ष्य/g, replace: 'Our Vision' },
            { regex: /सम्मानजनक आवास/g, replace: 'Housing with Dignity' },
            { regex: /सहायता/g, replace: 'Help' },
            { regex: /विभागीय संरचना/g, replace: 'Organisation Chart' },
            { regex: /कौन क्या है/g, replace: "Who's Who" },
            { regex: /महानिदेशक/g, replace: 'Director General' },
            { regex: /नवीनतम समाचार/g, replace: 'Latest News' },
            { regex: /1 मरला प्लॉट का कब्ज़ा आवेदन पोर्टल/g, replace: 'Physical Possession Application Portal' },
            { regex: /1 मरला प्लॉट का कब्ज़ा योजना/g, replace: 'Physical Possession Scheme' },
            { regex: /1 मरला प्लॉट का कब्ज़ा/g, replace: 'Physical Possession' }
        ];

        // 2. High-performance targeted protection
        function fastProtectUI() {
            if (isProtecting) return;
            isProtecting = true;

            try {
                // Check if current mode is Hindi and update root class
                var isHindi = updateLangClass();

                // 2A-0. Emergency check: under NO CONDITION should 'आख़िर' or 'आखिर' exist in Hindi mode
                if (isHindi && document.body) {
                    var rawText = document.body.textContent || '';
                    if (rawText.indexOf('आख़िर') !== -1 || rawText.indexOf('आखिर') !== -1) {
                        var badWalker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
                        var badNode;
                        while ((badNode = badWalker.nextNode())) {
                            if (/आख़िर|आखिर/.test(badNode.nodeValue)) {
                                badNode.nodeValue = badNode.nodeValue.replace(/आख़िर|आखिर/g, 'महानिदेशक');
                                if (badNode.parentElement) {
                                    badNode.parentElement.classList.add('notranslate');
                                    badNode.parentElement.setAttribute('translate', 'no');
                                }
                            }
                        }
                    }
                }

                // 2A. Update 'Home', 'Our Vision', and 'Help' navigation links
                var homeEls = document.querySelectorAll('.nav-home-text');
                for (var h = 0; h < homeEls.length; h++) {
                    var hel = homeEls[h];
                    var htxt = hel.textContent.trim();
                    if (isHindi) {
                        if (htxt === 'घर' || htxt === 'Home') {
                            hel.innerHTML = '<span class="notranslate" translate="no">होम</span>';
                        }
                    } else {
                        if (htxt === 'होम' || htxt === 'घर') {
                            hel.innerHTML = '<span class="notranslate" translate="no">Home</span>';
                        }
                    }
                }

                // Protect and update any Our Vision / Help navigation links without bilingual wrapper
                var visionLinks = document.querySelectorAll('a[href*="vision"]:not(.notranslate)');
                for (var vl = 0; vl < visionLinks.length; vl++) {
                    var vnode = visionLinks[vl];
                    var vtxt = vnode.textContent.trim();
                    if (isHindi) {
                        if (vtxt === 'Our Vision' || vtxt === 'हमारा नज़रिया' || vtxt === 'हमारा नजरिया') {
                            vnode.innerHTML = '<span class="material-symbols-outlined notranslate text-[18px]" translate="no">visibility</span> <span class="notranslate" translate="no">हमारा लक्ष्य</span>';
                            vnode.classList.add('notranslate');
                            vnode.setAttribute('translate', 'no');
                        }
                    }
                }

                var helpLinks = document.querySelectorAll('a[href*="help"]:not(.notranslate)');
                for (var hl = 0; hl < helpLinks.length; hl++) {
                    var hnode = helpLinks[hl];
                    var htxt = hnode.textContent.trim();
                    if (isHindi) {
                        if (htxt === 'Help' || htxt === 'मदद' || htxt === 'HELP') {
                            hnode.innerHTML = '<span class="material-symbols-outlined notranslate text-[18px]" translate="no">help</span> <span class="notranslate" translate="no">सहायता</span>';
                            hnode.classList.add('notranslate');
                            hnode.setAttribute('translate', 'no');
                        }
                    }
                }

                // 2B. Fast-protect icon elements
                var icons = document.querySelectorAll('.material-symbols-outlined:not(.notranslate), .material-symbols-rounded:not(.notranslate), .material-symbols-sharp:not(.notranslate), .material-icons:not(.notranslate), [class*="material-symbols"]:not(.notranslate), .fa:not(.notranslate), [class*="fa-"]:not(.notranslate), .bi:not(.notranslate), [data-lucide]:not(.notranslate)');
                for (var i = 0; i < icons.length; i++) {
                    icons[i].classList.add('notranslate');
                    icons[i].setAttribute('translate', 'no');
                }

                // 2C. Fast-protect captcha elements
                var captchas = document.querySelectorAll('#captchaText:not(.notranslate), .captcha-badge:not(.notranslate)');
                for (var cap = 0; cap < captchas.length; cap++) {
                    captchas[cap].classList.add('notranslate');
                    captchas[cap].setAttribute('translate', 'no');
                }

                // 2D. Update document title
                if (document.title) {
                    if (isHindi) {
                        if (/Department of Housing [Ff]or All|Housing [Ff]or All/i.test(document.title)) {
                            document.title = document.title
                                .replace(/Department of Housing [Ff]or All/gi, 'हाउसिंग फॉर ऑल विभाग')
                                .replace(/Housing [Ff]or All/gi, 'हाउसिंग फॉर ऑल');
                        }
                    } else {
                        if (/हाउसिंग फॉर ऑल विभाग|हाउसिंग फॉर ऑल/.test(document.title)) {
                            document.title = document.title
                                .replace(/हाउसिंग फॉर ऑल विभाग/g, 'Department of Housing For All')
                                .replace(/हाउसिंग फॉर ऑल/g, 'Housing For All');
                        }
                    }
                }

                // 2E. Sync local page selectors if present
                var localSelectors = ['aboutLanguage', 'whoLanguage', 'orgLanguage', 'visionLanguage'];
                for (var s = 0; s < localSelectors.length; s++) {
                    var selEl = document.getElementById(localSelectors[s]);
                    if (selEl) {
                        var targetVal = isHindi ? 'hi' : 'en';
                        if (selEl.value !== targetVal) {
                            selEl.value = targetVal;
                            selEl.dispatchEvent(new Event('change'));
                        }
                    }
                }

                // 2F. Process text nodes across body for Department of Housing For All, Locations, Nav & Schemes
                var targetDeptRegex = isHindi
                    ? /Department of Housing|Housing [Ff]or All|HOUSING FOR ALL|सभी के लिए आवास|सबके लिए आवास|चरकी|जगधरी|Charkhi|Charki|Jagadhri|हमारा\s+नज़रिया|हमारा\s+नजरिया|मदद|नियमावली|संगठन चार्ट|Organisation Chart|कौन कौन है|Who's Who|आख़िर|आखिर|Director[\s\-]+General|निदेशक[\s\-]+जनरल|डायरेक्टर[\s\-]+जनरल|Latest News|ताज़ा\s+खबर|ताजा\s+खबर|ताज़ा\s+ख़बर|ताजा\s+ख़बर|भौतिक\s+स्वामित्व|भौतिक\s+कब्जा|भौतिक\s+कब्ज़ा|Physical Possession/i
                    : /हाउसिंग फॉर ऑल|चरखी दादरी|जगाधरी|हमारा लक्ष्य|सहायता|विभागीय संरचना|कौन क्या है|महानिदेशक|नवीनतम समाचार|1 मरला प्लॉट का कब्ज़ा/;

                var bodyText = document.body ? (document.body.textContent || '') : '';
                var shouldProcessDept = targetDeptRegex.test(bodyText);
                var shouldProcessSchemes = isHindi && HINDI_RESTORE_REGEX.test(bodyText);

                if (document.body && (shouldProcessDept || shouldProcessSchemes)) {
                    var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
                    var node;
                    while ((node = walker.nextNode())) {
                        var parent = node.parentElement;
                        if (!parent) continue;

                        var tag = parent.tagName;
                        if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'TEXTAREA' || tag === 'INPUT' || tag === 'CODE' || tag === 'PRE') {
                            continue;
                        }

                        var text = node.nodeValue;
                        var originalText = text;

                        // Never skip if node contains 'आख़िर' or 'आखिर' in Hindi mode
                        var isUrgentFix = isHindi && /आख़िर|आखिर/.test(text);

                        if (!isUrgentFix) {
                            // Skip elements inside bilingual containers with specific data-attributes if in English mode
                            if (!isHindi && parent.closest && parent.closest('[data-about-language="hi"], [data-org-lang="hi"], [data-vision-lang="hi"], [data-vision-content="hi"], [data-who-lang="hi"]')) {
                                continue;
                            }

                            // Skip elements that already have dedicated bilingual classes
                            if (parent.closest && parent.closest('.lang-show-en, .lang-show-hi')) {
                                continue;
                            }
                        }

                        // Restore English scheme acronyms (MMSAY, etc.) if translated
                        if (isHindi && HINDI_RESTORE_REGEX.test(text)) {
                            for (var m = 0; m < HINDI_RESTORE_MAP.length; m++) {
                                text = text.replace(HINDI_RESTORE_MAP[m].regex, HINDI_RESTORE_MAP[m].replace);
                            }
                        }

                        // Department of Housing For All & Housing For All translations
                        if (isHindi) {
                            if (targetDeptRegex.test(text)) {
                                for (var d = 0; d < HINDI_DEPT_REPLACEMENTS.length; d++) {
                                    text = text.replace(HINDI_DEPT_REPLACEMENTS[d].regex, HINDI_DEPT_REPLACEMENTS[d].replace);
                                }
                            }
                        } else {
                            if (targetDeptRegex.test(text)) {
                                for (var e = 0; e < ENGLISH_DEPT_REPLACEMENTS.length; e++) {
                                    text = text.replace(ENGLISH_DEPT_REPLACEMENTS[e].regex, ENGLISH_DEPT_REPLACEMENTS[e].replace);
                                }
                            }
                        }

                        if (text !== originalText) {
                            node.nodeValue = text;
                            if (isHindi) {
                                parent.classList.add('notranslate');
                                parent.setAttribute('translate', 'no');
                            }
                        }
                    }
                }
            } catch (err) {
                // Silently avoid performance degradation
            } finally {
                isProtecting = false;
            }
        }

        window.fastProtectUI = fastProtectUI;
        window.protectAllUIElements = fastProtectUI;

        // 3. Debounced MutationObserver (yields to paint/animations, zero main-thread freezing)
        var debounceTimer = null;
        function requestProtection() {
            if (debounceTimer) return;
            debounceTimer = setTimeout(function () {
                debounceTimer = null;
                fastProtectUI();
            }, 220);
        }

        if (window.MutationObserver) {
            var observer = new MutationObserver(function (mutations) {
                for (var m = 0; m < mutations.length; m++) {
                    var mut = mutations[m];
                    if (mut.type === 'characterData' || (mut.type === 'childList' && mut.addedNodes.length > 0)) {
                        requestProtection();
                        break;
                    }
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                fastProtectUI();
                if (document.body) {
                    observer.observe(document.body, {
                        childList: true,
                        subtree: true,
                        characterData: true
                    });
                }
            });
        } else {
            document.addEventListener('DOMContentLoaded', fastProtectUI);
        }
    })();
</script>
