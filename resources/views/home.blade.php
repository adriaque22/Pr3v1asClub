@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="relative rounded-3xl overflow-hidden mb-16 border border-white/10 group">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-900/80 to-pink-900/80 z-10"></div>
        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Party" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-1000 ease-in-out">
        
        <div class="relative z-20 px-8 py-24 md:py-32 flex flex-col items-center text-center">
            <span class="inline-block py-1 px-3 rounded-full bg-white/10 border border-white/20 backdrop-blur-md text-xs font-bold tracking-widest text-pink-300 uppercase mb-6">
                La previa definitiva
            </span>
            <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-6 leading-tight">
                Transforma tu <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-400 to-indigo-400">Previa en Leyenda</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mb-10 leading-relaxed">
                Organiza eventos, apuesta con amigos, juega minijuegos y gana reputación antes de pisar la discoteca.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('events.create') }}" class="px-8 py-4 rounded-xl bg-white text-black font-bold text-lg hover:bg-gray-200 transition transform hover:-translate-y-1 shadow-[0_0_20px_rgba(255,255,255,0.3)]">
                    Crear Evento
                </a>
                <a href="{{ route('events.index') }}" class="px-8 py-4 rounded-xl bg-white/5 border border-white/10 backdrop-blur-md text-white font-bold text-lg hover:bg-white/10 transition transform hover:-translate-y-1">
                    Explorar Previas
                </a>
            </div>
        </div>
    </div>

    <!-- Active Events Grid -->
    <div class="mb-16">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold mb-2">Eventos Activos 🔥</h2>
                <p class="text-gray-400">Las previas más populares ocurriendo ahora o pronto.</p>
            </div>
            <a href="{{ route('events.index') }}" class="text-pink-400 hover:text-pink-300 font-medium flex items-center gap-1 transition">
                Ver todos <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Event Card 1 -->
            <div class="group bg-[#161616] border border-white/5 rounded-2xl overflow-hidden hover:border-pink-500/30 transition-all duration-300 hover:shadow-[0_0_30px_rgba(236,72,153,0.15)] relative">
                <div class="h-48 overflow-hidden relative">
                    <div class="absolute top-4 right-4 z-10 bg-black/50 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold border border-white/10 text-white">
                        22:00 PM
                    </div>
                    <img src="https://images.unsplash.com/photo-1541532713592-79a0317b6b77?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Event">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#161616] to-transparent opacity-80"></div>
                </div>
                <div class="p-6 relative -mt-12">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-2 py-0.5 rounded bg-purple-500/20 text-purple-300 text-[10px] font-bold uppercase tracking-wider border border-purple-500/30">Privada</span>
                        <span class="text-xs text-gray-400 font-medium">📍 C/ Gran Vía, Madrid</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 group-hover:text-pink-400 transition">Previa Cumple de Javi</h3>
                    <p class="text-sm text-gray-400 mb-6 line-clamp-2">Vamos a empezar fuerte antes de ir a Kapital. Copas baratas y beer pong 🍺.</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-white/5">
                        <div class="flex -space-x-2">
                            <img class="w-8 h-8 rounded-full border-2 border-[#161616]" src="https://ui-avatars.com/api/?name=Javi&background=random" alt="Avatar">
                            <img class="w-8 h-8 rounded-full border-2 border-[#161616]" src="https://ui-avatars.com/api/?name=Ana&background=random" alt="Avatar">
                            <div class="w-8 h-8 rounded-full border-2 border-[#161616] bg-neutral-700 flex items-center justify-center text-xs font-bold text-gray-300">+12</div>
                        </div>
                        <button class="text-sm font-semibold text-white/80 hover:text-white transition">Unirse</button>
                    </div>
                </div>
            </div>

            <!-- Event Card 2 -->
            <div class="group bg-[#161616] border border-white/5 rounded-2xl overflow-hidden hover:border-indigo-500/30 transition-all duration-300 hover:shadow-[0_0_30px_rgba(99,102,241,0.15)] relative">
                <div class="h-48 overflow-hidden relative">
                    <div class="absolute top-4 right-4 z-10 bg-black/50 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold border border-white/10 text-white">
                        23:30 PM
                    </div>
                    <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Event">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#161616] to-transparent opacity-80"></div>
                </div>
                <div class="p-6 relative -mt-12">
                    <div class="flex items-center gap-2 mb-3">
                         <span class="px-2 py-0.5 rounded bg-green-500/20 text-green-300 text-[10px] font-bold uppercase tracking-wider border border-green-500/30">Pública</span>
                        <span class="text-xs text-gray-400 font-medium">📍 Plaza España</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-400 transition">Botellón Masivo</h3>
                    <p class="text-sm text-gray-400 mb-6 line-clamp-2">Quedada general antes de Fabrik. Traed vuestro hielo 🧊.</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-white/5">
                        <div class="flex -space-x-2">
                             <img class="w-8 h-8 rounded-full border-2 border-[#161616]" src="https://ui-avatars.com/api/?name=Pedro&background=random" alt="Avatar">
                            <div class="w-8 h-8 rounded-full border-2 border-[#161616] bg-neutral-700 flex items-center justify-center text-xs font-bold text-gray-300">+45</div>
                        </div>
                        <button class="text-sm font-semibold text-white/80 hover:text-white transition">Unirse</button>
                    </div>
                </div>
            </div>

            <!-- Start New Event Card -->
            <a href="{{ route('events.create') }}" class="group relative flex flex-col justify-center items-center h-full min-h-[400px] border-2 border-dashed border-white/10 rounded-2xl hover:border-pink-500/50 hover:bg-white/[0.02] transition duration-300">
                <div class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300 text-3xl text-gray-400 group-hover:text-pink-400">
                    +
                </div>
                <h3 class="text-xl font-bold text-gray-300 group-hover:text-white mb-2">Crear Nueva Previa</h3>
                <p class="text-sm text-gray-500 text-center max-w-[200px]">Organiza tu propio evento y gana monedas</p>
            </a>
        </div>
    </div>

    <!-- Games Teaser -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-gradient-to-br from-indigo-900/40 to-purple-900/40 border border-white/10 p-8 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/30 rounded-full blur-[60px] group-hover:bg-indigo-500/50 transition duration-500"></div>
            <div class="relative z-10">
                <h3 class="text-2xl font-bold mb-2">Juegos de Previa 🎲</h3>
                <p class="text-gray-400 mb-6">Desde "Yo Nunca" hasta "Impostor". Anima la fiesta con los mejores juegos integrados.</p>
                <a href="{{ route('games.index') }}" class="inline-block bg-white/10 hover:bg-white/20 text-white px-6 py-2 rounded-lg font-semibold transition backdrop-blur-md">Jugar ahora</a>
            </div>
        </div>
        <div class="bg-gradient-to-br from-pink-900/40 to-red-900/40 border border-white/10 p-8 rounded-3xl relative overflow-hidden group">
             <div class="absolute bottom-0 left-0 w-32 h-32 bg-pink-500/30 rounded-full blur-[60px] group-hover:bg-pink-500/50 transition duration-500"></div>
            <div class="relative z-10">
                <h3 class="text-2xl font-bold mb-2">Comunidad PR3VIA ⭐️</h3>
                <p class="text-gray-400 mb-6">Busca a tus amigos, cotillea sus perfiles y valora su reputación.</p>
                <a href="{{ route('community.index') }}" class="inline-block bg-white/10 hover:bg-white/20 text-white px-6 py-2 rounded-lg font-semibold transition backdrop-blur-md">Ver Perfiles</a>
            </div>
        </div>
    </div>
@endsection
