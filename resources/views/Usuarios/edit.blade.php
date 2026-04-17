@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Editar Usuario - Nameless</title>
</head>
<body>
    <h1>Editar Usuario: {{ $usuario->nombre }}</h1>

    <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
        @csrf
        @method('PUT') 
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $usuario->nombre }}"> <br><br>

        <label>Correo:</label>
        <input type="email" name="email" value="{{ $usuario->email }}"> <br><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="{{ $usuario->telefono }}"> <br><br>

        <label>Rol:</label>
        <select name="rol">
            <option value="usuario" {{ $usuario->rol == 'usuario' ? 'selected' : '' }}>Usuario</option>
            <option value="admin" {{ $usuario->rol == 'admin' ? 'selected' : '' }}>Administrador</option>
        </select> <br><br>

        <div>
            <input type="checkbox" name="is_admin" value="1"
                {{ $usuario->is_admin ? 'checked' : '' }}>
            <label>Es administrador</label>
        </div>
        <br><br>
        
        <button type="submit">Guardar Cambios</button>
        <a href="{{ route('usuarios.index') }}">Cancelar</a>
        
    </form>
    
</body>
</html>

@endsection