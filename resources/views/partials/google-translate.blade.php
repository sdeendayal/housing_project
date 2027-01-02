{{-- Google Translate Element Script (Optimized & Non-blocking) --}}
<script>
(function () {
    if (window.__gtBodyLoaded) return;
    window.__gtBodyLoaded = true;

    // 1. Google Translate Init Callback
    window.googleTranslateElementInit = function () {
        if (window.google && google.translate) {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,hi',
                autoDisplay: false
            }, 'google_translate_element');
        }
        if (typeof window.fastProtectUI === 'function') {
            window.fastProtectUI();
        }
    };

    // 2. Tidy the Google widget once loaded, then STOP immediately
    function tidyWidget() {
        var box = document.getElementById('google_translate_element');
        var sel = box && box.querySelector('select');
        if (sel && !sel.dataset.tidy) {
            sel.dataset.tidy = '1';
            sel.className = 'goog-te-combo form-select form-select-sm';
            
            // Clean unneeded child elements from gadget
            var gadget = box.querySelector('.goog-te-gadget');
            if (gadget) {
                Array.prototype.slice.call(gadget.childNodes).forEach(function (node) {
                    if (node.nodeType === 3 || (node.nodeType === 1 && node !== sel && !node.contains(sel))) {
                        gadget.removeChild(node);
                    }
                });
            }

            // Keep ONLY English & Hindi options (remove "Select Language" placeholder completely, even if Google re-injects it)
            sel.classList.add('notranslate');
            sel.setAttribute('translate', 'no');

            var cleaningOpts = false;
            function cleanOptionsOnlyEnHi() {
                if (cleaningOpts || !sel) return;
                cleaningOpts = true;
                try {
                    var hasEn = false;
                    var hasHi = false;
                    var changed = false;

                    for (var i = sel.options.length - 1; i >= 0; i--) {
                        var opt = sel.options[i];
                        var val = (opt.value || '').trim().toLowerCase();
                        var txt = (opt.text || '').trim().toLowerCase();

                        if (val === 'en') {
                            hasEn = true;
                            if (opt.text !== 'English') {
                                opt.text = 'English';
                                changed = true;
                            }
                        } else if (val === 'hi') {
                            hasHi = true;
                            if (opt.text !== 'Hindi') {
                                opt.text = 'Hindi';
                                changed = true;
                            }
                        } else if (!val || /select\s*language|भाषा|choose/.test(txt)) {
                            sel.remove(i);
                            changed = true;
                        }
                    }

                    if (!hasEn) {
                        var enOpt = document.createElement('option');
                        enOpt.value = 'en';
                        enOpt.text = 'English';
                        sel.insertBefore(enOpt, sel.firstChild);
                        changed = true;
                    }
                    if (!hasHi) {
                        var hiOpt = document.createElement('option');
                        hiOpt.value = 'hi';
                        hiOpt.text = 'Hindi';
                        sel.appendChild(hiOpt);
                        changed = true;
                    }

                    // Keep dropdown synced to the active language (no blank placeholder ever)
                    var activeLang = document.documentElement.classList.contains('lang-en')
                        ? 'en'
                        : (document.documentElement.classList.contains('lang-hi')
                            ? 'hi'
                            : ((typeof window.__gtGetLang === 'function') ? window.__gtGetLang() : 'hi'));

                    if (changed || !sel.value || (sel.value !== 'en' && sel.value !== 'hi')) {
                        sel.value = (activeLang === 'en') ? 'en' : 'hi';
                    }
                } finally {
                    cleaningOpts = false;
                }
            }

            cleanOptionsOnlyEnHi();
            [150, 450, 1000, 2000, 3500].forEach(function (ms) {
                setTimeout(cleanOptionsOnlyEnHi, ms);
            });

            // Watch Google Translate DOM updates so "Select Language" can NEVER sneak back in
            if (window.MutationObserver) {
                var optObserver = new MutationObserver(function () {
                    cleanOptionsOnlyEnHi();
                });
                optObserver.observe(sel, { childList: true, subtree: true, characterData: true });
            }

            // Hook into change event for 100% reliable SINGLE-CLICK EN <-> HI switch
            var isSwitching = false;
            sel.addEventListener('change', function (ev) {
                if (isSwitching || !ev || !ev.isTrusted) return;

                var picked = sel.value === 'en' ? 'en' : (sel.value === 'hi' ? 'hi' : null);
                if (!picked) return;

                var prevLang = (typeof window.__gtGetLang === 'function') ? window.__gtGetLang() : null;

                if (typeof window.__gtSetLang === 'function') {
                    window.__gtSetLang(picked);
                }

                // If user changed language, perform one clean reload so Google Translate always applies on FIRST click
                if (picked !== prevLang) {
                    isSwitching = true;
                    window.location.reload();
                    return;
                }

                if (typeof window.fastProtectUI === 'function') {
                    window.fastProtectUI();
                }
            });

            return true; // Successfully tidied!
        }
        return false;
    }

    // Check periodically until the select appears (allow slower live networks up to ~10s)
    var tries = 0;
    var timer = setInterval(function () {
        if (tidyWidget() || ++tries > 80) {
            clearInterval(timer);
        }
    }, 120);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', tidyWidget);
    } else {
        tidyWidget();
    }
})();
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" defer></script>
