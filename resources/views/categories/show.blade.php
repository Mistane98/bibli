<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            Détails de la catégorie
        </h2>
    </x-slot>

    <div class="py-10 flex justify-center">
        <div class="w-full max-w-md bg-white shadow-md p-6 rounded">
            <p class="mb-4"><strong>Libellé :</strong> {{ $category->libelle }}</p>

            <div class="mt-6 flex justify-center space-x-4">
                <a href="{{ route('categories.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">
                    Retour
                </a>
                <a href="{{ route('categories.edit', $category) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
                    Modifier
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
