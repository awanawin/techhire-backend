<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApplicantPortfolioController extends Controller
{
    // Menampilkan URL portfolio.
    public function show(Request $request)
    {
        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'portfolio_url' => $profile->portfolio_url,
            ],
        ]);
    }

    // Menambahkan atau memperbarui URL portfolio.
    public function update(Request $request)
    {
        $validated = $request->validate([
            'portfolio_url' => [
                'required',
                'url',
                'max:2048',
            ],
        ]);

        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        $profile->update([
            'portfolio_url' => $validated['portfolio_url'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Portfolio berhasil diperbarui.',
            'data' => [
                'portfolio_url' => $profile->portfolio_url,
            ],
        ]);
    }
}
