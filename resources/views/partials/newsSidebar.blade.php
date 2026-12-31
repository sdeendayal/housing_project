<div class="w-full bg-green-600 text-white py-1.5 overflow-hidden border-t-2 border-white relative z-30 hfa-top-marquee">
    <div class="hfa-top-marquee__track" id="hfaTopMarqueeTrack">
        <div class="hfa-top-marquee__item text-sm font-medium flex items-center whitespace-nowrap">
            <span class="pp-scheme-new-badge-sm inline-flex items-center mr-2.5 shrink-0">🔥 NEW</span>
            <span class="lang-show-en">
                <strong class="text-yellow-200 mr-1.5">Physical Possession Scheme:</strong>
                Eligible beneficiaries can now submit applications online for physical possession of allotted plots.
            </span>
            <span class="lang-show-hi notranslate" translate="no">
                <strong class="text-yellow-200 mr-1.5">1 मरला प्लॉट का कब्ज़ा आवेदन पोर्टल:</strong>
                पात्र लाभार्थी अब 1 मरला प्लॉट का कब्ज़ा प्राप्त करने के लिए ऑनलाइन आवेदन जमा कर सकते हैं।
            </span>
            <span class="mx-14 sm:mx-20 inline-flex items-center gap-2 shrink-0" aria-hidden="true">
                <span class="h-1.5 w-1.5 rounded-full bg-yellow-200/90"></span>
                <span class="h-3.5 w-px bg-white/35"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-yellow-200/90"></span>
            </span>
        </div>
    </div>
</div>

<style data-purpose="marquee-animation">
    .hfa-top-marquee__track {
        display: flex;
        width: max-content;
        align-items: center;
        will-change: transform;
        animation: hfaTopMarqueeScroll var(--hfa-marquee-duration, 24s) linear infinite;
    }

    .hfa-top-marquee:hover .hfa-top-marquee__track {
        animation-play-state: paused;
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
