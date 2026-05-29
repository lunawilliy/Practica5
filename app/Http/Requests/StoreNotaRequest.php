<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotaRequest extends FormRequest
{
    // Cambiar obligatoriamente a true para permitir que se ejecute la validación
    public function authorize(): bool
    {
        return true; 
    }

    // Reglas de validación basadas en el modelo de datos sugerido
    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:120', // Obligatorio, máx 120 caracteres [cite: 36]
            'contenido' => 'required|string',      // Obligatorio [cite: 36]
            'categoria' => 'required|string|in:Personal,Trabajo,Estudio,Ideas', // Uno de los 4 permitidos [cite: 36]
            'fijada' => 'nullable|boolean'          // Opcional, booleano [cite: 36]
        ];
    }

    // Mensajes personalizados en español
    public function messages(): array
    {
        return [
            'titulo.required' => 'El título de la nota es completamente obligatorio.',
            'titulo.max' => 'El título es demasiado largo, el máximo permitido son 120 caracteres.',
            'contenido.required' => 'El cuerpo o contenido de la nota no puede quedar vacío.',
            'categoria.required' => 'Debes seleccionar una de las categorías válidas.',
            'categoria.in' => 'La categoría seleccionada no se encuentra entre las permitidas.',
        ];
    }
}