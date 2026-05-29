@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm max-w-xl mx-auto border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-5">Modificar Apunte</h1>

    <form action="{{ route('notas.update', $nota) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium text-slate-700 mb-1">Título:</label>
            <input type="text" name="titulo" value="{{ old('titulo', $nota->titulo) }}" class="w-full p-2 border rounded-lg focus:outline-slate-400 @error('titulo') border-red-400 @enderror">
            @error('titulo') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-slate-700 mb-1">Categoría:</label>
            <select name="categoria" class="w-full p-2 border rounded-lg focus:outline-slate-400 @error('categoria') border-red-400 @enderror">
                @foreach(['Personal', 'Trabajo', 'Estudio', 'Ideas'] as $cat)
                    <option value="{{ $cat }}" {{ old('categoria', $nota->categoria) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            @error('categoria') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-slate-700 mb-1">Cuerpo del Mensaje:</label>
            <textarea name="contenido" rows="4" class="w-full p-2 border rounded-lg focus:outline-slate-400 @error('contenido') border-red-400 @enderror">{{ old('contenido', $nota->contenido) }}</textarea>
            @error('contenido') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="mb-5 flex items-center">
            <input type="checkbox" name="fijada" id="fijada" value="1" {{ old('fijada', $nota->fijada) ? 'checked' : '' }} class="h-4 w-4 text-amber-500 border-slate-300 rounded">
            <label for="fijada" class="ml-2 text-sm text-slate-700">Mantener fijada esta nota</label>
        </div>

        <div class="flex justify-end space-x-2 pt-2 border-t">
            <a href="{{ route('notas.index') }}" class="px-4 py-2 text-slate-600 hover:text-slate-800 text-sm">Cancelar</a>
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-4 py-2 rounded-lg text-sm font-semibold shadow">Actualizar Información</button>
        </div>
    </form>
</div>
@endsection