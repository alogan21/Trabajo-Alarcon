<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalEstudianteController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $estudiante = Estudiante::with(['matriculas.curso'])
            ->where('email', $user->email)
            ->first();

        return view('estudiante.portal', compact('user', 'estudiante'));
    }
}