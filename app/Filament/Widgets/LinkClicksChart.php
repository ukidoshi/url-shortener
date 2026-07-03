<?php

namespace App\Filament\Widgets;

use App\Models\LinkVisit;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class LinkClicksChart extends ChartWidget
{
    protected static ?string $heading = 'Аналитика переходов по ссылкам';

    protected function getData(): array
    {
        $startDate = Carbon::now()->subDays(30)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // группируем количество строк по календарным датам
        $visits = LinkVisit::query()
            ->select(DB::raw('DATE(visited_at) as date'), DB::raw('count(*) as count'))
            ->whereBetween('visited_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->pluck('count', 'date')
            ->toArray();

        $data = [];
        $labels = [];

        // Циклом проходим по каждому дню периода, чтобы избежать дыр на графике
        for ($date = $startDate->clone(); $date->lte($endDate); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');

            $labels[] = $date->format('d.m'); // Подпись на оси X
            $data[] = $visits[$formattedDate] ?? 0; // клики
        }

        return [
            'datasets' => [
                [
                    'label' => 'Количество кликов',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
