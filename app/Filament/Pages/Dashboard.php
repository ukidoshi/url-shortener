<?php

namespace App\Filament\Pages;

class Dashboard extends \Filament\Pages\Dashboard
{
    protected static ?string $navigationLabel = 'Главная';

    protected ?string $heading = 'Главная';

    protected static ?string $navigationIcon = 'heroicon-o-home';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\CreateLinkWidget::class,
            \App\Filament\Widgets\LinksStatsOverview::class,
            \App\Filament\Widgets\LinkClicksChart::class,

        ];
    }
}
