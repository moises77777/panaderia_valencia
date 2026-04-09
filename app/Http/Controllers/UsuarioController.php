<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = \App\Models\User::with('empleado')->get();
        return response()->json($usuarios);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'role' => 'required|in:jefe,cajera',
            'empleado_id' => 'nullable|exists:empleado,id_empleado',
        ]);

        $usuario = \App\Models\User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'empleado_id' => $request->empleado_id,
        ]);

        return response()->json($usuario, 201);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:jefe,cajera',
            'empleado_id' => 'nullable|exists:empleado,id_empleado',
        ]);

        $usuario = \App\Models\User::findOrFail($id);
        
        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
            'empleado_id' => $request->empleado_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);
        return response()->json($usuario);
    }

    public function destroy(string $id)
    {
        $usuario = \App\Models\User::findOrFail($id);
        
        if ($usuario->role === 'jefe') {
            return response()->json(['error' => 'No se puede eliminar al jefe'], 403);
        }

        $usuario->delete();
        return response()->json(null, 204);
    }
}
