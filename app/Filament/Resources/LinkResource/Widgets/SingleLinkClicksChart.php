<?php

namespace App\Filament\Resources\LinkResource\Widgets;

use App\Models\LinkVisit;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SingleLinkClicksChart extends ChartWidget
{
    protected static ?string $heading = 'Динамика переходов по этой ссылке';

    public ?Model $record = null;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        if (! $this->record) {
            return [];
        }

        $startDate = Carbon::now()->subDays(30)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // Выбираем переходы из базы, фильтруя строго по id текущей ссылки
        $visits = LinkVisit::query()
            ->select(DB::raw('DATE(visited_at) as date'), DB::raw('count(*) as count'))
            ->where('link_id', $this->record->id)
            ->whereBetween('visited_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->pluck('count', 'date')
            ->toArray();

        $data = [];
        $labels = [];

        for ($date = $startDate->clone(); $date->lte($endDate); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $labels[] = $date->format('d.m');
            $data[] = $visits[$formattedDate] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Клики',
                    'data' => $data,
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
