<?php

namespace App\Filament\Admin\Resources\JobRequiredSkillResource\Pages;

use App\Filament\Admin\Resources\JobRequiredSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJobRequiredSkill extends EditRecord
{
    protected static string $resource = JobRequiredSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
