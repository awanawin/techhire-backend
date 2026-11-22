<?php

namespace App\Filament\Admin\Resources\JobRequiredSkillResource\Pages;

use App\Filament\Admin\Resources\JobRequiredSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJobRequiredSkills extends ListRecords
{
    protected static string $resource = JobRequiredSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
