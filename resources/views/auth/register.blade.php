<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>
     @extends('layouts.app')   
     @section('content')

     <h1>REGISTRO DE USUARIO</h1>

     @if ($errors->any())
    <div style="color:red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

     <form action="{{ route('registro.store') }}" method="POST">

        @csrf
        <input type="text" name ="name" placeholder="Nombre" class="form-control" required>
        <br>
        <input type="email" name ="email" placeholder="Correo" class="form-control" required>
        <br>
        <input type="text" name ="phone" placeholder="Teléfono" class="form-control" required>
        <br>
        <input type="password" name ="password" placeholder="Contraseña" class="form-control" required>
        <br>
        <input type="password" name ="password_confirmation" placeholder="Confirmar Contraseña" class="form-control" required>
        <br>

        <div>
            <input type="checkbox" name="is_admin" value="1">
            <label>Es administrador</label>
        </div>

        <button type="submit" class="btn btn-primary"> Guardar </button>

     </form>

     @endsection
</body>
</html>