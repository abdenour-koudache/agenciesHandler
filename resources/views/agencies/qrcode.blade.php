@extends('layouts.app')

@section('title', 'Agency QR Code')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">QR Code - {{ $agency->name }}</h1>
            <a href="{{ route('agencies.index') }}" class="text-gray-600 hover:text-gray-900">
                ← Back to Agencies
            </a>
        </div>

        <!-- Agency Info -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Agency Name</p>
                    <p class="font-medium text-gray-900">{{ $agency->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Agency Code</p>
                    <p class="font-medium text-gray-900">{{ $agency->agency_code }}</p>
                </div>
            </div>
        </div>

        <!-- QR Code Display -->
        <div class="flex flex-col items-center mb-6">
            <div class="bg-white p-8 rounded-lg shadow-lg border-4 border-indigo-500">
                {!! QrCode::size(300)->generate(route('public.agency', ['token' => $agency->qr_code_token])) !!}
            </div>
            
            <div class="mt-4 text-center">
                <p class="text-lg font-semibold text-gray-900 mb-2">Scan to visit {{ $agency->name }}</p>
                <p class="text-sm text-gray-600 mb-4">Users can scan this QR code to access the agency page and leave feedback</p>
            </div>
        </div>

        <!-- URL Display -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Public Agency URL</label>
            <div class="flex">
                <input type="text" 
                       id="agencyUrl"
                       value="{{ route('public.agency', ['token' => $agency->qr_code_token]) }}" 
                       readonly
                       class="flex-1 rounded-l-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <button onclick="copyUrl()" 
                        class="px-4 py-2 bg-indigo-600 text-white rounded-r-md hover:bg-indigo-700">
                    Copy
                </button>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-center space-x-4">
            <a href="{{ route('agencies.qrcode.download', $agency->id) }}" 
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Download QR Code
            </a>
            
            <a href="{{ route('public.agency', ['token' => $agency->qr_code_token]) }}" 
               target="_blank"
               class="inline-flex items-center px-6 py-3 border border-indigo-600 text-base font-medium rounded-md text-indigo-600 bg-white hover:bg-indigo-50">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                Preview Public Page
            </a>
        </div>

        <!-- Instructions -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="text-lg font-semibold text-blue-900 mb-2">How to use this QR Code</h3>
            <ul class="list-disc list-inside space-y-1 text-blue-800">
                <li>Print this QR code and display it at your agency</li>
                <li>Customers can scan it with their smartphone camera</li>
                <li>They'll be directed to your agency's public page</li>
                <li>They can view employees and leave feedback directly</li>
                <li>Download the QR code image for use in marketing materials</li>
            </ul>
        </div>
    </div>
</div>

<script>
    function copyUrl() {
        const urlInput = document.getElementById('agencyUrl');
        urlInput.select();
        urlInput.setSelectionRange(0, 99999); // For mobile devices
        
        document.execCommand('copy');
        
        // Show feedback
        const button = event.target;
        const originalText = button.textContent;
        button.textContent = 'Copied!';
        button.classList.add('bg-green-600');
        button.classList.remove('bg-indigo-600');
        
        setTimeout(() => {
            button.textContent = originalText;
            button.classList.remove('bg-green-600');
            button.classList.add('bg-indigo-600');
        }, 2000);
    }
</script>
@endsection