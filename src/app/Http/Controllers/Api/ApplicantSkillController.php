<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicantSkillController extends Controller
{
    // Menampilkan skill milik Applicant.
    public function index(Request $request)
    {
        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $profile->skills()->get(),
        ]);
    }

    // Menambahkan skill ke profil Applicant.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'skill_id' => [
                'required',
                'integer',
                Rule::exists('skills', 'id')
                    ->where('is_active', true),
            ],
        ]);

        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        // syncWithoutDetaching mencegah duplikasi skill.
        $profile->skills()->syncWithoutDetaching([
            $validated['skill_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Skill berhasil ditambahkan.',
            'data' => $profile->skills()->get(),
        ]);
    }

    // Menghapus skill berdasarkan ID skill.
    public function destroy(Request $request, int $id)
    {
        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        $skill = Skill::find($id);

        if (!$skill || !$profile->skills()->where('skills.id', $id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Skill tidak ditemukan pada profil Applicant.',
            ], 404);
        }

        $profile->skills()->detach($id);

        return response()->json([
            'success' => true,
            'message' => 'Skill berhasil dihapus.',
        ]);
    }
}
