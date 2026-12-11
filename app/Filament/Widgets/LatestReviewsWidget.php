<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Reviews\ReviewResource;
use App\Models\Review;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestReviewsWidget extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Последние отзывы пациентов')
            ->headerActions([
                Action::make('all')
                    ->label('Все отзывы')
                    ->icon('heroicon-m-arrow-right')
                    ->iconPosition('after')
                    ->color('gray')
                    ->size('sm')
                    ->url(ReviewResource::getUrl()),
            ])
            ->query(
                Review::query()
                    ->latest('date')
                    ->latest('id')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('full_name')
                    ->label('Пациент')
                    ->weight('medium')
                    ->state(fn (Review $record): string => trim("{$record->last_name} {$record->first_name}")),

                TextColumn::make('rating')
                    ->label('Оценка')
                    ->badge()
                    ->icon('heroicon-m-star')
                    ->color(fn (int $state): string => match (true) {
                        $state >= 4 => 'success',
                        $state === 3 => 'warning',
                        default => 'danger',
                    }),

                TextColumn::make('date')
                    ->label('Дата')
                    ->color('gray')
                    ->date('d.m.Y'),
            ])
            ->recordUrl(fn (Review $record): string => ReviewResource::getUrl('edit', ['record' => $record]))
            ->emptyStateHeading('Отзывов пока нет')
            ->paginated(false);
    }
}
