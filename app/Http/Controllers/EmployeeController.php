<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees
     */
    public function index()
    {
        $employees = DB::table('employees')
            ->join('agencies', 'employees.agency_id', '=', 'agencies.id')
            ->select('employees.*', 'agencies.name as agency_name')
            ->orderBy('employees.name')
            ->get();
        
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for editing the specified employee
     */
    public function edit($id)
    {
        $employee = DB::table('employees')->where('id', $id)->first();
        
        if (!$employee) {
            return redirect()->route('employees.index')
                ->with('error', 'Employee not found');
        }

        $agencies = DB::table('agencies')
            ->orderBy('name')
            ->get();
        
        return view('employees.edit', compact('employee', 'agencies'));
    }

    /**
     * Update the specified employee in storage
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'agency_id' => 'required|exists:agencies,id',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('employees')->ignore($id)
            ],
            'phone' => 'nullable|string|max:50',
        ]);

        $updated = DB::table('employees')
            ->where('id', $id)
            ->update([
                'name' => $validated['name'],
                'position' => $validated['position'],
                'agency_id' => $validated['agency_id'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'updated_at' => now(),
            ]);

        if ($updated) {
            return redirect()->route('employees.index')
                ->with('success', 'Employee updated successfully');
        }

        return back()->with('error', 'Failed to update employee');
    }
}