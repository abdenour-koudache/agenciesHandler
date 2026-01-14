@extends('layouts.app')

@section('title', 'Agencies')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Agencies</h1>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($agencies as $agency)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $agency->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $agency->agency_code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $agency->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $agency->phone }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('agencies.employees', $agency->id) }}" 
                               class="text-blue-600 hover:text-blue-900">View Employees</a>
                            <a href="{{ route('agencies.qrcode', $agency->id) }}" 
                               class="text-purple-600 hover:text-purple-900">QR Code</a>
                            <a href="{{ route('agencies.edit', $agency->id) }}" 
                               class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            <form action="{{ route('agencies.destroy', $agency->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this agency?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection