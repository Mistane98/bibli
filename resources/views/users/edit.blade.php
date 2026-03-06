<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($user) ? 'Modifier l\'utilisateur' : 'Ajouter un utilisateur' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8 bg-white shadow-md p-6 rounded">
            <form method="POST" action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}">
                @csrf
                @if(isset($user))
                    @method('PUT')
                @endif

                <div class="mb-4">
                    <label class="block text-gray-700">name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="w-full border-gray-300 rounded mt-1" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="w-full border-gray-300 rounded mt-1" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Mot de passe {{ isset($user) ? '(laisser vide pour conserver)' : '' }}</label>
                    <input type="password" name="password" class="w-full border-gray-300 rounded mt-1" {{ isset($user) ? '' : 'required' }}>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" class="w-full border-gray-300 rounded mt-1" {{ isset($user) ? '' : 'required' }}>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Rôle</label>
                    <select name="role" class="w-full border-gray-300 rounded mt-1" required>
                        <option value="admin" {{ (old('role', $user->role ?? '')=='admin') ? 'selected' : '' }}>Admin</option>
                        <option value="bibliothecaire" {{ (old('role', $user->role ?? '')=='bibliothecaire') ? 'selected' : '' }}>Bibliothécaire</option>
                        <option value="etudiant" {{ (old('role', $user->role ?? '')=='etudiant') ? 'selected' : '' }}>Étudiant</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="actif" value="1" class="mr-2" {{ old('actif', $user->actif ?? 1) ? 'checked' : '' }}>
                        Actif
                    </label>
                </div>

                <div class="flex justify-between">

                    <a href="{{ route('users.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded">
                        ⬅ Retour
                    </a>

                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        {{ isset($user) ? 'Mettre à jour' : 'Créer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
