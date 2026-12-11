<?php

namespace App\Filament\Resources\HomePageSettings\Pages;

use App\Filament\Resources\HomePageSettings\HomePageSettingResource;
use Filament\Resources\Pages\EditRecord;

class EditHomePageSetting extends EditRecord
{
    protected static string $resource = HomePageSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
