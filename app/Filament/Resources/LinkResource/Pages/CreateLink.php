<?php

namespace App\Filament\Resources\LinkResource\Pages;

use App\Filament\Resources\LinkResource;
use Filament\Actions;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Str;
use Webbingbrasil\FilamentCopyActions\Pages\Actions\CopyAction;

class CreateLink extends CreateRecord
{
    protected static string $resource = LinkResource::class;

    protected static ?string $breadcrumb = 'Создать';
}
