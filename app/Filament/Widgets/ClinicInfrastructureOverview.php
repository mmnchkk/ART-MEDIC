<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Clinics\ClinicResource;
use App\Filament\Resources\Contacts\ContactResource;
use App\Filament\Resources\DocumentTypes\DocumentTypeResource;
use App\Models\Clinic;
use App\Models\Contact;
use App\Models\Document;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ClinicInfrastructureOverview extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 2;

    protected int | array | null $columns = 3;

    protected ?string $heading = 'Состояние разделов и интеграций';

    protected function getStats(): array
    {
        $hasClinic = Clinic::query()->exists();
        $contact = Contact::query()->first();
        $hasDgis = ! empty($contact?->dgis_api_key);

        return [
            Stat::make('Профиль клиники', $hasClinic ? 'Заполнено' : 'Не заполнено')
                ->url(ClinicResource::getUrl()),

            Stat::make('Контакты и карта 2GIS', $hasDgis ? '2GIS подключена' : 'Нет ключа 2GIS')
                ->url(ContactResource::getUrl()),

            Stat::make('Документы', (string) Document::count())
                ->url(DocumentTypeResource::getUrl()),
        ];
    }
}
