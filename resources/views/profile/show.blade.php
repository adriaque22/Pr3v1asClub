@extends('layouts.app')

@section('content')
@php
    $equipped = $user->equipped_items;
    $frame = $equipped['avatar_frame'] ?? null;
    $bg = $equipped['profile_bg'] ?? null;
    $color = $equipped['username_color'] ?? null;
    $badge = $equipped['badge'] ?? null;
    
    $frameData = $frame ? (is_string($frame->data) ? json_decode($frame->data, true) : $frame->data) : null;
    $bgData = $bg ? (is_string($bg->data) ? json_decode($bg->data, true) : $bg->data) : null;
    $colorData = $color ? (is_string($color->data) ? json_decode($color->data, true) : $color->data) : null;
    $badgeData = $badge ? (is_string($badge->data) ? json_decode($badge->data, true) : $badge->data) : null;
@endphp

<div class="py-8 max-w-5xl mx-auto">
    
    <!-- Profile Header -->
    <div class="relative bg-[#161616] border border-white/5 rounded-3xl p-8 md:p-12 mb-8 overflow-hidden">
        <!-- Background Decor -->
        @if($bgData)
             <div class="absolute inset-0 {{ $bgData['class'] }} opacity-20"></div>
        @else
             <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-gradient-to-br from-pink-600/20 to-purple-600/20 rounded-full blur-3xl"></div>
        @endif

        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-pink-600 to-purple-600 rounded-full opacity-75 blur transition duration-500 group-hover:opacity-100"></div>
                <div class="relative w-32 h-32 rounded-full flex items-center justify-center {{ $frameData['class'] ?? 'border-4 border-[#161616]' }}">
                    <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" 
                         class="w-full h-full rounded-full object-cover border-2 border-[#161616]">
                </div>
            </div>
            
            <div class="flex-grow text-center md:text-left">
                <h1 class="text-4xl font-black text-white mb-2 flex items-center justify-center md:justify-start gap-3">
                    <span class="{{ $colorData['class'] ?? '' }}">{{ $user->name }}</span>
                    @if($user->is_premium)
                         <span class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-black text-[10px] font-black px-2 py-0.5 rounded-full uppercase tracking-tighter flex items-center gap-1 shadow-lg shadow-yellow-500/20">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path></svg>
                            Premium
                         </span>
                    @endif
                    @if($badgeData)
                        <span class="text-3xl" title="{{ $badge->name }}">{{ $badgeData['icon'] }}</span>
                    @endif
                </h1>

                @if($user->instagram_handle)
                <a href="https://instagram.com/{{ $user->instagram_handle }}" target="_blank" class="inline-flex items-center gap-2 text-pink-500 hover:text-pink-400 font-bold text-sm mb-4 transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.805.249 2.227.412.558.217.957.477 1.377.896.42.419.68.818.896 1.376.163.422.358 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.249 1.805-.413 2.227-.217.558-.477.957-.896 1.377-.419.42-.818.68-1.376.896-.422.163-1.057.358-2.227.413-1.266.057-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.805-.249-2.227-.412-.558-.217-.957-.477-1.377-.896-.42-.419-.68-.818-.896-1.376-.163-.422-.358-1.057-.413-2.227-.057-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.054-1.17.249-1.805.412-2.227.217-.558.477-.957.896-1.377.419-.42.818-.68 1.376-.896.422-.163 1.057-.358 2.227-.413 1.266-.057 1.646-.07 4.85-.07zM12 0C8.741 0 8.333.014 7.053.072 5.775.131 4.903.333 4.145.627c-.783.305-1.448.711-2.11 1.372C1.373 2.66.967 3.326.662 4.11.368 4.868.166 5.74.108 7.017.05 8.297.035 8.705.035 12s.015 3.703.073 4.983c.058 1.277.26 2.15.553 2.908.305.783.711 1.448 1.372 2.11.661.661 1.327 1.067 2.11 1.372.758.294 1.63.496 2.907.554 1.28.058 1.688.073 4.948.073s3.668-.015 4.948-.073c1.277-.058 2.15-.26 2.908-.554.783-.305 1.448-.711 2.11-1.372.661-.661 1.067-1.327 1.372-2.11.294-.758.496-1.63.554-2.907.058-1.28.073-1.688.073-4.948s-.015-3.668-.073-4.948c-.058-1.277-.26-2.15-.554-2.908a5.068 5.068 0 00-1.372-2.11c-.661-.661-1.327-1.067-2.11-1.372-.758-.294-1.63-.496-2.907-.554C15.667.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4.162 4.162 0 110-8.324 4.162 4.162 0 010 8.324zm6.406-11.845a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z"/></svg>
                    <span>{{ '@' . $user->instagram_handle }}</span>
                </a>
                @endif
                <p class="text-gray-400 text-lg mb-6 max-w-2xl mx-auto md:mx-0">{{ $user->bio ?? '¡Hola! Estoy usando PR3V1aSCLuB para organizar mis fiestas.' }}</p>
                
                <div class="flex flex-wrap justify-center md:justify-start gap-4 mb-8">
                    <div class="bg-black/40 border border-white/10 rounded-xl px-6 py-3 text-center min-w-[100px]">
                        <span class="block text-2xl font-bold text-white">{{ $user->coins }}</span>
                        <span class="text-xs text-yellow-500 font-bold uppercase tracking-wider">Monedas</span>
                    </div>
                     <div class="bg-black/40 border border-white/10 rounded-xl px-6 py-3 text-center min-w-[100px]">
                        <span class="block text-2xl font-bold text-white">{{ number_format($user->average_rating, 1) }} <span class="text-yellow-400 text-lg">★</span></span>
                        <span class="text-xs text-purple-500 font-bold uppercase tracking-wider">Calificación</span>
                    </div>
                </div>

                <div class="flex gap-4 justify-center md:justify-start">
                    @if($isOwnProfile)
                    <a href="{{ route('profile.edit') }}" class="px-6 py-2 bg-white text-black font-bold rounded-lg hover:bg-gray-200 transition">
                        Editar Perfil
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($isOwnProfile)
    <div class="mb-12">
        <h3 class="text-2xl font-black text-white mb-6 flex items-center gap-3">
            <span class="text-3xl">🎒</span> Inventario
            <span class="text-sm font-normal text-gray-500 bg-white/5 px-2 py-1 rounded-full">{{ $user->items->count() }} objetos</span>
        </h3>
        
        @if($user->items->isEmpty())
            <div class="bg-[#161616] border border-white/5 rounded-2xl p-8 text-center">
                <p class="text-gray-500 mb-4">No tienes objetos aún.</p>
                <a href="{{ route('shop.index') }}" class="inline-block bg-gradient-to-r from-pink-500 to-purple-600 text-white font-bold py-2 px-6 rounded-xl hover:scale-105 transition">
                    Ir a la Tienda
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($user->items as $item)
                    @php
                        $itemData = is_string($item->data) ? json_decode($item->data, true) : $item->data;
                        $isEquipped = $item->pivot->equipped;
                    @endphp
                    <div class="bg-[#161616] border {{ $isEquipped ? 'border-yellow-500/50' : 'border-white/5' }} rounded-xl p-4 relative group hover:bg-[#1a1a1a] transition">
                        
                        @if($isEquipped)
                            <div class="absolute top-2 right-2 w-3 h-3 bg-yellow-500 rounded-full animate-pulse"></div>
                            <form action="{{ route('shop.unequip', $item) }}" method="POST" class="absolute top-2 right-0 left-0 bg-black/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition inset-x-0 h-full backdrop-blur-sm z-20 rounded-xl">
                                @csrf
                                <button type="submit" class="text-xs bg-red-500 text-white px-3 py-1.5 rounded-lg font-bold hover:bg-red-600 transition">
                                    Desequipar
                                </button>
                            </form>
                        @else
                            <form action="{{ route('shop.equip', $item) }}" method="POST" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition z-10">
                                @csrf
                                <button type="submit" class="text-xs bg-white text-black px-2 py-1 rounded-lg font-bold hover:bg-gray-200">
                                    Usar
                                </button>
                            </form>
                        @endif

                        <div class="h-16 mb-2 flex items-center justify-center bg-black/30 rounded-lg relative z-0">
                             @if($item->type === 'avatar_frame')
                                <div class="w-10 h-10 rounded-full border-2 border-gray-600 {{ $itemData['class'] ?? '' }}"></div>
                            @elseif($item->type === 'profile_bg')
                                <div class="w-12 h-8 rounded {{ $itemData['class'] ?? '' }}"></div>
                            @elseif($item->type === 'username_color')
                                <span class="text-sm font-bold {{ $itemData['class'] ?? '' }}">ABC</span>
                            @elseif($item->type === 'badge')
                                <span class="text-2xl">{{ $itemData['icon'] ?? '🏅' }}</span>
                            @endif
                        </div>
                        
                        <h4 class="font-bold text-white text-sm truncate">{{ $item->name }}</h4>
                        <p class="text-[10px] text-gray-500 uppercase">{{ str_replace('_', ' ', $item->type) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Stats & Events -->
        <div class="lg:col-span-2 space-y-8">
             <!-- Created Events -->
            <div class="bg-[#161616] border border-white/5 rounded-3xl p-8">
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <span class="w-2 h-8 bg-pink-500 rounded-full"></span>
                    Eventos Organizados
                </h3>
                
                <div class="space-y-4">
                    @forelse($user->createdEvents as $event)
                    <a href="{{ route('events.show', $event) }}" class="block bg-black/40 border border-white/5 rounded-xl p-4 hover:bg-white/5 transition group">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-bold text-white group-hover:text-pink-400 transition">{{ $event->title }}</h4>
                                <p class="text-xs text-gray-500">{{ $event->date->format('d M Y') }} • {{ $event->location }}</p>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded {{ $event->is_private ? 'bg-purple-900/50 text-purple-300' : 'bg-green-900/50 text-green-300' }}">
                                {{ $event->is_private ? 'Privada' : 'Pública' }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-500 text-center py-8">No ha organizado ningún evento aún.</p>
                    @endforelse
                </div>
            </div>

            <!-- Ratings Received -->
            <div class="bg-[#161616] border border-white/5 rounded-3xl p-8">
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <span class="w-2 h-8 bg-yellow-500 rounded-full"></span>
                    Opiniones
                </h3>
                
                <div class="space-y-6">
                    @forelse($user->ratingsReceived as $rating)
                    <div class="bg-black/40 border border-white/5 rounded-xl p-4">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-white">{{ $rating->rater->name ?? 'Usuario' }}</span>
                                <span class="bg-yellow-500/10 text-yellow-400 px-2 py-0.5 rounded text-xs font-bold flex items-center gap-1">
                                    {{ $rating->score }} ★
                                </span>
                            </div>
                            <span class="text-xs text-gray-600">{{ $rating->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-400 text-sm">{{ $rating->comment }}</p>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-8">Aún no tiene calificaciones.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Actions -->
        <div class="space-y-6">
             @if(!$isOwnProfile)
            <div class="bg-gradient-to-br from-[#161616] to-[#0a0a0a] border border-white/5 rounded-3xl p-6">
                <h3 class="font-bold text-white mb-4">Calificar Usuario</h3>
                <form action="{{ route('profile.rate', $user) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Puntuación</label>
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="score" value="{{ $i }}" class="peer sr-only" required>
                                <div class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center text-gray-500 peer-checked:bg-yellow-500 peer-checked:text-black hover:bg-white/10 transition font-bold text-lg">
                                    {{ $i }}
                                </div>
                            </label>
                            @endfor
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Comentario</label>
                        <textarea name="comment" rows="3" class="w-full bg-black/40 border border-white/10 rounded-xl p-3 text-white text-sm focus:outline-none focus:border-yellow-500 transition" placeholder="¿Qué tal te cayó?"></textarea>
                    </div>
                    <button type="submit" class="w-full py-3 bg-yellow-500 hover:bg-yellow-400 text-black font-bold rounded-xl transition shadow-lg shadow-yellow-900/20">
                        Enviar Calificación
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
