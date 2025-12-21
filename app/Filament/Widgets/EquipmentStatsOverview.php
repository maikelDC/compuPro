<?php

namespace App\Filament\Widgets;

use App\Models\Equipment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EquipmentStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Laptops', Equipment::query()->where('type', 'laptop')->count()),
            Stat::make('Desktops', Equipment::query()->where('type', 'desktop')->count()),
            Stat::make('Tablets', Equipment::query()->where('type', 'tablet')->count()),
            Stat::make('Smartphones', Equipment::query()->where('type', 'smartphone')->count()),
            Stat::make('Others', Equipment::query()->where('type', 'other')->count()),
        ];
    }
}
