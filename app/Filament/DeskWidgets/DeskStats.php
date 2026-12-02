<?php

namespace App\Filament\DeskWidgets;

use App\Models\BudgetLine;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Budget', (string) BudgetLine::query()->count())
                ->description('Stewardbox')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Christianity')
                ->color('success'),
        ];
    }
}
