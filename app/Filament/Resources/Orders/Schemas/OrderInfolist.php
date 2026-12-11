<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pedido')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('id')
                            ->label('Nº pedido')
                            ->prefix('#'),
                        TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => Order::STATUSES[$state] ?? $state)
                            ->color(fn (string $state) => OrderStatusColor::for($state)),
                        TextEntry::make('total')
                            ->label('Total')
                            ->money('EUR'),
                        TextEntry::make('user.name')
                            ->label('Cliente'),
                        TextEntry::make('user.email')
                            ->label('Email'),
                        TextEntry::make('created_at')
                            ->label('Fecha')
                            ->dateTime('d/m/Y H:i'),
                    ]),
                Section::make('Productos')
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('items')
                            ->hiddenLabel()
                            ->columns(4)
                            ->schema([
                                TextEntry::make('product.name')
                                    ->label('Producto')
                                    ->placeholder('Producto eliminado'),
                                TextEntry::make('quantity')
                                    ->label('Cantidad'),
                                TextEntry::make('price')
                                    ->label('Precio unidad')
                                    ->money('EUR'),
                                TextEntry::make('subtotal')
                                    ->label('Subtotal')
                                    ->state(fn ($record) => $record->price * $record->quantity)
                                    ->money('EUR'),
                            ]),
                    ]),
            ]);
    }
}
