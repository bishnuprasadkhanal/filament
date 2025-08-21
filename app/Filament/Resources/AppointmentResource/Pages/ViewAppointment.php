<?php

namespace App\Filament\Resources\AppointmentResource\Pages;

use App\Filament\Resources\AppointmentResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms\Form;
use Filament\Forms\Components;

class ViewAppointment extends ViewRecord
{
    protected static string $resource = AppointmentResource::class;

    public function form(Form $form): Form
    {
        return $form->schema([
            Components\Section::make('Appointment Details')
            ->schema([
                Components\TextInput::make('name')->label('Full Name')->disabled(),
                Components\TextInput::make('email')->label('Email Address')->disabled(),
                Components\TextInput::make('phone')->label('Phone Number')->disabled(),
                Components\TextInput::make('service.name')  
                    ->label('Service')
                    ->disabled(),
                Components\TextInput::make('consultation_type')->label('Consultation Type')->disabled(),
                Components\DatePicker::make('preferred_date')->label('Preferred Date')->disabled(),
                Components\TextInput::make('preferred_time')->label('Preferred Time')->disabled(),
                Components\Textarea::make('message')->label('Message')->disabled(),
                Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'cancelled' => 'Cancelled',
                        'approved' => 'Approved',
                        'completed' => 'Completed',
                    ])
                    ->disabled(),
            ]),
        ]);
    }
}
