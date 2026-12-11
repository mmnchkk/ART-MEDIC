<?php

namespace App\Filament\Resources\HomePageSettings\Pages;

use App\Filament\Resources\HomePageSettings\HomePageSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHomePageSetting extends CreateRecord
{
    protected static string $resource = HomePageSettingResource::class;
}
