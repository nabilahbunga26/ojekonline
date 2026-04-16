<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GeneralSettingsResource\Pages;
use App\Models\GeneralSettings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GeneralSettingsResource extends Resource
{
    protected static ?string $model = GeneralSettings::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'General Settings';

    protected static ?int $navigationSort = 1;

    protected static bool $shouldRegisterNavigation = true;
    public static function canCreate(): bool
    {
        return !static::getModel()::exists();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                        // Brand Tab
                        Forms\Components\Wizard\Step::make('Brand Settings')
                            ->schema([
                                Forms\Components\FileUpload::make('logo')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('logo')
                                    ->required()
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('brand_name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter your brand name (e.g., Warung Makan Bahagia)'),
                                Forms\Components\Select::make('theme_color')
                                    ->label('Theme Color')
                                    ->required()
                                    ->options([
                                        'slate' => 'Slate',
                                        'gray' => 'Gray',
                                        'zinc' => 'Zinc',
                                        'neutral' => 'Neutral',
                                        'stone' => 'Stone',
                                        'red' => 'Red',
                                        'orange' => 'Orange',
                                        'amber' => 'Amber',
                                        'yellow' => 'Yellow',
                                        'lime' => 'Lime',
                                        'green' => 'Green',
                                        'emerald' => 'Emerald',
                                        'teal' => 'Teal',
                                        'cyan' => 'Cyan',
                                        'sky' => 'Sky',
                                        'blue' => 'Blue',
                                        'indigo' => 'Indigo',
                                        'violet' => 'Violet',
                                        'purple' => 'Purple',
                                        'fuchsia' => 'Fuchsia',
                                        'pink' => 'Pink',
                                        'rose' => 'Rose',
                                    ])
                                    ->placeholder('Select your brand theme color'),
                            ])->columns(2),

                        // Contact Tab
                        Forms\Components\Wizard\Step::make('Driver Information')
                            ->schema([
                                Forms\Components\TextInput::make('no_whatsapp')
                                    ->label('WhatsApp Number')
                                    ->tel()
                                    ->required()
                                    ->placeholder('628123456789 (without leading zero)')
                                    ->prefix('+')
                                    ->helperText('Format: 628***')
                                    ->rules(['regex:/^(62|08)\d{9,}$/']) // Validasi untuk format yang diizinkan
                                    ->dehydrateStateUsing(function ($state) {
                                        // Jika dimulai dengan '08', ubah ke '62'
                                        if (str_starts_with($state, '08')) {
                                            return '62' . substr($state, 1);
                                        }
                                        return $state;
                                    })
                                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                                        // Jika dimulai dengan '08', otomatis update tampilan
                                        if (str_starts_with($state, '08')) {
                                            $newState = '62' . substr($state, 1);
                                            $set('no_whatsapp', $newState);
                                        }
                                    })
                                    ->maxLength(14)
                                    ->minLength(11),
                                Forms\Components\TextInput::make('jam_operasional')
                                    ->label('Operating Hours')
                                    ->required()
                                    ->placeholder('Monday-Sunday: 10:00 - 22:00'),
                                Forms\Components\Textarea::make('alamat')
                                    ->label('Address')
                                    ->required()
                                    ->placeholder('Enter your complete address with street name, building number, city, and postal code')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('map')
                                    ->label('Google Maps Embed URL')
                                    ->url()
                                    ->required()
                                    ->placeholder('https://www.google.com/maps/embed?pb=...')
                                    ->helperText('Get this URL from Google Maps > Share > Embed map > Copy URL')
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->square(),
                Tables\Columns\TextColumn::make('brand_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('theme_color')
                    ->label('Theme Color'),
                Tables\Columns\TextColumn::make('no_whatsapp')
                    ->label('Nomor Driver')
                    ->searchable()
                    ->formatStateUsing(fn(string $state): string => '+' . $state),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGeneralSettings::route('/'),
            'create' => Pages\CreateGeneralSettings::route('/create'),
            'edit' => Pages\EditGeneralSettings::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [
            'brand_name',
            'no_whatsapp',
            'alamat',
        ];
    }
}
