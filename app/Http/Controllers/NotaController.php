<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Http\Requests\StoreNotaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotaController extends Controller
{
    // 1. GET /notas -> Listar notas (fijadas primero)
    public function index(): View
    {
        $notas = Nota::orderBy('fijada', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->get();
        return view('notas.index', compact('notas'));
    }

    // 2. GET /notas/create -> Mostrar formulario
    public function create(): View
    {
        return view('notas.create');
    }

    // 3. POST /notas -> Validar y guardar
    public function store(StoreNotaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['fijada'] = $request->has('fijada'); 

        Nota::create($data);

        return redirect()->route('notas.index')
            ->with('success', '¡Nota guardada de manera exitosa!'); 
    }

    // 4. GET /notas/{nota} -> Mostrar detalle
    public function show(Nota $nota): View
    {
        return view('notas.show', compact('nota'));
    }

    // 5. GET /notas/{nota}/edit -> Formulario de edición
    public function edit(Nota $nota): View
    {
        return view('notas.edit', compact('nota'));
    }

    // 6. PUT /notas/{nota} -> Validar y actualizar
    public function update(StoreNotaRequest $request, Nota $nota): RedirectResponse
    {
        $data = $request->validated();
        $data['fijada'] = $request->has('fijada');

        $nota->update($data);

        return redirect()->route('notas.index')
            ->with('success', '¡Nota actualizada correctamente!'); 
    }

    // 7. DELETE /notas/{nota} -> Eliminar nota
    public function destroy(Nota $nota): RedirectResponse
    {
        $nota->delete();

        return redirect()->route('notas.index')
            ->with('success', 'La nota ha sido removida permanentemente.'); 
    }
}