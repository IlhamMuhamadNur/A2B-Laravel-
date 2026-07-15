<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CompetitionController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        $registrationsCount = Registration::count();
        $recentRegistrations = Registration::latest()->take(5)->get();
        return view('welcome', compact('registrationsCount', 'recentRegistrations'));
    }

    /**
     * Handle team registration submission.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'mentor_name' => 'required|string|max:255',
            'captain_name' => 'required|string|max:255',
            'member_1' => 'required|string|max:255',
            'member_2' => 'required|string|max:255',
            'member_3' => 'required|string|max:255',
        ]);

        try {
            $registration = Registration::create($validated);
            return response()->json([
                'success' => true,
                'message' => 'Registrasi tim ' . $registration->school_name . ' berhasil disimpan!',
                'data' => $registration
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Get list of registered teams.
     */
    public function getRegistrations()
    {
        $registrations = Registration::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $registrations
        ]);
    }

    /**
     * Handle contact form submission.
     */
    public function contact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        try {
            $contact = Contact::create($validated);
            return response()->json([
                'success' => true,
                'message' => 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi kami, ' . $contact->name . '.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Health check endpoint.
     */
    public function health()
    {
        return response()->json([
            'status' => 'ok',
            'app' => 'PMR Competition 2026',
            'database' => 'connected',
            'timestamp' => now()->toIso8601String()
        ]);
    }
}
