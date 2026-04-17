<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Gorra;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('gorra', 'user')->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $gorras = Gorra::all();

        return view('pedidos.create', compact('gorras'));
    }

    public function store(Request $request)
    {
        Pedido::create([
            'usuarios_id' => auth()->id(),
            'gorra_id' => $request->gorra_id,
            'cantidad' => $request->cantidad
        ]);

        // ALERTA VERDE
        return redirect()->route('pedidos.index')
            ->with('success', '¡El pedido se ha registrado exitosamente!');
    }

    public function edit($id)
    {
        $pedido = Pedido::findOrFail($id);
        $gorras = Gorra::all();

        return view('pedidos.edit', compact('pedido', 'gorras'));
    }

    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);

        $pedido->update([
            'gorra_id' => $request->gorra_id,
            'cantidad' => $request->cantidad
        ]);

        // ALERTA AZUL
        return redirect()->route('pedidos.index')
            ->with('success', 'El pedido fue actualizado correctamente.');
    }

    public function destroy($id)
    {
        try {
            $pedido = Pedido::findOrFail($id);
            $pedido->delete();

            // ALERTA AMARILLA
            return redirect()->route('pedidos.index')
                ->with('warning', 'El pedido ha sido eliminado/cancelado.');

        } catch (\Exception $e) {
            // ALERTA ROJA
            return redirect()->route('pedidos.index')
                ->with('error', 'Ocurrió un error al intentar eliminar este pedido.');
        }
    }
}