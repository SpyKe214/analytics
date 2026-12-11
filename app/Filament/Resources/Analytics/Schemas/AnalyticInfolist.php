<?php

namespace App\Filament\Resources\Analytics\Schemas;

use App\Models\Analytic;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnalyticInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Evento')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('key')
                            ->label('Tipo')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => Analytic::label($state)),
                        TextEntry::make('user.name')
                            ->label('Usuario')
                            ->placeholder('Invitado'),
                        TextEntry::make('product.name')
                            ->label('Producto')
                            ->placeholder('—'),
                        TextEntry::make('created_at')
                            ->label('Fecha')
                            ->dateTime('d/m/Y H:i:s'),
                        TextEntry::make('ip')
                            ->label('IP')
                            ->placeholder('—'),
                        TextEntry::make('url')
                            ->label('URL')
                            ->placeholder('—'),
                    ]),
                Section::make('Datos del evento')
                    ->columnSpanFull()
                    ->schema([
                        KeyValueEntry::make('metadata')
                            ->hiddenLabel()
                            ->keyLabel('Campo')
                            ->valueLabel('Valor')
                            ->state(fn (Analytic $record) => collect($record->metadata ?? [])
                                ->map(fn ($value) => is_scalar($value) || $value === null ? (string) $value : json_encode($value))
                                ->all())
                            ->placeholder('Sin datos adicionales'),
                    ]),
            ]);
    }
}
