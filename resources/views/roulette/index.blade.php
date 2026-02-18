@extends('layouts.app')

@section('content')
<div class="py-12 flex flex-col items-center justify-center min-h-[70vh]">
    <div class="text-center mb-12">
        <h1 class="text-5xl font-black text-white mb-4">🎰 Ruleta Diaria</h1>
        <p class="text-gray-400 text-xl">Tu dosis diaria de suerte. ¿Qué te deparará hoy el destino?</p>
    </div>

    <div class="relative w-80 h-80 md:w-[450px] md:h-[450px]">
        <!-- High-end Indicator -->
        <div class="absolute -top-6 left-1/2 -translate-x-1/2 z-30 filter drop-shadow(0 0 10px rgba(255,0,0,0.5))">
            <svg width="40" height="50" viewBox="0 0 40 50">
                <path d="M20 50 L40 0 L0 0 Z" fill="#ff4b2b" />
            </svg>
        </div>

        <!-- The Wheel Container -->
        <div class="relative w-full h-full p-4 bg-gradient-to-b from-white/10 to-transparent rounded-full border border-white/5 backdrop-blur-sm">
            <div id="wheel-container" class="w-full h-full rounded-full shadow-[0_0_100px_rgba(236,72,153,0.2)] transition-transform duration-[6s] ease-[cubic-bezier(0.15,0,0.15,1)]">
                <svg viewBox="0 0 100 100" class="w-full h-full overflow-visible">
                    <defs>
                        <filter id="shadow">
                            <feDropShadow dx="0" dy="0" stdDeviation="0.5" flood-color="black"/>
                        </filter>
                    </defs>
                    <!-- We'll define 8 slices for variety -->
                    <g id="slices">
                        <!-- Slice 1: Nada -->
                        <path d="M50 50 L50 0 A50 50 0 0 1 85.35 14.65 Z" fill="#111" />
                        <!-- Slice 2: 50 Coins -->
                        <path d="M50 50 L85.35 14.65 A50 50 0 0 1 100 50 Z" fill="#ff4b2b" />
                        <!-- Slice 3: Nada -->
                        <path d="M50 50 L100 50 A50 50 0 0 1 85.35 85.35 Z" fill="#1a1a1a" />
                        <!-- Slice 4: 500 Coins -->
                        <path d="M50 50 L85.35 85.35 A50 50 0 0 1 50 100 Z" fill="#ff416c" />
                        <!-- Slice 5: Nada -->
                        <path d="M50 50 L50 100 A50 50 0 0 1 14.65 85.35 Z" fill="#111" />
                        <!-- Slice 6: DISCO -->
                        <path d="M50 50 L14.65 85.35 A50 50 0 0 1 0 50 Z" fill="#232526" />
                        <!-- Slice 7: 50 Coins -->
                        <path d="M50 50 L0 50 A50 50 0 0 1 14.65 14.65 Z" fill="#ff4b2b" />
                        <!-- Slice 8: 5000 Coins -->
                        <path d="M50 50 L14.65 14.65 A50 50 0 0 1 50 0 Z" fill="#f9d423" />
                    </g>
                    
                    <!-- Labels -->
                    <g fill="white" font-weight="900" font-size="3" text-anchor="middle" style="filter: url(#shadow)">
                        <text transform="translate(62 25) rotate(22.5)">NADA 💨</text>
                        <text transform="translate(85 42) rotate(67.5)">50 🪙</text>
                        <text transform="translate(85 58) rotate(112.5)">NADA 💨</text>
                        <text transform="translate(62 75) rotate(157.5)">500 💰</text>
                        <text transform="translate(38 75) rotate(202.5)">NADA 💨</text>
                        <text transform="translate(15 58) rotate(247.5)">DISCO 🎫</text>
                        <text transform="translate(15 42) rotate(292.5)">50 🪙</text>
                        <text transform="translate(38 25) rotate(337.5)">5000 👑</text>
                    </g>

                    <circle cx="50" cy="50" r="8" fill="#161616" stroke="white" stroke-width="0.5" />
                    <text x="50" y="52" font-size="6" text-anchor="middle">🍀</text>
                </svg>
            </div>
        </div>
    </div>

    <div class="mt-12 text-center">
        @if($canSpin)
            <button id="spin-btn" onclick="spinWheel()" class="group relative px-12 py-5 bg-white text-black font-black text-xl rounded-2xl hover:scale-105 active:scale-95 transition-all shadow-[0_20px_50px_rgba(255,255,255,0.1)] overflow-hidden">
                <span class="relative z-10 flex items-center gap-3">
                    GIRAR RULETA 🎰
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-pink-500 to-purple-600 opacity-0 group-hover:opacity-10 transition-opacity"></div>
            </button>
        @else
            <div class="bg-white/5 border border-white/10 rounded-2xl px-10 py-6 backdrop-blur-md">
                <p class="text-white font-black mb-1">PRÓXIMO GIRO DISPONIBLE</p>
                <p class="text-pink-500 font-mono text-2xl" id="countdown">--:--:--</p>
            </div>
        @endif
        
        <div id="result-message" class="mt-10 min-h-[4rem]">
            <!-- Result goes here -->
        </div>
    </div>
