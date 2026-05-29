<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Notas - INF560</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-950 to-zinc-950 min-h-screen text-slate-100 antialiased selection:bg-amber-500 selection:text-slate-950">

    <nav class="sticky top-0 z-50 backdrop-blur-md bg-slate-900/70 border-b border-slate-800/60 p-4 mb-8">
        <div class="container mx-auto flex justify-between items-center max-w-6xl px-4">
            <a href="{{ route('notas.index') }}" class="flex items-center gap-2 text-xl font-bold tracking-tight text-white group">
                <span class="bg-amber-500 text-slate-950 p-1.5 rounded-lg shadow-md shadow-amber-500/20 group-hover:scale-105 transition-transform">📝</span>
                <span>Notas<span class="text-amber-400 font-extrabold">App</span></span>
            </a>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline text-xs font-medium px-3 py-1 bg-slate-800/80 text-slate-300 border border-slate-700/50 rounded-full">
                    UATF • Ingeniería Informática [cite: 1, 2]
                </span>
            </div>
        </div>
    </nav>

    <div class="container mx-auto max-w-6xl px-4 pb-12">
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 mb-6 rounded-xl flex items-center gap-3 shadow-lg shadow-emerald-950/20 animate-fade-in">
                <span class="text-xl">✨</span>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>