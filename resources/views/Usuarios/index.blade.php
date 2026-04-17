@extends('layouts.app')

@section('content')

<div class="container mt-4">

    @if(auth()->user()->is_admin)

        <hr>

        <h3>Gestión de Usuarios</h3>

        <a href="{{ route('usuarios.create') }}" class="btn btn-primary mb-3">
            Nuevo Usuario
        </a>

        <div class="card">
            <div class="card-body">

                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Rol</th>
                            <th>Activo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->id }}</td>
                            <td>{{ $usuario->nombre }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ $usuario->telefono }}</td>
                            <td>{{ $usuario->rol }}</td>
                            <td>
                                @if($usuario->activo)
                                    <span class="badge bg-success">Sí</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('usuarios.edit', $usuario->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <form action="{{ route('usuarios.destroy', $usuario->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Eliminar usuario?')">
                                        Eliminar
                                    </button>
                                </form>

                                <form action="{{ route('usuarios.notificar', $usuario->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-info btn-sm text-white"
                                            onclick="return confirm('¿Enviar notificación de promociones a {{ $usuario->nombre }}?')">
                                        Notificar
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>

    @endif

</div>

@endsection