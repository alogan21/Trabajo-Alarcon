<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $fillable = ['user_id', 'codigo', 'nombre', 'apellido', 'email', 'carrera', 'ciclo'];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function cursos()
    {
        return $this->belongsToMany(Curso::class, 'matriculas')
            ->withPivot(['id', 'periodo', 'estado'])
            ->withTimestamps();
    }
}