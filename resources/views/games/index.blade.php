@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-black text-white mb-4">Sala de Juegos 🎲</h1>
        <p class="text-gray-400 text-lg">Gana monedas y reputación divirtiéndote.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- Game Card: Cara o Cruz -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 relative group overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-900/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-purple-500/10 flex items-center justify-center text-3xl mb-6">
                    🪙
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Cara o Cruz</h3>
                <p class="text-gray-400 mb-6">50% de probabilidad. Doble o nada. ¿Te atreves?</p>
                
                <div class="bg-black/40 rounded-xl p-4 mb-4 text-center" id="coin-result">
                    <span class="text-xs text-gray-500 uppercase tracking-widest">Resultado</span>
                    <div class="text-2xl font-bold text-white mt-1">-</div>
                </div>

                <button onclick="flipCoin()" class="w-full py-3 bg-white text-black font-bold rounded-xl hover:bg-gray-200 transition">
                    Lanzar Moneda
                </button>
            </div>
        </div>

        <!-- Game Card: Yo Nunca -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 relative group overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-pink-900/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-pink-500/10 flex items-center justify-center text-3xl mb-6">
                    🍻
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Yo Nunca</h3>
                <p class="text-gray-400 mb-6">El clásico para descubrir secretos. Bebe si lo has hecho.</p>
                
                <a href="{{ route('games.never') }}" class="block w-full text-center py-3 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition backdrop-blur-md">
                    Jugar Ahora
                </a>
            </div>
        </div>

           <!-- Game Card: Impostor -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 relative group overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-3xl mb-6">
                    🕵️‍♂️
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Impostor</h3>
                <p class="text-gray-400 mb-6">Hay un infiltrado entre nosotros. Descúbrelo antes que sea tarde.</p>
                
                <a href="{{ route('games.impostor') }}" class="block w-full text-center py-3 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition backdrop-blur-md">
                    Jugar Ahora
                </a>
            </div>
        </div>

        <!-- Game Card: Verdad o Reto -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 relative group overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-blue-500/10 flex items-center justify-center text-3xl mb-6">
                    🔥
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Verdad o Reto</h3>
                <p class="text-gray-400 mb-6">¿Te atreves o confiesas? El juego más picante.</p>
                
                <a href="{{ route('games.truth') }}" class="block w-full text-center py-3 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition backdrop-blur-md">
                    Jugar Ahora
                </a>
            </div>
        </div>

        <!-- Game Card: ¿Qué prefieres? -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 relative group overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-900/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center text-3xl mb-6">
                    🌓
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">¿Qué prefieres?</h3>
                <p class="text-gray-400 mb-6">Dos opciones, una elección imposible. ¿Qué elegirás?</p>
                
                <a href="{{ route('games.would_you_rather') }}" class="block w-full text-center py-3 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition backdrop-blur-md">
                    Jugar Ahora
                </a>
            </div>
        </div>

        <!-- Game Card: Mímica -->
        <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 relative group overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-green-900/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-green-500/10 flex items-center justify-center text-3xl mb-6">
                    🎭
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Mímica</h3>
                <p class="text-gray-400 mb-6">Haz que tu equipo adivine sin decir ni una sola palabra.</p>
                
                <a href="{{ route('games.charades') }}" class="block w-full text-center py-3 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition backdrop-blur-md">
                    Jugar Ahora
                </a>
            </div>
        </div>

    </div>
</div>

<script>
    function flipCoin() {
        const resultDiv = document.querySelector('#coin-result div');
        resultDiv.innerText = 'Lanzando...';
        
        setTimeout(() => {
            const isHeads = Math.random() < 0.5;
            resultDiv.innerText = isHeads ? '👑 CARA' : '❌ CRUZ';
            resultDiv.className = `text-2xl font-bold mt-1 ${isHeads ? 'text-yellow-400' : 'text-gray-400'}`;
        }, 800);
    }
</script>
@endsection
