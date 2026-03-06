<x-app-layout>

{{-- HEADER DASHBOARD --}}
<div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-8 shadow">
<div class="max-w-7xl mx-auto px-6">

<h1 class="text-3xl font-bold tracking-tight">
Dashboard
</h1>

<p class="text-blue-100 mt-1">
Bienvenue {{ Auth::user()->name }} 👋
</p>

</div>
</div>



<div class="py-10 px-4 sm:px-6 lg:px-8">
<div class="max-w-7xl mx-auto space-y-10">

{{-- STATS --}}
@php
$colors = [
    'bg-blue-500',
    'bg-green-500',
    'bg-purple-500',
    'bg-orange-500',
    'bg-pink-500',
    'bg-indigo-500',
    'bg-red-500',
    'bg-teal-500'
];
$i = 0;
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

@foreach($stats as $label => $value)

<div class="{{ $colors[$i % count($colors)] }} text-white rounded-2xl shadow-md p-6 text-center hover:scale-105 transition">

<p class="capitalize text-white font-bold  opacity-80">
{{ str_replace('_',' ',$label) }}
</p>

<p class="text-4xl font-extrabold mt-2">
{{ $value }}
</p>

</div>

@php $i++; @endphp

@endforeach

</div>




{{-- TOP STATS ADMIN --}}
@if($livrePlus)

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">

{{-- Livre top --}}
<div class="bg-teal-500 rounded-2xl shadow-md p-6 hover:shadow-xl transition">

<h3 class="text-lg font-bold mb-3 flex items-center gap-2">
📚 Livre le plus emprunté
</h3>

<p class="text-2xl font-semibold text-white">
{{ $livrePlus->livre->titre }}
</p>

<p class="text-white mt-1">
{{ $livrePlus->total }} emprunts
</p>

</div>


{{-- User top --}}
<div class="bg-indigo-500 rounded-2xl shadow-md p-6 hover:shadow-xl transition">

<h3 class="text-lg font-bold mb-3 font-size-sm flex items-center gap-2">
👤 Étudiant le plus actif
</h3>

<p class="text-2xl font-semibold text-white">
{{ $topUser->user->name }}
</p>

<p class="text-white mt-1">
{{ $topUser->total }} emprunts
</p>

</div>

</div>

@endif



{{-- DERNIERS EMPRUNTS --}}
<div class="bg-white rounded-2xl shadow-md p-6">

<h3 class="text-xl font-bold mb-6">
Derniers emprunts
</h3>

@if($emprunts->isEmpty())

<p class="text-gray-500 text-center py-6">
Aucun emprunt trouvé
</p>

@else

<div class="divide-y">

@foreach($emprunts as $emp)

<div class="flex flex-col md:flex-row md:items-center md:justify-between py-4">

{{-- TITRE + USER --}}
<div>

<p class="font-semibold text-gray-800">
{{ $emp->livre->titre }}
</p>

@if(isset($emp->user))
<p class="text-sm text-gray-500">
Emprunté par {{ $emp->user->name }}
</p>
@endif

</div>


{{-- STATUS --}}
<div class="mt-2 md:mt-0">

<span class="px-4 py-1 rounded-full text-sm font-semibold
@if($emp->statut=='en_retard')
bg-red-100 text-red-700
@elseif($emp->statut=='retourne')
bg-green-100 text-green-700
@else
bg-gray-100 text-gray-700
@endif
">
{{ ucfirst($emp->statut) }}
</span>

</div>

</div>

@endforeach

</div>

@endif

</div>

</div>
</div>

</x-app-layout>
