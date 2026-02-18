@extends('layouts.app')

@section('content')
<div class="py-12 relative overflow-hidden">
    <!-- Background Effects -->
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute top-20 right-0 w-[500px] h-[500px] bg-purple-500/10 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-500/10 rounded-full blur-[100px] animate-pulse delay-1000"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header Section -->
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-7xl font-black mb-6 tracking-tighter">
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 animate-gradient-x">
                    TIENDA DE PUNTOS
                </span>
            </h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto font-light">
                Personaliza tu experiencia en PR3V1aSCLuB. Usa tus coins para desbloquear objetos exclusivos.
            </p>
        </div>

        <!-- User Balance Card -->
        <div class="bg-[#161616]/80 backdrop-blur-xl border border-white/10 rounded-2xl p-8 mb-12 max-w-sm mx-auto transform hover:scale-105 transition-all duration-300 shadow-[0_0_50px_rgba(236,72,153,0.1)]">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-gray-400 text-sm font-medium uppercase tracking-wider block mb-1">Tu Saldo Actual</span>
                    <div class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-yellow-600">
                        {{ number_format(auth()->user()->coins) }} <span class="text-2xl text-yellow-500">🪙</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-yellow-500/20 rounded-full flex items-center justify-center border border-yellow-500/30">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-8 p-4 bg-green-500/20 border border-green-500/50 rounded-xl text-green-300 text-center animate-bounce-short">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-8 p-4 bg-red-500/20 border border-red-500/50 rounded-xl text-red-300 text-center animate-shake">
                {{ session('error') }}
            </div>
        @endif

        <!-- Items Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($items as $item)
                @php
                    $userItem = $userItems->get($item->id);
                    $isOwned = $userItem !== null;
                    $isEquipped = $isOwned && $userItem->pivot->equipped;
                    $canAfford = auth()->user()->coins >= $item->price;
                    $itemData = is_string($item->data) ? json_decode($item->data, true) : $item->data;
                @endphp
                
                <div class="group relative bg-[#1a1a1a] rounded-2xl overflow-hidden border {{ $isEquipped ? 'border-yellow-500/50 shadow-[0_0_20px_rgba(234,179,8,0.2)]' : 'border-white/5' }} hover:border-purple-500/50 transition-all duration-300 hover:shadow-[0_0_30px_rgba(168,85,247,0.2)]">
                    <!-- Item Preview -->
                    <div class="h-48 bg-gradient-to-br from-[#2a2a2a] to-[#1a1a1a] relative flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-purple-900 via-[#1a1a1a] to-[#1a1a1a]"></div>
                        
                        <!-- Visual Representation based on Type -->
                        @if($item->type === 'avatar_frame')
                            <div class="relative w-24 h-24 rounded-full bg-gray-800 border-2 border-gray-600 flex items-center justify-center {{ $itemData['class'] ?? '' }}">
                                <span class="text-3xl">👤</span>
                            </div>
                        @elseif($item->type === 'profile_bg')
                            <div class="w-full h-full opacity-80 {{ $itemData['class'] ?? '' }}"></div>
                            <span class="absolute text-4xl drop-shadow-lg">🖼️</span>
                        @elseif($item->type === 'username_color')
                            <span class="text-3xl font-bold {{ $itemData['class'] ?? '' }}">UserName</span>
                        @elseif($item->type === 'badge')
                            <span class="text-6xl filter drop-shadow-[0_0_10px_rgba(255,255,255,0.3)]">{{ $itemData['icon'] ?? '🏅' }}</span>
                        @endif

                        @if($isEquipped)
                            <div class="absolute top-4 right-4 bg-yellow-500/20 text-yellow-400 px-3 py-1 rounded-full text-xs font-bold border border-yellow-500/30">
                                EQUIPADO
                            </div>
                        @elseif($isOwned)
                            <div class="absolute top-4 right-4 bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-xs font-bold border border-green-500/30">
                                ADQUIRIDO
                            </div>
                        @endif
                    </div>

                    <!-- Item Content -->
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-white group-hover:text-purple-400 transition-colors">{{ $item->name }}</h3>
                                <div class="text-xs font-mono text-gray-500 mt-1 uppercase tracking-wide">{{ str_replace('_', ' ', $item->type) }}</div>
                            </div>
                            <div class="bg-white/5 px-3 py-1 rounded-lg">
                                <span class="font-bold text-yellow-400">{{ number_format($item->price) }}</span>
                                <span class="text-yellow-600 text-xs">🪙</span>
                            </div>
                        </div>
                        
                        <p class="text-gray-400 text-sm mb-6 h-12">{{ $item->description }}</p>
                        
                        @if($isOwned)
                            @if(!$isEquipped)
                            <form action="{{ route('shop.equip', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-3 px-4 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 bg-gray-700 hover:bg-gray-600 text-white border border-white/10">
                                    <span>Equipar</span>
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            </form>
                            @else
                                <button disabled class="w-full py-3 px-4 rounded-xl font-bold flex items-center justify-center gap-2 bg-yellow-600/20 text-yellow-500 cursor-default border border-yellow-500/20">
                                    <span>En uso</span>
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </button>
                            @endif
                        @else
                        <form action="{{ route('shop.buy', $item) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                @if(!$canAfford) disabled @endif
                                class="w-full py-3 px-4 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2
                                {{ $canAfford 
                                        ? 'bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white shadow-lg shadow-purple-900/40 hover:shadow-purple-900/60 transform hover:-translate-y-1' 
                                        : 'bg-gray-800 text-gray-400 cursor-not-allowed border border-red-500/20' 
                                }}">
                                
                                @if(!$canAfford)
                                    <span>Saldo insuficiente</span>
                                @else
                                    <span>Comprar ahora</span>
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                @endif
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    @keyframes gradient-x {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    .animate-gradient-x {
        background-size: 200% 200%;
        animation: gradient-x 15s ease infinite;
    }
    .animate-bounce-short {
        animation: bounce-short 1s;
    }
    .animate-shake {
        animation: shake 0.5s;
    }
    @keyframes bounce-short {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
</style>
@endsection
