<?php

namespace App\Filament\Resources\Uncos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class UncosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Обложка')
                    ->disk('public')
                    ->square(),

                TextColumn::make('title')
                    ->label('Название новости')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('data')
                    ->label('Дата')
                    ->date('d.m.Y')
                    ->icon('heroicon-o-calendar')
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Описание')
                    ->state(fn ($record): string => trim(preg_replace('/\s+/', ' ', strip_tags((string) $record->description))))
                    ->limit(100)
                    ->lineClamp(2)
                    ->wrap()
                    ->tooltip(fn ($record): string => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $record->description))), 250))
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}