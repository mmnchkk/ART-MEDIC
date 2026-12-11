<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Contact;
use App\Models\ServiceCategorySectionAll;
use App\Models\ServiceCategorySection;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Support\Arr;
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
            $contactSocials = null;
            $bookingUrl = Contact::DEFAULT_BOOKING_URL;

            try {
                if (Schema::hasTable('service_category_section_alls')) {
                    $headerServices = ServiceCategorySectionAll::with('sections')
                        ->orderBy('id', 'asc')
                        ->get();
                }

                if (Schema::hasTable('contacts')) {
                    $columns = array_values(array_filter(
                        ['vk_url', 'max_url', 'booking_url'],
                        fn (string $column): bool => Schema::hasColumn('contacts', $column)
                    ));
                    if ($columns !== []) {
                        $contactSocials = Contact::query()->select($columns)->first();
                        if (! empty($contactSocials?->booking_url)) {
                            $bookingUrl = $contactSocials->booking_url;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Если БД недоступна или в процессе миграции
                $headerServices = collect();
                $contactSocials = null;
            }

            $view->with([
                'headerServices' => $headerServices,
                'contactSocials' => $contactSocials,
                'bookingUrl' => $bookingUrl,
            ]);
        });

        View::composer(['components.hero', 'specialist_show'], function ($view) {
            $bookingUrl = Contact::DEFAULT_BOOKING_URL;

            try {
                if (Schema::hasTable('contacts') && Schema::hasColumn('contacts', 'booking_url')) {
                    $url = Contact::query()->value('booking_url');
                    if (! empty($url)) {
                        $bookingUrl = $url;
                    }
                }
            } catch (\Throwable $e) {
                // Fallback на ссылку по умолчанию
            }

            $view->with('bookingUrl', $bookingUrl);
        });

        // Автоматическая оптимизация и ресайз для загружаемых в админке изображений
        // + постоянная кнопка корзины, позволяющая удалить зависший или загруженный файл
        FileUpload::configureUsing(function (FileUpload $component): void {
            $component
                ->imageResizeMode('contain')
                ->imageResizeTargetWidth('1920')
                ->imageResizeTargetHeight('1920')
                ->imageResizeUpscale(false)
                ->deletable(true)
                ->hintAction(
                    Action::make('clearMedia')
                        ->label('Удалить')
                        ->tooltip('Очистить медиафайл')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->extraAttributes(['data-clear-file-upload' => 'true'])
                        ->action(function (FileUpload $component): void {
                            foreach (array_keys(Arr::wrap($component->getRawState())) as $fileKey) {
                                $component->removeUploadedFile((string) $fileKey);
                            }

                            $component->rawState([]);
                            $component->callAfterStateUpdated();
                        })
                );
        });

        RichEditor::configureUsing(function (RichEditor $component): void {
            $component
                ->resizableImages()
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsVisibility('public');
        });
    }
}
