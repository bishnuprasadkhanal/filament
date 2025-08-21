<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\TextColumn;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Banners';
    protected static ?string $navigationGroup = 'Settings';

    public static function getNavigationBadge(): ?string
    {
        return (string) Banner::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2) // Two-column layout
                    ->schema([
                        // Left Column: Banner Content
                        Forms\Components\Section::make('Banner Content')
                            ->icon('heroicon-o-pencil-square')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter banner title')
                                    ->label('Banner Title')
                                    ->autofocus()
                                    ->extraAttributes(['class' => 'font-semibold'])
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('description')
                                    ->rows(4)
                                    ->placeholder('Enter banner description')
                                    ->label('Banner Description')
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->columnSpan(1),

                        // Right Column: Image & Metadata
                        Forms\Components\Section::make('Image & Metadata')
                            ->icon('heroicon-o-camera')
                            ->schema([
                                Forms\Components\SpatieMediaLibraryFileUpload::make('banner_image')
                                    ->collection('images')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                                    ->maxFiles(1) // Limit to one image for simplicity
                                    ->imagePreviewHeight('150')
                                    ->panelLayout('grid')
                                    ->downloadable()
                                    ->openable()
                                    ->label('Featured Image')
                                    ->helperText('Upload a single image (JPEG, PNG, GIF, or WebP) for the blog.')
                                    ->columnSpanFull(),
                                Forms\Components\Select::make('type')
                                    ->options([
                                        'home'        => 'Home',
                                        'about'       => 'About',
                                        'contact'     => 'Contact',
                                        'blog'        => 'Blog',
                                        'service'     => 'Service',
                                    ])
                                    ->required()
                                    ->searchable()
                                    ->default('home')
                                    ->label('Page Type')
                                    ->columnSpanFull(),
                                Forms\Components\Toggle::make('status')
                                    ->label('Active')
                                    ->default(true)
                                    ->inline(false)
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->columnSpan(1),
                    ]),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sn')
                ->label('SN')
                ->state(function ($record, $livewire) {
                    $currentPage = (int) ($livewire->getTablePage() ?? 1);
                    $perPage     = (int) ($livewire->getTableRecordsPerPage() ?? 10);
            
                    // Get the index of this record on the current page
                    $index = $livewire->getTableRecords()->search($record);
            
                    return (($currentPage - 1) * $perPage) + ($index !== false ? $index : 0) + 1;
                })
                ->sortable(false)
                ->alignCenter()
                ->width(50),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('banner_image')
                    ->collection('images')
                    ->label('Banner Image')
                    ->limit(1)
                    ->circular()
                    ->width(48)
                    ->height(48)
                    ->defaultImageUrl(fn() => asset('images/placeholder.png')) // Fallback image
                    ->extraImgAttributes(['class' => 'object-cover shadow-sm border border-gray-200']),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(25)
                    ->tooltip(fn($record) => $record->name)
                    ->wrap()
                    ->color('primary'),
                TextColumn::make('description')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn($record) => $record->description)
                    ->wrap()
                    ->color('gray'),
                TextColumn::make('type')
                    ->formatStateUsing(fn($state) => ucfirst(str_replace('-', ' ', $state)))
                    ->sortable()
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'home'        => 'primary',
                        'about'       => 'success',
                        'contact'     => 'info',
                        'blog'        => 'warning',
                        'service'     => 'danger',
                        default       => 'secondary',
                    }),
                Tables\Columns\ToggleColumn::make('status')
                    ->label('Active')
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'home'        => 'Home',
                        'about'       => 'About',
                        'contact'     => 'Contact',
                        'blog'        => 'Blog',
                        'service'     => 'Service',
                    ])
                    ->label('Banner Type')
                    ->multiple(),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ])
                    ->label('Status'),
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
                        ->requiresConfirmation(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->persistFiltersInSession()
            ->persistSortInSession();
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
