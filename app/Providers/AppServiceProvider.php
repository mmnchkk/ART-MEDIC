<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\ServiceCategorySectionAll;
use App\Models\ServiceCategorySection;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use App\Services\ImageOptimizerService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.main', function ($view) {
            $headerServices = collect();

            try {
                if (Schema::hasTable('service_category_section_alls')) {
                    $headerServices = ServiceCategorySectionAll::with('sections')
                        ->orderBy('id', 'asc')
                        ->get();
                }
            } catch (\Throwable $e) {
                // Если БД недоступна или в процессе миграции
                $headerServices = collect();
            }

            $view->with('headerServices', $headerServices);
        });

        // Автоматическая оптимизация и ресайз для загружаемых в админке изображений
        FileUpload::configureUsing(function (FileUpload $component): void {
            $component
                ->imageResizeMode('contain')
                ->imageResizeTargetWidth('1920')
                ->imageResizeTargetHeight('1920')
                ->imageResizeUpscale(false);
        });

        RichEditor::configureUsing(function (RichEditor $component): void {
            $component
                ->fileAttachmentsVisibility('public');
        });
    }
}
