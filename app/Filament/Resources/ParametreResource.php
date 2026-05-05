<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParametreResource\Pages;
use App\Models\Parametre;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ParametreResource extends Resource
{
    protected static ?string $model = Parametre::class;

    // L'icône d'engrenage pour les réglages
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    
    // Pour ranger ce menu tout en bas
    protected static ?int $navigationSort = 100;

    protected static ?string $navigationLabel = 'Configuration';
    protected static ?string $modelLabel = 'Paramètre';
    protected static ?string $pluralModelLabel = 'Paramètres';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('cle')
                    ->required()
                    ->label('Nom de la variable (Ne pas modifier si existante)')
                    ->disabledOn('edit'), // Empêche de casser le code en changeant le nom d'une variable vitale

                Forms\Components\TextInput::make('valeur')
                    ->required()
                    ->label('Valeur'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('cle')
                    ->label('Variable')
                    ->searchable()
                    ->sortable()
                    ->badge() // Affiche le nom sous forme d'étiquette grise
                    ->color('gray'),

                Tables\Columns\TextColumn::make('valeur')
                    ->label('Valeur Actuelle')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Dernière modification')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Colonne cachée par défaut
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // On retire l'action de suppression massive pour éviter de supprimer les variables vitales par erreur
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParametres::route('/'),
            'create' => Pages\CreateParametre::route('/create'),
            'edit' => Pages\EditParametre::route('/{record}/edit'),
        ];
    }
}