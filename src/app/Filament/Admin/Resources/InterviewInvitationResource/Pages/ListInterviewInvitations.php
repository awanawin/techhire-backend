<?php

namespace App\Filament\Admin\Resources\InterviewInvitationResource\Pages;

use App\Filament\Admin\Resources\InterviewInvitationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInterviewInvitations extends ListRecords
{
    protected static string $resource = InterviewInvitationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
