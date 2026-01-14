<!--<x-app-layout>
    <x-slot name="header">
        <h2>Créer une entreprise</h2>
    </x-slot>

    <div class="py-12">
        <form action="{{ route('agencies.store') }}" method="POST"
              class="bg-white shadow rounded-lg p-6 space-y-4 max-w-lg mx-auto">
            @csrf

            <input
                type="text"
                name="name"
                placeholder="Nom de l'entreprise"
                class="border p-2 rounded w-full"
                required
            >

            <input
                type="text"
                name="agency_code"
                placeholder="Code de l'entreprise (ex: BELK001)"
                class="border p-2 rounded w-full"
                required
            >

            <input
                type="text"
                name="city"
                placeholder="Ville"
                class="border p-2 rounded w-full"
            >

            <button type="submit"
                    class="bg-indigo-600 px-4 py-2 rounded text-white w-full">
                Créer
            </button>
        </form>
    </div>
</x-app-layout> -->


@extends('layouts.app')

@section('title', 'Add Feedback')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Add Agency</h1>
            <a href="{{ route('agencies.index') }}" class="text-gray-600 hover:text-gray-900">
                ← Back to Agencies
            </a>
        </div>

        <form action="{{ route('agencies.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Agency Name -->
            <div>
                <label for="agency_name" class="block text-sm font-medium text-gray-700">Agency Name *</label>
                <input type="text" 
                       name="name" 
                       id="agency_name"  
                       required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('agency_name') border-red-500 @enderror"
                       placeholder="Enter your full name">
                @error('agency_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Agency Code -->
            <div>
                <label for="agency_code" class="block text-sm font-medium text-gray-700">Agency Code *</label>
                <input type="text" 
                       name="agency_code" 
                       id="agency_code"  
                       required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('agency_name') border-red-500 @enderror"
                       placeholder="Enter your full name">
                @error('agency_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Agency Address -->
            <div>
                <label for="agency_address" class="block text-sm font-medium text-gray-700">Agency Address *</label>
                <input type="text" 
                       name="address" 
                       id="agency_address"  
                       required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('agency_name') border-red-500 @enderror"
                       placeholder="Enter your full name">
                @error('agency_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Agency City -->
            <div>
                <label for="agency_city" class="block text-sm font-medium text-gray-700">Agency City *</label>
                <input type="text" 
                       name="city" 
                       id="agency_city"  
                       required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('agency_name') border-red-500 @enderror"
                       placeholder="Enter your full name">
                @error('agency_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- agency Email -->
            <div>
                <label for="agency_email" class="block text-sm font-medium text-gray-700">Agency Email</label>
                <input type="email" 
                       name="email" 
                       id="agency_email" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('agency_email') border-red-500 @enderror"
                       placeholder="your.email@example.com">
                @error('agency_email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Agency Phone -->
            <div>
                <label for="agency_phone" class="block text-sm font-medium text-gray-700">Agency Phone Number</label>
                <input type="text" 
                       name="phone" 
                       id="agency_phone" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('phone') border-red-500 @enderror"
                       placeholder="+213-555-0100">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">* Please provide either email or phone number</p>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('agencies.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Submit
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Update rating text based on selection
    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    const ratingText = document.getElementById('rating-text');
    const ratingLabels = ['Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];
    
    ratingInputs.forEach((input, index) => {
        input.addEventListener('change', () => {
            ratingText.textContent = ratingLabels[index] + ' (' + (index + 1) + ' star' + (index > 0 ? 's' : '') + ')';
        });
    });
</script>
@endsection
