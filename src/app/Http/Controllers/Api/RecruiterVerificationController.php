<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecruiterProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        return $this->updateVerification($id, 'REJECTED');
    }

    // Memproses keputusan verifikasi.
    private function updateVerification(int $id, string $status)
    {
        $recruiter = DB::transaction(function () use ($id, $status) {
            $recruiter = RecruiterProfile::whereKey($id)
                ->lockForUpdate()
                ->first();

            if (!$recruiter) {
                return null;
            }

            // Keputusan hanya dapat diberikan untuk recruiter PENDING.
            if ($recruiter->verification_status !== 'PENDING') {
                return false;
            }

            $recruiter->update([
                'verification_status' => $status,
                'decided_by' => auth()->id(),
                'decided_at' => now(),
            ]);

            return $recruiter->fresh([
                'user:id,name,email',
                'company',
                'decidedBy:id,name,email',
            ]);
        });

        if ($recruiter === null) {
            return response()->json([
                'success' => false,
                'message' => 'Recruiter tidak ditemukan.',
            ], 404);
        }

        if ($recruiter === false) {
            return response()->json([
                'success' => false,
                'message' => 'Recruiter sudah memiliki keputusan verifikasi.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $status === 'VERIFIED'
                ? 'Recruiter berhasil diverifikasi.'
                : 'Recruiter berhasil ditolak.',
            'data' => $recruiter,
        ]);
    }
}
