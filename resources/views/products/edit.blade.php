<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier le Produit
        </h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Titre</label>
                    <input type="text" name="title" value="{{ old('title', $product->title) }}"
                           class="mt-1 w-full border border-gray-300 rounded p-2">
                    @error('title') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="4"
                              class="mt-1 w-full border border-gray-300 rounded p-2">{{ old('description', $product->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Prix (DT)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01"
                           class="mt-1 w-full border border-gray-300 rounded p-2">
                    @error('price') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                    <select name="category_id" class="mt-1 w-full border border-gray-300 rounded p-2">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Image actuelle</label>
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}"
                             class="w-32 h-32 object-cover rounded mb-2">
                    @endif
                    <input type="file" name="image" accept="image/*" class="mt-1">
                    @error('image') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                        💾 Sauvegarder
                    </button>
                    <a href="{{ route('products.index') }}"
                       class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>