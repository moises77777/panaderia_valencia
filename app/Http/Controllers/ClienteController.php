<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = \App\Models\Cliente::all();
        return response()->json($clientes);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
        ]);

        $cliente = \App\Models\Cliente::create($request->all());
        return response()->json($cliente, 201);
    }

    public function show(string $id)
    {
        $cliente = \App\Models\Cliente::findOrFail($id);
        return response()->json($cliente);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
        ]);

        $cliente = \App\Models\Cliente::findOrFail($id);
        $cliente->update($request->all());
        return response()->json($cliente);
    }

    public function destroy(string $id)
    {
        $cliente = \App\Models\Cliente::findOrFail($id);
        $cliente->delete();
        return response()->json(null, 204);
    }
}
