<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactUsResource\Pages;
use App\Models\ContactUs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactUsResource extends Resource
{
    protected static ?string $model = ContactUs::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone-arrow-down-left';

    protected static ?string $navigationGroup = 'Booking & Enquiry';
    protected static ?string $navigationLabel = 'Contact Us';
    protected static ?string $pluralLabel = 'Contact Us';

    public static function getNavigationBadge(): ?string
    {
        return (string) ContactUs::count();
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->disabled(fn ($context) => $context === 'view'),
                Forms\Components\TextInput::make('uuid')
                    ->label('UUID')
                    ->required()
                    ->maxLength(36)
                    ->disabled(fn ($context) => $context === 'view'),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->disabled(fn ($context) => $context === 'view'),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->required()
                    ->maxLength(255)
                    ->disabled(fn ($context) => $context === 'view'),
                Forms\Components\TextInput::make('subject')
                    ->maxLength(255)
                    ->default(null)
                    ->disabled(fn ($context) => $context === 'view'),
                Forms\Components\Textarea::make('message')
                    ->required()
                    ->columnSpanFull()
                    ->disabled(fn ($context) => $context === 'view'),
                Forms\Components\Toggle::make('status')
                    ->label('Resolved')
                    ->inline(false)
                    ->disabled(fn ($context) => $context === 'view'),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\IconColumn::make('status')
                    ->boolean()
                    ->label('Resolved'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Resolved')
                    ->trueLabel('Resolved')
                    ->falseLabel('Unresolved'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalHeading(fn ($record) => "Contact Details: {$record->name}")
                    ->form(fn (Form $form) => static::form($form)),
                Tables\Actions\Action::make('resolve')
                    ->label('Mark as Resolved')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function ($record) {
                        $record->update(['status' => true]);
                        \Filament\Notifications\Notification::make()
                            ->title('Success')
                            ->body('The contact has been marked as resolved.')
                            ->success()
                            ->send();
                    })
                    ->visible(fn ($record) => ! $record->status),
                // Tables\Actions\Action::make('respond')
                //     ->label('Respond')
                //     ->icon('heroicon-o-envelope')
                //     ->color('primary')
                //     ->form([
                //         Forms\Components\Textarea::make('response')
                //             ->label('Response Message')
                //             ->required(),
                //     ])
                //     ->action(function ($record, array $data) {
                //         // \Illuminate\Support\Facades\Mail::to($record->email)->send(
                //         //     new \App\Mail\ContactResponse($record, $data['response'])
                //         // );
                //         $record->update(['status' => true]);
                //         \Filament\Notifications\Notification::make()
                //             ->title('Success')
                //             ->body('Response sent and marked as resolved.')
                //             ->success()
                //             ->send();
                //     }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactUs::route('/'),
            'view' => Pages\ViewContactUs::route('/{record}'),
        ];
    }
}