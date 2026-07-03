<?php

namespace App\Filament\Widgets;

use App\Models\Link;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LinksStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalLinks = Link::query()
            ->where('user_id', auth()->id())
            ->count();

        return [
            Stat::make('Всего укорочено ссылок', $totalLinks)
                ->descriptionIcon('heroicon-m-link')
                ->color('primary'),
        ];
    }
}
