<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
    const slider = document.getElementById('slider');
    const slides = document.querySelectorAll('#slider > div');

    let index = 0;
    const totalSlides = slides.length;

    function showSlide(i) {
        slider.style.transform = `translateX(calc(-${i * 100}% - ${i * 16}px))`;
    }

    // Next Slide
    function nextSlide() {
        index = (index + 1) % totalSlides;
        showSlide(index);
    }

    // Previous Slide
    function prevSlide() {
        index = (index - 1 + totalSlides) % totalSlides;
        showSlide(index);
    }

    // Auto Slide
    let autoSlide = setInterval(nextSlide, 3000);

    // Button Events
    document.getElementById('nextBtn').addEventListener('click', () => {
        nextSlide();
        resetAutoSlide();
    });

    document.getElementById('prevBtn').addEventListener('click', () => {
        prevSlide();
        resetAutoSlide();
    });

    // Reset Auto Timer
    function resetAutoSlide() {
        clearInterval(autoSlide);
        autoSlide = setInterval(nextSlide, 3000);
    }
</script>
<style>
    @keyframes newsScroll {
        0% {
            transform: translate3d(0, 0, 0);
        }

        100% {
            transform: translate3d(0, -50%, 0);
        }
    }

    .animate-news-scroll {
        animation: newsScroll var(--news-scroll-duration, 22s) linear infinite;
        will-change: transform;
    }

    .animate-news-scroll:hover {
        animation-play-state: paused;
    }

    @media (prefers-reduced-motion: reduce) {
        .animate-news-scroll {
            animation: none;
        }
    }

    a {
        text-decoration: none !important;
    }
</style>
<script>
    (function () {
        function makeSpacer() {
            const spacer = document.createElement('li');
            spacer.setAttribute('aria-hidden', 'true');
            spacer.className = 'h-8 bg-transparent pointer-events-none flex items-center justify-center !border-t-0';
            spacer.innerHTML = '<span class="block w-12 h-0.5 rounded-full bg-slate-200"></span>';
            return spacer;
        }

        function cloneNodeList(nodes) {
            const frag = document.createDocumentFragment();
            nodes.forEach(function (node) {
                const clone = node.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                clone.querySelectorAll('a, button').forEach(function (el) {
                    el.setAttribute('tabindex', '-1');
                });
                frag.appendChild(clone);
            });
            return frag;
        }

        function initSeamlessScroller(ul) {
            if (!ul || ul.dataset.seamlessInit === '1') return;
            const container = ul.parentElement;
            if (!container) return;

            const originals = Array.from(ul.children);
            if (!originals.length) return;

            ul.dataset.seamlessInit = '1';
            ul.style.animation = 'none';

            // 1. Add subtle visual gap/divider after the first cycle
            ul.appendChild(makeSpacer());
            const oneCycle = Array.from(ul.children);

            // 2. Ensure first half is always taller than visible box (even on 32-inch screens)
            const containerHeight = Math.max(container.clientHeight || 0, 360);
            let repeats = 1;
            while (ul.scrollHeight < containerHeight + 60 && repeats < 8) {
                ul.appendChild(cloneNodeList(oneCycle));
                repeats++;
            }

            const firstHalfNodes = Array.from(ul.children);
            const halfHeight = ul.scrollHeight;

            // 3. Duplicate the entire first half once so translate3d(0,-50%,0) loops seamlessly with ZERO gap
            ul.appendChild(cloneNodeList(firstHalfNodes));

            const speed = parseFloat(ul.dataset.scrollSpeed || '32') || 32; // px/sec
            const duration = Math.max(12, Math.round(halfHeight / speed));
            ul.style.setProperty('--news-scroll-duration', duration + 's');
            // Force reflow so animation starts smoothly from 0%
            void ul.offsetHeight;
            ul.style.animation = '';
        }

        function initAllSeamlessScrollers() {
            document.querySelectorAll('ul[data-seamless-scroll]').forEach(initSeamlessScroller);
        }

        // Wait until window load so CSS heights & layout are finalized
        if (document.readyState === 'complete') {
            initAllSeamlessScrollers();
        } else {
            window.addEventListener('load', initAllSeamlessScrollers);
            document.addEventListener('DOMContentLoaded', function () {
                setTimeout(initAllSeamlessScrollers, 150);
            });
        }
    })();
</script>
<script>
    (function () {
        const logoSlider = document.getElementById('logoSlider');
        const logoNext = document.getElementById('logoNext');
        const logoPrev = document.getElementById('logoPrev');
        if (!logoSlider || !logoSlider.parentElement) return;

        let logoOffset = 0;

        function getStep() {
            const firstItem = logoSlider.children[0];
            if (!firstItem) return 200;
            const style = window.getComputedStyle(logoSlider);
            const gap = parseFloat(style.gap || style.columnGap || '24') || 24;
            return firstItem.getBoundingClientRect().width + gap;
        }

        function getMaxOffset() {
            const wrapperWidth = logoSlider.parentElement.getBoundingClientRect().width;
            return Math.max(0, logoSlider.scrollWidth - wrapperWidth);
        }

        function applyOffset() {
            const maxOffset = getMaxOffset();
            if (logoOffset > maxOffset) logoOffset = maxOffset;
            if (logoOffset < 0) logoOffset = 0;
            logoSlider.style.transform = `translateX(-${logoOffset}px)`;
        }

        logoNext?.addEventListener('click', () => {
            const maxOffset = getMaxOffset();
            if (maxOffset <= 0) return;
            logoOffset = logoOffset + getStep() >= maxOffset ? maxOffset : logoOffset + getStep();
            applyOffset();
        });

        logoPrev?.addEventListener('click', () => {
            if (getMaxOffset() <= 0) return;
            logoOffset = Math.max(0, logoOffset - getStep());
            applyOffset();
        });

        window.addEventListener('resize', applyOffset);

        // Auto Slide
        setInterval(() => {
            const maxOffset = getMaxOffset();
            if (maxOffset <= 0) {
                logoOffset = 0;
            } else if (logoOffset >= maxOffset - 2) {
                logoOffset = 0;
            } else {
                logoOffset = Math.min(maxOffset, logoOffset + getStep());
            }
            applyOffset();
        }, 2500);
    })();
</script>
<script>
    $(document).ready(function() {

        if ($.fn.DataTable.isDataTable('#whoTable')) {
            $('#whoTable').DataTable().destroy();
        }

        $('#whoTable').DataTable({
            responsive: true,
            pageLength: 10,
            ordering: true,
            autoWidth: false,
            lengthMenu: [10, 25, 50, 100],

            language: {
                search: "Search Officer:",
                lengthMenu: "Show _MENU_ entries",
            }
        });

    });
</script>
