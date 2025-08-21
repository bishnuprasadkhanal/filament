<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Filament\Resources\GalleryResource\RelationManagers;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Galleries';
    protected static ?string $navigationGroup = 'Media';
    protected static ?int $navigationSort = 2;
    protected static bool $shouldRegisterNavigation = false;


    public static function getNavigationBadge(): ?string
    {
        return (string) Gallery::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2) // Two-column layout, inspired by BannerResource
                    ->schema([
                        // Left Column: Gallery Content
                        Forms\Components\Section::make('Gallery Content')
                            ->icon('heroicon-o-pencil-square') // Consistent with BannerResource
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g., Summer Event 2025')
                                    ->label('Gallery Title')
                                    ->autofocus()
                                    ->live(onBlur: true) // Reactive, like BannerResource
                                    ->extraAttributes(['class' => 'font-semibold']) // Bold styling
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('description')
                                    ->maxLength(1000)
                                    ->placeholder('Describe the gallery (e.g., event details, purpose).')
                                    ->label('Gallery Description')
                                    ->rows(4) // Consistent with BannerResource
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->columnSpan(1),

                        // Right Column: Metadata & Status
                        Forms\Components\Section::make('Metadata & Status')
                            ->icon('heroicon-o-cog') // Updated icon for clarity
                            ->schema([
                                Forms\Components\Grid::make(2) // Sub-grid for parent_id and status
                                    ->schema([
                                        Forms\Components\Select::make('parent_id')
                                            ->label('Parent Gallery')
                                            ->relationship('parent', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->nullable()
                                            ->placeholder('Select a parent gallery')
                                            ->helperText('Optional: Choose a parent gallery for hierarchy.')
                                            ->columnSpan(1), // Half width
                                        Forms\Components\Toggle::make('status')
                                            ->required()
                                            ->label('Active')
                                            ->inline(false)
                                            ->default(true)
                                            ->helperText('Enable to make this gallery visible.')
                                            ->columnSpan(1), // Half width
                                    ]),
                                Forms\Components\KeyValue::make('custom_fields')
                                    ->label('Custom Fields')
                                    ->keyLabel('Field Name')
                                    ->valueLabel('Field Value')
                                    ->default([])
                                    ->helperText('Add optional metadata (e.g., event date, location).')
                                    ->extraAttributes(['class' => 'custom-key-value'])
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->columnSpan(1),
                    ]),

                // Media Section (Full Width)
                Forms\Components\Section::make('Gallery Images')
                    ->icon('heroicon-o-camera') // Consistent with BannerResource
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('images')
                            ->collection('images')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif'])
                            ->maxFiles(1)
                            ->maxSize(5120) // 5MB max, consistent with BannerResource
                            ->imagePreviewHeight('150')
                            ->downloadable()
                            ->openable()
                            ->label('Thumbnail Image')
                            ->helperText('Upload a single thumbnail (JPEG, PNG, or GIF, max 5MB).')
                            ->columnSpanFull(),
                        Forms\Components\SpatieMediaLibraryFileUpload::make('gallery')
                            ->collection('gallery')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                            ->multiple()
                            ->maxFiles(5)
                            ->maxSize(5120) // 5MB max per file
                            ->imagePreviewHeight('150')
                            ->downloadable()
                            ->openable()
                            ->label('Gallery Images')
                            ->helperText('Upload up to 5 images (JPEG, PNG, GIF, or WebP, max 5MB each).')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sn')
                    ->label('SN')
                    ->state(function ($record, $livewire) {
                        $currentPage = (int) ($livewire->getTablePage() ?? 1);
                        $perPage = (int) ($livewire->getTableRecordsPerPage() ?? 10);
                        $index = $livewire->getTableRecords()->search($record);
                        return (($currentPage - 1) * $perPage) + ($index !== false ? $index : 0) + 1;
                    })
                    ->sortable(false)
                    ->alignCenter()
                    ->width(50),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('images')
                    ->collection('images')
                    ->label('Thumbnail')
                    ->limit(1)
                    ->circular()
                    ->defaultImageUrl(asset('images/placeholder.png'))
                    ->extraImgAttributes(['class' => 'object-cover shadow-sm border border-gray-200'])
                    ->width(50)
                    ->height(50),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(30)
                    ->tooltip(fn($record) => $record->name)
                    ->wrap()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('parent.name')
                    ->label('Parent Gallery')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->default('None')
                    ->tooltip(fn($record) => $record->parent ? $record->parent->name : 'None')
                    ->color('gray'),
                Tables\Columns\IconColumn::make('status')
                    ->boolean()
                    ->label('Active')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Active Status')
                    ->placeholder('All Statuses')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive'),
                Tables\Filters\SelectFilter::make('parent_id')
                    ->label('Parent Gallery')
                    ->relationship('parent', 'name')
                    ->placeholder('All Galleries')
                    ->preload(),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('Created From')
                            ->placeholder('Select start date'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Created Until')
                            ->placeholder('Select end date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date)
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date)
                            );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        $indicators = [];
                        if ($data['created_from']) {
                            $indicators[] = 'Created from: ' . $data['created_from'];
                        }
                        if ($data['created_until']) {
                            $indicators[] = 'Created until: ' . $data['created_until'];
                        }
                        return !empty($indicators) ? implode(', ', $indicators) : null;
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->icon('heroicon-o-eye')
                        ->color('gray'),
                    Tables\Actions\EditAction::make()
                        ->icon('heroicon-o-pencil')
                        ->color('primary'),
                    Tables\Actions\DeleteAction::make()
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->after(function ($record) {
                            $record->clearMediaCollection('images');
                            $record->clearMediaCollection('gallery');
                        }),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn($records) => $records->each->update(['status' => true]))
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn($records) => $records->each->update(['status' => false]))
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(function ($records) {
                            foreach ($records as $record) {
                                $record->clearMediaCollection('images');
                                $record->clearMediaCollection('gallery');
                            }
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->persistFiltersInSession()
            ->persistSortInSession()
            ->recordAction(null);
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['parent', 'media']);
    }
}