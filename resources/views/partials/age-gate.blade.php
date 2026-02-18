<!-- Age Verification Modal -->
<div id="age-gate" class="fixed inset-0 z-[9999] bg-black flex items-center justify-center p-4 hidden">
    <div class="bg-[#161616] border border-white/10 rounded-2xl max-w-md w-full p-8 text-center relative overflow-hidden shadow-2xl">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500"></div>
        
        <h2 class="text-3xl font-black text-white mb-4">PR3V1aSCLuB</h2>
        <div class="text-6xl mb-6">🔞</div>
        <h3 class="text-xl font-bold text-white mb-2">Acceso Restringido</h3>
        <p class="text-gray-400 mb-8">Debes tener al menos 18 años para acceder a esta plataforma. ¿Confirmas que eres mayor de edad?</p>
        
        <div class="space-y-3">
            <button id="age-confirm" class="w-full bg-white text-black font-bold py-3 px-6 rounded-xl hover:scale-105 transition transform">
                Sí, soy mayor de 18
            </button>
            <a href="https://google.com" class="block w-full bg-white/5 text-gray-400 font-medium py-3 px-6 rounded-xl hover:bg-white/10 transition">
                No, salir de aquí
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ageGate = document.getElementById('age-gate');
        const confirmBtn = document.getElementById('age-confirm');
        
        // Check if already verified
        if (!localStorage.getItem('age_verified')) {
            ageGate.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }
        
        confirmBtn.addEventListener('click', function() {
            localStorage.setItem('age_verified', 'true');
            ageGate.style.opacity = '0';
            ageGate.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                ageGate.classList.add('hidden');
                document.body.style.overflow = '';
            }, 500);
        });
    });
</script>
