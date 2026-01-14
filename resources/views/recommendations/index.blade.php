@extends('layouts.app')

@section('title', 'Recommendations')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Recommendations</h1>
        <a href="{{ route('recommendations.create') }}" 
           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Recommendation
        </a>
    </div>
    
    @if($recommendations->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recommendations as $recommendation)
            <div class="border border-gray-200 rounded-lg p-5 hover:shadow-lg transition-shadow cursor-pointer"
                 onclick="window.location='{{ route('recommendations.show', $recommendation->id) }}'">
                <!-- Header -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 bg-green-100 rounded-full flex items-center justify-center">
                            <span class="text-green-600 font-semibold">
                                {{ strtoupper(substr($recommendation->customer_name, 0, 1)) }}
                            </span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">{{ $recommendation->customer_name }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($recommendation->created_at)->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if($recommendation->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($recommendation->status === 'approved') bg-blue-100 text-blue-800
                        @else bg-green-100 text-green-800
                        @endif">
                        {{ ucfirst($recommendation->status) }}
                    </span>
                </div>

                <!-- Employee Info -->
                <div class="mb-3">
                    <p class="text-sm font-semibold text-gray-900">{{ $recommendation->employee_name }}</p>
                    <p class="text-xs text-gray-600">{{ $recommendation->employee_position }}</p>
                    <p class="text-xs text-gray-500">{{ $recommendation->agency_name }}</p>
                </div>

                <!-- Rating -->
                <div class="flex items-center mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $recommendation->rating)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @else
                            <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endif
                    @endfor
                    <span class="ml-2 text-sm font-semibold text-gray-700">{{ $recommendation->rating }}/5</span>
                </div>

                <!-- Recommendation Text (Truncated) -->
                <p class="text-sm text-gray-600 line-clamp-3 mb-3">
                    {{ $recommendation->recommendation }}
                </p>

                <!-- Publishing Badge -->
                @if($recommendation->allow_publishing)
                    <div class="flex items-center text-xs text-green-600">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Allowed to publish
                    </div>
                @endif
            </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No recommendations yet</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by adding your first recommendation.</p>
            <div class="mt-6">
                <a href="{{ route('recommendations.create') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Recommendation
                </a>
            </div>
        </div>
    @endif
</div>
@endsection