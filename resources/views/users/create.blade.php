<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-2xl text-gray-800">
        {{ isset($user) ? '✏ Modifier l\'utilisateur' : '➕ Ajouter un utilisateur' }}
    </h2>
</x-slot>

<div class="py-10">
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-lg p-8">

<form method="POST" action="{{ isset($user) ? route('users.update',$user->id) : route('users.store') }}">
@csrf
@if(isset($user))
    @method('PUT')
@endif

<!-- Nom -->
<div class="mb-5">
    <label class="block text-gray-700 mb-1">👤 Nom</label>
    <input type="text" name="name"
        value="{{ old('name', $user->name ?? '') }}"
        class="w-full rounded border-gray-300 focus:ring focus:ring-blue-300"
        required>
</div>

<!-- Email -->
<div class="mb-5">
    <label class="block text-gray-700 mb-1">📧 Email</label>
    <input type="email" name="email"
        value="{{ old('email', $user->email ?? '') }}"
        class="w-full rounded border-gray-300 focus:ring focus:ring-blue-300"
        required>
</div>

<!-- Password -->
<div class="mb-5">
    <label class="block text-gray-700 mb-1">
        🔐 Mot de passe {{ isset($user) ? '(laisser vide pour conserver)' : '' }}
    </label>
    <input type="password" name="password"
        class="w-full rounded border-gray-300 focus:ring focus:ring-blue-300"
        {{ isset($user) ? '' : 'required' }}>
</div>

<!-- Confirm -->
<div class="mb-5">
    <label class="block text-gray-700 mb-1">🔁 Confirmer mot de passe</label>
    <input type="password" name="password_confirmation"
        class="w-full rounded border-gray-300 focus:ring focus:ring-blue-300"
        {{ isset($user) ? '' : 'required' }}>
</div>

<!-- Role -->
<div class="mb-5">
    <label class="block text-gray-700 mb-1">🛡 Rôle</label>
    <select name="role"
        class="w-full rounded border-gray-300 focus:ring focus:ring-blue-300"
        required>
        <option value="admin" @selected(old('role',$user->role ?? '')=='admin')>Admin</option>
        <option value="bibliothecaire" @selected(old('role',$user->role ?? '')=='bibliothecaire')>Bibliothécaire</option>
        <option value="etudiant" @selected(old('role',$user->role ?? '')=='etudiant')>Étudiant</option>
    </select>
</div>

<!-- Actif -->
<div class="mb-6 flex items-center gap-2">
    <input type="checkbox" name="actif" value="1"
        {{ old('actif',$user->actif ?? 1) ? 'checked' : '' }}>
    <label>Compte actif</label>
</div>

<!-- Buttons -->
<div class="flex justify-between">
    <a href="{{ route('users.index') }}"
        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded">
        ⬅ Retour
    </a>

    <button type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
        {{ isset($user) ? 'Mettre à jour' : 'Créer' }}
    </button>
</div>

</form>

</div>
</div>
</x-app-layout>
