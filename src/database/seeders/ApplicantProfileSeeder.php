<?php

namespace Database\Seeders;

use App\Models\ApplicantProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ApplicantProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'applicant@techhire.test')->first();
        if (! $user) {
            return;
        }

        $profile = ApplicantProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => 'Applicant Demo',
                'phone' => '081234567890',
                'bio' => 'Backend & Fullstack Developer berpengalaman membangun REST API dengan Laravel dan Docker.',
                'location' => 'Jakarta',
                'portfolio_url' => 'https://github.com/applicant-demo',
            ]
        );

        $disk = Storage::disk('local');
        $cvPath = 'applicant-cvs/' . $profile->id . '/demo-cv.pdf';

        if (! $disk->exists($cvPath)) {
            $disk->put($cvPath, self::samplePdfContent('CV - ' . $profile->full_name));
        }

        if ($profile->cv_file_path !== $cvPath) {
            $profile->update(['cv_file_path' => $cvPath]);
        }
    }

    /**
     * Build a minimal valid single-page PDF 1.4 document.
     */
    public static function samplePdfContent(string $title): string
    {
        $safeTitle = preg_replace('/[^A-Za-z0-9 .\-_]/', '', $title) ?: 'TechHire Demo CV';
        $stream = "BT\n/F1 16 Tf\n72 720 Td\n({$safeTitle}) Tj\n0 -24 Td\n/F1 11 Tf\n(Generated demo document for TechHire.) Tj\nET";

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            4 => '<< /Length ' . strlen($stream) . " >>\nstream\n{$stream}\nendstream",
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        foreach ($objects as $num => $_) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$num]);
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
