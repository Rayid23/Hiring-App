<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterviewRequest;
use App\Models\Application;
use App\Models\User;
use App\Services\InterviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterviewController extends Controller
{
    public function __construct(
        private readonly InterviewService $service
    ) {}

    public function index(): View
    {
        $interviews = $this->service->getAllPaginated();

        return view('interviews.index', compact('interviews'));
    }

    public function create(): View
    {
        $applications = Application::whereIn('status', ['applied', 'screening', 'interviewing'])
            ->with('candidate', 'jobAnnouncement')
            ->get();
        $interviewers = User::whereIn('role', ['team_lead', 'hr', 'admin'])->get();

        return view('interviews.create', compact('applications', 'interviewers'));
    }

    public function store(InterviewRequest $request): RedirectResponse
    {
        $this->service->schedule($request->validated());

        return redirect()->route('interviews.index')
            ->with('success', 'Interview scheduled successfully.');
    }

    public function show(int $id): View
    {
        $interview = $this->service->getById($id);

        return view('interviews.show', compact('interview'));
    }

    public function complete(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'feedback' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $this->service->complete($id, $request->input('feedback'), $request->input('rating'));

        return redirect()->route('interviews.show', $id)
            ->with('success', 'Interview feedback recorded.');
    }

    public function cancel(int $id): RedirectResponse
    {
        $this->service->cancel($id);

        return redirect()->route('interviews.index')
            ->with('success', 'Interview cancelled.');
    }
}
