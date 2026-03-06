<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($auteur) ? 'Modifier l\'auteur' : 'Ajouter un auteur' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8 bg-white shadow-md p-6 rounded">
            <form method="POST" action="{{ isset($auteur) ? route('auteurs.update', $auteur) : route('auteurs.store') }}">
                @csrf
                @if(isset($auteur))
                    @method('PUT')
                @endif

                <!-- Nom -->
                <div class="mb-4">
                    <label class="block text-gray-700">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom', $auteur->nom ?? '') }}" class="w-full border-gray-300 rounded mt-1" required>
                </div>

                <!-- Biographie -->
                <div class="mb-4">
                    <label class="block text-gray-700">Biographie</label>
                    <textarea name="biographie" rows="4" class="w-full border-gray-300 rounded mt-1" placeholder="Écrire la biographie...">{{ old('biographie', $auteur->biographie ?? '') }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        {{ isset($auteur) ? 'Mettre à jour' : 'Créer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