</div>

<script>
    let isSpinning = false;
    let currentRotation = 0;

    function spinWheel() {
        if (isSpinning) return;
        
        const btn = document.getElementById('spin-btn');
        if (btn) btn.disabled = true;
        isSpinning = true;

        fetch('{{ route("roulette.spin") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const wheel = document.getElementById('wheel-container');
                
                // Map result to slice angles
                // Slice 1 (Nada): 0-45
                // Slice 2 (50): 45-90
                // Slice 3 (Nada): 90-135
                // Slice 4 (500): 135-180
                // Slice 5 (Nada): 180-225
                // Slice 6 (Disco): 225-270
                // Slice 7 (50): 270-315
                // Slice 8 (5000): 315-360
                
                let targetAngle = 0;
                if (data.type === 'nothing') {
                    // Zones 1, 3, or 5
                    const zones = [22.5, 112.5, 202.5];
                    targetAngle = zones[Math.floor(Math.random() * zones.length)];
                } else if (data.prize === 50) {
                    // Zones 2 or 7
                    const zones = [67.5, 292.5];
                    targetAngle = zones[Math.floor(Math.random() * zones.length)];
                } else if (data.prize === 500) {
                    targetAngle = 157.5;
                } else if (data.prize === 'entrada_disco') {
                    targetAngle = 247.5;
                } else if (data.prize === 5000) {
                    targetAngle = 337.5;
                }

                // Calculate spin: current + minimum 5 turns + offset to land on target
                // The indicator is at the top (angle 0). 
                // To make the wheel stop with targetAngle AT THE TOP, 
                // we rotate the wheel BY (360 - targetAngle).
                const stopAngle = (360 - targetAngle);
                
                // Add lots of full spins
                currentRotation += 2160 + stopAngle - (currentRotation % 360);
                
                wheel.style.transform = `rotate(${currentRotation}deg)`;

                setTimeout(() => {
                    const resultContainer = document.getElementById('result-message');
                    let colorClass = 'text-white';
                    if (data.type === 'coins') colorClass = 'text-yellow-400';
                    if (data.type === 'item') colorClass = 'text-green-400';
                    if (data.type === 'nothing') colorClass = 'text-gray-500';

                    resultContainer.innerHTML = `
                        <div class="animate-bounce">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">¡Premio obtenido!</p>
                            <h2 class="text-4xl font-black ${colorClass}">${data.label}</h2>
                        </div>
                    `;
                    
                    isSpinning = false;
                    // Proactive refresh or button removal would go here
                }, 6000);
            } else {
                alert(data.message);
                isSpinning = false;
            }
        });
    }

    // Optional Countdown for better UX
    @if(!$canSpin)
    const nextSpinTime = new Date('{{ \Carbon\Carbon::tomorrow()->startOfDay()->toRfc2822String() }}');
    function updateCountdown() {
        const now = new Date();
        const diff = nextSpinTime - now;
        if (diff <= 0) {
            window.location.reload();
            return;
        }
        const h = Math.floor(diff / 3600000).toString().padStart(2, '0');
        const m = Math.floor((diff % 3600000) / 60000).toString().padStart(2, '0');
        const s = Math.floor((diff % 60000) / 1000).toString().padStart(2, '0');
        document.getElementById('countdown').innerText = `${h}:${m}:${s}`;
    }
    setInterval(updateCountdown, 1000);
    updateCountdown();
    @endif
</script>
@endsection
