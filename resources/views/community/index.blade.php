@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-black text-white mb-2">Comunidad PR3V1aSCLuB ⭐️</h1>
        <p class="text-gray-400 text-lg">Descubre a los fiesteros más legendarios, mira sus estadísticas y dales una puntuación.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($users as $user)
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
        <div class="relative group">
        <a href="{{ route('profile.show', $user->id) }}" class="block bg-[#161616] border border-white/5 rounded-2xl p-6 hover:border-pink-500/50 hover:bg-white/[0.02] transition duration-300 relative overflow-hidden h-full">
             <!-- Background Glow / Profile BG -->
             @if($bgData)
                <div class="absolute inset-0 {{ $bgData['class'] }} opacity-20 group-hover:opacity-40 transition duration-500"></div>
             @else
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition duration-500"></div>
             @endif
            
             <div class="relative z-10 flex flex-col items-center">
                <div class="relative mb-4">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center {{ $frameData['class'] ?? 'border-2 border-white/10 group-hover:border-pink-500' }} transition">
                        <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" class="w-full h-full rounded-full object-cover border-2 border-[#161616]">
                    </div>
                    @if($badgeData)
                        <span class="absolute -bottom-2 -right-2 text-2xl drop-shadow-lg filter" title="{{ $badge->name }}">{{ $badgeData['icon'] }}</span>
                    @endif
                </div>
                
                <h3 class="text-lg font-bold text-white mb-1 group-hover:text-pink-400 transition {{ $colorData['class'] ?? '' }}">
                    {{ $user->name }}
                    @if($user->is_admin)
                        <span class="ml-2 px-2 py-0.5 bg-red-500/20 text-red-500 text-[10px] font-black uppercase tracking-tighter rounded-md border border-red-500/30">Admin</span>
                    @endif
                </h3>
                
                @if($user->instagram_handle)
                <div class="flex items-center gap-1 text-pink-500 text-[10px] font-bold mb-2">
                    <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.805.249 2.227.412.558.217.957.477 1.377.896.42.419.68.818.896 1.376.163.422.358 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.249 1.805-.413 2.227-.217.558-.477.957-.896 1.377-.419.42-.818.68-1.376.896-.422.163-1.057.358-2.227.413-1.266.057-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.805-.249-2.227-.412-.558-.217-.957-.477-1.377-.896-.42-.419-.68-.818-.896-1.376-.163-.422-.358-1.057-.413-2.227-.057-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.054-1.17.249-1.805.412-2.227.217-.558.477-.957.896-1.377.419-.42.818-.68 1.376-.896.422-.163 1.057-.358 2.227-.413 1.266-.057 1.646-.07 4.85-.07zM12 0C8.741 0 8.333.014 7.053.072 5.775.131 4.903.333 4.145.627c-.783.305-1.448.711-2.11 1.372C1.373 2.66.967 3.326.662 4.11.368 4.868.166 5.74.108 7.017.05 8.297.035 8.705.035 12s.015 3.703.073 4.983c.058 1.277.26 2.15.553 2.908.305.783.711 1.448 1.372 2.11.661.661 1.327 1.067 2.11 1.372.758.294 1.63.496 2.907.554 1.28.058 1.688.073 4.948.073s3.668-.015 4.948-.073c1.277-.058 2.15-.26 2.908-.554.783-.305 1.448-.711 2.11-1.372.661-.661 1.067-1.327 1.372-2.11.294-.758.496-1.63.554-2.907.058-1.28.073-1.688.073-4.948s-.015-3.668-.073-4.948c-.058-1.277-.26-2.15-.554-2.908a5.068 5.068 0 00-1.372-2.11c-.661-.661-1.327-1.067-2.11-1.372-.758-.294-1.63-.496-2.907-.554C15.667.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4.162 4.162 0 110-8.324 4.162 4.162 0 010 8.324zm6.406-11.845a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z"/></svg>
                    <span>{{ '@' . $user->instagram_handle }}</span>
                </div>
                @endif
                <p class="text-xs text-gray-500 text-center line-clamp-2 min-h-[2.5rem] mb-4">{{ $user->bio ?? 'Sin biografía' }}</p>
                
                <div class="w-full flex justify-between items-center text-xs py-3 border-t border-white/5 bg-black/20 rounded-lg mt-2">
                    <div class="text-center flex-1 border-r border-white/5">
                        <span class="block text-yellow-500 font-bold mb-1">{{ $user->coins }}</span>
                        <span class="text-gray-500 uppercase tracking-wider text-[10px]">Coins</span>
                    </div>
                     <div class="text-center flex-1">
                        <span class="block text-purple-500 font-bold mb-1">{{ number_format($user->average_rating, 1) }} ★</span>
                        <span class="text-gray-500 uppercase tracking-wider text-[10px]">Rep</span>
                    </div>
                </div>
                
                <span class="mt-4 text-xs font-bold text-gray-500 group-hover:text-white transition uppercase tracking-widest">Ver Perfil</span>
             </div>
        </a>
        @if(auth()->user()->is_admin && $user->id !== auth()->id())
            <div class="absolute top-2 right-2 z-20">
                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('¿Eliminar a este usuario PERMANENTEMENTE?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 bg-red-600/80 hover:bg-red-600 text-white rounded-full transition shadow-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>
        @endif
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $users->links() }}
    </div>
</div>
@endsection
