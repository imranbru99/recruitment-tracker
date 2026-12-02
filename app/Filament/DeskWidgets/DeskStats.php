<?php

namespace App\Filament\DeskWidgets;

use App\Models\Candidate;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Hiring', (string) Candidate::query()->count())
                ->description('Hirelog records')
                ->color('primary'),
        ];
    }
}
