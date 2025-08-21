<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamMemberResource\Pages;
use App\Models\TeamMember;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Team Members';
    protected static ?string $navigationGroup = 'Settings';

    public static function getNavigationBadge(): ?string
    {
        return (string) TeamMember::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2) // Two-column layout
                    ->schema([
                        // Left Column: Personal Details & Media
                        Forms\Components\Section::make('Personal Details')
                            ->icon('heroicon-o-user')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter the team member\'s name')
                                    ->label('Name')
                                    ->autofocus()
                                    ->rules(['unique:team_members,name,{{resourceId}}'])
                                    ->validationMessages([
                                        'required' => 'The name is required.',
                                        'max' => 'The name must not exceed 255 characters.',
                                        'unique' => 'This name is already in use.',
                                    ])
                                    ->extraAttributes(['class' => 'font-semibold bg-white shadow-sm rounded-lg'])
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('position')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter the team member\'s position')
                                    ->label('Position')
                                    ->validationMessages([
                                        'required' => 'The position is required.',
                                        'max' => 'The position must not exceed 255 characters.',
                                    ])

                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->maxLength(255)
                                    ->placeholder('Enter the team member\'s email')
                                    ->label('Email')
                                    ->validationMessages([
                                        'email' => 'The email must be a valid email address.',
                                        'max' => 'The email must not exceed 255 characters.',
                                    ])

                                    ->columnSpan(1),
                                Forms\Components\Select::make('country')
                                    ->options([
                                        'nepal' => 'Nepal',
                                        'australia' => 'Australia',
                                        'other' => 'Other',
                                    ])
                                    ->default('nepal')
                                    ->required()
                                    ->searchable()
                                    ->placeholder('Select a country')
                                    ->label('Country')
                                    ->validationMessages([
                                        'required' => 'The country is required.',
                                    ])

                                    ->columnSpan(1),
                                Forms\Components\Toggle::make('status')
                                    ->required()
                                    ->label('Active Status')
                                    ->inline(false)
                                    ->default(true)
                                    ->helperText('Enable to make this team member visible.')

                                    ->columnSpan(1),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-4'])
                            ->columnSpan(1),

                        // Right Column: Professional Details & Social Media
                        Forms\Components\Section::make('Professional Details')
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                Forms\Components\RichEditor::make('bio')
                                    ->required()
                                    ->maxLength(1000)
                                    ->placeholder('Write a brief biography of the team member')
                                    ->label('Bio')
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'bulletList',
                                        'orderedList',
                                        'link',
                                    ])
                                    ->validationMessages([
                                        'required' => 'The bio is required.',
                                        'max' => 'The bio must not exceed 1000 characters.',
                                    ])
                                    ->helperText('Use the editor to format the bio with rich text.')

                                    ->columnSpanFull(),
                                Forms\Components\TagsInput::make('specialties')
                                    ->label('Specialties')
                                    ->placeholder('Enter specialties (e.g., Web Development, SEO)')
                                    ->default([])
                                    ->suggestions(['Web Development', 'SEO', 'UI/UX Design', 'Project Management', 'Marketing'])
                                    ->validationMessages([
                                        'array' => 'Specialties must be a valid list of tags.',
                                    ])

                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('experience')
                                    ->maxLength(255)
                                    ->placeholder('Enter years of experience (e.g., 5 years)')
                                    ->label('Experience')
                                    ->validationMessages([
                                        'max' => 'The experience must not exceed 255 characters.',
                                    ])

                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('hierarchy_order')
                                    ->label('Display Order')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->placeholder('Enter display order (0 = highest priority)')
                                    ->helperText('Set the order for displaying team members.')
                                    ->validationMessages([
                                        'required' => 'The order is required.',
                                        'numeric' => 'The order must be a number.',
                                        'min' => 'The order must be at least 0.',
                                    ])

                                    ->columnSpan(1),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-4'])
                            ->columnSpan(1),
                        Forms\Components\Section::make('Media')
                            ->icon('heroicon-o-camera')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('images')
                                    ->collection('images')
                                    ->image()
                                    ->maxFiles(1)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048) // 2MB limit
                                    ->imagePreviewHeight('200')
                                    ->downloadable()
                                    ->openable()
                                    ->imageEditor()
                                    ->label('Profile Photo')
                                    ->helperText('Upload a single profile photo (JPEG, PNG, or WebP, max 2MB).')
                                    ->validationMessages([
                                        'maxFiles' => 'Only one profile photo can be uploaded.',
                                        'maxSize' => 'The profile photo must not exceed 2MB.',
                                        'acceptedFileTypes' => 'Only JPEG, PNG, or WebP images are allowed.',
                                    ])
                                    ->disk('public')
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-4'])
                            ->columnSpan(1),
                        Forms\Components\Section::make('Social Media Links')
                            ->icon('heroicon-o-link')
                            ->schema([
                                Forms\Components\KeyValue::make('social_links')
                                    ->label('Social Media Links')
                                    ->keyLabel('Platform')
                                    ->valueLabel('URL')
                                    ->default([
                                        'facebook' => '',
                                        'instagram' => '',
                                        'twitter' => '',
                                        'linkedin' => '',
                                        'tiktok' => '',
                                    ])
                                    ->rules([
                                        fn($get) => function ($attribute, $value, $fail) use ($get) {
                                            if (!is_array($value)) {
                                                return;
                                            }
                                            $allowedKeys = ['facebook', 'instagram', 'twitter', 'linkedin', 'tiktok'];
                                            foreach ($value as $key => $url) {
                                                if (!in_array(strtolower($key), $allowedKeys)) {
                                                    $fail("The platform key '{$key}' is not allowed. Allowed keys are: " . implode(', ', $allowedKeys) . ".");
                                                }
                                                if ($url && !filter_var($url, FILTER_VALIDATE_URL)) {
                                                    $fail("The URL for '{$key}' must be a valid URL.");
                                                }
                                            }
                                        },
                                    ])
                                    ->helperText('Enter valid URLs for social media platforms.')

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
                        $perPage = (int) ($livewire->getTableRecordsPerPage() ?? 10);
                        $index = $livewire->getTableRecords()->search($record);
                        return (($currentPage - 1) * $perPage) + ($index !== false ? $index : 0) + 1;
                    })
                    ->sortable(false)
                    ->alignCenter()
                    ->width(50)
                    ->color('gray'),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('images')
                    ->collection('images')
                    ->label('Profile Photo')
                    ->limit(1)
                    ->circular()
                    ->width(48)
                    ->height(48)
                    ->defaultImageUrl(fn() => asset('images/placeholder.png'))
                    ->extraImgAttributes(['class' => 'object-cover shadow-sm border border-gray-200']),
                    Tables\Columns\TextColumn::make('name')
                    ->label('Contact Details')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(function ($record) {
                        $email = $record->email ? "<span class='text-xs text-blue-600'>{$record->email}</span>" : '';
                        $position = $record->position ? "<span class='text-xs text-gray-600'>{$record->position}</span>" : '';
                
                        return "
                            <div class='flex flex-col'>
                                <span class='font-semibold'>{$record->name}</span>
                                {$position}
                                {$email}
                            </div>
                        ";
                    })
                    ->html(),
                Tables\Columns\TextColumn::make('specialties')
                    ->label('Specialties')
                    ->searchable()
                    ->formatStateUsing(fn($state) => is_array($state) ? implode(', ', $state) : ($state ?? '-'))
                    ->limit(25)
                    ->tooltip(fn($record) => is_array($record->specialties) ? implode(', ', $record->specialties) : ($record->specialties ?? '-'))
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('experience')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->tooltip(fn($record) => $record->experience ?? 'No Experience')
                    ->getStateUsing(fn($record) => $record->experience ?? 'No Experience')
                    ->wrap()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('hierarchy_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->width(80)
                    ->color('gray'),
                // Tables\Columns\TextColumn::make('social_links')
                //     ->label('Social Media')
                //     ->formatStateUsing(function ($state) {
                //         if (!$state || !is_array($state)) return '-';
                //         $links = [];
                //         foreach ($state as $platform => $url) {
                //             if ($url) {
                //                 $links[] = "<a href='{$url}' target='_blank' class='text-blue-600 underline'>" . ucfirst($platform) . "</a>";
                //             }
                //         }
                //         return $links ? implode(', ', $links) : '-';
                //     })
                //     ->html()
                //     ->wrap()
                //     ->color('gray'),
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
                Tables\Filters\SelectFilter::make('country')
                    ->options([
                        'nepal' => 'Nepal',
                        'australia' => 'Australia',
                        'other' => 'Other',
                    ])
                    ->label('Country')
                    ->placeholder('All Countries')
                    ->multiple(),
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Active Status')
                    ->placeholder('All Statuses')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive'),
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
                Tables\Filters\Filter::make('hierarchy_order')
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
                                fn(Builder $query, $value): Builder => $query->where('hierarchy_order', '>=', $value)
                            )
                            ->when(
                                $data['order_to'] !== null,
                                fn(Builder $query, $value): Builder => $query->where('hierarchy_order', '<=', $value)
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
                    Action::make('changeOrder')
                        ->label('Change Order')
                        ->icon('heroicon-o-arrows-up-down')
                        ->color('warning')
                        ->modalHeading('Update Hierarchy Order')
                        ->modalSubmitActionLabel('Save')
                        ->form([
                            Forms\Components\TextInput::make('hierarchy_order')
                                ->label('Display Order')
                                ->required()
                                ->numeric()
                                ->minValue(0)
                                ->default(fn($record) => $record?->hierarchy_order ?? 0)
                                ->helperText('Set the order for displaying team members (0 = highest priority).'),
                        ])
                        ->action(function (array $data, $record) {
                            $record->update(['hierarchy_order' => $data['hierarchy_order']]);
                        })
                        ->modalWidth('sm'),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('hierarchy_order', 'asc')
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
            'index' => Pages\ListTeamMembers::route('/'),
            'create' => Pages\CreateTeamMember::route('/create'),
            'edit' => Pages\EditTeamMember::route('/{record}/edit'),
        ];
    }
}
