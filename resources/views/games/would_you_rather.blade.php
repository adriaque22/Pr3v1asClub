@extends('layouts.app')

@section('content')
<div class="py-12 flex flex-col items-center justify-center min-h-[60vh]">
    <div class="text-center mb-12">
        <h1 class="text-5xl font-black text-white mb-4">🌓 ¿Qué Prefieres?</h1>
        <p class="text-gray-400 text-xl">Elecciones imposibles para gente que quiere lío.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-4xl">
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-900 p-8 rounded-3xl text-center shadow-xl hover:scale-105 transition cursor-pointer group border-4 border-transparent hover:border-white">
            <h3 class="text-2xl font-bold text-white mb-4">Opción A</h3>
            <p class="text-lg text-white/80" id="option-a">Saber siempre cuándo te están mintiendo.</p>
        </div>

        <div class="bg-gradient-to-br from-pink-600 to-pink-900 p-8 rounded-3xl text-center shadow-xl hover:scale-105 transition cursor-pointer group border-4 border-transparent hover:border-white">
            <h3 class="text-2xl font-bold text-white mb-4">Opción B</h3>
            <p class="text-lg text-white/80" id="option-b">Que nunca te pillen cuando mientes tú.</p>
        </div>
    </div>

    <button onclick="nextQuestion()" class="mt-12 px-12 py-4 bg-white text-black font-black rounded-full hover:bg-gray-200 transition shadow-2xl uppercase tracking-widest">
        SIGUIENTE DILEMA 🎲
    </button>
</div>

<script>
    const questions = [
        ["Saber siempre cuándo te están mintiendo.", "Que nunca te pillen cuando mientes tú."],
        ["Tener que decir todo lo que piensas.", "No poder volver a hablar nunca."],
        ["Ser la persona más divertida pero fea.", "Ser la más guapa pero aburridísima."],
        ["Vivir sin música para siempre.", "Vivir sin televisión/cine para siempre."],
        ["Viajar al futuro 100 años.", "Viajar al pasado 100 años."],
        ["Poder volar pero solo a paso de tortuga.", "Ser invisible pero solo cuando nadie te mira."],
        ["Tener un botón de rebobinar en tu vida.", "Tener un botón de pausa en tu vida."]
    ];

    function nextQuestion() {
        const q = questions[Math.floor(Math.random() * questions.length)];
        document.getElementById('option-a').innerText = q[0];
        document.getElementById('option-b').innerText = q[1];
    }
</script>
@endsection
