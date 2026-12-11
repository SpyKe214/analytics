<?php

namespace App\Filament\Resources\ExceptionLogs;

use App\Filament\Resources\ExceptionLogs\Pages\ListExceptionLogs;
use App\Filament\Resources\ExceptionLogs\Pages\ViewExceptionLog;
use App\Filament\Resources\ExceptionLogs\Schemas\ExceptionLogInfolist;
use App\Filament\Resources\ExceptionLogs\Tables\ExceptionLogsTable;
use App\Models\ExceptionLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ExceptionLogResource extends Resource
{
    protected static ?string $model = ExceptionLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static string|UnitEnum|null $navigationGroup = 'Analítica';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Excepciones';

    protected static ?string $modelLabel = 'excepción';

    protected static ?string $pluralModelLabel = 'excepciones';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $recent = ExceptionLog::where('created_at', '>=', now()->subDay())->count();

        return $recent > 0 ? (string) $recent : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Excepciones en las últimas 24 h';
    }

    public static function infolist(Schema $schema): Schema
    {
        return ExceptionLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExceptionLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExceptionLogs::route('/'),
            'view' => ViewExceptionLog::route('/{record}'),
        ];
    }
}
