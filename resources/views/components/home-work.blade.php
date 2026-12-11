@props([
    'youtubeId' => '5Ar6QBhadg4',
    'homeSettings' => null,
])

@php
    if (!isset($homeSettings)) {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('home_page_settings')) {
                $homeSettings = \App\Models\HomePageSetting::first();
            }
        } catch (\Throwable $e) {
            $homeSettings = null;
        }
    }

    $workIntro = !empty($homeSettings?->work_intro)
        ? $homeSettings->work_intro
        : 'Наша работа начинается с глубокой диагностики и детального планирования, а современное оборудование и сертифицированные материалы гарантируют безопасность на каждом этапе.';

    $video = \App\Models\HomePageSetting::resolveVideo(
        $homeSettings?->work_video_file,
        !empty($homeSettings?->work_video_url) ? $homeSettings->work_video_url : $youtubeId
    );
@endphp

<section class="home-work-section" id="homeWorkSection">
    <div class="home-work-container">
        <!-- Шапка блока: Наша работа -->
        <div class="home-work-header">
            <div class="home-work-title">
                <span>Наша работа</span>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H9M17 7V15"></path>
                </svg>
            </div>

            <div class="home-work-intro">
                {{ $workIntro }}
            </div>
        </div>

        <!-- Видео-плеер блока: загруженный файл (MP4/WebM) или YouTube / VK / RuTube -->
        <div class="home-work-video-wrapper">
            @if($video['type'] === 'video')
                <video class="home-work-video" controls playsinline preload="metadata">
                    <source src="{{ $video['src'] }}">
                </video>
            @else
                @if(str_contains($video['src'], 'video_ext.php'))
                    <script>
                        if (window.location.hostname === '127.0.0.1') {
                            window.location.replace(window.location.href.replace('//127.0.0.1', '//localhost'));
                        }
                    </script>
                @endif
                <iframe
                    class="home-work-video"
                    src="{{ $video['src'] }}"
                    title="Наша работа"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share; fullscreen"
                    allowfullscreen>
                </iframe>
            @endif
        </div>
    </div>
</section>
