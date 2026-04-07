@extends('layouts.app')

@section('content')

<h2>Nuevo Pedido</h2>

<form action="{{ route('pedidos.store') }}" method="POST">
    @csrf

    <label>Gorra</label>
    <select name="gorra_id" class="form-control mb-2">
        @foreach($gorras as $gorra)
            <option value="{{ $gorra->id }}">{{ $gorra->nombre }}</option>
        @endforeach
    </select>

    <input type="number" name="cantidad" placeholder="Cantidad" class="form-control mb-2">

    <button class="btn btn-success">Comprar</button>

</form>

@endsection