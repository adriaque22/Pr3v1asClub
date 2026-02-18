@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-5xl font-black text-white mb-6 tracking-tight flex items-center justify-center gap-4">
                Eleva tu Experiencia al <span class="bg-gradient-to-r from-yellow-400 via-yellow-200 to-yellow-600 text-transparent bg-clip-text">Nivel Premium</span>
                @if(Auth::user()->is_premium)
                    <span class="text-4xl">👑</span>
                @endif
            </h1>
            <p class="text-gray-400 text-xl max-w-2xl mx-auto leading-relaxed">
                Únete a la élite de PR3V1aSCLuB y disfruta de beneficios exclusivos, sin límites y recompensas mensuales.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-6 py-4 rounded-2xl mb-12 flex items-center gap-3 animate-bounce">
                <span class="text-2xl">🎉</span>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-6 py-4 rounded-2xl mb-12 flex items-center gap-3">
                <span class="text-2xl">⚠️</span>
                <span>{{ session('error') }}</span>
                <a href="{{ route('coins.index') }}" class="ml-auto text-sm font-bold underline">Comprar Coins</a>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-blue-500/10 border border-blue-500/20 text-blue-300 px-6 py-4 rounded-2xl mb-12 flex items-center gap-3">
                <span class="text-2xl">ℹ️</span>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Pricing Card -->
        <div class="relative group">
            <div class="absolute -inset-1 bg-gradient-to-r from-yellow-600 via-yellow-300 to-yellow-600 rounded-[2.5rem] blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
            
            <div class="relative bg-[#111] border border-white/10 rounded-[2rem] p-8 md:p-12 overflow-hidden">
                <!-- Decorative Elements -->
                <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-yellow-500/10 rounded-full blur-3xl"></div>
                
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-500/10 border border-yellow-500/20 text-yellow-500 text-xs font-bold uppercase tracking-widest mb-6">
                            Suscripción VIP
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-8">Beneficios Exclusivos</h2>
                        
                        <ul class="space-y-6">
                            <li class="flex items-start gap-4">
                                <div class="w-6 h-6 rounded-full bg-yellow-500/20 flex items-center justify-center shrink-0 mt-1">
                                    <svg class="w-3.5 h-3.5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <span class="text-white font-bold block">5,000 Coins Mensuales</span>
                                    <span class="text-gray-400 text-sm">Recibe crédito gratis todos los meses para usar en la tienda o apuestas.</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-6 h-6 rounded-full bg-yellow-500/20 flex items-center justify-center shrink-0 mt-1">
                                    <svg class="w-3.5 h-3.5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <span class="text-white font-bold block">Eventos Ilimitados</span>
                                    <span class="text-gray-400 text-sm">Crea y únete a todas las previas que quieras, sin restricciones.</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-6 h-6 rounded-full bg-yellow-500/20 flex items-center justify-center shrink-0 mt-1">
                                    <svg class="w-3.5 h-3.5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <span class="text-white font-bold block">Accesos Exclusivos</span>
                                    <span class="text-gray-400 text-sm">Acceso prioritario a previas marcadas como "Solo Premium".</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-6 h-6 rounded-full bg-yellow-500/20 flex items-center justify-center shrink-0 mt-1">
                                    <svg class="w-3.5 h-3.5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <span class="text-white font-bold block">Insignia Dorada</span>
                                    <span class="text-gray-400 text-sm">Destaca en la comunidad con un perfil y nombre con estilo premium.</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-3xl p-8 text-center flex flex-col justify-center">
                        @if(Auth::user()->is_premium)
                            <div class="mb-8">
                                <span class="text-6xl mb-4 block">🏆</span>
                                <h3 class="text-2xl font-bold text-white mb-2">Ya eres Miembro</h3>
                                <p class="text-gray-400">Gracias por apoyar a la comunidad.</p>
                            </div>
                            <div class="p-4 bg-yellow-500/10 border border-yellow-500/20 rounded-xl">
                                <p class="text-yellow-500 text-sm font-bold">Próxima recompensa el día {{ Auth::user()->last_monthly_reward_at ? Auth::user()->last_monthly_reward_at->addDays(30)->format('d/m/Y') : 'pronto' }}</p>
                            </div>
                        @else
                            <div class="mb-8">
                                <p class="text-gray-400 mb-2 uppercase tracking-widest text-xs font-bold">Precio Suscripción</p>
                                <div class="flex items-center justify-center gap-2 mb-4">
                                    <span class="text-5xl font-black text-white">22.00</span>
                                    <span class="text-3xl text-gray-400">€</span>
                                </div>
                                <p class="text-gray-500 text-sm">Pago único para membresía vitalicia y recompensas mensuales.</p>
                            </div>

                            <form action="{{ route('premium.checkout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-yellow-600 to-yellow-400 hover:from-yellow-500 hover:to-yellow-300 text-black font-black text-lg transition shadow-xl shadow-yellow-600/20 hover:scale-[1.02] active:scale-95">
                                    OBTENER PREMIUM AHORA
                                </button>
                            </form>
                            <p class="text-[10px] text-gray-500 mt-4 leading-tight">
                                Al suscribirte, aceptas los términos y condiciones. Los coins gastados no son reembolsables.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Comparison Table or Free Tier Limits -->
        <div class="mt-20 text-center">
            <h3 class="text-2xl font-bold text-white mb-10">¿Por qué pasarse a Premium?</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-[#161616] border border-white/5 rounded-2xl p-6 text-left">
                    <h4 class="text-gray-400 font-bold mb-4 uppercase text-xs tracking-wider">Plan Gratuito</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-sm text-gray-300 opacity-60">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Máx. 5 previas activas creadas
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-300 opacity-60">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Unirse a máx. 5 previas simultáneas
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-300 opacity-60">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Sin crédito mensual
                        </li>
                    </ul>
                </div>
                <div class="bg-yellow-500/5 border border-yellow-500/20 rounded-2xl p-6 text-left relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 text-6xl opacity-10 rotate-12">⭐</div>
                    <h4 class="text-yellow-500 font-bold mb-4 uppercase text-xs tracking-wider">Plan Premium</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-sm text-yellow-100">
                            <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Previas ilimitadas
                        </li>
                        <li class="flex items-center gap-2 text-sm text-yellow-100">
                            <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Unirse sin límites
                        </li>
                        <li class="flex items-center gap-2 text-sm text-yellow-100">
                            <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            5,000 Coins cada mes
                        </li>
                    </ul>
                </div>
            </div>
        <!-- Redeem Code Section -->
        <div class="mt-20 max-w-lg mx-auto">
            <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 text-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                
                <h3 class="text-xl font-bold text-white mb-2 relative z-10 text-nowrap">¿Tienes un código de regalo?</h3>
                <p class="text-gray-500 text-sm mb-6 relative z-10">Canjea tu código promocional para activar tu membresía Premium al instante.</p>
                
                <form action="{{ route('premium.redeem') }}" method="POST" class="relative z-10">
                    @csrf
                    <div class="flex gap-2">
                        <input type="text" name="code" placeholder="XXXX-XXXX-XXXX" required 
                               class="flex-grow bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition outline-none uppercase font-mono tracking-widest text-center">
                        <button type="submit" class="px-6 py-3 bg-white text-black font-bold rounded-xl hover:scale-105 active:scale-95 transition whitespace-nowrap">
                            Canjear
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
