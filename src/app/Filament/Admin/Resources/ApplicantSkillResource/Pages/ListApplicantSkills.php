<?php

namespace App\Filament\Admin\Resources\ApplicantSkillResource\Pages;

use App\Filament\Admin\Resources\ApplicantSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListApplicantSkills extends ListRecords
{
    protected static string $resource = ApplicantSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
