@extends('layouts.app')

@section('title', 'Add Recommendation')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Add a Recommendation</h1>
            <a href="{{ route('recommendations.index') }}" class="text-gray-600 hover:text-gray-900">
                ← Back to Recommendations
            </a>
        </div>

        <form action="{{ route('recommendations.store') }}" method="POST" class="space-y-6" id="recommendationForm">
            @csrf

            <!-- Agency Selection -->
            <div>
                <label for="agency_id" class="block text-sm font-medium text-gray-700">Select Agency *</label>
                <select name="agency_id" 
                        id="agency_id" 
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('agency_id') border-red-500 @enderror">
                    <option value="">Choose an agency...</option>
                    @foreach($agencies as $agency)
                        <option value="{{ $agency->id }}" {{ old('agency_id') == $agency->id ? 'selected' : '' }}>
                            {{ $agency->name }}
                        </option>
                    @endforeach
                </select>
                @error('agency_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Employee Selection -->
            <div>
                <label for="employee_id" class="block text-sm font-medium text-gray-700">Select Employee *</label>
                <select name="employee_id" 
                        id="employee_id" 
                        required
                        disabled
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('employee_id') border-red-500 @enderror">
                    <option value="">First select an agency...</option>
                </select>
                @error('employee_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <hr class="my-6">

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

            <!-- Recommendation Text -->
            <div>
                <label for="recommendation" class="block text-sm font-medium text-gray-700">Your Recommendation *</label>
                <textarea name="recommendation" 
                          id="recommendation" 
                          rows="6" 
                          required
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('recommendation') border-red-500 @enderror"
                          placeholder="Share why you would recommend this employee to others...">{{ old('recommendation') }}</textarea>
                @error('recommendation')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Maximum 2000 characters</p>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('recommendations.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Submit Recommendation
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

    // Load employees when agency is selected
    const agencySelect = document.getElementById('agency_id');
    const employeeSelect = document.getElementById('employee_id');

    agencySelect.addEventListener('change', function() {
        const agencyId = this.value;
        
        if (agencyId) {
            employeeSelect.disabled = true;
            employeeSelect.innerHTML = '<option value="">Loading employees...</option>';
            
            // FIXED: Use the correct API route
            fetch(`/api/agencies/${agencyId}/employees`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    employeeSelect.innerHTML = '<option value="">Select an employee...</option>';
                    
                    if (data.length === 0) {
                        employeeSelect.innerHTML = '<option value="">No employees found</option>';
                    } else {
                        data.forEach(employee => {
                            const option = document.createElement('option');
                            option.value = employee.id;
                            option.textContent = `${employee.name} - ${employee.position}`;
                            employeeSelect.appendChild(option);
                        });
                        employeeSelect.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    employeeSelect.innerHTML = '<option value="">Error loading employees</option>';
                    alert('Error loading employees. Please try again.');
                });
        } else {
            employeeSelect.disabled = true;
            employeeSelect.innerHTML = '<option value="">First select an agency..%.</option>';
        }
    });
</script>
@endsection