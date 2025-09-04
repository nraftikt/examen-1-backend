<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    
    protected $fillable = [
        'nombre', 
        'apellido', 
        'ci', 
        'edad',
        'fecha_nacimiento', 
        'estado',
        'email'
    ];
    
    protected $casts = [
        'estado' => 'boolean',
        'fecha_nacimiento' => 'date',
        'edad' => 'integer',
        'ci' => 'integer'
    ];
}