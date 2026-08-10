<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Coche;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    // Punto 2.1: Consulta JOIN entre Coche y Revisión
    public function cochesConRevisionesJoin()
    {
        $resultado = Coche::join('revisions', 'coches.id', '=', 'revisions.coche_id')
            ->select('coches.*', 'revisions.codigo', 'revisions.filtro', 'revisions.aceite', 'revisions.frenos')
            ->get();

        return response()->json($resultado);
    }

    // Punto 2.2: Buscar Cliente por ID con sus coches y revisiones
    public function clienteConCochesYRevision(int $id)
    {
        $cliente = Cliente::with('coches.revisiones')->findOrFail($id);

        return response()->json($cliente);
    }
}
