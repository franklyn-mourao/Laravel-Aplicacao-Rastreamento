<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Etapa;
use App\Http\Requests\StoreEtapaRequest;
use App\Models\Frete;
use App\Enums\FreteStatus;
use Symfony\Component\HttpFoundation\JsonResponse;

class EtapaController extends Controller
{
    public function store(StoreEtapaRequest $request): Etapa|JsonResponse
    {
        $frete = Frete::find($request->frete_id);

        if($frete->status == FreteStatus::ENTREGUE) {
            return response()->json(['error' => 'Não é possível adicionar etapas a um frete entregue.'], 400);
        }

        $etapa = Etapa::create($request->all());

        $tipoFreteStatus = FreteStatus::fromName($request->tipo_etapa);
        $frete->update(['status' => $tipoFreteStatus]);
        return $etapa;
    }
}
