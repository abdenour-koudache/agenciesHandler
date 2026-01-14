@extends('layouts.app')

@section('title', 'Recommendation Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Recommendation Details</h1>
            <a href="{{ route('recommendations.index') }}" class="text-gray-600 hover:text-gray-900">
                ← Back to Recommendations
            </a>
        </div>

        <!-- Status Badge -->
        <div class="mb-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                @if($recommendation->status === 'pending') bg-yellow-100 text-yellow-800
                @elseif($recommendation->status === 'approved') bg-blue-100 text-blue-800
                @else bg-green-100 text-green-800
                @endif">
                {{ ucfirst($recommendation->status) }}
            </span>
            @if($recommendation->allow_publishing)
                <span class="ml-2 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Allowed to Publish
                </span>
            @endif
        </div>

        <!-- Employee Card -->
        <div class="bg-indigo-50 rounded-lg p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Recommended Employee</h2>
            <div class="flex items-center">
                <div class="flex-shrink-0 h-16 w-16 bg-indigo-200 rounded-full flex items-center justify-center">
                    <span class="text-indigo-700 font-bold text-2xl">
                        {{ strtoupper(substr($recommendation->employee_name, 0, 2)) }}
                    </span>
                </div>
                <div class="ml-6">
                    <h3 class="text-xl font-semibold text-gray-900">{{ $recommendation->employee_name }}</h3>
                    <p class="text-gray-600">{{ $recommendation->employee_position }}</p>
                    <p class="text-gray-500">{{ $recommendation->agency_name }}</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-3">Customer Information</h2>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-medium text-gray-900">{{ $recommendation->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-medium text-gray-900">{{ $recommendation->customer_email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Date</p>
                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($recommendation->created_at)->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rating -->
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-3">Rating</h2>
            <div class="flex items-center">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $recommendation->rating)
                        <svg class="w-8 h-8 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @else
                        <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endif
                @endfor
                <span class="ml-3 text-2xl font-bold text-gray-900">{{ $recommendation->rating }}/5</span>
            </div>
        </div>

        <!-- Recommendation Text -->
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-3">Recommendation</h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <blockquote class="text-gray-700 leading-relaxed text-lg italic border-l-4 border-indigo-500 pl-4">
                    "{{ $recommendation->recommendation }}"
                </blockquote>
            </div>
        </div>

        <!-- Action Buttons (Optional - for admin features later) -->
        <div class="mt-6 pt-6 border-t flex justify-end space-x-3">
            <a href="{{ route('recommendations.index') }}" 
               class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                Back to List
            </a>
        </div>
    </div>
</div>
@endsection