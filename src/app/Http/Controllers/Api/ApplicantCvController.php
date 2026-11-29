<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApplicantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ApplicantCvController extends Controller
{
    // Menampilkan informasi CV.
    public function show(Request $request)
    {
        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'has_cv' => ! empty($profile->cv_file_path),
                'download_url' => $profile->cv_file_path
                    ? url('/api/applicant/cv/download')
                    : null,
            ],
        ]);
    }

    // Upload atau mengganti CV.
    public function upload(Request $request)
    {
        $request->validate([
            'cv' => [
                'required',
                'file',
                'mimes:pdf,docx',
                'max:5120',
            ],
        ]);

        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        // Simpan file baru terlebih dahulu.
        $newPath = $request->file('cv')->store(
            'applicant-cvs/' . $profile->id,
            'local'
        );

        if (! $newPath) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan CV.',
            ], 500);
        }

        try {
            $oldPath = DB::transaction(function () use ($profile, $newPath) {
                $locked = ApplicantProfile::whereKey($profile->id)->lockForUpdate()->firstOrFail();
                $old = $locked->cv_file_path;
                $locked->update(['cv_file_path' => $newPath]);

                return $old;
            });
        } catch (Throwable $error) {
            Storage::disk('local')->delete($newPath);
            throw $error;
        }
        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return response()->json([
            'success' => true,
            'message' => 'CV berhasil diupload.',
            'data' => [
                'has_cv' => true,
                'download_url' => url('/api/applicant/cv/download'),
            ],
        ], 201);
    }

    // Download CV milik Applicant yang sedang login.
    public function download(Request $request)
    {
        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        if (
            ! $profile->cv_file_path ||
            ! Storage::disk('local')->exists($profile->cv_file_path)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'CV tidak ditemukan.',
            ], 404);
        }

        return Storage::disk('local')->download(
            $profile->cv_file_path,
            'CV-Applicant-' . $profile->id . '.' .
            pathinfo($profile->cv_file_path, PATHINFO_EXTENSION)
        );
    }

    // Menghapus CV.
    public function destroy(Request $request)
    {
        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        if (! $profile->cv_file_path) {
            return response()->json([
                'success' => false,
                'message' => 'Applicant belum memiliki CV.',
            ], 404);
        }

        $old = DB::transaction(function () use ($profile) {
            $locked = $profile->newQuery()->whereKey($profile->id)->lockForUpdate()->firstOrFail();
            $old = $locked->cv_file_path;
            $locked->update(['cv_file_path' => null]);

            return $old;
        });
        if ($old) {
            Storage::disk('local')->delete($old);
        }

        return response()->json([
            'success' => true,
            'message' => 'CV berhasil dihapus.',
        ]);
    }
}
