<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Mahasiswa', '0')
                ->description('Total mahasiswa terdaftar'),

            Stat::make('LKM', '7')
                ->description('Total LKM'),

            Stat::make('Jawaban', '0')
                ->description('Total jawaban mahasiswa'),
        ];
    }
}