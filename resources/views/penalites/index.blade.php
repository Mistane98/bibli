<x-app-layout>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-4">💰 Les pénalités</h2>

        @if($penalites->isEmpty())
            <p class="text-gray-600">Aucune pénalité pour le moment.</p>
        @else
            <table class="min-w-full bg-white shadow rounded overflow-x-auto">
                <thead class="bg-gray-100">
                    <tr>
                        @if(auth()->user()->role !== 'etudiant')
                            <th class="px-4 py-2">Utilisateur</th>
                        @endif
                        <th class="px-4 py-2">Livre</th>
                        <th class="px-4 py-2">Montant</th>
                        <th class="px-4 py-2">Statut</th>
                        <th class="px-4 py-2">Créé le</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penalites as $penalite)
                        <tr class="border-b">
                            @if(auth()->user()->role !== 'etudiant')
                                <td class="px-4 py-2">{{ $penalite->user->name }}</td>
                            @endif
                            <td class="px-4 py-2">{{ $penalite->emprunt->livre->titre }}</td>
                            <td class="px-4 py-2">{{ number_format($penalite->montant,0,',',' ') }} GNF</td>
                            <td class="px-4 py-2">{{ ucfirst($penalite->statut) }}</td>
                            <td class="px-4 py-2">{{ $penalite->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-2">
                                @if($penalite->statut === 'non_paye')
                                    <form action="{{ route('penalites.payer', $penalite) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Payer</button>
                                    </form>
                                @else
                                    <span class="text-gray-500">Aucune action disponible</span>
                                @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>
