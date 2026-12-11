<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('hero_stats')->nullable();
            $table->text('work_intro')->nullable();
            $table->string('work_video_file')->nullable();
            $table->string('work_video_url', 500)->nullable();
            $table->timestamps();
        });

        if (DB::table('home_page_settings')->count() === 0) {
            $clinicImage = 'clinics/hero_doctors.jpg';
            if (Schema::hasTable('clinics')) {
                $clinic = DB::table('clinics')->first();
                if ($clinic && ! empty($clinic->image)) {
                    $clinicImage = $clinic->image;
                }
            }

            DB::table('home_page_settings')->insert([
                'hero_title' => 'Ваше здоровье — наша забота',
                'hero_subtitle' => 'Медико-косметологический центр с современным оборудованием и опытными специалистами',
                'hero_image' => $clinicImage,
                'hero_stats' => json_encode([
                    ['value' => '42+', 'label' => 'обучений в год проходят специалисты центра'],
                    ['value' => '18', 'label' => 'проектов уже реализовано в нашей клинике'],
                    ['value' => '99%', 'label' => 'положительных отзывов'],
                ], JSON_UNESCAPED_UNICODE),
                'work_intro' => 'Наша работа начинается с глубокой диагностики и детального планирования, а современное оборудование и сертифицированные материалы гарантируют безопасность на каждом этапе.',
                'work_video_file' => null,
                'work_video_url' => 'https://www.youtube.com/watch?v=5Ar6QBhadg4',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_settings');
    }
};
