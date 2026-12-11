<?php

namespace App\Filament\Resources\ExceptionLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ExceptionLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Excepción')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('exception')
                            ->label('Clase')
                            ->badge()
                            ->color('danger'),
                        TextEntry::make('created_at')
                            ->label('Fecha')
                            ->dateTime('d/m/Y H:i:s'),
                        TextEntry::make('message')
                            ->label('Mensaje')
                            ->columnSpanFull(),
                        TextEntry::make('location')
                            ->label('Origen')
                            ->placeholder('—'),
                        TextEntry::make('file')
                            ->label('Archivo')
                            ->formatStateUsing(fn ($state, $record) => $state . ':' . $record->line)
                            ->placeholder('—'),
                    ]),
                Section::make('Petición')
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('method')
                            ->label('Método')
                            ->badge()
                            ->placeholder('—'),
                        TextEntry::make('url')
                            ->label('URL')
                            ->columnSpan(2)
                            ->placeholder('—'),
                        TextEntry::make('user.name')
                            ->label('Usuario')
                            ->placeholder('Invitado'),
                        TextEntry::make('ip')
                            ->label('IP')
                            ->placeholder('—'),
                    ]),
                Section::make('Traza')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        TextEntry::make('trace')
                            ->hiddenLabel()
                            ->formatStateUsing(fn (?string $state) => new HtmlString(
                                '<pre style="white-space: pre-wrap; font-size: 12px; margin: 0;">' . e($state) . '</pre>'
                            ))
                            ->placeholder('Sin traza'),
                    ]),
            ]);
    }
}
