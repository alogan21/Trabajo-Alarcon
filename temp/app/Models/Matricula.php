<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $table = 'matricula';

    protected $fillable = [
        'estudiante_id',
        'curso_id',
        'codigo',
        'periodo',
        'estado',
    ];

    public function estudiante()
    {
        return $this->belongsTo(PerfilEstudiante::class, 'estudiante_id');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }
}