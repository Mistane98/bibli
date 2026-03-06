<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Détails de l'auteur
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <!-- Card principale -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
                
                <!-- En-tête -->
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h3 class="text-xl font-bold truncate">{{ $auteur->nom }}</h3>
                </div>

                <!-- Contenu -->
                <div class="px-6 py-6 space-y-4">
                    <div>
                        <h4 class="text-black-600 font-bold">Biographie :</h4>
                        <p class="text-gray-700 whitespace-pre-line">{{ $auteur->biographie ?? 'Aucune biographie disponible.' }}</p>
                    </div>
                </div>

                <!-- Footer avec boutons -->
                <div class="px-6 py-4 bg-gray-50 flex justify-center space-x-4 border-t border-gray-200">
                    <a href="{{ route('auteurs.index') }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg shadow transition transform hover:-translate-y-1">
                       Retour
                    </a>
                    <a href="{{ route('auteurs.edit', $auteur) }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition transform hover:-translate-y-1">
                       Modifier
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
