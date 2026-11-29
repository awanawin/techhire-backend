<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationFile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ApplicationFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $disk = Storage::disk('local');

        Application::with('applicant', 'files')->each(function (Application $application) use ($disk) {
            if ($application->files->isNotEmpty()) {
                return;
            }

            $applicantName = $application->applicant?->full_name ?? ('Applicant ' . $application->applicant_id);
            $path = 'application-cvs/demo-app-' . $application->id . '.pdf';

            if (! $disk->exists($path)) {
                $disk->put($path, ApplicantProfileSeeder::samplePdfContent('Application CV - ' . $applicantName));
            }

            ApplicationFile::create([
                'application_id' => $application->id,
                'stored_path' => $path,
                'original_name' => 'CV-' . str_replace(' ', '-', $applicantName) . '.pdf',
                'mime' => $disk->mimeType($path) ?: 'application/pdf',
                'size_bytes' => $disk->size($path),
            ]);
        });
    }
}
