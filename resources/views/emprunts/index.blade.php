<x-app-layout>
    

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="mb-6 text-center bg-blue-100 shadow rounded-lg p-6">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">
                📚 Mes propres demandes d’emprunt
            </h2>
        </div>
         

        <div class="text-center mb-6">
            <a href="{{ route('livres.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded shadow">
                voir le catalogue
            </a>
             <!-- Bouton voir toutes les demandes (visible que par admin/bibliothécaire) -->
            @if(Auth::user()->role !== 'etudiant')
                <a href="{{ route('emprunts.demandes') }}"
                class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded shadow">
                    📋 Voir toutes les demandes
                </a>
            @endif
        </div>

        @if($emprunts->isEmpty())
            <p class="text-gray-600 text-center">
                Vous n’avez encore fait aucune demande d’emprunt.
            </p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">

                @foreach($emprunts as $emprunt)
                     @if($emprunt->date_retour_prevue < now() && $emprunt->statut !== 'retourne')
                        <a href="{{ route('livres.index') }}">
                        </a>
                    @endif
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition duration-300 p-3 text-center">

                        <!-- Image -->
                        @if($emprunt->livre->image)
                            <img src="{{ asset('storage/'.$emprunt->livre->image) }}"
                                 class="w-full h-32 object-cover rounded mb-2">
                        @else
                            <div class="w-full h-32 bg-gray-200 flex items-center justify-center text-gray-500 mb-2 text-sm">
                                Pas d'image
                            </div>
                        @endif

                        <!-- Titre -->
                        <h2 class="text-sm font-semibold text-gray-800 truncate">
                            {{ $emprunt->livre->titre }}
                        </h2>

                        <!-- Dates -->
                        <p class="text-xs text-gray-500 mt-1">
                            Emprunt : {{ \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') }}
                        </p>

                        <p class="text-xs text-gray-500">
                            Retour prévu : {{ \Carbon\Carbon::parse($emprunt->date_retour_prevue)->format('d/m/Y') }}
                        </p>

                        <!-- Statut -->
                        <div class="mt-2">
                            @php
                                $colors = [
                                    'en_attente' => 'bg-yellow-100 text-yellow-800',
                                    'en_cours'   => 'bg-blue-100 text-blue-800',
                                    'retourné'   => 'bg-green-100 text-green-800',
                                    'en_retard'  => 'bg-red-100 text-red-800',
                                    'rejeter'    => 'bg-gray-200 text-gray-800',
                                ];
                            @endphp

                            <span class="px-2 py-1 text-xs rounded {{ $colors[$emprunt->statut] ?? 'bg-gray-100' }}">
                                {{ ucfirst(str_replace('_',' ', $emprunt->statut)) }}
                            </span>
                        </div>

                    </div>
                @endforeach

            </div>
        @endif

    </div>
</x-app-layout>
