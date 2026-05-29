@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-white">Mis Bloques de Apuntes</h1>
        <p class="text-sm text-slate-400">Gestiona, organiza y prioriza tus apuntes diarios de manera eficiente[cite: 8].</p>
    </div>
    <a href="{{ route('notas.create') }}" class="group bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-amber-500/10 hover:shadow-amber-500/20 active:scale-98 transition-all flex items-center gap-2 text-sm">
        <span class="font-bold transition-transform group-hover:rotate-90">+</span> Crear Apunte
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($notas as $nota)
        <div class="backdrop-blur-xs bg-slate-900/40 border {{ $nota->fijada ? 'border-amber-400/40 shadow-lg shadow-amber-500/5 bg-gradient-to-b from-amber-500/5 to-slate-900/40' : 'border-slate-800/80 hover:border-slate-700/80' }} p-6 rounded-2xl flex flex-col justify-between min-h-[200px] hover:-translate-y-1 transition-all duration-300 group">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-[11px] font-bold tracking-wider uppercase px-2.5 py-0.5 rounded-md border 
                        {{ $nota->categoria == 'Estudio' ? 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20' : '' }}
                        {{ $nota->categoria == 'Trabajo' ? 'bg-sky-500/10 text-sky-400 border-sky-500/20' : '' }}
                        {{ $nota->categoria == 'Personal' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : '' }}
                        {{ $nota->categoria == 'Ideas' ? 'bg-pink-500/10 text-pink-400 border-pink-500/20' : '' }}">
                        {{ $nota->categoria }}
                    </span>
                    
                    @if($nota->fijada)
                        <span class="flex items-center gap-1 text-xs font-bold text-amber-400 bg-amber-400/10 px-2 py-0.5 rounded-full border border-amber-400/20 shadow-xs">
                            ⭐ Fijo
                        </span>
                    @endif
                </div>
                
                <h2 class="text-base font-bold text-slate-100 group-hover:text-amber-300 transition-colors mb-2 line-clamp-1">{{ $nota->titulo }}</h2>
                <p class="text-slate-400 text-sm leading-relaxed line-clamp-3 mb-4">{{ $nota->contenido }}</p>
            </div>

            <div class="flex justify-between items-center pt-3 border-t border-slate-800/60 text-xs font-medium">
                <a href="{{ route('notas.show', $nota) }}" class="text-amber-400 hover:text-amber-300 flex items-center gap-1 transition-colors">
                    Ver completo <span class="transition-transform group-hover:translate-x-0.5">→</span>
                </a>
                
                <div class="flex items-center space-x-3 text-slate-400">
                    <a href="{{ route('notas.edit', $nota) }}" class="hover:text-slate-200 transition-colors">Editar</a>
                    
                    <form action="{{ route('notas.destroy', $nota) }}" method="POST" onsubmit="return confirm('¿Estás completamente seguro de borrar esta nota?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-400 font-medium cursor-pointer transition-colors">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-16 bg-slate-900/20 border border-dashed border-slate-800 rounded-2xl">
            <span class="text-3xl block mb-2">📥</span>
            <p class="text-slate-400 font-medium">Aún no registraste ninguna nota en el sistema.</p>
        </div>
    @endforelse
</div>
@endsection