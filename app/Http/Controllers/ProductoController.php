<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = \App\Models\Producto::with('materiasPrimas')->get();
        return response()->json($productos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_pan' => 'required|string|max:100',
            'precio' => 'required|numeric',
            'stock_disponible' => 'required|integer',
            'imagen' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->storeAs('public/productos', $nombreImagen);
            $data['imagen'] = $nombreImagen;
        }

        $producto = \App\Models\Producto::create($data);
        return response()->json($producto, 201);
    }

    public function show(string $id)
    {
        $producto = \App\Models\Producto::with('materiasPrimas')->findOrFail($id);
        return response()->json($producto);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre_pan' => 'required|string|max:100',
            'precio' => 'required|numeric',
            'stock_disponible' => 'required|integer',
            'imagen' => 'nullable|image|max:2048',
        ]);

        $producto = \App\Models\Producto::findOrFail($id);
        $data = $request->all();
        
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->storeAs('public/productos', $nombreImagen);
            $data['imagen'] = $nombreImagen;
        }

        $producto->update($data);
        return response()->json($producto);
    }

    public function destroy(string $id)
    {
        $producto = \App\Models\Producto::findOrFail($id);
        $producto->delete();
        return response()->json(null, 204);
    }

    public function restoreStock()
    {
        $productos = \App\Models\Producto::all();
        foreach ($productos as $producto) {
            if ($producto->stock_inicial > 0) {
                $producto->stock_disponible = $producto->stock_inicial;
                $producto->save();
            }
        }
        return response()->json(['message' => 'Stock restaurado exitosamente']);
    }
}
