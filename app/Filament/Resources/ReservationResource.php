<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservationResource\Pages;
use App\Models\Reservation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    // L'icône qui apparaîtra dans le menu de gauche
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    
    // Le nom affiché dans le menu
    protected static ?string $navigationLabel = 'Réservations';
    protected static ?string $modelLabel = 'Réservation';
    protected static ?string $pluralModelLabel = 'Réservations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('client_id')
                    ->relationship('client', 'email')
                    ->required()
                    ->label('Client (Email)'),
                
                Forms\Components\Select::make('statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'confirmee' => 'Confirmée',
                        'refusee' => 'Refusée',
                        'annulee' => 'Annulée',
                    ])
                    ->required()
                    ->native(false),

                Forms\Components\TextInput::make('nombre_personnes')
                    ->required()
                    ->numeric()
                    ->minValue(1),

                Forms\Components\DateTimePicker::make('date_heure_debut')
                    ->required()
                    ->label('Date et Heure'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client.nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('client.prenom')
                    ->label('Prénom')
                    ->searchable(),

                Tables\Columns\TextColumn::make('client.telephone')
                    ->label('Téléphone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('date_heure_debut')
                    ->dateTime('d/m/Y H:i')
                    ->label('Créneau')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nombre_personnes')
                    ->numeric()
                    ->sortable()
                    ->label('Personnes'),

                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'en_attente' => 'warning',
                        'confirmee' => 'success',
                        'refusee' => 'danger',
                        'annulee' => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'en_attente' => 'En attente',
                        'confirmee' => 'Confirmée',
                        'refusee' => 'Refusée',
                        'annulee' => 'Annulée',
                    }),
            ])
            ->filters([
                // On pourra ajouter des filtres ici plus tard
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date_heure_debut', 'desc'); // Trie par les plus récentes en haut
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
            'index' => Pages\ListReservations::route('/'),
            'create' => Pages\CreateReservation::route('/create'),
            'edit' => Pages\EditReservation::route('/{record}/edit'),
        ];
    }
}