<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecruiterProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    // Menampilkan profil perusahaan milik recruiter yang login.
    public function show(Request $request)
    {
        $recruiter = RecruiterProfile::where('user_id', $request->user()->id)
            ->first();

        if (!$recruiter) {
            return response()->json([
                'success' => false,
                'message' => 'Recruiter profile tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $recruiter->company,
        ]);
    }

    // Membuat atau memperbarui profil perusahaan.
    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $recruiter = RecruiterProfile::where('user_id', $request->user()->id)
            ->first();

        if (!$recruiter) {
            return response()->json([
                'success' => false,
                'message' => 'Recruiter profile tidak ditemukan.',
            ], 404);
        }

        // Satu recruiter hanya memiliki satu profil perusahaan.
        $company = $recruiter->company()->updateOrCreate(
            ['recruiter_id' => $recruiter->id],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Profil perusahaan berhasil disimpan.',
            'data' => $company,
        ]);
    }
}
