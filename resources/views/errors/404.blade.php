@extends('layouts.app')

@section('title', 'Página no encontrada — Iker Zapata')
@section('robots', 'noindex, follow')

@section('content')
<section class="relative min-h-[70vh] flex items-center bg-zinc-950">
    <div class="max-w-3xl mx-auto px-6 py-24 text-center space-y-6">
        <p class="font-mono text-6xl md:text-7xl font-bold gradient-text">404</p>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-100">Esta página no existe</h1>
        <p class="text-slate-400 text-lg">Puede que el enlace esté roto o que el proyecto ya no esté publicado.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center pt-2">
            <a href="{{ route('home', [], false) }}"
               class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-3 rounded-lg transition-all duration-200">
                Volver al inicio
            </a>
            <a href="{{ route('projects.index', [], false) }}"
               class="inline-flex items-center justify-center gap-2 border border-slate-700 hover:border-slate-600 text-slate-300 hover:text-slate-100 font-medium px-6 py-3 rounded-lg transition-all duration-200">
                Ver proyectos
            </a>
        </div>
    </div>
</section>
@endsection
