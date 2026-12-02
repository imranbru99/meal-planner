<?php

namespace App\Filament\DeskWidgets;

use App\Models\MealPlan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Meals', (string) MealPlan::query()->count())
                ->description('Plateplan records')
                ->color('primary'),
        ];
    }
}
