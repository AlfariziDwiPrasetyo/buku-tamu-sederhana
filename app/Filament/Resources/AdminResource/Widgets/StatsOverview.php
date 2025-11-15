<?php

namespace App\Filament\Resources\AdminResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use App\Models\Guest;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $total = Guest::count();
        $today = Guest::whereDate("created_at", Carbon::today())->count();
        $month = Guest::whereMonth("created_at", Carbon::now()->month)->count();
        return [
            Stat::make("Total Tamu", $total),
            Stat::make("Tamu Hari Ini", $today),
            Stat::make("Tamu Bulan Ini", $month),
        ];
    }
}
