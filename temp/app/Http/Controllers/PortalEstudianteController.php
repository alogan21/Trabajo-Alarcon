<?php

namespace App\Http\Controllers;

use App\Models\PerfilEstudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalEstudianteController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $estudiante = PerfilEstudiante::where('email',$user->email)->first();

        $matriculas = collect();$resumen = [
            'total' => 0,
            'activas' => 0,
            'finalizadas' => 0,
            'creditos' => 0,
        ];

        if ($estudiante) {
            // 1. Indicadores globales del estudiante autenticado
            $todasLasMatriculas =$estudiante->matriculas()->with('curso')->get();

            $resumen = [
                'total' => $todasLasMatriculas->count(),
                'activas' => $todasLasMatriculas->where('estado', 'activa')->count(),
                'finalizadas' => $todasLasMatriculas->where('estado', 'finalizada')->count(),
                'creditos' => $todasLasMatriculas
                    ->whereIn('estado', ['activa', 'finalizada'])
                    ->sum(fn ($m) =>$m->curso->creditos ?? 0),
            ];

            // 2. Consulta filtrada únicamente sobre sus propias matrículas
            $query =$estudiante->matriculas()->with('curso');

            if ($request->filled('periodo')) {
                $query->where('periodo',$request->string('periodo'));
            }

            if ($request->filled('estado')) {
                $query->where('estado',$request->string('estado'));
            }

            $matriculas =$query->orderByDesc('periodo')->get();
        }

        return view('estudiante.portal', compact('user', 'estudiante', 'matriculas', 'resumen'));
    }
}