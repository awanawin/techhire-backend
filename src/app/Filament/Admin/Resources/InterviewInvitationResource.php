<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\InterviewInvitationResource\Pages;
use App\Models\InterviewInvitation;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InterviewInvitationResource extends Resource
{
    public static function canAccess(): bool
    {
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected static ?string $model = InterviewInvitation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInterviewInvitations::route('/'),
            'create' => Pages\CreateInterviewInvitation::route('/create'),
            'edit' => Pages\EditInterviewInvitation::route('/{record}/edit'),
        ];
    }
}
