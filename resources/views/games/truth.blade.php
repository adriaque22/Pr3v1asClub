@extends('layouts.app')

@section('content')
<div class="py-12 max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-black text-white mb-2">Verdad o Reto 🔥</h1>
        <p class="text-gray-400">¿Te atreves o confiesas?</p>
    </div>

    <!-- Mode Selection -->
    <div id="mode-selection" class="bg-[#161616] border border-white/5 rounded-3xl p-8 md:p-12 text-center shadow-2xl">
        <div class="grid grid-cols-2 gap-6">
            <button onclick="startGame('truth')" class="p-8 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 hover:scale-105 transition shadow-lg shadow-blue-900/30 group">
                <span class="text-4xl block mb-2 group-hover:rotate-12 transition">😇</span>
                <span class="text-2xl font-black text-white">VERDAD</span>
            </button>
            <button onclick="startGame('dare')" class="p-8 rounded-2xl bg-gradient-to-br from-red-600 to-pink-700 hover:scale-105 transition shadow-lg shadow-red-900/30 group">
                <span class="text-4xl block mb-2 group-hover:rotate-12 transition">😈</span>
                <span class="text-2xl font-black text-white">RETO</span>
            </button>
        </div>
    </div>

    <!-- Game Display -->
    <div id="game-display" class="hidden bg-[#161616] border border-white/5 rounded-3xl p-8 md:p-12 relative overflow-hidden text-center min-h-[300px] flex flex-col justify-center items-center shadow-2xl">
        <div id="bg-gradient" class="absolute inset-0 bg-gradient-to-br from-blue-900/10 to-transparent transition-colors duration-500"></div>
        
        <span id="type-label" class="relative z-10 text-xs font-bold uppercase tracking-widest mb-4 px-3 py-1 rounded bg-white/10 text-white">
            VERDAD
        </span>

        <h2 id="question" class="relative z-10 text-2xl md:text-3xl font-bold text-white mb-8 transition-opacity duration-300">
            ...
        </h2>

        <div class="relative z-10 flex gap-4">
            <button onclick="resetGame()" class="px-6 py-3 bg-white/10 hover:bg-white/20 rounded-xl font-bold text-white transition">
                Cambiar Modo
            </button>
            <button onclick="nextCard()" id="next-btn" class="px-6 py-3 bg-white text-black rounded-xl font-bold hover:scale-105 transition">
                Otra Carta
            </button>
        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('games.index') }}" class="text-gray-500 hover:text-white transition">← Volver a Juegos</a>
    </div>
</div>

<script>
    let currentMode = 'truth';

    const truths = [
        "¿Quién de esta sala te cae mejor?",
        "¿Qué es lo peor que has hecho en clase?",
        "¿Alguna vez has plagiado un trabajo?",
        "¿Cuál es tu mayor miedo?",
        "¿Qué es lo más vergonzoso que te ha pasado en público?",
        "¿A quién de aquí elegirías para sobrevivir en una isla desierta?",
        "¿Has mentido para no salir con amigos?",
        "¿Cuál es tu mayor inseguridad?",
        "¿Qué mentira has dicho a tus padres recientemente?",
        "¿Has espiado a alguien en redes sociales hoy?",
        "¿Cuándo fue la última vez que lloraste y por qué?",
        "¿Qué harías si fueras invisible por un día?",
         "¿Quién es tu crush famoso?",
         "¿Qué es lo que más te molesta de la persona a tu derecha?",
    ];

    const dares = [
        "Manda un mensaje a tu mejor amigo diciendo 'Tenemos que hablar'.",
        "Haz un baile gracioso en medio del círculo.",
        "Bebe un vaso de agua sin usar las manos.",
        "Deja que el grupo envíe un emoji random a tu último chat.",
        "Intercambia un zapato con la persona de tu izquierda.",
        "Haz 20 sentadillas.",
        "Imita a un profesor o famoso hasta que alguien lo adivine.",
        "Grita '¡Me encanta estudiar!' por la ventana.",
        "Habla con acento extranjero durante 2 rondas.",
        "Deja que alguien te despeine el pelo.",
        "Bebe un trago de una mezcla rara que haga el grupo (no tóxica).",
        "Haz una postura de yoga difícil durante 30 segundos.",
        "Sube una foto haciendo el tonto a tu historia (y bórrala en 10 min).",
    ];

    function startGame(mode) {
        currentMode = mode;
        document.getElementById('mode-selection').classList.add('hidden');
        document.getElementById('game-display').classList.remove('hidden');
        
        const bgGradient = document.getElementById('bg-gradient');
        const nextBtn = document.getElementById('next-btn');
        const typeLabel = document.getElementById('type-label');

        if (mode === 'truth') {
            bgGradient.className = "absolute inset-0 bg-gradient-to-br from-blue-900/20 to-transparent";
            typeLabel.innerText = "VERDAD";
            typeLabel.className = "relative z-10 text-xs font-bold uppercase tracking-widest mb-4 px-3 py-1 rounded bg-blue-500/20 text-blue-300 border border-blue-500/30";
            nextBtn.className = "px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-bold hover:scale-105 transition shadow-lg shadow-blue-500/20";
        } else {
            bgGradient.className = "absolute inset-0 bg-gradient-to-br from-red-900/20 to-transparent";
            typeLabel.innerText = "RETO";
            typeLabel.className = "relative z-10 text-xs font-bold uppercase tracking-widest mb-4 px-3 py-1 rounded bg-red-500/20 text-red-300 border border-red-500/30";
            nextBtn.className = "px-6 py-3 bg-red-600 hover:bg-red-500 text-white rounded-xl font-bold hover:scale-105 transition shadow-lg shadow-red-500/20";
        }

        nextCard();
    }

    function nextCard() {
        const questionEl = document.getElementById('question');
        questionEl.style.opacity = 0;
        
        setTimeout(() => {
            const list = currentMode === 'truth' ? truths : dares;
            const random = list[Math.floor(Math.random() * list.length)];
            questionEl.innerText = random;
            questionEl.style.opacity = 1;
        }, 200);
    }

    function resetGame() {
        document.getElementById('mode-selection').classList.remove('hidden');
        document.getElementById('game-display').classList.add('hidden');
    }
</script>
@endsection
