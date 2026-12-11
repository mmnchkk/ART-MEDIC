<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Promotions\PromotionResource;
use App\Filament\Resources\Reviews\ReviewResource;
use App\Filament\Resources\ServiceCategories\ServiceCategoryResource;
use App\Filament\Resources\Specialists\SpecialistResource;
use App\Models\Project;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\ServiceCategory;
use App\Models\Specialist;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ClinicStatsOverview extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 1;

    protected int | array | null $columns = [
        'md' => 3,
        'xl' => 5,
    ];

    protected function getStats(): array
    {
        return [
            Stat::make('Категории услуг', (string) ServiceCategory::count())
                ->url(ServiceCategoryResource::getUrl()),

            Stat::make('Специалисты', (string) Specialist::count())
                ->url(SpecialistResource::getUrl()),

            Stat::make('Акции', (string) Promotion::count())
                ->url(PromotionResource::getUrl()),

            Stat::make('Проекты', (string) Project::count())
                ->url(ProjectResource::getUrl()),

            Stat::make('Отзывы пациентов', (string) Review::count())
                ->url(ReviewResource::getUrl()),
        ];
    }
}
