@extends('layouts.app')

@section('content')

<h2>Gestión de Gorras</h2>

<a href="{{ route('gorras.create') }}" class="btn btn-primary mb-3">
    Nueva Gorra
</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach($gorras as $gorra)
                <tr>

                    <!-- IMAGEN -->
                    <td>
                        <img 
                            src="{{ $gorra->imagen ?? 'https://via.placeholder.com/100x100?text=Sin+imagen' }}"
                            alt="Gorra"
                            width="80"
                            height="80"
                            style="object-fit: cover; border-radius:8px;"
                            
                        >
                    </td>

                    <!-- DATOS -->
                    <td>{{ $gorra->nombre }}</td>
                    <td>${{ $gorra->precio }}</td>
                    <td>{{ $gorra->stock }}</td>

                    <!-- ACCIONES -->
                    <td>
                        <a href="{{ route('gorras.edit', $gorra->id) }}" 
                           class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('gorras.destroy', $gorra->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Eliminar gorra?')">
                                Eliminar
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection