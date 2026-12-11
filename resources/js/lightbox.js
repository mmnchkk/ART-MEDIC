/**
 * Universal Lightbox / Image Preview Modal for Арт-Медика
 */
export function initLightbox() {
    if (typeof window === 'undefined') return;
    if (window.__artLightboxInitialized) return;
    window.__artLightboxInitialized = true;

    // Create modal DOM structure once
    const overlay = document.createElement('div');
    overlay.className = 'art-lightbox';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Просмотр изображения');

    overlay.innerHTML = `
        <div class="art-lightbox-header">
            <div class="art-lightbox-info">
                <span class="art-lightbox-counter" style="display: none;"></span>
                <span class="art-lightbox-caption"></span>
            </div>
            <button type="button" class="art-lightbox-close" aria-label="Закрыть">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <button type="button" class="art-lightbox-nav prev" aria-label="Предыдущее изображение" style="display: none;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>
        <div class="art-lightbox-content">
            <img class="art-lightbox-img" src="" alt="">
        </div>
        <button type="button" class="art-lightbox-nav next" aria-label="Следующее изображение" style="display: none;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </button>
    `;

    document.body.appendChild(overlay);

    const imgEl = overlay.querySelector('.art-lightbox-img');
    const closeBtn = overlay.querySelector('.art-lightbox-close');
    const prevBtn = overlay.querySelector('.art-lightbox-nav.prev');
    const nextBtn = overlay.querySelector('.art-lightbox-nav.next');
    const counterEl = overlay.querySelector('.art-lightbox-counter');
    const captionEl = overlay.querySelector('.art-lightbox-caption');

    let currentGroup = [];
    let currentIndex = 0;
    let isOpen = false;

    function open(src, caption, group = [], index = 0) {
        if (!src) return;
        currentGroup = Array.isArray(group) && group.length > 0 ? group : [{ src, caption }];
        currentIndex = index >= 0 && index < currentGroup.length ? index : 0;
        isOpen = true;

        updateImage(src, caption);

        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function close() {
        if (!isOpen) return;
        isOpen = false;
        overlay.classList.remove('active');
        document.body.style.overflow = '';
        setTimeout(() => {
            if (!isOpen) {
                imgEl.src = '';
                imgEl.alt = '';
            }
        }, 250);
    }

    function updateImage(src, caption) {
        imgEl.style.opacity = '0';
        imgEl.style.transform = 'scale(0.96)';

        const temp = new Image();
        temp.onload = () => {
            if (!isOpen) return;
            imgEl.src = src;
            imgEl.alt = caption || '';
            imgEl.style.opacity = '1';
            imgEl.style.transform = 'scale(1)';
        };
        temp.onerror = () => {
            if (!isOpen) return;
            imgEl.src = src;
            imgEl.alt = caption || '';
            imgEl.style.opacity = '1';
            imgEl.style.transform = 'scale(1)';
        };
        temp.src = src;

        if (caption) {
            captionEl.textContent = caption;
            captionEl.style.display = 'block';
        } else {
            captionEl.textContent = '';
            captionEl.style.display = 'none';
        }

        if (currentGroup.length > 1) {
            prevBtn.style.display = 'flex';
            nextBtn.style.display = 'flex';
            counterEl.style.display = 'inline-block';
            counterEl.textContent = `${currentIndex + 1} / ${currentGroup.length}`;
        } else {
            prevBtn.style.display = 'none';
            nextBtn.style.display = 'none';
            counterEl.style.display = 'none';
        }
    }

    function next() {
        if (currentGroup.length <= 1) return;
        currentIndex = (currentIndex + 1) % currentGroup.length;
        const item = currentGroup[currentIndex];
        updateImage(item.src, item.caption);
    }

    function prev() {
        if (currentGroup.length <= 1) return;
        currentIndex = (currentIndex - 1 + currentGroup.length) % currentGroup.length;
        const item = currentGroup[currentIndex];
        updateImage(item.src, item.caption);
    }

    // Buttons
    closeBtn.addEventListener('click', close);
    prevBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        prev();
    });
    nextBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        next();
    });

    // Close on backdrop click (outside image)
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay || e.target.classList.contains('art-lightbox-content')) {
            close();
        }
    });

    // Keyboard navigation
    window.addEventListener('keydown', (e) => {
        if (!isOpen) return;
        if (e.key === 'Escape') {
            close();
        } else if (e.key === 'ArrowRight') {
            next();
        } else if (e.key === 'ArrowLeft') {
            prev();
        }
    });

    // Touch swipe gestures
    let touchStartX = 0;
    let touchStartY = 0;
    overlay.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].clientX;
        touchStartY = e.changedTouches[0].clientY;
    }, { passive: true });

    overlay.addEventListener('touchend', (e) => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;
        if (Math.abs(dx) > 50 && Math.abs(dy) < 60) {
            if (dx < 0) next();
            else prev();
        } else if (Math.abs(dy) > 100 && Math.abs(dx) < 60) {
            close();
        }
    }, { passive: true });

    // Global Click Handler for Results of Operations & Content Images
    document.addEventListener('click', (e) => {
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        // 1. Check for card/container matches (Результаты операций, галереи)
        const cardSelector = '.home-results-card, .clinic-gallery-item, .service-result-card, .project-gallery-slide';
        const clickedCard = e.target.closest(cardSelector);

        // 2. Check for content images (Новости, проекты, акции, rich-content, data-preview)
        const imgSelector = '.news-detail-text img, .news-detail-image-wrapper img, .rich-content img, .project-hero-wrapper img, .promotions-detail-image-box img, .promotions-detail-text img, [data-preview], [data-zoom], .zoomable-img';
        const clickedContentImg = e.target.closest(imgSelector);

        if (!clickedCard && !clickedContentImg) return;

        // Find the actual <img> element
        let targetImg = null;
        let explicitSrc = null;
        let caption = '';

        if (clickedCard) {
            targetImg = clickedCard.querySelector('img');
            caption = targetImg?.alt || 'Результат операции';
        } else if (clickedContentImg) {
            if (clickedContentImg.tagName === 'IMG') {
                targetImg = clickedContentImg;
                explicitSrc = clickedContentImg.getAttribute('data-preview') || clickedContentImg.getAttribute('data-zoom');
                caption = clickedContentImg.getAttribute('data-caption') || clickedContentImg.alt || clickedContentImg.title || '';
            } else {
                targetImg = clickedContentImg.querySelector('img');
                explicitSrc = clickedContentImg.getAttribute('data-preview') || clickedContentImg.getAttribute('data-zoom');
                caption = clickedContentImg.getAttribute('data-caption') || targetImg?.alt || targetImg?.title || '';
            }
        }

        const src = explicitSrc || targetImg?.currentSrc || targetImg?.src;
        if (!src) return;

        e.preventDefault();

        // Detect if this image belongs to a gallery
        const galleryContainer = (clickedCard || targetImg)?.closest(
            '.home-results-gallery, .clinic-gallery, .service-results-grid, .news-detail-text, .rich-content, .project-gallery-slider, [data-lightbox-gallery]'
        );

        let group = [];
        let index = 0;

        if (galleryContainer) {
            // Find all matching cards or images inside this gallery
            let items = [];
            if (clickedCard) {
                // Collect cards in this gallery
                items = Array.from(galleryContainer.querySelectorAll(cardSelector)).filter((card) => {
                    return window.getComputedStyle(card).display !== 'none';
                });

                group = items.map((card) => {
                    const i = card.querySelector('img');
                    return {
                        src: i?.currentSrc || i?.src || '',
                        caption: i?.alt || 'Результат операции'
                    };
                }).filter((item) => Boolean(item.src));

                index = items.indexOf(clickedCard);
            } else {
                // Collect images in content/news gallery
                const imgs = Array.from(galleryContainer.querySelectorAll('img')).filter((i) => {
                    return Boolean(i.currentSrc || i.src) && window.getComputedStyle(i).display !== 'none';
                });

                group = imgs.map((i) => ({
                    src: i.getAttribute('data-preview') || i.currentSrc || i.src,
                    caption: i.getAttribute('data-caption') || i.alt || i.title || ''
                })).filter((item) => Boolean(item.src));

                index = imgs.indexOf(targetImg);
            }
        }

        if (!group.length) {
            group = [{ src, caption }];
            index = 0;
        }

        open(src, caption, group, index >= 0 ? index : 0);
    });
}
