@extends('layouts.app')

@section('content')
<div class="py-12 max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-black text-white mb-2">Yo Nunca... 🍻</h1>
        <p class="text-gray-400">Si lo has hecho, bebes.</p>
    </div>

    <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 md:p-12 relative overflow-hidden text-center min-h-[300px] flex flex-col justify-center items-center shadow-2xl">
        <div class="absolute inset-0 bg-gradient-to-br from-pink-900/10 to-transparent"></div>
        
        <h2 id="question" class="relative z-10 text-2xl md:text-4xl font-bold text-white mb-8 transition-opacity duration-300">
            ¿Preparados?
        </h2>

        <button onclick="nextQuestion()" class="relative z-10 px-8 py-4 bg-gradient-to-r from-pink-600 to-purple-600 rounded-2xl font-black text-xl text-white hover:scale-105 transition shadow-lg shadow-pink-900/30">
            Siguiente Carta
        </button>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('games.index') }}" class="text-gray-500 hover:text-white transition">← Volver a Juegos</a>
    </div>
</div>

<script>
    const questions = [
        "Yo nunca he besado a alguien en esta sala.",
        "Yo nunca he fingido estar borracho para ligar.",
        "Yo nunca he mandado un mensaje equivocado a un grupo de clase.",
        "Yo nunca he ligado con la pareja de un amigo.",
        "Yo nunca me he colado en una fiesta privada.",
        "Yo nunca he vomitado en una fiesta.",
        "Yo nunca he olvidado el nombre de alguien justo después de que me lo dijeran.",
        "Yo nunca he robado algo de una tienda o bar.",
        "Yo nunca he espiado el móvil de mi pareja o amigo.",
        "Yo nunca he mentido en este juego.",
        "Yo nunca he besado a un ex en una borrachera.",
        "Yo nunca he usado una app de citas solo por aburrimiento.",
        "Yo nunca he dudado de lo que quiero estudiar.",
        "Yo nunca me he escapado de una cita aburrida.",
        "Yo nunca he tenido un sueño extraño con alguien presente.",
        "Yo nunca he copiado en un examen importante.",
        "Yo nunca he dejado en visto a alguien a propósito.",
        "Yo nunca he usado el cepillo de dientes de otra persona por error.",
        "Yo nunca he dicho 'te quiero' sin sentirlo.",
        "Yo nunca he besado al hermano/a de un amigo.",
        "Yo nunca he orinado en una piscina pública.",
        "Yo nunca he sido expulsado de clase.",
        "Yo nunca me he quedado dormido en clase.",
        "Yo nunca he enviado un mensaje del que me arrepentí al instante.",
        "Yo nunca he stalkeado a alguien en redes sociales con una cuenta falsa.",
        "Yo nunca he fingido que me gusta un regalo.",
        "Yo nunca he salido de fiesta 3 días seguidos.",
        "Yo nunca he perdido el móvil en una fiesta.",
        "Yo nunca he despertado sin saber dónde estaba.",
        "Yo nunca he besado a más de 3 personas en una noche.",
        "Yo nunca he llorado en una discoteca.",
        "Yo nunca he roto algo en casa de un amigo y no lo he dicho.",
        "Yo nunca he mandado una captura de pantalla a la persona equivocada.",
        "Yo nunca he tenido un crush con un profesor/a.",
        "Yo nunca he ido a clase con resaca.",
        "Yo nunca he entrado al baño equivocado.",
        "Yo nunca he negado a un amigo delante de gente.",
        "Yo nunca he cantado en un karaoke.",
        "Yo nunca me he caído en público.",
        "Yo nunca he dicho que estaba enfermo para no salir.",
        "Yo nunca he comido comida de otra persona de la nevera.",
        "Yo nunca he hecho 'simpa' en un restaurante.",
        "Yo nunca he dicho que era soltero/a teniendo pareja.",
        "Yo nunca he sentido envidia de un amigo.",
        "Yo nunca he tenido una cita desastrosa.",
        "Yo nunca he dormido en la calle."
    ];

    function nextQuestion() {
        const questionEl = document.getElementById('question');
        questionEl.style.opacity = 0;
        
        setTimeout(() => {
            const random = questions[Math.floor(Math.random() * questions.length)];
            questionEl.innerText = random;
            questionEl.style.opacity = 1;
        }, 300);
    }
</script>
@endsection
