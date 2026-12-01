<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'curso';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'creditos',
    ];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'curso_id');
    }
}