<div x-data="{ open: true }" class="flex">

<aside :class="open ? 'w-64' : 'w-16'"
       class="bg-blue-800 text-white min-h-screen flex flex-col transition-all duration-300">

    <!-- Toggle -->
    <div class="flex justify-end p-3">
        <button @click="open = !open">
            <svg class="h-6 w-6 transition-transform"
                 :class="open ? '' : 'rotate-180'"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
    </div>

    <!-- Logo -->
    <div class="px-4 py-4 font-bold text-lg border-b border-blue-700"
         x-show="open">
            <a href="{{ route('dashboard') }}">
                📚 <span x-show="open">Bibliothèque</span>
            </a>
   
         
    </div>

    <!-- Menu -->
    <nav class="flex-1 mt-4">
        <ul class="space-y-2">

@php $role = auth()->user()->role; @endphp

@if($role === 'admin')
<li class="menu-item">
    <a href="{{ route('users.index') }}">
        👤 <span x-show="open">Utilisateurs</span>
    </a>
</li>
@endif

@if(in_array($role,['admin','bibliothecaire']))
<li class="menu-item">
    <a href="{{ route('livres.index') }}">
        📘 <span x-show="open">Livres</span>
    </a>
</li>

<li class="menu-item">
    <a href="{{ route('auteurs.index') }}">
        ✍️ <span x-show="open">Auteurs</span>
    </a>
</li>

<li class="menu-item">
    <a href="{{ route('categories.index') }}">
        🗂 <span x-show="open">Catégories</span>
    </a>
</li>

<li class="menu-item">
    <a href="{{ route('emprunts.index') }}">
        🔄 <span x-show="open">Emprunts</span>
    </a>
</li>

<li class="menu-item">
    <a href="{{ route('penalites.index') }}">
        💰 <span x-show="open">Pénalités</span>
    </a>
</li>
@endif

@if($role === 'etudiant')
<li class="menu-item">
    <a href="{{ route('emprunts.index') }}">
        📖 <span x-show="open">Mes Emprunts</span>
    </a>
</li>
@endif

        </ul>
    </nav>

    <!-- Footer -->
    <div class="border-t border-blue-700 p-3 text-sm">

        <div x-show="open">
            <p class="font-semibold">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-300">{{ auth()->user()->email }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button class="bg-red-600 hover:bg-red-700 w-full py-1 rounded">
                <span x-show="open">Déconnexion</span>
                <span x-show="!open">🚪</span>
            </button>
        </form>

    </div>

</aside>
</div>

<style>
.menu-item a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px;
    border-radius:6px;
}
.menu-item a:hover{
    background:#1d4ed8;
}
</style>
