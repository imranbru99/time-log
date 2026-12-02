<?php

namespace App\Filament\DeskWidgets;

use App\Models\TimeNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Log', (string) TimeNote::query()->count())
                ->description('Timenote records')
                ->color('primary'),
        ];
    }
}
