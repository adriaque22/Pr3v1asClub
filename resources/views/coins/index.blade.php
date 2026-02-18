@extends('layouts.app')

@section('content')
<div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-black text-white mb-4">
            <span class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-transparent bg-clip-text">Adquirir Coins</span> 🪙
        </h1>
        <p class="text-gray-400 text-lg max-w-2xl mx-auto">
            Recarga tus coins para comprar objetos exclusivos en la tienda, apostar en eventos y destacar en la comunidad.
        </p>
    </div>

    <!-- Balance Card -->
    <div class="bg-[#161616] border border-yellow-500/20 rounded-2xl p-6 mb-12 text-center max-w-md mx-auto relative overflow-hidden group">
        <div class="absolute inset-0 bg-yellow-500/5 group-hover:bg-yellow-500/10 transition duration-500"></div>
        <h2 class="text-gray-400 text-sm uppercase tracking-wider mb-2">Tu Balance Actual</h2>
        <div class="text-5xl font-black text-yellow-500 flex items-center justify-center gap-2">
            {{ Auth::user()->coins }} <span class="text-2xl">🪙</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
        @foreach($packages as $package)
        <div class="bg-[#161616] border border-white/5 rounded-2xl p-6 flex flex-col items-center hover:border-yellow-500/50 hover:shadow-[0_0_30px_rgba(234,179,8,0.15)] hover:-translate-y-1 transition duration-300 relative group">
            
            <!-- Best Value Badge logic if needed, simplify for now -->
            @if($loop->last)
                <div class="absolute -top-3 bg-gradient-to-r from-yellow-600 to-yellow-400 text-black text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                    MEJOR OFERTA
                </div>
            @endif

            <div class="w-24 h-24 bg-yellow-500/10 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                <span class="text-4xl">💰</span>
            </div>

            <h3 class="text-2xl font-bold text-white mb-2">{{ $package['coins'] }} Coins</h3>
            
            <!-- Price Calculation logic -->
            <div class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400 mb-6">
                ${{ number_format($package['amount'] / 100, 2) }}
            </div>

            <form action="{{ route('coins.checkout') }}" method="POST" class="w-full mt-auto">
                @csrf
                <input type="hidden" name="package_id" value="{{ $package['id'] }}">
                <button type="submit" class="w-full bg-white text-black font-bold py-3 rounded-xl hover:bg-yellow-400 hover:scale-105 transition duration-300 shadow-lg group-hover:shadow-yellow-500/20">
                    Comprar
                </button>
            </form>
        </div>
        @endforeach
    </div>

    <div class="mt-12 text-center text-gray-500 text-sm">
        <p>Pagos procesados de forma segura con Stripe. <br> Las coins no son reembolsables.</p>
    </div>
</div>
@endsection
