@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('notas.index') }}" class="text-slate-400 hover:text-slate-200 text-xs font-medium flex items-center gap-1 transition-colors mb-2">
            ← Volver a la cartelera
        </a>
        <h1 class="text-xl font-bold text-white">Agregar una Nueva Nota</h1>
    </div>

    <div class="backdrop-blur-xs bg-slate-900/40 border border-slate-800 p-6 rounded-2xl shadow-xl">
        <form action="{{ route('notas.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-400 tracking-wider uppercase mb-1.5">Título del Apunte:</label>
                <input type="text" name="titulo" value="{{ old('titulo') }}" placeholder="Ej. Repasar comandos de Docker" 
                    class="w-full bg-slate-950/60 text-slate-100 p-2.5 border rounded-xl border-slate-800 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/10 transition-all text-sm @error('titulo') border-rose-500/50 bg-rose-500/5 @enderror">
                @error('titulo') <span class="text-rose-400 text-xs mt-1 block font-medium">⚠️ {{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-400 tracking-wider uppercase mb-1.5">Categoría:</label>
                <select name="categoria" 
                    class="w-full bg-slate-950/60 text-slate-100 p-2.5 border rounded-xl border-slate-800 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/10 transition-all text-sm @error('categoria') border-rose-500/50 bg-rose-500/5 @enderror">
                    <option value="" class="text-slate-600">-- Selecciona un bloque --</option>
                    @foreach(['Personal', 'Trabajo', 'Estudio', 'Ideas'] as $cat)
                        <option value="{{ $cat }}" {{ old('categoria') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('categoria') <span class="text-rose-400 text-xs mt-1 block font-medium">⚠️ {{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-400 tracking-wider uppercase mb-1.5">Contenido del Apunte:</label>
                <textarea name="contenido" rows="5" placeholder="Escribe aquí las anotaciones importantes de tu día..." 
                    class="w-full bg-slate-950/60 text-slate-100 p-2.5 border rounded-xl border-slate-800 focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/10 transition-all text-sm @error('contenido') border-rose-500/50 bg-rose-500/5 @enderror">{{ old('contenido') }}</textarea>
                @error('contenido') <span class="text-rose-400 text-xs mt-1 block font-medium">⚠️ {{ $message }}</span> @enderror
            </div>

            <div class="mb-6 bg-slate-950/40 border border-slate-800/80 p-3 rounded-xl flex items-center">
                <input type="checkbox" name="fijada" id="fijada" value="1" {{ old('fijada') ? 'checked' : '' }} 
                    class="h-4 w-4 bg-slate-950 text-amber-500 border-slate-800 rounded focus:ring-0 accent-amber-400 cursor-pointer">
                <label for="fijada" class="ml-2.5 text-xs font-medium text-slate-300 select-none cursor-pointer">Fijar esta nota de manera prioritaria al inicio</label>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-800/60">
                <a href="{{ route('notas.index') }}" class="px-4 py-2 text-slate-400 hover:text-slate-200 text-xs font-medium flex items-center">Cancelar</a>
                <button type="submit" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 px-5 py-2 rounded-xl text-xs font-bold shadow-md shadow-amber-500/5 active:scale-98 transition-all">
                    Guardar Nota
                </button>
            </div>
        </form>
    </div>
</div>
@endsection