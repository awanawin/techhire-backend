<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\JobCatalogController;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Category;
use App\Models\InterviewInvitation;
use App\Models\Notification;
use App\Models\Pekerjaan;
use App\Models\Province;
use App\Models\JobType;
use App\Models\Skill;
use App\Services\SkillMatchingService;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function catalog(Request $request)
    {
        $result = app(JobCatalogController::class)->index($request)->getOriginalContent();

        return view('pages.portal.catalog', [
            'jobs' => $result['data'],
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'provinces' => Province::where('is_active', true)->orderBy('name')->get(),
            'jobTypes' => JobType::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function job(Request $request, int $id)
    {
        $job = Pekerjaan::with('recruiter.company', 'requiredSkills', 'category')->where('status', 'PUBLISHED')->whereDate('deadline', '>=', now('Asia/Jakarta')->toDateString())->findOrFail($id);
        $profile = $request->user()?->applicantProfile;

        return view('pages.portal.job', [
            'job' => $job,
            'matching' => $profile ? app(SkillMatchingService::class)->calculate($profile, $job) : null,
            'applied' => $profile ? $profile->applications()->where('job_id', $id)->first() : null,
            'apply' => $request->routeIs('applicant.jobs.apply'),
        ]);
    }

    public function profile(Request $request)
    {
        return view('pages.portal.profile', ['profile' => $request->user()->applicantProfile()->with('skills')->firstOrFail(), 'skills' => Skill::where('is_active', true)->orderBy('name')->get()]);
    }

    public function company(Request $request)
    {
        return view('pages.portal.company', ['recruiter' => $request->user()->recruiterProfile()->with('company')->firstOrFail()]);
    }

    public function jobs(Request $request)
    {
        $recruiter = $request->user()->recruiterProfile()->firstOrFail();

        return view('pages.portal.jobs', ['recruiter' => $recruiter, 'jobs' => $recruiter->pekerjaan()->withCount('applications')->latest()->paginate(15)]);
    }

    public function editor(Request $request, ?int $id = null)
    {
        $job = $id ? $request->user()->recruiterProfile->pekerjaan()->with('requiredSkills')->findOrFail($id) : new Pekerjaan;
        abort_if($id && $job->status !== 'DRAFT', 403, 'Hanya draft dapat diedit.');

        return view('pages.portal.editor', [
            'job' => $job,
            'skills' => Skill::where('is_active', true)->orderBy('name')->get(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'provinces' => Province::where('is_active', true)->orderBy('name')->get(),
            'jobTypes' => JobType::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function applications(Request $request, ?int $jobId = null)
    {
        $job = null;
        if ($request->user()->role === 'RECRUITER') {
            $job = $request->user()->recruiterProfile->pekerjaan()->findOrFail($jobId);
            $query = $job->applications()->orderByDesc('match_score')->orderBy('submitted_at')->orderBy('id');
        } else {
            $query = $request->user()->applicantProfile->applications()->latest('submitted_at');
        }
        $request->validate(['status' => ['nullable', 'in:PENDING,REVIEWED,SHORTLISTED,ACCEPTED,REJECTED']]);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('pages.portal.applications', ['job' => $job, 'applications' => $query->with('pekerjaan', 'applicant')->paginate(15)->withQueryString()]);
    }

    public function application(Request $request, int $id)
    {
        $query = Application::with('pekerjaan', 'applicant.user', 'files', 'interviewInvitations');
        if ($request->user()->role === 'APPLICANT') {
            $query->where('applicant_id', $request->user()->applicantProfile->id);
        } else {
            $query->whereHas('pekerjaan.recruiter', fn ($q) => $q->where('user_id', $request->user()->id));
        }

        return view('pages.portal.application', ['application' => $query->findOrFail($id)]);
    }

    public function interviews(Request $request)
    {
        $query = InterviewInvitation::with('application.pekerjaan', 'application.applicant');
        if ($request->user()->role === 'APPLICANT') {
            $query->whereHas('application.applicant', fn ($q) => $q->where('user_id', $request->user()->id));
        } else {
            $query->whereHas('application.pekerjaan.recruiter', fn ($q) => $q->where('user_id', $request->user()->id));
        }

        return view('pages.portal.interviews', ['invitations' => $query->latest()->paginate(15)]);
    }

    public function notifications(Request $request)
    {
        return view('pages.portal.notifications', ['notifications' => Notification::where('user_id', $request->user()->id)->latest()->paginate(20)]);
    }
}
