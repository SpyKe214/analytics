<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Analytic;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected ?string $previousStatus = null;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        $this->previousStatus = $this->record->getOriginal('status');
    }

    protected function afterSave(): void
    {
        if ($this->previousStatus !== 'cancelado' && $this->record->status === 'cancelado') {
            foreach ($this->record->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }

            Analytic::track('order_cancelled', null, [
                'order_id' => $this->record->id,
                'total' => $this->record->total,
                'by' => 'admin',
            ]);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }
}
