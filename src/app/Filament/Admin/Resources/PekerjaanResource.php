<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PekerjaanResource\Pages;
use App\Models\Pekerjaan;
use App\Services\ModerationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PekerjaanResource extends Resource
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

    protected static ?string $model = Pekerjaan::class;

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
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('recruiter.company.company_name')->label('Perusahaan'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('deadline')->date(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('withdraw')->label('Tarik lowongan')->color('danger')->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'PUBLISHED')
                    ->form([Forms\Components\Textarea::make('reason')->label('Alasan')->required()->maxLength(1000)])
                    ->action(fn ($record, array $data) => app(ModerationService::class)->withdraw(auth()->user(), $record->id, $data['reason'])),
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
            'index' => Pages\ListPekerjaans::route('/'),
            'create' => Pages\CreatePekerjaan::route('/create'),
            'edit' => Pages\EditPekerjaan::route('/{record}/edit'),
        ];
    }
}
