@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-black text-white mb-4">Próximas Mejoras & Ideas 💡</h1>
            <p class="text-gray-400 text-lg">¿Tienes alguna idea para mejorar PR3V1aSCLuB? ¡Cuéntanosla aquí!</p>
        </div>

        <!-- Form -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 mb-12 shadow-xl">
            <h2 class="text-xl font-bold text-white mb-6">Propón una Idea</h2>
            <form action="{{ route('suggestions.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Título de la idea</label>
                    <input type="text" name="title" placeholder="Ej: Sistema de Niveles por Experiencia" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Explícanos tu idea</label>
                    <textarea name="content" rows="4" placeholder="Describe cómo funcionaría..." class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none" required></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 rounded-xl font-bold text-white hover:shadow-lg hover:from-indigo-500 hover:to-blue-500 transition">
                        Enviar Sugerencia
                    </button>
                </div>
            </form>
        </div>

        <!-- List -->
        <div class="space-y-6">
            <h2 class="text-xl font-bold text-white mb-6">Ideas de la Comunidad</h2>
            @forelse($suggestions as $suggestion)
            <div class="bg-[#161616] border border-white/5 rounded-2xl p-6 transition hover:bg-[#1c1c1c]">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $suggestion->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($suggestion->user->name) }}" class="w-10 h-10 rounded-full border border-white/10">
                        <div>
                            <h3 class="font-bold text-white">{{ $suggestion->title }}</h3>
                            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Enviado por {{ $suggestion->user->name }} • {{ $suggestion->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div>
                        @if($suggestion->status === 'implemented')
                            <span class="bg-green-600/20 text-green-500 text-[10px] font-black px-3 py-1 rounded-full border border-green-500/20">IMPLEMENTADA ✅</span>
                        @elseif($suggestion->status === 'planned')
                            <span class="bg-blue-600/20 text-blue-500 text-[10px] font-black px-3 py-1 rounded-full border border-blue-500/20">PLANIFICADA 🗓️</span>
                        @else
                            <span class="bg-gray-600/20 text-gray-500 text-[10px] font-black px-3 py-1 rounded-full border border-white/5">PENDIENTE ⏳</span>
                        @endif
                    </div>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">{{ $suggestion->content }}</p>
            </div>
            @empty
            <div class="text-center py-12 text-gray-500">
                <p class="text-lg">No hay sugerencias todavía. ¡Sé el primero!</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
