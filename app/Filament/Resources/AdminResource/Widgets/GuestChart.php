<?php

namespace App\Filament\Resources\AdminResource\Widgets;

use App\Models\Guest;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class GuestChart extends ChartWidget
{
    protected static ?string $heading = "Tamu 1 Bulan Terakhir";

    protected function getType(): string
    {
        return "line";
    }

    protected function getData(): array
    {
        $startOfMonth = Carbon::now()->startOfMonth(); // awal bulan
        $endOfMonth = Carbon::now()->endOfMonth(); // akhir bulan

        $data = Guest::selectRaw("DATE(created_at) as date, COUNT(*) as total")
            ->whereBetween("created_at", [$startOfMonth, $endOfMonth])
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
