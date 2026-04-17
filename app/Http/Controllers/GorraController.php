<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gorra;

class GorraController extends Controller
{
    /**
     * Mostrar todas las gorras
     */
    public function index()
    {
        $gorras = Gorra::all();

        return view('gorras.index', compact('gorras'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('gorras.create');
    }

    /**
     * Guardar en base de datos
     */
    public function store(Request $request)
    {
        Gorra::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'imagen' => $request->imagen
        ]);

        return redirect()->route('gorras.index')
            ->with('success', '¡Gorra registrada exitosamente!');
    }

    /**
     * Mostrar una gorra específica
     */
    public function show($id)
    {
        $gorra = Gorra::findOrFail($id);

        return view('gorras.show', compact('gorra'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        $gorra = Gorra::findOrFail($id);

        return view('gorras.edit', compact('gorra'));
    }

    /**
     * Actualizar en base de datos
     */
    public function update(Request $request, $id)
    {
        $gorra = Gorra::findOrFail($id);

        $data = $request->all();

        $gorra->update($data);

        return redirect()->route('gorras.index')
            ->with('success', 'Los datos de la gorra fueron actualizados.');
    }

    /**
     * Eliminar
     */
    public function destroy($id)
    {
        try {
            $gorra = Gorra::findOrFail($id);
            $gorra->delete();

            return redirect()->route('gorras.index')
                ->with('warning', 'La gorra ha sido eliminada del inventario.');

        } catch (\Exception $e) {
            
            return redirect()->route('gorras.index')
                ->with('error', 'Ocurrió un error al intentar eliminar la gorra.');
        }
    }
}