<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Mail\RegistrationConfirmed;
use App\Mail\AlreadyRegistered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegistrationController extends Controller
{
    /**
     * Show One-Page Landing Page
     */
    public function index()
    {
        return view('landing');
    }

    /**
     * Check if email already registered (Real-time check)
     */
    public function checkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $existing = Registration::where('email', trim(strtolower($request->email)))->first();

        if ($existing) {
            return response()->json([
                'registered' => true,
                'message' => "Email sudah terdaftar sebelumnya dengan ID {$existing->reg_code} atas nama {$existing->full_name}.",
                'data' => [
                    'reg_code' => $existing->reg_code,
                    'full_name' => $existing->full_name,
                    'organization' => $existing->organization,
                    'type' => $existing->type,
                    'status' => $existing->status,
                ]
            ]);
        }

        return response()->json(['registered' => false]);
    }

    /**
     * Handle Registration Submission
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:umum,investor',
            'full_name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'email_lang' => 'nullable|in:id,en',
            // Specific for Umum
            'category_type' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:100',
            // Specific for Investor
            'business_sector' => 'nullable|string|max:255',
            'attendance_type' => 'nullable|in:luring,daring',
            'business_matching_need' => 'nullable|boolean',
            'investment_range' => 'nullable|string|max:100',
        ]);

        $cleanEmail = trim(strtolower($validated['email']));

        // 1. Cek Apakah Email Sudah Terdaftar (Duplicate Check)
        $existing = Registration::where('email', $cleanEmail)->first();

        if ($existing) {
            // Render email pemberitahuan "sudah terdaftar"
            $emailHtml = view('emails.already_registered', ['registration' => $existing])->render();

            // Kirim email notifikasi sudah terdaftar
            try {
                Mail::to($cleanEmail)->send(new AlreadyRegistered($existing));
                Log::info("Duplicate registration notification sent to {$cleanEmail}.");
            } catch (\Throwable $e) {
                Log::error("Failed to send duplicate registration email to {$cleanEmail}: " . $e->getMessage());
            }

            return response()->json([
                'status' => 'already_registered',
                'title' => 'Email Sudah Pernah Terdaftar',
                'message' => "Alamat email {$cleanEmail} sudah terdaftar dalam sistem Indonesia SEZ Outlook 2026 atas nama {$existing->full_name} ({$existing->organization}) dengan nomor registrasi {$existing->reg_code}.",
                'registration' => $existing,
                'email_preview_html' => $emailHtml,
            ], 409);
        }

        // 2. Jika Baru: Buat Nomor Registrasi Unik
        $regCode = Registration::generateRegCode($validated['type']);
        $initialStatus = ($validated['type'] === 'investor') ? 'under_review' : 'confirmed';

        $registration = Registration::create([
            'reg_code' => $regCode,
            'type' => $validated['type'],
            'full_name' => $validated['full_name'],
            'job_title' => $validated['job_title'],
            'organization' => $validated['organization'],
            'email' => $cleanEmail,
            'phone' => $validated['phone'],
            'email_lang' => $validated['email_lang'] ?? 'id',
            'category_type' => $validated['category_type'] ?? null,
            'country' => $validated['country'] ?? 'Indonesia',
            'business_sector' => $validated['business_sector'] ?? null,
            'attendance_type' => $validated['attendance_type'] ?? 'luring',
            'business_matching_need' => (bool) ($request->business_matching_need ?? false),
            'investment_range' => $validated['investment_range'] ?? null,
            'status' => $initialStatus,
        ]);

        // 3. Render Email Konfirmasi Resmi & Kirim via SMTP
        $emailHtml = view('emails.registration_confirmed', ['registration' => $registration])->render();
        
        try {
            Mail::to($cleanEmail)->send(new RegistrationConfirmed($registration));
            Log::info("Confirmation email successfully sent to {$cleanEmail} for {$regCode}.");
        } catch (\Throwable $e) {
            Log::error("Failed to send confirmation email to {$cleanEmail}: " . $e->getMessage());
        }

        return response()->json([
            'status' => 'success',
            'title' => 'Pendaftaran Berhasil!',
            'message' => $registration->type === 'investor' 
                ? 'Terima kasih telah mendaftar. Data profil investasi Anda telah kami terima untuk proses kurasi oleh Tim Business Matching KEK.'
                : 'Pendaftaran Anda telah berhasil terkonfirmasi. Bukti registrasi dan E-Pass telah dikirimkan ke email Anda.',
            'registration' => $registration,
            'email_preview_html' => $emailHtml,
        ]);
    }
}
