<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreClienteRequest;
use App\Models\Cliente;


class ClienteController extends Controller
{
    public function store(StoreClienteRequest $request): Cliente
    {

        $cliente = Cliente::create($request->all());
        // Lógica para armazenar um novo cliente
       return $cliente;
    }
}
