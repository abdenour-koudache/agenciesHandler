@extends('layouts.app')

@section('title', 'Add Feedback')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Add Feedback</h1>
            <a href="{{ route('employees.index') }}" class="text-gray-600 hover:text-gray-900">
                ← Back to Employees
            </a>
        </div>

        <!-- Employee Info Card -->
        <div class="bg-indigo-50 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-12 w-12 bg-indigo-200 rounded-full flex items-center justify-center">
                    <span class="text-indigo-700 font-bold text-lg">
                        {{ strtoupper(substr($employee->name, 0, 2)) }}
                    </span>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $employee->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $employee->position }} at {{ $employee->agency_name }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('employees.feedback.store', $employee->id) }}" method="POST" class="space-y-6">
            @csrf

            <!-- Customer Name -->
            <div>
                <label for="customer_name" class="block text-sm font-medium text-gray-700">Your Name *</label>
                <input type="text" 
                       name="customer_name" 
                       id="customer_name" 
                       value="{{ old('customer_name') }}" 
                       required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('customer_name') border-red-500 @enderror"
                       placeholder="Enter your full name">
                @error('customer_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Customer Email -->
            <div>
                <label for="customer_email" class="block text-sm font-medium text-gray-700">Your Email</label>
                <input type="email" 
                       name="customer_email" 
                       id="customer_email" 
                       value="{{ old('customer_email') }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('customer_email') border-red-500 @enderror"
                       placeholder="your.email@example.com">
                @error('customer_email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Customer Phone -->
            <div>
                <label for="customer_phone" class="block text-sm font-medium text-gray-700">Your Phone Number</label>
                <input type="text" 
                       name="customer_phone" 
                       id="customer_phone" 
                       value="{{ old('customer_phone') }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('customer_phone') border-red-500 @enderror"
                       placeholder="+213-555-0100">
                @error('customer_phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('contact')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">* Please provide either email or phone number</p>
            </div>

            <!-- Rating -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rating *</label>
                <div class="flex items-center space-x-2">
                    @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input type="radio" 
                                   name="rating" 
                                   value="{{ $i }}" 
                                   {{ old('rating') == $i ? 'checked' : '' }}
                                   class="sr-only peer"
                                   required>
                            <svg class="w-10 h-10 text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-300 transition-colors" 
                                 fill="currentColor" 
                                 viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </label>
                    @endfor
                </div>
                <div class="mt-2 text-sm text-gray-500">
                    <span id="rating-text">Select a rating</span>
                </div>
                @error('rating')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Comments -->
            <div>
                <label for="comments" class="block text-sm font-medium text-gray-700">Comments (Optional)</label>
                <textarea name="comments" 
                          id="comments" 
                          rows="4" 
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('comments') border-red-500 @enderror"
                          placeholder="Share your experience with this employee...">{{ old('comments') }}</textarea>
                @error('comments')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('employees.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Submit Feedback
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