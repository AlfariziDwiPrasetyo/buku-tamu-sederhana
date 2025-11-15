<?php

namespace App\Filament\Resources\AdminResource\Widgets;

use App\Models\Guest;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class GuestAllTimeChart extends ChartWidget
{
    protected static ?string $heading = "All Time";

    protected function getType(): string
    {
        return "bar";
    }

    protected function getData(): array
    {
        $data = Guest::selectRaw("DATE(created_at) as date, COUNT(*) as total")
            ->groupBy("date")
            ->orderBy("date")
            ->get();

        $labels = $data
            ->pluck("date")
            ->map(fn($d) => Carbon::parse($d)->format("d M"))
            ->toArray();
        $values = $data->pluck("total")->toArray();

        return [
            "labels" => $labels,
            "datasets" => [
                [
                    "label" => "Jumlah Tamu",
                    "data" => $values,
                ],
            ],
        ];
    }
}
