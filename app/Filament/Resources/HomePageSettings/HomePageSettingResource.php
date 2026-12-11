<?php

namespace App\Filament\Resources\HomePageSettings;

use App\Filament\Resources\HomePageSettings\Pages\CreateHomePageSetting;
use App\Filament\Resources\HomePageSettings\Pages\EditHomePageSetting;
use App\Filament\Resources\HomePageSettings\Pages\ListHomePageSettings;
use App\Filament\Resources\HomePageSettings\Schemas\HomePageSettingForm;
use App\Models\HomePageSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class HomePageSettingResource extends Resource
{
    protected static ?string $model = HomePageSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedComputerDesktop;

    protected static string|UnitEnum|null $navigationGroup = 'Клиника и персонал';

    protected static ?int $navigationSort = 0;

    protected static ?string $navigationLabel = 'Главная страница';

    protected static ?string $modelLabel = 'Главная страница';

    protected static ?string $pluralModelLabel = 'Главная страница';

    public static function form(Schema $schema): Schema
    {
        return HomePageSettingForm::configure($schema);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHomePageSettings::route('/'),
            'create' => CreateHomePageSetting::route('/create'),
            'edit' => EditHomePageSetting::route('/{record}/edit'),
        ];
    }
}
