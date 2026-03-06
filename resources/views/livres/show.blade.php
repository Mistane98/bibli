<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Détails du livre
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                
                <!-- Header -->
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h3 class="text-xl font-semibold">{{ $livre->titre }}</h3>
                </div>

                <!-- Content -->
                <div class="px-6 py-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if($livre->image)
                            <img src="{{ asset('storage/' . $livre->image) }}" alt="{{ $livre->titre }}" class="w-48 h-auto rounded shadow mb-4">
                        @endif
                        <div><span class="font-semibold text-gray-700">ISBN :</span> {{ $livre->isbn }}</div>
                        <div><span class="font-semibold text-gray-700">Nombre d'exemplaires :</span> {{ $livre->nombre_exemplaires }}</div>
                        <div><span class="font-semibold text-gray-700">Catégories :</span> 
                            @foreach($livre->categories as $categorie)
                                <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs mr-1 mb-1">{{ $categorie->libelle }}</span>
                            @endforeach
                        </div>
                        <div><span class="font-semibold text-gray-700">Auteurs :</span> 
                            @foreach($livre->auteurs as $auteur)
                                <span class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded text-xs mr-1 mb-1">{{ $auteur->nom }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <span class="font-semibold text-gray-700">Résumé :</span>
                        <p class="mt-1 text-gray-800">{{ $livre->resume ?? '-' }}</p>
                    </div>

                    <div>
                        <span class="font-semibold text-gray-700">Disponible :</span>
                        <span class="px-2 py-1 rounded-full text-white {{ $livre->disponible ? 'bg-green-600' : 'bg-red-600' }}">
                            {{ $livre->disponible ? 'Oui' : 'Non' }}
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="px-6 py-4 bg-gray-50 flex justify-between space-x-3">


                    <!-- Pour emprunter le livre -->
                    @if($livre->disponible)
                    <form action="{{ route('livres.demande', $livre) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow mt-4">
                            Emprunter ce livre
                        </button>
                    </form>
                    @else
                    <p class="text-red-600 font-bold mt-4">Ce livre n'est pas disponible.</p>
                    @endif



                    @if(Auth::user()->role !== 'etudiant')
                        <a href="{{ route('livres.edit', $livre) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded shadow transition transform hover:-translate-y-1">
                            Modifier
                        </a>
                    @endif
                    <a href="{{ route('livres.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded shadow transition transform hover:-translate-y-1">
                        Retour
                    </a>                 
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
