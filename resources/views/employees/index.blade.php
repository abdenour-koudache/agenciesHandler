@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Employees</h1>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Agency</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($employees as $employee)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $employee->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $employee->position }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $employee->agency_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $employee->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $employee->phone }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('employees.edit', $employee->id) }}" 
                           class="text-indigo-600 hover:text-indigo-900">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection