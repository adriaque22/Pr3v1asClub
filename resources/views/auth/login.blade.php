<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | PR3V1aSCLuB</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800|outfit:400,500,700,900" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Instrument Sans', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        h1, h2, h3, h4, buttons { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#050505] text-white h-screen overflow-hidden flex items-center justify-center relative">
    
    <!-- Background Effects -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-20%] left-[-10%] w-[50%] h-[50%] bg-purple-900/20 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[50%] h-[50%] bg-pink-900/20 rounded-full blur-[100px] animate-pulse" style="animation-delay: 2s"></div>
        <div class="absolute top-[40%] left-[40%] w-[20%] h-[20%] bg-indigo-900/10 rounded-full blur-[80px]"></div>
    </div>

    <!-- Login Card -->
    <div class="relative z-10 w-full max-w-md p-8">
        <div class="bg-[#121212] border border-white/5 rounded-3xl p-8 md:p-10 shadow-2xl backdrop-blur-xl relative overflow-hidden group">
            <div class="absolute top-0 transform -translate-x-1/2 left-1/2 w-48 h-1 bg-gradient-to-r from-transparent via-pink-500 to-transparent opacity-50"></div>
            
            <div class="text-center mb-10">
                <h1 class="text-4xl font-black tracking-tight mb-2 bg-gradient-to-r from-white via-gray-200 to-gray-400 text-transparent bg-clip-text">PR3V1aSCLuB</h1>
                <p class="text-gray-500 text-sm">Entra a la mejor comunidad de previas</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Usuario o Email</label>
                    <input type="text" name="email" required class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none" placeholder="admin o tu@email.com">
                    @error('email')
                        <span class="text-pink-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Contraseña</label>
                    <input type="password" name="password" required class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none" placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center text-gray-400 gap-2 cursor-pointer hover:text-white transition">
                        <input type="checkbox" class="rounded bg-white/10 border-white/20 text-pink-500 focus:ring-pink-500">
                        Recordarme
                    </label>
                    <a href="#" class="text-pink-400 hover:text-pink-300 transition">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="w-full py-4 bg-gradient-to-r from-pink-600 to-purple-600 rounded-xl font-bold text-white text-lg shadow-lg hover:shadow-pink-500/20 hover:scale-[1.02] transition duration-300">
                    Entrar
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-500 text-sm">
                    ¿No tienes cuenta? 
                    <a href="{{ route('register') }}" class="text-white font-bold hover:text-pink-400 transition">Regístrate</a>
                </p>
            </div>
        </div>
        
        <div class="text-center mt-6 text-gray-600 text-xs">
            <p>&copy; {{ date('Y') }} PR3V1aSCLuB. All rights reserved.</p>
        </div>
    </div>

    @include('partials.age-gate')
</body>
</html>
