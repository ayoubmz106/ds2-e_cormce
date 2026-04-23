<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mon Profil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Message succès --}}
            @if (session('status') === 'profile-updated')
                <div class="bg-green-100 text-green-700 p-3 rounded">
                    ✅ Profil mis à jour avec succès !
                </div>
            @endif

            <div class="bg-white shadow p-6 rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Informations personnelles</h3>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    {{-- Avatar --}}
                    <div class="mb-4 text-center">
                        @if ($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}"
                                 class="w-24 h-24 rounded-full mx-auto mb-2 object-cover">
                        @else
                            <div class="w-24 h-24 rounded-full bg-gray-300 mx-auto mb-2 flex items-center justify-center text-3xl">
                                👤
                            </div>
                        @endif
                        <input type="file" name="avatar" accept="image/*" class="text-sm">
                        @error('avatar') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nom --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Nom</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        @error('email') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    {{-- Téléphone --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="mt-1 block w-full border border-gray-300 rounded-md p-2"
                               placeholder="+216 XX XXX XXX">
                        @error('phone') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    {{-- Adresse --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Adresse</label>
                        <textarea name="address" rows="2"
                                  class="mt-1 block w-full border border-gray-300 rounded-md p-2"
                                  placeholder="Votre adresse...">{{ old('address', $user->address) }}</textarea>
                        @error('address') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                        💾 Sauvegarder
                    </button>
                </form>
            </div>
 
        </div>
    </div>
</x-app-layout>