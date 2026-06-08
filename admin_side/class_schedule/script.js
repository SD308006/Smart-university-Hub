// Google Calendar-like Horizontal Scrolling
document.addEventListener('DOMContentLoaded', function() {
    // Create custom scrollbar
    const scrollbar = document.createElement('div');
    scrollbar.className = 'custom-scrollbar';
    scrollbar.style.cssText = `
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: 16px;
        background: rgba(255, 255, 255, 0.95);
        border-top: 1px solid #e0e0e0;
        z-index: 1000;
        cursor: pointer;
    `;

    const track = document.createElement('div');
    track.className = 'custom-scrollbar-track';
    track.style.cssText = `
        position: relative;
        width: 100%;
        height: 100%;
    `;

    const thumb = document.createElement('div');
    thumb.className = 'custom-scrollbar-thumb';
    thumb.style.cssText = `
        position: absolute;
        top: 2px;
        height: 12px;
        background: #c0c0c0;
        border-radius: 6px;
        cursor: grab;
        transition: background-color 0.3s ease;
    `;

    track.appendChild(thumb);
    scrollbar.appendChild(track);
    document.body.appendChild(scrollbar);

    let isDragging = false;
    let startX = 0;
    let scrollLeft = 0;

    function updateScrollbar() {
        const scrollWidth = document.body.scrollWidth;
        const clientWidth = window.innerWidth;
        const currentScroll = window.pageXOffset || document.documentElement.scrollLeft;

        if (scrollWidth <= clientWidth) {
            scrollbar.style.display = 'none';
            return;
        }

        scrollbar.style.display = 'block';

        const thumbWidth = Math.max((clientWidth / scrollWidth) * 100, 20);
        const thumbLeft = (currentScroll / (scrollWidth - clientWidth)) * (100 - thumbWidth);

        thumb.style.width = thumbWidth + '%';
        thumb.style.left = thumbLeft + '%';
    }

    // Update scrollbar on scroll
    window.addEventListener('scroll', updateScrollbar);

    // Update scrollbar on resize
    window.addEventListener('resize', updateScrollbar);

    // Thumb drag functionality
    thumb.addEventListener('mousedown', function(e) {
        isDragging = true;
        startX = e.clientX;
        scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
        thumb.style.cursor = 'grabbing';
        thumb.style.background = '#808080';
        document.body.style.userSelect = 'none';
    });

    document.addEventListener('mousemove', function(e) {
        if (!isDragging) return;

        e.preventDefault();
        const deltaX = e.clientX - startX;
        const scrollWidth = document.body.scrollWidth;
        const clientWidth = window.innerWidth;
        const maxScroll = scrollWidth - clientWidth;
        const thumbWidthPercent = parseFloat(thumb.style.width);
        const scrollDelta = (deltaX / (100 - thumbWidthPercent)) * maxScroll;

        window.scrollTo(Math.max(0, Math.min(maxScroll, scrollLeft + scrollDelta)), window.pageYOffset);
    });

    document.addEventListener('mouseup', function() {
        isDragging = false;
        thumb.style.cursor = 'grab';
        thumb.style.background = '#c0c0c0';
        document.body.style.userSelect = '';
    });

    // Track click
    track.addEventListener('click', function(e) {
        if (e.target === track) {
            const rect = scrollbar.getBoundingClientRect();
            const clickX = e.clientX - rect.left;
            const scrollWidth = document.body.scrollWidth;
            const clientWidth = window.innerWidth;
            const clickPercent = clickX / rect.width;
            const maxScroll = scrollWidth - clientWidth;
            const targetScroll = clickPercent * maxScroll;

            window.scrollTo(targetScroll, window.pageYOffset);
        }
    });

    // Initial update
    updateScrollbar();

    // Wheel to horizontal scroll
    document.body.addEventListener('wheel', function(e) {
        if (e.deltaY !== 0 && !e.shiftKey && Math.abs(e.deltaX) < Math.abs(e.deltaY)) {
            e.preventDefault();
            window.scrollBy(e.deltaY, 0);
        }
    }, { passive: false });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.shiftKey) {
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                window.scrollBy(-100, 0);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                window.scrollBy(100, 0);
            }
        }
    });
});</content>
</xai:function_call">The content has been written to admin_side/class_schedule/script.js. The file was created successfully.