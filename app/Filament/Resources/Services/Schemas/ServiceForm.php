<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    
                    // Основная информация
                    Section::make('Основная информация')
                        ->schema([
                            Select::make('category_id')
                                ->relationship('category', 'name')
                                ->required()
                                ->searchable()
                                ->preload()
                                ->label('Категория услуги')
                                ->columnSpanFull(),

                            TextInput::make('name')
                                ->label('Название услуги')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (string $operation, ?string $state, Set $set, Get $get, ?Model $record) {
                                    if ($operation === 'create') {
                                        $set('slug', Str::slug((string) $state));
                                        return;
                                    }
                                    $currentSlug = $get('slug');
                                    $oldName = $record?->name;
                                    if (blank($currentSlug) || $currentSlug === Str::slug((string) $oldName)) {
                                        $set('slug', Str::slug((string) $state));
                                    }
                                })
                                ->columnSpanFull(),

                            TextInput::make('slug')
                                ->label('Slug (URL)')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->columnSpanFull(),

                            RichEditor::make('description')
                                ->label('Описание услуги')
                                ->required()
                                ->resizableImages()
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('services')
                                ->helperText('Совет: кликните на изображение, чтобы изменить его размер за угловые маркеры или удалить клавишей Backspace/Delete.')
                                ->columnSpanFull(),

                            TextInput::make('keywords')
                                ->label('Ключевые слова (SEO)')
                                ->maxLength(255)
                                ->nullable()
                                ->columnSpanFull(),

                            RichEditor::make('preparation')
                                ->label('Подготовка к процедуре')
                                ->resizableImages()
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('services')
                                ->columnSpanFull(),

                            RichEditor::make('method')
                                ->label('Способ проведения')
                                ->resizableImages()
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('services')
                                ->columnSpanFull(),
                        ]),

                    // Проблемы
                    Section::make('Проблемы, которые решает услуга')
                        ->schema([
                            Repeater::make('problems')
                                ->label('Проблемы')
                                ->relationship('problems')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Название проблемы')
                                        ->required(),
                                ])
                                ->addActionLabel('Добавить проблему')
                                ->columnSpanFull()
                        ]),

                    // Виды услуги
                    Section::make('Виды услуги')
                        ->schema([
                            Repeater::make('types')
                                ->label('Виды')
                                ->relationship('types')
                                ->schema([
                                    TextInput::make('description')
                                        ->label('Описание типа')
                                        ->required(),
                                    FileUpload::make('image')
                                        ->label('Изображение')
                                        ->disk('public')
                                        ->directory('services/types'),
                                ])->columns(2)
                                ->addActionLabel('Добавить вид услуги')
                                ->columnSpanFull()
                        ]),

                    // Результаты До/После
                    Section::make('Результаты (До / После)')
                        ->schema([
                            Repeater::make('results')
                                ->label('Результаты')
                                ->relationship('results')
                                ->schema([
                                    FileUpload::make('image')
                                        ->label('Фото результата')                                    
                                        ->disk('public')
                                        ->directory('services/results')
                                        ->required(),
                                ])
                                ->addActionLabel('Добавить результат')
                                ->columnSpanFull()
                        ]),

                    // Цены и номенклатура (Прайс)
                    Section::make('Прайс и номенклатура')
                        ->schema([
                            Repeater::make('prices')
                                ->label('Цены услуг')
                                ->relationship('prices')
                                ->schema([
                                    TextInput::make('code')
                                        ->label('Код Номенклатуры мед. услуг')
                                        ->required(),

                                    TextInput::make('code_mis')
                                        ->label('Код МИС')
                                        ->required(),

                                    TextInput::make('name')
                                        ->label('Наименование по прайсу')
                                        ->required()
                                        ->columnSpanFull(),

                                    TextInput::make('duration')
                                        ->label('Продолжительность (мин)')
                                        ->required(),

                                    // Единая цена (если категории не нужны)
                                    TextInput::make('price')
                                        ->label('Единая цена (руб)')
                                        ->numeric()
                                        ->nullable(),

                                    // Пустой блок для выравнивания сетки, если нужно, либо идем дальше с категориями
                                    TextInput::make('price_category_1')
                                        ->label('Цена I кат. (руб)')
                                        ->numeric()
                                        ->nullable(),

                                    TextInput::make('price_category_2')
                                        ->label('Цена II кат. (руб)')
                                        ->numeric()
                                        ->nullable(),

                                    TextInput::make('price_category_3')
                                        ->label('Цена III кат. (руб)')
                                        ->numeric()
                                        ->nullable(),
                                ])->columns(2)
                                ->addActionLabel('Добавить позицию прайса')
                                ->columnSpanFull()
                        ]),

                    // Врачи
                    Section::make('Специалисты')
                        ->schema([
                            Select::make('specialists')
                                ->relationship('specialists', 'lastname')
                                ->multiple()
                                ->preload()
                                ->searchable()
                                ->label('Врачи, выполняющие услугу')
                                ->columnSpanFull(),
                        ]),

                ])->columnSpanFull(),
            ]);
    }
}
