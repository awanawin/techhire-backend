<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RecruiterProfileResource\Pages;
use App\Models\RecruiterProfile;
use App\Services\RecruiterVerificationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class RecruiterProfileResource extends Resource
{
    public static function canViewAny(): bool
    {
        return in_array(auth()->user()?->role, ['ADMIN', 'SUPER_ADMIN']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    protected static ?string $model = RecruiterProfile::class;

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
                Tables\Columns\TextColumn::make('user.name')->label('Recruiter'),
                Tables\Columns\TextColumn::make('company.company_name')->label('Perusahaan'),
                Tables\Columns\TextColumn::make('verification_status')->badge(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('approve')->label('Verifikasi')->requiresConfirmation()
                    ->visible(fn ($record) => $record->verification_status === 'PENDING')
                    ->action(fn ($record) => app(RecruiterVerificationService::class)->decide(auth()->user(), $record->id, 'VERIFIED')),
                Tables\Actions\Action::make('reject')->label('Tolak')->color('danger')
                    ->visible(fn ($record) => $record->verification_status === 'PENDING')
                    ->form([Forms\Components\Textarea::make('reason')->required()->maxLength(1000)])
                    ->action(fn ($record, array $data) => app(RecruiterVerificationService::class)->decide(auth()->user(), $record->id, 'REJECTED', $data['reason'])),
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
            'index' => Pages\ListRecruiterProfiles::route('/'),
            'create' => Pages\CreateRecruiterProfile::route('/create'),
            'edit' => Pages\EditRecruiterProfile::route('/{record}/edit'),
        ];
    }
}
