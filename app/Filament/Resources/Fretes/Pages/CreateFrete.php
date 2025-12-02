<?php

namespace App\Filament\Resources\Fretes\Pages;

use App\Enums\FreteStatus;
use App\Filament\Resources\Fretes\FreteResource;
use Filament\Resources\Pages\CreateRecord;
use App\Helpers;
use App\Models\Frete;

class CreateFrete extends CreateRecord
{
    protected static string $resource = FreteResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Gerar código de rastreio único
        $data['codigo_rastreio'] = Helpers::geraCodigoRastreioUnico();

        // Definir status padrão como "Em Trânsito"
        $data['status'] = FreteStatus::EM_TRANSITO;

        return $data;
    }
}
