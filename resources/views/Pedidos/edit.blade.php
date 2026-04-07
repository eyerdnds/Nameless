@extends('layouts.app')

@section('content')

<h2>Editar Pedido</h2>

<form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Gorra</label>
    <select name="gorra_id" class="form-control mb-2">
        @foreach($gorras as $gorra)
            <option value="{{ $gorra->id }}"
                {{ $gorra->id == $pedido->gorra_id ? 'selected' : '' }}>
                {{ $gorra->nombre }}
            </option>
        @endforeach
    </select>

    <input type="number" 
           name="cantidad" 
           value="{{ $pedido->cantidad }}" 
           class="form-control mb-2">

    <button class="btn btn-success">Actualizar</button>

</form>

@endsection