<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Estado del pedido')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(Order::STATUSES)
                            ->required()
                            ->native(false)
                            ->helperText('Si lo pasas a "Cancelado" se devuelve el stock de sus productos.'),
                    ]),
            ]);
    }
}
