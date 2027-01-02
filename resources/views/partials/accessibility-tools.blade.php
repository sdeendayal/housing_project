{{-- Global Accessibility Tools Popup Panel & Controller (Injected across ALL pages) --}}
<button type="button"
    id="hfaA11yFab"
    class="hfa-a11y-fab notranslate"
    translate="no"
    data-hfa-a11y-trigger
    aria-label="Accessibility Tools"
    aria-expanded="false"
    aria-controls="hfaA11yPanel"
    title="Accessibility Tools"
    hidden>
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4Zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2Z"/>
    </svg>
</button>

<div id="hfaA11yPanel"
    class="hfa-a11y-panel notranslate"
    translate="no"
    role="dialog"
    aria-modal="false"
    aria-label="Accessibility Tools"
    hidden>

    <div class="hfa-a11y-head">
        <h2 class="hfa-a11y-title">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4Zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2Z"/>
            </svg>
            <span class="lang-show-en">Accessibility Tools</span>
            <span class="lang-show-hi">एक्सेसिबिलिटी टूल्स</span>
        </h2>
        <button type="button" class="hfa-a11y-close" data-a11y-close aria-label="Close Accessibility Tools">&times;</button>
    </div>

    <div class="hfa-a11y-body">
        <!-- Color Contrast Group -->
        <div class="hfa-a11y-group">
            <p class="hfa-a11y-group-lbl">
                <span class="lang-show-en">Color Contrast</span>
                <span class="lang-show-hi">कलर कंट्रास्ट</span>
            </p>
            <div class="hfa-a11y-grid">
                <button type="button" class="hfa-a11y-tile" data-a11y-action="contrast-high">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="M12 4v16" />
                            <path d="M12 4h7a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-7V4Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">High Contrast</span>
                    <span class="lang-show-hi">हाई कंट्रास्ट</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="contrast-normal">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <circle cx="12" cy="12" r="3.5" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Normal Contrast</span>
                    <span class="lang-show-hi">नॉर्मल कंट्रास्ट</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="highlight-links">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M10 13a5 5 0 0 0 7.07 0l2.12-2.12a5 5 0 0 0-7.07-7.07L10.7 5.22"/>
                            <path d="M14 11a5 5 0 0 0-7.07 0L4.8 13.12a5 5 0 0 0 7.07 7.07l1.42-1.41"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Highlight Links</span>
                    <span class="lang-show-hi">हाइलाइट लिंक</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="invert">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 3a9 9 0 0 0 0 18V3Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Invert</span>
                    <span class="lang-show-hi">इन्वर्ट करें</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="saturation">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3s6 6.2 6 11a6 6 0 1 1-12 0c0-4.8 6-11 6-11Z"/>
                            <path d="M12 3v17a6 6 0 0 0 6-6c0-4.8-6-11-6-11Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Saturation</span>
                    <span class="lang-show-hi">सैचुरेशन</span>
                    <span class="hfa-a11y-subtag" data-a11y-sat-label></span>
                </button>
            </div>
        </div>

        <!-- Text Size Group -->
        <div class="hfa-a11y-group">
            <p class="hfa-a11y-group-lbl">
                <span class="lang-show-en">Text Size</span>
                <span class="lang-show-hi">टेक्स्ट साइज़</span>
            </p>
            <div class="hfa-a11y-grid">
                <button type="button" class="hfa-a11y-tile" data-a11y-action="font-inc">
                    <span class="hfa-a11y-tile-ico">A+</span>
                    <span class="lang-show-en">Increase Font</span>
                    <span class="lang-show-hi">फ़ॉन्ट साइज़ बढ़ाएँ</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="font-dec">
                    <span class="hfa-a11y-tile-ico">A-</span>
                    <span class="lang-show-en">Decrease Font</span>
                    <span class="lang-show-hi">फ़ॉन्ट साइज़ घटाएँ</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="font-normal">
                    <span class="hfa-a11y-tile-ico">A</span>
                    <span class="lang-show-en">Normal Font</span>
                    <span class="lang-show-hi">नॉर्मल फ़ॉन्ट</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="text-spacing">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 6h16M12 6v9"/>
                            <path d="M6 19h12M8 17l-2 2 2 2M16 17l2 2-2 2"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Text Spacing</span>
                    <span class="lang-show-hi">टेक्स्ट स्पेसिंग</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="line-height">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 4v16M4 7l2-3 2 3M4 17l2 3 2-3"/>
                            <path d="M11 6h9M11 12h9M11 18h9"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Line Height</span>
                    <span class="lang-show-hi">लाइन हाइट</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="reading-guide">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <rect x="2" y="9" width="20" height="6" rx="1.5" fill="currentColor" fill-opacity="0.18"/>
                            <path d="M4 5h16M4 19h16"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Reading Guide</span>
                    <span class="lang-show-hi">रीडिंग गाइड</span>
                </button>
            </div>
        </div>

        <!-- Others Group -->
        <div class="hfa-a11y-group">
            <p class="hfa-a11y-group-lbl">
                <span class="lang-show-en">Others</span>
                <span class="lang-show-hi">अन्य</span>
            </p>
            <div class="hfa-a11y-grid">
                <button type="button" class="hfa-a11y-tile" data-a11y-action="hide-images">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="m3 3 18 18"/>
                            <path d="m21 15-4.5-4.5L13 14"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Hide Images</span>
                    <span class="lang-show-hi">इमेज छिपाएँ</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="big-cursor">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 3l6 17 2.5-6.5L20 11 5 3Z"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Big Cursor</span>
                    <span class="lang-show-hi">बड़ा कर्सर</span>
                </button>

                <button type="button" class="hfa-a11y-tile" data-a11y-action="read-aloud">
                    <span class="hfa-a11y-tile-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 5 6 9H2v6h4l5 4V5Z"/>
                            <path d="M15.5 8.5a5 5 0 0 1 0 7"/>
                            <path d="M18.8 5.2a9.5 9.5 0 0 1 0 13.6"/>
                        </svg>
                    </span>
                    <span class="lang-show-en">Read Aloud</span>
                    <span class="lang-show-hi">सुनकर पढ़ें</span>
                </button>
            </div>
        </div>
    </div>

    <div class="hfa-a11y-foot">
        <button type="button" class="hfa-a11y-reset" data-a11y-action="reset-all">
            <span aria-hidden="true">&#8635;</span>
            <span class="lang-show-en">Reset All</span>
            <span class="lang-show-hi">रीसेट करें</span>
        </button>
        <span class="hfa-a11y-status" data-a11y-status></span>
    </div>
