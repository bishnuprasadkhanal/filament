<?php

namespace App\Filament\Resources;

use App\Enums\TestimonialStatusEnum;
use App\Filament\Resources\TestimonialResource\Pages;
use App\Filament\Resources\TestimonialResource\RelationManagers;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationLabel = 'Testimonials';
    protected static ?string $navigationGroup = 'Education';

    public static function getNavigationBadge(): ?string
    {
        return (string) Testimonial::count();
    }

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Grid::make(2) // Two-column layout
                ->schema([
                    // Left Column: Testimonial Content
                    Forms\Components\Section::make('Testimonial Content')
                        ->icon('heroicon-o-pencil-square')
                        ->schema([
                            Forms\Components\Hidden::make('uuid')
                                ->default(fn() => (string) Str::uuid())
                                ->dehydrated(true),
                            Forms\Components\TextInput::make('name')
                                ->required()
                                ->maxLength(255)
                                ->placeholder('Enter the name of the person')
                                ->label('Name')
                                ->autofocus()
                                ->extraAttributes(['class' => 'font-semibold'])
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('custom_fields.company')
                                ->maxLength(255)
                                ->placeholder('Enter the company name')
                                ->label('Company')
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('custom_fields.position')
                                ->maxLength(255)
                                ->placeholder('Enter the job position')
                                ->label('Position')
                                ->columnSpan(1),
                            Forms\Components\Textarea::make('message')
                                ->required()
                                ->placeholder('Write the testimonial message')
                                ->label('Message')
                                ->rows(4)
                                ->columnSpanFull(),
                            Forms\Components\Select::make('status')
                                ->label('Status')
                                ->options(
                                    collect(TestimonialStatusEnum::cases())
                                        ->mapWithKeys(fn($case) => [$case->value => ucfirst($case->value)])
                                        ->toArray()
                                )
                                ->default(TestimonialStatusEnum::PENDING->value)
                                ->required()
                                ->searchable()
                                ->helperText('Set the approval status of the testimonial')
                                ->columnSpan(1), // Half width
                            Forms\Components\DatePicker::make('submitted_date')
                                ->label('Submitted Date')
                                ->nullable()
                                ->default(now())
                                ->placeholder('Select the submission date')
                                ->helperText('Set the date the testimonial was submitted (optional)')
                                ->displayFormat('d M Y')
                                ->columnSpan(1), // Half width
                        ])
                        ->collapsible()
                        ->columnSpan(1),
                    // Right Column: Metadata & Image
                    Forms\Components\Section::make('Metadata & Image')
                        ->icon('heroicon-o-camera')
                        ->schema([
                            Forms\Components\SpatieMediaLibraryFileUpload::make('images')
                                ->label('Profile Image')
                                ->collection('images')
                                ->image()
                                ->maxSize(5120) // 5MB max file size
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                                ->imagePreviewHeight(150)
                                ->downloadable()
                                ->openable()
                                ->helperText('Upload a profile image (JPEG, PNG, GIF, or WebP, max 5MB).')
                                ->columnSpanFull(),
                            Forms\Components\Select::make('rating')
                                ->required()
                                ->label('Rating')
                                ->options([
                                    1 => '1 Star',
                                    2 => '2 Stars',
                                    3 => '3 Stars',
                                    4 => '4 Stars',
                                    5 => '5 Stars',
                                ])
                                ->default(5)
                                ->searchable()
                                ->placeholder('Select a rating')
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
                    ->label('Image')
                    ->collection('images')
                    ->limit(1)
                    ->circular()
                    ->width(48)
                    ->height(48)
                    ->defaultImageUrl(fn() => asset('images/placeholder.png'))
                    ->extraImgAttributes(['class' => 'object-cover shadow-sm border border-gray-200']),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(25)
                    ->tooltip(fn($record) => $record->name)
                    ->wrap()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('custom_fields.company')
                    ->label('Company')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->tooltip(fn($record) => $record->custom_fields['company'] ?? '')
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('custom_fields.position')
                    ->label('Position')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->tooltip(fn($record) => $record->custom_fields['position'] ?? '')
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('message')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn($record) => $record->message)
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn($state) => str_repeat('⭐', $state))
                    ->sortable()
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('status')
                    ->formatStateUsing(fn($state) => ucfirst($state))
                    ->sortable()
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('submitted_date')
                    ->label('Submitted Date')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->multiple()
                    ->query(fn(Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? [],
                        fn(Builder $query, $value) => $query->where('status', $value)
                    )),
                Tables\Filters\Filter::make('submitted_date')
                    ->form([
                        Forms\Components\DatePicker::make('submitted_from')
                            ->label('Submitted From'),
                        Forms\Components\DatePicker::make('submitted_until')
                            ->label('Submitted Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['submitted_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('submitted_date', '>=', $date)
                            )
                            ->when(
                                $data['submitted_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('submitted_date', '<=', $date)
                            );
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
                        }),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('approve')
                        ->label('Approve Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn($records) => $records->each->update(['status' => 'approved']))
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('reject')
                        ->label('Reject Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn($records) => $records->each->update(['status' => 'rejected']))
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-pause-circle')
                        ->color('warning')
                        ->action(fn($records) => $records->each->update(['status' => 'pending']))
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(function ($records) {
                            foreach ($records as $record) {
                                $record->clearMediaCollection('images');
                            }
                        }),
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}