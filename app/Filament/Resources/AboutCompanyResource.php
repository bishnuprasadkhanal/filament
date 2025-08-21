<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutCompanyResource\Pages;
use App\Filament\Resources\AboutCompanyResource\RelationManagers;
use App\Models\AboutCompany;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AboutCompanyResource extends Resource
{
    protected static ?string $model = AboutCompany::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('description')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('vision')
                    ->required()
                    ->columnSpanFull()
                    ->label('Vision'),
                Forms\Components\RichEditor::make('objective')
                    ->required()
                    ->columnSpanFull()
                    ->label('Objective'),
                Forms\Components\RichEditor::make('mission')
                    ->required()
                    ->columnSpanFull()
                    ->label('Mission'),
                Forms\Components\SpatieMediaLibraryFileUpload::make('images')
                    ->collection('images')
                    ->image()
                    ->maxFiles(1)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                    ->imagePreviewHeight('150')
                    ->downloadable()
                    ->openable()
                    ->label('Media')
                    ->reorderable(false)
                    ->helperText('Upload a media for the site (JPEG or PNG or GIF or WebP)'),
            ])
            ->columns(1);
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
                    }),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('media')
                    ->collection('images')
                    ->label('Media')
                    ->limit(1)
                    ->width(50)
                    ->height(50),
                Tables\Columns\TextColumn::make('vision')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('objective')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('mission')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // No bulk actions for a singleton
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->modalHeading('Create About Company')
                    ->modalSubmitActionLabel('Save')
                    ->successNotificationTitle('About Company created')
                    ->successRedirectUrl(fn() => static::getUrl('edit', ['record' => $this->record])),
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
            'index' => Pages\ListAboutCompanies::route('/'),
            'create' => Pages\CreateAboutCompany::route('/create'),
            'edit' => Pages\EditAboutCompany::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'About Company';
    }

    public static function getPluralModelLabel(): string
    {
        return 'About Company';
    }
}
