<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CountryResource\Pages;
use App\Filament\Resources\CountryResource\RelationManagers;
use App\Models\Country;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    
    protected static ?string $navigationLabel = 'Countries';
    protected static ?string $navigationGroup = 'Education';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Country Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter country name')
                            ->autofocus()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug($state));
                            }),
                        Forms\Components\RichEditor::make('description')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                            ])
                            ->columnSpanFull(),
                        Forms\Components\SpatieMediaLibraryFileUpload::make('flag')
                            ->collection('flag')
                            ->multiple(false) // Single file upload for flag
                            ->maxFiles(1)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif'])
                            ->imagePreviewHeight('150')
                            ->panelLayout('grid')
                            ->reorderable(false)
                            ->appendFiles()
                            ->downloadable()
                            ->openable()
                            ->label('Flag Image')
                            ->helperText('Upload a single flag image (JPEG, PNG, or GIF)'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Media')
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('images')
                            ->collection('images')
                            ->multiple()
                            ->maxFiles(5)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif'])
                            ->imagePreviewHeight('150')
                            ->panelLayout('grid')
                            ->reorderable()
                            ->appendFiles()
                            ->downloadable()
                            ->openable()
                            ->label('Country Images')
                            ->helperText('Upload up to 5 images (JPEG, PNG, or GIF)'),
                    ])
                    ->collapsible(),
                
                Forms\Components\Section::make('Requirements')
                    ->schema([
                        Forms\Components\TagsInput::make('requirements')
                            ->label('Country Requirements')
                            ->required()
                            ->placeholder('Enter requirements e.g., Valid passport, Visa required')
                            ->hint('Separate multiple requirements with commas or press Enter')
                            ->dehydrateStateUsing(function ($state) {
                                return array_map('trim', (array) $state);
                            }),
                    ])
                    ->collapsible(),
                
                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Toggle::make('status')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Enable or disable country visibility'),
                        Forms\Components\Toggle::make('is_popular')
                            ->label('Popular Destination')
                            ->helperText('Mark as popular destination'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sn')
                    ->label('SN')
                    ->state(function ($record, $livewire) {
                        $currentPage = $livewire->getTablePage();
                        $perPage = $livewire->getTableRecordsPerPage();
                        return (($currentPage - 1) * $perPage) + $livewire->getTableRecords()->search($record) + 1;
                    })
                    ->sortable(false),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('images')
                    ->collection('images')
                    ->label('Thumbnail')
                    ->limit(1)
                    ->circular()
                    ->extraImgAttributes(['class' => 'object-cover'])
                    ->width(50)
                    ->height(50),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('flag')
                    ->collection('flag')
                    ->label('Flag')
                    ->limit(1)
                    ->circular()
                    ->extraImgAttributes(['class' => 'object-cover'])
                    ->width(50)
                    ->height(50),
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular()
                    ->extraImgAttributes(['class' => 'object-cover'])
                    ->width(50)
                    ->height(50),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => Str::limit(strip_tags($record->description), 50)),
                Tables\Columns\TextColumn::make('requirements_count')
                    ->label('Requirements')
                    ->state(fn ($record) => count($record->requirements ?? []))
                    ->sortable(),
                Tables\Columns\IconColumn::make('status')
                    ->boolean()
                    ->label('Status')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->colors([
                        'success' => true,
                        'danger' => false,
                    ]),
                Tables\Columns\IconColumn::make('is_popular')
                    ->boolean()
                    ->label('Popular')
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-star')
                    ->colors([
                        'warning' => true,
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Active Status'),
                Tables\Filters\TernaryFilter::make('is_popular')
                    ->label('Popular Destinations'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->icon('heroicon-o-pencil')
                        ->color('primary'),
                    Tables\Actions\ViewAction::make()
                        ->icon('heroicon-o-eye')
                        ->color('gray'),
                    Tables\Actions\DeleteAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('toggle_status')
                        ->label('Toggle Status')
                        ->action(function ($records) {
                            $records->each->update(['status' => !$records->first()->status]);
                        })
                        ->icon('heroicon-o-power')
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('name', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            // Add relation managers if needed
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCountries::route('/'),
            'create' => Pages\CreateCountry::route('/create'),
            'edit' => Pages\EditCountry::route('/{record}/edit'),
            // 'view' => Pages\ViewCountry::route('/{record}'),
        ];
    }
}