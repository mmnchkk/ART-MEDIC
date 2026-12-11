@push('vite')
@vite(['resources/css/app.css', 'resources/css/clinic.css'])
@endpush

<x-main>
    <x-slot:title>
        О клинике | Арт-Медика
    </x-slot:title>

    <div class="clinic">
        <!-- Хлебные крошки -->
        <nav class="clinic-breadcrumbs">
            <a href="/">Арт-Медика</a>
            <svg class="separator" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="current">О клинике</span>
        </nav>

        <!-- Шапка раздела -->
        <div class="clinic-header">
            <h1 class="clinic-title">
                О клинике
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H9M17 7V15"></path>
                </svg>
            </h1>

            <div class="clinic-intro">
                Превращаем заветные мечты пациентов в реальность, невзирая на сложность задачи
            </div>
        </div>

        <!-- О нас: Картинка и описание с карточками -->
        <div class="clinic-about">
            <div class="clinic-about-image">
                @if(!empty($clinic?->image))
                    <img src="{{ asset('storage/' . $clinic->image) }}" alt="Клиника Арт-Медика">
                @endif
            </div>
            <div class="clinic-about-info">
                <div class="clinic-about-text rich-content">
                    @if(!empty($clinic?->description))
                        @php
                            $cleanClinicDesc = preg_replace('#<script\b[^>]*>(.*?)</script>#is', '', (string) $clinic->description);
                        @endphp
                        {!! $cleanClinicDesc !== strip_tags($cleanClinicDesc) ? $cleanClinicDesc : nl2br(e($cleanClinicDesc)) !!}
                    @else
                        <p class="service-empty-text">Информация о клинике готовится к публикации.</p>
                    @endif
                </div>
                @if(!empty($clinic?->count_study) || !empty($clinic?->count_projects) || !empty($clinic?->count_reviews))
                    <div class="clinic-des-cards">
                        @if(!empty($clinic?->count_study))
                            <div class="clinic-des-card">
                                <h3>{{ $clinic->count_study }}+</h3>
                                <p>обучений в год проходят специалисты центра</p>
                            </div>
                        @endif
                        @if(!empty($clinic?->count_projects))
                            <div class="clinic-des-card">
                                <h3>{{ $clinic->count_projects }}</h3>
                                <p>проектов уже было реализовано в нашей клинике</p>
                            </div>
                        @endif
                        @if(!empty($clinic?->count_reviews))
                            <div class="clinic-des-card">
                                <h3>{{ $clinic->count_reviews }}%</h3>
                                <p>положительных отзывов</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Отделения клиники из БД -->
        @if(!empty($clinic?->departments) && $clinic->departments->count() > 0)
            <div class="clinic-departments">
                @foreach($clinic->departments as $dept)
                    <div class="clinic-department-item">
                        <div class="clinic-department-title">
                            <h3>{{ $dept->name }}</h3>
                            @if(!empty($dept->description))
                                @php
                                    $cleanDeptDesc = preg_replace('#<script\b[^>]*>(.*?)</script>#is', '', (string) $dept->description);
                                @endphp
                                <div class="clinic-department-desc rich-content">
                                    {!! $cleanDeptDesc !== strip_tags($cleanDeptDesc) ? $cleanDeptDesc : nl2br(e($cleanDeptDesc)) !!}
                                </div>
                            @endif
                        </div>

                        @if(!empty($dept->directions) && $dept->directions->count() > 0)
                            <ul class="clinic-policlinic-list">
                                @foreach($dept->directions as $direction)
                                    <li>
                                        <svg class="clinic-direction-arrow" width="13" height="13" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 13L13 1M13 1H4M13 1V10" stroke="#37241B" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>{{ $direction->name }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach

                <!-- Общий подвал блока отделений: кнопка и ссылки один раз -->
                <div class="clinic-departments-bottom">
                    <a href="/specialists" class="clinic-button">Подробнее</a>
                    <div class="clinic-links">
                        <a href="https://minzdrav.gov.ru" target="_blank" rel="noopener">Сайт Министерства здравоохранения Российской Федерации</a>
                        <a href="http://pravo.gov.ru" target="_blank" rel="noopener">Официальный интернет-портал правовой информации</a>
                    </div>
                </div>
            </div>
        @else
            <div class="services-empty-placeholder">
                Информация об отделениях клиники обновляется.
            </div>
        @endif

        @php
            $servicesFilter = \App\Models\Service::whereHas('results')->get();
            $resultsList = \App\Models\ServiceResult::with('service')->latest()->get();
        @endphp

        <!-- Результат операций: отображается только если есть результаты -->
        @if($resultsList->count() > 0)
            <div class="clinic-header clinic-results-header">
                <h1 class="clinic-title">
                    Результаты операций
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H9M17 7V15"></path>
                    </svg>
                </h1>

                <div class="clinic-intro">
                    Мы гордимся результатами, которых достигаем вместе с нашими пациентами благодаря современным методикам и золотым рукам хирургов. Убедитесь сами, как тонко и естественно мы умеем работать с красотой.
                </div>
            </div>

            <div class="clinic-results" id="clinicResultsSection">
                <div class="clinic-filters">
                    <button type="button" class="clinic-filter active" data-filter="all">Все</button>
                    @foreach($servicesFilter as $srv)
                        <button type="button" class="clinic-filter" data-filter="service-{{ $srv->id }}">{{ $srv->name }}</button>
                    @endforeach
                </div>

                <div class="clinic-gallery" id="clinicGallery">
                    @foreach($resultsList as $res)
                        <div class="clinic-gallery-item" data-service="service-{{ $res->service_id }}">
                            <img src="{{ asset('storage/' . $res->image) }}" alt="{{ $res->service?->name ?? 'Результат операции' }}">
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

                <div class="clinic-pagination" id="clinicResultsPagination">
                    <button type="button" class="pagination-arrow" id="clinicPrevBtn" aria-label="Назад">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button type="button" class="pagination-arrow" id="clinicNextBtn" aria-label="Вперед">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const gallery = document.getElementById('clinicGallery');
                    if (!gallery) return;

                    const filterButtons = document.querySelectorAll('.clinic-filter');
                    const galleryItems = Array.from(gallery.querySelectorAll('.clinic-gallery-item'));
                    const prevBtn = document.getElementById('clinicPrevBtn');
                    const nextBtn = document.getElementById('clinicNextBtn');
                    const paginationWrap = document.getElementById('clinicResultsPagination');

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
                        galleryItems.forEach(item => {
                            const match = currentFilter === 'all' || item.getAttribute('data-service') === currentFilter;
                            item.style.display = match ? 'block' : 'none';
                        });
                        gallery.scrollLeft = 0;
                        requestAnimationFrame(updateButtons);
                    }

                    function getScrollStep() {
                        const visible = galleryItems.find(item => item.style.display !== 'none');
                        return visible ? Math.max(visible.offsetWidth + 16, gallery.clientWidth * 0.5) : gallery.clientWidth * 0.7;
                    }

                    filterButtons.forEach(btn => {
                        btn.addEventListener('click', function () {
                            filterButtons.forEach(b => b.classList.remove('active'));
                            this.classList.add('active');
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

                    gallery.addEventListener('scroll', updateButtons, { passive: true });
                    window.addEventListener('resize', updateButtons);
                    galleryItems.forEach(item => {
                        const img = item.querySelector('img');
                        if (img && !img.complete) {
                            img.addEventListener('load', updateButtons);
                        }
                    });
                    if (typeof ResizeObserver !== 'undefined') {
                        new ResizeObserver(updateButtons).observe(gallery);
                    }

                    applyFilter();
                });
            </script>
        @endif
    </div>
</x-main>
