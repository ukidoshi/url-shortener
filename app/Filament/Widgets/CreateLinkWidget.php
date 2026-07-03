<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\LinkResource;
use App\Models\Link;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;

class CreateLinkWidget extends Widget implements HasForms
{
    use InteractsWithForms;

    protected static string $view = 'filament.widgets.create-link-widget';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = -3;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Сократить ссылку')
                    ->description('Помогите клиентам быстро найти вашу страницу в интернете. Благодаря короткой ссылке клиентам не придётся видеть длинные url-адреса, занимающие много места.')
                    ->icon('heroicon-m-bolt')
                    ->schema([
                        TextInput::make('original_url')
                            ->hiddenLabel()
                            ->placeholder('https://example.com/your-very-long-url...')
                            ->url()
                            ->required()
                            ->maxLength(2048)
                            ->extraInputAttributes(['style' => 'font-size: 1.1rem; padding: 0.75rem;'])
                            ->suffixAction(
                                Action::make('create')
                                    ->label('Сократить')
                                    ->icon('heroicon-m-sparkles')
                                    ->button()
                                    ->color('primary')
                                    // Логика сохранения при клике
                                    ->action(function ($state) {

                                        $link = Link::create([
                                            'user_id' => auth()->id(),
                                            'original_url' => $state,
                                        ]);

                                        Notification::make()
                                            ->success()
                                            ->title('Ссылка успешно создана!')
                                            ->send();

                                        return redirect(LinkResource::getUrl('view', ['record' => $link]));
                                    })
                            ),
                    ])
            ])
            ->statePath('data');
    }
}
