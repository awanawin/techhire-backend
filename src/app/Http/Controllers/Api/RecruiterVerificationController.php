<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecruiterProfile;
use App\Services\RecruiterVerificationService;
use Illuminate\Http\Request;

class RecruiterVerificationController extends Controller
{
    // Menampilkan daftar recruiter berdasarkan status verifikasi.
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:PENDING,VERIFIED,REJECTED'],
        ]);

        $status = $validated['status'] ?? 'PENDING';

        $recruiters = RecruiterProfile::with([
            'user:id,name,email',
            'company',
            'decidedBy:id,name,email',
        ])
            ->where('verification_status', $status)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $recruiters,
        ]);
    }

    // Menyetujui recruiter.
    public function approve(int $id)
    {
        return $this->updateVerification($id, 'VERIFIED');
    }

    // Menolak recruiter.
    public function reject(int $id)
    {
        request()->validate(['reason' => ['required', 'string', 'max:1000']]);

        return $this->updateVerification($id, 'REJECTED');
    }

    // Memproses keputusan verifikasi.
    private function updateVerification(int $id, string $status)
    {
        $recruiter = app(RecruiterVerificationService::class)->decide(auth()->user(), $id, $status, request('reason'));

        return response()->json(['success' => true, 'message' => 'Keputusan verifikasi disimpan.', 'data' => $recruiter]);
    }
}
