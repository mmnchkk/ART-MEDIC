<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Promotions\PromotionResource;
use App\Models\Promotion;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Carbon;

class ActivePromotionsWidget extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Акции и спецпредложения')
            ->headerActions([
                Action::make('all')
                    ->label('Все акции')
                    ->icon('heroicon-m-arrow-right')
                    ->iconPosition('after')
                    ->color('gray')
                    ->size('sm')
                    ->url(PromotionResource::getUrl()),
            ])
            ->query(
                Promotion::query()
                    ->orderByDesc('date')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Название')
                    ->weight('medium')
                    ->limit(36)
                    ->wrap(),

                TextColumn::make('date')
                    ->label('Действует до')
                    ->color('gray')
                    ->date('d.m.Y'),

                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->state(fn (Promotion $record): string => Carbon::parse($record->date)->endOfDay()->isFuture() ? 'Активна' : 'Завершена')
                    ->color(fn (string $state): string => $state === 'Активна' ? 'success' : 'gray'),
            ])
            ->recordUrl(fn (Promotion $record): string => PromotionResource::getUrl('edit', ['record' => $record]))
            ->emptyStateHeading('Акции не добавлены')
            ->paginated(false);
    }
}
