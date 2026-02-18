@extends('layouts.app')

@section('content')
<div class="py-12 max-w-2xl mx-auto">
    <div class="bg-[#161616] border border-white/5 rounded-3xl p-8 shadow-xl">
        <h1 class="text-3xl font-black text-white mb-8">Editar Perfil</h1>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nombre de Usuario</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none">
                @error('name') <span class="text-pink-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Biografía</label>
                <textarea name="bio" rows="4" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none">{{ old('bio', $user->bio) }}</textarea>
                <p class="text-xs text-gray-600 mt-1">Cuéntanos algo sobre ti. Máximo 500 caracteres.</p>
                @error('bio') <span class="text-pink-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Usuario de Instagram</label>
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-pink-500 font-bold">@</span>
                    <input type="text" name="instagram_handle" value="{{ old('instagram_handle', $user->instagram_handle) }}" class="w-full bg-black/40 border border-white/10 rounded-xl pl-10 pr-4 py-3 text-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none" placeholder="usuario">
                </div>
                @error('instagram_handle') <span class="text-pink-500 text-xs">{{ $message }}</span> @enderror
            </div>
            
            <div>
                 <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Avatar</label>
                 <div class="flex items-center gap-4 mb-2">
                    <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}" class="w-12 h-12 rounded-full object-cover border border-white/10">
                    <input type="file" name="avatar" class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-600 file:text-white hover:file:bg-pink-700">
                 </div>
                 <p class="text-xs text-gray-600">Sube una imagen (jpg, png, webp) de máximo 2MB.</p>
                 @error('avatar') <span class="text-pink-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-end gap-4 pt-6 border-t border-white/5">
                <a href="{{ route('profile.show') }}" class="text-gray-400 font-bold hover:text-white transition">Cancelar</a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-pink-600 to-purple-600 rounded-xl font-bold text-white hover:shadow-lg hover:from-pink-500 hover:to-purple-500 transition">
                    Guardar Cambios
                </button>
            </div>
        </form>

        <!-- Danger Zone -->
        <div class="mt-12 pt-12 border-t border-red-500/10">
            <h3 class="text-red-500 font-bold text-lg mb-4 flex items-center gap-2">
                Zona de Peligro ⚠️
            </h3>
            <p class="text-gray-500 text-sm mb-6">Una vez elimines tu cuenta, no podrás recuperar tus coins, amigos ni progreso. Esta acción es irreversible.</p>
            
            <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('¿Estás COMPLETAMENTE seguro? Esta acción no se puede deshacer.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full py-3 border border-red-500/20 text-red-500 rounded-xl font-bold hover:bg-red-500 hover:text-white transition">
                    Eliminar mi cuenta para siempre
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
