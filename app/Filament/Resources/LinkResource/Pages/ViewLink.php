<?php

namespace App\Filament\Resources\LinkResource\Pages;

use App\Filament\Resources\LinkResource;
use App\Filament\Resources\LinkResource\Widgets\SingleLinkClicksChart;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;

class ViewLink extends ViewRecord
{
    protected static string $resource = LinkResource::class;

    protected static ?string $breadcrumb = 'Ссылка';

    protected static ?string $title = 'Подробнее';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('edit_name')
                ->label('Изменить название')
                ->icon('heroicon-m-pencil-square')
                ->color('gray')

                ->fillForm(fn ($record) => [
                    'name' => $record->name,
                ])
                ->form([
                    TextInput::make('name')
                        ->label('Новое название')
                        ->maxLength(255)
                        ->placeholder('Например: Мой GitHub')
                        ->columnSpanFull(),
                ])

                ->action(function (array $data, $record): void {

                    $record->update(['name' => $data['name']]);


                    \Filament\Notifications\Notification::make()
                        ->success()
                        ->title('Название успешно обновлено!')
                        ->send();
                }),

            Actions\DeleteAction::make()->label('Удалить ссылку'),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            SingleLinkClicksChart::class,
        ];
    }
}