</div>

<!-- Floating Reading Guide Highlight Strip (tracks cursor when enabled) -->
<div id="hfaA11yGuideBar" class="hfa-a11y-guide-bar" aria-hidden="true"></div>

<!-- Compact Reset Toast Notification -->
<div id="hfaA11yToast" class="hfa-a11y-toast notranslate" translate="no" role="status" aria-live="polite">
    <span class="hfa-a11y-toast-dot" aria-hidden="true">&#10003;</span>
    <span data-a11y-toast-msg>All accessibility settings reset</span>
</div>

<!-- Floating Read-Aloud Mini Controller (shown only while speaking) -->
<div id="hfaA11yReaderBar" class="hfa-a11y-reader-bar notranslate" translate="no" role="status" aria-live="polite" hidden>
    <span class="hfa-a11y-reader-dot" aria-hidden="true"></span>
    <span data-reader-label>Reading...</span>
    <button type="button" class="hfa-a11y-reader-btn" data-reader-pause aria-label="Pause or resume reading">Pause</button>
    <button type="button" class="hfa-a11y-reader-btn hfa-a11y-reader-btn--stop" data-reader-stop aria-label="Stop reading">Stop</button>
</div>

<script>
(function () {
    if (window.__hfaA11yBodyLoaded) return;
    window.__hfaA11yBodyLoaded = true;

    var STORAGE_KEY = 'hfa_a11y_settings';
    var FONT_KEY = 'hfa_font_scale_step';
    var HC_KEY = 'hfa_high_contrast';
    var MIN_FONT = -2;
    var MAX_FONT = 3;
    var FONT_MAP = {
        '-2': '87.5%',
        '-1': '93.75%',
        '0': '100%',
        '1': '106.25%',
        '2': '112.5%',
        '3': '120%'
    };
    var SAT_CYCLE = ['normal', 'low', 'gray', 'high'];
    var SAT_LABELS = { normal: '', low: 'Low', gray: 'B&W', high: 'High' };

    var DEFAULTS = {
        contrast: 'normal',
        highlightLinks: false,
        invert: false,
        saturation: 'normal',
        fontStep: 0,
        textSpacing: false,
        lineHeight: false,
        hideImages: false,
        bigCursor: false,
        readingGuide: false
    };

    function loadState() {
        var s = Object.assign({}, DEFAULTS);
        try {
            var raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                var parsed = JSON.parse(raw);
                if (parsed && typeof parsed === 'object') {
                    Object.assign(s, parsed);
                }
            } else {
                // Migrate legacy keys seamlessly
                var oldStep = parseInt(localStorage.getItem(FONT_KEY) || '0', 10);
                if (!isNaN(oldStep)) s.fontStep = oldStep;
                if (localStorage.getItem(HC_KEY) === '1') s.contrast = 'high';
            }
        } catch (e) {}
        s.fontStep = Math.max(MIN_FONT, Math.min(MAX_FONT, parseInt(s.fontStep || 0, 10) || 0));
        if (SAT_CYCLE.indexOf(s.saturation) === -1) s.saturation = 'normal';
        if (s.contrast !== 'high') s.contrast = 'normal';
        return s;
    }

    function saveState(s) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(s));
            localStorage.setItem(FONT_KEY, String(s.fontStep));
            localStorage.setItem(HC_KEY, s.contrast === 'high' ? '1' : '0');
        } catch (e) {}
    }

    var state = loadState();
    var activeTrigger = null;

    function applyState() {
        var html = document.documentElement;
        html.style.fontSize = FONT_MAP[String(state.fontStep)] || '100%';

        html.classList.toggle('hfa-high-contrast', state.contrast === 'high');
        html.classList.toggle('hfa-a11y-links', !!state.highlightLinks);
        html.classList.toggle('hfa-a11y-invert', !!state.invert);
        html.classList.toggle('hfa-a11y-sat-low', state.saturation === 'low');
        html.classList.toggle('hfa-a11y-sat-gray', state.saturation === 'gray');
        html.classList.toggle('hfa-a11y-sat-high', state.saturation === 'high');
        html.classList.toggle('hfa-a11y-spacing', !!state.textSpacing);
        html.classList.toggle('hfa-a11y-lineheight', !!state.lineHeight);
        html.classList.toggle('hfa-a11y-hide-images', !!state.hideImages);
        html.classList.toggle('hfa-a11y-cursor', !!state.bigCursor);
        html.classList.toggle('hfa-a11y-reading-guide', !!state.readingGuide);

        saveState(state);
        syncUI();
    }

    function setActive(panel, action, on) {
        var el = panel.querySelector('[data-a11y-action="' + action + '"]');
        if (!el) return;
        el.classList.toggle('is-active', !!on);
        el.setAttribute('aria-pressed', on ? 'true' : 'false');
    }

    function syncUI() {
        var panel = document.getElementById('hfaA11yPanel');
        if (!panel) return;

        setActive(panel, 'contrast-high', state.contrast === 'high');
        setActive(panel, 'contrast-normal', state.contrast === 'normal' && !state.invert && state.saturation === 'normal');
        setActive(panel, 'highlight-links', state.highlightLinks);
        setActive(panel, 'invert', state.invert);
        setActive(panel, 'saturation', state.saturation !== 'normal');

        var satLbl = panel.querySelector('[data-a11y-sat-label]');
        if (satLbl) satLbl.textContent = SAT_LABELS[state.saturation] || '';

        setActive(panel, 'font-inc', state.fontStep > 0);
        setActive(panel, 'font-dec', state.fontStep < 0);
        setActive(panel, 'font-normal', state.fontStep === 0);

        var incBtn = panel.querySelector('[data-a11y-action="font-inc"]');
        var decBtn = panel.querySelector('[data-a11y-action="font-dec"]');
        if (incBtn) incBtn.disabled = state.fontStep >= MAX_FONT;
        if (decBtn) decBtn.disabled = state.fontStep <= MIN_FONT;

        setActive(panel, 'text-spacing', state.textSpacing);
        setActive(panel, 'line-height', state.lineHeight);
        setActive(panel, 'reading-guide', state.readingGuide);
        setActive(panel, 'hide-images', state.hideImages);
        setActive(panel, 'big-cursor', state.bigCursor);

        // Footer status count
        var activeCount = 0;
        if (state.contrast === 'high') activeCount++;
        if (state.highlightLinks) activeCount++;
        if (state.invert) activeCount++;
        if (state.saturation !== 'normal') activeCount++;
        if (state.fontStep !== 0) activeCount++;
        if (state.textSpacing) activeCount++;
        if (state.lineHeight) activeCount++;
        if (state.readingGuide) activeCount++;
        if (state.hideImages) activeCount++;
        if (state.bigCursor) activeCount++;

        var statusEl = panel.querySelector('[data-a11y-status]');
        if (statusEl) {
            statusEl.textContent = activeCount > 0 ? (activeCount + ' active') : FONT_MAP[String(state.fontStep)];
        }
    }

    function positionPanel(trigger) {
        var panel = document.getElementById('hfaA11yPanel');
        if (!panel || !trigger) return;

        var rect = trigger.getBoundingClientRect();
        var vw = window.innerWidth;
        var vh = window.innerHeight;
        var pw = Math.min(348, vw - 24);
        panel.style.width = pw + 'px';

        // Prefer dropping below top triggers, or popping up above bottom-left floating button
        var openAbove = rect.bottom > vh * 0.6;
        if (openAbove) {
            var bottomPx = Math.max(12, vh - rect.top + 8);
            panel.style.top = 'auto';
            panel.style.bottom = bottomPx + 'px';
            panel.style.maxHeight = Math.max(220, vh - bottomPx - 12) + 'px';
        } else {
            // Clamp top & maxHeight so panel ALWAYS fits cleanly inside viewport without clipping
            var topPx = Math.max(12, rect.bottom + 8);
            var availableH = vh - topPx - 12;
            if (availableH < 360) {
                // Anchor near top-right cleanly if trigger is lower down on screen
                topPx = Math.max(12, Math.min(topPx, vh - 460));
                availableH = vh - topPx - 12;
            }
            panel.style.bottom = 'auto';
            panel.style.top = topPx + 'px';
            panel.style.maxHeight = Math.max(220, availableH) + 'px';
        }

        // Keep horizontally within viewport
        var left = rect.right - pw;
        if (rect.left < vw * 0.35) {
            left = rect.left;
        }
        left = Math.max(12, Math.min(vw - pw - 12, left));
        panel.style.left = left + 'px';
    }

    function openPanel(trigger) {
        var panel = document.getElementById('hfaA11yPanel');
        if (!panel) return;
        activeTrigger = trigger || activeTrigger;
        positionPanel(activeTrigger);
        panel.hidden = false;
        void panel.offsetWidth;
        panel.classList.add('is-open');
        document.querySelectorAll('[data-hfa-a11y-trigger]').forEach(function (t) {
            t.setAttribute('aria-expanded', t === activeTrigger ? 'true' : 'false');
            t.classList.toggle('is-open', t === activeTrigger);
        });
    }

    function closePanel() {
        var panel = document.getElementById('hfaA11yPanel');
        if (!panel || panel.hidden) return;
        panel.classList.remove('is-open');
        document.querySelectorAll('[data-hfa-a11y-trigger]').forEach(function (t) {
            t.setAttribute('aria-expanded', 'false');
            t.classList.remove('is-open');
        });
        setTimeout(function () {
            if (!panel.classList.contains('is-open')) {
                panel.hidden = true;
            }
        }, 180);
    }

    var toastTimer = null;
    function showToast(enMsg, hiMsg) {
        var toast = document.getElementById('hfaA11yToast');
        if (!toast) return;
        var msgEl = toast.querySelector('[data-a11y-toast-msg]');
        var isHi = document.documentElement.classList.contains('lang-hi');
        if (msgEl) msgEl.textContent = isHi ? hiMsg : enMsg;

        clearTimeout(toastTimer);
        toast.classList.add('is-show');
        toastTimer = setTimeout(function () {
            toast.classList.remove('is-show');
        }, 2200);
    }

    function handleAction(action) {
        switch (action) {
            case 'contrast-high': state.contrast = 'high'; break;
            case 'contrast-normal':
                state.contrast = 'normal';
                state.invert = false;
                state.saturation = 'normal';
                break;
            case 'highlight-links': state.highlightLinks = !state.highlightLinks; break;
            case 'invert': state.invert = !state.invert; break;
            case 'saturation':
                var idx = SAT_CYCLE.indexOf(state.saturation);
                state.saturation = SAT_CYCLE[(idx + 1) % SAT_CYCLE.length];
                break;
            case 'font-inc': state.fontStep = Math.min(MAX_FONT, state.fontStep + 1); break;
            case 'font-dec': state.fontStep = Math.max(MIN_FONT, state.fontStep - 1); break;
            case 'font-normal': state.fontStep = 0; break;
            case 'text-spacing': state.textSpacing = !state.textSpacing; break;
            case 'line-height': state.lineHeight = !state.lineHeight; break;
            case 'hide-images': state.hideImages = !state.hideImages; break;
            case 'big-cursor': state.bigCursor = !state.bigCursor; break;
            case 'reading-guide': state.readingGuide = !state.readingGuide; break;
            case 'read-aloud':
                if (!('speechSynthesis' in window) || typeof SpeechSynthesisUtterance === 'undefined') {
                    showToast('Read Aloud not supported in this browser', 'यह ब्राउज़र Read Aloud सपोर्ट नहीं करता');
                    return;
                }
                toggleReadAloud();
                return;
            case 'reset-all':
                stopReading();
                state = Object.assign({}, DEFAULTS);
                applyState();
                showToast('All accessibility settings reset', 'सभी एक्सेसिबिलिटी सेटिंग्स रीसेट हो गईं');
                return;
        }
        applyState();
    }

    // Built-in Browser Screen Reader / Read Aloud (Web Speech API)
    var readerState = { active: false, paused: false, chunks: [], index: 0, session: 0 };

    function updateReaderUI() {
        var bar = document.getElementById('hfaA11yReaderBar');
        var panel = document.getElementById('hfaA11yPanel');
        var isHi = document.documentElement.classList.contains('lang-hi');
        if (panel) setActive(panel, 'read-aloud', readerState.active);
        if (!bar) return;
        bar.hidden = !readerState.active;
        bar.classList.toggle('is-paused', readerState.paused);
        var lbl = bar.querySelector('[data-reader-label]');
        var pauseBtn = bar.querySelector('[data-reader-pause]');
        if (lbl) lbl.textContent = readerState.paused ? (isHi ? 'रुका हुआ' : 'Paused') : (isHi ? 'पढ़ रहा है...' : 'Reading...');
        if (pauseBtn) pauseBtn.textContent = readerState.paused ? (isHi ? 'चालू' : 'Resume') : (isHi ? 'रोकें' : 'Pause');
    }

    function stopReading() {
        readerState.session++;
        readerState.active = false;
        readerState.paused = false;
        readerState.chunks = [];
        readerState.index = 0;
        try { if ('speechSynthesis' in window) window.speechSynthesis.cancel(); } catch (e) {}
        updateReaderUI();
    }

    function extractReadableText() {
        var selText = '';
        try { selText = (window.getSelection ? String(window.getSelection()) : '').trim(); } catch (e) {}
        if (selText.length > 0) return selText;
        var root = document.getElementById('main-content') || document.querySelector('main') || document.body;
        if (!root) return '';
        var clone = root.cloneNode(true);
        var hiddenLang = document.documentElement.classList.contains('lang-hi') ? '.lang-show-en' : '.lang-show-hi';
        clone.querySelectorAll('script, style, noscript, svg, [hidden], [aria-hidden="true"], #hfaA11yPanel, #hfaA11yFab, #hfaA11yToast, #hfaA11yReaderBar, #hfaWhiteLoader, #hfaHelpCard, #hfaHelpFab, .hfa-btt, ' + hiddenLang).forEach(function (el) { el.remove(); });
        return (clone.textContent || '').replace(/\s+/g, ' ').trim();
    }

    function splitIntoChunks(text) {
        var parts = text.match(/[^.!?।]+[.!?।]*/g) || [text];
        var chunks = [], current = '';
        parts.forEach(function (part) {
            var p = part.trim();
            if (!p) return;
            if ((current + ' ' + p).length > 220 && current) {
                chunks.push(current.trim());
                current = p;
            } else {
                current = current ? (current + ' ' + p) : p;
            }
        });
        if (current) chunks.push(current.trim());
        return chunks.slice(0, 60);
    }

    function speakNextChunk(sessionId, isHi) {
        if (sessionId !== readerState.session || !readerState.active) return;
        if (readerState.index >= readerState.chunks.length) { stopReading(); return; }
        var utt = new SpeechSynthesisUtterance(readerState.chunks[readerState.index]);
        utt.lang = isHi ? 'hi-IN' : 'en-IN';
        utt.rate = 0.96;
        try {
            var voices = window.speechSynthesis.getVoices() || [];
            var v = isHi
                ? voices.find(function (x) { return /^hi/i.test(x.lang); })
                : (voices.find(function (x) { return /^en-IN/i.test(x.lang); }) || voices.find(function (x) { return /^en/i.test(x.lang); }));
            if (v) utt.voice = v;
        } catch (e) {}
        utt.onend = function () { if (sessionId !== readerState.session || !readerState.active) return; readerState.index++; speakNextChunk(sessionId, isHi); };
        utt.onerror = function () { if (sessionId !== readerState.session) return; stopReading(); };
        window.speechSynthesis.speak(utt);
    }

    function toggleReadAloud() {
        if (readerState.active) { stopReading(); showToast('Reading stopped', 'पढ़ना बंद किया गया'); return; }
        var text = extractReadableText();
        if (!text) { showToast('No readable text found', 'पढ़ने के लिए कोई टेक्स्ट नहीं मिला'); return; }
        var isHi = document.documentElement.classList.contains('lang-hi');
        stopReading();
        readerState.active = true;
        readerState.paused = false;
        readerState.chunks = splitIntoChunks(text);
        readerState.index = 0;
        updateReaderUI();
        speakNextChunk(readerState.session, isHi);
    }

    function toggleReaderPause() {
        if (!readerState.active || !('speechSynthesis' in window)) return;
        if (readerState.paused) { window.speechSynthesis.resume(); readerState.paused = false; }
        else { window.speechSynthesis.pause(); readerState.paused = true; }
        updateReaderUI();
    }

    function init() {
        var panel = document.getElementById('hfaA11yPanel');
        var fab = document.getElementById('hfaA11yFab');
        if (!panel) return;

        // Show floating bottom-left button ONLY on pages that don't have a navbar/header trigger
        var hasEmbeddedTrigger = !!document.querySelector('[data-hfa-a11y-trigger]:not(#hfaA11yFab)');
        if (fab) {
            fab.hidden = hasEmbeddedTrigger;
        }

        // Handle triggers via delegation (works with dynamic/mobile headers too)
        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-hfa-a11y-trigger]');
            if (trigger) {
                e.preventDefault();
                e.stopPropagation();
                if (!panel.hidden && activeTrigger === trigger) {
                    closePanel();
                } else {
                    openPanel(trigger);
                }
                return;
            }

            if (e.target.closest('[data-a11y-close]')) {
                e.preventDefault();
                closePanel();
                return;
            }

            var tile = e.target.closest('[data-a11y-action]');
            if (tile && panel.contains(tile)) {
                e.preventDefault();
                handleAction(tile.getAttribute('data-a11y-action'));
                return;
            }

            if (e.target.closest('[data-reader-pause]')) {
                e.preventDefault();
                toggleReaderPause();
                return;
            }
            if (e.target.closest('[data-reader-stop]')) {
                e.preventDefault();
                stopReading();
                return;
            }

            if (!panel.hidden && !panel.contains(e.target)) {
                closePanel();
            }
        });

        window.addEventListener('beforeunload', stopReading);

        // GPU-smooth Reading Guide bar follows mouse pointer when enabled
        var guideBar = document.getElementById('hfaA11yGuideBar');
        if (guideBar) {
            var guideRaf = false;
            var guideY = 200;
            function paintGuide() {
                guideRaf = false;
                guideBar.style.transform = 'translate3d(0,' + (guideY - 18) + 'px,0)';
            }
            window.addEventListener('pointermove', function (ev) {
                if (!state.readingGuide) return;
                guideY = ev.clientY;
                if (!guideRaf) {
                    guideRaf = true;
                    window.requestAnimationFrame(paintGuide);
                }
            }, { passive: true });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !panel.hidden) {
                closePanel();
                if (activeTrigger) activeTrigger.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (!panel.hidden && activeTrigger) positionPanel(activeTrigger);
        }, { passive: true });

        applyState();
    }

    window.hfaA11y = {
        open: openPanel,
        close: closePanel,
        reset: function () { handleAction('reset-all'); },
        getState: function () { return Object.assign({}, state); }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
