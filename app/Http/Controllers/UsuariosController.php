<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Usuarios;
use Illuminate\Support\Facades\Http;


class UsuariosController extends Controller
{
    /**
     * Mostrar todos los usuarios
     */
    public function index()
    {
        $usuarios = Usuarios::all();

        $response = Http::get('https://api.escuelajs.co/api/v1/products?limit=9&offset=0');
        $productos = $response->json();

        return view('usuarios.index', compact('usuarios', 'productos'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('usuarios.create');
    }

    /**
     * Guardar en base de datos
     */
    public function store(Request $request)
    {
        Usuarios::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password), // se encripta automáticamente por el cast 'hashed'
            'telefono' => $request->telefono,
            'rol' => $request->rol,
            'activo' => $request->activo
        ]);

        return redirect()->route('usuarios.index');
    }

    public function show(string $id)
    {
        $usuario = Usuarios::findOrFail($id);
        return view('usuarios.show', compact('usuario'));
    }
    
    public function edit($id)
    {
        $usuario = Usuarios::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuarios::findOrFail($id);
        
        $data = $request->all();
        
        
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        } else {
            unset($data['password']); 
        }

        $usuario->update($data);
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado');
    }

    public function destroy($id)
    {
        $usuario = Usuarios::findOrFail($id);
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado');
    }

}
