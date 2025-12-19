<?php

namespace App\Http\Controllers;

use App\Models\Jugador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JugadorController extends Controller
{
    /**
     * Mostrar todos los jugadores
     */
    public function index(Request $request)
    {
    $query = DB::connection('mongodb')->table('jugadores');

    $filtro = $request->input('faccion');
    if (!empty($filtro)) {
        $query->where('atributos.faccion', $filtro);
    }

    $jugadores = $query->get();

    // EXPLICACIÓN: Obtenemos todos los documentos, extraemos el campo anidado,
    // quitamos nulos, quitamos duplicados y lo convertimos en una lista de texto pura.
    $facciones = DB::connection('mongodb')->table('jugadores')
                    ->get() 
                    ->pluck('atributos.faccion') 
                    ->filter()
                    ->unique()
                    ->values();

    return view('jugadores.index', compact('jugadores', 'facciones', 'filtro'));
    }
    
    /**
     * Aumentar nivel de un jugador
     */
    public function aumentarNivel($id)
{
    // Localizamos al jugador y sumamos 1
    DB::connection('mongodb')
        ->table('jugadores')
        ->where('id', (int)$id) // Forzamos entero si tus IDs son 1, 2, 3...
        ->increment('nivel');   // ¡OJO! Revisa si en tu BD es 'level' o 'nivel'

    return redirect()->back()->with('success', '¡Nivel aumentado!');
}

public function reducirNivel($id)
{
    // 1. Primero buscamos el nivel actual para no bajar de 1
    $jugador = DB::connection('mongodb')
                ->table('jugadores')
                ->where('id', (int)$id)
                ->first();

    if ($jugador && ($jugador->nivel ?? $jugador->nivel ?? 0) > 1) {
        DB::connection('mongodb')
            ->table('jugadores')
            ->where('id', (int)$id)
            ->decrement('nivel'); // O 'level', según tu BD

        return redirect()->back()->with('success', 'Nivel reducido.');
    }

    return redirect()->back()->with('error', 'El nivel no puede ser inferior a 1.');
}

    
    /**
     * Obtener estadísticas (opcional)
     */
    public function estadisticas()
    {
        $totalJugadores = Jugador::count();
        $promedioNivel = Jugador::avg('nivel');
        $faccionMasNumerosa = Jugador::raw(function($collection) {
            return $collection->aggregate([
                ['$group' => [
                    '_id' => '$atributos.faccion',
                    'total' => ['$sum' => 1]
                ]],
                ['$sort' => ['total' => -1]],
                ['$limit' => 1]
            ]);
        })->first();
        
        return response()->json([
            'total_jugadores' => $totalJugadores,
            'promedio_nivel' => round($promedioNivel, 2),
            'faccion_mas_numerosa' => $faccionMasNumerosa['_id'] ?? 'N/A',
            'miembros_faccion' => $faccionMasNumerosa['total'] ?? 0
        ]);
    }
}