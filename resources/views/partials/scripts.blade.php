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
            transform: translateY(0);
        }

        100% {
            transform: translateY(-50%);
        }
    }

    .animate-news-scroll {
        animation: newsScroll 18s linear infinite;
    }
</style>
<style>
    @keyframes newsScroll {
        0% {
            transform: translateY(0);
        }

        100% {
            transform: translateY(-50%);
        }
    }

    .animate-news-scroll {
        animation: newsScroll 18s linear infinite;
    }

    .animate-news-scroll:hover {
        animation-play-state: paused;
    }

    a {
        text-decoration: none !important;
    }
</style>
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
