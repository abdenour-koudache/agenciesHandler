<x-app-layout>
    <x-slot name="header"><h2>Mon entreprise</h2></x-slot>

    <div class="py-12 bg-white shadow rounded-lg p-6">
        <p><strong>Nom :</strong> {{ auth()->user()->agency->name }}</p>
        <p><strong>Code :</strong> {{ auth()->user()->agency->agency_code }}</p>
        <p><strong>Ville :</strong> {{ auth()->user()->agency->city ?? '—' }}</p>
    </div>
</x-app-layout>
