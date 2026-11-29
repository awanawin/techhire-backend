<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApplicantProfileController extends Controller
{
    // Menampilkan profil Applicant.
    public function show(Request $request)
    {
        $profile = $request->user()
            ->applicantProfile()
            ->with('skills')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'message' => 'Profil Applicant berhasil diambil.',
            'data' => $profile,
        ]);
    }

    // Memperbarui profil Applicant.
    public function update(Request $request)
    {
        $validated = $request->validate([
            'portfolio_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'full_name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        $profile->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profil Applicant berhasil diperbarui.',
            'data' => $profile->fresh(),
        ]);
    }
}
