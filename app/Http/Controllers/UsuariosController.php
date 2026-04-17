<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Usuarios;
use Illuminate\Support\Facades\Http;
use App\Mail\AdminAvisoMail;
use Illuminate\Support\Facades\Mail;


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
            'activo' => $request->activo,
            'is_admin' => $request->has('is_admin')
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
        
        return redirect()->route('usuarios.index')->with('success', '¡El usuario fue actualizado correctamente!');
    }

    public function destroy($id)
    {
        try {
            $usuario = Usuarios::findOrFail($id);
            
            // Prohibir la eliminación de la cuenta actual
            if (auth()->user()->id == $id) {
                // ALERTA DE ERROR (Roja) - Regla de negocio
                return redirect()->route('usuarios.index')->with('error', 'Acción denegada: No puedes eliminar tu propia cuenta mientras estás en sesión.');
            }

            $usuario->delete();
            
            // Al borrar el usuario
            return redirect()->route('usuarios.index')->with('warning', 'El usuario ha sido eliminado del sistema definitivamente.');

        } catch (\Exception $e) {
            // si falla la base de datos
            return redirect()->route('usuarios.index')->with('error', 'Ocurrió un error inesperado al intentar eliminar el usuario.');
        }
    }

    public function enviarNotificacion($id)
    {
        try {
            $usuario = Usuarios::findOrFail($id);
            
            $asunto = "Actualización del Sistema";
            $mensaje = "Te notificamos que hay nuevos cambios y promociones en la tienda. ¡Entra a revisar!";

            Mail::to($usuario->email)->send(new AdminAvisoMail($usuario, $asunto, $mensaje));

            return redirect()->route('usuarios.index')
                ->with('success', 'Aviso enviado correctamente a ' . $usuario->email);

        } catch (\Exception $e) {
            return redirect()->route('usuarios.index')
                ->with('error', 'Fallo al enviar el correo. Revisa la conexión.' . $e->getMessage());
        }
    }

}
