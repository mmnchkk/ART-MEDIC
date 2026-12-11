<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Promotions\PromotionResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\Specialists\SpecialistResource;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Панель управления';

    protected static ?string $title = 'ART-MEDIC';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create_service')
                ->label('Добавить услугу')
                ->icon('heroicon-m-plus')
                ->url(ServiceResource::getUrl('create')),

            Action::make('create_specialist')
                ->label('Добавить врача')
                ->icon('heroicon-m-user-plus')
                ->color('gray')
                ->url(SpecialistResource::getUrl('create')),

            Action::make('create_promotion')
                ->label('Добавить акцию')
                ->icon('heroicon-m-tag')
                ->color('gray')
                ->url(PromotionResource::getUrl('create')),

            Action::make('open_site')
                ->label('Открыть сайт')
                ->icon('heroicon-m-arrow-top-right-on-square')
                ->color('gray')
                ->url(url('/'))
                ->openUrlInNewTab(),
        ];
    }
}
