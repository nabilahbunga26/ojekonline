<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreResource\Pages;
use App\Filament\Resources\StoreResource\RelationManagers;
use App\Models\Store;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StoreResource extends Resource
{
    protected static ?string $model = Store::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Store Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_toko')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('deskripsi_toko')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('alamat_toko')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('link_alamat_gps')
                    ->required(),
                Forms\Components\FileUpload::make('foto_toko')
                    ->required()
                    ->image()
                    ->imageEditor()
                    ->directory('stores')
                    ->required()
                    ->columnSpanFull()
                    ->imageEditorMode(2)
                    ->imageEditorViewportWidth('1920')
                    ->imageEditorViewportHeight('1080'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto_toko')
                ->circular(),
                Tables\Columns\TextColumn::make('nama_toko')
                    ->searchable()
                    ->description(fn (Store $record): string => str(strip_tags($record->deskripsi_toko))->limit(100)),
                Tables\Columns\TextColumn::make('alamat_toko')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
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
            'index' => Pages\ListStores::route('/'),
            'create' => Pages\CreateStore::route('/create'),
            'edit' => Pages\EditStore::route('/{record}/edit'),
        ];
    }
}
