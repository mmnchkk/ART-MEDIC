<?php

namespace App\Filament\Resources\HomePageSettings\Pages;

use App\Filament\Resources\HomePageSettings\HomePageSettingResource;
use App\Models\HomePageSetting;
use Filament\Resources\Pages\ListRecords;

class ListHomePageSettings extends ListRecords
{
    protected static string $resource = HomePageSettingResource::class;

    public function mount(): void
    {
        $record = HomePageSetting::query()->first()
            ?? HomePageSetting::create(HomePageSetting::defaultAttributes());

        $this->redirect(HomePageSettingResource::getUrl('edit', ['record' => $record]));
    }
}
