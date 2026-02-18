@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-black mb-2">Próximos Eventos</h1>
            <p class="text-gray-400">Descubre las mejores previas de la ciudad.</p>
        </div>
        <a href="{{ route('events.create') }}" class="mt-4 md:mt-0 px-6 py-3 rounded-xl bg-pink-600 hover:bg-pink-500 text-white font-bold shadow-lg shadow-pink-600/30 transition transform hover:-translate-y-1">
            + Nueva Previa
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($events as $event)
            <div class="group bg-[#161616] border border-white/5 rounded-2xl overflow-hidden hover:border-pink-500/30 transition-all duration-300 hover:shadow-[0_0_30px_rgba(236,72,153,0.15)] relative flex flex-col">
                <div class="h-48 overflow-hidden relative shrink-0">
                    <div class="absolute top-4 right-4 z-10 bg-black/50 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold border border-white/10 text-white">
                        {{ $event->date->format('H:i') }}
                    </div>
                    
                    @if($event->is_premium_only && !Auth::user()->is_premium)
                        <div class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-black/60 backdrop-blur-[2px] group-hover:backdrop-blur-0 transition duration-500">
                            <span class="text-4xl mb-2">🔒</span>
                            <span class="text-[10px] font-black text-yellow-500 uppercase tracking-widest">Solo Premium</span>
                        </div>
                    @endif

                    <!-- Random placeholder image for now since we don't have uploads yet -->
                    <img src="{{ $event->getFirstMediaUrl('events') ?: 'https://images.unsplash.com/photo-1514525253440-b393332569ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 {{ $event->is_premium_only && !Auth::user()->is_premium ? 'blur-sm' : '' }}" alt="{{ $event->title }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#161616] to-transparent opacity-80"></div>
                </div>
                <div class="p-6 relative -mt-12 flex-grow flex flex-col">
                    <div class="flex items-center gap-2 mb-3">
                        @if($event->is_private)
                            <span class="px-2 py-0.5 rounded bg-purple-500/20 text-purple-300 text-[10px] font-bold uppercase tracking-wider border border-purple-500/30">Privada</span>
                        @else
                            <span class="px-2 py-0.5 rounded bg-green-500/20 text-green-300 text-[10px] font-bold uppercase tracking-wider border border-green-500/30">Pública</span>
                        @endif
                        
                        @if($event->is_premium_only)
                            <span class="px-2 py-0.5 rounded bg-yellow-500/20 text-yellow-500 text-[10px] font-bold uppercase tracking-wider border border-yellow-500/30 flex items-center gap-1">
                                <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path></svg>
                                Premium
                            </span>
                        @endif

                        <span class="text-xs text-gray-400 font-medium truncate">📍 {{ $event->location }}</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 group-hover:text-pink-400 transition">{{ $event->title }}</h3>
                    <p class="text-sm text-gray-400 mb-6 line-clamp-2 flex-grow">{{ $event->description }}</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-white/5 mt-auto">
                        <div class="flex items-center gap-2">
                             <img class="w-8 h-8 rounded-full border-2 border-[#161616]" src="https://ui-avatars.com/api/?name={{ urlencode($event->creator->name ?? 'User') }}&background=random" alt="Avatar">
                             <div class="text-xs text-gray-400">
                                <span class="block">Organizado por</span>
                                <span class="text-white font-semibold">{{ $event->creator->name ?? 'Desconocido' }}</span>
                             </div>
                        </div>
                        <a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-white/80 hover:text-white transition bg-white/5 hover:bg-white/10 px-3 py-1.5 rounded-lg">Ver Detalles</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-500">
                <p class="text-xl">No hay previas disponibles ahora mismo.</p>
                <a href="{{ route('events.create') }}" class="text-pink-400 hover:text-pink-300 font-medium mt-2 inline-block">¡SÉ EL PRIMERO EN CREAR UNA!</a>
            </div>
        @endforelse
    </div>

    <!-- Features Discotheques Section -->
    <div class="mt-20 border-t border-white/5 pt-12">
        <div class="mb-10">
            <h2 class="text-3xl font-black mb-2 flex items-center gap-3">
                Discotecas en Campo de Gibraltar
            </h2>
            <p class="text-gray-400">Los mejores lugares para seguir la fiesta después de la previa.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
            <!-- Disco Card 1 -->
            <a href="https://www.google.com/search?q=Kube+Algeciras" target="_blank" class="group relative aspect-[4/5] rounded-2xl overflow-hidden bg-gray-900 cursor-pointer">
                <img src="https://images.unsplash.com/photo-1578736641330-3155e606cd40?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kube" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-80 group-hover:opacity-60 transition"></div>
                <div class="absolute bottom-0 left-0 w-full p-6">
                    <h3 class="text-2xl font-black text-white px-2 decoration-clone leading-snug">KUBE</h3>
                    <p class="text-sm font-medium text-gray-300 px-2 mt-1">Algeciras</p> 
                </div>
            </a>

            <!-- Disco Card 2 -->
             <a href="https://www.google.com/search?q=La+Suitte+Algeciras" target="_blank" class="group relative aspect-[4/5] rounded-2xl overflow-hidden bg-gray-900 cursor-pointer">
                <img src="https://images.unsplash.com/photo-1545128485-c400e7702796?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="La Suitte" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-80 group-hover:opacity-60 transition"></div>
                <div class="absolute bottom-0 left-0 w-full p-6">
                    <h3 class="text-2xl font-black text-white px-2">LA SUITTE</h3>
                    <p class="text-sm font-medium text-gray-300 px-2 mt-1">Algeciras</p>
                </div>
            </a>

            <!-- Disco Card 3 -->
             <a href="https://www.google.com/search?q=Urban+La+Linea" target="_blank" class="group relative aspect-[4/5] rounded-2xl overflow-hidden bg-gray-900 cursor-pointer">
                <img src="https://images.unsplash.com/photo-1566737236500-c8ac43014a67?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Urban" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-80 group-hover:opacity-60 transition"></div>
                <div class="absolute bottom-0 left-0 w-full p-6">
                    <h3 class="text-2xl font-black text-white px-2">URBAN</h3>
                    <p class="text-sm font-medium text-gray-300 px-2 mt-1">La Línea</p>
                </div>
            </a>

            <!-- Disco Card 4 -->
            <a href="https://www.google.com/search?q=Trafalgar+Algeciras" target="_blank" class="group relative aspect-[4/5] rounded-2xl overflow-hidden bg-gray-900 cursor-pointer">
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Trafalgar" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-80 group-hover:opacity-60 transition"></div>
                <div class="absolute bottom-0 left-0 w-full p-6">
                    <h3 class="text-2xl font-black text-white px-2">TRAFALGAR</h3>
                    <p class="text-sm font-medium text-gray-300 px-2 mt-1">Algeciras</p>
                </div>
            </a>

            <!-- Disco Card 5 -->
            <a href="https://www.google.com/search?q=Eclipse+Lounge+Gibraltar" target="_blank" class="group relative aspect-[4/5] rounded-2xl overflow-hidden bg-gray-900 cursor-pointer">
                <img src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Eclipse" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-80 group-hover:opacity-60 transition"></div>
                <div class="absolute bottom-0 left-0 w-full p-6">
                    <h3 class="text-2xl font-black text-white px-2">ECLIPSE</h3>
                    <p class="text-sm font-medium text-gray-300 px-2 mt-1">Gibraltar</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
