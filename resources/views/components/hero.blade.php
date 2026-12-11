@props(['clinic' => null, 'homeSettings' => null])

@php
    if (!isset($clinic)) {
        try {
            $clinic = \App\Models\Clinic::first();
        } catch (\Throwable $e) {
            $clinic = null;
        }
    }

    if (!isset($homeSettings)) {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('home_page_settings')) {
                $homeSettings = \App\Models\HomePageSetting::first();
            }
        } catch (\Throwable $e) {
            $homeSettings = null;
        }
    }

    $heroTitle = !empty($homeSettings?->hero_title)
        ? $homeSettings->hero_title
        : 'Ваше здоровье — наша забота';

    $heroSubtitle = $homeSettings
        ? $homeSettings->hero_subtitle
        : 'Медико-косметологический центр с современным оборудованием и опытными специалистами';

    $bgPath = !empty($homeSettings?->hero_image) ? $homeSettings->hero_image : $clinic?->image;
    $heroBg = !empty($bgPath) ? asset('storage/' . $bgPath) : '/img/hero-bg.jpg';

    $heroStats = [];
    if ($homeSettings && is_array($homeSettings->hero_stats) && count($homeSettings->hero_stats) > 0) {
        foreach ($homeSettings->hero_stats as $item) {
            if (!empty($item['value']) || !empty($item['label'])) {
                $heroStats[] = [
                    'value' => $item['value'] ?? '',
                    'label' => $item['label'] ?? '',
                ];
            }
        }
    } else {
        if (!empty($clinic?->count_study)) {
            $heroStats[] = ['value' => $clinic->count_study . '+', 'label' => 'обучений в год проходят специалисты центра'];
        }
        if (!empty($clinic?->count_projects)) {
            $heroStats[] = ['value' => (string) $clinic->count_projects, 'label' => 'проектов уже реализовано в нашей клинике'];
        }
        if (!empty($clinic?->count_reviews)) {
            $heroStats[] = ['value' => $clinic->count_reviews . '%', 'label' => 'положительных отзывов'];
        }
    }
@endphp

<section class="hero-section" style="background-image: url('{{ $heroBg }}');">
    <div class="hero-overlay"></div>
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-title">{{ $heroTitle }}</h1>
            @if(!empty($heroSubtitle))
                <p class="hero-subtitle">{{ $heroSubtitle }}</p>
            @endif
        </div>

        @if(count($heroStats) > 0)
            <div class="hero-stats-grid">
                @foreach($heroStats as $stat)
                    <div class="hero-stat-card">
                        <div class="hero-stat-value">{{ $stat['value'] }}</div>
                        <div class="hero-stat-label">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <a href="{{ $bookingUrl ?? \App\Models\Contact::DEFAULT_BOOKING_URL }}" target="_blank" rel="noopener noreferrer" class="hero-phone-cta" aria-label="Связаться с клиникой">
            <svg viewBox="0 0 24 24">
                <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
            </svg>
        </a>
    </div>
</section>
