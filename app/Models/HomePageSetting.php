<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSetting extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'hero_stats',
        'work_intro',
        'work_video_file',
        'work_video_url',
    ];

    protected $casts = [
        'hero_stats' => 'array',
    ];

    /**
     * Default homepage settings used by seeders and singleton initialization.
     */
    public static function defaultAttributes(): array
    {
        return [
            'hero_title' => 'Ваше здоровье — наша забота',
            'hero_subtitle' => 'Медико-косметологический центр с современным оборудованием и опытными специалистами',
            'hero_image' => 'clinics/hero_doctors.jpg',
            'hero_stats' => [
                ['value' => '42+', 'label' => 'обучений в год проходят специалисты центра'],
                ['value' => '18', 'label' => 'проектов уже реализовано в нашей клинике'],
                ['value' => '99%', 'label' => 'положительных отзывов'],
            ],
            'work_intro' => 'Наша работа начинается с глубокой диагностики и детального планирования, а современное оборудование и сертифицированные материалы гарантируют безопасность на каждом этапе.',
            'work_video_file' => null,
            'work_video_url' => 'https://www.youtube.com/watch?v=5Ar6QBhadg4',
        ];
    }

    /**
     * Resolve uploaded video file or external video URL (YouTube, VK, RuTube, MP4) into player configuration.
     *
     * @return array{type: 'video'|'iframe', src: string}
     */
    public static function resolveVideo(?string $videoFile, ?string $videoUrl): array
    {
        if (! empty($videoFile)) {
            return [
                'type' => 'video',
                'src' => asset('storage/' . ltrim($videoFile, '/')),
            ];
        }

        if (! empty($videoUrl)) {
            $url = html_entity_decode(trim($videoUrl), ENT_QUOTES);

            if (str_contains($url, '<iframe') && preg_match('/src=["\']([^"\']+)["\']/i', $url, $m)) {
                $url = html_entity_decode($m[1], ENT_QUOTES);
            }

            if (preg_match('/\.(mp4|webm|mov|m4v)(\?.*)?$/i', $url)) {
                return [
                    'type' => 'video',
                    'src' => $url,
                ];
            }

            if (
                preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?.*?v=|embed/|shorts/|live/)|youtu\.be/)([a-zA-Z0-9_-]{11})~i', $url, $m)
                || preg_match('/^[a-zA-Z0-9_-]{11}$/', $url, $m)
            ) {
                $id = $m[1] ?? $m[0];

                return [
                    'type' => 'iframe',
                    'src' => "https://www.youtube-nocookie.com/embed/{$id}?rel=0&modestbranding=1",
                ];
            }

            if (preg_match('~rutube\.ru/(?:play/embed/|video/(?:private/)?|shorts/)([a-zA-Z0-9_-]+)~i', $url, $m)) {
                parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
                $privateParam = ! empty($q['p']) ? '?p=' . urlencode((string) $q['p']) : '';

                return [
                    'type' => 'iframe',
                    'src' => "https://rutube.ru/play/embed/{$m[1]}{$privateParam}",
                ];
            }

            if (str_contains($url, 'video_ext.php')) {
                $normalized = preg_replace(
                    '~^https?://(?:(?:m\.)?vk\.com|(?:m\.)?vk\.ru|vkvideo\.ru)/video_ext\.php~i',
                    'https://vkvideo.ru/video_ext.php',
                    $url
                );

                return [
                    'type' => 'iframe',
                    'src' => $normalized ?: $url,
                ];
            }

            if (preg_match('~(?:vk\.com|vk\.ru|vkvideo\.ru)/(?:.*?(?:z=))?(?:video|clip)(-?\d+)_(\d+)~i', $url, $m)) {
                parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
                $hashParam = ! empty($q['hash']) ? '&hash=' . urlencode((string) $q['hash']) : '';

                return [
                    'type' => 'iframe',
                    'src' => "https://vkvideo.ru/video_ext.php?oid={$m[1]}&id={$m[2]}&hd=2{$hashParam}",
                ];
            }

            return [
                'type' => 'iframe',
                'src' => $url,
            ];
        }

        return [
            'type' => 'iframe',
            'src' => 'https://www.youtube-nocookie.com/embed/5Ar6QBhadg4?rel=0&modestbranding=1',
        ];
    }
}
