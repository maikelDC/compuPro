<?php

namespace App\Filament\Resources\Equipment\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EquipmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('client_id')
                    ->label(__('Client'))
                    ->relationship('client', 'name')                
                    ->required()
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label(__('Name'))
                            ->required()
                            ->maxLength(50),
                        TextInput::make('email')
                            ->label(__('Email'))
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label(__('Phone'))
                            ->tel()
                            ->required()
                            ->maxLength(15),    
                    ]),
                Select::make('type')
                    ->label(__('Type'))
                    ->required()
                    ->options([
                        'laptop' => 'Laptop',
                        'desktop' => 'Desktop',
                        'tablet' => 'Tablet',
                        'smartphone' => 'Smartphone',
                        'other' => 'Otros',
                    ]),
                TextInput::make('brand')
                    ->label(__('Brand'))
                    ->required()
                    ->maxLength(15),
                TextInput::make('model')
                    ->label(__('Model'))
                    ->required()
                    ->maxLength(20),
            ]);
    }
}
