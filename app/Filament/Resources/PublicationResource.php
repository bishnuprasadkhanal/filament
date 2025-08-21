<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PublicationResource\Pages;
use App\Filament\Resources\PublicationResource\RelationManagers;
use App\Models\Publication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Publications';
    protected static ?string $navigationGroup = 'Content';
    protected static bool $shouldRegisterNavigation = false;


    public static function getNavigationBadge(): ?string
    {
        return (string) Publication::count();
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Publication Content')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter the publication title')
                            ->label('Publication Title')
                            ->autofocus()
                            ->columnSpan(2),
                        // Forms\Components\TextInput::make('slug')
                        //     ->required()
                        //     ->maxLength(255)
                        //     ->placeholder('Enter the publication slug')
                        //     ->label('Slug')
                        //     ->columnSpan(2),
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->maxLength(500)
                            ->placeholder('Write a brief description of the publication')
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\KeyValue::make('custom_fields')
                            ->label('Custom Fields')
                            ->keyLabel('Key')
                            ->valueLabel('Value')
                            // ->placeholder('Add key-value pairs for custom fields')
                            ->default([])
                            ->columnSpanFull()
                            ->extraAttributes([
                                'class' => 'custom-key-value',
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Media')
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('images')
                            ->collection('images')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                            ->panelLayout('grid')
                            ->reorderable()
                            ->appendFiles()
                            ->downloadable()
                            ->openable()
                            ->label('Publication Images')
                            ->helperText('Upload a single image (JPEG, PNG, or GIF or WebP)'),
                    ])
                    ->collapsible(),
            ]);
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
                    ->tooltip(fn($record) => $record->name),
                // Tables\Columns\TextColumn::make('slug')
                //     ->searchable()
                //     ->sortable()
                //     ->limit(30)
                // //     ->tooltip(fn($record) => $record->slug),
                // Tables\Columns\TextColumn::make('description')
                //     ->label('Description')
                //     ->limit(50)
                //     ->tooltip(fn($record) => $record->description)
                //     ->html()
                //     ->formatStateUsing(fn($state) => strip_tags($state)),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPublications::route('/'),
            'create' => Pages\CreatePublication::route('/create'),
            'edit' => Pages\EditPublication::route('/{record}/edit'),
        ];
    }
}
