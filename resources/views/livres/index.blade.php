<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des livres
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-end mb-4">
                @if(Auth::user()->role !== 'etudiant')
                    <a href="{{ route('livres.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded shadow">
                        Ajouter un livre
                    </a>
                @endif
            </div>




            <!-- la recherche -->


            <form method="GET" action="{{ route('livres.index') }}" 
                class="mb-6 bg-white p-4 rounded shadow">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <!-- Recherche par titre -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Titre du livre
                        </label>
                        <input type="text"
                            name="titre"
                            value="{{ request('titre') }}"
                            placeholder="Rechercher un livre..."
                            class="w-full mt-1 border-gray-300 rounded px-3 py-2">
                    </div>

                    <!-- Catégories -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Catégories
                        </label>
                        <select name="categories[]"
                                multiple
                                class="w-full mt-1 border-gray-300 rounded px-2 py-2 h-32">
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}"
                                    {{ collect(request('categories'))->contains($categorie->id) ? 'selected' : '' }}>
                                    {{ $categorie->libelle }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">
                            Ctrl + clic pour sélectionner plusieurs
                        </p>
                    </div>

                    <!-- Auteurs -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Auteurs
                        </label>
                        <select name="auteurs[]"
                                multiple
                                class="w-full mt-1 border-gray-300 rounded px-2 py-2 h-32">
                            @foreach($auteurs as $auteur)
                                <option value="{{ $auteur->id }}"
                                    {{ collect(request('auteurs'))->contains($auteur->id) ? 'selected' : '' }}>
                                    {{ $auteur->nom }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">
                            Ctrl + clic pour sélectionner plusieurs
                        </p>
                    </div>

                <!-- Boutons -->
                    <div class="flex flex-col gap-2 mt-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                            Rechercher
                        </button>

                        <a href="{{ route('livres.index') }}" 
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow text-center">
                            Réinitialiser
                        </a>
                    </div>


                </div>
            </form>



            @if(request()->hasAny(['titre', 'categories']))
                <div class="mb-4 flex flex-wrap gap-2">

                    @if(request('titre'))
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                            Titre : "{{ request('titre') }}"
                        </span>
                    @endif

                    @if(request('categories'))
                        @foreach($categories->whereIn('id', request('categories')) as $cat)
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                {{ $cat->libelle }}
                            </span>
                        @endforeach
                    @endif

                </div>
            @endif


            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($livres as $livre)
        <div class="bg-white shadow-md rounded overflow-hidden flex flex-col">
            <!-- Image -->
                        @if($livre->image)
                            <img src="{{ asset('storage/'.$livre->image) }}"
                                 class="w-full h-32 object-cover rounded mb-2">
                        @else
                            <div class="w-full h-32 bg-gray-200 flex items-center justify-center text-gray-500 mb-2 text-sm">
                                Pas d'image
                            </div>
                        @endif

            <div class="p-4 flex flex-col flex-grow">
                {{-- Titre --}}
                <h2 class="text-lg font-semibold text-gray-800 mb-2">{{ $livre->titre }}</h2>

                
                
                {{-- Exemplaires et Disponibilité --}}
                <p class="text-sm text-gray-500 mb-3">
                    <strong>Disponible :</strong> {{ $livre->disponible ? 'Oui' : 'Non' }}
                </p>

                {{-- Actions --}}
                <div class="mt-auto flex justify-between space-x-2">
                    <a href="{{ route('livres.show', $livre) }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded shadow text-sm">Voir</a>

                    @if(Auth::user()->role !== 'etudiant')
                        <a href="{{ route('livres.edit', $livre) }}" 
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded shadow text-sm">Modifier</a>

                        @if(Auth::user()->role === 'admin')
                            <form action="{{ route('livres.destroy', $livre) }}" method="POST" 
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce livre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow text-sm">
                                    Supprimer
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center text-gray-500">
            Aucun livre trouvé.
        </div>
    @endforelse
</div>

        </div>
    </div>
</x-app-layout>
