@push('vite')
    @vite(['resources/css/app.css', 'resources/css/prices.css'])
@endpush

<x-main>
    <x-slot:title>
        Цены на услуги | Арт-Медика
    </x-slot:title>

    <div class="prices-page">
        <div class="prices-container">
            <!-- Хлебные крошки -->
            <nav class="prices-breadcrumbs">
                <a href="/">Арт-Медика</a>
                <svg class="separator" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="current">Цены</span>
            </nav>

            <!-- Шапка страницы -->
            <div class="prices-header">
                <a href="{{ route('prices') }}" class="prices-title">
                    <span>Цены на услуги</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H9M17 7V15"></path>
                    </svg>
                </a>
            </div>

            <!-- Виджет прайса MedFlex -->
            <div class="prices-widget-wrap">
                <div id="medflexPricesWidgetData" data-src="https://booking.medflex.ru/?user=176b72f48c940d2370217d001935a7e4"></div>
                <script defer src="https://booking.medflex.ru/components/prices/prices_widget.js" charset="utf-8"></script>
            </div>
        </div>
    </div>
</x-main>
