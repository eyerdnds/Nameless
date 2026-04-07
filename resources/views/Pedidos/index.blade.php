@extends('layouts.app')

@section('content')

<h2>Pedidos</h2>

<a href="{{ route('pedidos.create') }}" class="btn btn-primary mb-3">
    Nuevo Pedido
</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body">

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Usuario</th>
                    <th>Gorra</th>
                    <th>Cantidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pedidos as $pedido)
                <tr>
                    <td>{{ $pedido->user->name ?? 'N/A' }}</td>
                    <td>{{ $pedido->gorra->nombre }}</td>
                    <td>{{ $pedido->cantidad }}</td>

                    <td>
                        <a href="{{ route('pedidos.edit', $pedido->id) }}" 
                           class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('pedidos.destroy', $pedido->id) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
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