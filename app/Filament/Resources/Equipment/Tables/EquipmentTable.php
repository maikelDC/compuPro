<?php

namespace App\Filament\Resources\Equipment\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EquipmentTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->rowIndex(),
                TextColumn::make('type')
                    ->label(__('Type'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('brand')
                    ->label(__('Brand'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('model')
                    ->label(__('Model'))
                    ->searchable(),
                TextColumn::make('client.name')
                    ->label(__('Client'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('Updated At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('Type'))
                    ->options([
                        'laptop' => 'Laptop',
                        'desktop' => 'Desktop',
                        'tablet' => 'Tablet',
                        'smartphone' => 'Smartphone',
                        'other' => 'Otros',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                 DeleteAction::make()
                ->button()
                ->color('danger')
                 ->successNotification
                    (Notification::make()
                ->title('Eliminado exitosamente')
                ->body('Ha sido eliminado.')
                ->success()
                     ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
