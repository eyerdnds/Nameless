<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nameless</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Nameless 🧢</h1>

        <div>
            <!-- Botones de navegación -->

            @if(auth()->user()->is_admin)
                <a href="{{ route('usuarios.index') }}" class="btn btn-dark">
                    Usuarios
                </a>
            @endif

            <a href="{{ route('gorras.index') }}" class="btn btn-primary">
                Gorras
            </a>

            <a href="{{ route('pedidos.index') }}" class="btn btn-success">
                Pedidos
            </a>

        </div>
    </div>

    <!-- PRODUCTOS API -->
    <h3>Productos</h3>

    <div class="row">
        @foreach($productos ?? [] as $producto)
            <div class="col-md-4 mb-4">
                <div class="card">

                    <img 
                        src="{{ $producto['images'][0] ?? 'https://via.placeholder.com/300x200?text=Sin+imagen' }}" 
                        class="card-img-top"
                        style="height:200px; object-fit:cover;"
                    >

                    <div class="card-body">
                        <h5>{{ $producto['title'] }}</h5>
                        <p>${{ $producto['price'] }}</p>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

</div>

@endsection

</body>
</html>