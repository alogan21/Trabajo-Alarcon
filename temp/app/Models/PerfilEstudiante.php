<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilEstudiante extends Model
{
    protected $table = 'perfil_estudiante';

    protected $fillable = [
        'codigo_estudiante',
        'nombres',
        'apellidos',
        'dni',
        'email',
        'telefono',
        'fecha_nacimiento',
    ];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'estudiante_id');
    }
}