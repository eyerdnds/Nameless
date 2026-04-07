<?php

namespace App\Http\Controllers;

use App\Models\Usuarios;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginMail;

class AuthController extends Controller
{
    public function registerForm(){
        return view('auth.register');
    }

    //Método para guardar información del usuario en la BASE DE DATOS  
    public function register(Request $request){

        // Recabar la información desde el formulario
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|confirmed|min:8'    
        ]);

        // Guardar la información en la base de datos
        $user = Usuarios::create([
            'nombre' => $request->name,
            'email' => $request->email,
            'telefono' => $request->phone,
            'password' => Hash::make($request->password),
            'rol' => 'usuario',
            'activo' => 1,
            'is_admin' => $request->has('is_admin'),
        ]);

        // Iniciar sesión de forma automática
        Auth::login($user);

        return redirect()->route('home');

    }

    // Metodo para regresar vista de inicio de sesión
    public function loginForm(){
        return view('auth.login');
    }

    // Método para iniciar sesión
    public function login(Request $request){

        
        //Validar los valores del formulario
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Realizar intento de inicio de sesión
        if(Auth::attempt($data)){
            // Obtener información de la sesión y generar sus credenciales
            $request -> session()->regenerate();

            $user = Auth::user();
            Mail::to('pbjo231105@upemor.edu.mx')->send(new LoginMail($user));
            // Redireccionar al usuario con su sesión iniciada
            return redirect()->route('home');
        } 

        // Si los datos estan mal se manda un mensaje de error
        return back()->withErrors([
            'email' => 'Datos incorrectos',
        ]);

    }

    //Método para cerrar sesión e validar las credenciales
    public function logout(Request $request){

        // Cerrar sesión
        Auth::logout();

        // Cierre de credenciales en las sesiones
        $request -> session() -> invalidate();
        $request -> session() -> regenerateToken();

        return redirect('/acceso');

    }

    //Método para mostrar el dashboard del administrador
    public function adminDashboard(){
        return view('admin.dashboard');
    }

}
