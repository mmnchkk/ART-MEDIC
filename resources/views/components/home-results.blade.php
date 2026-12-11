@props([
    'servicesFilter' => null,
    'resultsList' => null,
])

@php
    if (!isset($servicesFilter)) {
        try {
            $servicesFilter = \App\Models\Service::whereHas('results')->get();
        } catch (\Throwable $e) {
            $servicesFilter = collect();
        }
    }

    if (!isset($resultsList)) {
        try {
            $resultsList = \App\Models\ServiceResult::with('service')->latest()->get();
        } catch (\Throwable $e) {
            $resultsList = collect();
        }
    }
@endphp

@if($resultsList->count() > 0)
    <section class="home-results-section" id="homeResultsSection">
        <div class="home-results-container">
            <!-- Шапка блока: Результаты операций -->
            <div class="home-results-header">
                <a href="{{ route('services.index') }}" class="home-results-title">
                    <span>Результаты операций</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H9M17 7V15"></path>
                    </svg>
                </a>

                <div class="home-results-intro">
                    Мы гордимся результатами, которых достигаем вместе с нашими пациентами благодаря современным методикам и золотым рукам хирургов. Убедитесь сами, как тонко и естественно мы умеем работать с красотой.
                </div>
            </div>

            <!-- Фильтры -->
            <div class="home-results-filters" id="homeResultsFilters" role="tablist" aria-label="Фильтр результатов по услугам">
                <button type="button" class="home-results-filter active" data-filter="all" role="tab" aria-selected="true">Все</button>
                @foreach($servicesFilter as $srv)
                    <button type="button" class="home-results-filter" data-filter="service-{{ $srv->id }}" role="tab" aria-selected="false">{{ $srv->name }}</button>
                @endforeach
            </div>

            <!-- Горизонтальный слайдер карточек До / После (без блюра, с увеличением по клику) -->
            <div class="home-results-gallery" id="homeResultsGallery">
                @foreach($resultsList as $result)
                    <div class="home-results-card" data-service="service-{{ $result->service_id }}" tabindex="0" role="button" aria-label="Увеличить результат: {{ $result->service?->name ?? 'Результат операции' }}">
                        <img 
                            src="{{ asset('storage/' . $result->image) }}" 
                            alt="{{ $result->service?->name ?? 'Результат операции' }}" 
                            loading="lazy"
                            onerror="this.src='/img/review.png'"
                        >
                        <span class="result-zoom-badge" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                <line x1="11" y1="8" x2="11" y2="14"></line>
                                <line x1="8" y1="11" x2="14" y2="11"></line>
                            </svg>
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Стрелки пагинации внизу: слева Назад, справа Вперед -->
            <div class="home-results-pagination" id="homeResultsPagination">
                <button type="button" class="home-results-nav-btn" id="homeResultsPrevBtn" aria-label="Назад">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button type="button" class="home-results-nav-btn" id="homeResultsNextBtn" aria-label="Вперед">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7 7l7-7-7-7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <script>
        (function () {
            function initHomeResults() {
                const gallery = document.getElementById('homeResultsGallery');
                if (!gallery) return;

                const cards = Array.from(gallery.querySelectorAll('.home-results-card'));
                const filterBtns = Array.from(document.querySelectorAll('#homeResultsFilters .home-results-filter'));
                const prevBtn = document.getElementById('homeResultsPrevBtn');
                const nextBtn = document.getElementById('homeResultsNextBtn');
                const paginationWrap = document.getElementById('homeResultsPagination');

                if (!cards.length) return;

                let currentFilter = 'all';

                function updateButtons() {
                    const maxScroll = Math.max(0, gallery.scrollWidth - gallery.clientWidth);
                    const needsScroll = maxScroll > 4;

                    if (paginationWrap) {
                        paginationWrap.style.display = needsScroll ? 'flex' : 'none';
                    }

                    const atStart = gallery.scrollLeft <= 4;
                    const atEnd = gallery.scrollLeft >= maxScroll - 4;

                    if (prevBtn) {
                        prevBtn.disabled = atStart;
                        prevBtn.style.opacity = atStart ? '0.35' : '1';
                        prevBtn.style.cursor = atStart ? 'not-allowed' : 'pointer';
                    }

                    if (nextBtn) {
                        nextBtn.disabled = atEnd;
                        nextBtn.style.opacity = atEnd ? '0.35' : '1';
                        nextBtn.style.cursor = atEnd ? 'not-allowed' : 'pointer';
                    }
                }

                function applyFilter() {
                    cards.forEach(card => {
                        const match = currentFilter === 'all' || card.getAttribute('data-service') === currentFilter;
                        card.style.display = match ? 'block' : 'none';
                    });
                    gallery.scrollLeft = 0;
                    requestAnimationFrame(updateButtons);
                }

                function getScrollStep() {
                    const visibleCard = cards.find(c => c.style.display !== 'none');
                    return visibleCard ? Math.max(visibleCard.offsetWidth + 16, gallery.clientWidth * 0.5) : gallery.clientWidth * 0.7;
                }

                filterBtns.forEach(btn => {
                    btn.addEventListener('click', function () {
                        filterBtns.forEach(b => {
                            b.classList.remove('active');
                            b.setAttribute('aria-selected', 'false');
                        });
                        this.classList.add('active');
                        this.setAttribute('aria-selected', 'true');
                        currentFilter = this.getAttribute('data-filter') || 'all';
                        applyFilter();
                    });
                });

                if (prevBtn) {
                    prevBtn.addEventListener('click', function () {
                        gallery.scrollBy({ left: -getScrollStep(), behavior: 'smooth' });
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function () {
                        gallery.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
                    });
                }

                // Поддержка открытия с клавиатуры (Enter / Space)
                cards.forEach(card => {
                    card.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            card.click();
                        }
                    });
                });

                gallery.addEventListener('scroll', updateButtons, { passive: true });
                window.addEventListener('resize', updateButtons);
                cards.forEach(card => {
                    const img = card.querySelector('img');
                    if (img && !img.complete) {
                        img.addEventListener('load', updateButtons);
                    }
                });
                if (typeof ResizeObserver !== 'undefined') {
                    const ro = new ResizeObserver(updateButtons);
                    ro.observe(gallery);
                }
                applyFilter();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initHomeResults);
            } else {
                initHomeResults();
            }
        })();
    </script>
@endif
