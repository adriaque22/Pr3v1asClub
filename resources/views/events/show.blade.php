@extends('layouts.app')

@section('content')
<div class="py-8">
    <!-- Event Header -->
    <div class="relative rounded-3xl overflow-hidden mb-8 border border-white/10 group">
        <div class="h-64 object-cover relative">
             <img src="{{ $event->getFirstMediaUrl('events') ?: 'https://images.unsplash.com/photo-1533174072545-e8d4aa97edf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80' }}" class="w-full h-full object-cover">
             <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-[#0a0a0a]/60 to-transparent"></div>
        </div>
        
        <div class="absolute bottom-0 left-0 w-full p-8 md:p-12">
            <div class="flex flex-col md:flex-row justify-between items-end gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                         @if($event->is_private)
                            <span class="px-3 py-1 rounded bg-purple-600/50 text-purple-200 text-xs font-bold uppercase tracking-wider backdrop-blur-md border border-purple-500/30">Privada</span>
                        @else
                            <span class="px-3 py-1 rounded bg-green-600/50 text-green-200 text-xs font-bold uppercase tracking-wider backdrop-blur-md border border-green-500/30">Pública</span>
                        @endif
                        <span class="text-sm font-semibold text-gray-300 bg-black/50 px-3 py-1 rounded backdrop-blur-md">📅 {{ $event->date->format('d M, H:i') }}</span>
                        
                        @if($event->creator_id === auth()->id())
                            <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que quieres cancelar esta previa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded bg-red-600/50 hover:bg-red-600/80 text-red-200 text-xs font-bold uppercase tracking-wider backdrop-blur-md border border-red-500/30 transition">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        @endif
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black mb-2 text-white">{{ $event->title }}</h1>
                    <p class="text-lg text-gray-300 flex items-center gap-2">📍 {{ $event->location }}</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <span class="block text-xs text-gray-400 font-bold uppercase tracking-wide">Organizador</span>
                        <span class="block font-bold">{{ $event->creator->name ?? 'Usuario' }}</span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($event->creator->name ?? 'User') }}&background=random" class="w-12 h-12 rounded-full border-2 border-white/20">
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Details -->
            <div class="bg-[#161616] border border-white/5 rounded-2xl p-8">
                <h2 class="text-xl font-bold mb-4">Sobre esta previa</h2>
                <p class="text-gray-400 leading-relaxed">{{ $event->description ?: 'Sin descripción.' }}</p>
            </div>

            <!-- Bets -->
            <div class="bg-[#161616] border border-white/5 rounded-2xl p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold flex items-center gap-2">Apuestas <span class="bg-pink-600 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $event->bets->count() }} Activas</span></h2>
                </div>

                <!-- Suggested Bets -->
                <div class="mb-6 grid grid-cols-2 md:grid-cols-4 gap-3">
                    <button type="button" onclick="setBet('¿Quién se duerme primero?')" class="px-3 py-2 bg-pink-500/10 border border-pink-500/20 rounded-xl text-[10px] font-bold text-pink-400 hover:bg-pink-500 hover:text-white transition">😴 ¿Quién se duerme?</button>
                    <button type="button" onclick="setBet('¿Quién ligará esta noche?')" class="px-3 py-2 bg-pink-500/10 border border-pink-500/20 rounded-xl text-[10px] font-bold text-pink-400 hover:bg-pink-500 hover:text-white transition">🎯 ¿Quién liga?</button>
                    <button type="button" onclick="setBet('¿Quién acaba en el suelo?')" class="px-3 py-2 bg-pink-500/10 border border-pink-500/20 rounded-xl text-[10px] font-bold text-pink-400 hover:bg-pink-500 hover:text-white transition">🥴 ¿Quién besa el suelo?</button>
                    <button type="button" onclick="setBet('¿Quién será el alma de la fiesta?')" class="px-3 py-2 bg-pink-500/10 border border-pink-500/20 rounded-xl text-[10px] font-bold text-pink-400 hover:bg-pink-500 hover:text-white transition">🔥 El alma de la fiesta</button>
                </div>

                <script>
                    function setBet(text) {
                        document.querySelector('input[name="description"]').value = text;
                    }
                </script>

                <!-- Create Bet Form -->
                @if(Auth::user()->is_premium)
                <form action="{{ route('bets.store', $event) }}" method="POST" class="mb-8 bg-pink-900/10 p-6 rounded-2xl border border-pink-500/20 shadow-lg shadow-pink-900/5">
                    @csrf
                    <div class="flex items-center gap-2 mb-4">
                        <span class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-black text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-tighter">Premium Exclusive 👑</span>
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Crear nueva apuesta personalizada</label>
                    </div>
                    <div class="space-y-4">
                        <div class="flex flex-col sm:flex-row gap-4">
                            <div class="flex-grow">
                                <label class="block text-[10px] font-bold text-gray-600 uppercase mb-1 ml-1">¿Qué pasará?</label>
                                <input type="text" name="description" placeholder="Ej: ¿Quién cantará en el karaoke?" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-pink-500 transition shadow-inner" required>
                            </div>
                            <div class="sm:w-1/3">
                                <label class="block text-[10px] font-bold text-gray-600 uppercase mb-1 ml-1">Monto Inicial (Coins)</label>
                                <input type="number" name="amount" placeholder="Ej: 100" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-yellow-500 transition shadow-inner" required min="1">
                            </div>
                        </div>
                        <div class="flex gap-4 items-end">
                            <div class="flex-grow">
                                <label class="block text-[10px] font-bold text-gray-600 uppercase mb-1 ml-1">Selecciona a quién va dirigida (opcional)</label>
                                <div class="relative">
                                    <select name="target_user_id" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-pink-500 transition appearance-none">
                                        <option value="">Cualquiera puede ser el protagonista...</option>
                                        @foreach($event->participants as $participant)
                                            <option value="{{ $participant->id }}">{{ $participant->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-4 top-3.5 pointer-events-none text-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="h-[46px] px-8 bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-500 hover:to-purple-500 text-white font-black rounded-xl text-sm transition shadow-xl shadow-pink-900/20 whitespace-nowrap">
                                LANZAR RETO
                            </button>
                        </div>
                    </div>
                </form>
                @else
                <div class="mb-8 bg-yellow-900/5 p-4 rounded-xl border border-yellow-500/10 flex items-center justify-between gap-4">
                    <p class="text-xs text-yellow-600/80 font-medium">Solo los miembros <span class="font-bold text-yellow-500 text-sm">PREMIUM 👑</span> pueden crear nuevas apuestas en esta previa.</p>
                    <a href="{{ route('premium.index') }}" class="px-4 py-2 bg-yellow-500/10 border border-yellow-500/20 text-yellow-500 rounded-lg text-[10px] font-black hover:bg-yellow-500 hover:text-black transition uppercase">Saber más</a>
                </div>
                @endif
                
                <div class="space-y-4">
                    @forelse($event->bets as $bet)
                    <div class="bg-black/40 border border-white/5 rounded-xl p-4 transition hover:bg-black/60">
                        <div class="flex flex-col gap-2">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-gray-200 text-lg">{{ $bet->description }}</p>
                                    <p class="text-xs text-gray-500 mt-1 flex items-center gap-2">
                                        <span class="text-yellow-400 font-bold bg-yellow-900/20 px-2 py-0.5 rounded border border-yellow-500/20">Pool: {{ $bet->amount }} 💰</span> 
                                        <span>• {{ $bet->users->count() }} participantes</span>
                                    </p>
                                </div>
                                <div class="text-right">
                                     <span class="text-[10px] font-bold uppercase tracking-wider text-gray-600 bg-white/5 px-2 py-1 rounded">
                                        {{ $bet->status }}
                                     </span>
                                </div>
                            </div>

                            <!-- User Action Area -->
                            @if($bet->status === 'active')
                                @if(!$bet->users->contains(auth()->id()))
                                <form action="{{ route('bets.join', $bet) }}" method="POST" class="mt-4 pt-4 border-t border-white/5 flex flex-col gap-4">
                                    @csrf
                                    <div class="flex flex-col sm:flex-row gap-4">
                                        <div class="relative flex-grow sm:w-1/4">
                                            <span class="absolute left-3 top-3.5 text-yellow-500 text-sm">💰</span>
                                            <input type="number" name="amount" placeholder="Monto" class="w-full bg-black/60 border border-white/10 rounded-xl pl-9 pr-4 py-3 text-white text-sm focus:outline-none focus:border-yellow-500 transition shadow-inner" required min="1" max="{{ auth()->user()->coins }}">
                                        </div>
                                        <div class="flex-grow">
                                            <select name="prediction" class="w-full bg-black/60 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-yellow-500 transition shadow-inner" required>
                                                <option value="">¿Quién crees que gana?</option>
                                                @foreach($event->participants as $p)
                                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="px-8 py-3 bg-white/10 hover:bg-yellow-500 hover:text-black rounded-xl text-sm font-black transition text-gray-300 border border-white/5 shadow-lg">
                                            ENTRAR AL POZO
                                        </button>
                                    </div>
                                </form>
                                @else
                                <div class="mt-2 text-xs text-green-400 font-medium bg-green-500/10 p-4 rounded-xl border border-green-500/20 flex justify-between items-center shadow-inner">
                                    <div class="flex items-center gap-2">
                                        <span class="bg-green-500 text-black text-[8px] font-black px-1.5 py-0.5 rounded leading-none">CHECK</span>
                                        <span>Ya has apostado <strong>{{ $bet->users->find(auth()->id())->pivot->amount }} 💰</strong> por <strong>{{ \App\Models\User::find($bet->users->find(auth()->id())->pivot->prediction)->name ?? 'Alguien' }}</strong>.</span>
                                    </div>
                                </div>
                                @endif

                                @if($bet->creator_id === auth()->id() || $event->creator_id === auth()->id())
                                <div class="mt-4 pt-4 border-t border-white/5 flex flex-col gap-3">
                                    <div class="flex items-center gap-2">
                                        <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest leading-none">Panel de Resolución</p>
                                        @if($event->creator_id === auth()->id() && $bet->creator_id !== auth()->id())
                                            <span class="text-[8px] bg-blue-500/20 text-blue-300 px-1.5 py-0.5 rounded font-black uppercase">Organizador</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('bets.resolve', $bet) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                                        @csrf
                                        <div class="relative flex-grow">
                                            <select name="winner_id" class="w-full bg-blue-900/10 border border-blue-500/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-blue-500 transition appearance-none" required>
                                                <option value="">¿Quién ganó finalmente?</option>
                                                @foreach($event->participants as $p)
                                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute right-4 top-3.5 pointer-events-none text-blue-500/50">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                            </div>
                                        </div>
                                        <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-black rounded-xl text-sm transition shadow-lg shadow-blue-900/20 whitespace-nowrap">
                                            REPARTIR POZO 💸
                                        </button>
                                    </form>
                                    <p class="text-[9px] text-gray-600 italic">Como creador u organizador, tú eliges quién cumplió el reto.</p>
                                </div>
                                @endif
                            @else
                            <div class="mt-4 pt-4 border-t border-white/5">
                                <div class="bg-gray-500/5 p-4 rounded-xl border border-white/5 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <span class="text-2xl">🏆</span>
                                        <div>
                                            <p class="text-xs text-gray-500 font-bold uppercase tracking-widest leading-none mb-1">Ganador</p>
                                            <p class="text-white font-black">{{ $bet->winner->name ?? 'Finalizada' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500 font-bold uppercase tracking-widest leading-none mb-1">Pozo repartido</p>
                                        <p class="text-yellow-500 font-black">{{ $bet->amount }} 💰</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-500">
                        <p>No hay apuestas activas en este evento.</p>
                        <p class="text-xs">¡Sé el primero en crear una!</p>
                    </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Chat Placeholder -->
             <div class="bg-[#161616] border border-white/5 rounded-2xl p-8 h-96 flex flex-col">
                <h2 class="text-xl font-bold mb-4">Chat del Evento</h2>
                <div id="chat-messages" class="flex-grow bg-black/40 rounded-xl p-4 mb-4 overflow-y-auto space-y-3 flex flex-col-reverse">
                    @foreach($event->messages->sortByDesc('created_at') as $message)
                        <div class="flex gap-3 {{ $message->user_id === auth()->id() ? 'flex-row-reverse' : '' }}">
                            <img src="{{ $message->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($message->user->name ?? 'User').'&background=random' }}" class="w-8 h-8 rounded-full border border-white/10 flex-shrink-0">
                            <div class="{{ $message->user_id === auth()->id() ? 'text-right' : '' }}">
                                <div class="{{ $message->user_id === auth()->id() ? 'bg-pink-600/20 border border-pink-500/20 rounded-tr-none' : 'bg-white/10 rounded-tl-none' }} rounded-lg px-4 py-2 text-sm text-gray-200 inline-block text-left">
                                    <span class="font-bold {{ $message->user_id === auth()->id() ? 'text-pink-400' : 'text-indigo-400' }} text-xs block mb-1">{{ $message->user->name }}</span>
                                    {{ $message->content }}
                                </div>
                                <span class="text-[10px] text-gray-600 block mt-1">{{ $message->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    @endforeach
                    @if($event->messages->isEmpty())
                        <p class="text-center text-gray-500 text-sm py-4">Sé el primero en escribir.</p>
                    @endif
                </div>
                <form action="{{ route('events.chat.store', $event) }}" method="POST" class="relative">
                    @csrf
                    <input type="text" name="content" placeholder="Escribe un mensaje..." class="w-full bg-black/50 border border-white/10 rounded-xl pl-4 pr-12 py-3 focus:outline-none focus:border-pink-500 transition text-sm text-white" required autocomplete="off">
                    <button type="submit" class="absolute right-2 top-2 p-1 text-pink-500 hover:text-pink-400 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
             </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Action Card -->
            <div class="bg-gradient-to-b from-pink-600 to-purple-700 rounded-2xl p-6 text-center shadow-lg shadow-pink-900/20">
                @if($event->participants->contains(auth()->user()))
                    <h3 class="text-2xl font-black text-white mb-2">¡Estás dentro!</h3>
                    <p class="text-white/80 text-sm mb-6">Ya eres parte de esta previa. ¡A disfrutar!</p>
                    <form action="{{ route('events.leave', $event) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-3 bg-red-500/20 text-white font-bold rounded-xl hover:bg-red-500/30 transition border border-red-500/50">Salir del Evento</button>
                    </form>
                @else
                    <h3 class="text-2xl font-black text-white mb-2">¡Únete a la fiesta!</h3>
                    <p class="text-white/80 text-sm mb-6">Confirma tu asistencia para acceder al chat y las apuestas.</p>
                    <form action="{{ route('events.join', $event) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-white text-pink-600 font-bold rounded-xl hover:bg-gray-100 transition shadow-lg">Confirmar Asistencia</button>
                    </form>
                @endif
            </div>

            <!-- Participants -->
            <div class="bg-[#161616] border border-white/5 rounded-2xl p-6">
                <h3 class="font-bold mb-4 flex justify-between items-center">
                    Participantes
                    <span class="text-gray-500 text-sm">12 Confirmados</span>
                </h3>
                <div class="flex flex-wrap gap-2">
                    <img class="w-10 h-10 rounded-full border-2 border-black" src="https://ui-avatars.com/api/?name=User&background=random">
                    <img class="w-10 h-10 rounded-full border-2 border-black" src="https://ui-avatars.com/api/?name=Ana&background=random">
                    <img class="w-10 h-10 rounded-full border-2 border-black" src="https://ui-avatars.com/api/?name=Luis&background=random">
                    <img class="w-10 h-10 rounded-full border-2 border-black" src="https://ui-avatars.com/api/?name=Bea&background=random">
                    <div class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-xs font-bold text-gray-400">+8</div>
                </div>
            </div>
            
            <!-- Map -->
            <div class="bg-[#161616] border border-white/5 rounded-2xl overflow-hidden h-64 relative">
                <iframe 
                    width="100%" 
                    height="100%" 
                    style="border:0; filter: invert(90%) hue-rotate(180deg) brightness(95%) contrast(90%);" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps?q={{ urlencode($event->location) }}&output=embed">
                </iframe>
                <div class="absolute bottom-2 right-2">
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($event->location) }}" target="_blank" class="bg-black/80 backdrop-blur-md text-white text-[10px] px-3 py-1.5 rounded-lg border border-white/10 font-bold hover:bg-white hover:text-black transition">
                        Ver en Google Maps ↗
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
