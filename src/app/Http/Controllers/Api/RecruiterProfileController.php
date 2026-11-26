<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecruiterProfile;
use Illuminate\Http\Request;

class RecruiterProfileController extends Controller
{
    public function show(Request $request)
    {
        $recruiter = RecruiterProfile::with('company')
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$recruiter) {
            return response()->json([
                'success' => false,
                'message' => 'Recruiter profile tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $recruiter->id,
                'user_id' => $recruiter->user_id,
                'verification_status' => $recruiter->verification_status,
                'decided_at' => $recruiter->decided_at,
                'company' => $recruiter->company,
            ],
        ]);
    }
}
