<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecommendationController extends Controller
{
    /**
     * Display a listing of recommendations
     */
    public function index()
    {
        $recommendations = DB::table('recommendations')
            ->join('employees', 'recommendations.employee_id', '=', 'employees.id')
            ->join('agencies', 'recommendations.agency_id', '=', 'agencies.id')
            ->select(
                'recommendations.*',
                'employees.name as employee_name',
                'employees.position as employee_position',
                'agencies.name as agency_name'
            )
            ->orderBy('recommendations.created_at', 'desc')
            ->get();
        
        return view('recommendations.index', compact('recommendations'));
    }

    /**
     * Show the form for creating a new recommendation
     */
    public function create()
    {
        $agencies = DB::table('agencies')
            ->orderBy('name')
            ->get();
        
        return view('recommendations.create', compact('agencies'));
    }

    /**
     * Get employees for a specific agency (AJAX)
     */
    public function getEmployees($agencyId)
    {
        $employees = DB::table('employees')
            ->where('agency_id', $agencyId)
            ->orderBy('name')
            ->get(['id', 'name', 'position']);
        
        return response()->json($employees);
    }

    /**
     * Store a newly created recommendation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'agency_id' => 'required|exists:agencies,id',
            'employee_id' => 'required|exists:employees,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'rating' => 'required|integer|min:1|max:5',
            'recommendation' => 'required|string|max:2000',
            'allow_publishing' => 'nullable|boolean',
        ]);

        // Ensure at least email or phone is provided
        if (empty($validated['customer_email']) && empty($validated['customer_phone'])) {
            return back()->withErrors(['contact' => 'Please provide either email or phone number'])->withInput();
        }

        DB::table('recommendations')->insert([
            'agency_id' => $validated['agency_id'],
            'employee_id' => $validated['employee_id'],
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'rating' => $validated['rating'],
            'recommendation' => $validated['recommendation'],
            'status' => 'pending',
            'allow_publishing' => $request->has('allow_publishing') ? true : false,
            'created_at' => now(),
        ]);

        return redirect()->route('recommendations.index')
            ->with('success', 'Thank you for your recommendation!');
    }

    /**
     * Display the specified recommendation
     */
    public function show($id)
    {
        $recommendation = DB::table('recommendations')
            ->join('employees', 'recommendations.employee_id', '=', 'employees.id')
            ->join('agencies', 'recommendations.agency_id', '=', 'agencies.id')
            ->select(
                'recommendations.*',
                'employees.name as employee_name',
                'employees.position as employee_position',
                'agencies.name as agency_name'
            )
            ->where('recommendations.id', $id)
            ->first();
        
        if (!$recommendation) {
            return redirect()->route('recommendations.index')
                ->with('error', 'Recommendation not found');
        }
        
        return view('recommendations.show', compact('recommendation'));
    }
}