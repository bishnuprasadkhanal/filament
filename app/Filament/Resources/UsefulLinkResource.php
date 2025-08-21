<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UsefulLinkResource\Pages;
use App\Filament\Resources\UsefulLinkResource\RelationManagers;
use App\Models\UsefulLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UsefulLinkResource extends Resource
{
    protected static ?string $model = UsefulLink::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationLabel = 'Useful Links';
    protected static ?string $navigationGroup = 'Content';
    protected static bool $shouldRegisterNavigation = false;

    public static function getNavigationBadge(): ?string
    {
        return (string) UsefulLink::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Useful Link Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter the link title')
                            ->label('name')
                            ->autofocus(),
                        Forms\Components\TextInput::make('link')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter the URL (e.g., https://example.com)')
                            ->label('Link')
                            ->url(),
                    ])
                    ->columns(1),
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
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(30)
                    ->tooltip(fn($record) => $record->title)
                    ->url(fn($record) => $record->link, true) // Makes the title clickable, opens in new tab
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('link')
                    ->searchable()
                    ->label('URL')
                    ->limit(50)
                    ->tooltip(fn($record) => $record->link)
                    ->url(fn($record) => $record->link, true) // Makes the link clickable, opens in new tab
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListUsefulLinks::route('/'),
            'create' => Pages\CreateUsefulLink::route('/create'),
            'edit' => Pages\EditUsefulLink::route('/{record}/edit'),
        ];
    }
}
