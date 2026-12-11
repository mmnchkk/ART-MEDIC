<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @if(isset($description) && trim((string)$description) !== '')
        <meta name="description" content="{{ trim(strip_tags(html_entity_decode((string)$description, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) }}">
    @endif
    @if(isset($keywords) && trim((string)$keywords) !== '')
        <meta name="keywords" content="{{ trim(strip_tags(html_entity_decode((string)$keywords, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) }}">
    @endif
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @vite(['resources/css/header-footer.css', 'resources/css/accessible.css', 'resources/css/fontello.css', 'resources/js/app.js'])
    @stack('vite')
</head>

<body>
@php
    if (!isset($headerServices)) {
        $headerServices = \App\Models\ServiceCategorySectionAll::all();
    }
@endphp
    <a href="#main-content" class="skip-link">Перейти к содержимому</a>
    <div class="header-shell" x-data="{ mobileMenuOpen: false, servicesOpen: false, scrolled: false }" x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24" x-effect="document.body.style.overflow = mobileMenuOpen ? 'hidden' : ''">
    <header class="header" :class="{ 'header--scrolled': scrolled }">
        <div class="header-container">
            <!-- Бургер (виден на экранах < 1200px) -->
            <button class="burger-button" @click="mobileMenuOpen = true" aria-label="Открыть меню">
                <span class="burger-line"></span>
                <span class="burger-line"></span>
                <span class="burger-line"></span>
            </button>

            <!-- Логотип -->
            <a href="/" class="logo">
                <img src="/img/logo.svg" alt="Арт-Медика" class="logo-img">
            </a>

            <!-- Десктопная навигация -->
            <nav class="navigation">
                <a href="/clinic">О клинике</a>
                <a href="/services">Услуги</a>
                <a href="/specialists">Специалисты</a>
                <a href="/offers">Акции</a>
                <a href="/documents">Документы</a>
                <a href="/contacts">Контакты</a>
            </nav>

            <!-- Правая часть -->
            <div class="header-right">
                <div class="header-info">
                    <a href="https://yandex.ru/maps/?text=%D0%A7%D0%B5%D0%BB%D1%8F%D0%B1%D0%B8%D0%BD%D1%81%D0%BA%2C+%D0%BF%D1%80.+%D0%9B%D0%B5%D0%BD%D0%B8%D0%BD%D0%B0+12%D0%B0" target="_blank" rel="noopener noreferrer" class="header-address" style="color: #000000 !important; text-decoration: none !important;">
                        <span class="address-city">Челябинск,<span class="address-space"> </span></span>
                        <span class="address-street">пр. Ленина 12а</span>
                    </a>
                    <div class="header-time">
                        ПН-СБ с 9:00 до 20:00
                    </div>
                </div>
                <div class="header-buttons">
                    <a href="{{ $bookingUrl ?? \App\Models\Contact::DEFAULT_BOOKING_URL }}" target="_blank" rel="noopener noreferrer" class="appointment-button">Записаться</a>
                </div>
            </div>
        </div>
    </header>

        <!-- Оверлей модального меню -->
        <div 
            class="mobile-menu-backdrop" 
            x-show="mobileMenuOpen" 
            x-transition.opacity.duration.300ms
            @click="mobileMenuOpen = false"
            @keydown.escape.window="mobileMenuOpen = false"
            x-cloak
        ></div>

        <!-- Модалка / Drawer со списком по макету -->
        <div 
            class="mobile-menu-drawer" 
            x-show="mobileMenuOpen" 
            x-transition:enter="drawer-transition"
            x-transition:enter-start="drawer-closed"
            x-transition:enter-end="drawer-open"
            x-transition:leave="drawer-transition"
            x-transition:leave-start="drawer-open"
            x-transition:leave-end="drawer-closed"
            x-cloak
        >
            <div class="mobile-drawer-header">
                <a href="/" class="drawer-logo" @click="mobileMenuOpen = false">
                    <img src="/img/logo.svg" alt="Арт-Медика" class="drawer-logo-img">
                </a>
                <button class="drawer-close-btn" @click="mobileMenuOpen = false" aria-label="Закрыть">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <nav class="drawer-nav">
                <!-- Услуги со стрелкой вниз -->
                <div class="drawer-accordion-item">
                    <button type="button" class="drawer-accordion-btn" @click="servicesOpen = !servicesOpen">
                        <span>Услуги</span>
                        <svg class="drawer-arrow" :class="{ 'rotate': servicesOpen }" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <polyline points="19 12 12 19 5 12"></polyline>
                        </svg>
                    </button>
                    <div x-show="servicesOpen" x-collapse class="drawer-services-sublist">
                        @foreach($headerServices as $allSec)
                            <a href="{{ route('services.section', $allSec->slug) }}" @click="mobileMenuOpen = false">
                                {{ $allSec->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="/clinic" class="drawer-link" @click="mobileMenuOpen = false">О клинике</a>
                <a href="/specialists" class="drawer-link" @click="mobileMenuOpen = false">Специалисты</a>
                <a href="/services" class="drawer-link" @click="mobileMenuOpen = false">Услуги</a>
                <a href="/projects" class="drawer-link" @click="mobileMenuOpen = false">Проекты</a>
                <a href="/offers" class="drawer-link" @click="mobileMenuOpen = false">Акции</a>
                <a href="/uncos" class="drawer-link" @click="mobileMenuOpen = false">Новости</a>
                <a href="/prices" class="drawer-link" @click="mobileMenuOpen = false">Цены</a>
                <a href="/contacts" class="drawer-link" @click="mobileMenuOpen = false">Контакты</a>
                <a href="/documents" class="drawer-link" @click="mobileMenuOpen = false">Документы</a>
                <a href="/quesAns" class="drawer-link" @click="mobileMenuOpen = false">Вопросы и ответы</a>
            </nav>
        </div>
    </div>
    <main id="main-content" tabindex="-1">
        {{ $slot }}
    </main>
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-brand">
                <div class="footer-brand-top">
                    <a href="/" class="footer-logo">
                        <img src="/img/logo.svg" alt="logo" class="logo-img">
                    </a>
                    <div class="footer-socials">
                        @if(!empty($contactSocials?->max_url))
                            <a href="{{ $contactSocials->max_url }}" target="_blank" rel="noopener noreferrer" aria-label="MAX"><img src="/img/icons/max.svg" alt="max"></a>
                        @else
                            <a href="#" aria-label="MAX"><img src="/img/icons/max.svg" alt="max"></a>
                        @endif
                        @if(!empty($contactSocials?->vk_url))
                            <a href="{{ $contactSocials->vk_url }}" target="_blank" rel="noopener noreferrer" aria-label="ВКонтакте"><img src="/img/icons/vk.svg" alt="vk"></a>
                        @else
                            <a href="#" aria-label="ВКонтакте"><img src="/img/icons/vk.svg" alt="vk"></a>
                        @endif
                    </div>
                </div>
                <a href="#" class="footer-accessibility" id="accessibilityToggle" onclick="toggleAccessibility(); return false;"><i class="demo-icon icon-subtract"></i>Версия для слабовидящих</a>
                <div class="footer-copy">
                    © Медико-косметологический центр Арт-медика 2026<br>
                    Категория 18+
                </div>
            </div>
            <div class="footer-column">
                <h3>Клиника</h3>
                <a href="/clinic">О клинике</a>
                <a href="/specialists">Специалисты</a>
                <a href="/services">Услуги</a>
                <a href="/projects">Проекты</a>
                <a href="/offers">Акции</a>
                <a href="/uncos">Новости</a>
                <a href="/prices">Цены</a>
                <a href="/contacts">Контакты</a>
                <a href="/documents">Документы</a>
                <a href="/quesAns">Вопросы и ответы</a>
            </div>
            <div class="footer-column">
                <h3>Услуги</h3>
                @foreach($headerServices as $allSec)
                    <a href="{{ route('services.section', $allSec->slug) }}">
                        {{ $allSec->name }}
                    </a>
                @endforeach
            </div>
            <div class="footer-column footer-column--official">
                <h3>Официальные ресурсы</h3>
                <a href="https://minzdrav.gov.ru/" target="_blank" rel="noopener noreferrer" class="footer-official-link" title="Министерство здравоохранения Российской Федерации">
                    <span class="footer-official-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="M12 8v8"/>
                            <path d="M8 12h8"/>
                        </svg>
                    </span>
                    <span>Минздрав РФ</span>
                </a>
                <a href="http://www.pravo.gov.ru/" target="_blank" rel="noopener noreferrer" class="footer-official-link" title="Официальный интернет-портал правовой информации">
                    <span class="footer-official-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </span>
                    <span>Портал правовой информации</span>
                </a>
                <a href="https://cr.minzdrav.gov.ru/" target="_blank" rel="noopener noreferrer" class="footer-official-link" title="Рубрикатор клинических рекомендаций">
                    <span class="footer-official-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                            <line x1="9" y1="7" x2="15" y2="7"/>
                            <line x1="9" y1="11" x2="15" y2="11"/>
                        </svg>
                    </span>
                    <span>Рубрикатор клин. рекомендаций</span>
                </a>
                <a href="https://roszdravnadzor.gov.ru/" target="_blank" rel="noopener noreferrer" class="footer-official-link" title="Федеральная служба по надзору в сфере здравоохранения (Росздравнадзор)">
                    <span class="footer-official-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                    <span>Росздравнадзор</span>
                </a>
                <a href="https://74.rospotrebnadzor.ru/" target="_blank" rel="noopener noreferrer" class="footer-official-link" title="Управление Роспотребнадзора по Челябинской области">
                    <span class="footer-official-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18"/>
                            <path d="M5 21V7l7-4 7 4v14"/>
                            <path d="M9 21v-6h6v6"/>
                        </svg>
                    </span>
                    <span>Роспотребнадзор по Чел. области</span>
                </a>
            </div>
            <div class="footer-contacts">
                <div class="footer-buttons">
                    <a href="{{ $bookingUrl ?? \App\Models\Contact::DEFAULT_BOOKING_URL }}" target="_blank" rel="noopener noreferrer" class="footer-appointment">Записаться</a>
                    <a href="tel:+73517751918" class="phone-button"><img src="/img/icons/phone-icon.svg" alt="phone" class="phone-icon"></a>
                </div>
                <div class="footer-contact-list">
                    <a href="https://yandex.ru/maps/?text=%D0%A7%D0%B5%D0%BB%D1%8F%D0%B1%D0%B8%D0%BD%D1%81%D0%BA%2C+%D0%BF%D1%80.+%D0%9B%D0%B5%D0%BD%D0%B8%D0%BD%D0%B0+12%D0%B0" target="_blank" rel="noopener noreferrer" class="footer-contact" style="color: #000000 !important; text-decoration: none !important;">
                        <span class="footer-official-icon footer-contact-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </span>
                        <span>Челябинск, пр. Ленина 12а</span>
                    </a>
                    <a href="tel:+73517751918" class="footer-contact" style="color: #000000 !important; text-decoration: none !important;">
                        <span class="footer-official-icon footer-contact-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </span>
                        <span>+7 (351) 775-19-18</span>
                    </a>
                    <a href="mailto:marketing.art-medica@mail.ru" class="footer-contact" style="color: #000000 !important; text-decoration: none !important;">
                        <span class="footer-official-icon footer-contact-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>
                        </span>
                        <span>marketing.art-medica@mail.ru</span>
                    </a>
                    <div class="footer-contact">
                        <span class="footer-official-icon footer-contact-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                        <span>09:00 до 20:00<span class="hours-sep"> </span><br class="hours-br">понедельник - суббота</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-warning">
            ИМЕЮТСЯ ПРОТИВОПОКАЗАНИЯ. НЕОБХОДИМА КОНСУЛЬТАЦИЯ СПЕЦИАЛИСТА
        </div>
    </footer>

    <!-- Панель слабовидящих -->
    <div class="a11y-panel" id="a11yPanel" role="toolbar" aria-label="Панель настроек для слабовидящих">
        <div class="a11y-panel-inner">

            <!-- Кнопка раскрытия (мобильная версия) -->
            <button type="button" class="a11y-expand-btn" id="a11yExpand" aria-expanded="false" aria-controls="a11yPanel">
                <span>Настройки</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
            </button>

            <!-- Цвета -->
            <div class="a11y-group">
                <span class="a11y-group-label">Цвет</span>
                <div class="a11y-btn-row">
                    <button class="a11y-color-btn" data-scheme="none" title="Стандартный цвет">
                        <span class="a11y-color-swatch a11y-swatch-none"></span>
                    </button>
                    <button class="a11y-color-btn" data-scheme="dark" title="Тёмная тема (чёрный/белый)">
                        <span class="a11y-color-swatch a11y-swatch-dark"></span>
                    </button>
                    <button class="a11y-color-btn" data-scheme="light" title="Светлая тема (белый/чёрный)">
                        <span class="a11y-color-swatch a11y-swatch-light"></span>
                    </button>
                    <button class="a11y-color-btn" data-scheme="yellow" title="Жёлтая тема (чёрный/жёлтый)">
                        <span class="a11y-color-swatch a11y-swatch-yellow"></span>
                    </button>
                    <button class="a11y-color-btn" data-scheme="blue" title="Синяя тема (синий/голубой)">
                        <span class="a11y-color-swatch a11y-swatch-blue"></span>
                    </button>
                </div>
            </div>

            <div class="a11y-divider"></div>

            <!-- Шрифт -->
            <div class="a11y-group">
                <span class="a11y-group-label">Шрифт</span>
                <div class="a11y-btn-row">
                    <button class="a11y-size-btn" data-size="md" title="Стандартный шрифт">A</button>
                    <button class="a11y-size-btn" data-size="lg" title="Крупный шрифт">A+</button>
                    <button class="a11y-size-btn" data-size="xl" title="Очень крупный шрифт">A++</button>
                </div>
            </div>

            <div class="a11y-divider"></div>

            <!-- Опции -->
            <div class="a11y-group">
                <span class="a11y-group-label">Опции</span>
                <div class="a11y-btn-row a11y-btn-row--wrap">
                    <button type="button" class="a11y-toggle-btn a11y-toggle-btn--text" id="a11ySpacing" aria-pressed="false" title="Увеличить интервал между буквами и строками">
                        <span>Интервал</span>
                    </button>
                    <button type="button" class="a11y-toggle-btn a11y-toggle-btn--text" id="a11yImages" aria-pressed="false" title="Скрыть изображения">
                        <span>Без картинок</span>
                    </button>
                    <button type="button" class="a11y-toggle-btn a11y-toggle-btn--text" id="a11yMotion" aria-pressed="false" title="Отключить анимации">
                        <span>Без анимации</span>
                    </button>
                    <button type="button" class="a11y-toggle-btn a11y-toggle-btn--text" id="a11ySpeak" aria-pressed="false" title="Озвучить выделенный текст или всю страницу" hidden>
                        <span>Озвучить</span>
                    </button>
                    <button type="button" class="a11y-toggle-btn a11y-toggle-btn--text" id="a11yReset" title="Сбросить настройки">
                        <span>Сбросить</span>
                    </button>
                </div>
            </div>

            <div class="a11y-divider"></div>

            <!-- Закрыть -->
            <button class="a11y-close-btn" id="a11yClose" title="Выйти из режима для слабовидящих">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                <span>Выход</span>
            </button>

        </div>
    </div>

</body>

<script>
(function () {
    const body = document.body;
    const panel = document.getElementById('a11yPanel');
    const toggleBtn = document.getElementById('accessibilityToggle');

    const SCHEMES = ['dark', 'light', 'yellow', 'blue'];
    const SIZES   = ['md', 'lg', 'xl'];

    function getState() {
        try { return JSON.parse(localStorage.getItem('a11y') || '{}'); } catch { return {}; }
    }
    function saveState(s) {
        localStorage.setItem('a11y', JSON.stringify(s));
    }

    function applyState(s) {
        const isOn = !!s.on;
        body.classList.toggle('accessible', isOn);
        panel.classList.toggle('a11y-panel--visible', isOn);

        // Схема (none = без цветовой схемы)
        SCHEMES.forEach(sc => body.classList.remove('a11y-' + sc));
        if (isOn && s.scheme && s.scheme !== 'none') body.classList.add('a11y-' + s.scheme);

        // Размер
        SIZES.forEach(sz => body.classList.remove('a11y-font-' + sz));
        if (isOn && s.size) body.classList.add('a11y-font-' + s.size);

        // Интервал
        body.classList.toggle('a11y-spacing', isOn && !!s.spacing);

        // Скрыть картинки
        body.classList.toggle('a11y-no-images', isOn && !!s.noImages);
        body.classList.toggle('a11y-no-motion', isOn && !!s.noMotion);

        // Активность кнопок цвета
        document.querySelectorAll('.a11y-color-btn').forEach(btn => {
            const active = isOn && btn.dataset.scheme === (s.scheme || 'none');
            btn.classList.toggle('a11y-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        // Активность кнопок размера
        document.querySelectorAll('.a11y-size-btn').forEach(btn => {
            const active = isOn && btn.dataset.size === (s.size || 'md');
            btn.classList.toggle('a11y-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        [['a11ySpacing', s.spacing], ['a11yImages', s.noImages], ['a11yMotion', s.noMotion]].forEach(([id, val]) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.toggle('a11y-active', isOn && !!val);
            el.setAttribute('aria-pressed', isOn && val ? 'true' : 'false');
        });

        if (!isOn) stopSpeaking();

        if (toggleBtn) {
            toggleBtn.setAttribute('aria-pressed', isOn ? 'true' : 'false');
            toggleBtn.innerHTML = isOn
                ? '<i class="demo-icon icon-subtract"></i>Обычная версия'
                : '<i class="demo-icon icon-subtract"></i>Версия для слабовидящих';
        }
    }

    // Озвучивание текста (выделенного или всей страницы) браузерным синтезатором речи
    const speakBtn = document.getElementById('a11ySpeak');
    const canSpeak = 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;
    if (speakBtn && canSpeak) speakBtn.hidden = false;

    function stopSpeaking() {
        if (!canSpeak) return;
        window.speechSynthesis.cancel();
        if (speakBtn) {
            speakBtn.classList.remove('a11y-active');
            speakBtn.setAttribute('aria-pressed', 'false');
            speakBtn.firstElementChild.textContent = 'Озвучить';
        }
    }

    function speak() {
        if (!canSpeak) return;
        if (window.speechSynthesis.speaking) { stopSpeaking(); return; }

        const selected = String(window.getSelection() || '').trim();
        const source = selected || (document.getElementById('main-content') || document.body).innerText;
        const text = source.replace(/\s+/g, ' ').trim();
        if (!text) return;

        // Делим на предложения: длинные тексты браузеры обрывают
        const parts = text.match(/[^.!?]+[.!?]*/g) || [text];
        const chunks = [];
        let buf = '';
        parts.forEach(p => {
            if ((buf + p).length > 220) { if (buf) chunks.push(buf); buf = p; } else { buf += p; }
        });
        if (buf) chunks.push(buf);

        speakBtn.classList.add('a11y-active');
        speakBtn.setAttribute('aria-pressed', 'true');
        speakBtn.firstElementChild.textContent = 'Стоп';

        chunks.forEach((chunk, i) => {
            const u = new SpeechSynthesisUtterance(chunk.trim());
            u.lang = 'ru-RU';
            u.rate = 0.95;
            if (i === chunks.length - 1) u.onend = stopSpeaking;
            u.onerror = () => { if (i === chunks.length - 1) stopSpeaking(); };
            window.speechSynthesis.speak(u);
        });
    }
    if (speakBtn) speakBtn.addEventListener('click', speak);
    window.addEventListener('beforeunload', () => { if (canSpeak) window.speechSynthesis.cancel(); });

    // Включить/выключить
    window.toggleAccessibility = function () {
        const s = getState();
        s.on = !s.on;
        if (s.on && !s.scheme) s.scheme = 'none';
        if (s.on && !s.size) s.size = 'md';
        saveState(s);
        applyState(s);
    };

    // Смена схемы (клик по уже активной — сбрасывает на 'none')
    document.querySelectorAll('.a11y-color-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const s = getState();
            const clicked = btn.dataset.scheme;
            s.scheme = (s.scheme === clicked && clicked !== 'none') ? 'none' : clicked;
            saveState(s);
            applyState(s);
        });
    });

    // Смена размера
    document.querySelectorAll('.a11y-size-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const s = getState();
            s.size = btn.dataset.size;
            saveState(s);
            applyState(s);
        });
    });

    // Межбуквенный интервал
    const spacingBtn = document.getElementById('a11ySpacing');
    if (spacingBtn) spacingBtn.addEventListener('click', () => {
        const s = getState();
        s.spacing = !s.spacing;
        saveState(s);
        applyState(s);
    });

    // Скрыть изображения
    const imagesBtn = document.getElementById('a11yImages');
    if (imagesBtn) imagesBtn.addEventListener('click', () => {
        const s = getState();
        s.noImages = !s.noImages;
        saveState(s);
        applyState(s);
    });

    // Без анимации
    const motionBtn = document.getElementById('a11yMotion');
    if (motionBtn) motionBtn.addEventListener('click', () => {
        const s = getState();
        s.noMotion = !s.noMotion;
        saveState(s);
        applyState(s);
    });

    // Сброс настроек (режим остаётся включённым)
    const resetBtn = document.getElementById('a11yReset');
    if (resetBtn) resetBtn.addEventListener('click', () => {
        const s = { on: true, scheme: 'none', size: 'md' };
        saveState(s);
        applyState(s);
    });

    // Раскрыть/свернуть панель на телефоне
    const expandBtn = document.getElementById('a11yExpand');
    if (expandBtn) expandBtn.addEventListener('click', () => {
        const open = panel.classList.toggle('a11y-panel--open');
        expandBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        expandBtn.firstElementChild.textContent = open ? 'Свернуть' : 'Настройки';
    });

    // Закрыть
    const closeBtn = document.getElementById('a11yClose');
    if (closeBtn) closeBtn.addEventListener('click', () => {
        const s = getState();
        s.on = false;
        saveState(s);
        applyState(s);
    });

    // При загрузке — восстановить сохранённое
    applyState(getState());
})();
</script>

</html>