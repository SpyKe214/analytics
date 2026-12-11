<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ExceptionLogs\ExceptionLogResource;
use App\Models\ExceptionLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestExceptions extends TableWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Últimas excepciones')
            ->query(fn () => ExceptionLog::query()->latest()->limit(5))
            ->paginated(false)
            ->emptyStateHeading('No hay excepciones registradas')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Cuándo')
                    ->since(),
                TextColumn::make('exception')
                    ->label('Excepción')
                    ->badge()
                    ->color('danger')
                    ->formatStateUsing(fn (string $state) => class_basename($state)),
                TextColumn::make('message')
                    ->label('Mensaje')
                    ->limit(80),
                TextColumn::make('location')
                    ->label('Origen')
                    ->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : null)
                    ->placeholder('—'),
            ])
            ->recordUrl(fn (ExceptionLog $record) => ExceptionLogResource::getUrl('view', ['record' => $record]));
    }
}
