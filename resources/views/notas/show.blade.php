@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm max-w-2xl mx-auto border border-slate-200">
    <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100 text-xs text-slate-400">
        <span class="font-semibold px-2 py-0.5 bg-slate-100 text-slate-600 rounded">
            {{ $nota->categoria }}
        </span>
        <span>Última modificación: {{ $nota->updated_at->format('d/m/Y H:i') }}</span>
    </div>

    <h1 class="text-2xl font-bold text-slate-900 mb-4 flex items-center gap-2">
        {{ $nota->titulo }}
        @if($nota->fijada) <span class="text-amber-500" title="Fijada">⭐</span> @endif
    </h1>

    <div class="text-slate-700 leading-relaxed text-base bg-slate-50 p-4 rounded-lg min-h-[120px] mb-6 whitespace-pre-wrap">
        {{ $nota->contenido }}
    </div>

    <div class="flex justify-between items-center pt-2 border-t border-slate-100">
        <a href="{{ route('notas.index') }}" class="text-slate-600 hover:text-slate-900 text-sm">← Volver al tablero principal</a>
        <a href="{{ route('notas.edit', $nota) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-sm font-medium">Editar</a>
    </div>
</div>
@endsection