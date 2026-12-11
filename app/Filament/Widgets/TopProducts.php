<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopProducts extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Productos más vistos')
            ->query(fn () => Product::query()
                ->with('category')
                ->withCount([
                    'analytics as views_count' => fn (Builder $q) => $q->where('key', 'product_viewed'),
                    'analytics as carts_count' => fn (Builder $q) => $q->where('key', 'added_to_cart'),
                ])
                ->withSum([
                    'orderItems as sold' => fn (Builder $q) => $q->whereHas('order', fn (Builder $o) => $o->where('status', '!=', 'cancelado')),
                ], 'quantity'))
            ->defaultSort('views_count', 'desc')
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('name')
                    ->label('Producto'),
                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->badge(),
                TextColumn::make('views_count')
                    ->label('Vistas')
                    ->sortable(),
                TextColumn::make('carts_count')
                    ->label('Al carrito')
                    ->sortable(),
                TextColumn::make('sold')
                    ->label('Unidades vendidas')
                    ->default(0)
                    ->sortable(),
                TextColumn::make('conversion')
                    ->label('Conversión')
                    ->state(fn (Product $record) => $record->views_count > 0
                        ? round(((int) $record->sold) / $record->views_count * 100, 1) . ' %'
                        : '—'),
            ])
            ->recordUrl(fn (Product $record) => ProductResource::getUrl('edit', ['record' => $record]));
    }
}
