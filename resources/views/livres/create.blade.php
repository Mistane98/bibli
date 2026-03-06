<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($livre) ? 'Modifier le livre' : 'Ajouter un livre' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow-md p-6 rounded">

            <form method="POST" 
                enctype="multipart/form-data"
                action="{{ isset($livre) ? route('livres.update', $livre) : route('livres.store') }}">
                @csrf
                @if(isset($livre))
                    @method('PUT')
                @endif

                <!-- Titre -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Titre</label>
                    <input type="text" name="titre" value="{{ old('titre', $livre->titre ?? '') }}" 
                        class="w-full border-gray-300 rounded mt-1 px-3 py-2" required>
                </div>

                <!-- ISBN -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $livre->isbn ?? '') }}" 
                        class="w-full border-gray-300 rounded mt-1 px-3 py-2" required>
                </div>

                <!-- Image -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Image du livre</label>
                    <input type="file" name="image" class="w-full mt-1" required accept="image/*">
                    @if(isset($livre) && $livre->image)
                        <img src="{{ asset('storage/' . $livre->image) }}" alt="Image du livre" class="mt-2 w-32 h-auto rounded shadow">
                    @endif
                </div>


                <!-- Résumé -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Résumé</label>
                    <textarea name="resume" rows="3" 
                        class="w-full border-gray-300 rounded mt-1 px-3 py-2">{{ old('resume', $livre->resume ?? '') }}</textarea>
                </div>

                <!-- Nombre d'exemplaires -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Nombre d'exemplaires</label>
                    <input type="number" name="nombre_exemplaires" value="{{ old('nombre_exemplaires', $livre->nombre_exemplaires ?? 1) }}" 
                        min="0" class="w-full border-gray-300 rounded mt-1 px-3 py-2" required>
                </div>

                <!-- Catégories -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Catégories</label>
                    <div class="border border-gray-200 rounded p-2 max-h-36 overflow-y-auto">
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($categories as $categorie)
                            <label class="inline-flex items-center space-x-2 bg-gray-100 rounded px-2 py-1 hover:bg-gray-200 cursor-pointer">
                                <input type="checkbox" name="categories[]" value="{{ $categorie->id }}"
                                    {{ isset($livre) && $livre->categories->contains($categorie->id) ? 'checked' : '' }}>
                                <span class="text-gray-700">{{ $categorie->libelle }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Auteurs -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Auteurs</label>
                    <div class="border border-gray-200 rounded p-2 max-h-36 overflow-y-auto">
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($auteurs as $auteur)
                            <label class="inline-flex items-center space-x-2 bg-gray-100 rounded px-2 py-1 hover:bg-gray-200 cursor-pointer">
                                <input type="checkbox" name="auteurs[]" value="{{ $auteur->id }}"
                                    {{ isset($livre) && $livre->auteurs->contains($auteur->id) ? 'checked' : '' }}>
                                <span class="text-gray-700">{{ $auteur->nom }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex justify-between mt-6">
                    <a href="{{ route('livres.index') }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded shadow transition transform hover:-translate-y-1">
                       Retour
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                        {{ isset($livre) ? 'Mettre à jour' : 'Créer' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
