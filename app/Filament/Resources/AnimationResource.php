<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnimationResource\Pages;
use App\Models\Animation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AnimationResource extends Resource
{
    protected static ?string $model = Animation::class;

    // Une icône d'étincelles/étoiles pour les événements
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    
    protected static ?string $navigationLabel = 'Animations';
    protected static ?string $modelLabel = 'Animation';
    protected static ?string $pluralModelLabel = 'Animations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Détails de l\'animation')
                    ->description('Informations publiques qui apparaîtront sur le calendrier.')
                    ->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Planification')
                    ->schema([
                        Forms\Components\DateTimePicker::make('date_heure_debut')
                            ->required()
                            ->label('Début'),

                        Forms\Components\DateTimePicker::make('date_heure_fin')
                            ->required()
                            ->label('Fin')
                            ->after('date_heure_debut'), // Validation auto : la fin doit être après le début !

                        Forms\Components\TextInput::make('capacite_max')
                            ->numeric()
                            ->required()
                            ->label('Capacité maximale')
                            ->default(10)
                            ->helperText('Combien de personnes peuvent participer à cet atelier ?'),

                        Forms\Components\ColorPicker::make('couleur')
                            ->label('Couleur sur le calendrier')
                            ->default('#8B5A2B') // Marron clair par défaut
                            ->required(),
                    ])->columns(2), // Met ces champs sur 2 colonnes pour gagner de la place
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ColorColumn::make('couleur')
                    ->label('Couleur')
                    ->copyable()
                    ->copyMessage('Code couleur copié'),

                Tables\Columns\TextColumn::make('titre')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('date_heure_debut')
                    ->label('Début')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('capacite_max')
                    ->label('Places Max')
                    ->numeric()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ])
            ->defaultSort('date_heure_debut', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnimations::route('/'),
            'create' => Pages\CreateAnimation::route('/create'),
            'edit' => Pages\EditAnimation::route('/{record}/edit'),
        ];
    }
}