@extends('layouts.app')

@section('content')

<h2>Editar Gorra</h2>

<form action="{{ route('gorras.update', $gorra->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $gorra->nombre }}" class="form-control mb-2">

    <textarea name="descripcion" class="form-control mb-2">
        {{ $gorra->descripcion }}
    </textarea>

    <input type="number" name="precio" value="{{ $gorra->precio }}" class="form-control mb-2">

    <input type="number" name="stock" value="{{ $gorra->stock }}" class="form-control mb-2">

    <input type="text" name="imagen" value="{{ $gorra->imagen }}" class="form-control mb-2">

    <button class="btn btn-success">Actualizar</button>

</form>

@endsection