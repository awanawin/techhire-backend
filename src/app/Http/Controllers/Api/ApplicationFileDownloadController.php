<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApplicationFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationFileDownloadController extends Controller
{
    public function __invoke(Request $request, int $id)
    {
        $file = ApplicationFile::with('application.pekerjaan.recruiter', 'application.applicant')->findOrFail($id);
        $user = $request->user();
        $application = $file->application;
        abort_unless(($user->role === 'APPLICANT' && $application->applicant->user_id === $user->id)
            || ($user->role === 'RECRUITER' && $application->pekerjaan->recruiter->user_id === $user->id), 403);
        abort_unless(Storage::disk('local')->exists($file->stored_path), 404);

        return Storage::disk('local')->download($file->stored_path, $file->original_name, ['Cache-Control' => 'private, no-store']);
    }
}
