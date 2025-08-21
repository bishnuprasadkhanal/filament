<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages;
use App\Filament\Resources\BlogResource\RelationManagers;
use App\Models\Blog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Tables\Columns\TextColumn;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Blogs';
    protected static ?string $navigationGroup = 'Content';

    public static function getNavigationBadge(): ?string
    {
        return (string) Blog::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2) // Two-column layout
                    ->schema([
                        // Left Column: Blog Content
                        Forms\Components\Section::make('Blog Content')
                            ->icon('heroicon-o-pencil-square')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter the blog title')
                                    ->label('Blog Title')
                                    ->autofocus()
                                    ->extraAttributes(['class' => 'font-semibold'])
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('short_description')
                                    ->required()
                                    ->maxLength(500)
                                    ->placeholder('Write a brief summary of the blog')
                                    ->label('Short Description')
                                    ->rows(4)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('description')
                                    // ->required()
                                    ->label('Blog Content')
                                    ->rows(10)
                                    ->columnSpanFull(),
                                //         'italic',
                                //         'underline',
                                //         'bulletList',
                                //         'orderedList',
                                //         'link',
                                //         'blockquote',
                                //         'h2',
                                //         'h3',
                                //     ])
                                //     ->placeholder('Write the full blog content here')
                                //     // ->minHeight(300)
                                //     ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->columnSpan(1),
    
                        // Right Column: Media & Metadata
                        Forms\Components\Section::make('Media & Metadata')
                            ->icon('heroicon-o-camera')
                            ->schema([
                                Forms\Components\SpatieMediaLibraryFileUpload::make('images')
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
                                Forms\Components\Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->required()
                                    ->label('Category')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Select a category')
                                    ->columnSpanFull(),
                                Forms\Components\Hidden::make('user_id')
                                    ->default(fn() => auth()->user()->id),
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
                    Tables\Columns\SpatieMediaLibraryImageColumn::make('images')
                    ->collection('images')
                    ->label('Thumbnail')
                    ->limit(1)
                    ->circular()
                    ->extraImgAttributes(['class' => 'object-cover'])
                    ->width(50)
                    ->height(50),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(30)
                    ->tooltip(fn($record) => $record->title),
                Tables\Columns\TextColumn::make('short_description')
                    ->label('Summary')
                    ->limit(50)
                    ->tooltip(fn($record) => $record->short_description)
                    ->html()
                    ->formatStateUsing(fn($state) => strip_tags($state)),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Creator')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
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
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Category')
                    ->placeholder('All Categories')
                    ->multiple(),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('Created From'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Created Until'),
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
                    }),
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
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
