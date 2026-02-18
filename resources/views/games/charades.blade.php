@extends('layouts.app')

@section('content')
<div class="py-12 flex flex-col items-center justify-center min-h-[60vh]">
    <div class="text-center mb-12">
        <h1 class="text-5xl font-black text-white mb-4">🎭 Mímica</h1>
        <p class="text-gray-400 text-xl">El tiempo corre... ¡No digas ni una palabra!</p>
    </div>

    <div class="bg-[#161616] border border-white/10 rounded-3xl p-12 text-center max-w-2xl w-full shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-green-400 to-blue-500"></div>
        
        <div id="game-display">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Palabra / Acción</h2>
            <div class="text-6xl font-black text-white mb-8" id="word-to-act">---</div>
            
            <div id="timer" class="text-4xl font-mono text-pink-500 mb-8">01:00</div>

            <div class="flex gap-4 justify-center">
                <button onclick="startTimer()" id="start-btn" class="px-8 py-3 bg-green-600 hover:bg-green-500 text-white font-bold rounded-xl transition">
                    EMPEZAR TIEMPO ⏱️
                </button>
                <button onclick="nextWord()" class="px-8 py-3 bg-white/5 border border-white/10 text-white font-bold rounded-xl hover:bg-white/10 transition">
                    CAMBIAR PALABRA 🔄
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const words = [
        "Escalar el Everest", "Hacer un TikTok", "Cocinando una paella", 
        "Spider-Man", "Baile de graduación", "Jugando al padel", 
        "Resaca mortal", "Ir de rebajas", "Ponerse un condón", 
        "Hacerse un tatuaje", "Un DJ en Coachella", "Un mimo atrapado",
        "Titanic", "Pedir un aumento", "Escrutar una piñata"
    ];

    let timerInterval;
    let timeLeft = 60;

    function nextWord() {
        const word = words[Math.floor(Math.random() * words.length)];
        document.getElementById('word-to-act').innerText = word;
        resetTimer();
    }

    function startTimer() {
        if (timerInterval) return;
        
        document.getElementById('start-btn').disabled = true;
        document.getElementById('start-btn').classList.add('opacity-50');

        timerInterval = setInterval(() => {
            timeLeft--;
            updateTimerDisplay();

            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                timerInterval = null;
                alert("¡SE ACABÓ EL TIEMPO! 💥");
                resetTimer();
            }
        }, 1000);
    }

    function resetTimer() {
        clearInterval(timerInterval);
        timerInterval = null;
        timeLeft = 60;
        updateTimerDisplay();
        document.getElementById('start-btn').disabled = false;
        document.getElementById('start-btn').classList.remove('opacity-50');
    }

    function updateTimerDisplay() {
        const min = Math.floor(timeLeft / 60);
        const sec = timeLeft % 60;
        document.getElementById('timer').innerText = `${min.toString().padStart(2, '0')}:${sec.toString().padStart(2, '0')}`;
    }

    nextWord();
</script>
@endsection
