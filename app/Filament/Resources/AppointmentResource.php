<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use App\Notifications\AppointmentStatusChanged;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationLabel = 'Appointments';
    protected static ?string $navigationGroup = 'Booking & Enquiry';
    protected static bool $shouldRegisterNavigation = false;



    public static function getNavigationBadge(): ?string
    {
        return (string) Appointment::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Appointment Details')
                    ->icon('heroicon-o-calendar')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter the customer\'s name')
                                    ->label('Name')
                                    ->autofocus()
                                    ->validationMessages([
                                        'required' => 'The name is required.',
                                        'max' => 'The name must not exceed 255 characters.',
                                    ])
                                    ->helperText('Enter the full name of the customer.')
                                    ->extraAttributes(['class' => 'font-semibold bg-white shadow-sm rounded-lg'])
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter the customer\'s email')
                                    ->label('Email')
                                    ->validationMessages([
                                        'required' => 'The email is required.',
                                        'email' => 'The email must be a valid email address.',
                                        'max' => 'The email must not exceed 255 characters.',
                                    ])
                                    ->helperText('Enter a valid email address for contact.')
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('phone')
                                    ->tel()
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Enter the customer\'s phone number (e.g., +1 123-456-7890)')
                                    ->label('Phone')
                                    ->validationMessages([
                                        'required' => 'The phone number is required.',
                                        'max' => 'The phone number must not exceed 255 characters.',
                                    ])
                                    ->helperText('Enter the phone number in a standard format.')
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpan(1),
                                Forms\Components\Select::make('service_id')
                                    ->relationship('service', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Select a service')
                                    ->label('Service')
                                    ->validationMessages([
                                        'required' => 'The service is required.',
                                    ])
                                    ->helperText('Select the service requested by the customer.')
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpan(1),
                                Forms\Components\DatePicker::make('preferred_date')
                                    ->required()
                                    ->minDate(now())
                                    ->placeholder('Select the preferred date')
                                    ->label('Preferred Date')
                                    ->validationMessages([
                                        'required' => 'The preferred date is required.',
                                        'min' => 'The preferred date cannot be in the past.',
                                    ])
                                    ->helperText('Choose a future date for the appointment.')
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpan(1),
                                Forms\Components\TimePicker::make('preferred_time')
                                    ->required()
                                    ->placeholder('Select the preferred time')
                                    ->label('Preferred Time')
                                    ->validationMessages([
                                        'required' => 'The preferred time is required.',
                                    ])
                                    ->helperText('Select a suitable time slot.')
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpan(1),
                                Forms\Components\Select::make('consultation_type')
                                    ->options([
                                        'virtual' => 'Virtual',
                                        'in_person' => 'In-Person',
                                    ])
                                    ->required()
                                    ->default('virtual')
                                    ->placeholder('Select medium')
                                    ->label('Medium')
                                    ->validationMessages([
                                        'required' => 'The medium is required.',
                                    ])
                                    ->helperText('Choose the consultation medium.')
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpan(1),
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'cancelled' => 'Cancelled',
                                        'approved' => 'Approved',
                                        'completed' => 'Completed',
                                    ])
                                    ->required()
                                    ->default('pending')
                                    ->placeholder('Select status')
                                    ->label('Status')
                                    ->validationMessages([
                                        'required' => 'The status is required.',
                                    ])
                                    ->helperText('Set the current status of the appointment.')
                                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\RichEditor::make('message')
                            ->required()
                            ->maxLength(1000)
                            ->placeholder('Enter the customer\'s message')
                            ->label('Message')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                            ])
                            ->minHeight(200)
                            ->validationMessages([
                                'required' => 'The message is required.',
                                'max' => 'The message must not exceed 1000 characters.',
                            ])
                            ->helperText('Use the editor to format the customer\'s message with rich text.')
                            ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg'])
                            ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->sortable(),
                // Tables\Columns\TextColumn::make('service.name')
                //     ->label('Service')
                //     ->searchable()
                //     ->sortable()
                //     ->limit(25)
                //     ->tooltip(fn($record) => $record->service ? $record->service->name : 'No Service')
                //     ->getStateUsing(fn($record) => $record->service ? $record->service->name : 'No Service')
                //     ->wrap()
                //     ->color('gray'),
                Tables\Columns\TextColumn::make('preferred_date')
                    ->date('d M Y')
                    ->sortable()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('preferred_time')
                    ->formatStateUsing(fn($state) => $state ? date('h:i A', strtotime($state)) : '-')
                    ->sortable()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('consultation_type')
                    ->searchable()
                    ->label('Medium')
                    ->formatStateUsing(fn($state) => ucfirst(str_replace('_', ' ', $state)))
                    ->badge()
                    ->color(fn($state) => $state === 'virtual' ? 'info' : 'success')
                    ->alignCenter(),
                // Tables\Columns\TextColumn::make('message')
                //     ->searchable()
                //     ->limit(25)
                //     ->tooltip(fn($record) => strip_tags($record->message))
                //     ->html()
                //     ->formatStateUsing(fn($state) => strip_tags($state))
                //     ->wrap()
                //     ->color('gray'),
                Tables\Columns\TextColumn::make('status')
                    ->searchable()
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        'approved' => 'success',
                        'completed' => 'info',
                        default => 'secondary',
                    })
                    ->alignCenter(),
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
                    ->options([
                        'pending' => 'Pending',
                        'cancelled' => 'Cancelled',
                        'approved' => 'Approved',
                        'completed' => 'Completed',
                    ])
                    ->label('Status')
                    ->placeholder('All Statuses')
                    ->multiple(),
                Tables\Filters\SelectFilter::make('consultation_type')
                    ->options([
                        'virtual' => 'Virtual',
                        'in_person' => 'In-Person',
                    ])
                    ->label('Medium')
                    ->placeholder('All Mediums')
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
                Tables\Filters\SelectFilter::make('service_id')
                    ->relationship('service', 'name')
                    ->label('Service')
                    ->placeholder('All Services')
                    ->multiple(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('view_details')
                        ->label('View Details')
                        ->icon('heroicon-o-eye')
                        ->color('gray')
                        ->modalHeading(fn($record) => 'Appointment Details for ' . $record->name)
                        ->modalContent(fn($record) => view('filament.resources.appointment-resource.view-details-modal', [
                            'record' => $record->load('service'),
                        ]))
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Close')
                        ->modalWidth('2xl'),
                    Tables\Actions\Action::make('change_status')
                        ->label('Change Status')
                        ->icon('heroicon-o-arrow-path')
                        ->color('warning')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->options([
                                    'pending' => 'Pending',
                                    'cancelled' => 'Cancelled',
                                    'approved' => 'Approved',
                                    'completed' => 'Completed',
                                ])
                                ->required()
                                ->placeholder('Select status')
                                ->label('Status')
                                ->helperText('Update the appointment status.')
                                ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg']),
                        ])
                        ->action(function (Appointment $record, array $data) {
                            $oldStatus = $record->status;
                            $newStatus = $data['status'];

                            if ($oldStatus !== $newStatus) {
                                $record->update(['status' => $newStatus]);

                                // Uncomment and configure if notifications are needed
                                /*
                                if (in_array($newStatus, ['cancelled', 'approved'])) {
                                    $customer = new \stdClass();
                                    $customer->email = $record->email;
                                    $customer->notify(new AppointmentStatusChanged($record, $newStatus));

                                    $admin = new \stdClass();
                                    $admin->email = 'admin@example.com';
                                    $admin->notify(new AppointmentStatusChanged($record, $newStatus));
                                }
                                */

                                Notification::make()
                                    ->title('Status Updated')
                                    ->success()
                                    ->body("Appointment status changed to {$newStatus}.")
                                    ->send();
                            }
                        })
                        ->modalWidth('sm'),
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
            ->persistSortInSession()
            ->recordAction(null); // Disable row click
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
            'index' => Pages\ListAppointments::route('/'),
        ];
    }
}
