<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des catégories
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Message succès -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Bouton Ajouter -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded shadow">
                    Ajouter une catégorie
                </a>
            </div>

            <!-- Table catégories -->
            <div class="bg-white shadow-md rounded overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-blue-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-black-500 uppercase tracking-wider">N°</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-black-500 uppercase tracking-wider">Libellé</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-black-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($categories as $categorie)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $categorie->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $categorie->libelle }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 flex justify-center space-x-2">
                                <a href="{{ route('categories.show', $categorie) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded shadow">Voir</a>
                                <a href="{{ route('categories.edit', $categorie) }}" class="bg-blue-500 hover:bg-blue-100 text-black px-3 py-1 rounded shadow">Modifier</a>
                                @if(Auth::user()->role === 'admin')
                                <form action="{{ route('categories.destroy', $categorie) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow">Supprimer</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">Aucune catégorie trouvée.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
