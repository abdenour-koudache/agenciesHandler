<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicAgencyController extends Controller
{
    /**
     * Show public agency page via QR code token
     */
    public function show($token)
    {
        $agency = DB::table('agencies')
            ->where('qr_code_token', $token)
            ->first();
        
        if (!$agency) {
            abort(404, 'Agency not found');
        }
        
        // Get employees with their ratings
        $employees = DB::table('employees')
            ->leftJoin('feedbacks', 'employees.id', '=', 'feedbacks.employee_id')
            ->where('employees.agency_id', $agency->id)
            ->select(
                'employees.*',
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
                'employees.updated_at'
            )
            ->orderBy('employees.name')
            ->get();
        
        // Get recent feedbacks
        $recentFeedbacks = DB::table('feedbacks')
            ->join('employees', 'feedbacks.employee_id', '=', 'employees.id')
            ->where('feedbacks.agency_id', $agency->id)
            ->where('feedbacks.status', 'reviewed')
            ->select('feedbacks.*', 'employees.name as employee_name')
            ->orderBy('feedbacks.created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Get statistics
        $totalFeedbacks = DB::table('feedbacks')
            ->where('agency_id', $agency->id)
            ->count();
        
        $averageRating = DB::table('feedbacks')
            ->where('agency_id', $agency->id)
            ->avg('rating');
        
        return view('public.agency', compact('agency', 'employees', 'recentFeedbacks', 'totalFeedbacks', 'averageRating'));
    }
}