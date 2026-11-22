<?php

namespace App\Filament\Admin\Resources\ApplicationFileResource\Pages;

use App\Filament\Admin\Resources\ApplicationFileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListApplicationFiles extends ListRecords
{
    protected static string $resource = ApplicationFileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
