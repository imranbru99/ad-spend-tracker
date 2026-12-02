<?php

namespace App\Filament\DeskWidgets;

use App\Models\AdSpend;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Ads', (string) AdSpend::query()->count())
                ->description('Adspend records')
                ->color('primary'),
        ];
    }
}
