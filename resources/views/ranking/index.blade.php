@extends('layouts.app')

@section('content')
<div class="py-12 max-w-4xl mx-auto">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-black text-white mb-4">Ranking de Popularidad 🏆</h1>
        <p class="text-gray-400 text-lg mb-8">Los reyes y reinas de la fiesta.</p>
        
        <div class="bg-gradient-to-r from-yellow-500/20 to-purple-500/20 border border-yellow-500/30 rounded-2xl p-6 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition">
                <svg class="w-32 h-32 text-yellow-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-yellow-400 mb-2 flex items-center justify-center gap-2">
                <span class="text-2xl">🎉</span> Premio Mensual
            </h3>
            <p class="text-gray-200">
                ¡Los 3 primeros del ranking ganan una <strong>entrada VIP</strong> para una discoteca del Campo de Gibraltar!
            </p>
            <div class="mt-4 flex flex-wrap justify-center gap-2 text-xs text-yellow-200/70 font-mono uppercase">
                <span class="bg-black/30 px-2 py-1 rounded">Kube</span>
                <span class="bg-black/30 px-2 py-1 rounded">La Suitte</span>
                <span class="bg-black/30 px-2 py-1 rounded">Urban</span>
                <span class="bg-black/30 px-2 py-1 rounded">Trafalgar</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Reputation Ranking -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl overflow-hidden shadow-2xl h-fit">
            <div class="p-6 border-b border-white/5 bg-gradient-to-r from-purple-900/20 to-transparent">
                <h2 class="text-xl font-bold text-purple-400 flex items-center gap-2">
                    <span>⭐</span> Top Reputación
                </h2>
            </div>
            
            <div class="divide-y divide-white/5">
                @foreach($ratedUsers as $index => $user)
                <div class="flex items-center gap-4 p-4 hover:bg-white/[0.02] transition duration-200 group">
                    <div class="w-8 text-center font-bold text-lg {{ $index < 3 ? 'text-yellow-400' : 'text-gray-600' }}">
                        {{ $index + 1 }}
                    </div>
                    <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" 
                         class="w-10 h-10 rounded-full border-2 {{ $index === 0 ? 'border-yellow-400' : ($index === 1 ? 'border-gray-400' : ($index === 2 ? 'border-orange-700' : 'border-transparent')) }}">
                    <div class="flex-grow">
                        <h3 class="font-bold text-white group-hover:text-purple-400 transition text-sm">{{ $user->name }}</h3>
                        <p class="text-[10px] text-gray-500 line-clamp-1">{{ $user->bio ?? 'Sin biografía' }}</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-white">{{ number_format($user->reputation) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Coins Ranking -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl overflow-hidden shadow-2xl h-fit">
            <div class="p-6 border-b border-white/5 bg-gradient-to-r from-yellow-900/20 to-transparent">
                <h2 class="text-xl font-bold text-yellow-400 flex items-center gap-2">
                    <span>💰</span> Top Riqueza
                </h2>
            </div>
            
            <div class="divide-y divide-white/5">
                @foreach($richUsers as $index => $user)
                <div class="flex items-center gap-4 p-4 hover:bg-white/[0.02] transition duration-200 group">
                    <div class="w-8 text-center font-bold text-lg {{ $index < 3 ? 'text-yellow-400' : 'text-gray-600' }}">
                        {{ $index + 1 }}
                    </div>
                    <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" 
                         class="w-10 h-10 rounded-full border-2 {{ $index === 0 ? 'border-yellow-400' : ($index === 1 ? 'border-gray-400' : ($index === 2 ? 'border-orange-700' : 'border-transparent')) }}">
                    <div class="flex-grow">
                        <h3 class="font-bold text-white group-hover:text-yellow-400 transition text-sm">{{ $user->name }}</h3>
                        <p class="text-[10px] text-gray-500 line-clamp-1">{{ $user->bio ?? 'Sin biografía' }}</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-yellow-500 font-mono">{{ number_format($user->coins) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
