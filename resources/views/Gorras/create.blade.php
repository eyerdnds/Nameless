@extends('layouts.app')

@section('content')

<h2>Nueva Gorra</h2>

<form action="{{ route('gorras.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre" class="form-control mb-2">

    <textarea name="descripcion" placeholder="Descripción" class="form-control mb-2"></textarea>

    <input type="number" name="precio" placeholder="Precio" class="form-control mb-2">

    <input type="number" name="stock" placeholder="Stock" class="form-control mb-2">

    <input type="text" name="imagen" placeholder="URL Imagen" class="form-control mb-2">

    <button class="btn btn-success">Guardar</button>

</form>

@endsection