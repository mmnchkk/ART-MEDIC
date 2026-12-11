@props([
    'projects' => null,
])

@php
    if (!isset($projects)) {
        try {
            $projects = \App\Models\Project::with('images')->latest('date')->get();
        } catch (\Throwable $e) {
            $projects = collect();
        }
    }
@endphp

@if($projects && $projects->count() > 0)
    <section class="home-projects-section" id="homeProjectsSection">
        <div class="home-projects-container">
            <!-- Шапка: Проекты -->
            <div class="home-projects-header">
                <a href="{{ route('projects') }}" class="home-projects-title">
                    <span>Проекты</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H9M17 7V15"></path>
                    </svg>
                </a>

                <div class="home-projects-intro">
                    Подбираем для вас самые актуальные и интересные проекты из нашей практики, медицины и эстетической хирургии, с заботой о вас.
                </div>
            </div>

            <!-- Горизонтальный слайдер проектов (первая карточка широкая 2-колоночная, остальные — вертикальные) -->
            <div class="home-projects-gallery" id="homeProjectsGallery">
                @foreach($projects as $p)
                    @php
                        $coverImg = $p->images->first()?->image;
                        $shortDescPlain = trim(strip_tags(html_entity_decode((string) $p->short_desc, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                        $dateFormatted = $p->date ? \Carbon\Carbon::parse($p->date)->format('d.m.Y') : '';
                    @endphp
                    <a href="{{ route('projects.show', $p->slug) }}" class="home-project-card {{ $loop->first ? 'home-project-card--featured' : '' }}">
                        @if($loop->first)
                            <div class="home-project-image-wrap">
                                @if($coverImg)
                                    <img src="{{ asset('storage/' . $coverImg) }}" alt="{{ $p->name }}" loading="lazy" onerror="this.onerror=null; this.src='/img/logo.svg'; this.style.objectFit='contain'; this.style.padding='20px';">
                                @else
                                    <img src="/img/logo.svg" alt="{{ $p->name }}" style="object-fit: contain; padding: 20px;">
                                @endif
                            </div>

                            <div class="home-project-featured-content">
                                <div class="home-project-card-top">
                                    <span class="home-project-tag">Проекты</span>
                                    <svg class="home-project-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="7" y1="17" x2="17" y2="7"></line>
                                        <polyline points="7 7 17 7 17 17"></polyline>
                                    </svg>
                                </div>

                                <div class="home-project-featured-body">
                                    <h3 class="home-project-card-title">{{ $p->name }}</h3>
                                    @if($shortDescPlain !== '')
                                        <p class="home-project-card-desc">{{ $shortDescPlain }}</p>
                                    @endif
                                </div>

                                @if($dateFormatted)
                                    <span class="home-project-card-date">{{ $dateFormatted }}</span>
                                @endif
                            </div>
                        @else
                            <div class="home-project-card-top">
                                <span class="home-project-tag">Проекты</span>
                                <svg class="home-project-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="7" y1="17" x2="17" y2="7"></line>
                                    <polyline points="7 7 17 7 17 17"></polyline>
                                </svg>
                            </div>

                            <div class="home-project-image-wrap">
                                @if($coverImg)
                                    <img src="{{ asset('storage/' . $coverImg) }}" alt="{{ $p->name }}" loading="lazy" onerror="this.onerror=null; this.src='/img/logo.svg'; this.style.objectFit='contain'; this.style.padding='20px';">
                                @else
                                    <img src="/img/logo.svg" alt="{{ $p->name }}" style="object-fit: contain; padding: 20px;">
                                @endif
                            </div>

                            <div class="home-project-card-bottom">
                                <h3 class="home-project-card-title">{{ $p->name }}</h3>
                                @if($dateFormatted)
                                    <span class="home-project-card-date">{{ $dateFormatted }}</span>
                                @endif
                            </div>
                        @endif
                    </a>
                @endforeach
            </div>

            <!-- Пагинация снизу (слева Назад, справа Вперед) -->
            <div class="home-projects-pagination" id="homeProjectsPagination">
                <button type="button" class="pagination-arrow" id="homeProjectsPrevBtn" aria-label="Назад">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button type="button" class="pagination-arrow" id="homeProjectsNextBtn" aria-label="Вперед">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7 7l7-7-7-7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <script>
        (function () {
            function initHomeProjects() {
                const gallery = document.getElementById('homeProjectsGallery');
                if (!gallery) return;

                const prevBtn = document.getElementById('homeProjectsPrevBtn');
                const nextBtn = document.getElementById('homeProjectsNextBtn');
                const paginationWrap = document.getElementById('homeProjectsPagination');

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

                function getScrollStep() {
                    const card = gallery.querySelector('.home-project-card:not(.home-project-card--featured)') || gallery.querySelector('.home-project-card');
                    return card ? Math.max(card.offsetWidth + 20, gallery.clientWidth * 0.5) : gallery.clientWidth * 0.7;
                }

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

                // Drag-скролл мышью на десктопе
                let isDown = false;
                let startX = 0;
                let startScrollLeft = 0;
                let dragged = false;

                gallery.addEventListener('mousedown', function (e) {
                    if (e.button !== 0) return;
                    isDown = true;
                    dragged = false;
                    startX = e.pageX - gallery.offsetLeft;
                    startScrollLeft = gallery.scrollLeft;
                });

                window.addEventListener('mouseup', function () {
                    isDown = false;
                });

                gallery.addEventListener('mousemove', function (e) {
                    if (!isDown) return;
                    const x = e.pageX - gallery.offsetLeft;
                    const walk = x - startX;
                    if (Math.abs(walk) > 6) {
                        dragged = true;
                        gallery.scrollLeft = startScrollLeft - walk;
                    }
                });

                gallery.addEventListener('click', function (e) {
                    if (dragged) {
                        e.preventDefault();
                        dragged = false;
                    }
                }, true);

                gallery.addEventListener('scroll', updateButtons, { passive: true });
                window.addEventListener('resize', updateButtons);
                updateButtons();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initHomeProjects);
            } else {
                initHomeProjects();
            }
        })();
    </script>
@endif
