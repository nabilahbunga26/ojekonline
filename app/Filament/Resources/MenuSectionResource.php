<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuSectionResource\Pages;
use App\Models\MenuSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Support\Colors\Color;
use Filament\Support\RawJs;
use Illuminate\Support\Facades\DB;

class MenuSectionResource extends Resource
{
    protected static ?string $model = MenuSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-square-3-stack-3d';

    protected static ?string $navigationGroup = 'Store Management';

    protected static ?string $navigationLabel = 'Menu Items';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [
            'name',
            'description',
            'category',
            'price',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Menu Item Details')
                    ->description('Add or update menu item information')
                    ->icon('heroicon-o-cake')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Menu Image')
                            ->image()
                            ->imageEditor()
                            ->directory('menu-items')
                            ->required()
                            ->columnSpanFull()
                            ->imageEditorMode(2)
                            ->imageEditorViewportWidth('1920')
                            ->imageEditorViewportHeight('1080'),
                        Forms\Components\Select::make('store_id')
                            ->label('Store')
                            ->required()
                            ->relationship('store', 'nama_toko'),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->placeholder('Enter item name'),

                        Forms\Components\TextInput::make('category')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter category name')
                            ->datalist(static::getCategoryOptions())
                            ->autocomplete(false),

                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->prefix('Rp')
                            ->step(1000)
                            ->placeholder('Enter price')
                            ->mask('999999999')
                            ->mask(RawJs::make('$money($input)'))
                            ->stripCharacters(',')
                            ->numeric(),

                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->maxLength(500)
                            ->rows('2')
                            ->placeholder('Describe your menu item'),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->square()
                    ->size(80),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record): string => str($record->description)->limit(100)),

                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->alignment('right'),

                Tables\Columns\TextColumn::make('store.nama_toko')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            
            ->defaultSort('name', 'asc')
            ->filters([
                SelectFilter::make('category')
                    ->multiple()
                    ->options(fn() => static::getCategoryOptions())
                    ->indicator('Category'),

                SelectFilter::make('store')
                    ->relationship('store', 'nama_toko')
                    ->indicator('Store'),

            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil'),
                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-o-trash'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenuSections::route('/'),
            'create' => Pages\CreateMenuSection::route('/create'),
            'edit' => Pages\EditMenuSection::route('/{record}/edit'),
        ];
    }

    protected static function getCategoryOptions(): array
    {
        return DB::table('menu_sections')
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category', 'category')
            ->toArray();
    }
}
