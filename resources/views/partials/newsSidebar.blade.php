<div class="hfa-top-marquee w-full text-white relative z-30 border-y border-white/15 shadow-sm overflow-hidden flex items-center"
    style="background: linear-gradient(90deg, #047857 0%, #15803d 45%, #0f766e 100%);">

    <!-- Pinned Left "Updates" Label (TV-ticker style) -->
    <div class="hfa-ticker-label relative z-20 shrink-0 flex items-center gap-1.5 px-3 sm:px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-white border-r border-white/20 shadow-[4px_0_12px_rgba(0,0,0,0.18)] notranslate"
        style="background: linear-gradient(135deg, #065f46 0%, #047857 100%);" translate="no">
        <span class="relative flex h-2 w-2 shrink-0">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-300 opacity-80"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-400"></span>
        </span>
        <span class="material-symbols-outlined text-[15px] leading-none">campaign</span>
        <span class="hidden sm:inline lang-show-en">Updates</span>
        <span class="hidden sm:inline lang-show-hi">सूचना</span>
    </div>

    <!-- Scrolling Marquee Viewport with Soft Side Fade -->
    <div class="hfa-ticker-viewport relative flex-1 overflow-hidden py-1.5">
        <div class="hfa-top-marquee__track" id="hfaTopMarqueeTrack">
            <div class="hfa-top-marquee__item text-[13px] font-medium flex items-center whitespace-nowrap">
                <span class="hfa-ticker-new-pill inline-flex items-center gap-1 mr-2.5 px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider leading-none shrink-0 notranslate" translate="no">
                    <span class="material-symbols-outlined text-[12px] leading-none">bolt</span>
                    NEW
                </span>
                <span class="lang-show-en">
                    <strong class="text-amber-200 font-bold mr-1.5">Physical Possession Scheme:</strong>
                    <span class="text-white/95">Eligible beneficiaries can now submit applications online for physical possession of allotted plots.</span>
                </span>
                <span class="lang-show-hi notranslate" translate="no">
                    <strong class="text-amber-200 font-bold mr-1.5">1 मरला प्लॉट का कब्ज़ा आवेदन पोर्टल:</strong>
                    <span class="text-white/95">पात्र लाभार्थी अब 1 मरला प्लॉट का कब्ज़ा प्राप्त करने के लिए ऑनलाइन आवेदन जमा कर सकते हैं।</span>
                </span>
                <!-- Stylish Diamond Separator (replaces 2 plain dots) -->
                <span class="hfa-ticker-sep mx-10 sm:mx-14 inline-flex items-center gap-2.5 shrink-0" aria-hidden="true">
                    <span class="h-px w-6 bg-gradient-to-r from-transparent to-amber-200/75"></span>
                    <span class="h-2 w-2 rotate-45 rounded-[1.5px] bg-amber-300 shadow-[0_0_8px_rgba(252,211,77,0.75)]"></span>
                    <span class="h-px w-6 bg-gradient-to-l from-transparent to-amber-200/75"></span>
                </span>
            </div>
        </div>
    </div>

    <!-- Pinned Right Pause / Play Mini Control -->
    <button type="button"
        id="hfaTopMarqueeToggle"
        aria-label="Pause announcements"
        aria-pressed="false"
        title="Pause / Play"
        class="relative z-20 shrink-0 inline-flex items-center justify-center w-8 h-full py-1.5 text-white/90 hover:text-amber-200 hover:bg-black/15 border-l border-white/15 transition cursor-pointer notranslate"
        translate="no">
        <span class="material-symbols-outlined text-[16px] leading-none">pause</span>
    </button>
</div>

