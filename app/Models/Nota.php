<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- REVISA QUE ESTA LÍNEA ESTÉ AQUÍ
use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    use HasFactory; // <--- REVISA QUE ESTA LÍNEA TAMBIÉN ESTÉ AQUÍ

    // Campos permitidos para asignación masiva según los requerimientos 
    protected $fillable = [
        'titulo',
        'contenido',
        'categoria',
        'fijada'
    ];

    // Casting del atributo booleano 
    protected $casts = [
        'fijada' => 'boolean',
    ];
}