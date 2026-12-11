<?php

namespace App\Filament\Resources\ExceptionLogs\Tables;

use App\Models\ExceptionLog;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExceptionLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                TextColumn::make('exception')
                    ->label('Excepción')
                    ->badge()
                    ->color('danger')
                    ->formatStateUsing(fn (string $state) => class_basename($state))
                    ->tooltip(fn (ExceptionLog $record) => $record->exception),
                TextColumn::make('message')
                    ->label('Mensaje')
                    ->limit(70)
                    ->searchable()
                    ->wrap(),
                TextColumn::make('location')
                    ->label('Origen')
                    ->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : null)
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Invitado')
                    ->toggleable(),
                TextColumn::make('url')
                    ->label('URL')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('exception')
                    ->label('Tipo')
                    ->options(fn () => ExceptionLog::query()
                        ->distinct()
                        ->pluck('exception', 'exception')
                        ->mapWithKeys(fn ($class) => [$class => class_basename($class)])
                        ->all()),
                Filter::make('last_24h')
                    ->label('Últimas 24 horas')
                    ->query(fn (Builder $query) => $query->where('created_at', '>=', now()->subDay())),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