<style data-purpose="marquee-animation">
    .hfa-ticker-viewport::before,
    .hfa-ticker-viewport::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 24px;
        z-index: 10;
        pointer-events: none;
    }
    .hfa-ticker-viewport::before {
        left: 0;
        background: linear-gradient(to right, rgba(4, 120, 87, 0.95), transparent);
    }
    .hfa-ticker-viewport::after {
        right: 0;
        background: linear-gradient(to left, rgba(15, 118, 110, 0.95), transparent);
    }
    .hfa-ticker-new-pill {
        background: linear-gradient(135deg, #fef08a 0%, #fbbf24 100%);
        color: #1e293b !important;
        box-shadow: 0 0 10px rgba(251, 191, 36, 0.45);
    }
    .hfa-top-marquee__track {
        display: flex;
        width: max-content;
        align-items: center;
        will-change: transform;
        animation: hfaTopMarqueeScroll var(--hfa-marquee-duration, 24s) linear infinite;
    }
    .hfa-top-marquee:hover .hfa-top-marquee__track,
    .hfa-top-marquee.is-paused .hfa-top-marquee__track {
        animation-play-state: paused;
    }
    html.hfa-high-contrast .hfa-top-marquee {
        background: #000000 !important;
        border-color: #ffea00 !important;
    }
    html.hfa-high-contrast .hfa-ticker-label {
        background: #000000 !important;
        border-color: #ffea00 !important;
        color: #ffea00 !important;
    }
    html.hfa-high-contrast .hfa-ticker-viewport::before,
    html.hfa-high-contrast .hfa-ticker-viewport::after {
        display: none !important;
    }
    html.hfa-high-contrast .hfa-ticker-new-pill {
        background: #ffea00 !important;
        color: #000000 !important;
        box-shadow: none !important;
    }
    @keyframes hfaTopMarqueeScroll {
        0% {
            transform: translate3d(0, 0, 0);
        }
        100% {
            transform: translate3d(-50%, 0, 0);
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .hfa-top-marquee__track {
            animation: none;
        }
    }
</style>

<script>
    (function () {
        function initTopMarquee() {
            const track = document.getElementById('hfaTopMarqueeTrack');
            if (!track || !track.parentElement || track.dataset.seamlessInit === '1') return;

            const firstItem = track.querySelector('.hfa-top-marquee__item');
            if (!firstItem) return;

            track.dataset.seamlessInit = '1';
            track.style.animation = 'none';

            // Repeat single item until the first half covers the full viewport (even 32-inch / 4K)
            const containerWidth = Math.max(track.parentElement.clientWidth || 0, window.innerWidth || 0, 1440);
            let repeats = 1;
            while (track.scrollWidth < containerWidth + 120 && repeats < 10) {
                const clone = firstItem.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                track.appendChild(clone);
                repeats++;
            }

            const halfWidth = track.scrollWidth;

            // Duplicate full first half once so translate3d(-50%, 0, 0) loops seamlessly with ZERO gap
            const firstHalf = Array.from(track.children);
            const frag = document.createDocumentFragment();
            firstHalf.forEach(function (node) {
                const clone = node.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                frag.appendChild(clone);
            });
            track.appendChild(frag);

            // Consistent readable speed (~75px/sec)
            const duration = Math.max(14, Math.round(halfWidth / 75));
            track.style.setProperty('--hfa-marquee-duration', duration + 's');
            void track.offsetWidth;
            track.style.animation = '';
        }

        // Pause / Play toggle button
        const toggleBtn = document.getElementById('hfaTopMarqueeToggle');
        if (toggleBtn && !toggleBtn.dataset.bound) {
            toggleBtn.dataset.bound = '1';
            toggleBtn.addEventListener('click', function () {
                const bar = toggleBtn.closest('.hfa-top-marquee');
                if (!bar) return;
                const paused = bar.classList.toggle('is-paused');
                toggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                toggleBtn.setAttribute('aria-label', paused ? 'Resume announcements' : 'Pause announcements');
                toggleBtn.title = paused ? 'Resume scrolling' : 'Pause scrolling';
                const icon = toggleBtn.querySelector('.material-symbols-outlined');
                if (icon) icon.textContent = paused ? 'play_arrow' : 'pause';
            });
        }

        if (document.readyState === 'complete') {
            initTopMarquee();
        } else {
            window.addEventListener('load', initTopMarquee);
            document.addEventListener('DOMContentLoaded', function () {
                setTimeout(initTopMarquee, 120);
            });
        }
    })();
</script>
