<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Agency;


class AgencyController extends Controller
{
    /**
     * Display a listing of agencies
     */
    public function index()
    {
        $agencies = DB::table('agencies')
            ->orderBy('name')
            ->get();
        
        return view('agencies.index', compact('agencies'));
    }

    /**
     * Show the form for editing the specified agency
     */
    public function edit($id)
    {
        $agency = DB::table('agencies')->where('id', $id)->first();
        
        if (!$agency) {
            return redirect()->route('agencies.index')
                ->with('error', 'Agency not found');
        }
        
        return view('agencies.edit', compact('agency'));
    }

    /**
     * Update the specified agency in storage
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'agency_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('agencies')->ignore($id)
            ],
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('agencies')->ignore($id)
            ],
        ]);

        $updated = DB::table('agencies')
            ->where('id', $id)
            ->update([
                'name' => $validated['name'],
                'agency_code' => $validated['agency_code'],
                'address' => $validated['address'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'updated_at' => now(),
            ]);

        if ($updated) {
            return redirect()->route('agencies.index')
                ->with('success', 'Agency updated successfully');
        }

        return back()->with('error', 'Failed to update agency');
    }

    /**
     * Show all employees of a specific agency
     */
    public function employees($id)
    {
        $agency = DB::table('agencies')->where('id', $id)->first();
        
        if (!$agency) {
            return redirect()->route('agencies.index')
                ->with('error', 'Agency not found');
        }
        
        $employees = DB::table('employees')
            ->where('agency_id', $id)
            ->orderBy('name')
            ->get();
        
        return view('agencies.employees', compact('agency', 'employees'));
    }
}
