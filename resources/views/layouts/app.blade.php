<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PR3V1aSCLuB') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800|outfit:400,500,700,900" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Instrument Sans', 'sans-serif'],
                        },
                    }
                }
            }
        </script>
        <style>
            .display-font { font-family: 'Outfit', sans-serif; }
        </style>
    @endif
    
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        h1, h2, h3, h4, h5, h6, .display-font { font-family: 'Outfit', sans-serif; }
    </style>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>👑</text></svg>">
</head>
<body class="bg-[#0a0a0a] text-gray-100 antialiased selection:bg-pink-500 selection:text-white">
    <div class="min-h-screen flex flex-col relative overflow-hidden">
        
        <!-- Background Blobs -->
        <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-purple-900/20 rounded-full blur-[120px] animate-pulse"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-pink-900/20 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s;"></div>
        </div>

        <!-- Navigation -->
        <nav class="border-b border-white/5 bg-black/30 backdrop-blur-xl sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center gap-4 lg:gap-6">
                        <a href="{{ url('/') }}" class="text-2xl font-black tracking-tighter bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500 text-transparent bg-clip-text hover:opacity-90 transition decoration-0 whitespace-nowrap">
                            PR3V1aSCLuB
                        </a>
                        <div class="hidden md:flex items-center space-x-0.5">
                            <a href="{{ route('events.index') }}" class="text-gray-400 hover:text-white hover:bg-white/5 px-3 py-2 rounded-full text-sm font-medium transition duration-200 whitespace-nowrap">Eventos</a>
                            <a href="{{ route('games.index') }}" class="text-gray-400 hover:text-white hover:bg-white/5 px-3 py-2 rounded-full text-sm font-medium transition duration-200 whitespace-nowrap">Juegos</a>
                            <a href="{{ route('shop.index') }}" class="text-gray-400 hover:text-white hover:bg-white/5 px-3 py-2 rounded-full text-sm font-medium transition duration-200 whitespace-nowrap">Tienda</a>
                            <a href="{{ route('roulette.index') }}" class="text-gray-400 hover:text-white hover:bg-white/5 px-3 py-2 rounded-full text-sm font-medium transition duration-200 flex items-center gap-1 whitespace-nowrap">Ruleta 🎡</a>
                            <a href="{{ route('ranking.index') }}" class="text-gray-400 hover:text-white hover:bg-white/5 px-3 py-2 rounded-full text-sm font-medium transition duration-200 whitespace-nowrap">Ranking</a>
                            <a href="{{ route('premium.index') }}" class="text-yellow-500 hover:text-yellow-400 hover:bg-yellow-500/10 px-3 py-2 rounded-full text-sm font-bold transition duration-200 flex items-center gap-1 whitespace-nowrap">
                                <span>Premium</span> 👑
                            </a>
                            <a href="{{ route('suggestions.index') }}" class="text-gray-400 hover:text-white hover:bg-white/5 px-3 py-2 rounded-full text-sm font-medium transition duration-200 whitespace-nowrap">Sugerencias</a>
                            <a href="{{ route('community.index') }}" class="text-gray-400 hover:text-white hover:bg-white/5 px-3 py-2 rounded-full text-sm font-medium transition duration-200 whitespace-nowrap">Comunidad</a>
                            <a href="{{ route('profile.show') }}" class="text-gray-400 hover:text-white hover:bg-white/5 px-3 py-2 rounded-full text-sm font-medium transition duration-200 whitespace-nowrap">Perfil</a>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6">
                        <a href="{{ route('coins.index') }}" class="hidden sm:flex items-center space-x-2 bg-gradient-to-r from-yellow-500/10 to-transparent border border-yellow-500/20 rounded-full pl-3 pr-4 py-1.5 backdrop-blur-md hover:border-yellow-500/50 hover:bg-yellow-500/20 transition cursor-pointer group">
                             <div class="group-hover:scale-110 transition duration-300">
                                <span class="text-yellow-400 text-lg">✦</span>
                             </div>
                            <div class="flex flex-col leading-none">
                                <span class="text-xs text-yellow-500 font-bold uppercase tracking-wide group-hover:text-yellow-400">Coins</span>
                                <span class="text-sm font-bold text-yellow-100">{{ number_format(auth()->user()->coins ?? 0) }}</span>
                            </div>
                        </a>
                        
                        <!-- Notifications -->
                        <button class="relative group p-2 rounded-full hover:bg-white/5 transition">
                            <div class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full ring-2 ring-black"></div>
                            <svg class="w-6 h-6 text-gray-400 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </button>
                        
                        <!-- Logout Form (Hidden) -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>

                        <div class="relative group">
                            <button class="flex items-center space-x-3 focus:outline-none">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-pink-500 to-indigo-600 p-[2px]">
                                    <div class="w-full h-full rounded-full bg-black flex items-center justify-center overflow-hidden">
                                        <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name ?? 'User').'&background=random' }}" alt="Avatar" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition">
                                    </div>
                                </div>
                            </button>
                            
                            <!-- Dropdown -->
                            <div class="absolute right-0 top-full pt-2 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200 transform origin-top-right z-50">
                                <div class="bg-[#161616] border border-white/10 rounded-xl shadow-xl py-2">
                                    <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white">Mi Perfil</a>
                                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm text-red-400 hover:bg-white/5 hover:text-red-300">Cerrar Sesión</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-grow relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="border-t border-white/5 bg-black/20 backdrop-blur-lg py-12 mt-12 relative z-10">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <p class="text-2xl font-black bg-gradient-to-r from-gray-700 to-gray-500 text-transparent bg-clip-text mb-4">PR3V1aSCLuB</p>
                
                <!-- Social Media Links -->
                <div class="flex justify-center gap-6 mb-8">
                    <a href="https://www.instagram.com/pr3v1asclub/" target="_blank" class="text-gray-500 hover:text-pink-500 transition transform hover:scale-110">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.468 2.53c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                    </a>
                    <a href="https://x.com/pr3v1as81836" target="_blank" class="text-gray-500 hover:text-white transition transform hover:scale-110">
                         <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://www.tiktok.com/@pr3v1asclub" target="_blank" class="text-gray-500 hover:text-pink-500 transition transform hover:scale-110">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.35-1.17 1.09-1.07 1.93.03.5.25.96.61 1.28.91.83 2.36.94 3.43.43 1.01-.48 1.43-1.67 1.43-2.78V.02z"/></svg>
                    </a>
                </div>

                <div class="text-gray-500 text-sm space-y-2">
                    <p>&copy; {{ date('Y') }} PR3V1aSCLuB. Made for the party.</p>
                </div>
            </div>
        </footer>

        @include('partials.age-gate')
    </div>
    @yield('scripts')
</body>
</html>
