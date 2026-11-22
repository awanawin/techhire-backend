<?php

namespace App\Filament\Admin\Resources\ApplicantProfileResource\Pages;

use App\Filament\Admin\Resources\ApplicantProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditApplicantProfile extends EditRecord
{
    protected static string $resource = ApplicantProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
