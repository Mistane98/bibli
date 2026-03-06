<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            👤 Détails de l'utilisateur
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-xl mx-auto bg-white shadow-lg rounded-lg p-8">

            <!-- Avatar -->
            <div class="flex justify-center mb-6">
                <div class="h-20 w-20 rounded-full bg-blue-600 flex items-center justify-center text-white text-3xl font-bold">
                    {{ strtoupper(substr($user->name,0,1)) }}
                </div>
            </div>

            <!-- Infos -->
            <div class="grid grid-cols-1 gap-4 text-gray-700 text-lg">

                <div class="flex items-center gap-3">
                    <span class="text-blue-600">👤</span>
                    <span><strong>Nom :</strong> {{ $user->name }}</span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-blue-600">📧</span>
                    <span><strong>Email :</strong> {{ $user->email }}</span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-blue-600">🔐</span>
                    <span><strong>Rôle :</strong> {{ ucfirst($user->role) }}</span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-blue-600">✅</span>
                    <span><strong>Actif :</strong> 
                        {{ $user->actif ? 'Oui' : 'Non' }}
                    </span>
                </div>

            </div>

            <!-- Actions -->
            <div class="mt-8 flex justify-between">
                <a href="{{ route('users.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg shadow">
                    ⬅ Retour
                </a>

                <a href="{{ route('users.edit', $user->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                    ✏ Modifier
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
