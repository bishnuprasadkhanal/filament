<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static ?string $navigationLabel = 'Site Settings';
    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General Settings')
                    ->icon('heroicon-o-building-office')
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->required()
                            ->maxLength(255)
                            ->label('Company Name')
                            ->placeholder('Enter the name of your company')
                            ->autofocus()
                            ->extraAttributes(['class' => 'font-semibold bg-white shadow-sm rounded-lg'])
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255)
                            ->label('Email')
                            ->placeholder('Enter the contact email for the company')
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('phone')
                            ->maxLength(255)
                            ->label('Phone')
                            ->placeholder('Enter the contact phone number (e.g., +1 123-456-7890)')
                            ->tel()
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('location')
                            ->maxLength(255)
                            ->label('Location')
                            ->placeholder('Enter the company address')
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('map')
                            ->label('Map URL')
                            ->placeholder('Enter the Google Maps URL (e.g., https://maps.google.com/...)')
                            ->url()
                                ->validationMessages([
                                'url' => 'The map URL must be a valid URL.',
                            ])
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                            ->columnSpan(2),
                        Forms\Components\KeyValue::make('social_links')
                            ->label('Social Media')
                            ->keyLabel('Platform')
                            ->valueLabel('URL')
                            ->helperText('Allowed platforms: facebook, instagram, twitter, linkedin, tiktok (lowercase). URLs must be valid.')
                            ->default([
                                'facebook' => '',
                                'instagram' => '',
                                'twitter' => '',
                                'linkedin' => '',
                                'tiktok' => '',
                            ])
                            ->nullable()
                            ->disableDeletingRows()
                            // ->rules([
                            //     fn($get) => function ($attribute, $value, $fail) use ($get) {
                            //         if (!is_array($value)) {
                            //             return;
                            //         }
                            //         $allowedKeys = ['facebook', 'instagram', 'twitter', 'linkedin', 'tiktok'];
                            //         foreach ($value as $key => $url) {
                            //             if (!in_array(strtolower($key), $allowedKeys)) {
                            //                 $fail("The platform key '{$key}' is not allowed. Allowed keys are: " . implode(', ', $allowedKeys) . ".");
                            //             }
                            //             if ($url && !filter_var($url, FILTER_VALIDATE_URL)) {
                            //                 $fail("The URL for '{$key}' must be a valid URL.");
                            //             }
                            //         }
                            //     },
                            // ])
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-4']),

                Forms\Components\Section::make('Media')
                    ->icon('heroicon-o-camera')
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('logo')
                            ->collection('logo')
                            ->image()
                            ->maxFiles(1)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048) // 2MB limit
                            ->imagePreviewHeight('200')
                            ->downloadable()
                            ->openable()
                            ->imageEditor()
                            ->label('Site Logo')
                            ->helperText('Upload a logo for the site (JPEG, PNG, or WebP, max 2MB).')
                            ->validationMessages([
                                'maxFiles' => 'Only one logo can be uploaded.',
                                'maxSize' => 'The logo must not exceed 2MB.',
                                'acceptedFileTypes' => 'Only JPEG, PNG, or WebP images are allowed.',
                            ])
                            ->columnSpan(1),
                        Forms\Components\SpatieMediaLibraryFileUpload::make('favicon')
                            ->collection('favicon')
                            ->image()
                            ->maxFiles(1)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/x-icon', 'image/webp'])
                            ->maxSize(2048) // 2MB limit
                            ->imagePreviewHeight('100')
                            ->downloadable()
                            ->openable()
                            ->imageEditor()
                            ->label('Favicon')
                            ->helperText('Upload a favicon for the site (JPEG, PNG, ICO, or WebP, max 2MB).')
                            ->validationMessages([
                                'maxFiles' => 'Only one favicon can be uploaded.',
                                'maxSize' => 'The favicon must not exceed 2MB.',
                                'acceptedFileTypes' => 'Only JPEG, PNG, ICO, or WebP images are allowed.',
                            ])
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-4']),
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
                    ->sortable(false)
                    ->alignCenter()
                    ->width(50)
                    ->color('gray'),
                Tables\Columns\TextColumn::make('company_name')
                    ->label('Company Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(25)
                    ->tooltip(fn($record) => $record->company_name)
                    ->wrap()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->tooltip(fn($record) => $record->email)
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->tooltip(fn($record) => $record->phone)
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('location')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->tooltip(fn($record) => $record->location)
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('map')
                    ->label('Map')
                    ->formatStateUsing(fn($state) => $state ? "<a href='{$state}' target='_blank' class='text-blue-600 underline'>View Map</a>" : '-')
                    ->html()
                    ->sortable()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('social_links')
                    ->label('Social Media')
                    ->formatStateUsing(function ($state) {
                        if (!$state || !is_array($state)) return '-';
                        $links = [];
                        foreach ($state as $platform => $url) {
                            if ($url) {
                                $links[] = "<a href='{$url}' target='_blank' class='text-blue-600 underline'>" . ucfirst($platform) . "</a>";
                            }
                        }
                        return $links ? implode(', ', $links) : '-';
                    })
                    ->html()
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('logo')
                    ->collection('logo')
                    ->label('Logo')
                    ->limit(1)
                    ->circular()
                    ->width(48)
                    ->height(48)
                    ->defaultImageUrl(fn() => asset('images/placeholder.png'))
                    ->extraImgAttributes(['class' => 'object-cover shadow-sm border border-gray-200']),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('favicon')
                    ->collection('favicon')
                    ->label('Favicon')
                    ->limit(1)
                    ->circular()
                    ->width(32)
                    ->height(32)
                    ->defaultImageUrl(fn() => asset('images/placeholder.png'))
                    ->extraImgAttributes(['class' => 'object-cover shadow-sm border border-gray-200']),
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
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from'] !== null) {
                            $indicators[] = 'Created from: ' . $data['created_from'];
                        }
                        if ($data['created_until'] !== null) {
                            $indicators[] = 'Created until: ' . $data['created_until'];
                        }
                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->icon('heroicon-o-eye')
                        ->color('gray')
                        ->modalHeading(fn($record) => 'View Site Setting: ' . $record->company_name)
                        ->modalContent(function ($record) {
                            return view('filament.resources.site-setting-resource.view', [
                                'record' => $record,
                            ]);
                        })
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Close')
                        ->modalWidth('2xl'), // Larger modal for content
                    Tables\Actions\EditAction::make()
                        ->icon('heroicon-o-pencil')
                        ->color('primary'),
                    Tables\Actions\DeleteAction::make()
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation(),
                ])
                    ->button()
                    ->label('Actions')
                    ->color('gray')
                    ->icon('heroicon-o-cog'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->persistFiltersInSession()
            ->persistSortInSession()
            ->recordAction(null); // Disable row click redirect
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
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}