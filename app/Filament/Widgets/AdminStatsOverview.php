<?php

namespace App\Filament\Widgets;

use App\Models\Submission;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        $totalLkm = 7;

        $totalJawaban = Submission::count();

        return [
            Stat::make('Mahasiswa', $totalMahasiswa)
                ->description('Total mahasiswa terdaftar'),

            Stat::make('LKM', $totalLkm)
                ->description('Total LKM'),

            Stat::make('Jawaban', $totalJawaban)
                ->description('Total jawaban mahasiswa'),
        ];
    }
}