<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ isset($auteur) ? 'Modifier l\'auteur' : 'Ajouter un auteur' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <!-- Card Formulaire -->
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 p-8">
                <form method="POST" action="{{ isset($auteur) ? route('auteurs.update', $auteur) : route('auteurs.store') }}">
                    @csrf
                    @if(isset($auteur))
                        @method('PUT')
                    @endif

                    <!-- Nom -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom', $auteur->nom ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                               placeholder="Nom de l'auteur" required>
                    </div>

                    <!-- Biographie -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Biographie</label>
                        <textarea name="biographie" rows="5"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                                  placeholder="Écrire la biographie...">{{ old('biographie', $auteur->biographie ?? '') }}</textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-between items-center">
                        <a href="{{ route('auteurs.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg shadow transition transform hover:-translate-y-1">
                           Retour
                        </a>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow transition transform hover:-translate-y-1">
                            {{ isset($auteur) ? 'Mettre à jour' : 'Créer' }}
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
