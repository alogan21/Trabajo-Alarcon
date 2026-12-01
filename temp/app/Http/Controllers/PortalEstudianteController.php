<?php

namespace App\Http\Controllers;

use App\Models\PerfilEstudiante;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalEstudianteController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $estudiante = PerfilEstudiante::with(['matriculas.curso'])
            ->where('email', $user->email)
            ->first();

        return view('estudiante.portal', compact('user', 'estudiante'));
    }
}