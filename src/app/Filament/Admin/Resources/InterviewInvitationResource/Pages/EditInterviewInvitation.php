<?php

namespace App\Filament\Admin\Resources\InterviewInvitationResource\Pages;

use App\Filament\Admin\Resources\InterviewInvitationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInterviewInvitation extends EditRecord
{
    protected static string $resource = InterviewInvitationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
