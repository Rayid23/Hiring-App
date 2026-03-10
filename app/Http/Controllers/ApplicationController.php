<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobAnnouncement;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(
        private readonly ApplicationRepositoryInterface $repository
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isCandidate()) {
            $applications = $this->repository->getByCandidate($user->id);
        } else {
            $applications = $this->repository->paginate(15);
        }

        return view('applications.index', compact('applications'));
    }

    public function show(int $id): View
    {
        $application = Application::with([
            'candidate', 'jobAnnouncement', 'interviews', 'offer', 'outcome',
        ])->findOrFail($id);

        return view('applications.show', compact('application'));
    }

    public function apply(Request $request, int $announcementId): RedirectResponse
    {
        $announcement = JobAnnouncement::where('status', 'published')->findOrFail($announcementId);

        $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $data = [
            'job_announcement_id' => $announcement->id,
            'candidate_id' => $request->user()->id,
            'cover_letter' => $request->input('cover_letter'),
            'status' => 'applied',
        ];

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        $this->repository->create($data);

        return redirect()->route('applications.index')
            ->with('success', 'Application submitted successfully.');
    }
}
