@extends('layouts.app')

@section('content')
<div class="py-12 max-w-2xl mx-auto" x-data="{ 
    step: 'setup', 
    players: ['', '', ''], 
    impostorsCount: 1, 
    currentPlayerIndex: 0,
    roles: [],
    showRole: false,
    addPlayer() {
        this.players.push('');
    },
    removePlayer(index) {
        if (this.players.length > 3) {
            this.players.splice(index, 1);
        }
    },
    words: [
        'Playa', 'Montaña', 'Cerveza', 'Vino', 'Pizza', 'Hamburguesa', 'Fútbol', 'Baloncesto', 
        'Netflix', 'Cine', 'Perro', 'Gato', 'Coche', 'Moto', 'Invierno', 'Verano'
    ],
    currentWord: '',
    startGame() {
        // Filter empty names
        const validPlayers = this.players.filter(p => p.trim() !== '');
        if (validPlayers.length < 3) {
            alert('Mínimo 3 jugadores');
            return;
        }

        // Select a random word
        this.currentWord = this.words[Math.floor(Math.random() * this.words.length)];

        // Assign roles
        let roles = new Array(validPlayers.length).fill(this.currentWord); // Civilians get the word
        let impostorIndices = [];
        
        while(impostorIndices.length < this.impostorsCount) {
            let r = Math.floor(Math.random() * validPlayers.length);
            if(impostorIndices.indexOf(r) === -1) impostorIndices.push(r);
        }

        impostorIndices.forEach(index => roles[index] = 'IMPOSTOR 😈');
        
        this.roles = roles;
        this.step = 'playing';
        this.currentPlayerIndex = 0;
    },
    nextPlayer() {
        this.showRole = false;
        this.currentPlayerIndex++;
        if (this.currentPlayerIndex >= this.players.length) {
            this.step = 'finished';
        }
    }
}">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-black text-white mb-2">Impostor 🕵️‍♂️</h1>
        <p class="text-gray-400">Encuentra al mentiroso. Los civiles conocen la palabra secreta.</p>
    </div>

    <!-- Setup Phase -->
    <div x-show="step === 'setup'" class="bg-[#161616] border border-white/5 rounded-3xl p-8">
        <h3 class="font-bold text-xl mb-4 text-white">Jugadores</h3>
        <div class="space-y-3 mb-6">
            <template x-for="(player, index) in players" :key="index">
                <div class="flex gap-2">
                    <input type="text" x-model="players[index]" :placeholder="'Jugador ' + (index + 1)" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 transition">
                    <button @click="removePlayer(index)" class="p-3 bg-red-500/10 text-red-500 rounded-xl hover:bg-red-500/20" x-show="players.length > 3">✕</button>
                </div>
            </template>
        </div>
        <button @click="addPlayer()" class="w-full py-3 mb-6 bg-white/5 border border-dashed border-white/20 text-gray-400 rounded-xl hover:bg-white/10 font-bold hover:text-white transition">
            + Añadir Jugador
        </button>

        <button @click="startGame()" class="w-full py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-900/40 transition">
            Empezar Partida
        </button>
    </div>

    <!-- Playing Phase -->
    <div x-show="step === 'playing'" class="bg-[#161616] border border-white/5 rounded-3xl p-8 min-h-[400px] flex flex-col justify-center items-center text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Turno de <span x-text="players[currentPlayerIndex]" class="text-indigo-400"></span></h2>
        <p class="text-gray-500 mb-8">Pasa el móvil a este jugador.</p>

        <div x-show="!showRole">
            <button @click="showRole = true" class="px-8 py-4 bg-white text-black font-black text-xl rounded-2xl hover:scale-105 transition">
                Ver mi Rol
            </button>
        </div>

        <div x-show="showRole" class="animate-fade-in">
            <div class="text-5xl mb-4" x-text="roles[currentPlayerIndex] === 'IMPOSTOR 😈' ? '😈' : '🔒'"></div>
            
            <!-- Conditional Display -->
            <template x-if="roles[currentPlayerIndex] === 'IMPOSTOR 😈'">
                <div>
                    <h3 class="text-4xl font-black text-red-500 mb-2">ERES EL IMPOSTOR</h3>
                    <p class="text-gray-400 mb-8">Disimula. No conoces la palabra secreta.</p>
                </div>
            </template>
             <template x-if="roles[currentPlayerIndex] !== 'IMPOSTOR 😈'">
                <div>
                    <h3 class="text-xl font-bold text-gray-400 mb-2">La palabra es:</h3>
                    <h2 class="text-4xl font-black text-green-400 mb-8" x-text="roles[currentPlayerIndex]"></h2>
                </div>
            </template>
            
            <button @click="nextPlayer()" class="px-8 py-3 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition">
                Entendido, siguiente
            </button>
        </div>
    </div>

    <!-- Finished Phase -->
    <div x-show="step === 'finished'" class="text-center bg-[#161616] border border-white/5 rounded-3xl p-12">
        <h2 class="text-3xl font-black text-white mb-4">¡Partida Lista!</h2>
        <p class="text-gray-300 text-lg mb-8">Ahora debatid... ¿Quién es el impostor?</p>
        <button @click="step = 'setup'" class="px-8 py-3 bg-white text-black font-bold rounded-xl hover:bg-gray-200 transition">
            Jugar Otra Vez
        </button>
    </div>
    
    <div class="mt-8 text-center">
        <a href="{{ route('games.index') }}" class="text-gray-500 hover:text-white transition">← Volver a Juegos</a>
    </div>
</div>

<!-- Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>
@endsection
