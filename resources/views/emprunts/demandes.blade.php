<x-app-layout>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <h2 class="text-2xl font-bold mb-6 text-gray-800">
            📋 Toutes les demandes d’emprunt
        </h2>

        {{-- FILTRE --}}
        <form method="GET" class="mb-6 flex gap-3">
            <select name="statut" class="border rounded px-3 py-2">
                <option value="">Tous les statuts</option>
                <option value="en_attente">En attente</option>
                <option value="en_cours">En cours</option>
                <option value="retourné">Retourné</option>
                <option value="en_retard">En retard</option>
                <option value="rejeter">Rejeté</option>
            </select>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Filtrer
            </button>
        </form>

        {{-- TABLE --}}
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">Utilisateur</th>
                        <th class="px-4 py-2">Livre</th>
                        <th class="px-4 py-2">Emprunt</th>
                        <th class="px-4 py-2">Retour prévu</th>
                        <th class="px-4 py-2">Statut</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($emprunts as $emprunt)
                        <tr>
                            <td class="px-4 py-2">{{ $emprunt->user->name }}</td>
                            <td class="px-4 py-2">{{ $emprunt->livre->titre }}</td>
                            <td class="px-4 py-2">{{ $emprunt->date_emprunt }}</td>
                            <td class="px-4 py-2">{{ $emprunt->date_retour_prevue }}</td>
                            <td class="px-4 py-2">{{ $emprunt->statut }}</td>

                            <td class="px-4 py-2">
                                @if($emprunt->statut === 'en_attente')
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('emprunts.valider', $emprunt) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="bg-green-600 text-white px-3 py-1 rounded">
                                                Accepter
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('emprunts.rejeter', $emprunt) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="bg-red-600 text-white px-3 py-1 rounded">
                                                Rejeter
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    @if($emprunt->statut === 'en_cours' || $emprunt->statut === 'en_retard')
                                        <form method="POST" action="{{ route('emprunts.retourner', $emprunt) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="bg-blue-600 text-white px-3 py-1 rounded">
                                                Retourner
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">
                                Aucune demande
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
