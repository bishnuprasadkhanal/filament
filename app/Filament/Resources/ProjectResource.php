<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\TextColumn;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Projects';
    protected static ?string $navigationGroup = 'Content';
    protected static bool $shouldRegisterNavigation = false;


    public static function getNavigationBadge(): ?string
    {
        return (string) Project::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)
                    ->schema([
                        // Left Column: Project Content
                        Forms\Components\Section::make('Project Content')
                            ->icon('heroicon-o-pencil-square')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter project title')
                                    ->label('Project Title')
                                    ->autofocus()
                                    ->columnSpanFull(),
                                Forms\Components\RichEditor::make('description')
                                    ->required()
                                    ->maxLength(1000)
                                    ->placeholder('Enter project description')
                                    ->label('Description')
                                    ->toolbarButtons(['bold', 'italic', 'underline', 'bulletList', 'orderedList', 'link'])
                                    ->columnSpanFull(),

                                Forms\Components\Select::make('client_id')
                                    ->relationship('client', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->nullable()
                                    ->label('Client')
                                    ->columnSpanFull(),

                                Forms\Components\Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->nullable()
                                    ->label('Category')
                                    ->columnSpanFull(),

                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'active' => 'Active',
                                        'completed' => 'Completed',
                                    ])
                                    ->default('pending')
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->columnSpan(1),

                        // Right Column: Client, Category, Status + Media
                        Forms\Components\Section::make('Project Details & Media')
                            ->icon('heroicon-o-cog')
                            ->schema([

                                // Media Section below the selects
                                SpatieMediaLibraryFileUpload::make('images')
                                    ->collection('images')
                                    ->image()
                                    ->maxFiles(1)
                                    ->maxSize(2048)
                                    ->imagePreviewHeight('150')
                                    ->downloadable()
                                    ->openable()
                                    ->label('Featured Image')
                                    ->columnSpanFull(),

                                SpatieMediaLibraryFileUpload::make('gallery')
                                    ->collection('gallery')
                                    ->image()
                                    ->multiple()
                                    ->maxFiles(5)
                                    ->maxSize(2048)
                                    ->imagePreviewHeight('150')
                                    ->downloadable()
                                    ->openable()
                                    ->label('Gallery Images')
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
                        $perPage = (int) ($livewire->getTableRecordsPerPage() ?? 10);
                        $index = $livewire->getTableRecords()->search($record);
                        return (($currentPage - 1) * $perPage) + ($index !== false ? $index : 0) + 1;
                    })
                    ->alignCenter()
                    ->width(50),

                Tables\Columns\SpatieMediaLibraryImageColumn::make('images')
                    ->collection('images')
                    ->label('Thumbnail')
                    ->limit(1)
                    ->circular()
                    ->width(48)
                    ->height(48)
                    ->defaultImageUrl(fn() => asset('images/placeholder.png')),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->wrap(),

                TextColumn::make('client.name')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->wrap()
                    ->label('Client'),

                TextColumn::make('category.name')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->wrap()
                    ->label('Category'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'pending' => 'warning',
                        'active' => 'info',
                        'completed' => 'success',
                        default => 'secondary',
                    })
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->color('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'active' => 'Active',
                    'completed' => 'Completed',
                ])->label('Status')->multiple(),

                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Category')
                    ->multiple(),

                Tables\Filters\SelectFilter::make('client_id')
                    ->relationship('client', 'name')
                    ->label('Client')
                    ->multiple(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()->icon('heroicon-o-eye')->color('gray'),
                    Tables\Actions\EditAction::make()->icon('heroicon-o-pencil')->color('primary'),
                    Tables\Actions\DeleteAction::make()->icon('heroicon-o-trash')->color('danger')->requiresConfirmation(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->persistFiltersInSession()
            ->persistSortInSession();
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
