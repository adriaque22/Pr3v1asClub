@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .leaflet-container {
        background: #000 !important;
    }
    .leaflet-tile-pane {
        filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%);
    }
</style>
<div class="py-8 max-w-2xl mx-auto">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-black mb-2">Crear Nueva Previa</h1>
        <p class="text-gray-400">Lleva la fiesta al siguiente nivel. Todos querrán estar ahí.</p>
    </div>

    <div class="bg-[#161616] border border-white/5 rounded-2xl p-8 relative overflow-hidden">
        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-xl">
                <ul class="list-disc list-inside text-red-500 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 relative z-10">
            @csrf
            
            <div class="space-y-1">
                <div class="flex justify-between items-center">
                    <label for="title" class="block text-sm font-bold text-gray-300">Título de la Previa 🥂</label>
                    <span id="title-counter" class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">0 / 40</span>
                </div>
                <input type="text" name="title" id="title" maxlength="40" onkeyup="updateCount('title', 40)" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition placeholder-gray-600" placeholder="Ej: Previa Legendaria antes de Teatro" required>
            </div>
 
            <div class="space-y-1">
                <div class="flex justify-between items-center">
                    <label for="description" class="block text-sm font-bold text-gray-300">Descripción de la Fiesta 📝</label>
                    <span id="description-counter" class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">0 / 250</span>
                </div>
                <textarea name="description" id="description" rows="3" maxlength="250" onkeyup="updateCount('description', 250)" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition placeholder-gray-600" placeholder="¿Qué vamos a hacer? ¿Música? ¿Juegos?"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Imagen de Portada</label>
                <input type="file" name="image" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-600 file:text-white hover:file:bg-pink-700" accept="image/*">
                <p class="text-xs text-gray-500 mt-1">Sube una imagen para tu evento (Opcional).</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1 md:col-span-2">
                    <label for="location" class="block text-sm font-bold text-gray-300">Ubicación de la Fiesta 📍</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-gray-500">📍</span>
                        <input type="text" name="location" id="location" value="{{ old('location') }}" class="w-full bg-black/50 border border-white/10 rounded-xl pl-10 pr-4 py-3 text-white focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition placeholder-gray-600" placeholder="Selecciona en el mapa o escribe aquí..." required>
                    </div>
                    
                    <!-- Leaflet Map Selector -->
                    <div class="mt-3 space-y-2">
                        <div id="map-selector" class="rounded-xl overflow-hidden h-64 border border-white/10 relative z-0"></div>
                        <p class="text-[10px] text-gray-500 mt-1 ml-1 italic">🖱️ Haz click en el mapa para marcar el sitio exacto de la fiesta.</p>
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="date" class="block text-sm font-bold text-gray-300">Fecha y Hora ⏰</label>
                    <input type="datetime-local" name="date" id="date" value="{{ old('date') }}" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition [color-scheme:dark]" required>
                </div>
            </div>

            <div class="flex items-center space-x-3 bg-white/5 p-4 rounded-xl border border-white/5">
                <input type="checkbox" name="is_private" id="is_private" class="w-5 h-5 rounded border-gray-600 text-pink-600 focus:ring-pink-500 bg-gray-700">
                <label for="is_private" class="text-sm font-medium text-gray-300 cursor-pointer select-none">
                    <span class="block text-white font-bold">Evento Privado</span>
                    <span class="block text-xs font-normal text-gray-500">Solo gente con invitación podrá unirse.</span>
                </label>
            </div>

            <div class="flex items-center space-x-3 bg-yellow-500/5 p-4 rounded-xl border border-yellow-500/10 {{ !Auth::user()->is_premium ? 'opacity-50' : '' }}">
                <input type="checkbox" name="is_premium_only" id="is_premium_only" class="w-5 h-5 rounded border-gray-600 text-yellow-500 focus:ring-yellow-500 bg-gray-700" {{ !Auth::user()->is_premium ? 'disabled' : '' }}>
                <label for="is_premium_only" class="text-sm font-medium text-gray-300 {{ Auth::user()->is_premium ? 'cursor-pointer' : 'cursor-not-allowed' }} select-none">
                    <span class="block text-yellow-500 font-bold flex items-center gap-1">
                        Exclusivo Premium 👑
                    </span>
                    <span class="block text-xs font-normal text-gray-500">Solo usuarios con membresía Premium podrán ver y unirse a este evento.</span>
                    @if(!Auth::user()->is_premium)
                        <a href="{{ route('premium.index') }}" class="text-[10px] text-yellow-600 underline font-bold">Consigue Premium para desbloquear</a>
                    @endif
                </label>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 rounded-xl bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-500 hover:to-purple-500 text-white font-bold text-lg shadow-lg shadow-pink-600/20 transition transform hover:-translate-y-1">
                    🚀 Publicar Previa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function updateCount(field, max) {
        const input = document.getElementById(field);
        const counter = document.getElementById(field + '-counter');
        counter.innerText = input.value.length + ' / ' + max;
        
        if (input.value.length >= max) {
            counter.classList.add('text-pink-500');
        } else {
            counter.classList.remove('text-pink-500');
        }
    }

    // Leaflet Map Logic
    const map = L.map('map-selector').setView([40.4168, -3.7038], 13); // Default to Madrid
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker;

    map.on('click', function(e) {
        const { lat, lng } = e.latlng;
        
        if (marker) {
            marker.setLatLng(e.latlng);
        } else {
            marker = L.marker(e.latlng).addTo(map);
        }

        // Reverse Geocoding using Nominatim (Free)
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
            .then(response => response.json())
            .then(data => {
                const address = data.display_name;
                document.getElementById('location').value = address;
            })
            .catch(err => {
                // Fallback to coordinates if geocoding fails
                document.getElementById('location').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            });
    });

    // Set min date to now
    document.addEventListener('DOMContentLoaded', function() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        
        document.getElementById('date').min = `${year}-${month}-${day}T${hours}:${minutes}`;
        
        // Initial count updates if there's old data
        updateCount('title', 40);
        updateCount('description', 250);
    });
</script>
@endsection
