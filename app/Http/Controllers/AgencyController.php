<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Agency;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use BaconQrCode\Renderer\Image\GDBackend;
use Illuminate\Support\Str;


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
     * Formulaire de création d'agence
    */
    public function create()
    {
        return view('agencies.create');
    }

    /**
     * Enregistrer l'agence
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'address' => 'nullable|string',
            'city'    => 'nullable|string|max:150',
            'phone'   => 'nullable|string|max:50',
            'email'   => 'nullable|email|max:255',
        ]);

        Agency::create([
            ...$validated,
            'agency_code' => 'AG-' . strtoupper(Str::random(6))// ,
            // 'user_id'     => Auth::id(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Agence créée avec succès');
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
     * Show the form for editing the specified agency
     */
    public function destroy($id)
    {
        DB::table('agencies')
        ->where('id', $id)
        ->delete();
        return redirect()->route('agencies.index')
            ->with('success', 'Agency deleted successfully');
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


    /**
     * QR CODE TOKEN FUNCTIONALITY IS HANDLED IN PublicAgencyController
     */

    public function generateQrCode($id)
    {
        $agency = DB::table('agencies')->where('id', $id)->first();
        
        if (!$agency) {
            return redirect()->route('agencies.index')
                ->with('error', 'Agency not found');
        }
        
        // Generate token if doesn't exist
        if (!$agency->qr_code_token) {
            $token = Str::random(32);
            DB::table('agencies')
                ->where('id', $id)
                ->update(['qr_code_token' => $token]);
            
            $agency->qr_code_token = $token;
        }
        
        return view('agencies.qrcode', compact('agency'));
    }

    /**
     * Download QR code as image
     */
    /* public function downloadQrCode($id)
    {
        $agency = DB::table('agencies')->where('id', $id)->first();
        
        if (!$agency || !$agency->qr_code_token) {
            return redirect()->route('agencies.index')
                ->with('error', 'QR code not found');
        }
        
        $url = route('public.agency', ['token' => $agency->qr_code_token]);
        
        $qrCode = QrCode::format('png')
            ->size(500)
            ->margin(2)
            ->generate($url);
        
        return response($qrCode)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="agency-' . $agency->agency_code . '-qrcode.png"');
    }*/
    public function downloadQrCode($id)
    {
        $agency = DB::table('agencies')->where('id', $id)->first();

        if (!$agency || !$agency->qr_code_token) {
            return redirect()->route('agencies.index')
                ->with('error', 'QR code not found');
        }

        $url = route('public.agency', ['token' => $agency->qr_code_token]);

        $qrCode = QrCode::format('png')
            ->size(500)
            ->margin(2)
            ->generate($url);

        return response($qrCode)
            ->header('Content-Type', 'image/png')
            ->header(
                'Content-Disposition',
                'attachment; filename="agency-' . $agency->agency_code . '-qrcode.png"'
            );
    }


}
