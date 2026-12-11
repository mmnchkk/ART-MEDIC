<?php

namespace App\Filament\Resources\Contacts\Schemas;

use App\Models\Contact;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Основная информация и адрес')
                            ->description('Укажите физический адрес, данные для SMS и график работы')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                TextInput::make('adress')
                                    ->label('Адрес')
                                    ->placeholder('г. Москва, ул. Ленина, д. 10')
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('schedule')
                                    ->label('Расписание')
                                    ->placeholder('Пн-Пт: 9:00 - 20:00, Сб-Вс: 10:00 - 18:00')
                                    ->required(),

                                TextInput::make('sms')
                                    ->label('SMS / Информирование')
                                    ->placeholder('+7 (999) 000-00-00')
                                    ->required(),
                            ])
                            ->columns(2),

                        Section::make('Онлайн-запись')
                            ->description('Внешняя ссылка для всех кнопок «Записаться» на сайте (шапка, подвал, главный экран, страницы врачей)')
                            ->icon('heroicon-o-calendar-days')
                            ->schema([
                                TextInput::make('booking_url')
                                    ->label('Ссылка на онлайн-запись')
                                    ->placeholder(Contact::DEFAULT_BOOKING_URL)
                                    ->url()
                                    ->maxLength(500)
                                    ->nullable()
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Социальные сети и мессенджеры')
                            ->description('Ссылки для кнопок MAX и ВКонтакте в подвале сайта')
                            ->icon('heroicon-o-share')
                            ->schema([
                                TextInput::make('vk_url')
                                    ->label('Ссылка на ВКонтакте (VK)')
                                    ->placeholder('https://vk.com/artmedica')
                                    ->url()
                                    ->maxLength(255)
                                    ->nullable(),

                                TextInput::make('max_url')
                                    ->label('Ссылка на MAX')
                                    ->placeholder('https://max.ru/...')
                                    ->url()
                                    ->maxLength(255)
                                    ->nullable(),
                            ])
                            ->columns(2),

                        Section::make('Карта 2GIS')
                            ->description('API-ключ для отображения карты на странице контактов')
                            ->icon('heroicon-o-map')
                            ->schema([
                                TextInput::make('dgis_api_key')
                                    ->label('API-ключ 2GIS')
                                    ->placeholder('2596746f-69ca-47f4-b661-215d46b31128')
                                    ->maxLength(255)
                                    ->nullable()
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Телефоны')
                            ->description('Список контактных номеров клиники')
                            ->icon('heroicon-o-phone')
                            ->schema([
                                Repeater::make('phones')
                                    ->label('Телефоны')
                                    ->relationship('phones')
                                    ->schema([
                                        TextInput::make('phone')
                                            ->label('Телефон')
                                            ->placeholder('+7 (351) 000-00-00')
                                            ->mask('+7 (999) 999-99-99')
                                            ->regex('/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/')
                                            ->validationMessages([
                                                'regex' => 'Укажите телефон полностью в формате +7 (999) 999-99-99.',
                                            ])
                                            ->required(),

                                        TextInput::make('description')
                                            ->label('Описание / Отдел')
                                            ->placeholder('Регистратура, Горячая линия...')
                                            ->required(),
                                    ])
                                    ->columns(2)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => 
                                        isset($state['phone']) 
                                            ? "{$state['phone']}" . (isset($state['description']) ? " ({$state['description']})" : '') 
                                            : null
                                    )
                                    ->addActionLabel('Добавить телефон')
                                    ->defaultItems(1),
                            ]),

                        Section::make('Электронная почта')
                            ->description('Адреса e-mail для обращений и партнеров')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Repeater::make('mails')
                                    ->label('Почты')
                                    ->relationship('mails')
                                    ->schema([
                                        TextInput::make('mail')
                                            ->label('Почта')
                                            ->placeholder('info@clinic.ru')
                                            ->email()
                                            ->required(),

                                        TextInput::make('description')
                                            ->label('Описание / Отдел')
                                            ->placeholder('Общие вопросы, Бухгалтерия...')
                                            ->required(),
                                    ])
                                    ->columns(2)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => 
                                        isset($state['mail']) 
                                            ? "{$state['mail']}" . (isset($state['description']) ? " ({$state['description']})" : '') 
                                            : null
                                    )
                                    ->addActionLabel('Добавить почту')
                                    ->defaultItems(1),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}