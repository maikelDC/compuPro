<?php

namespace App\Filament\Resources\Equipment\Pages;

use App\Filament\Resources\Equipment\EquipmentResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateEquipment extends CreateRecord
{
    protected static string $resource = EquipmentResource::class;

       protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

     protected function getCreatedNotification(): ?Notification
    {
        return null;
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('Registrado exitosamente')
            ->body('El equipo ha sido Registrado.')
            ->success()
            ->send();
    }

     protected function getFormActions(): array
    {
        return [
          
            $this->getCreateFormAction()
              ->label('Registrar'),
          
             // $this->getCreateAnotherFormAction()
              //->label('Registrar y crear otra'), 
          
              $this->getCancelFormAction()
              ->label('Cancelar')
              ->color('danger'), 
        ];
    }
}
