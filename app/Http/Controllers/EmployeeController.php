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
            ->leftJoin('feedbacks', 'employees.id', '=', 'feedbacks.employee_id')
            ->select(
                'employees.*', 
                'agencies.name as agency_name',
                DB::raw('COUNT(feedbacks.id) as feedback_count'),
                DB::raw('ROUND(AVG(feedbacks.rating), 1) as average_rating')
            )
            ->groupBy(
                'employees.id',
                'employees.name',
                'employees.position',
                'employees.agency_id',
                'employees.email',
                'employees.phone',
                'employees.created_at',
                'employees.updated_at',
                'agencies.name'
            )
            ->orderBy('employees.name')
            ->get();

            // dd(compact('employees'));
        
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

    /**
     * Show feedback form for an employee
     */
    public function showFeedbackForm($id)
    {
        $employee = DB::table('employees')
            ->join('agencies', 'employees.agency_id', '=', 'agencies.id')
            ->select('employees.*', 'agencies.name as agency_name', 'agencies.id as agency_id')
            ->where('employees.id', $id)
            ->first();
        
        if (!$employee) {
            return redirect()->route('employees.index')
                ->with('error', 'Employee not found');
        }
        
        return view('employees.feedback', compact('employee'));
    }

    /**
     * Store feedback for an employee
     */
    public function storeFeedback(Request $request, $id)
    {
        $employee = DB::table('employees')->where('id', $id)->first();
        
        if (!$employee) {
            return redirect()->route('employees.index')
                ->with('error', 'Employee not found');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'rating' => 'required|integer|min:1|max:5',
            'comments' => 'nullable|string|max:1000',
        ], [
            'customer_email.required_without' => 'Please provide either email or phone number',
            'customer_phone.required_without' => 'Please provide either email or phone number',
        ]);

        // Ensure at least email or phone is provided
        if (empty($validated['customer_email']) && empty($validated['customer_phone'])) {
            return back()->withErrors(['contact' => 'Please provide either email or phone number'])->withInput();
        }

        DB::table('feedbacks')->insert([
            'agency_id' => $employee->agency_id,
            'employee_id' => $id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'rating' => $validated['rating'],
            'comments' => $validated['comments'],
            'status' => 'pending',
            'created_at' => now(),
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Thank you for your feedback!');
    }

    /**
     * Show all feedbacks for a specific employee
     */
    public function feedbacks($id)
    {
        $employee = DB::table('employees')
            ->join('agencies', 'employees.agency_id', '=', 'agencies.id')
            ->select('employees.*', 'agencies.name as agency_name')
            ->where('employees.id', $id)
            ->first();
        
        if (!$employee) {
            return redirect()->route('employees.index')
                ->with('error', 'Employee not found');
        }
        
        $feedbacks = DB::table('feedbacks')
            ->where('employee_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calculate statistics
        $totalFeedbacks = $feedbacks->count();
        $averageRating = $feedbacks->avg('rating');
        
        $ratingDistribution = [
            5 => $feedbacks->where('rating', 5)->count(),
            4 => $feedbacks->where('rating', 4)->count(),
            3 => $feedbacks->where('rating', 3)->count(),
            2 => $feedbacks->where('rating', 2)->count(),
            1 => $feedbacks->where('rating', 1)->count(),
        ];
        
        return view('employees.feedbacks', compact('employee', 'feedbacks', 'totalFeedbacks', 'averageRating', 'ratingDistribution'));
    }
}