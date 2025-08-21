<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Filament\Resources\FaqResource\RelationManagers;
use App\Models\Faq;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationLabel = 'FAQs';
    protected static ?string $navigationGroup = 'Settings';

    public static function getNavigationBadge(): ?string
    {
        return (string) Faq::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2) // Two-column layout
                    ->schema([
                        // Left Column: FAQ Content
                        Forms\Components\Section::make('FAQ Content')
                            ->icon('heroicon-o-question-mark-circle')
                            ->schema([
                                Forms\Components\TextInput::make('question')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter the FAQ question')
                                    ->label('Question')
                                    ->autofocus()
                                    ->columnSpanFull(),
                                Forms\Components\RichEditor::make('answer')
                                    ->required()
                                    ->label('Answer')
                                    ->placeholder('Enter the detailed answer')
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'bulletList',
                                        'orderedList',
                                        'link',
                                        'blockquote',
                                        'h2',
                                        'h3',
                                    ])
                                    ->validationMessages([
                                        'required' => 'The answer is required.',
                                    ])
                                    ->helperText('Use the editor to format the answer with rich text (e.g., bold, lists, headings).')
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-4'])
                            ->columnSpan(1),

                        // Right Column: Metadata
                        Forms\Components\Section::make('Metadata')
                            ->icon('heroicon-o-cog')
                            ->schema([
                                Forms\Components\Toggle::make('status')
                                    ->label('Active')
                                    ->default(true)
                                    ->inline(false)
                                    ->required()
                                    ->helperText('Enable to make this FAQ visible on the frontend.')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('heirarchy_order')
                                    ->required()
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->label('Display Order')
                                    ->placeholder('Enter display order')
                                    ->helperText('Set the order for displaying FAQs (0 = highest priority).')
                                    ->validationMessages([
                                        'required' => 'The order is required.',
                                        'numeric' => 'The order must be a number.',
                                        'min' => 'The order must be at least 0.',
                                    ])
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-4'])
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

                        $index = $livewire->getTableRecords()->search($record);

                        return (($currentPage - 1) * $perPage) + ($index !== false ? $index : 0) + 1;
                    })
                    ->sortable(false)
                    ->alignCenter()
                    ->width(50),
                Tables\Columns\TextColumn::make('question')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(30)
                    ->tooltip(fn($record) => $record->question)
                    ->wrap()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('answer')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn($record) => strip_tags($record->answer))
                    ->html()
                    ->formatStateUsing(fn($state) => strip_tags($state))
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('status')
                    ->formatStateUsing(fn($state) => $state ? 'Active' : 'Inactive')
                    ->badge()
                    ->color(fn($state) => $state ? 'success' : 'danger')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('heirarchy_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->width(80)
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ])
                    ->label('Status'),
                Tables\Filters\Filter::make('heirarchy_order')
                    ->form([
                        Forms\Components\TextInput::make('order_from')
                            ->label('Order From')
                            ->numeric()
                            ->minValue(0),
                        Forms\Components\TextInput::make('order_to')
                            ->label('Order To')
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['order_from'] !== null,
                                fn(Builder $query, $value): Builder => $query->where('heirarchy_order', '>=', $value)
                            )
                            ->when(
                                $data['order_to'] !== null,
                                fn(Builder $query, $value): Builder => $query->where('heirarchy_order', '<=', $value)
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['order_from'] !== null) {
                            $indicators[] = 'Order from: ' . $data['order_from'];
                        }
                        if ($data['order_to'] !== null) {
                            $indicators[] = 'Order to: ' . $data['order_to'];
                        }
                        return $indicators;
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
                        ->requiresConfirmation(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('heirarchy_order', 'asc')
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
            'index' => Pages\ListFaqs::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}
