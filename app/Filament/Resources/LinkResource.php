<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LinkResource\Pages;
use App\Filament\Resources\LinkResource\RelationManagers;
use App\Models\Link;
use Filament\Forms;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\IconPosition;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Grid;
use Webbingbrasil\FilamentCopyActions\Forms\Actions\CopyAction;
use Webbingbrasil\FilamentCopyActions\Tables\CopyableTextColumn;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class LinkResource extends Resource
{
    protected static ?string $model = Link::class;
    protected static ?string $navigationIcon = 'heroicon-o-link';
    protected static ?string $modelLabel = 'Ссылка';
    protected static ?string $pluralModelLabel = 'Ссылки';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }

//    public static function form(Form $form): Form
//    {
//        return $form
//            ->schema([
//
//                Forms\Components\TextInput::make('name')
//                    ->label('Название ссылки')
//                    ->maxLength(255)
//                    ->placeholder('Например: Ссылка на мой GitHub')
//                    ->columnSpanFull(),
//
//                Forms\Components\TextInput::make('original_url')
//                    ->label('Оригинальный URL')
//                    ->url()
//                    ->required()
//                    ->maxLength(2048)
//                    ->prefixAction(CopyAction::make())
//                    ->placeholder('https://example.com/very-long-url')
//                    ->columnSpanFull(),
//
//                // Привязка ссылки к текущему пользователю
//                Forms\Components\Hidden::make('user_id')->default(fn () => auth()->id()),
//            ]);
//    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Детали ссылки')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Название ссылки')
                            ->default('Без названия'),

                        TextEntry::make('original_url')
                            ->label('Оригинальный URL')
                            ->limit(60),

                        TextEntry::make('short_url')
                            ->label('Укороченный URL')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->color('primary')
                            ->copyable()
                            ->copyMessage('Ссылка скопирована!')
                            ->icon('heroicon-m-clipboard-document')
                            ->iconPosition('after'),
                    ])->columns(1)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Grid::make(3)
                ->schema([
                    Stack::make([
                        Tables\Columns\TextColumn::make('name')
                            ->weight(FontWeight::Bold)
                            ->limit(255)
                            ->searchable(),

                        Tables\Columns\TextColumn::make('original_url')
                            ->weight(FontWeight::Bold)
                            ->limit(50)
                            ->searchable(),

                    ])->columnSpan(2)->space(1),

                    Stack::make([
                        CopyableTextColumn::make('short_code')
                            ->formatStateUsing(fn ($record) => $record->short_url)
                            ->copyableState(fn ($record) => $record->short_url)
                            ->copyMessage('Ссылка скопирована!')
                            ->copyable()
                            ->color('gray')
                            ->icon('heroicon-m-clipboard-document')
                            ->iconPosition(IconPosition::After)
                            ->searchable(query: function (Builder $query, string $search): Builder {
                                $baseUrl = url('/') . '/';
                                $cleanSearch = str_replace($baseUrl, '', $search);
                                return $query->where('short_code', 'like', "%{$cleanSearch}%");
                            }),

                        Tables\Columns\TextColumn::make('clicks_count')
                            ->badge()
                            ->color('success')
                            ->icon('heroicon-m-cursor-arrow-rays'),

                        Tables\Columns\TextColumn::make('created_at')
                            ->dateTime('d.m.Y H:i')
                            ->color('gray'),
                    ])->columnSpan(1)->space(1),
                ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('Статистика')
                        ->icon('heroicon-m-chart-bar'),

                    Tables\Actions\DeleteAction::make()
                        ->label('Удалить'),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Удалить ссылки'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\VisitsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLinks::route('/'),
            'create' => Pages\CreateLink::route('/create'),
            'view' => Pages\ViewLink::route('/{record}'),
        ];
    }
}
