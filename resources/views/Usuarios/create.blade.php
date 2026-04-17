@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>

    <h1>REGISTRO DE USUARIOS</h1>

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf
        <!-- uso obligatorio para enviar info al controlador -->

        <input type="text" name="nombre" placeholder="Nombre">
        <br><br>

        <input type="email" name="email" placeholder="Correo electrónico">
        <br><br>

        <input type="password" name="password" placeholder="Contraseña">
        <br><br>

        <input type="text" name="telefono" placeholder="Teléfono">
        <br><br>

        <select name="rol">
            <option value="usuario">Usuario</option>
            <option value="admin">Administrador</option>
        </select>
        <br><br>

        <select name="activo">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
        </select>
        <br><br>

        <div>
            <input type="checkbox" name="is_admin" value="1">
            <label>Es administrador</label>
        </div>

        <br><br>

        <button type="submit">Guardar</button>

    </form>

    <br>

    <a href="{{ route('usuarios.index') }}">
        <button>Volver</button>
    </a>

</body>
</html>

@endsection