<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\JobRequiredSkillResource\Pages;
use App\Filament\Admin\Resources\JobRequiredSkillResource\RelationManagers;
use App\Models\JobRequiredSkill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JobRequiredSkillResource extends Resource
{
    protected static ?string $model = JobRequiredSkill::class;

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
            'index' => Pages\ListJobRequiredSkills::route('/'),
            'create' => Pages\CreateJobRequiredSkill::route('/create'),
            'edit' => Pages\EditJobRequiredSkill::route('/{record}/edit'),
        ];
    }
}
