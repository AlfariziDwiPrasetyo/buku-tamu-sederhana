<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GuestResource\Pages;
use App\Filament\Resources\GuestResource\RelationManagers;
use App\Models\Guest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GuestResource extends Resource
{
    protected static ?string $model = Guest::class;

    protected static ?string $navigationIcon = "heroicon-o-user-group";

    protected static ?string $navigationLabel = "Tamu";

    protected static ?string $pluralLabel = "Tamu";

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make("nama")->required(),
            Forms\Components\TextInput::make("instansi"),
            Forms\Components\Textarea::make("keperluan")
                ->required()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("nama")->searchable(),
                Tables\Columns\TextColumn::make("instansi")->searchable(),
                Tables\Columns\TextColumn::make("created_at")
                    ->label("Waktu Kedatangan")
                    ->dateTime("d M Y")
                    ->sortable(),
                // ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make("updated_at")
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([Tables\Actions\EditAction::make()])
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
            "index" => Pages\ListGuests::route("/"),
            "create" => Pages\CreateGuest::route("/create"),
            "edit" => Pages\EditGuest::route("/{record}/edit"),
        ];
    }
}
