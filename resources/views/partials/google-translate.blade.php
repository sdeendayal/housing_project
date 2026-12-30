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

            var first = sel.options[0];
            if (first) {
                first.text = 'भाषा (Language)';
            }

            // Hook into change event for reliable EN/HI cookie sync + instant UI updates
            sel.addEventListener('change', function () {
                var picked = sel.value === 'en' ? 'en' : (sel.value === 'hi' ? 'hi' : null);
                if (picked && typeof window.__gtSetLang === 'function') {
                    window.__gtSetLang(picked);
                }
                [50, 150, 350, 800].forEach(function (ms) {
                    setTimeout(function () {
                        if (picked && typeof window.__gtSetLang === 'function') {
                            window.__gtSetLang(picked);
                        }
                        if (typeof window.fastProtectUI === 'function') {
                            window.fastProtectUI();
                        }
                    }, ms);
                });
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
