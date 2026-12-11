<?php

namespace App\Filament\Resources\HomePageSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HomePageSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Главный экран (Hero)')
                            ->description('Заголовок, подзаголовок, фоновое изображение и карточки статистики на главной странице')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                TextInput::make('hero_title')
                                    ->label('Заголовок главного экрана')
                                    ->placeholder('Ваше здоровье — наша забота')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Textarea::make('hero_subtitle')
                                    ->label('Подзаголовок главного экрана')
                                    ->placeholder('Медико-косметологический центр с современным оборудованием и опытными специалистами')
                                    ->rows(2)
                                    ->maxLength(500)
                                    ->nullable()
                                    ->columnSpanFull(),

                                FileUpload::make('hero_image')
                                    ->label('Фоновое изображение')
                                    ->image()
                                    ->disk('public')
                                    ->directory('clinics')
                                    ->nullable()
                                    ->columnSpanFull(),

                                Repeater::make('hero_stats')
                                    ->label('Карточки статистики на главном экране')
                                    ->schema([
                                        TextInput::make('value')
                                            ->label('Большое значение')
                                            ->placeholder('42+')
                                            ->required()
                                            ->maxLength(50),

                                        TextInput::make('label')
                                            ->label('Подпись на карточке')
                                            ->placeholder('обучений в год проходят специалисты центра')
                                            ->required()
                                            ->maxLength(255),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(3)
                                    ->maxItems(6)
                                    ->reorderable()
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => isset($state['value'])
                                        ? ($state['value'] . (! empty($state['label']) ? ' — ' . $state['label'] : ''))
                                        : null)
                                    ->addActionLabel('Добавить карточку')
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Видео на главной странице («Наша работа»)')
                            ->description('Загрузите MP4/WebM-файл или укажите ссылку на YouTube, VK Видео или RuTube')
                            ->icon('heroicon-o-video-camera')
                            ->schema([
                                Textarea::make('work_intro')
                                    ->label('Текст описания блока «Наша работа»')
                                    ->rows(3)
                                    ->maxLength(1000)
                                    ->nullable()
                                    ->columnSpanFull(),

                                FileUpload::make('work_video_file')
                                    ->label('Загрузить видеофайл (MP4 / WebM)')
                                    ->disk('public')
                                    ->directory('videos')
                                    ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                                    ->maxSize(102400)
                                    ->automaticallyResizeImagesMode(null)
                                    ->automaticallyResizeImagesToWidth(null)
                                    ->automaticallyResizeImagesToHeight(null)
                                    ->helperText('Если загружен видеофайл, на главной странице будет воспроизводиться он. Чтобы использовать внешнюю ссылку ниже, удалите загруженный файл.')
                                    ->nullable()
                                    ->columnSpanFull(),

                                TextInput::make('work_video_url')
                                    ->label('Ссылка на видео (YouTube, VK Видео, RuTube)')
                                    ->placeholder('https://www.youtube.com/watch?v=... или https://vkvideo.ru/video-... или https://rutube.ru/video/...')
                                    ->maxLength(500)
                                    ->helperText('Можно вставить обычную ссылку на ролик YouTube, VK или RuTube (либо ссылку из кода вставки iframe). Используется, когда видеофайл выше не загружен.')
                                    ->nullable()
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
