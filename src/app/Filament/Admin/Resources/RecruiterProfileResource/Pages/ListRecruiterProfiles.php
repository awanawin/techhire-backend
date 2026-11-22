<?php

namespace App\Filament\Admin\Resources\RecruiterProfileResource\Pages;

use App\Filament\Admin\Resources\RecruiterProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecruiterProfiles extends ListRecords
{
    protected static string $resource = RecruiterProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
